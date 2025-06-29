<?php
// Extension methods untuk M_quotation.php
// Tambahkan methods ini ke dalam class M_quotation yang sudah ada atau buat class baru

defined('BASEPATH') OR exit('No direct script access allowed');

class M_quotation extends CI_Model
{
    private $table = 'vendor_quotation';
    private $id = 'id_quotation';

    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Get quotation by tender and vendor
     */
    public function get_by_tender_vendor($id_tender, $id_vendor)
    {
        $this->db->where('id_tender', $id_tender);
        $this->db->where('id_vendor', $id_vendor);
        return $this->db->get($this->table)->row();
    }

    /**
     * Get all quotations by vendor
     */
    public function get_by_vendor($id_vendor, $limit = null, $offset = null)
    {
        $this->db->select('vq.*, t.tender_number, t.title as tender_title, 
                          t.jenis_pengadaan, t.submission_deadline, t.status as tender_status');
        $this->db->from($this->table . ' vq');
        $this->db->join('tender t', 't.id_tender = vq.id_tender', 'left');
        $this->db->where('vq.id_vendor', $id_vendor);
        $this->db->order_by('vq.created_at', 'DESC');
        
        if ($limit) {
            $this->db->limit($limit, $offset);
        }
        
        return $this->db->get()->result();
    }

    /**
     * Get quotation by ID
     */
    public function get_by_id($id_quotation)
    {
        $this->db->select('vq.*, t.tender_number, t.title as tender_title, 
                          t.jenis_pengadaan, t.submission_deadline, t.estimated_budget,
                          v.company_name, v.contact_person');
        $this->db->from($this->table . ' vq');
        $this->db->join('tender t', 't.id_tender = vq.id_tender', 'left');
        $this->db->join('vendor v', 'v.id_vendor = vq.id_vendor', 'left');
        $this->db->where('vq.' . $this->id, $id_quotation);
        
        return $this->db->get()->row();
    }

    /**
     * Insert new quotation
     */
    public function insert($data)
    {
        // Set default values
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');
        
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }

    /**
     * Update quotation
     */
    public function update($id_quotation, $data)
    {
        $data['updated_at'] = date('Y-m-d H:i:s');
        
        $this->db->where($this->id, $id_quotation);
        return $this->db->update($this->table, $data);
    }

    /**
     * Delete quotation
     */
    public function delete($id_quotation)
    {
        $this->db->where($this->id, $id_quotation);
        return $this->db->delete($this->table);
    }

    /**
     * Submit quotation (change status from draft to submitted)
     */
    public function submit_quotation($id_quotation)
    {
        $data = array(
            'submission_status' => 'submitted',
            'submitted_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        );
        
        $this->db->where($this->id, $id_quotation);
        return $this->db->update($this->table, $data);
    }

    /**
     * Withdraw quotation
     */
    public function withdraw_quotation($id_quotation)
    {
        $data = array(
            'submission_status' => 'withdrawn',
            'updated_at' => date('Y-m-d H:i:s')
        );
        
        $this->db->where($this->id, $id_quotation);
        return $this->db->update($this->table, $data);
    }

    /**
     * Check if vendor can submit quotation for tender
     */
    public function can_submit_quotation($id_tender, $id_vendor)
    {
        // Check if tender exists and is still open
        $this->db->select('submission_deadline, status');
        $this->db->where('id_tender', $id_tender);
        $tender = $this->db->get('tender')->row();
        
        if (!$tender) {
            return array('status' => false, 'message' => 'Tender tidak ditemukan');
        }
        
        if (!in_array($tender->status, array('published', 'submission_open'))) {
            return array('status' => false, 'message' => 'Tender tidak terbuka untuk submission');
        }
        
        if (strtotime($tender->submission_deadline) <= time()) {
            return array('status' => false, 'message' => 'Batas waktu submission telah berakhir');
        }
        
        // Check if vendor already submitted
        $existing = $this->get_by_tender_vendor($id_tender, $id_vendor);
        if ($existing && $existing->submission_status === 'submitted') {
            return array('status' => false, 'message' => 'Anda sudah submit quotation untuk tender ini');
        }
        
        return array('status' => true, 'message' => 'Dapat submit quotation');
    }

    /**
     * Get quotation statistics for vendor
     */
    public function get_vendor_quotation_stats($id_vendor)
    {
        $this->db->select('
            COUNT(*) as total_quotations,
            SUM(CASE WHEN submission_status = "submitted" THEN 1 ELSE 0 END) as total_submitted,
            SUM(CASE WHEN submission_status = "draft" THEN 1 ELSE 0 END) as total_draft,
            SUM(CASE WHEN submission_status = "withdrawn" THEN 1 ELSE 0 END) as total_withdrawn,
            SUM(CASE WHEN is_winner = 1 THEN 1 ELSE 0 END) as total_won,
            AVG(CASE WHEN submission_status = "submitted" THEN total_score ELSE NULL END) as avg_score
        ');
        $this->db->from($this->table);
        $this->db->where('id_vendor', $id_vendor);
        
        return $this->db->get()->row();
    }

    /**
     * Get recent quotations for vendor dashboard
     */
    public function get_recent_quotations($id_vendor, $limit = 5)
    {
        $this->db->select('vq.*, t.tender_number, t.title as tender_title, 
                          t.submission_deadline, t.status as tender_status');
        $this->db->from($this->table . ' vq');
        $this->db->join('tender t', 't.id_tender = vq.id_tender', 'left');
        $this->db->where('vq.id_vendor', $id_vendor);
        $this->db->order_by('vq.updated_at', 'DESC');
        $this->db->limit($limit);
        
        return $this->db->get()->result();
    }

    /**
     * Get quotations for specific tender (for admin evaluation)
     */
    public function get_tender_quotations($id_tender, $submitted_only = true)
    {
        $this->db->select('vq.*, v.company_name, v.contact_person, v.email, v.phone,
                          v.business_license, v.experience_years');
        $this->db->from($this->table . ' vq');
        $this->db->join('vendor v', 'v.id_vendor = vq.id_vendor', 'left');
        $this->db->where('vq.id_tender', $id_tender);
        
        if ($submitted_only) {
            $this->db->where('vq.submission_status', 'submitted');
        }
        
        $this->db->order_by('vq.total_score', 'DESC');
        $this->db->order_by('vq.total_price', 'ASC');
        
        return $this->db->get()->result();
    }

    /**
     * Update quotation evaluation scores
     */
    public function update_evaluation_scores($id_quotation, $technical_score, $financial_score, $evaluation_notes = '')
    {
        // Calculate total score (assuming 70% technical, 30% financial weight)
        $total_score = ($technical_score * 0.7) + ($financial_score * 0.3);
        
        $data = array(
            'technical_score' => $technical_score,
            'financial_score' => $financial_score,
            'total_score' => $total_score,
            'evaluation_notes' => $evaluation_notes,
            'evaluated_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        );
        
        $this->db->where($this->id, $id_quotation);
        return $this->db->update($this->table, $data);
    }

    /**
     * Set quotation as winner
     */
    public function set_as_winner($id_quotation)
    {
        // First, remove winner status from other quotations in the same tender
        $quotation = $this->get_by_id($id_quotation);
        if ($quotation) {
            $this->db->where('id_tender', $quotation->id_tender);
            $this->db->update($this->table, array('is_winner' => 0));
            
            // Set this quotation as winner
            $this->db->where($this->id, $id_quotation);
            return $this->db->update($this->table, array(
                'is_winner' => 1,
                'updated_at' => date('Y-m-d H:i:s')
            ));
        }
        
        return false;
    }

    /**
     * Get ranking of quotations for a tender
     */
    public function get_tender_ranking($id_tender)
    {
        $this->db->select('vq.*, v.company_name, 
                          RANK() OVER (ORDER BY vq.total_score DESC, vq.total_price ASC) as ranking');
        $this->db->from($this->table . ' vq');
        $this->db->join('vendor v', 'v.id_vendor = vq.id_vendor', 'left');
        $this->db->where('vq.id_tender', $id_tender);
        $this->db->where('vq.submission_status', 'submitted');
        $this->db->order_by('vq.total_score', 'DESC');
        $this->db->order_by('vq.total_price', 'ASC');
        
        return $this->db->get()->result();
    }

    /**
     * Check if quotation deadline is approaching (for notifications)
     */
    public function get_approaching_deadlines($id_vendor, $hours_threshold = 24)
    {
        $deadline_threshold = date('Y-m-d H:i:s', strtotime('+' . $hours_threshold . ' hours'));
        
        $this->db->select('vq.*, t.tender_number, t.title as tender_title, t.submission_deadline');
        $this->db->from($this->table . ' vq');
        $this->db->join('tender t', 't.id_tender = vq.id_tender', 'left');
        $this->db->where('vq.id_vendor', $id_vendor);
        $this->db->where('vq.submission_status', 'draft');
        $this->db->where('t.submission_deadline <=', $deadline_threshold);
        $this->db->where('t.submission_deadline >', date('Y-m-d H:i:s'));
        $this->db->order_by('t.submission_deadline', 'ASC');
        
        return $this->db->get()->result();
    }

    /**
     * DataTables server-side processing for vendor quotations
     */
    public function get_datatables_vendor_quotations($id_vendor)
    {
        $this->_get_datatables_query_vendor_quotations($id_vendor);
        if ($_POST['length'] != -1) {
            $this->db->limit($_POST['length'], $_POST['start']);
        }
        $query = $this->db->get();
        return $query->result();
    }

    public function count_filtered_vendor_quotations($id_vendor)
    {
        $this->_get_datatables_query_vendor_quotations($id_vendor);
        $query = $this->db->get();
        return $query->num_rows();
    }

    public function count_all_vendor_quotations($id_vendor)
    {
        $this->db->from($this->table);
        $this->db->where('id_vendor', $id_vendor);
        return $this->db->count_all_results();
    }

    private function _get_datatables_query_vendor_quotations($id_vendor)
    {
        $this->db->select('vq.*, t.tender_number, t.title as tender_title, 
                          t.jenis_pengadaan, t.submission_deadline, t.status as tender_status,
                          t.estimated_budget');
        $this->db->from($this->table . ' vq');
        $this->db->join('tender t', 't.id_tender = vq.id_tender', 'left');
        $this->db->where('vq.id_vendor', $id_vendor);
        
        // Apply filters
        if (!empty($_POST['filter_status'])) {
            $this->db->where('vq.submission_status', $_POST['filter_status']);
        }
        
        if (!empty($_POST['filter_tender_status'])) {
            $this->db->where('t.status', $_POST['filter_tender_status']);
        }
        
        // Search functionality
        if (!empty($_POST['search']['value'])) {
            $search = $_POST['search']['value'];
            $this->db->group_start();
            $this->db->like('t.tender_number', $search);
            $this->db->or_like('t.title', $search);
            $this->db->or_like('t.jenis_pengadaan', $search);
            $this->db->group_end();
        }
        
        // Order
        if (isset($_POST['order'])) {
            $order_column = $_POST['order'][0]['column'];
            $order_dir = $_POST['order'][0]['dir'];
            
            $columns = array('', 't.tender_number', 't.jenis_pengadaan', 'vq.total_price', 
                            'vq.submission_status', 't.submission_deadline', 'vq.created_at');
            
            if (isset($columns[$order_column])) {
                $this->db->order_by($columns[$order_column], $order_dir);
            }
        } else {
            $this->db->order_by('vq.created_at', 'DESC');
        }
    }

    
}