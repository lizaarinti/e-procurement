<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_negotiation_round extends CI_Model
{
    public $table = 'negotiation_rounds';
    public $id = 'id_round';

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    /**
     * Generate unique round ID
     */
    private function generate_round_id()
    {
        $query = "SELECT MAX(CAST(SUBSTRING(id_round, 4) AS UNSIGNED)) as max_id FROM {$this->table}";
        $result = $this->db->query($query)->row();
        $next_id = ($result->max_id ?? 0) + 1;
        return 'RND' . str_pad($next_id, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Create new negotiation round
     */
    public function create_round($data)
    {
        $round_id = $this->generate_round_id();
        
        $round_data = [
            'id_round' => $round_id,
            'id_negotiation' => $data['id_negotiation'],
            'round_number' => $data['round_number'],
            'round_type' => $data['round_type'] ?? 'price_negotiation',
            'status' => 'draft',
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'start_date' => $data['start_date'],
            'deadline' => $data['deadline'],
            'created_by' => $data['created_by'],
            'parameters' => json_encode($data['parameters'] ?? [])
        ];

        if ($this->db->insert($this->table, $round_data)) {
            return $round_id;
        }
        
        return false;
    }

    /**
     * Get round by ID with responses
     */
    public function get_by_id($id_round)
    {
        $this->db->select('
            nr.*,
            tn.negotiation_title,
            tn.id_tender,
            t.tender_number,
            u.nama as created_by_name
        ');
        
        $this->db->from($this->table . ' nr');
        $this->db->join('tender_negotiations tn', 'tn.id_negotiation = nr.id_negotiation');
        $this->db->join('tender t', 't.id_tender = tn.id_tender', 'left');
        $this->db->join('user u', 'u.user_id = nr.created_by', 'left');
        $this->db->where('nr.id_round', $id_round);
        
        return $this->db->get()->row();
    }

    /**
     * Get round responses
     */
    public function get_responses($id_round)
    {
        $this->db->select('
            nresp.*,
            np.id_vendor,
            v.company_name,
            vq.total_price as original_price,
            vq.delivery_days as original_delivery,
            vq.warranty_months as original_warranty,
            rev_user.nama as reviewed_by_name
        ');
        
        $this->db->from('negotiation_responses nresp');
        $this->db->join('negotiation_participants np', 'np.id_participant = nresp.id_participant');
        $this->db->join('vendor v', 'v.id_vendor = np.id_vendor');
        $this->db->join('vendor_quotation vq', 'vq.id_quotation = np.id_quotation', 'left');
        $this->db->join('user rev_user', 'rev_user.user_id = nresp.reviewed_by AND nresp.reviewed_by != 0', 'left');
        $this->db->where('nresp.id_round', $id_round);
        $this->db->order_by('nresp.submitted_at', 'ASC');
        
        return $this->db->get()->result();
    }

    /**
     * Get vendor response for specific round
     */
    public function get_vendor_response($id_round, $vendor_id)
    {
        $this->db->select('nresp.*');
        $this->db->from('negotiation_responses nresp');
        $this->db->join('negotiation_participants np', 'np.id_participant = nresp.id_participant');
        $this->db->where('nresp.id_round', $id_round);
        $this->db->where('np.id_vendor', $vendor_id);
        
        return $this->db->get()->row();
    }

    /**
     * Start round (activate)
     */
    public function start_round($id_round)
    {
        $update_data = [
            'status' => 'active',
            'start_date' => date('Y-m-d H:i:s')
        ];

        $this->db->where('id_round', $id_round);
        return $this->db->update($this->table, $update_data);
    }

    /**
     * Complete round
     */
    public function complete_round($id_round, $summary = null)
    {
        $update_data = [
            'status' => 'completed',
            'end_date' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ];
        
        if ($summary) {
            $update_data['summary'] = $summary;
        }

        $this->db->where('id_round', $id_round);
        
        if ($this->db->update($this->table, $update_data)) {
            // Update negotiation current round
            $round = $this->get_by_id($id_round);
            if ($round) {
                $this->db->where('id_negotiation', $round->id_negotiation);
                $this->db->set('current_round', 'current_round + 1', FALSE);
                $this->db->update('tender_negotiations');
            }
            return true;
        }
        
        return false;
    }

    /**
     * Extend round deadline
     */
    public function extend_deadline($id_round, $new_deadline, $reason = null)
    {
        $update_data = [
            'deadline' => $new_deadline,
            'extended_at' => date('Y-m-d H:i:s'),
            'extension_reason' => $reason,
            'updated_at' => date('Y-m-d H:i:s')
        ];

        $this->db->where('id_round', $id_round);
        return $this->db->update($this->table, $update_data);
    }

    /**
     * Get round statistics
     */
    public function get_round_stats($id_round)
    {
        $this->db->select('
            COUNT(DISTINCT nresp.id_response) as total_responses,
            SUM(CASE WHEN nresp.status = "submitted" THEN 1 ELSE 0 END) as submitted_responses,
            SUM(CASE WHEN nresp.status = "under_review" THEN 1 ELSE 0 END) as under_review,
            SUM(CASE WHEN nresp.status = "accepted" THEN 1 ELSE 0 END) as accepted_responses,
            AVG(nresp.revised_total_price) as avg_revised_price,
            MIN(nresp.revised_total_price) as min_price,
            MAX(nresp.revised_total_price) as max_price
        ');
        
        $this->db->from('negotiation_responses nresp');
        $this->db->where('nresp.id_round', $id_round);
        $this->db->where('nresp.status !=', 'draft');
        
        return $this->db->get()->row();
    }

    /**
     * Check if all participants responded
     */
    public function all_participants_responded($id_round)
    {
        // Get total participants for this negotiation
        $this->db->select('COUNT(*) as total_participants');
        $this->db->from('negotiation_participants np');
        $this->db->join('negotiation_rounds nr', 'nr.id_negotiation = np.id_negotiation');
        $this->db->where('nr.id_round', $id_round);
        $this->db->where('np.participation_status', 'accepted');
        $total = $this->db->get()->row()->total_participants;

        // Get submitted responses
        $this->db->select('COUNT(*) as submitted');
        $this->db->from('negotiation_responses nresp');
        $this->db->join('negotiation_participants np', 'np.id_participant = nresp.id_participant');
        $this->db->where('nresp.id_round', $id_round);
        $this->db->where('nresp.status', 'submitted');
        $this->db->where('np.participation_status', 'accepted');
        $submitted = $this->db->get()->row()->submitted;

        return $total > 0 && $total == $submitted;
    }

    /**
     * Get next round number for negotiation
     */
    public function get_next_round_number($id_negotiation)
    {
        $this->db->select_max('round_number');
        $this->db->where('id_negotiation', $id_negotiation);
        $result = $this->db->get($this->table)->row();
        
        return ($result->round_number ?? 0) + 1;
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