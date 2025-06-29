<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_tender extends CI_Model
{
    var $table = 'tender';
    var $id = 'id_tender';

    // Untuk DataTables
    var $column_order = array(
        'tender.id_tender',
        'tender.tender_number',
        'tender.title',
        'tender.jenis_pengadaan',
        'tender.source_type',      // NEW
        'tender.is_public',        // NEW
        'tender.status',
        'tender.submission_deadline'
    );
    var $column_search = array(
        'tender.tender_number',
        'tender.title',
        'tender.jenis_pengadaan',
        'tender.source_type',      // NEW
        'pr_non.pr_number',
        'pr_inv.pr_number'         // NEW for investasi
    );
    var $order = array('tender.created_at' => 'DESC');

    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Get all tenders with PR info
     */
    public function get_all()
    {
        $this->db->select('tender.*, pr.pr_number, pr.document_date, pr.total_pengajuan, user.nama as created_by_name');
        $this->db->from($this->table);
        $this->db->join('pengajuan_pembelian_non_investasi pr', 'pr.id_pengajuan_pembelian_non_investasi = tender.id_pengajuan_pembelian_non_investasi', 'left');
        $this->db->join('user', 'user.user_id = tender.created_by', 'left');
        $this->db->order_by('tender.created_at', 'DESC');

        return $this->db->get()->result();
    }

    /**
     * Get published tenders (for public view)
     */
    public function get_published_tenders()
    {
        $this->db->select('tender.*, pr.pr_number, pr.document_date');
        $this->db->from($this->table);
        $this->db->join('pengajuan_pembelian_non_investasi pr', 'pr.id_pengajuan_pembelian_non_investasi = tender.id_pengajuan_pembelian_non_investasi', 'left');
        $this->db->where_in('tender.status', array('published', 'submission_open'));
        $this->db->where('tender.submission_deadline >', date('Y-m-d H:i:s'));
        $this->db->order_by('tender.submission_deadline', 'ASC');

        return $this->db->get()->result();
    }

    /**
     * Get tender by ID with complete info
     */
    public function get_by_id($id_tender)
    {
        $this->db->select('tender.*, pr.pr_number, pr.document_date, pr.jenis_pengadaan as pr_jenis_pengadaan, pr.total_pengajuan, pr.order_text, pr.delivery_date, user.nama as created_by_name');
        $this->db->from($this->table);
        $this->db->join('pengajuan_pembelian_non_investasi pr', 'pr.id_pengajuan_pembelian_non_investasi = tender.id_pengajuan_pembelian_non_investasi', 'left');
        $this->db->join('user', 'user.user_id = tender.created_by', 'left');
        $this->db->where('tender.id_tender', $id_tender);

        return $this->db->get()->row();
    }

    /**
     * Get tender by PR ID
     */
    public function get_by_pr_id($id_pr)
    {
        $this->db->select('tender.*');
        $this->db->from($this->table);
        $this->db->where('tender.id_pengajuan_pembelian_non_investasi', $id_pr);

        return $this->db->get()->row();
    }

    /**
     * Override insert method with validation
     */
    public function insert($data)
    {
        $this->validate_tender_source($data);
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }

    /**
     * Override update method with validation
     */
    public function update($id_tender, $data)
    {
        // If updating source-related fields, validate
        if (
            isset($data['id_pengajuan_pembelian_investasi']) ||
            isset($data['id_pengajuan_pembelian_non_investasi']) ||
            isset($data['source_type'])
        ) {

            // Get existing data and merge with updates
            $existing = $this->get_by_id($id_tender);
            if ($existing) {
                $merged_data = array_merge((array)$existing, $data);
                $this->validate_tender_source($merged_data);
            }
        }

        $this->db->where($this->id, $id_tender);
        $result = $this->db->update($this->table, $data);
        return $this->db->affected_rows() > 0;
    }

    /**
     * Delete tender
     */
    public function delete($id_tender)
    {
        $this->db->where($this->id, $id_tender);
        $result = $this->db->delete($this->table);
        return $this->db->affected_rows() > 0;
    }

    /**
     * Generate tender number
     */
    public function generate_tender_number()
    {
        $year = date('Y');
        $month = date('m');

        // Format: SPP/001/MM/YYYY
        $this->db->select('tender_number');
        $this->db->from($this->table);
        $this->db->like('tender_number', "SPP/%/$month/$year");
        $this->db->order_by('tender_number', 'DESC');
        $this->db->limit(1);

        $last_tender = $this->db->get()->row();

        if ($last_tender) {
            // Extract number dari format SPP/001/MM/YYYY
            $parts = explode('/', $last_tender->tender_number);
            $last_number = intval($parts[1]);
            $new_number = $last_number + 1;
        } else {
            $new_number = 1;
        }

        return sprintf("SPP/%03d/%s/%s", $new_number, $month, $year);
    }

    /**
     * Generate tender from approved PR
     */
    public function generate_from_pr($id_pr, $created_by)
    {
        // Get PR data
        $this->db->select('*');
        $this->db->from('pengajuan_pembelian_non_investasi');
        $this->db->where('id_pengajuan_pembelian_non_investasi', $id_pr);
        $pr = $this->db->get()->row();

        if (!$pr) {
            return false;
        }

        // Check if PR status is approved
        if ($pr->status !== 'disetujui') {
            return false;
        }

        // Check if tender already exists for this PR
        $existing_tender = $this->get_by_pr_id($id_pr);
        if ($existing_tender) {
            return $existing_tender->id_tender; // Return existing tender ID
        }

        // Create new tender
        $tender_data = array(
            'id_pengajuan_pembelian_non_investasi' => $id_pr,
            'tender_number' => $this->generate_tender_number(),
            'title' => 'Pengadaan ' . ucfirst(str_replace('_', ' ', $pr->jenis_pengadaan)) . ' - ' . $pr->pr_number,
            'description' => $pr->order_text,
            'jenis_pengadaan' => $pr->jenis_pengadaan,
            'estimated_budget' => 0, // Will be updated later if needed
            'status' => 'draft',
            'created_by' => $created_by,
            'created_at' => date('Y-m-d H:i:s')
        );

        return $this->insert($tender_data);
    }

    /**
     * Publish tender
     */
    public function publish_tender($id_tender, $publish_data)
    {
        $update_data = array(
            'status' => 'published',
            'publish_date' => date('Y-m-d H:i:s'),
            'submission_deadline' => $publish_data['submission_deadline'],
            'evaluation_deadline' => $publish_data['evaluation_deadline'],
            'specifications' => $publish_data['specifications'],
            'terms_conditions' => $publish_data['terms_conditions']
        );

        if (isset($publish_data['estimated_budget'])) {
            $update_data['estimated_budget'] = $publish_data['estimated_budget'];
        }

        return $this->update($id_tender, $update_data);
    }

    /**
     * Get tenders available for vendor
     */
    public function get_available_for_vendor($vendor_business_category)
    {
        $categories = explode(',', $vendor_business_category);

        $this->db->select('tender.*, pr.pr_number, pr.document_date');
        $this->db->from($this->table);
        $this->db->join('pengajuan_pembelian_non_investasi pr', 'pr.id_pengajuan_pembelian_non_investasi = tender.id_pengajuan_pembelian_non_investasi', 'left');
        $this->db->where_in('tender.status', array('published', 'submission_open'));
        $this->db->where('tender.submission_deadline >', date('Y-m-d H:i:s'));

        // Filter by vendor's business category
        $category_conditions = array();
        foreach ($categories as $category) {
            $category_conditions[] = "tender.jenis_pengadaan = '" . trim($category) . "'";
        }

        if (!empty($category_conditions)) {
            $this->db->where('(' . implode(' OR ', $category_conditions) . ')');
        }

        $this->db->order_by('tender.submission_deadline', 'ASC');

        return $this->db->get()->result();
    }

    /**
     * Get tender statistics
     */
    public function get_tender_statistics()
    {
        // Total tenders per status
        $this->db->select('status, COUNT(*) as count');
        $this->db->from($this->table);
        $this->db->group_by('status');
        $status_counts = $this->db->get()->result();

        // Total tenders per jenis_pengadaan
        $this->db->select('jenis_pengadaan, COUNT(*) as count');
        $this->db->from($this->table);
        $this->db->group_by('jenis_pengadaan');
        $category_counts = $this->db->get()->result();

        // Active tenders (published and open for submission)
        $this->db->select('COUNT(*) as count');
        $this->db->from($this->table);
        $this->db->where_in('status', array('published', 'submission_open'));
        $this->db->where('submission_deadline >', date('Y-m-d H:i:s'));
        $active_count = $this->db->get()->row()->count;

        return array(
            'status_counts' => $status_counts,
            'category_counts' => $category_counts,
            'active_count' => $active_count,
            'total_tenders' => $this->db->count_all($this->table)
        );
    }

    /**
     * For DataTables server-side processing
     */
    private function _get_datatables_query()
    {
        $this->db->select('tender.*, pr.pr_number, pr.document_date, user.nama as created_by_name');
        $this->db->from($this->table);
        $this->db->join('pengajuan_pembelian_non_investasi pr', 'pr.id_pengajuan_pembelian_non_investasi = tender.id_pengajuan_pembelian_non_investasi', 'left');
        $this->db->join('user', 'user.user_id = tender.created_by', 'left');

        // Search functionality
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

        // Order functionality
        if (isset($_POST['order'])) {
            $this->db->order_by($this->column_order[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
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
        return $query->result();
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

    // TAMBAHKAN METHODS INI KE FILE M_tender.php YANG SUDAH ADA

    /**
     * Get published tenders with filters for public view
     */
    public function get_published_tenders_filtered($category = null, $search = null, $status = null)
    {
        $this->db->select('tender.*, pr.pr_number, pr.document_date, 
                       CASE WHEN COUNT(td.id_document) > 0 THEN 1 ELSE 0 END as has_documents');
        $this->db->from($this->table);
        $this->db->join('pengajuan_pembelian_non_investasi pr', 'pr.id_pengajuan_pembelian_non_investasi = tender.id_pengajuan_pembelian_non_investasi', 'left');
        $this->db->join('tender_documents td', 'td.id_tender = tender.id_tender', 'left');
        $this->db->where_in('tender.status', array('published', 'submission_open'));
        $this->db->where('tender.submission_deadline >', date('Y-m-d H:i:s'));

        // Apply filters
        if ($category && $category != 'all') {
            $this->db->where('tender.jenis_pengadaan', $category);
        }

        if ($search) {
            $this->db->group_start();
            $this->db->like('tender.title', $search);
            $this->db->or_like('tender.tender_number', $search);
            $this->db->or_like('tender.description', $search);
            $this->db->group_end();
        }

        if ($status && $status != 'all') {
            $this->db->where('tender.status', $status);
        }

        $this->db->group_by('tender.id_tender');
        $this->db->order_by('tender.submission_deadline', 'ASC');

        return $this->db->get()->result();
    }

    /**
     * Get tender categories for filter
     */
    public function get_tender_categories()
    {
        $this->db->select('jenis_pengadaan');
        $this->db->from($this->table);
        $this->db->where_in('status', array('published', 'submission_open'));
        $this->db->where('submission_deadline >', date('Y-m-d H:i:s'));
        $this->db->group_by('jenis_pengadaan');
        $this->db->order_by('jenis_pengadaan', 'ASC');

        $result = $this->db->get()->result();

        $categories = array();
        foreach ($result as $row) {
            $categories[] = array(
                'value' => $row->jenis_pengadaan,
                'label' => ucfirst(str_replace('_', ' ', $row->jenis_pengadaan))
            );
        }

        return $categories;
    }

    /**
     * Get public tender statistics
     */
    public function get_public_tender_statistics()
    {
        // Total active tenders
        $this->db->where_in('status', array('published', 'submission_open'));
        $this->db->where('submission_deadline >', date('Y-m-d H:i:s'));
        $total_active = $this->db->count_all_results($this->table);

        // Closing soon (within 7 days)
        $this->db->where_in('status', array('published', 'submission_open'));
        $this->db->where('submission_deadline >', date('Y-m-d H:i:s'));
        $this->db->where('submission_deadline <=', date('Y-m-d H:i:s', strtotime('+7 days')));
        $closing_soon = $this->db->count_all_results($this->table);

        // New this week
        $this->db->where_in('status', array('published', 'submission_open'));
        $this->db->where('publish_date >=', date('Y-m-d H:i:s', strtotime('-7 days')));
        $new_this_week = $this->db->count_all_results($this->table);

        // Total value estimation
        $this->db->select_sum('estimated_budget');
        $this->db->where_in('status', array('published', 'submission_open'));
        $this->db->where('submission_deadline >', date('Y-m-d H:i:s'));
        $budget_result = $this->db->get($this->table)->row();
        $total_budget = $budget_result->estimated_budget ?: 0;

        return array(
            'total_active' => $total_active,
            'closing_soon' => $closing_soon,
            'new_this_week' => $new_this_week,
            'total_budget' => $total_budget
        );
    }

    /**
     * DataTables server-side processing for public tender list
     */
    public function get_datatables_public($category = null, $search = null, $status = null)
    {
        $this->_get_datatables_query_public($category, $search, $status);

        if ($_POST['length'] != -1) {
            $this->db->limit($_POST['length'], $_POST['start']);
        }

        $query = $this->db->get();
        return $query->result();
    }

    public function count_filtered_public()
    {
        $this->_get_datatables_query_public();
        $query = $this->db->get();
        return $query->num_rows();
    }

    public function count_all_public()
    {
        $this->db->where_in('status', array('published', 'submission_open'));
        $this->db->where('submission_deadline >', date('Y-m-d H:i:s'));
        return $this->db->count_all_results($this->table);
    }

    private function _get_datatables_query_public($category = null, $search = null, $status = null)
    {
        $this->db->select('tender.*, pr.pr_number, pr.document_date,
                       CASE WHEN COUNT(td.id_document) > 0 THEN 1 ELSE 0 END as has_documents');
        $this->db->from($this->table);
        $this->db->join('pengajuan_pembelian_non_investasi pr', 'pr.id_pengajuan_pembelian_non_investasi = tender.id_pengajuan_pembelian_non_investasi', 'left');
        $this->db->join('tender_documents td', 'td.id_tender = tender.id_tender', 'left');
        $this->db->where_in('tender.status', array('published', 'submission_open'));
        $this->db->where('tender.submission_deadline >', date('Y-m-d H:i:s'));

        // Apply filters
        if ($category && $category != 'all') {
            $this->db->where('tender.jenis_pengadaan', $category);
        }

        if ($status && $status != 'all') {
            $this->db->where('tender.status', $status);
        }

        // Search
        if (isset($_POST['search']['value']) && $_POST['search']['value']) {
            $search_value = $_POST['search']['value'];
            $this->db->group_start();
            $this->db->like('tender.title', $search_value);
            $this->db->or_like('tender.tender_number', $search_value);
            $this->db->or_like('tender.description', $search_value);
            $this->db->group_end();
        }

        $this->db->group_by('tender.id_tender');
        $this->db->order_by('tender.submission_deadline', 'ASC');
    }

    /**
     * Get tender detail for public view
     */
    public function get_public_tender_detail($id_tender)
    {
        $this->db->select('tender.*, pr.pr_number, pr.document_date, pr.total_pengajuan, 
                       pr.order_text, pr.delivery_date, user.nama as created_by_name');
        $this->db->from($this->table);
        $this->db->join('pengajuan_pembelian_non_investasi pr', 'pr.id_pengajuan_pembelian_non_investasi = tender.id_pengajuan_pembelian_non_investasi', 'left');
        $this->db->join('user', 'user.user_id = tender.created_by', 'left');
        $this->db->where('tender.id_tender', $id_tender);
        $this->db->where_in('tender.status', array('published', 'submission_open'));

        return $this->db->get()->row();
    }

    /**
     * Get tender documents
     */
    public function get_tender_documents($id_tender)
    {
        $this->db->select('*');
        $this->db->from('tender_documents');
        $this->db->where('id_tender', $id_tender);
        $this->db->where('is_public', 1); // Only public documents
        $this->db->order_by('document_type', 'ASC');

        return $this->db->get()->result();
    }

    /**
     * Check vendor eligibility for tender
     */
    public function check_vendor_eligibility($user_id, $jenis_pengadaan)
    {
        $this->db->select('business_category, registration_status');
        $this->db->from('vendor');
        $this->db->where('user_id', $user_id);
        $this->db->where('registration_status', 'active');

        $vendor = $this->db->get()->row();

        if (!$vendor) {
            return false;
        }

        // Check if vendor's business category matches tender category
        $vendor_categories = explode(',', $vendor->business_category);
        return in_array($jenis_pengadaan, $vendor_categories);
    }

    /**
     * Log document download activity
     */
    public function log_document_download($id_tender, $ip_address)
    {
        $log_data = array(
            'id_tender' => $id_tender,
            'download_date' => date('Y-m-d H:i:s'),
            'ip_address' => $ip_address,
            'user_id' => $this->session->userdata('user_id') ?: null
        );

        $this->db->insert('tender_download_log', $log_data);
    }

    /**
     * Get calendar events for tender deadlines
     */
    public function get_tender_calendar_events()
    {
        $this->db->select('id_tender, tender_number, title, submission_deadline, status');
        $this->db->from($this->table);
        $this->db->where_in('status', array('published', 'submission_open'));
        $this->db->where('submission_deadline >', date('Y-m-d'));
        $this->db->where('submission_deadline <=', date('Y-m-d', strtotime('+6 months')));
        $this->db->order_by('submission_deadline', 'ASC');

        return $this->db->get()->result();
    }

    /**
     * Get calendar events within date range
     */
    public function get_calendar_events_range($start, $end)
    {
        $this->db->select('id_tender, tender_number, title, submission_deadline, status');
        $this->db->from($this->table);
        $this->db->where_in('status', array('published', 'submission_open'));
        $this->db->where('submission_deadline >=', $start);
        $this->db->where('submission_deadline <=', $end);
        $this->db->order_by('submission_deadline', 'ASC');

        return $this->db->get()->result();
    }

    /**
     * Get detailed statistics for dashboard
     */
    public function get_detailed_public_statistics()
    {
        $stats = array();

        // Statistics by category
        $this->db->select('jenis_pengadaan, COUNT(*) as count, SUM(estimated_budget) as total_budget');
        $this->db->from($this->table);
        $this->db->where_in('status', array('published', 'submission_open'));
        $this->db->where('submission_deadline >', date('Y-m-d H:i:s'));
        $this->db->group_by('jenis_pengadaan');
        $stats['by_category'] = $this->db->get()->result();

        // Monthly tender count (last 6 months)
        $this->db->select('DATE_FORMAT(publish_date, "%Y-%m") as month, COUNT(*) as count');
        $this->db->from($this->table);
        $this->db->where('publish_date >=', date('Y-m-d', strtotime('-6 months')));
        $this->db->group_by('month');
        $this->db->order_by('month', 'ASC');
        $stats['monthly_trend'] = $this->db->get()->result();

        // Deadline distribution
        $stats['deadline_distribution'] = array(
            'today' => $this->_count_tenders_by_deadline(0, 1),
            'this_week' => $this->_count_tenders_by_deadline(1, 7),
            'this_month' => $this->_count_tenders_by_deadline(7, 30),
            'beyond_month' => $this->_count_tenders_by_deadline(30, 365)
        );

        return $stats;
    }

    /**
     * Private helper for deadline distribution
     */
    private function _count_tenders_by_deadline($from_days, $to_days)
    {
        $this->db->where_in('status', array('published', 'submission_open'));
        $this->db->where('submission_deadline >=', date('Y-m-d H:i:s', strtotime("+{$from_days} days")));
        $this->db->where('submission_deadline <=', date('Y-m-d H:i:s', strtotime("+{$to_days} days")));

        return $this->db->count_all_results($this->table);
    }


    /**
     * Validate tender source data integrity
     */
    private function validate_tender_source($data)
    {
        // Rule 1: Exactly one source must be specified
        $has_investasi = !empty($data['id_pengajuan_pembelian_investasi']);
        $has_non_investasi = !empty($data['id_pengajuan_pembelian_non_investasi']);

        if (($has_investasi && $has_non_investasi) || (!$has_investasi && !$has_non_investasi)) {
            throw new Exception("Exactly one PR source must be specified");
        }

        // Rule 2: source_type must match the actual source
        if ($data['source_type'] === 'investasi' && !$has_investasi) {
            throw new Exception("Source type 'investasi' requires id_pengajuan_pembelian_investasi");
        }

        if ($data['source_type'] === 'non_investasi' && !$has_non_investasi) {
            throw new Exception("Source type 'non_investasi' requires id_pengajuan_pembelian_non_investasi");
        }

        // Rule 3: Public tenders should come from PR Investasi (business rule)
        if ($data['is_public'] && $data['source_type'] !== 'investasi') {
            throw new Exception("Public tenders should be generated from PR Investasi");
        }

        return true;
    }

    /**
     * Generate tender from approved PR Investasi
     */
    public function generate_from_pr_investasi($id_pr_investasi, $created_by)
    {
        // Get PR Investasi data
        $this->db->select('*');
        $this->db->from('pengajuan_pembelian_investasi');
        $this->db->where('id_pengajuan_pembelian_investasi', $id_pr_investasi);
        $pr = $this->db->get()->row();

        if (!$pr) {
            return array('success' => false, 'message' => 'PR Investasi tidak ditemukan');
        }

        // Check if PR is fully approved
        if ($pr->is_approve_direktur != 1) {
            return array('success' => false, 'message' => 'PR Investasi belum disetujui Direktur');
        }

        // Check if tender already exists for this PR Investasi
        $existing_tender = $this->get_by_pr_investasi_id($id_pr_investasi);
        if ($existing_tender) {
            return array(
                'success' => true,
                'message' => 'Tender sudah pernah dibuat untuk PR Investasi ini',
                'tender_id' => $existing_tender->id_tender,
                'tender_number' => $existing_tender->tender_number
            );
        }

        // Create new PUBLIC tender - LENGKAP
        $tender_data = array(
            'id_pengajuan_pembelian_investasi' => $id_pr_investasi,
            'id_pengajuan_pembelian_non_investasi' => NULL,
            'source_type' => 'investasi',
            'is_public' => TRUE,
            'tender_type' => 'public',
            'tender_number' => $this->generate_tender_number(),
            'title' => 'Public Tender - ' . $pr->investasi,
            'description' => $pr->justifikasi,
            'jenis_pengadaan' => $pr->jenis_pengadaan,
            'estimated_budget' => $pr->nilai_investasi,
            'status' => 'published',
            'publish_date' => date('Y-m-d H:i:s'), // TAMBAH INI
            'submission_deadline' => date('Y-m-d H:i:s', strtotime('+30 days')), // TAMBAH INI - 30 hari
            'evaluation_deadline' => date('Y-m-d H:i:s', strtotime('+37 days')), // TAMBAH INI - 7 hari setelah submission
            'currency' => 'IDR', // TAMBAH INI
            'specifications' => 'Spesifikasi teknis akan ditentukan berdasarkan kebutuhan: ' . $pr->justifikasi, // TAMBAH INI
            'terms_conditions' => 'Syarat dan ketentuan sesuai dengan peraturan pengadaan barang/jasa yang berlaku.', // TAMBAH INI
            'created_by' => $created_by,
            'created_at' => date('Y-m-d H:i:s')
        );

        try {
            $this->validate_tender_source($tender_data);
            $tender_id = $this->insert($tender_data);

            return array(
                'success' => true,
                'message' => 'Public tender berhasil dibuat dan dipublikasi dari PR Investasi',
                'tender_id' => $tender_id,
                'tender_number' => $tender_data['tender_number'],
                'submission_deadline' => $tender_data['submission_deadline'] // TAMBAH INFO DEADLINE
            );
        } catch (Exception $e) {
            return array('success' => false, 'message' => $e->getMessage());
        }
    }

    /**
     * Generate tender from approved PR Non-Investasi (existing logic, modified)
     */
    public function generate_from_pr_non_investasi($id_pr_non_investasi, $created_by)
    {
        // Get PR Non-Investasi data
        $this->db->select('*');
        $this->db->from('pengajuan_pembelian_non_investasi');
        $this->db->where('id_pengajuan_pembelian_non_investasi', $id_pr_non_investasi);
        $pr = $this->db->get()->row();

        if (!$pr) {
            return array('success' => false, 'message' => 'PR Non-Investasi tidak ditemukan');
        }

        // Check if PR status is approved
        if ($pr->status !== 'disetujui') {
            return array('success' => false, 'message' => 'PR Non-Investasi belum disetujui');
        }

        // Check if tender already exists for this PR Non-Investasi
        $existing_tender = $this->get_by_pr_id($id_pr_non_investasi);
        if ($existing_tender) {
            return array(
                'success' => true,
                'message' => 'Tender sudah pernah dibuat untuk PR Non-Investasi ini',
                'tender_id' => $existing_tender->id_tender,
                'tender_number' => $existing_tender->tender_number
            );
        }

        // Create new INTERNAL tender - LENGKAP
        $tender_data = array(
            'id_pengajuan_pembelian_investasi' => NULL,
            'id_pengajuan_pembelian_non_investasi' => $id_pr_non_investasi,
            'source_type' => 'non_investasi',
            'is_public' => FALSE,
            'tender_type' => 'internal',
            'tender_number' => $this->generate_tender_number(),
            'title' => 'Internal Tender - ' . ucfirst(str_replace('_', ' ', $pr->jenis_pengadaan)),
            'description' => $pr->order_text,
            'jenis_pengadaan' => $pr->jenis_pengadaan,
            'estimated_budget' => $pr->total_pengajuan,
            'status' => 'published',
            'publish_date' => date('Y-m-d H:i:s'),
            'submission_deadline' => date('Y-m-d H:i:s', strtotime('+14 days')), // 14 hari untuk internal
            'evaluation_deadline' => date('Y-m-d H:i:s', strtotime('+21 days')), // 21 hari total
            'currency' => 'IDR',
            'specifications' => 'Spesifikasi: ' . $pr->order_text,
            'terms_conditions' => 'Syarat dan ketentuan pengadaan internal sesuai prosedur perusahaan.',
            'created_by' => $created_by,
            'created_at' => date('Y-m-d H:i:s')
        );

        try {
            $this->validate_tender_source($tender_data);
            $tender_id = $this->insert($tender_data);

            return array(
                'success' => true,
                'message' => 'Internal tender berhasil dibuat dan dipublikasi dari PR Non-Investasi',
                'tender_id' => $tender_id,
                'tender_number' => $tender_data['tender_number'],
                'submission_deadline' => $tender_data['submission_deadline']
            );
        } catch (Exception $e) {
            return array('success' => false, 'message' => $e->getMessage());
        }
    }

    /**
     * Get tender by PR Investasi ID
     */
    public function get_by_pr_investasi_id($id_pr_investasi)
    {
        $this->db->select('tender.*');
        $this->db->from($this->table);
        $this->db->where('tender.id_pengajuan_pembelian_investasi', $id_pr_investasi);

        return $this->db->get()->row();
    }

    /**
     * Get all tenders with enhanced PR info (both types)
     */
    public function get_all_enhanced()
    {
        $this->db->select('
        tender.*,
        pr_non.pr_number as non_investasi_pr_number,
        pr_non.document_date as non_investasi_document_date,
        pr_non.total_pengajuan as non_investasi_total,
        pr_inv.pr_number as investasi_pr_number,
        pr_inv.investasi as investasi_name,
        pr_inv.nilai_investasi as investasi_total,
        user.nama as created_by_name
    ');
        $this->db->from($this->table);
        $this->db->join(
            'pengajuan_pembelian_non_investasi pr_non',
            'pr_non.id_pengajuan_pembelian_non_investasi = tender.id_pengajuan_pembelian_non_investasi',
            'left'
        );
        $this->db->join(
            'pengajuan_pembelian_investasi pr_inv',
            'pr_inv.id_pengajuan_pembelian_investasi = tender.id_pengajuan_pembelian_investasi',
            'left'
        );
        $this->db->join('user', 'user.user_id = tender.created_by', 'left');
        $this->db->order_by('tender.created_at', 'DESC');

        return $this->db->get()->result();
    }

    /**
     * Get published PUBLIC tenders (for vendor portal)
     */
    public function get_public_tenders()
    {
        $this->db->select('
        tender.*,
        pr_inv.investasi as investasi_name,
        pr_inv.nilai_investasi as investasi_total
    ');
        $this->db->from($this->table);
        $this->db->join(
            'pengajuan_pembelian_investasi pr_inv',
            'pr_inv.id_pengajuan_pembelian_investasi = tender.id_pengajuan_pembelian_investasi',
            'left'
        );
        $this->db->where('tender.is_public', TRUE);
        $this->db->where_in('tender.status', array('published', 'submission_open'));
        $this->db->where('tender.submission_deadline >', date('Y-m-d H:i:s'));
        $this->db->order_by('tender.submission_deadline', 'ASC');

        return $this->db->get()->result();
    }

    /**
     * Get internal tenders (for admin view)
     */
    public function get_internal_tenders()
    {
        $this->db->select('
        tender.*,
        pr_non.pr_number as non_investasi_pr_number,
        pr_non.total_pengajuan as non_investasi_total
    ');
        $this->db->from($this->table);
        $this->db->join(
            'pengajuan_pembelian_non_investasi pr_non',
            'pr_non.id_pengajuan_pembelian_non_investasi = tender.id_pengajuan_pembelian_non_investasi',
            'left'
        );
        $this->db->where('tender.is_public', FALSE);
        $this->db->order_by('tender.created_at', 'DESC');

        return $this->db->get()->result();
    }

    /**
     * SIMPLE DATATABLES - Tambahkan ke M_tender.php
     */

    // Kolom untuk DataTables Simple
    var $column_order_simple = array(
        'tender.id_tender',
        'tender.tender_number',
        'tender.title',
        'tender.jenis_pengadaan',
        'tender.estimated_budget',
        'tender.status',
        'tender.submission_deadline',
        'tender.created_at'
    );

    var $column_search_simple = array(
        'tender.tender_number',
        'tender.title',
        'tender.jenis_pengadaan',
        'tender.status'
    );

    /**
     * Get datatables simple
     */
    public function get_datatables_simple()
    {
        $this->_get_datatables_query_simple();
        if ($_POST['length'] != -1) {
            $this->db->limit($_POST['length'], $_POST['start']);
        }
        $query = $this->db->get();
        return $query->result();
    }

    public function count_filtered_simple()
    {
        $this->_get_datatables_query_simple();
        $query = $this->db->get();
        return $query->num_rows();
    }

    public function count_all_simple()
    {
        $this->db->from($this->table);
        return $this->db->count_all_results();
    }

    private function _get_datatables_query_simple()
    {
        // Query sederhana tanpa JOIN
        $this->db->select('tender.*');
        $this->db->from($this->table);

        // Search functionality
        $i = 0;
        foreach ($this->column_search_simple as $item) {
            if ($_POST['search']['value']) {
                if ($i === 0) {
                    $this->db->group_start();
                    $this->db->like($item, $_POST['search']['value']);
                } else {
                    $this->db->or_like($item, $_POST['search']['value']);
                }

                if (count($this->column_search_simple) - 1 == $i) {
                    $this->db->group_end();
                }
            }
            $i++;
        }

        // Order functionality
        if (isset($_POST['order'])) {
            $this->db->order_by($this->column_order_simple[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
        } else {
            $this->db->order_by('tender.created_at', 'DESC');
        }
    }

    // Kolom untuk DataTables Admin
    var $column_order_admin = array(
        'tender.id_tender',
        'tender.tender_number',
        'tender.title',
        'pr_non.pr_number',        // PR Number
        'tender.jenis_pengadaan',  // Kategori
        'tender.estimated_budget', // Budget
        'tender.submission_deadline', // Deadline
        'tender.status',           // Status
        'tender.created_at'        // Dibuat
    );

    var $column_search_admin = array(
        'tender.tender_number',
        'tender.title',
        'pr_non.pr_number',
        'tender.jenis_pengadaan',
        'tender.status'
    );

    /**
     * Get datatables for admin (show all tenders) - WORKING VERSION
     */
    public function get_datatables_admin()
    {
        try {
            $this->_get_datatables_query_admin();
            if ($_POST['length'] != -1) {
                $this->db->limit($_POST['length'], $_POST['start']);
            }
            $query = $this->db->get();
            return $query->result();
        } catch (Exception $e) {
            // Fallback ke query simple jika error
            log_message('error', 'get_datatables_admin error: ' . $e->getMessage());
            return $this->get_datatables_admin_simple();
        }
    }

    /**
     * Count filtered records for admin datatables
     */
    public function count_filtered_admin()
    {
        try {
            $this->_get_datatables_query_admin();
            $query = $this->db->get();
            return $query->num_rows();
        } catch (Exception $e) {
            return $this->count_filtered_admin_simple();
        }
    }

    /**
     * Count all records for admin datatables
     */
    public function count_all_admin()
    {
        $this->db->from($this->table);
        return $this->db->count_all_results();
    }

    /**
     * Private method untuk build query admin datatables
     */
    private function _get_datatables_query_admin()
    {
        // Select dengan JOIN yang aman - hanya gunakan tabel yang pasti ada
        $this->db->select('
            tender.*,
            pr_non.pr_number,
            pr_non.document_date as pr_date,
            pr_non.total_pengajuan,
            user.nama as created_by_name
        ');

        $this->db->from($this->table);

        // JOIN hanya dengan tabel yang sudah terbukti ada
        $this->db->join(
            'pengajuan_pembelian_non_investasi pr_non',
            'pr_non.id_pengajuan_pembelian_non_investasi = tender.id_pengajuan_pembelian_non_investasi',
            'left'
        );

        $this->db->join(
            'user',
            'user.user_id = tender.created_by',
            'left'
        );

        // Apply filters dari POST data
        $this->_apply_admin_filters();

        // Search functionality
        $i = 0;
        foreach ($this->column_search_admin as $item) {
            if (!empty($_POST['search']['value'])) {
                if ($i === 0) {
                    $this->db->group_start();
                    $this->db->like($item, $_POST['search']['value']);
                } else {
                    $this->db->or_like($item, $_POST['search']['value']);
                }

                if (count($this->column_search_admin) - 1 == $i) {
                    $this->db->group_end();
                }
            }
            $i++;
        }

        // Order functionality
        if (isset($_POST['order'])) {
            $order_column = $_POST['order']['0']['column'];
            $order_direction = $_POST['order']['0']['dir'];

            if (isset($this->column_order_admin[$order_column])) {
                $this->db->order_by($this->column_order_admin[$order_column], $order_direction);
            }
        } else {
            // Default order
            $this->db->order_by('tender.created_at', 'DESC');
        }
    }

    /**
     * Apply filters untuk admin datatables
     */
    private function _apply_admin_filters()
    {
        // Filter by Status
        if (!empty($_POST['filter_status'])) {
            $this->db->where('tender.status', $_POST['filter_status']);
        }

        // Filter by Category/Jenis Pengadaan
        if (!empty($_POST['filter_category'])) {
            $this->db->where('tender.jenis_pengadaan', $_POST['filter_category']);
        }

        // Filter by Date Range
        if (!empty($_POST['filter_date_from'])) {
            $this->db->where('DATE(tender.created_at) >=', $_POST['filter_date_from']);
        }

        if (!empty($_POST['filter_date_to'])) {
            $this->db->where('DATE(tender.created_at) <=', $_POST['filter_date_to']);
        }
    }

    /**
     * FALLBACK - Method admin simple jika query kompleks gagal
     */
    public function get_datatables_admin_simple()
    {
        $this->_get_datatables_query_admin_simple();
        if ($_POST['length'] != -1) {
            $this->db->limit($_POST['length'], $_POST['start']);
        }
        $query = $this->db->get();
        return $query->result();
    }

    public function count_filtered_admin_simple()
    {
        $this->_get_datatables_query_admin_simple();
        $query = $this->db->get();
        return $query->num_rows();
    }

    private function _get_datatables_query_admin_simple()
    {
        // Query tanpa JOIN - hanya tabel tender
        $this->db->select('tender.*');
        $this->db->from($this->table);

        // Apply filters
        $this->_apply_admin_filters_simple();

        // Search functionality - hanya pada kolom tender
        if (!empty($_POST['search']['value'])) {
            $search = $_POST['search']['value'];
            $this->db->group_start();
            $this->db->like('tender.tender_number', $search);
            $this->db->or_like('tender.title', $search);
            $this->db->or_like('tender.jenis_pengadaan', $search);
            $this->db->or_like('tender.status', $search);
            $this->db->group_end();
        }

        // Order functionality
        if (isset($_POST['order'])) {
            $order_column = $_POST['order']['0']['column'];
            $order_direction = $_POST['order']['0']['dir'];

            $simple_columns = array(
                0 => 'tender.id_tender',
                1 => 'tender.tender_number',
                2 => 'tender.title',
                3 => 'tender.jenis_pengadaan',
                4 => 'tender.estimated_budget',
                5 => 'tender.submission_deadline',
                6 => 'tender.status',
                7 => 'tender.created_at'
            );

            if (isset($simple_columns[$order_column])) {
                $this->db->order_by($simple_columns[$order_column], $order_direction);
            }
        } else {
            $this->db->order_by('tender.created_at', 'DESC');
        }
    }

    private function _apply_admin_filters_simple()
    {
        // Filter sederhana tanpa JOIN
        if (!empty($_POST['filter_status'])) {
            $this->db->where('tender.status', $_POST['filter_status']);
        }

        if (!empty($_POST['filter_category'])) {
            $this->db->where('tender.jenis_pengadaan', $_POST['filter_category']);
        }

        if (!empty($_POST['filter_date_from'])) {
            $this->db->where('DATE(tender.created_at) >=', $_POST['filter_date_from']);
        }

        if (!empty($_POST['filter_date_to'])) {
            $this->db->where('DATE(tender.created_at) <=', $_POST['filter_date_to']);
        }
    }

    /**
     * Count quotations for a tender
     */
    public function count_quotations($id_tender)
    {
        // Cek apakah tabel vendor_quotations ada
        if ($this->db->table_exists('vendor_quotations')) {
            $this->db->where('id_tender', $id_tender);
            $this->db->where('submission_status', 'submitted');
            return $this->db->count_all_results('vendor_quotations');
        }

        // Jika tabel tidak ada, return 0
        return 0;
    }

    /**
     * Get tender quotations for detail view
     */
    public function get_tender_quotations($id_tender)
    {
        if ($this->db->table_exists('vendor_quotations')) {
            $this->db->select('vq.*, v.company_name, v.contact_person, v.email');
            $this->db->from('vendor_quotations vq');
            $this->db->join('vendor v', 'v.id_vendor = vq.id_vendor', 'left');
            $this->db->where('vq.id_tender', $id_tender);
            $this->db->order_by('vq.total_price', 'ASC');

            return $this->db->get()->result();
        }

        return array();
    }

    // /**
    //  * Get tender documents - dengan fallback
    //  */
    // public function get_tender_documents($id_tender)
    // {
    //     if ($this->db->table_exists('tender_documents')) {
    //         $this->db->select('*');
    //         $this->db->from('tender_documents');
    //         $this->db->where('id_tender', $id_tender);
    //         $this->db->order_by('created_at', 'ASC');

    //         return $this->db->get()->result();
    //     }

    //     return array();
    // }

    // /**
    //  * Override get_tender_statistics dengan format yang kompatibel
    //  */
    // public function get_tender_statistics()
    // {
    //     $stats = array();

    //     // Total tenders
    //     $stats['total_tenders'] = $this->db->count_all($this->table);

    //     // Count by status - set default values first
    //     $stats['draft_count'] = 0;
    //     $stats['published_count'] = 0;
    //     $stats['submission_open_count'] = 0;
    //     $stats['evaluation_count'] = 0;
    //     $stats['awarded_count'] = 0;
    //     $stats['cancelled_count'] = 0;

    //     // Get actual counts
    //     $this->db->select('status, COUNT(*) as count');
    //     $this->db->from($this->table);
    //     $this->db->group_by('status');
    //     $status_result = $this->db->get()->result();

    //     // Fill actual counts
    //     foreach ($status_result as $row) {
    //         $stats[$row->status . '_count'] = $row->count;
    //     }

    //     // Active tenders (published dan submission_open)
    //     $this->db->where_in('status', array('published', 'submission_open'));
    //     $this->db->where('submission_deadline >', date('Y-m-d H:i:s'));
    //     $stats['active_count'] = $this->db->count_all_results($this->table);

    //     return $stats;
    // }

    /**
     * Method untuk cek struktur tabel - debugging
     */
    public function check_table_structure()
    {
        $result = array();

        // Cek tabel tender
        $result['tender'] = $this->db->list_fields('tender');

        // Cek tabel pengajuan_pembelian_non_investasi
        if ($this->db->table_exists('pengajuan_pembelian_non_investasi')) {
            $result['pr_non_investasi'] = $this->db->list_fields('pengajuan_pembelian_non_investasi');
        } else {
            $result['pr_non_investasi'] = 'TABLE_NOT_EXISTS';
        }

        // Cek tabel pengajuan_pembelian_investasi
        if ($this->db->table_exists('pengajuan_pembelian_investasi')) {
            $result['pr_investasi'] = $this->db->list_fields('pengajuan_pembelian_investasi');
        } else {
            $result['pr_investasi'] = 'TABLE_NOT_EXISTS';
        }

        // Cek tabel user
        if ($this->db->table_exists('user')) {
            $result['user'] = $this->db->list_fields('user');
        } else {
            $result['user'] = 'TABLE_NOT_EXISTS';
        }

        // Cek tabel vendor_quotations
        if ($this->db->table_exists('vendor_quotations')) {
            $result['vendor_quotations'] = $this->db->list_fields('vendor_quotations');
        } else {
            $result['vendor_quotations'] = 'TABLE_NOT_EXISTS';
        }

        return $result;
    }

    /**
     * Test method untuk debugging
     */
    public function test_admin_datatables()
    {
        // Set minimal POST data untuk testing
        $_POST['start'] = 0;
        $_POST['length'] = 5;
        $_POST['search'] = array('value' => '');
        $_POST['order'] = array(array('column' => 8, 'dir' => 'desc'));

        try {
            $result = $this->get_datatables_admin();
            $count_all = $this->count_all_admin();
            $count_filtered = $this->count_filtered_admin();

            return array(
                'status' => 'success',
                'data_count' => count($result),
                'total_records' => $count_all,
                'filtered_records' => $count_filtered,
                'sample_data' => $result,
                'last_query' => $this->db->last_query()
            );
        } catch (Exception $e) {
            return array(
                'status' => 'error',
                'message' => $e->getMessage(),
                'last_query' => $this->db->last_query()
            );
        }
    }

    // Kolom untuk DataTables Vendor
    var $column_order_vendor = array(
        'tender.id_tender',
        'tender.tender_number',
        'tender.title',
        'tender.jenis_pengadaan',
        'tender.estimated_budget',
        'tender.submission_deadline',
        'vq.submission_status',
        'tender.publish_date'
    );

    var $column_search_vendor = array(
        'tender.tender_number',
        'tender.title',
        'tender.jenis_pengadaan'
    );

    /**
     * Get datatables for vendor (filtered by business category)
     */
    public function get_datatables_vendor($vendor_business_category, $vendor_id = null)
    {
        $this->_get_datatables_query_vendor($vendor_business_category, $vendor_id);
        if ($_POST['length'] != -1) {
            $this->db->limit($_POST['length'], $_POST['start']);
        }
        $query = $this->db->get();
        return $query->result();
    }

    public function count_filtered_vendor($vendor_business_category, $vendor_id = null)
    {
        $this->_get_datatables_query_vendor($vendor_business_category, $vendor_id);
        $query = $this->db->get();
        return $query->num_rows();
    }

    public function count_all_vendor($vendor_business_category, $vendor_id = null)
    {
        $this->_get_datatables_basic_vendor($vendor_business_category, $vendor_id);
        return $this->db->count_all_results();
    }

    /**
     * DataTables query untuk vendor dengan filter business category
     */
    private function _get_datatables_query_vendor($vendor_business_category, $vendor_id = null)
    {
        $this->_get_datatables_basic_vendor($vendor_business_category, $vendor_id);

        // Search functionality
        $i = 0;
        foreach ($this->column_search_vendor as $item) {
            if ($_POST['search']['value']) {
                if ($i === 0) {
                    $this->db->group_start();
                    $this->db->like($item, $_POST['search']['value']);
                } else {
                    $this->db->or_like($item, $_POST['search']['value']);
                }

                if (count($this->column_search_vendor) - 1 == $i) {
                    $this->db->group_end();
                }
            }
            $i++;
        }

        // Order functionality
        if (isset($_POST['order'])) {
            $this->db->order_by($this->column_order_vendor[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
        } else {
            $this->db->order_by('tender.submission_deadline', 'ASC');
        }
    }

    /**
     * Basic query untuk vendor tender list
     */
    private function _get_datatables_basic_vendor($vendor_business_category, $vendor_id = null)
    {
        // Main query dengan LEFT JOIN ke vendor_quotation untuk cek status
        $this->db->select('tender.*, 
                       pr.pr_number, 
                       pr.document_date,
                       COALESCE(vq.submission_status, "not_submitted") as quotation_status,
                       vq.id_quotation,
                       vq.total_price as quotation_price,
                       vq.submitted_at as quotation_submitted_at,
                       vq.is_winner');

        $this->db->from('tender');
        $this->db->join(
            'pengajuan_pembelian_non_investasi pr',
            'pr.id_pengajuan_pembelian_non_investasi = tender.id_pengajuan_pembelian_non_investasi',
            'left'
        );

        // LEFT JOIN untuk cek status quotation vendor ini
        if ($vendor_id) {
            $this->db->join(
                'vendor_quotation vq',
                'vq.id_tender = tender.id_tender AND vq.id_vendor = ' . (int)$vendor_id,
                'left'
            );
        } else {
            $this->db->join(
                'vendor_quotation vq',
                'vq.id_tender = tender.id_tender',
                'left'
            );
        }

        // Filter: hanya tender yang published/open
        $this->db->where_in('tender.status', array('published', 'submission_open'));

        // Filter: deadline belum lewat
        $this->db->where('tender.submission_deadline >', date('Y-m-d H:i:s'));

        // Filter: sesuai business category vendor
        if ($vendor_business_category) {
            $categories = explode(',', $vendor_business_category);
            $category_conditions = array();

            foreach ($categories as $category) {
                $category_conditions[] = "tender.jenis_pengadaan = '" . trim($category) . "'";
            }

            if (!empty($category_conditions)) {
                $this->db->where('(' . implode(' OR ', $category_conditions) . ')');
            }
        }

        // Filter tambahan dari POST (untuk filter UI)
        if (isset($_POST['filter_category']) && $_POST['filter_category'] != '') {
            $this->db->where('tender.jenis_pengadaan', $_POST['filter_category']);
        }

        if (isset($_POST['filter_deadline']) && $_POST['filter_deadline'] != '') {
            $deadline_filter = $_POST['filter_deadline'];
            $now = date('Y-m-d H:i:s');

            switch ($deadline_filter) {
                case 'urgent':
                    // Kurang dari 1 hari
                    $this->db->where('tender.submission_deadline <=', date('Y-m-d H:i:s', strtotime('+1 day')));
                    break;
                case 'soon':
                    // 1-3 hari
                    $this->db->where('tender.submission_deadline >', date('Y-m-d H:i:s', strtotime('+1 day')));
                    $this->db->where('tender.submission_deadline <=', date('Y-m-d H:i:s', strtotime('+3 days')));
                    break;
                case 'normal':
                    // Lebih dari 3 hari
                    $this->db->where('tender.submission_deadline >', date('Y-m-d H:i:s', strtotime('+3 days')));
                    break;
            }
        }

        if (isset($_POST['filter_status']) && $_POST['filter_status'] != '') {
            $status_filter = $_POST['filter_status'];

            switch ($status_filter) {
                case 'not_submitted':
                    $this->db->where('(vq.submission_status IS NULL OR vq.submission_status = "draft")');
                    break;
                case 'submitted':
                    $this->db->where('vq.submission_status', 'submitted');
                    break;
                case 'winner':
                    $this->db->where('vq.is_winner', 1);
                    break;
            }
        }
    }

    /**
     * Get available tender categories for vendor
     */
    public function get_categories_for_vendor($vendor_business_category)
    {
        $categories = array();

        if ($vendor_business_category) {
            $vendor_categories = explode(',', $vendor_business_category);

            foreach ($vendor_categories as $category) {
                $category = trim($category);
                switch ($category) {
                    case 'barang':
                        $categories[] = array('value' => 'barang', 'label' => 'Pengadaan Barang');
                        break;
                    case 'jasa_konsultasi':
                        $categories[] = array('value' => 'jasa_konsultasi', 'label' => 'Jasa Konsultasi');
                        break;
                    case 'jasa_kontruksi':
                        $categories[] = array('value' => 'jasa_kontruksi', 'label' => 'Jasa Konstruksi');
                        break;
                }
            }
        }

        return $categories;
    }

    /**
     * Get tender detail for vendor view
     */
    public function get_tender_detail_for_vendor($id_tender, $vendor_id)
    {
        $this->db->select('tender.*, 
                       pr.pr_number, 
                       pr.document_date, 
                       pr.order_text,
                       pr.total_pengajuan,
                       user.nama as created_by_name,
                       vq.submission_status as quotation_status,
                       vq.id_quotation,
                       vq.total_price as quotation_price,
                       vq.submitted_at as quotation_submitted_at');

        $this->db->from('tender');
        $this->db->join(
            'pengajuan_pembelian_non_investasi pr',
            'pr.id_pengajuan_pembelian_non_investasi = tender.id_pengajuan_pembelian_non_investasi',
            'left'
        );
        $this->db->join('user', 'user.user_id = tender.created_by', 'left');
        $this->db->join(
            'vendor_quotation vq',
            'vq.id_tender = tender.id_tender AND vq.id_vendor = ' . (int)$vendor_id,
            'left'
        );

        $this->db->where('tender.id_tender', $id_tender);
        $this->db->where_in('tender.status', array('published', 'submission_open'));

        return $this->db->get()->row();
    }

    /**
     * Check if vendor can access this tender
     */
    public function check_vendor_tender_access($id_tender, $vendor_business_category)
    {
        $this->db->select('jenis_pengadaan, status, submission_deadline');
        $this->db->where('id_tender', $id_tender);
        $this->db->where_in('status', array('published', 'submission_open'));
        $tender = $this->db->get('tender')->row();

        if (!$tender) {
            return array('status' => false, 'message' => 'Tender tidak ditemukan atau tidak aktif');
        }

        // Check kategori bisnis
        $vendor_categories = explode(',', $vendor_business_category);
        if (!in_array($tender->jenis_pengadaan, $vendor_categories)) {
            return array('status' => false, 'message' => 'Tender tidak sesuai dengan kategori bisnis Anda');
        }

        // Check deadline
        if (strtotime($tender->submission_deadline) <= time()) {
            return array('status' => false, 'message' => 'Batas waktu submission telah berakhir');
        }

        return array('status' => true, 'message' => 'Akses diizinkan');
    }

    /**
     * Get vendor dashboard statistics
     */
    public function get_vendor_tender_stats($vendor_id)
    {
        // Total tenders available untuk vendor ini
        $this->db->select('COUNT(*) as total_available');
        $this->db->from('tender t');
        $this->db->join('vendor v', 'FIND_IN_SET(t.jenis_pengadaan, v.business_category) > 0 AND v.id_vendor = ' . (int)$vendor_id);
        $this->db->where_in('t.status', array('published', 'submission_open'));
        $this->db->where('t.submission_deadline >', date('Y-m-d H:i:s'));
        $available = $this->db->get()->row()->total_available;

        // Total quotations yang sudah di-submit
        $this->db->select('COUNT(*) as total_submitted');
        $this->db->from('vendor_quotation');
        $this->db->where('id_vendor', $vendor_id);
        $this->db->where('submission_status', 'submitted');
        $submitted = $this->db->get()->row()->total_submitted;

        // Total menang
        $this->db->select('COUNT(*) as total_won');
        $this->db->from('vendor_quotation');
        $this->db->where('id_vendor', $vendor_id);
        $this->db->where('is_winner', 1);
        $won = $this->db->get()->row()->total_won;

        // Draft quotations
        $this->db->select('COUNT(*) as total_draft');
        $this->db->from('vendor_quotation');
        $this->db->where('id_vendor', $vendor_id);
        $this->db->where('submission_status', 'draft');
        $draft = $this->db->get()->row()->total_draft;

        return array(
            'available_tenders' => $available,
            'submitted_quotations' => $submitted,
            'won_tenders' => $won,
            'draft_quotations' => $draft
        );
    }
}

/* End of file M_tender.php */
/* Location: ./application/models/M_tender.php */