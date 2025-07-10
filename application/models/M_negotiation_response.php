<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_negotiation_response extends CI_Model
{
    public $table = 'negotiation_responses';
    public $id = 'id_response';

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    /**
     * Generate unique response ID
     */
    private function generate_response_id()
    {
        $query = "SELECT MAX(CAST(SUBSTRING(id_response, 4) AS UNSIGNED)) as max_id FROM {$this->table}";
        $result = $this->db->query($query)->row();
        $next_id = ($result->max_id ?? 0) + 1;
        return 'RSP' . str_pad($next_id, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Create or update vendor response
     */
    public function save_response($data)
    {
        $this->db->trans_start();

        // Check if response already exists
        $existing = $this->get_vendor_response($data['id_round'], $data['id_participant']);
        
        if ($existing) {
            // Update existing response
            $response_data = [
                'response_type' => $data['response_type'] ?? 'quote_revision',
                'revised_total_price' => $data['revised_total_price'] ?? null,
                'delivery_days' => $data['delivery_days'] ?? null,
                'warranty_months' => $data['warranty_months'] ?? null,
                'payment_terms' => $data['payment_terms'] ?? null,
                'technical_notes' => $data['technical_notes'] ?? null,
                'specification_changes' => json_encode($data['specification_changes'] ?? []),
                'updated_at' => date('Y-m-d H:i:s')
            ];

            // Handle file uploads
            if (isset($data['revised_financial_proposal'])) {
                $response_data['revised_financial_proposal'] = $data['revised_financial_proposal'];
            }
            if (isset($data['revised_technical_proposal'])) {
                $response_data['revised_technical_proposal'] = $data['revised_technical_proposal'];
            }
            if (isset($data['supporting_documents'])) {
                $response_data['supporting_documents'] = $data['supporting_documents'];
            }

            $this->db->where('id_response', $existing->id_response);
            $result = $this->db->update($this->table, $response_data);
            $response_id = $existing->id_response;
        } else {
            // Create new response
            $response_id = $this->generate_response_id();
            
            $response_data = [
                'id_response' => $response_id,
                'id_round' => $data['id_round'],
                'id_participant' => $data['id_participant'],
                'response_type' => $data['response_type'] ?? 'quote_revision',
                'status' => 'draft',
                'revised_total_price' => $data['revised_total_price'] ?? null,
                'currency' => $data['currency'] ?? 'IDR',
                'delivery_days' => $data['delivery_days'] ?? null,
                'warranty_months' => $data['warranty_months'] ?? null,
                'payment_terms' => $data['payment_terms'] ?? null,
                'technical_notes' => $data['technical_notes'] ?? null,
                'specification_changes' => json_encode($data['specification_changes'] ?? []),
                'revised_financial_proposal' => $data['revised_financial_proposal'] ?? null,
                'revised_technical_proposal' => $data['revised_technical_proposal'] ?? null,
                'supporting_documents' => $data['supporting_documents'] ?? null
            ];

            $result = $this->db->insert($this->table, $response_data);
        }

        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE) {
            return false;
        }

        return $response_id;
    }

    /**
     * Submit response (change status to submitted)
     */
    public function submit_response($id_response)
    {
        // Calculate price change percentage
        $response = $this->get_by_id($id_response);
        if ($response && $response->revised_total_price && $response->original_price) {
            $price_change = (($response->revised_total_price - $response->original_price) / $response->original_price) * 100;
        } else {
            $price_change = 0;
        }

        $update_data = [
            'status' => 'submitted',
            'submitted_at' => date('Y-m-d H:i:s'),
            'price_change_percentage' => $price_change
        ];

        $this->db->where('id_response', $id_response);
        return $this->db->update($this->table, $update_data);
    }

    /**
     * Get response by ID with related data
     */
    public function get_by_id($id_response)
    {
        $this->db->select('
            nresp.*,
            np.id_vendor,
            v.company_name,
            vq.total_price as original_price,
            vq.delivery_days as original_delivery,
            vq.warranty_months as original_warranty,
            nr.title as round_title,
            nr.round_number,
            nr.id_negotiation,
            tn.negotiation_title,
            rev_user.nama as reviewed_by_name
        ');
        
        $this->db->from($this->table . ' nresp');
        $this->db->join('negotiation_participants np', 'np.id_participant = nresp.id_participant');
        $this->db->join('vendor v', 'v.id_vendor = np.id_vendor');
        $this->db->join('vendor_quotation vq', 'vq.id_quotation = np.id_quotation', 'left');
        $this->db->join('negotiation_rounds nr', 'nr.id_round = nresp.id_round');
        $this->db->join('tender_negotiations tn', 'tn.id_negotiation = nr.id_negotiation');
        $this->db->join('user rev_user', 'rev_user.user_id = nresp.reviewed_by AND nresp.reviewed_by != 0', 'left');
        $this->db->where('nresp.id_response', $id_response);
        
        return $this->db->get()->row();
    }

    /**
     * Get vendor response for specific round
     */
    public function get_vendor_response($id_round, $id_participant)
    {
        $this->db->where('id_round', $id_round);
        $this->db->where('id_participant', $id_participant);
        return $this->db->get($this->table)->row();
    }

    /**
     * Get vendor response for specific round by vendor ID
     */
    public function get_vendor_response_by_vendor($id_round, $vendor_id)
    {
        $this->db->select('nresp.*');
        $this->db->from('negotiation_responses nresp');
        $this->db->join('negotiation_participants np', 'np.id_participant = nresp.id_participant');
        $this->db->where('nresp.id_round', $id_round);
        $this->db->where('np.id_vendor', $vendor_id);
        
        return $this->db->get()->row();
    }

    /**
     * Get vendor's latest response in negotiation
     */
    public function get_vendor_latest_response($id_negotiation, $vendor_id)
    {
        $this->db->select('nresp.*');
        $this->db->from($this->table . ' nresp');
        $this->db->join('negotiation_participants np', 'np.id_participant = nresp.id_participant');
        $this->db->join('negotiation_rounds nr', 'nr.id_round = nresp.id_round');
        $this->db->where('nr.id_negotiation', $id_negotiation);
        $this->db->where('np.id_vendor', $vendor_id);
        $this->db->where('nresp.status', 'submitted');
        $this->db->order_by('nresp.submitted_at', 'DESC');
        $this->db->limit(1);
        
        return $this->db->get()->row();
    }

    /**
     * Review response (accept/reject)
     */
    public function review_response($id_response, $status, $review_notes = null, $reviewed_by = null)
    {
        $update_data = [
            'status' => $status,
            'reviewed_at' => date('Y-m-d H:i:s'),
            'review_notes' => $review_notes,
            'reviewed_by' => $reviewed_by
        ];

        $this->db->where('id_response', $id_response);
        return $this->db->update($this->table, $update_data);
    }

    /**
     * Get response comparison data
     */
    public function get_comparison_data($id_round)
    {
        $this->db->select('
            nresp.id_response,
            nresp.revised_total_price,
            nresp.price_change_percentage,
            nresp.delivery_days,
            nresp.warranty_months,
            nresp.payment_terms,
            nresp.status,
            nresp.submitted_at,
            v.company_name,
            vq.total_price as original_price,
            vq.delivery_days as original_delivery,
            vq.warranty_months as original_warranty,
            np.initial_rank
        ');
        
        $this->db->from($this->table . ' nresp');
        $this->db->join('negotiation_participants np', 'np.id_participant = nresp.id_participant');
        $this->db->join('vendor v', 'v.id_vendor = np.id_vendor');
        $this->db->join('vendor_quotation vq', 'vq.id_quotation = np.id_quotation', 'left');
        $this->db->where('nresp.id_round', $id_round);
        $this->db->where('nresp.status !=', 'draft');
        $this->db->order_by('nresp.revised_total_price', 'ASC');
        
        return $this->db->get()->result();
    }

    /**
     * Get vendor response history
     */
    public function get_vendor_history($id_negotiation, $vendor_id)
    {
        $this->db->select('
            nresp.*,
            nr.round_number,
            nr.title as round_title,
            nr.round_type
        ');
        
        $this->db->from($this->table . ' nresp');
        $this->db->join('negotiation_participants np', 'np.id_participant = nresp.id_participant');
        $this->db->join('negotiation_rounds nr', 'nr.id_round = nresp.id_round');
        $this->db->where('nr.id_negotiation', $id_negotiation);
        $this->db->where('np.id_vendor', $vendor_id);
        $this->db->where('nresp.status !=', 'draft');
        $this->db->order_by('nr.round_number', 'ASC');
        
        return $this->db->get()->result();
    }

    /**
     * Calculate response statistics
     */
    public function get_response_stats($id_round)
    {
        $this->db->select('
            COUNT(*) as total_responses,
            AVG(revised_total_price) as avg_price,
            MIN(revised_total_price) as lowest_price,
            MAX(revised_total_price) as highest_price,
            AVG(price_change_percentage) as avg_price_change,
            AVG(delivery_days) as avg_delivery,
            AVG(warranty_months) as avg_warranty
        ');
        
        $this->db->from($this->table);
        $this->db->where('id_round', $id_round);
        $this->db->where('status', 'submitted');
        
        return $this->db->get()->row();
    }

    /**
     * Get best offers (lowest prices)
     */
    public function get_best_offers($id_round, $limit = 3)
    {
        $this->db->select('
            nresp.*,
            v.company_name,
            np.initial_rank
        ');
        
        $this->db->from($this->table . ' nresp');
        $this->db->join('negotiation_participants np', 'np.id_participant = nresp.id_participant');
        $this->db->join('vendor v', 'v.id_vendor = np.id_vendor');
        $this->db->where('nresp.id_round', $id_round);
        $this->db->where('nresp.status', 'submitted');
        $this->db->where('nresp.revised_total_price >', 0);
        $this->db->order_by('nresp.revised_total_price', 'ASC');
        $this->db->limit($limit);
        
        return $this->db->get()->result();
    }

    /**
     * Insert method
     */
    public function insert($data)
    {
        return $this->db->insert($this->table, $data);
    }

    /**
     * Update method
     */
    public function update($id, $data)
    {
        $this->db->where($this->id, $id);
        return $this->db->update($this->table, $data);
    }

    /**
     * Delete method
     */
    public function delete($id)
    {
        $this->db->where($this->id, $id);
        return $this->db->delete($this->table);
    }
}