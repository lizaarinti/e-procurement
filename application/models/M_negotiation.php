<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_negotiation extends CI_Model
{
    public $table = 'tender_negotiations';
    public $id = 'id_negotiation';

    public $column_order = [
        'tender_negotiations.id_negotiation',
        'tender_negotiations.negotiation_title',
        'tender.tender_number',
        'tender.title',
        'tender_negotiations.status',
        'tender_negotiations.current_round',
        'tender_negotiations.start_date',
        'tender_negotiations.deadline',
        'user.nama'
    ];

    public $column_search = [
        'tender_negotiations.negotiation_title',
        'tender.tender_number',
        'tender.title',
        'tender_negotiations.status',
        'user.nama'
    ];

    public $order = ['tender_negotiations.created_at' => 'DESC'];

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    /**
     * Generate unique negotiation ID
     */
    private function generate_negotiation_id()
    {
        $query = "SELECT MAX(CAST(SUBSTRING(id_negotiation, 4) AS UNSIGNED)) as max_id FROM {$this->table}";
        $result = $this->db->query($query)->row();
        $next_id = ($result->max_id ?? 0) + 1;
        return 'NEG' . str_pad($next_id, 4, '0', STR_PAD_LEFT);
    }

    /**
     * DataTables server-side processing query
     */
    private function _get_datatables_query()
    {
        $this->db->select('*');
        $this->db->from($this->table);

        $i = 0;
        foreach ($this->column_search as $item) {
            if ($_POST['search']['value']) {
                if ($i === 0) {
                    $this->db->group_start();
                    $this->db->like($item, $_POST['search']['value']);
                } else {
                    $this->db->or_like($item, $_POST['search']['value']);
                }

                if (count($this->column_search) - 1 == $i) {
                    $this->db->group_end();
                }
            }
            $i++;
        }

        if (isset($_POST['order'])) {
            $column_index = $_POST['order']['0']['column'];
            if (isset($this->column_order[$column_index])) {
                $this->db->order_by($this->column_order[$column_index], $_POST['order']['0']['dir']);
            }
        } else if (isset($this->order)) {
            $order = $this->order;
            $this->db->order_by(key($order), $order[key($order)]);
        }
    }

    public function get_datatables()
    {
        $this->_get_datatables_query();
        if ($_POST['length'] != -1) {
            $this->db->limit($_POST['length'], $_POST['start']);
        }
        $query = $this->db->get();
        $negotiations = $query->result();
        
        // Add additional data manually
        foreach ($negotiations as $negotiation) {
            // Get tender info
            $this->db->select('tender_number, title');
            $this->db->from('tender');
            $this->db->where('id_tender', $negotiation->id_tender);
            $tender_query = $this->db->get();
            $tender_result = $tender_query->row();
            $negotiation->tender_number = $tender_result ? $tender_result->tender_number : '';
            $negotiation->tender_title = $tender_result ? $tender_result->title : '';
            
            // Get user info
            $this->db->select('nama');
            $this->db->from('user');
            $this->db->where('user_id', $negotiation->initiated_by);
            $user_query = $this->db->get();
            $user_result = $user_query->row();
            $negotiation->initiated_by_name = $user_result ? $user_result->nama : 'Unknown';
            
            // Get total participants
            $this->db->select('COUNT(*) as count');
            $this->db->from('negotiation_participants');
            $this->db->where('id_negotiation', $negotiation->id_negotiation);
            $total_query = $this->db->get();
            $total_result = $total_query->row();
            $negotiation->total_participants = $total_result ? $total_result->count : 0;
            
            // Get active participants
            $this->db->select('COUNT(*) as count');
            $this->db->from('negotiation_participants');
            $this->db->where('id_negotiation', $negotiation->id_negotiation);
            $this->db->where('participation_status', 'accepted');
            $active_query = $this->db->get();
            $active_result = $active_query->row();
            $negotiation->active_participants = $active_result ? $active_result->count : 0;
        }
        
        return $negotiations;
    }

    public function count_filtered()
    {
        $this->_get_datatables_query();
        $query = $this->db->get();
        return $query->num_rows();
    }

    public function count_all()
    {
        $this->db->from($this->table);
        return $this->db->count_all_results();
    }

    /**
     * Get negotiation by ID with related data
     */
    public function get_by_id($id_negotiation)
    {
        $this->db->select('
            tender_negotiations.*,
            tender.tender_number,
            tender.title as tender_title,
            tender.estimated_budget,
            tender.submission_deadline,
            user.nama as initiated_by_name
        ');
        
        $this->db->from($this->table);
        $this->db->join('tender', 'tender.id_tender = tender_negotiations.id_tender', 'left');
        $this->db->join('user', 'user.user_id = tender_negotiations.initiated_by', 'left');
        $this->db->where('tender_negotiations.id_negotiation', $id_negotiation);
        
        return $this->db->get()->row();
    }

    /**
     * Get negotiation participants
     */
    public function get_participants($id_negotiation)
    {
        $this->db->select('
            np.*,
            v.company_name,
            v.email as vendor_email,
            v.phone as vendor_phone,
            vq.total_price as original_price,
            vq.delivery_days as original_delivery,
            vq.warranty_months as original_warranty,
            vq.submitted_at as quotation_date
        ');
        
        $this->db->from('negotiation_participants np');
        $this->db->join('vendor v', 'v.id_vendor = np.id_vendor', 'left');
        $this->db->join('vendor_quotation vq', 'vq.id_quotation = np.id_quotation', 'left');
        $this->db->where('np.id_negotiation', $id_negotiation);
        $this->db->order_by('np.initial_rank', 'ASC');
        
        return $this->db->get()->result();
    }

    /**
     * Get negotiation rounds
     */
    public function get_rounds($id_negotiation)
    {
        // First get the rounds without any joins to avoid duplicates
        $this->db->select('*');
        $this->db->from('negotiation_rounds');
        $this->db->where('id_negotiation', $id_negotiation);
        $this->db->order_by('round_number', 'ASC');
        
        $rounds = $this->db->get()->result();
        
        // Then add additional data manually
        foreach ($rounds as $round) {
            // Get creator name
            $this->db->select('nama');
            $this->db->from('user');
            $this->db->where('user_id', $round->created_by);
            $user_query = $this->db->get();
            $user_result = $user_query->row();
            $round->created_by_name = $user_result ? $user_result->nama : 'Unknown';
            
            // Get response counts
            $this->db->select('COUNT(*) as count');
            $this->db->from('negotiation_responses');
            $this->db->where('id_round', $round->id_round);
            $total_query = $this->db->get();
            $total_result = $total_query->row();
            $round->total_responses = $total_result ? $total_result->count : 0;
            
            $this->db->select('COUNT(*) as count');
            $this->db->from('negotiation_responses');
            $this->db->where('id_round', $round->id_round);
            $this->db->where('status', 'submitted');
            $submitted_query = $this->db->get();
            $submitted_result = $submitted_query->row();
            $round->submitted_responses = $submitted_result ? $submitted_result->count : 0;
        }
        
        return $rounds;
    }

    /**
     * Create new negotiation
     */
    public function create_negotiation($data)
    {
        $this->db->trans_start();

        // Generate negotiation ID
        $negotiation_id = $this->generate_negotiation_id();
        
        $negotiation_data = [
            'id_negotiation' => $negotiation_id,
            'id_tender' => $data['id_tender'],
            'negotiation_title' => $data['negotiation_title'],
            'negotiation_type' => $data['negotiation_type'] ?? 'post_evaluation',
            'status' => 'initiated',
            'max_rounds' => $data['max_rounds'] ?? 2,
            'initiated_by' => $data['initiated_by'],
            'start_date' => $data['start_date'],
            'deadline' => $data['deadline'],
            'description' => $data['description'] ?? null,
            'negotiation_parameters' => json_encode($data['negotiation_parameters'] ?? [])
        ];

        $this->db->insert($this->table, $negotiation_data);

        // Add participants if provided
        if (isset($data['participants']) && !empty($data['participants'])) {
            $this->add_participants($negotiation_id, $data['participants']);
        }

        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE) {
            return false;
        }

        return $negotiation_id;
    }

    /**
     * Add participants to negotiation
     */
    public function add_participants($id_negotiation, $participants)
    {
        $batch_data = [];
        
        foreach ($participants as $participant) {
            $batch_data[] = [
                'id_negotiation' => $id_negotiation,
                'id_vendor' => $participant['id_vendor'],
                'id_quotation' => $participant['id_quotation'],
                'participation_status' => 'invited',
                'initial_rank' => $participant['rank'] ?? null,
                'initial_score' => $participant['score'] ?? null,
                'notes' => $participant['notes'] ?? null
            ];
        }

        return $this->db->insert_batch('negotiation_participants', $batch_data);
    }

    /**
     * Update negotiation status
     */
    public function update_status($id_negotiation, $status, $additional_data = [])
    {
        $update_data = array_merge(['status' => $status], $additional_data);
        
        if ($status === 'completed' && !isset($additional_data['end_date'])) {
            $update_data['end_date'] = date('Y-m-d H:i:s');
        }

        $this->db->where('id_negotiation', $id_negotiation);
        return $this->db->update($this->table, $update_data);
    }

    /**
     * Get negotiations for specific tender
     */
    public function get_by_tender($id_tender)
    {
        $this->db->select('
            tender_negotiations.id_negotiation,
            tender_negotiations.id_tender,
            tender_negotiations.negotiation_title,
            tender_negotiations.initiated_by,
            tender_negotiations.status,
            tender_negotiations.created_at,
            tender_negotiations.updated_at,
            MAX(user.nama) as initiated_by_name,
            COUNT(DISTINCT np.id_participant) as total_participants
        ');
        
        $this->db->from($this->table);
        $this->db->join('user', 'user.user_id = tender_negotiations.initiated_by', 'left');
        $this->db->join('negotiation_participants np', 'np.id_negotiation = tender_negotiations.id_negotiation', 'left');
        $this->db->where('tender_negotiations.id_tender', $id_tender);
        $this->db->group_by('tender_negotiations.id_negotiation, tender_negotiations.id_tender, tender_negotiations.negotiation_title, tender_negotiations.initiated_by, tender_negotiations.status, tender_negotiations.created_at, tender_negotiations.updated_at');
        $this->db->order_by('tender_negotiations.created_at', 'DESC');
        
        return $this->db->get()->result();
    }

    /**
     * Get vendor negotiations (for vendor dashboard)
     */
    public function get_vendor_negotiations($vendor_id, $status = null)
    {
        // First get participants without joins to avoid duplicates
        $this->db->select('*');
        $this->db->from('negotiation_participants');
        $this->db->where('id_vendor', $vendor_id);
        
        $participants = $this->db->get()->result();
        
        $negotiations = [];
        foreach ($participants as $participant) {
            // Get negotiation data
            $this->db->select('*');
            $this->db->from('tender_negotiations');
            $this->db->where('id_negotiation', $participant->id_negotiation);
            if ($status) {
                $this->db->where('status', $status);
            }
            $negotiation_query = $this->db->get();
            $negotiation = $negotiation_query->row();
            
            if ($negotiation) {
                // Add participant data
                $negotiation->participation_status = $participant->participation_status;
                $negotiation->initial_rank = $participant->initial_rank;
                $negotiation->initial_score = $participant->initial_score;
                
                // Get tender data
                $this->db->select('tender_number, title');
                $this->db->from('tender');
                $this->db->where('id_tender', $negotiation->id_tender);
                $tender_query = $this->db->get();
                $tender = $tender_query->row();
                $negotiation->tender_number = $tender ? $tender->tender_number : '';
                $negotiation->tender_title = $tender ? $tender->title : '';
                
                // Get response count
                $this->db->select('COUNT(*) as count');
                $this->db->from('negotiation_responses');
                $this->db->where('id_participant', $participant->id_participant);
                $response_query = $this->db->get();
                $response_result = $response_query->row();
                $negotiation->total_responses = $response_result ? $response_result->count : 0;
                
                $negotiations[] = $negotiation;
            }
        }
        
        // Sort by created_at DESC
        usort($negotiations, function($a, $b) {
            return strtotime($b->created_at) - strtotime($a->created_at);
        });
        
        return $negotiations;
    }

    /**
     * Check if tender can start negotiation
     */
    public function can_start_negotiation($id_tender)
    {
        // Check if tender exists
        $this->db->select('status, submission_deadline');
        $this->db->from('tender');
        $this->db->where('id_tender', $id_tender);
        $tender = $this->db->get()->row();

        if (!$tender) {
            return ['can_start' => false, 'reason' => 'Tender not found'];
        }

        // Check if evaluation is practically complete (automatic detection)
        $this->load->model('M_evaluation');
        $evaluation_status = $this->M_evaluation->get_evaluation_completion_status($id_tender);
        
        if (!$evaluation_status['can_complete'] && $tender->status !== 'evaluation_completed') {
            return ['can_start' => false, 'reason' => $evaluation_status['reason']];
        }

        // Auto-trigger evaluation completion if criteria are met
        $this->M_evaluation->check_and_update_tender_evaluation_status($id_tender);

        // Check if already has active negotiation
        $this->db->where('id_tender', $id_tender);
        $this->db->where_in('status', ['initiated', 'active', 'paused']);
        $existing = $this->db->get($this->table)->row();

        if ($existing) {
            return ['can_start' => false, 'reason' => 'Active negotiation already exists'];
        }

        return ['can_start' => true];
    }

    /**
     * Check if evaluation is complete based on quotation scores
     */
    private function check_evaluation_completion($id_tender)
    {
        // Count total submitted quotations
        $this->db->where('id_tender', $id_tender);
        $this->db->where('submission_status', 'submitted');
        $total_quotations = $this->db->count_all_results('vendor_quotation');

        if ($total_quotations < 2) {
            return false; // Need at least 2 quotations for negotiation
        }

        // Check if all submitted quotations have been evaluated (have complete scores)
        $this->db->select('COUNT(*) as evaluated_count');
        $this->db->where('id_tender', $id_tender);
        $this->db->where('submission_status', 'submitted');
        $this->db->group_start();
        $this->db->where('technical_score IS NOT NULL');
        $this->db->where('financial_score IS NOT NULL');
        $this->db->where('total_score IS NOT NULL');
        $this->db->where('technical_score >', 0);
        $this->db->where('financial_score >', 0);
        $this->db->group_end();
        $evaluated = $this->db->get('vendor_quotation')->row();

        // Consider evaluation complete if we have at least 2 evaluated quotations
        return ($evaluated && $evaluated->evaluated_count >= 2 && $evaluated->evaluated_count == $total_quotations);
    }

    /**
     * Get negotiation statistics
     */
    public function get_statistics($id_negotiation = null)
    {
        $stats = [];

        if ($id_negotiation) {
            // Single negotiation stats
            $this->db->select('
                COUNT(DISTINCT np.id_participant) as total_participants,
                SUM(CASE WHEN np.participation_status = "accepted" THEN 1 ELSE 0 END) as active_participants,
                COUNT(DISTINCT nr.id_round) as total_rounds,
                COUNT(DISTINCT nresp.id_response) as total_responses,
                SUM(CASE WHEN nresp.status = "submitted" THEN 1 ELSE 0 END) as submitted_responses
            ');
            
            $this->db->from('negotiation_participants np');
            $this->db->join('negotiation_rounds nr', 'nr.id_negotiation = np.id_negotiation', 'left');
            $this->db->join('negotiation_responses nresp', 'nresp.id_participant = np.id_participant', 'left');
            $this->db->where('np.id_negotiation', $id_negotiation);
            
            $stats = $this->db->get()->row_array();
        } else {
            // System-wide stats
            $this->db->select('
                COUNT(*) as total_negotiations,
                SUM(CASE WHEN status = "active" THEN 1 ELSE 0 END) as active_negotiations,
                SUM(CASE WHEN status = "completed" THEN 1 ELSE 0 END) as completed_negotiations,
                AVG(DATEDIFF(COALESCE(end_date, NOW()), start_date)) as avg_duration_days
            ');
            
            $this->db->from($this->table);
            $stats = $this->db->get()->row_array();
        }

        return $stats;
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

    /**
     * Get final results for completed negotiation
     */
    public function get_final_results($id_negotiation)
    {
        // First get the tender ID to avoid subquery in JOIN
        $this->db->select('id_tender');
        $this->db->from('tender_negotiations');
        $this->db->where('id_negotiation', $id_negotiation);
        $tender_query = $this->db->get();
        $tender_result = $tender_query->row();
        
        if (!$tender_result) {
            return [];
        }
        
        $id_tender = $tender_result->id_tender;
        
        // Now build the main query without subquery in JOIN
        $this->db->select('
            tnp.*,
            v.company_name,
            v.company_name as vendor_name,
            v.email,
            vq.total_price as original_price,
            (
                SELECT nr.revised_total_price 
                FROM negotiation_responses nr
                JOIN negotiation_rounds nrd ON nrd.id_round = nr.id_round
                WHERE nrd.id_negotiation = tnp.id_negotiation 
                AND nr.id_participant = tnp.id_participant
                ORDER BY nr.created_at DESC 
                LIMIT 1
            ) as final_price,
            (
                SELECT COUNT(*) 
                FROM negotiation_responses nr2
                JOIN negotiation_rounds nrd2 ON nrd2.id_round = nr2.id_round
                WHERE nrd2.id_negotiation = tnp.id_negotiation 
                AND nr2.id_participant = tnp.id_participant
            ) as total_responses
        ');
        $this->db->from('negotiation_participants tnp');
        $this->db->join('vendor v', 'v.id_vendor = tnp.id_vendor');
        $this->db->join('vendor_quotation vq', 'vq.id_vendor = tnp.id_vendor AND vq.id_tender = ' . (int)$id_tender, 'left');
        $this->db->where('tnp.id_negotiation', $id_negotiation);
        $this->db->where('tnp.participation_status', 'accepted');
        $this->db->order_by('final_price', 'ASC');
        
        return $this->db->get()->result();
    }

    /**
     * Get export data for negotiations
     */
    public function get_export_data()
    {
        $this->db->select('
            tn.*,
            t.tender_number,
            u.nama as initiated_by_name,
            COUNT(DISTINCT np.id_participant) as total_participants,
            COUNT(DISTINCT nr.id_response) as total_responses,
            COALESCE(
                SUM(vq.total_price - nr.revised_total_price),
                0
            ) as cost_savings
        ');
        
        $this->db->from($this->table . ' tn');
        $this->db->join('tender t', 't.id_tender = tn.id_tender', 'left');
        $this->db->join('user u', 'u.user_id = tn.initiated_by', 'left');
        $this->db->join('negotiation_participants np', 'np.id_negotiation = tn.id_negotiation', 'left');
        $this->db->join('negotiation_responses nr', 'nr.id_participant = np.id_participant', 'left');
        $this->db->join('vendor_quotation vq', 'vq.id_quotation = np.id_quotation', 'left');
        $this->db->where('nr.status', 'submitted');
        $this->db->group_by('tn.id_negotiation');
        $this->db->order_by('tn.created_at', 'DESC');
        
        return $this->db->get()->result();
    }

    /**
     * Get participants for winner selection
     */
    public function get_participants_for_winner_selection($id_negotiation)
    {
        $this->db->select('
            np.*,
            v.company_name,
            vq.id_quotation,
            vq.total_price as original_price,
            vq.delivery_days as original_delivery_days,
            vq.warranty_months as original_warranty_months,
            vq.total_score,
            vq.is_winner,
            COALESCE(vq.total_score, 0) as evaluation_score,
            best_response.best_price,
            best_response.best_delivery_days,
            best_response.best_warranty_months,
            best_response.best_round_number,
            COALESCE(best_response.best_price, vq.total_price) as final_price
        ');
        
        $this->db->from('negotiation_participants np');
        $this->db->join('vendor v', 'v.id_vendor = np.id_vendor');
        $this->db->join('vendor_quotation vq', 'vq.id_quotation = np.id_quotation');
        
        // Subquery for latest response from the highest round number
        $this->db->join('(
            SELECT 
                nr1.id_participant,
                nr1.revised_total_price as best_price,
                nr1.delivery_days as best_delivery_days,
                nr1.warranty_months as best_warranty_months,
                nrd1.round_number as best_round_number
            FROM negotiation_responses nr1
            JOIN negotiation_rounds nrd1 ON nrd1.id_round = nr1.id_round
            WHERE nr1.status = "accepted"
            AND nrd1.round_number = (
                SELECT MAX(nrd2.round_number)
                FROM negotiation_responses nr2
                JOIN negotiation_rounds nrd2 ON nrd2.id_round = nr2.id_round
                WHERE nr2.id_participant = nr1.id_participant
                AND nr2.status = "accepted"
            )
        ) as best_response', 'best_response.id_participant = np.id_participant', 'left');
        
        $this->db->where('np.id_negotiation', $id_negotiation);
        $this->db->where('vq.submission_status', 'submitted');
        $this->db->order_by('COALESCE(best_response.best_price, vq.total_price) ASC');
        
        return $this->db->get()->result();
    }

    /**
     * Get negotiation winner (using quotation winner system)
     */
    public function get_winner($id_negotiation)
    {
        $this->db->select('
            np.*,
            v.company_name,
            vq.total_price,
            vq.delivery_days,
            vq.warranty_months,
            vq.updated_at as awarded_at
        ');
        $this->db->from('negotiation_participants np');
        $this->db->join('vendor v', 'v.id_vendor = np.id_vendor');
        $this->db->join('vendor_quotation vq', 'vq.id_quotation = np.id_quotation');
        $this->db->where('np.id_negotiation', $id_negotiation);
        $this->db->where('vq.is_winner', 1);
        
        return $this->db->get()->row();
    }

    /**
     * Bulk delete method
     */
    public function delete_batch($ids)
    {
        $this->db->where_in($this->id, $ids);
        return $this->db->delete($this->table);
    }
}