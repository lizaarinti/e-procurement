<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * M_quotation Model - Extended Version
 * File: application/models/M_quotation.php
 * Tambahkan methods yang hilang ke model yang sudah ada
 */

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
     * Get all quotations by vendor with pagination and search
     */
    public function get_by_vendor($id_vendor, $limit = null, $offset = null, $search = '')
    {
        $this->db->select('vq.*, t.tender_number, t.title as tender_title, 
                          t.jenis_pengadaan, t.submission_deadline, t.status as tender_status,
                          t.estimated_budget');
        $this->db->from($this->table . ' vq');
        $this->db->join('tender t', 't.id_tender = vq.id_tender', 'left');
        $this->db->where('vq.id_vendor', $id_vendor);

        // Add search functionality
        if (!empty($search)) {
            $this->db->group_start();
            $this->db->like('t.tender_number', $search);
            $this->db->or_like('t.title', $search);
            $this->db->or_like('vq.submission_status', $search);
            $this->db->group_end();
        }

        $this->db->order_by('vq.created_at', 'DESC');

        if ($limit) {
            $this->db->limit($limit, $offset);
        }

        return $this->db->get()->result();
    }

    /**
     * Count vendor quotations with optional filters
     */
    public function count_vendor_quotations($id_vendor, $search = '', $status = null)
    {
        $this->db->from($this->table . ' vq');
        $this->db->join('tender t', 't.id_tender = vq.id_tender', 'left');
        $this->db->where('vq.id_vendor', $id_vendor);

        // Add search filter
        if (!empty($search)) {
            $this->db->group_start();
            $this->db->like('t.tender_number', $search);
            $this->db->or_like('t.title', $search);
            $this->db->or_like('vq.submission_status', $search);
            $this->db->group_end();
        }

        // Add status filter
        if (!empty($status)) {
            if ($status === 'won') {
                $this->db->where('vq.is_winner', 1);
            } else {
                $this->db->where('vq.submission_status', $status);
            }
        }

        return $this->db->count_all_results();
    }

    /**
     * Get quotation by ID with joins
     */
    public function get_by_id($id_quotation)
    {
        $this->db->select('vq.*, t.tender_number, t.title as tender_title, 
                          t.jenis_pengadaan, t.submission_deadline, t.estimated_budget,
                          v.company_name, v.contact_person, v.email, v.phone, v.address');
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
        // Set default values only if not already set
        if (!isset($data['created_at'])) {
            $data['created_at'] = date('Y-m-d H:i:s');
        }
        if (!isset($data['updated_at'])) {
            $data['updated_at'] = date('Y-m-d H:i:s');
        }

        $insert_result = $this->db->insert($this->table, $data);
        $insert_id = $this->db->insert_id();
        
        // Enhanced error logging
        if (!$insert_result || !$insert_id) {
            $db_error = $this->db->error();
            $last_query = $this->db->last_query();
            log_message('error', 'M_quotation insert failed: ' . print_r($db_error, true));
            log_message('error', 'Last query: ' . $last_query);
            log_message('error', 'Insert data: ' . json_encode($data));
            return false;
        }
        
        log_message('debug', 'M_quotation insert successful: id=' . $insert_id);
        return $insert_id;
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
     * Count quotations by tender (for finish now validation)
     */
    public function count_quotations_by_tender($id_tender)
    {
        $this->db->where('id_tender', $id_tender);
        $this->db->where('submission_status', 'submitted'); // Only count submitted quotations
        return $this->db->count_all_results($this->table);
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

    // /**
    //  * Get recent quotations for vendor dashboard
    //  */
    // public function get_recent_quotations($id_vendor, $limit = 5)
    // {
    //     $this->db->select('vq.*, t.tender_number, t.title as tender_title, 
    //                       t.submission_deadline, t.status as tender_status');
    //     $this->db->from($this->table . ' vq');
    //     $this->db->join('tender t', 't.id_tender = vq.id_tender', 'left');
    //     $this->db->where('vq.id_vendor', $id_vendor);
    //     $this->db->order_by('vq.updated_at', 'DESC');
    //     $this->db->limit($limit);

    //     return $this->db->get()->result();
    // }

    // /**
    //  * Get quotations for specific tender (for admin evaluation)
    //  */
    // public function get_tender_quotations($id_tender, $submitted_only = true)
    // {
    //     $this->db->select('vq.*, v.company_name, v.contact_person, v.email, v.phone,
    //                       v.business_license, v.experience_years');
    //     $this->db->from($this->table . ' vq');
    //     $this->db->join('vendor v', 'v.id_vendor = vq.id_vendor', 'left');
    //     $this->db->where('vq.id_tender', $id_tender);

    //     if ($submitted_only) {
    //         $this->db->where('vq.submission_status', 'submitted');
    //     }

    //     $this->db->order_by('vq.total_score', 'DESC');
    //     $this->db->order_by('vq.total_price', 'ASC');

    //     return $this->db->get()->result();
    // }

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
        if (isset($_POST['length']) && $_POST['length'] != -1) {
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

    /**
     * Private method for DataTables query building
     */
    private function _get_datatables_query_vendor_quotations($id_vendor)
    {
        $this->db->select('vq.*, t.tender_number, t.title as tender_title, 
                          t.jenis_pengadaan, t.submission_deadline, t.status as tender_status,
                          t.estimated_budget');
        $this->db->from($this->table . ' vq');
        $this->db->join('tender t', 't.id_tender = vq.id_tender', 'left');
        $this->db->where('vq.id_vendor', $id_vendor);

        // Column search
        $column_search = array('t.tender_number', 't.title', 'vq.submission_status', 'vq.total_price');

        if (isset($_POST['search']['value']) && !empty($_POST['search']['value'])) {
            $search_value = $_POST['search']['value'];
            $this->db->group_start();
            foreach ($column_search as $item) {
                $this->db->or_like($item, $search_value);
            }
            $this->db->group_end();
        }

        // Column ordering
        $column_order = array('vq.id_quotation', 't.tender_number', 't.jenis_pengadaan', 'vq.total_price', 'vq.submission_status', 'vq.submitted_at', 'vq.total_score');

        if (isset($_POST['order'])) {
            $this->db->order_by($column_order[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
        } else {
            $this->db->order_by('vq.created_at', 'DESC');
        }
    }

    /**
     * Get vendor by ID
     */
    public function get_vendor_by_id($id_vendor)
    {
        $this->db->where('id_vendor', $id_vendor);
        return $this->db->get('vendor')->row();
    }

    /**
     * Get tender by ID
     */
    public function get_tender_by_id($id_tender)
    {
        $this->db->where('id_tender', $id_tender);
        return $this->db->get('tender')->row();
    }

    /**
     * Get quotation files info
     */
    public function get_quotation_files($id_quotation)
    {
        $this->db->select('technical_proposal, financial_proposal, company_profile, supporting_docs');
        $this->db->where($this->id, $id_quotation);
        return $this->db->get($this->table)->row();
    }

    /**
     * Update only file fields
     */
    public function update_files($id_quotation, $file_data)
    {
        $file_data['updated_at'] = date('Y-m-d H:i:s');

        $this->db->where($this->id, $id_quotation);
        return $this->db->update($this->table, $file_data);
    }

    /**
     * Get quotation summary for dashboard widget
     */
    public function get_dashboard_summary($id_vendor)
    {
        // Get counts by status
        $this->db->select('
            submission_status,
            COUNT(*) as count,
            SUM(CASE WHEN is_winner = 1 THEN 1 ELSE 0 END) as won_count
        ');
        $this->db->from($this->table);
        $this->db->where('id_vendor', $id_vendor);
        $this->db->group_by('submission_status');
        $status_counts = $this->db->get()->result();

        // Get total value
        $this->db->select('SUM(total_price) as total_value');
        $this->db->from($this->table);
        $this->db->where('id_vendor', $id_vendor);
        $this->db->where('submission_status', 'submitted');
        $total_value = $this->db->get()->row();

        return array(
            'status_counts' => $status_counts,
            'total_value' => $total_value ? $total_value->total_value : 0
        );
    }

    /**
     * Get quotations by date range
     */
    public function get_by_date_range($id_vendor, $start_date, $end_date)
    {
        $this->db->select('vq.*, t.tender_number, t.title as tender_title');
        $this->db->from($this->table . ' vq');
        $this->db->join('tender t', 't.id_tender = vq.id_tender', 'left');
        $this->db->where('vq.id_vendor', $id_vendor);
        $this->db->where('vq.created_at >=', $start_date);
        $this->db->where('vq.created_at <=', $end_date);
        $this->db->order_by('vq.created_at', 'DESC');

        return $this->db->get()->result();
    }


    /**
     * DataTables server-side processing for admin quotation list
     */
    public function get_datatables_admin()
    {
        $this->_get_datatables_query_admin();
        if ($_POST['length'] != -1) {
            $this->db->limit($_POST['length'], $_POST['start']);
        }
        $query = $this->db->get();
        return $query->result();
    }

    public function count_filtered_admin()
    {
        $this->_get_datatables_query_admin();
        $query = $this->db->get();
        return $query->num_rows();
    }

    public function count_all_admin()
    {
        $this->db->from($this->table . ' vq');
        $this->db->join('vendor v', 'v.id_vendor = vq.id_vendor', 'left');
        $this->db->join('tender t', 't.id_tender = vq.id_tender', 'left');
        return $this->db->count_all_results();
    }

    private function _get_datatables_query_admin()
    {
        // Columns for search
        $column_order = array(
            null, // No urut
            null, // Action
            'vq.submission_status', // Status
            'vq.quotation_number', // No Quotation
            't.tender_number', // No RFQ
            'v.company_name', // Vendor
            'vq.submitted_at', // Tanggal Kirim
            'vq.total_price' // Total Harga
        );

        $column_search = array(
            'vq.quotation_number',
            't.tender_number',
            't.title',
            'v.company_name',
            'v.contact_person',
            'vq.submission_status'
        );

        $this->db->select('vq.*, v.company_name, v.contact_person, v.email, v.phone, v.address,
                      t.tender_number, t.title as tender_title, t.submission_deadline');
        $this->db->from($this->table . ' vq');
        $this->db->join('vendor v', 'v.id_vendor = vq.id_vendor', 'left');
        $this->db->join('tender t', 't.id_tender = vq.id_tender', 'left');

        // Filter berdasarkan status jika ada
        if (isset($_POST['status']) && !empty($_POST['status'])) {
            $this->db->where('vq.submission_status', $_POST['status']);
        }

        // Filter berdasarkan vendor jika ada
        if (isset($_POST['vendor']) && !empty($_POST['vendor'])) {
            $this->db->like('v.company_name', $_POST['vendor']);
        }

        // Search functionality
        $i = 0;
        foreach ($column_search as $item) {
            if ($_POST['search']['value']) {
                if ($i === 0) {
                    $this->db->group_start();
                    $this->db->like($item, $_POST['search']['value']);
                } else {
                    $this->db->or_like($item, $_POST['search']['value']);
                }

                if (count($column_search) - 1 == $i) {
                    $this->db->group_end();
                }
            }
            $i++;
        }

        // Order functionality
        if (isset($_POST['order'])) {
            $this->db->order_by($column_order[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
        } else {
            $this->db->order_by('vq.updated_at', 'DESC');
        }
    }

    /**
     * Get detailed quotation info for admin
     */
    public function get_quotation_detail($id_quotation)
    {
        $this->db->select('vq.*, v.company_name, v.contact_person, v.email, v.phone,
                      v.address, v.business_license, v.experience_years,
                      t.tender_number, t.title as tender_title, t.submission_deadline,
                      t.jenis_pengadaan, t.estimated_budget, t.description as tender_description');
        $this->db->from($this->table . ' vq');
        $this->db->join('vendor v', 'v.id_vendor = vq.id_vendor', 'left');
        $this->db->join('tender t', 't.id_tender = vq.id_tender', 'left');
        $this->db->where('vq.' . $this->id, $id_quotation);

        return $this->db->get()->row();
    }

    /**
     * Get quotation items/details
     */
    public function get_quotation_items($id_quotation)
    {
        // Assuming there's a quotation_items table
        if ($this->db->table_exists('quotation_items')) {
            $this->db->select('*');
            $this->db->from('quotation_items');
            $this->db->where('id_quotation', $id_quotation);
            $this->db->order_by('item_order', 'ASC');

            return $this->db->get()->result();
        }

        return array(); // Return empty array if table doesn't exist
    }

    /**
     * Statistics methods for admin dashboard
     */
    public function count_all_quotations()
    {
        return $this->db->count_all($this->table);
    }

    public function count_quotations_by_status($status)
    {
        $this->db->where('submission_status', $status);
        return $this->db->count_all_results($this->table);
    }

    public function count_evaluated_quotations()
    {
        $this->db->where('technical_score IS NOT NULL');
        $this->db->where('financial_score IS NOT NULL');
        return $this->db->count_all_results($this->table);
    }

    public function count_winner_quotations()
    {
        $this->db->where('is_winner', 1);
        return $this->db->count_all_results($this->table);
    }

    /**
     * Get all quotations for export
     */
    public function get_all_for_export()
    {
        $this->db->select('vq.*, v.company_name, v.contact_person, v.email, v.phone,
                      t.tender_number, t.title as tender_title, t.submission_deadline');
        $this->db->from($this->table . ' vq');
        $this->db->join('vendor v', 'v.id_vendor = vq.id_vendor', 'left');
        $this->db->join('tender t', 't.id_tender = vq.id_tender', 'left');
        $this->db->order_by('vq.created_at', 'DESC');

        return $this->db->get()->result();
    }

    /**
     * Get recent quotations for dashboard
     */
    public function get_recent_quotations($limit = 5)
    {
        $this->db->select('vq.*, v.company_name, t.tender_number');
        $this->db->from($this->table . ' vq');
        $this->db->join('vendor v', 'v.id_vendor = vq.id_vendor', 'left');
        $this->db->join('tender t', 't.id_tender = vq.id_tender', 'left');
        $this->db->order_by('vq.created_at', 'DESC');
        $this->db->limit($limit);

        return $this->db->get()->result();
    }

    /**
     * Get quotations pending evaluation
     */
    public function get_pending_evaluations($limit = 10)
    {
        $this->db->select('vq.*, v.company_name, t.tender_number, t.title as tender_title');
        $this->db->from($this->table . ' vq');
        $this->db->join('vendor v', 'v.id_vendor = vq.id_vendor', 'left');
        $this->db->join('tender t', 't.id_tender = vq.id_tender', 'left');
        $this->db->where('vq.submission_status', 'submitted');
        $this->db->where('(vq.technical_score IS NULL OR vq.financial_score IS NULL)');
        $this->db->order_by('vq.submitted_at', 'ASC');
        $this->db->limit($limit);

        return $this->db->get()->result();
    }

    /**
     * Get quotations for evaluation with complete vendor info
     */
    public function get_quotations_for_evaluation($id_tender)
    {
        $this->db->select('
            vq.*,
            v.company_name,
            v.contact_person,
            v.email,
            v.phone,
            v.address,
            v.contact_person as vendor_name,
            v.registration_status as vendor_status,
            v.created_at as vendor_registration_date,
            t.estimated_budget,
            t.currency as tender_currency
        ');
        $this->db->from($this->table . ' vq');
        $this->db->join('vendor v', 'vq.id_vendor = v.id_vendor', 'left');
        $this->db->join('tender t', 'vq.id_tender = t.id_tender', 'left');
        $this->db->where('vq.id_tender', $id_tender);
        $this->db->where('vq.submission_status', 'submitted');
        $this->db->order_by('vq.submitted_at', 'ASC');
        
        return $this->db->get()->result();
    }

    /**
     * Get quotation with items for evaluation
     */
    public function get_quotation_with_items_for_evaluation($id_quotation)
    {
        // Get quotation with vendor info
        $this->db->select('
            vq.*,
            v.company_name,
            v.contact_person,
            v.email,
            v.phone,
            v.address,
            v.contact_person as vendor_name,
            v.registration_status as vendor_status,
            v.created_at as vendor_registration_date,
            t.estimated_budget,
            t.currency as tender_currency
        ');
        $this->db->from($this->table . ' vq');
        $this->db->join('vendor v', 'vq.id_vendor = v.id_vendor', 'left');
        $this->db->join('tender t', 'vq.id_tender = t.id_tender', 'left');
        $this->db->where('vq.id_quotation', $id_quotation);
        
        $quotation = $this->db->get()->row();
        
        if (!$quotation) {
            return null;
        }
        
        // Get items if available
        $this->load->model('M_Vendor_Quotation_Items');
        $items_data = $this->M_Vendor_Quotation_Items->get_quotation_with_items($id_quotation);
        
        if ($items_data && !empty($items_data['items'])) {
            $quotation->items = $items_data['items'];
            
            // Merge items data into quotation for evaluation
            $first_item = $items_data['items'][0];
            foreach ($first_item as $key => $value) {
                if (!isset($quotation->$key)) {
                    $quotation->$key = $value;
                }
            }
        }
        
        return $quotation;
    }

    /**
     * Update quotation data
     */
    public function update_quotation($id_quotation, $data)
    {
        $this->db->where('id_quotation', $id_quotation);
        return $this->db->update($this->table, $data);
    }

    /**
     * Count quotations needing review
     */
    public function count_quotations_needing_review()
    {
        $this->db->where('submission_status', 'submitted');
        $this->db->where('(technical_score IS NULL OR financial_score IS NULL)');
        return $this->db->count_all_results($this->table);
    }

    /**
     * Get quotations statistics for dashboard  
     */
    public function get_statistics()
    {
        $stats = array();
        
        // Total quotations
        $stats['total'] = $this->count_all_quotations();
        
        // By status
        $stats['draft'] = $this->count_quotations_by_status('draft');
        $stats['submitted'] = $this->count_quotations_by_status('submitted');
        $stats['evaluated'] = $this->count_evaluated_quotations();
        $stats['winners'] = $this->count_winner_quotations();
        
        // Pending actions
        $stats['need_review'] = $this->count_quotations_needing_review();
        
        return $stats;
    }
}

/* End of file M_quotation.php */
/* Location: ./application/models/M_quotation.php */