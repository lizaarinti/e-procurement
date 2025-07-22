<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * VENDOR QUOTATION CONTROLLER - COMPLETE VERSION
 * File: application/controllers/Vendor_quotation.php
 * Handles quotation submission, editing, and management for vendors
 */

class Vendor_quotation extends CI_Controller 
{
    public $data = [];

    public function __construct()
    {
        parent::__construct();
        is_logged_in();
        
        // Only allow vendor (role_id = 5)
        if ($this->session->userdata('role_id') != 5) {
            show_404();
        }
        
        $this->load->model('M_tender');
        $this->load->model('M_vendor');
        $this->load->model('M_Quotation', 'M_quotation');
        $this->load->model('M_Vendor_Quotation_Items', 'M_quotation_items');
        $this->load->model('App');
        $this->load->library('upload');
        $this->load->library('form_validation');
        $this->load->helper('text'); // ← Tambahkan ini
    }

    /**
     * Vendor quotation list page
     */
    public function index()
    {
        $vendor = $this->M_vendor->get_by_user_id($this->session->userdata('user_id'));
        
        if (!$vendor) {
            show_404();
        }
        

        // Get quotations for this vendor
        $quotations = $this->M_quotation->get_by_vendor($vendor->id_vendor);

        $this->data['title'] = 'Daftar Quotation';
        $this->data['app'] = $this->App->aplikasi();
        $this->data['m'] = 'Quotation';
        $this->data['ml'] = 'Daftar Quotation';
        $this->data['vendor'] = $vendor;
        $this->data['quotations'] = $quotations;

        $this->template->load('templates/master', 'vendor/quotation/list_quotation', $this->data);
    }

    /**
     * Create new quotation for specific tender
     */
    public function create($id_tender)
    {
        $vendor = $this->M_vendor->get_by_user_id($this->session->userdata('user_id'));
        
        if (!$vendor) {
            show_404();
        }

        // Check if vendor is active
        if ($vendor->registration_status !== 'active') {
            $this->session->set_flashdata('message', 
                '<div class="alert alert-warning">Akun vendor Anda belum aktif. Silakan hubungi administrator.</div>');
            redirect('vendor_tender');
        }

        // Get tender detail
        $tender = $this->M_tender->get_tender_detail_for_vendor($id_tender, $vendor->id_vendor);
        if (!$tender) {
            $this->session->set_flashdata('message', 
                '<div class="alert alert-danger">Tender tidak ditemukan atau Anda tidak memiliki akses.</div>');
            redirect('vendor_tender');
        }

        // Check tender deadline
        if (strtotime($tender->submission_deadline) < time()) {
            $this->session->set_flashdata('message', 
                '<div class="alert alert-danger">Batas waktu submission tender sudah habis.</div>');
            redirect('vendor_tender');
        }

        // Check if quotation already exists
        if ($tender->jenis_pengadaan === 'jasa_konsultasi') {
            $existing_quotation = $this->M_quotation->get_by_tender_vendor($id_tender, $vendor->id_vendor);
            
            // If consultation quotation exists, also get the service phases
            if ($existing_quotation) {
                $this->db->where('id_quotation', $existing_quotation->id_quotation);
                $this->db->order_by('phase_order', 'ASC');
                $services = $this->db->get('vendor_quotation_services')->result();
                
                $existing_quotation = [
                    'quotation' => $existing_quotation,
                    'services' => $services
                ];
            }
        } else {
            $existing_quotation = $this->M_quotation_items->get_quotation_by_vendor_tender($vendor->id_vendor, $id_tender);
        }

        $this->data['title'] = 'Submit Quotation - ' . ($tender->tender_number ?: 'N/A');
        $this->data['app'] = $this->App->aplikasi();
        $this->data['m'] = 'Quotation';
        $this->data['ml'] = 'Submit Quotation';
        $this->data['tender'] = $tender;
        $this->data['vendor'] = $vendor;
        $this->data['quotation_data'] = $existing_quotation;

        // Choose appropriate view based on tender type
        if ($tender->jenis_pengadaan === 'jasa_konsultasi' || $tender->jenis_pengadaan === 'jasa_konstruksi' || $tender->jenis_pengadaan === 'jasa_kontruksi') {
            // TEMPORARY FIX for Laragon: Use the same view for all types
            // TODO: Fix the consultation view loading issue in Windows
            log_message('debug', 'Loading consultation quotation view for jenis: ' . $tender->jenis_pengadaan);
            
            // For now, use the regular quotation view until the Windows path issue is resolved
            $this->template->load('templates/master', 'vendor/quotation/create_quotation', $this->data);
            
            // Original code - uncomment when file issue is fixed:
            // $this->template->load('templates/master', 'vendor/quotation/create_quotation_consultation', $this->data);
        } else {
            $this->template->load('templates/master', 'vendor/quotation/create_quotation', $this->data);
        }
    }

    /**
     * Store new quotation (handle POST from create form)
     */
    public function store($id_tender)
    {
        $vendor = $this->M_vendor->get_by_user_id($this->session->userdata('user_id'));
        
        if (!$vendor) {
            show_404();
        }

        // Check if vendor is active
        if ($vendor->registration_status !== 'active') {
            $this->session->set_flashdata('message', 
                '<div class="alert alert-warning">Akun vendor Anda belum aktif. Silakan hubungi administrator.</div>');
            redirect('vendor_tender');
        }

        // Get tender detail
        $tender = $this->M_tender->get_tender_detail_for_vendor($id_tender, $vendor->id_vendor);
        if (!$tender) {
            $this->session->set_flashdata('message', 
                '<div class="alert alert-danger">Tender tidak ditemukan atau Anda tidak memiliki akses.</div>');
            redirect('vendor_tender');
        }

        // Check tender deadline
        if (strtotime($tender->submission_deadline) < time()) {
            $this->session->set_flashdata('message', 
                '<div class="alert alert-danger">Batas waktu submission tender sudah habis.</div>');
            redirect('vendor_tender');
        }

        // Handle quotation submission based on tender type
        if ($tender->jenis_pengadaan === 'jasa_konsultasi') {
            $this->_handle_consultation_quotation_submission($id_tender, $vendor->id_vendor, null);
        } else {
            $this->_handle_quotation_items_submission($id_tender, $vendor->id_vendor, null);
        }
    }

    /**
     * Edit existing quotation (draft only)
     */
    public function edit($id_quotation)
    {
        $vendor = $this->M_vendor->get_by_user_id($this->session->userdata('user_id'));
        
        if (!$vendor) {
            show_404();
        }

        // Get quotation detail
        $quotation = $this->M_quotation->get_by_id($id_quotation);
        if (!$quotation || $quotation->id_vendor != $vendor->id_vendor) {
            show_404();
        }

        // Only allow editing draft quotations
        if ($quotation->submission_status !== 'draft') {
            $this->session->set_flashdata('message', 
                '<div class="alert alert-warning">Quotation yang sudah disubmit tidak dapat diedit.</div>');
            redirect('vendor_quotation');
        }

        // Get tender detail
        $tender = $this->M_tender->get_by_id($quotation->id_tender);
        if (!$tender) {
            show_404();
        }

        // Check tender deadline
        if (strtotime($tender->submission_deadline) < time()) {
            $this->session->set_flashdata('message', 
                '<div class="alert alert-danger">Batas waktu submission tender sudah habis.</div>');
            redirect('vendor_quotation');
        }

        // Handle form submission
        if ($this->input->post()) {
            $this->_handle_quotation_submission($quotation->id_tender, $vendor->id_vendor, $quotation);
            return;
        }

        $this->data['title'] = 'Edit Quotation - ' . ($tender->tender_number ?: 'N/A');
        $this->data['app'] = $this->App->aplikasi();
        $this->data['m'] = 'Quotation';
        $this->data['ml'] = 'Edit Quotation';
        $this->data['tender'] = $tender;
        $this->data['vendor'] = $vendor;
        $this->data['quotation'] = $quotation;
        $this->data['existing_quotation'] = $quotation; // Fix: Add existing_quotation for form action
        $this->data['is_edit'] = true;

        $this->template->load('templates/master', 'vendor/quotation/create_quotation', $this->data);
    }

    /**
     * Update existing quotation with items (from form submission)
     */
    public function update($id_quotation = null)
    {
        // Check if ID is provided
        if ($id_quotation === null) {
            $this->session->set_flashdata('message', 
                '<div class="alert alert-danger">Quotation ID tidak ditemukan.</div>');
            redirect('vendor_quotation');
            return;
        }
        
        $vendor = $this->M_vendor->get_by_user_id($this->session->userdata('user_id'));
        
        if (!$vendor) {
            show_404();
        }

        // Try to get quotation with items first
        $quotation_data = $this->M_quotation_items->get_quotation_with_items($id_quotation);
        
        // If not found, try the old quotation model for backward compatibility
        if (!$quotation_data) {
            $old_quotation = $this->M_quotation->get_by_id($id_quotation);
            if ($old_quotation && $old_quotation->id_vendor == $vendor->id_vendor) {
                // Convert old quotation to new format
                $quotation_data = [
                    'quotation' => $old_quotation,
                    'items' => []
                ];
            }
        }
        
        if (!$quotation_data || $quotation_data['quotation']->id_vendor != $vendor->id_vendor) {
            show_404();
        }

        // Only allow updating draft quotations
        if ($quotation_data['quotation']->submission_status !== 'draft') {
            $this->session->set_flashdata('message', 
                '<div class="alert alert-warning">Quotation yang sudah disubmit tidak dapat diedit.</div>');
            redirect('vendor_quotation');
        }

        // Get tender detail
        $tender = $this->M_tender->get_by_id($quotation_data['quotation']->id_tender);
        if (!$tender) {
            show_404();
        }

        // Check tender deadline
        if (strtotime($tender->submission_deadline) < time()) {
            $this->session->set_flashdata('message', 
                '<div class="alert alert-danger">Batas waktu submission tender sudah habis.</div>');
            redirect('vendor_quotation');
        }

        // Handle form submission
        if ($this->input->post()) {
            $this->_handle_quotation_items_submission($quotation_data['quotation']->id_tender, $vendor->id_vendor, $quotation_data);
            return;
        }

        // If no POST data, redirect to edit page
        redirect('vendor_quotation/edit_items/' . $id_quotation);
    }

    /**
     * View quotation detail
     */
    public function detail($id_quotation)
    {
        $vendor = $this->M_vendor->get_by_user_id($this->session->userdata('user_id'));
        
        if (!$vendor) {
            show_404();
        }

        // Get quotation detail
        $quotation = $this->M_quotation->get_by_id($id_quotation);
        if (!$quotation || $quotation->id_vendor != $vendor->id_vendor) {
            show_404();
        }

        // Get tender detail
        $tender = $this->M_tender->get_by_id($quotation->id_tender);
        
        // Get quotation items if exists
        $quotation_items = $this->M_quotation_items->get_quotation_with_items($id_quotation);
        
        // Get PR data if exists  
        $pr_data = null;
        if (isset($quotation->id_pr) && $quotation->id_pr) {
            $pr_data = $this->M_tender->get_pr_by_id($quotation->id_pr);
        }

        // Get service phases for consultation and construction services
        $service_phases = [];
        if ($tender && in_array($tender->jenis_pengadaan, ['jasa_konsultasi', 'jasa_konstruksi', 'jasa_kontruksi'])) {
            $this->db->select('*');
            $this->db->from('vendor_quotation_services');
            $this->db->where('id_quotation', $id_quotation);
            $this->db->order_by('phase_order', 'ASC');
            $service_phases = $this->db->get()->result();
        }

        $this->data['title'] = 'Detail Quotation - ' . ($tender->tender_number ?: 'N/A');
        $this->data['app'] = $this->App->aplikasi();
        $this->data['m'] = 'Quotation';
        $this->data['ml'] = 'Detail Quotation';
        $this->data['tender'] = $tender;
        $this->data['vendor'] = $vendor;
        $this->data['quotation'] = $quotation;
        $this->data['quotation_items'] = $quotation_items;
        $this->data['pr_data'] = $pr_data;
        $this->data['service_phases'] = $service_phases;

        $this->template->load('templates/master', 'vendor/quotation/detail_quotation', $this->data);
    }

    /**
     * Download work order file
     */
    public function download_work_order($id_quotation)
    {
        $vendor = $this->M_vendor->get_by_user_id($this->session->userdata('user_id'));
        
        if (!$vendor) {
            show_404();
        }

        // Get quotation detail
        $quotation = $this->M_quotation->get_by_id($id_quotation);
        if (!$quotation || $quotation->id_vendor != $vendor->id_vendor) {
            show_404();
        }

        // Check if work order file exists
        if (empty($quotation->work_order_file)) {
            show_404();
        }

        $file_path = FCPATH . 'uploads/work_orders/' . $quotation->work_order_file;
        
        if (!file_exists($file_path)) {
            show_404();
        }

        // Force download
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="' . $quotation->work_order_file . '"');
        header('Content-Length: ' . filesize($file_path));
        readfile($file_path);
        exit;
    }

    /**
     * Submit quotation (change status from draft to submitted)
     */
    public function submit($id_quotation)
    {
        $vendor = $this->M_vendor->get_by_user_id($this->session->userdata('user_id'));
        
        if (!$vendor) {
            $this->session->set_flashdata('message', 
                '<div class="alert alert-danger">Vendor tidak ditemukan.</div>');
            redirect('vendor_quotation');
            return;
        }

        // Get quotation detail
        $quotation = $this->M_quotation->get_by_id($id_quotation);
        if (!$quotation || $quotation->id_vendor != $vendor->id_vendor) {
            $this->session->set_flashdata('message', 
                '<div class="alert alert-danger">Quotation tidak ditemukan.</div>');
            redirect('vendor_quotation');
            return;
        }

        // Check if quotation can be submitted (draft or withdrawn)
        if (!in_array($quotation->submission_status, ['draft', 'withdrawn'])) {
            $this->session->set_flashdata('message', 
                '<div class="alert alert-warning">Quotation sudah disubmit sebelumnya.</div>');
            redirect('vendor_quotation');
            return;
        }

        // Validate required fields
        if (!$quotation->total_price || !$quotation->technical_proposal || !$quotation->financial_proposal) {
            $this->session->set_flashdata('message', 
                '<div class="alert alert-warning">Quotation belum lengkap. Pastikan harga dan file proposal sudah diisi.</div>');
            redirect('vendor_quotation/edit/' . $id_quotation);
            return;
        }

        // Get tender to check deadline
        $tender = $this->M_tender->get_by_id($quotation->id_tender);
        if (strtotime($tender->submission_deadline) < time()) {
            $this->session->set_flashdata('message', 
                '<div class="alert alert-danger">Batas waktu submission tender sudah habis.</div>');
            redirect('vendor_quotation');
            return;
        }

        // Submit quotation
        if ($this->M_quotation->submit_quotation($id_quotation)) {
            // Try to send email notification, but don't fail if it doesn't work
            try {
                $this->_send_submission_notification($quotation);
            } catch (Exception $e) {
                log_message('error', 'Email notification failed: ' . $e->getMessage());
            }
            
            $this->session->set_flashdata('message', 
                '<div class="alert alert-success">Quotation berhasil disubmit!</div>');
            redirect('vendor_quotation');
        } else {
            $this->session->set_flashdata('message', 
                '<div class="alert alert-danger">Gagal submit quotation. Silakan coba lagi.</div>');
            redirect('vendor_quotation/edit/' . $id_quotation);
        }
    }

    /**
     * Withdraw submitted quotation
     */
    public function withdraw($id_quotation)
    {
        // Set JSON header
        $this->output->set_content_type('application/json');
        
        $vendor = $this->M_vendor->get_by_user_id($this->session->userdata('user_id'));
        
        if (!$vendor) {
            echo json_encode(['status' => false, 'message' => 'Vendor not found']);
            return;
        }

        // Get quotation detail
        $quotation = $this->M_quotation->get_by_id($id_quotation);
        if (!$quotation || $quotation->id_vendor != $vendor->id_vendor) {
            echo json_encode(['status' => false, 'message' => 'Quotation not found']);
            return;
        }

        // Only allow withdrawing submitted quotations
        if ($quotation->submission_status !== 'submitted') {
            echo json_encode(['status' => false, 'message' => 'Quotation tidak dapat ditarik']);
            return;
        }

        // Check if evaluation has started
        if ($quotation->technical_score > 0 || $quotation->financial_score > 0) {
            echo json_encode(['status' => false, 'message' => 'Quotation sudah dievaluasi, tidak dapat ditarik']);
            return;
        }

        if ($this->M_quotation->withdraw_quotation($id_quotation)) {
            echo json_encode(['status' => true, 'message' => 'Quotation berhasil ditarik']);
        } else {
            echo json_encode(['status' => false, 'message' => 'Gagal menarik quotation']);
        }
    }

    /**
     * Delete quotation (draft only)
     */
    public function delete($id_quotation)
    {
        $vendor = $this->M_vendor->get_by_user_id($this->session->userdata('user_id'));
        
        if (!$vendor) {
            $this->output->set_output(json_encode(['status' => false, 'message' => 'Vendor not found']));
            return;
        }

        // Get quotation detail
        $quotation = $this->M_quotation->get_by_id($id_quotation);
        if (!$quotation || $quotation->id_vendor != $vendor->id_vendor) {
            $this->output->set_output(json_encode(['status' => false, 'message' => 'Quotation not found']));
            return;
        }

        // Only allow deleting draft quotations
        if ($quotation->submission_status !== 'draft') {
            $this->output->set_output(json_encode(['status' => false, 'message' => 'Hanya draft quotation yang dapat dihapus']));
            return;
        }

        // Delete files first
        $this->_delete_quotation_files($quotation);

        if ($this->M_quotation->delete($id_quotation)) {
            $this->output->set_output(json_encode(['status' => true, 'message' => 'Quotation berhasil dihapus']));
        } else {
            $this->output->set_output(json_encode(['status' => false, 'message' => 'Gagal menghapus quotation']));
        }
    }

    /**
     * AJAX: Get quotation list for DataTables
     */
    public function ajax_list()
    {
        
        $vendor = $this->M_vendor->get_by_user_id($this->session->userdata('user_id'));
        
        if (!$vendor) {
            echo json_encode(['error' => 'Vendor tidak ditemukan']);
            return;
        }

        // Get quotations with pagination
        $start = $this->input->post('start') ?: 0;
        $length = $this->input->post('length') ?: 10;
        $search = $this->input->post('search')['value'] ?: '';

        $quotations = $this->M_quotation->get_by_vendor($vendor->id_vendor, $length, $start, $search);
        $total_records = $this->M_quotation->count_vendor_quotations($vendor->id_vendor);
        $filtered_records = $this->M_quotation->count_vendor_quotations($vendor->id_vendor, $search);

        $data = array();
        $no = $start;

        foreach ($quotations as $quotation) {
            $no++;
            $row = array();

            // No
            $row[] = $no;

            // Tender info
            $row[] = '<div>
                        <strong>' . ($quotation->tender_number ?: 'N/A') . '</strong><br>
                        <small class="text-muted">' . character_limiter($quotation->tender_title, 50) . '</small>
                      </div>';

            // Category
            $row[] = $this->_get_kategori_badge($quotation->jenis_pengadaan);

            // Price
            $price_display = $quotation->total_price > 0 ? 
                $quotation->currency . ' ' . number_format($quotation->total_price, 0, ',', '.') : 
                '<span class="text-muted">Belum diisi</span>';
            $row[] = $price_display;

            // Status - check if winner first, then submission status
            if ($quotation->is_winner == 1) {
                $row[] = $this->_get_status_badge('won');
            } else {
                $row[] = $this->_get_status_badge($quotation->submission_status);
            }

            // Submission date
            $submission_date = $quotation->submitted_at ? 
                date('d/m/Y H:i', strtotime($quotation->submitted_at)) : 
                '<span class="text-muted">Draft</span>';
            $row[] = $submission_date;

            // Score (if evaluated)
            $score_display = $quotation->total_score > 0 ? 
                '<span class="badge badge-info">' . number_format($quotation->total_score, 2) . '</span>' : 
                '<span class="text-muted">-</span>';
            $row[] = $score_display;

            // Actions
            $row[] = $this->_generate_quotation_action_buttons($quotation);

            $data[] = $row;
        }

        $output = array(
            "draw" => $this->input->post('draw'),
            "recordsTotal" => $total_records,
            "recordsFiltered" => $filtered_records,
            "data" => $data,
        );

        echo json_encode($output);
    }

    /**
     * AJAX: Get quotation detail
     */
    public function ajax_detail($id_quotation)
    {
        $vendor = $this->M_vendor->get_by_user_id($this->session->userdata('user_id'));
        
        if (!$vendor) {
            echo json_encode(['status' => false, 'message' => 'Vendor tidak ditemukan']);
            return;
        }

        $quotation = $this->M_quotation->get_by_id($id_quotation);
        
        if (!$quotation || $quotation->id_vendor != $vendor->id_vendor) {
            echo json_encode(['status' => false, 'message' => 'Quotation tidak ditemukan']);
            return;
        }

        echo json_encode(['status' => true, 'data' => $quotation]);
    }

    /**
     * AJAX: Get quotation statistics for dashboard
     */
    public function ajax_stats()
    {
        $vendor = $this->M_vendor->get_by_user_id($this->session->userdata('user_id'));
        
        if (!$vendor) {
            echo json_encode(['error' => 'Vendor tidak ditemukan']);
            return;
        }

        $stats = [
            'total_quotations' => $this->M_quotation->count_vendor_quotations($vendor->id_vendor),
            'draft_quotations' => $this->M_quotation->count_vendor_quotations($vendor->id_vendor, '', 'draft'),
            'submitted_quotations' => $this->M_quotation->count_vendor_quotations($vendor->id_vendor, '', 'submitted'),
            'won_quotations' => $this->M_quotation->count_vendor_quotations($vendor->id_vendor, '', 'won'),
        ];

        echo json_encode($stats);
    }

    /**
     * Handle quotation form submission
     */
    private function _handle_quotation_submission($id_tender, $id_vendor, $existing_quotation = null)
    {
        // Validation rules
        $this->form_validation->set_rules('total_price', 'Total Harga', 'required');
        $this->form_validation->set_rules('currency', 'Mata Uang', 'required');
        $this->form_validation->set_rules('delivery_days', 'Waktu Pengiriman', 'required|numeric|greater_than[0]');
        $this->form_validation->set_rules('payment_terms_type', 'Syarat Pembayaran', 'required');

        if ($this->input->post('payment_terms_type') === 'custom') {
            $this->form_validation->set_rules('payment_terms_custom', 'Detail Syarat Pembayaran', 'required');
        }

        if ($this->form_validation->run() == FALSE) {
            return; // Return to form with validation errors
        }

        // Prepare data
        $submission_type = $this->input->post('submission_type'); // 'draft' or 'submit'
        
        // Parse price (remove thousand separators)
        $total_price = str_replace([',', '.'], '', $this->input->post('total_price'));
        $total_price = is_numeric($total_price) ? (float)$total_price : 0;

        $data = array(
            'id_tender' => $id_tender,
            'id_vendor' => $id_vendor,
            'total_price' => $total_price,
            'currency' => $this->input->post('currency'),
            'delivery_days' => $this->input->post('delivery_days'),
            'warranty_months' => $this->input->post('warranty_months') ?: 0,
            'payment_terms' => $this->_get_payment_terms(),
            'technical_notes' => $this->input->post('technical_notes'),
            'submission_status' => $submission_type === 'submit' ? 'submitted' : 'draft'
        );

        if ($submission_type === 'submit') {
            $data['submitted_at'] = date('Y-m-d H:i:s');
        }

        // Handle file uploads
        $upload_result = $this->_handle_file_uploads($existing_quotation);
        if ($upload_result['status']) {
            if (!empty($upload_result['data'])) {
                $data = array_merge($data, $upload_result['data']);
            }
        } else {
            $this->session->set_flashdata('message', 
                '<div class="alert alert-danger">' . $upload_result['message'] . '</div>');
            return;
        }

        // Validate required files for submission
        if ($submission_type === 'submit') {
            $required_files = ['technical_proposal', 'financial_proposal'];
            foreach ($required_files as $field) {
                $has_file = (!empty($data[$field])) || 
                           ($existing_quotation && !empty($existing_quotation->$field));
                
                if (!$has_file) {
                    $this->session->set_flashdata('message', 
                        '<div class="alert alert-danger">File ' . str_replace('_', ' ', $field) . ' harus diupload untuk submit quotation.</div>');
                    return;
                }
            }
        }

        // Save quotation
        try {
            if ($existing_quotation) {
                // Update existing
                if ($this->M_quotation->update($existing_quotation->id_quotation, $data)) {
                    $message = $submission_type === 'submit' ? 
                        'Quotation berhasil disubmit!' : 
                        'Draft quotation berhasil disimpan!';
                    
                    $this->session->set_flashdata('message', 
                        '<div class="alert alert-success">' . $message . '</div>');
                    
                    if ($submission_type === 'submit') {
                        $updated_quotation = $this->M_quotation->get_by_id($existing_quotation->id_quotation);
                        $this->_send_submission_notification($updated_quotation);
                    }
                } else {
                    $this->session->set_flashdata('message', 
                        '<div class="alert alert-danger">Gagal menyimpan quotation.</div>');
                }
            } else {
                // Create new
                $id_quotation = $this->M_quotation->insert($data);
                if ($id_quotation) {
                    $message = $submission_type === 'submit' ? 
                        'Quotation berhasil disubmit!' : 
                        'Draft quotation berhasil disimpan!';
                    
                    $this->session->set_flashdata('message', 
                        '<div class="alert alert-success">' . $message . '</div>');
                    
                    if ($submission_type === 'submit') {
                        $quotation = $this->M_quotation->get_by_id($id_quotation);
                        $this->_send_submission_notification($quotation);
                    }
                } else {
                    $this->session->set_flashdata('message', 
                        '<div class="alert alert-danger">Gagal menyimpan quotation.</div>');
                }
            }
        } catch (Exception $e) {
            log_message('error', 'Quotation submission error: ' . $e->getMessage());
            $this->session->set_flashdata('message', 
                '<div class="alert alert-danger">Terjadi kesalahan sistem. Silakan coba lagi.</div>');
        }

        redirect('vendor_quotation');
    }

    /**
     * Handle quotation with multiple items submission
     */
    private function _handle_quotation_items_submission($id_tender, $id_vendor, $existing_quotation = null)
    {
        // Basic validation rules
        $this->form_validation->set_rules('quotation_type', 'Quotation Type', 'required');
        $this->form_validation->set_rules('delivery_days', 'Delivery Days', 'required|numeric|greater_than[0]');
        $this->form_validation->set_rules('warranty_months', 'Warranty Months', 'numeric');
        $this->form_validation->set_rules('payment_terms', 'Payment Terms', 'required');
        
        // Validate items
        $items = $this->input->post('items');
        if (empty($items) || !is_array($items)) {
            $this->session->set_flashdata('message', 
                '<div class="alert alert-danger">Minimal harus ada 1 item dalam quotation.</div>');
            return;
        }

        // Validate each item
        foreach ($items as $index => $item) {
            $this->form_validation->set_rules("items[{$index}][device_type]", "Device Type Item " . ($index + 1), 'required');
            $this->form_validation->set_rules("items[{$index}][quantity]", "Quantity Item " . ($index + 1), 'required|numeric|greater_than[0]');
            $this->form_validation->set_rules("items[{$index}][monthly_rental_price]", "Monthly Price Item " . ($index + 1), 'required|numeric|greater_than[0]');
            $this->form_validation->set_rules("items[{$index}][rental_period_months]", "Rental Period Item " . ($index + 1), 'numeric|greater_than[0]|less_than_equal_to[60]');
        }

        if ($this->form_validation->run() == FALSE) {
            return; // Return to form with validation errors
        }

        // Validate items data using model validation
        $quotation_data = [
            'delivery_days' => $this->input->post('delivery_days'),
            'warranty_months' => $this->input->post('warranty_months') ?: 12,
            'payment_terms' => $this->input->post('payment_terms'),
            'technical_notes' => $this->input->post('technical_notes'),
            'quotation_type' => $this->input->post('quotation_type'),
            'submission_status' => $this->input->post('action') === 'submit' ? 'submitted' : 'draft'
        ];

        $validation_errors = $this->M_quotation_items->validate_quotation_data($quotation_data, $items);
        if (!empty($validation_errors)) {
            $this->session->set_flashdata('message', 
                '<div class="alert alert-danger">Validation Error:<br>' . implode('<br>', $validation_errors) . '</div>');
            return;
        }

        // Handle file uploads
        $upload_result = $this->_handle_file_uploads($existing_quotation ? $existing_quotation['quotation'] : null);
        if ($upload_result['status']) {
            if (!empty($upload_result['data'])) {
                $quotation_data = array_merge($quotation_data, $upload_result['data']);
            }
        } else {
            $this->session->set_flashdata('message', 
                '<div class="alert alert-danger">' . $upload_result['message'] . '</div>');
            return;
        }

        // Validate required files for submission
        if ($quotation_data['submission_status'] === 'submitted') {
            $required_files = ['technical_proposal', 'financial_proposal'];
            foreach ($required_files as $field) {
                $has_file = (!empty($quotation_data[$field])) || 
                           ($existing_quotation && !empty($existing_quotation['quotation']->$field));
                
                if (!$has_file) {
                    $this->session->set_flashdata('message', 
                        '<div class="alert alert-danger">File ' . str_replace('_', ' ', $field) . ' harus diupload untuk submit quotation.</div>');
                    return;
                }
            }
        }

        // Save quotation with items
        try {
            if ($existing_quotation) {
                // Update existing quotation
                $result = $this->M_quotation_items->update_quotation_with_items(
                    $existing_quotation['quotation']->id_quotation, 
                    $quotation_data, 
                    $items
                );
                
                if ($result) {
                    $message = $quotation_data['submission_status'] === 'submitted' ? 
                        'Quotation berhasil disubmit!' : 
                        'Draft quotation berhasil diupdate!';
                    
                    $this->session->set_flashdata('message', 
                        '<div class="alert alert-success">' . $message . '</div>');
                    
                    if ($quotation_data['submission_status'] === 'submitted') {
                        $this->M_quotation_items->submit_quotation($existing_quotation['quotation']->id_quotation);
                        // $this->_send_submission_notification_items($existing_quotation['quotation']->id_quotation); // Disabled temporarily
                    }
                } else {
                    $this->session->set_flashdata('message', 
                        '<div class="alert alert-danger">Gagal mengupdate quotation.</div>');
                }
            } else {
                // Create new quotation
                $quotation_data['id_tender'] = $id_tender;
                $quotation_data['id_vendor'] = $id_vendor;
                
                $quotation_id = $this->M_quotation_items->create_quotation_with_items($quotation_data, $items);
                
                if ($quotation_id) {
                    $message = $quotation_data['submission_status'] === 'submitted' ? 
                        'Quotation berhasil disubmit!' : 
                        'Draft quotation berhasil disimpan!';
                    
                    $this->session->set_flashdata('message', 
                        '<div class="alert alert-success">' . $message . '</div>');
                    
                    if ($quotation_data['submission_status'] === 'submitted') {
                        $this->M_quotation_items->submit_quotation($quotation_id);
                        // $this->_send_submission_notification_items($quotation_id); // Disabled temporarily
                    }
                } else {
                    $this->session->set_flashdata('message', 
                        '<div class="alert alert-danger">Gagal menyimpan quotation.</div>');
                }
            }
        } catch (Exception $e) {
            log_message('error', 'Quotation items submission error: ' . $e->getMessage());
            $this->session->set_flashdata('message', 
                '<div class="alert alert-danger">Terjadi kesalahan sistem. Silakan coba lagi.</div>');
        }

        redirect('vendor_quotation');
    }

    /**
     * Handle file uploads
     */
    private function _handle_file_uploads($existing_quotation = null)
    {
        $upload_data = array();
        $upload_path = './uploads/quotations/';

        // Create directory if not exists
        if (!is_dir($upload_path)) {
            mkdir($upload_path, 0755, true);
        }

        $files = array(
            'technical_proposal' => array(
                'required' => false, 
                'types' => 'pdf|doc|docx', 
                'max_size' => 10240,
                'label' => 'Proposal Teknis'
            ),
            'financial_proposal' => array(
                'required' => false, 
                'types' => 'pdf|xls|xlsx', 
                'max_size' => 5120,
                'label' => 'Proposal Finansial'
            ),
            'company_profile' => array(
                'required' => false, 
                'types' => 'pdf', 
                'max_size' => 5120,
                'label' => 'Company Profile'
            ),
            'supporting_docs' => array(
                'required' => false, 
                'types' => 'pdf|doc|docx|jpg|jpeg|png', 
                'max_size' => 20480,
                'label' => 'Dokumen Pendukung'
            )
        );

        foreach ($files as $field => $config) {
            if (!empty($_FILES[$field]['name'])) {
                // Handle multiple files for supporting_docs
                if ($field === 'supporting_docs' && is_array($_FILES[$field]['name'])) {
                    $result = $this->_upload_multiple_files($field, $upload_path, $config);
                } else {
                    $result = $this->_upload_single_file($field, $upload_path, $config);
                }

                if ($result === false) {
                    return array(
                        'status' => false, 
                        'message' => 'Upload ' . $config['label'] . ' gagal.'
                    );
                } elseif ($result) {
                    $upload_data[$field] = $result;
                }
            }
        }

        return array('status' => true, 'data' => $upload_data);
    }

    /**
     * Upload single file
     */
    private function _upload_single_file($field, $upload_path, $config)
    {
        // Configure upload
        $upload_config = array(
            'upload_path' => $upload_path,
            'allowed_types' => $config['types'],
            'max_size' => $config['max_size'],
            'file_name' => $field . '_' . time() . '_' . uniqid(),
            'encrypt_name' => TRUE
        );

        $this->upload->initialize($upload_config);

        if ($this->upload->do_upload($field)) {
            $upload_info = $this->upload->data();
            return $upload_info['file_name'];
        } else {
            log_message('error', 'Upload error for ' . $field . ': ' . $this->upload->display_errors());
            return false;
        }
    }

    /**
     * Upload multiple files
     */
    private function _upload_multiple_files($field, $upload_path, $config)
    {
        $uploaded_files = array();
        $files_count = count($_FILES[$field]['name']);

        for ($i = 0; $i < $files_count; $i++) {
            if (!empty($_FILES[$field]['name'][$i])) {
                $_FILES['temp_file']['name'] = $_FILES[$field]['name'][$i];
                $_FILES['temp_file']['type'] = $_FILES[$field]['type'][$i];
                $_FILES['temp_file']['tmp_name'] = $_FILES[$field]['tmp_name'][$i];
                $_FILES['temp_file']['error'] = $_FILES[$field]['error'][$i];
                $_FILES['temp_file']['size'] = $_FILES[$field]['size'][$i];

                $upload_config = array(
                    'upload_path' => $upload_path,
                    'allowed_types' => $config['types'],
                    'max_size' => $config['max_size'],
                    'file_name' => $field . '_' . time() . '_' . $i . '_' . uniqid(),
                    'encrypt_name' => TRUE
                );

                $this->upload->initialize($upload_config);

                if ($this->upload->do_upload('temp_file')) {
                    $upload_info = $this->upload->data();
                    $uploaded_files[] = $upload_info['file_name'];
                } else {
                    log_message('error', 'Multiple upload error for ' . $field . ': ' . $this->upload->display_errors());
                    return false;
                }
            }
        }

        return !empty($uploaded_files) ? implode(',', $uploaded_files) : null;
    }

    /**
     * Delete quotation files
     */
    private function _delete_quotation_files($quotation)
    {
        $upload_path = './uploads/quotations/';
        $fields = ['technical_proposal', 'financial_proposal', 'company_profile', 'supporting_docs'];

        foreach ($fields as $field) {
            if (!empty($quotation->$field)) {
                if ($field === 'supporting_docs' && strpos($quotation->$field, ',') !== false) {
                    // Multiple files
                    $files = explode(',', $quotation->$field);
                    foreach ($files as $file) {
                        $file_path = $upload_path . trim($file);
                        if (file_exists($file_path)) {
                            unlink($file_path);
                        }
                    }
                } else {
                    // Single file
                    $file_path = $upload_path . $quotation->$field;
                    if (file_exists($file_path)) {
                        unlink($file_path);
                    }
                }
            }
        }
    }

    /**
     * Get payment terms text
     */
    private function _get_payment_terms()
    {
        $type = $this->input->post('payment_terms_type');
        $custom = $this->input->post('payment_terms_custom');

        switch ($type) {
            case 'net_30':
                return 'Net 30 (Bayar dalam 30 hari)';
            case 'net_15':
                return 'Net 15 (Bayar dalam 15 hari)';
            case 'cod':
                return 'Cash on Delivery';
            case 'dp_50':
                return '50% DP + 50% Pelunasan';
            case 'custom':
                return $custom;
            default:
                return $type;
        }
    }

    /**
     * Generate action buttons for quotation list
     */
    private function _generate_quotation_action_buttons($quotation)
    {
        
        $buttons = array();

        // View button
        $buttons[] = '<button title="View Detail" class="btn btn-xs btn-info mr-1" onclick="viewQuotationDetail(' . $quotation->id_quotation . ')">
                        <i class="fe-eye"></i>
                      </button>';

        // Edit button (only for drafts)
        if ($quotation->submission_status === 'draft') {
            $buttons[] = '<a href="' . base_url('vendor_quotation/edit/' . $quotation->id_quotation) . '" title="Edit" class="btn btn-xs btn-warning mr-1">
                            <i class="fe-edit"></i>
                          </a>';

            $buttons[] = '<button title="Submit" class="btn btn-xs btn-success mr-1" onclick="submitQuotation(' . $quotation->id_quotation . ')">
                            <i class="fe-send"></i>
                          </button>';

            $buttons[] = '<button title="Delete" class="btn btn-xs btn-danger mr-1" onclick="deleteQuotation(' . $quotation->id_quotation . ')">
                            <i class="fe-trash-2"></i>
                          </button>';
        }

        // Withdraw button (only for submitted)
        if ($quotation->submission_status === 'submitted') {
            $buttons[] = '<button title="Withdraw" class="btn btn-xs btn-warning mr-1" onclick="withdrawQuotation(' . $quotation->id_quotation . ')">
                            <i class="fe-x"></i>
                          </button>';
        }

        // Download files button
        if ($quotation->technical_proposal || $quotation->financial_proposal) {
            $buttons[] = '<button title="Download Files" class="btn btn-xs btn-secondary mr-1" onclick="downloadQuotationFiles(' . $quotation->id_quotation . ')">
                            <i class="fe-download"></i>
                          </button>';
        }

        return '<div class="btn-group">' . implode('', $buttons) . '</div>';
    }

    /**
     * Get status badge
     */
    private function _get_status_badge($status)
    {
        switch ($status) {
            case 'draft':
                return '<span class="badge badge-secondary"><i class="fe-edit-2 mr-1"></i>Draft</span>';
            case 'submitted':
                return '<span class="badge badge-success"><i class="fe-check-circle mr-1"></i>Submitted</span>';
            case 'withdrawn':
                return '<span class="badge badge-warning"><i class="fe-x-circle mr-1"></i>Withdrawn</span>';
            case 'evaluated':
                return '<span class="badge badge-info"><i class="fe-star mr-1"></i>Evaluated</span>';
            case 'won':
                return '<span class="badge badge-primary"><i class="fe-award mr-1"></i>Won</span>';
            case 'lost':
                return '<span class="badge badge-danger"><i class="fe-x mr-1"></i>Lost</span>';
            default:
                return '<span class="badge badge-light">' . ucfirst($status) . '</span>';
        }
    }

    /**
     * Get category badge
     */
    private function _get_kategori_badge($jenis_pengadaan)
    {
        if (!$jenis_pengadaan) {
            return '<span class="badge badge-secondary">N/A</span>';
        }
        
        switch ($jenis_pengadaan) {
            case 'barang':
                return '<span class="badge badge-primary"><i class="fe-package mr-1"></i>Pengadaan Barang</span>';
            case 'jasa_konsultasi':
                return '<span class="badge badge-success"><i class="fe-users mr-1"></i>Jasa Konsultasi</span>';
            case 'jasa_kontruksi':
                return '<span class="badge badge-warning"><i class="fe-tool mr-1"></i>Jasa Konstruksi</span>';
            default:
                return '<span class="badge badge-info">' . ucfirst(str_replace('_', ' ', $jenis_pengadaan)) . '</span>';
        }
    }

    /**
     * Send notification email when quotation is submitted
     */
    private function _send_submission_notification($quotation)
    {
        // Email notification is disabled for now
        // TODO: Configure email server and enable this feature
        log_message('info', 'Quotation submitted notification (email disabled): ID ' . $quotation->id_quotation);
        return true;
        
        // Original email code (disabled)
        try {
            // Get tender and vendor details
            $tender = $this->M_tender->get_by_id($quotation->id_tender);
            $vendor = $this->M_vendor->get_by_id($quotation->id_vendor);

            if (!$tender || !$vendor) {
                return false;
            }

            // Load email library
            $this->load->library('email');

            // Email configuration - disabled SMTP for now, use mail() function
            $config = [
                'protocol' => 'mail', // Use PHP mail() function instead of SMTP
                'charset' => 'utf-8',
                'newline' => "\r\n",
                'mailtype' => 'html',
                'validation' => TRUE
            ];

            $this->email->initialize($config);

            // Email content
            $subject = 'New Quotation Submitted - ' . ($tender->tender_number ?: 'N/A');
            
            $message = $this->load->view('emails/quotation_submitted', [
                'quotation' => $quotation,
                'tender' => $tender,
                'vendor' => $vendor
            ], TRUE);

            // Send to procurement team (use dummy email for now)
            $this->email->from('noreply@eproc-btm.local', 'E-Procurement System');
            $this->email->to('admin@eproc-btm.local'); // Dummy admin email
            $this->email->subject($subject);
            $this->email->message($message);

            $result = $this->email->send();

            if (!$result) {
                log_message('error', 'Failed to send quotation notification email: ' . $this->email->print_debugger());
            }

            return $result;

        } catch (Exception $e) {
            log_message('error', 'Email notification error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Send notification email when quotation with items is submitted
     */
    private function _send_submission_notification_items($quotation_id)
    {
        // Email notification is disabled for now
        // TODO: Configure email server and enable this feature
        log_message('info', 'Quotation items submitted notification (email disabled): ID ' . $quotation_id);
        return true;
        
        // Original email code (disabled)
        try {
            // Get quotation with items
            $quotation_data = $this->M_quotation_items->get_quotation_with_items($quotation_id);
            
            if (!$quotation_data) {
                return false;
            }
            
            $quotation = $quotation_data['quotation'];
            $items = $quotation_data['items'];

            // Get tender and vendor details
            $tender = $this->M_tender->get_by_id($quotation->id_tender);
            $vendor = $this->M_vendor->get_by_id($quotation->id_vendor);

            if (!$tender || !$vendor) {
                return false;
            }

            // Load email library
            $this->load->library('email');

            // Email configuration (you should configure this in your config file)
            $config = [
                'protocol' => 'smtp',
                'smtp_host' => 'smtp.gmail.com',
                'smtp_port' => 587,
                'smtp_user' => 'your-email@gmail.com', // Configure in your settings
                'smtp_pass' => 'your-password', // Configure in your settings
                'charset' => 'utf-8',
                'newline' => "\r\n",
                'mailtype' => 'html',
                'validation' => TRUE
            ];

            $this->email->initialize($config);

            // Email content
            $subject = 'New Multi-Item Quotation Submitted - ' . ($tender->tender_number ?: 'N/A');
            
            $message = $this->load->view('emails/quotation_items_submitted', [
                'quotation' => $quotation,
                'items' => $items,
                'tender' => $tender,
                'vendor' => $vendor
            ], TRUE);

            // Send to procurement team (use dummy email for now)
            $this->email->from('noreply@eproc-btm.local', 'E-Procurement System');
            $this->email->to('admin@eproc-btm.local'); // Dummy admin email
            $this->email->subject($subject);
            $this->email->message($message);

            $result = $this->email->send();

            if (!$result) {
                log_message('error', 'Failed to send quotation items notification email: ' . $this->email->print_debugger());
            }

            return $result;

        } catch (Exception $e) {
            log_message('error', 'Email notification error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Download quotation files as ZIP
     */
    public function download_files($id_quotation)
    {
        $vendor = $this->M_vendor->get_by_user_id($this->session->userdata('user_id'));
        
        if (!$vendor) {
            show_404();
        }

        // Get quotation detail
        $quotation = $this->M_quotation->get_by_id($id_quotation);
        if (!$quotation || $quotation->id_vendor != $vendor->id_vendor) {
            show_404();
        }

        $this->load->library('zip');
        $upload_path = './uploads/quotations/';

        $files_to_zip = [];
        $file_fields = ['technical_proposal', 'financial_proposal', 'company_profile', 'supporting_docs'];

        foreach ($file_fields as $field) {
            if (!empty($quotation->$field)) {
                if ($field === 'supporting_docs' && strpos($quotation->$field, ',') !== false) {
                    // Multiple files
                    $files = explode(',', $quotation->$field);
                    foreach ($files as $file) {
                        $file_path = $upload_path . trim($file);
                        if (file_exists($file_path)) {
                            $files_to_zip[] = ['path' => $file_path, 'name' => $field . '_' . trim($file)];
                        }
                    }
                } else {
                    // Single file
                    $file_path = $upload_path . $quotation->$field;
                    if (file_exists($file_path)) {
                        $files_to_zip[] = ['path' => $file_path, 'name' => $field . '_' . $quotation->$field];
                    }
                }
            }
        }

        if (empty($files_to_zip)) {
            $this->session->set_flashdata('message', 
                '<div class="alert alert-warning">Tidak ada file untuk didownload.</div>');
            redirect('vendor_quotation');
            return;
        }

        // Add files to ZIP
        foreach ($files_to_zip as $file) {
            $this->zip->read_file($file['path'], $file['name']);
        }

        // Download ZIP
        $zip_name = 'quotation_' . $id_quotation . '_files_' . date('Y-m-d') . '.zip';
        $this->zip->download($zip_name);
    }

    /**
     * Get quotation form data for AJAX
     */
    public function ajax_get_form_data($id_quotation = null)
    {
        $vendor = $this->M_vendor->get_by_user_id($this->session->userdata('user_id'));
        
        if (!$vendor) {
            echo json_encode(['status' => false, 'message' => 'Vendor tidak ditemukan']);
            return;
        }

        $data = [];

        if ($id_quotation) {
            $quotation = $this->M_quotation->get_by_id($id_quotation);
            if (!$quotation || $quotation->id_vendor != $vendor->id_vendor) {
                echo json_encode(['status' => false, 'message' => 'Quotation tidak ditemukan']);
                return;
            }
            $data['quotation'] = $quotation;
        }

        // Get currencies
        $data['currencies'] = [
            'IDR' => 'Indonesian Rupiah (IDR)',
            'USD' => 'US Dollar (USD)',
            'EUR' => 'Euro (EUR)',
            'SGD' => 'Singapore Dollar (SGD)',
            'JPY' => 'Japanese Yen (JPY)'
        ];

        // Get payment terms options
        $data['payment_terms'] = [
            'net_30' => 'Net 30 (Bayar dalam 30 hari)',
            'net_15' => 'Net 15 (Bayar dalam 15 hari)',
            'cod' => 'Cash on Delivery',
            'dp_50' => '50% DP + 50% Pelunasan',
            'custom' => 'Custom'
        ];

        echo json_encode(['status' => true, 'data' => $data]);
    }

    /**
     * Validate quotation data before submission
     */
    public function ajax_validate_quotation()
    {
        $vendor = $this->M_vendor->get_by_user_id($this->session->userdata('user_id'));
        
        if (!$vendor) {
            echo json_encode(['status' => false, 'message' => 'Vendor tidak ditemukan']);
            return;
        }

        $id_quotation = $this->input->post('id_quotation');
        $quotation = $this->M_quotation->get_by_id($id_quotation);

        if (!$quotation || $quotation->id_vendor != $vendor->id_vendor) {
            echo json_encode(['status' => false, 'message' => 'Quotation tidak ditemukan']);
            return;
        }

        $errors = [];

        // Check required fields
        if (!$quotation->total_price || $quotation->total_price <= 0) {
            $errors[] = 'Total harga harus diisi dan lebih dari 0';
        }

        if (!$quotation->delivery_days || $quotation->delivery_days <= 0) {
            $errors[] = 'Waktu pengiriman harus diisi dan lebih dari 0';
        }

        if (!$quotation->payment_terms) {
            $errors[] = 'Syarat pembayaran harus diisi';
        }

        if (!$quotation->technical_proposal) {
            $errors[] = 'File proposal teknis harus diupload';
        }

        if (!$quotation->financial_proposal) {
            $errors[] = 'File proposal finansial harus diupload';
        }

        // Check file existence
        $upload_path = './uploads/quotations/';
        if ($quotation->technical_proposal && !file_exists($upload_path . $quotation->technical_proposal)) {
            $errors[] = 'File proposal teknis tidak ditemukan';
        }

        if ($quotation->financial_proposal && !file_exists($upload_path . $quotation->financial_proposal)) {
            $errors[] = 'File proposal finansial tidak ditemukan';
        }

        if (empty($errors)) {
            echo json_encode(['status' => true, 'message' => 'Quotation valid untuk disubmit']);
        } else {
            echo json_encode(['status' => false, 'errors' => $errors]);
        }
    }

    /**
     * Get tender deadline status
     */
    public function ajax_check_deadline($id_tender)
    {
        $tender = $this->M_tender->get_by_id($id_tender);
        
        if (!$tender) {
            echo json_encode(['status' => false, 'message' => 'Tender tidak ditemukan']);
            return;
        }

        $deadline = strtotime($tender->submission_deadline);
        $now = time();
        $remaining = $deadline - $now;

        $data = [
            'deadline' => $tender->submission_deadline,
            'deadline_formatted' => date('d F Y, H:i', $deadline) . ' WIB',
            'is_expired' => $remaining <= 0,
            'remaining_seconds' => max(0, $remaining),
            'remaining_formatted' => $this->_format_time_remaining($remaining)
        ];

        echo json_encode(['status' => true, 'data' => $data]);
    }

    /**
     * Format remaining time
     */
    private function _format_time_remaining($seconds)
    {
        if ($seconds <= 0) {
            return 'Expired';
        }

        $days = floor($seconds / 86400);
        $hours = floor(($seconds % 86400) / 3600);
        $minutes = floor(($seconds % 3600) / 60);

        $parts = [];
        if ($days > 0) $parts[] = $days . ' hari';
        if ($hours > 0) $parts[] = $hours . ' jam';
        if ($minutes > 0) $parts[] = $minutes . ' menit';

        return implode(', ', $parts);
    }

    /**
     * Export quotation to PDF
     */
    public function export_pdf($id_quotation)
    {
        $vendor = $this->M_vendor->get_by_user_id($this->session->userdata('user_id'));
        
        if (!$vendor) {
            show_404();
        }

        // Get quotation detail
        $quotation = $this->M_quotation->get_by_id($id_quotation);
        if (!$quotation || $quotation->id_vendor != $vendor->id_vendor) {
            show_404();
        }

        // Get tender detail
        $tender = $this->M_tender->get_by_id($quotation->id_tender);

        // Load PDF library (you need to install a PDF library like TCPDF or DOMPDF)
        $this->load->library('pdf'); // Assuming you have a PDF library wrapper

        $data = [
            'quotation' => $quotation,
            'tender' => $tender,
            'vendor' => $vendor,
            'app' => $this->App->aplikasi()
        ];

        $html = $this->load->view('vendor/quotation/pdf_template', $data, TRUE);
        
        $filename = 'quotation_' . $quotation->id_quotation . '_' . date('Y-m-d') . '.pdf';
        
        // Generate PDF
        $this->pdf->loadHtml($html);
        $this->pdf->setPaper('A4', 'portrait');
        $this->pdf->render();
        $this->pdf->stream($filename, array('Attachment' => 0)); // 0 = view in browser, 1 = download
    }

    /**
     * AJAX: Get quotation with items for DataTables
     */
    public function ajax_list_items()
    {
        $vendor = $this->M_vendor->get_by_user_id($this->session->userdata('user_id'));
        
        if (!$vendor) {
            echo json_encode(['error' => 'Vendor tidak ditemukan']);
            return;
        }

        try {
            $list = $this->M_quotation_items->get_datatables_vendor_quotations($vendor->id_vendor);
            $data = array();
            $no = $_POST['start'];

            foreach ($list as $quotation) {
                $no++;
                $row = array();

                // No
                $row[] = $no;

                // Tender info
                $row[] = '<div>
                            <strong>' . ($quotation->tender_number ?: 'N/A') . '</strong><br>
                            <small class="text-muted">' . character_limiter($quotation->tender_title, 50) . '</small>
                          </div>';

                // Quotation type
                $row[] = '<span class="badge badge-info">' . ucfirst($quotation->quotation_type) . '</span>';

                // Total price with currency
                $price_display = $quotation->total_price > 0 ? 
                    ($quotation->currency ?: 'IDR') . ' ' . number_format($quotation->total_price, 0, ',', '.') : 
                    '<span class="text-muted">Calculating...</span>';
                $row[] = $price_display;

                // Items count
                $row[] = '<span class="badge badge-secondary">' . ($quotation->total_items_count ?: 0) . ' items</span>';

                // Status - check if winner first, then submission status
                if ($quotation->is_winner == 1) {
                    $row[] = $this->_get_status_badge('won');
                } else {
                    $row[] = $this->_get_status_badge($quotation->submission_status);
                }

                // Submission date
                $submission_date = $quotation->submitted_at ? 
                    date('d/m/Y H:i', strtotime($quotation->submitted_at)) : 
                    '<span class="text-muted">Draft</span>';
                $row[] = $submission_date;

                // Actions
                $row[] = $this->_generate_quotation_items_action_buttons($quotation);

                $data[] = $row;
            }

            $output = array(
                "draw" => intval($_POST['draw']),
                "recordsTotal" => $this->M_quotation_items->count_all_vendor_quotations($vendor->id_vendor),
                "recordsFiltered" => $this->M_quotation_items->count_filtered_vendor_quotations($vendor->id_vendor),
                "data" => $data,
            );

            echo json_encode($output);
        } catch (Exception $e) {
            echo json_encode(['error' => 'Error: ' . $e->getMessage()]);
        }
    }

    /**
     * Generate action buttons for quotation items list
     */
    private function _generate_quotation_items_action_buttons($quotation)
    {
        $buttons = array();

        // View button
        $buttons[] = '<a href="' . base_url('vendors/quotation/detail/' . $quotation->id_quotation) . '" title="View Detail" class="btn btn-xs btn-info mr-1">
                        <i class="fe-eye"></i>
                      </a>';

        // Edit button (only for drafts)
        if ($quotation->submission_status === 'draft') {
            $buttons[] = '<a href="' . base_url('vendor_quotation/edit_items/' . $quotation->id_quotation) . '" title="Edit" class="btn btn-xs btn-warning mr-1">
                            <i class="fe-edit"></i>
                          </a>';

            $buttons[] = '<button title="Submit" class="btn btn-xs btn-success mr-1" onclick="submitQuotationItems(' . $quotation->id_quotation . ')">
                            <i class="fe-send"></i>
                          </button>';

            $buttons[] = '<button title="Delete" class="btn btn-xs btn-danger mr-1" onclick="deleteQuotationItems(' . $quotation->id_quotation . ')">
                            <i class="fe-trash-2"></i>
                          </button>';
        }

        // Withdraw button (only for submitted)
        if ($quotation->submission_status === 'submitted') {
            $buttons[] = '<button title="Withdraw" class="btn btn-xs btn-warning mr-1" onclick="withdraw_quotation(' . $quotation->id_quotation . ')">
                            <i class="fe-x"></i>
                          </button>';
        }

        // Submit button (only for withdrawn)
        if ($quotation->submission_status === 'withdrawn') {
            $buttons[] = '<button title="Submit Ulang" class="btn btn-xs btn-success mr-1" onclick="submitQuotationItems(' . $quotation->id_quotation . ')">
                            <i class="fe-send"></i>
                          </button>';
        }

        // Clone button
        $buttons[] = '<button title="Clone" class="btn btn-xs btn-secondary mr-1" onclick="cloneQuotationItems(' . $quotation->id_quotation . ')">
                        <i class="fe-copy"></i>
                      </button>';

        // Download files button
        if ($quotation->technical_proposal || $quotation->financial_proposal) {
            $buttons[] = '<button title="Download Files" class="btn btn-xs btn-dark mr-1" onclick="downloadQuotationFiles(' . $quotation->id_quotation . ')">
                            <i class="fe-download"></i>
                          </button>';
        }

        return '<div class="btn-group">' . implode('', $buttons) . '</div>';
    }

    /**
     * Detail quotation with items
     */
    public function detail_items($id_quotation)
    {
        $vendor = $this->M_vendor->get_by_user_id($this->session->userdata('user_id'));
        
        if (!$vendor) {
            show_404();
        }

        // Get quotation detail with items
        $quotation_data = $this->M_quotation_items->get_quotation_with_items($id_quotation);
        
        if (!$quotation_data || $quotation_data['quotation']->id_vendor != $vendor->id_vendor) {
            show_404();
        }

        // Get tender detail
        $tender = $this->M_tender->get_by_id($quotation_data['quotation']->id_tender);

        $this->data['title'] = 'Detail Quotation - ' . ($tender->tender_number ?: 'N/A');
        $this->data['app'] = $this->App->aplikasi();
        $this->data['m'] = 'Quotation';
        $this->data['ml'] = 'Detail Quotation';
        $this->data['tender'] = $tender;
        $this->data['vendor'] = $vendor;
        $this->data['quotation_data'] = $quotation_data;

        $this->template->load('templates/master', 'vendor/quotation/detail_quotation_items', $this->data);
    }

    /**
     * Edit quotation with items
     */
    public function edit_items($id_quotation)
    {
        $vendor = $this->M_vendor->get_by_user_id($this->session->userdata('user_id'));
        
        if (!$vendor) {
            show_404();
        }

        // Get quotation detail with items
        $quotation_data = $this->M_quotation_items->get_quotation_with_items($id_quotation);
        
        if (!$quotation_data || $quotation_data['quotation']->id_vendor != $vendor->id_vendor) {
            show_404();
        }

        // Only allow editing draft quotations
        if ($quotation_data['quotation']->submission_status !== 'draft') {
            $this->session->set_flashdata('message', 
                '<div class="alert alert-warning">Quotation yang sudah disubmit tidak dapat diedit.</div>');
            redirect('vendor_quotation');
        }

        // Get tender detail with complete PR data
        $tender = $this->M_tender->get_tender_detail_for_vendor($quotation_data['quotation']->id_tender, $vendor->id_vendor);
        if (!$tender) {
            show_404();
        }

        // Check tender deadline
        if (strtotime($tender->submission_deadline) < time()) {
            $this->session->set_flashdata('message', 
                '<div class="alert alert-danger">Batas waktu submission tender sudah habis.</div>');
            redirect('vendor_quotation');
        }

        // Handle form submission
        if ($this->input->post()) {
            $this->_handle_quotation_items_submission($quotation_data['quotation']->id_tender, $vendor->id_vendor, $quotation_data);
            return;
        }

        $this->data['title'] = 'Edit Quotation - ' . ($tender->tender_number ?: 'N/A');
        $this->data['app'] = $this->App->aplikasi();
        $this->data['m'] = 'Quotation';
        $this->data['ml'] = 'Edit Quotation';
        $this->data['tender'] = $tender;
        $this->data['vendor'] = $vendor;
        $this->data['quotation_data'] = $quotation_data;
        $this->data['is_edit'] = true;

        $this->template->load('templates/master', 'vendor/quotation/create_quotation', $this->data);
    }

    /**
     * AJAX: Submit quotation items
     */
    public function ajax_submit_items($id_quotation)
    {
        $vendor = $this->M_vendor->get_by_user_id($this->session->userdata('user_id'));
        
        if (!$vendor) {
            echo json_encode(['status' => false, 'message' => 'Vendor tidak ditemukan']);
            return;
        }

        // Check if quotation can be modified
        if (!$this->M_quotation_items->can_modify_quotation($id_quotation, $vendor->id_vendor)) {
            echo json_encode(['status' => false, 'message' => 'Quotation tidak dapat disubmit']);
            return;
        }

        // Submit quotation
        if ($this->M_quotation_items->submit_quotation($id_quotation)) {
            $this->_send_submission_notification_items($id_quotation);
            echo json_encode(['status' => true, 'message' => 'Quotation berhasil disubmit!']);
        } else {
            echo json_encode(['status' => false, 'message' => 'Gagal submit quotation']);
        }
    }

    /**
     * AJAX: Delete quotation items
     */
    public function ajax_delete_items($id_quotation)
    {
        $vendor = $this->M_vendor->get_by_user_id($this->session->userdata('user_id'));
        
        if (!$vendor) {
            echo json_encode(['status' => false, 'message' => 'Vendor tidak ditemukan']);
            return;
        }

        // Check if quotation can be modified
        if (!$this->M_quotation_items->can_modify_quotation($id_quotation, $vendor->id_vendor)) {
            echo json_encode(['status' => false, 'message' => 'Quotation tidak dapat dihapus']);
            return;
        }

        if ($this->M_quotation_items->delete_quotation($id_quotation)) {
            echo json_encode(['status' => true, 'message' => 'Quotation berhasil dihapus']);
        } else {
            echo json_encode(['status' => false, 'message' => 'Gagal menghapus quotation']);
        }
    }

    /**
     * AJAX: Clone quotation items
     */
    public function ajax_clone_items($id_quotation)
    {
        $vendor = $this->M_vendor->get_by_user_id($this->session->userdata('user_id'));
        
        if (!$vendor) {
            echo json_encode(['status' => false, 'message' => 'Vendor tidak ditemukan']);
            return;
        }

        // Get source quotation
        $quotation_data = $this->M_quotation_items->get_quotation_with_items($id_quotation);
        
        if (!$quotation_data || $quotation_data['quotation']->id_vendor != $vendor->id_vendor) {
            echo json_encode(['status' => false, 'message' => 'Quotation tidak ditemukan']);
            return;
        }

        // Clone quotation
        $source_quotation = $quotation_data['quotation'];
        $source_items = $quotation_data['items'];

        // Prepare new quotation data
        $new_quotation_data = [
            'id_tender' => $source_quotation->id_tender,
            'id_vendor' => $vendor->id_vendor,
            'quotation_type' => $source_quotation->quotation_type,
            'delivery_days' => $source_quotation->delivery_days,
            'warranty_months' => $source_quotation->warranty_months,
            'payment_terms' => $source_quotation->payment_terms,
            'technical_notes' => $source_quotation->technical_notes,
            'submission_status' => 'draft'
        ];

        // Prepare items data
        $new_items_data = [];
        foreach ($source_items as $item) {
            $new_items_data[] = [
                'device_type' => $item->device_type,
                'device_brand' => $item->device_brand,
                'device_model' => $item->device_model,
                'device_specification' => $item->device_specification,
                'quantity' => $item->quantity,
                'monthly_rental_price' => $item->monthly_rental_price,
                'rental_period_months' => $item->rental_period_months,
                'unit_condition' => $item->unit_condition,
                'warranty_months' => $item->warranty_months,
                'maintenance_included' => $item->maintenance_included,
                'installation_required' => $item->installation_required,
                'notes' => $item->notes
            ];
        }

        $new_quotation_id = $this->M_quotation_items->create_quotation_with_items($new_quotation_data, $new_items_data);

        if ($new_quotation_id) {
            echo json_encode([
                'status' => true, 
                'message' => 'Quotation berhasil di-clone!',
                'new_quotation_id' => $new_quotation_id
            ]);
        } else {
            echo json_encode(['status' => false, 'message' => 'Gagal clone quotation']);
        }
    }

    /**
     * Get quotation statistics with items
     */
    public function ajax_stats_items()
    {
        $vendor = $this->M_vendor->get_by_user_id($this->session->userdata('user_id'));
        
        if (!$vendor) {
            echo json_encode(['error' => 'Vendor tidak ditemukan']);
            return;
        }

        $stats = $this->M_quotation_items->get_vendor_quotation_stats($vendor->id_vendor);

        echo json_encode($stats);
    }

    /**
     * Store consultation quotation
     */
    public function store_consultation($id_tender)
    {
        $vendor = $this->M_vendor->get_by_user_id($this->session->userdata('user_id'));
        
        if (!$vendor) {
            show_404();
        }

        // Check if vendor is active
        if ($vendor->registration_status !== 'active') {
            $this->session->set_flashdata('message', 
                '<div class="alert alert-warning">Akun vendor Anda belum aktif. Silakan hubungi administrator.</div>');
            redirect('vendor_tender');
        }

        // Get tender detail
        $tender = $this->M_tender->get_tender_detail_for_vendor($id_tender, $vendor->id_vendor);
        if (!$tender) {
            $this->session->set_flashdata('message', 
                '<div class="alert alert-danger">Tender tidak ditemukan atau Anda tidak memiliki akses.</div>');
            redirect('vendor_tender');
        }

        // Check tender deadline
        if (strtotime($tender->submission_deadline) < time()) {
            $this->session->set_flashdata('message', 
                '<div class="alert alert-danger">Batas waktu submission tender sudah habis.</div>');
            redirect('vendor_tender');
        }

        // Handle consultation quotation submission
        $this->_handle_consultation_quotation_submission($id_tender, $vendor->id_vendor, null);
    }

    /**
     * Handle consultation quotation submission
     */
    private function _handle_consultation_quotation_submission($id_tender, $id_vendor, $existing_quotation)
    {
        // Set validation rules for consultation quotation
        $this->form_validation->set_rules('consultation_approach', 'Pendekatan Metodologi', 'required');
        $this->form_validation->set_rules('estimated_duration', 'Estimasi Durasi', 'required|numeric|greater_than[0]');
        $this->form_validation->set_rules('duration_unit', 'Unit Durasi', 'required|in_list[days,weeks,months]');
        $this->form_validation->set_rules('team_size', 'Ukuran Tim', 'required|numeric|greater_than[0]');
        $this->form_validation->set_rules('total_price', 'Total Harga', 'required|numeric|greater_than[0]');
        
        // Validate phases
        $phases = $this->input->post('phases');
        if (empty($phases) || !is_array($phases)) {
            $this->form_validation->set_rules('phases_dummy', 'Fase Layanan', 'required');
        } else {
            foreach ($phases as $index => $phase) {
                $this->form_validation->set_rules("phases[{$index}][phase_name]", "Nama Fase " . ($index + 1), 'required');
                $this->form_validation->set_rules("phases[{$index}][duration_days]", "Durasi Fase " . ($index + 1), 'required|numeric|greater_than[0]');
                $this->form_validation->set_rules("phases[{$index}][deliverables]", "Deliverable Fase " . ($index + 1), 'required');
                $this->form_validation->set_rules("phases[{$index}][cost]", "Biaya Fase " . ($index + 1), 'required|numeric|greater_than[0]');
            }
        }

        // File validation for submission
        $action = $this->input->post('action');
        if ($action === 'submit') {
            if (empty($_FILES['technical_proposal']['name']) && !$existing_quotation) {
                $this->form_validation->set_rules('technical_proposal_dummy', 'Proposal Teknis', 'required');
            }
            if (empty($_FILES['financial_proposal']['name']) && !$existing_quotation) {
                $this->form_validation->set_rules('financial_proposal_dummy', 'Proposal Keuangan', 'required');
            }
        }

        if ($this->form_validation->run() == FALSE) {
            $this->create($id_tender);
            return;
        }

        try {
            $this->db->trans_start();

            // Handle file uploads
            $uploaded_files = $this->_handle_consultation_file_uploads();
            
            // Prepare quotation data
            $quotation_data = [
                'id_tender' => $id_tender,
                'id_vendor' => $id_vendor,
                'total_price' => $this->input->post('total_price'),
                'currency' => 'IDR',
                'consultation_approach' => $this->input->post('consultation_approach'),
                'estimated_duration' => $this->input->post('estimated_duration'),
                'duration_unit' => $this->input->post('duration_unit'),
                'team_size' => $this->input->post('team_size'),
                'project_location' => $this->input->post('project_location'),
                'team_structure' => $this->input->post('team_structure'),
                'key_expertise' => $this->input->post('key_expertise'),
                'previous_experience' => $this->input->post('previous_experience'),
                'submission_status' => ($action === 'submit') ? 'submitted' : 'draft',
                'submitted_at' => ($action === 'submit') ? date('Y-m-d H:i:s') : null,
                'updated_at' => date('Y-m-d H:i:s')
            ];

            // Add uploaded files to quotation data
            if (!empty($uploaded_files)) {
                $quotation_data = array_merge($quotation_data, $uploaded_files);
            }

            // Insert or update quotation
            if ($existing_quotation) {
                $quotation_data['updated_at'] = date('Y-m-d H:i:s');
                $update_result = $this->M_quotation->update($existing_quotation->id_quotation, $quotation_data);
                $quotation_id = $existing_quotation->id_quotation;
                
                log_message('debug', 'Consultation quotation updated: id=' . $quotation_id . ', result=' . ($update_result ? 'success' : 'failed'));
                
                if (!$update_result) {
                    throw new Exception('Failed to update quotation');
                }
            } else {
                $quotation_data['created_at'] = date('Y-m-d H:i:s');
                $quotation_id = $this->M_quotation->insert($quotation_data);
                
                log_message('debug', 'Consultation quotation inserted: id=' . $quotation_id . ', data=' . json_encode($quotation_data));
                
                if (!$quotation_id || $quotation_id <= 0) {
                    $db_error = $this->db->error();
                    $last_query = $this->db->last_query();
                    log_message('error', 'Consultation quotation insert failed: ' . print_r($db_error, true));
                    log_message('error', 'Last query: ' . $last_query);
                    throw new Exception('Failed to insert quotation: ' . ($db_error['message'] ?? 'Unknown error'));
                }
            }

            // Handle service phases
            if (!empty($phases)) {
                // Validate quotation_id before proceeding
                if (!$quotation_id || $quotation_id <= 0) {
                    throw new Exception('Invalid quotation ID: ' . $quotation_id);
                }
                
                // Delete existing phases if updating
                if ($existing_quotation) {
                    $this->db->delete('vendor_quotation_services', ['id_quotation' => $quotation_id]);
                }

                // Insert new phases
                foreach ($phases as $index => $phase) {
                    $phase_data = [
                        'id_quotation' => $quotation_id,
                        'phase_name' => $phase['phase_name'],
                        'description' => $phase['description'] ?? '',
                        'deliverables' => $phase['deliverables'],
                        'duration_days' => $phase['duration_days'],
                        'cost' => $phase['cost'],
                        'payment_percentage' => $phase['payment_percentage'] ?? 0,
                        'phase_order' => $index + 1,
                        'created_at' => date('Y-m-d H:i:s')
                    ];
                    
                    $insert_result = $this->db->insert('vendor_quotation_services', $phase_data);
                    
                    if (!$insert_result) {
                        $db_error = $this->db->error();
                        $last_query = $this->db->last_query();
                        log_message('error', 'Phase insert failed: ' . print_r($db_error, true));
                        log_message('error', 'Last query: ' . $last_query);
                        throw new Exception('Failed to insert phase ' . ($index + 1) . ': ' . ($db_error['message'] ?? 'Unknown error'));
                    }
                }
                
                log_message('debug', 'Inserted ' . count($phases) . ' phases for quotation ' . $quotation_id);
            }

            $this->db->trans_complete();

            if ($this->db->trans_status() === FALSE) {
                throw new Exception('Database transaction failed');
            }

            // Success message
            $message = ($action === 'submit') ? 
                'Quotation konsultasi berhasil disubmit!' : 
                'Draft quotation konsultasi berhasil disimpan.';
            
            $this->session->set_flashdata('message', 
                '<div class="alert alert-success">' . $message . '</div>');

            redirect('vendor_tender/detail/' . $id_tender);

        } catch (Exception $e) {
            $this->db->trans_rollback();
            log_message('error', 'Consultation quotation submission error: ' . $e->getMessage());
            
            $this->session->set_flashdata('message', 
                '<div class="alert alert-danger">Terjadi kesalahan: ' . $e->getMessage() . '</div>');
            
            $this->create($id_tender);
        }
    }

    /**
     * Handle file uploads for consultation quotation
     */
    private function _handle_consultation_file_uploads()
    {
        $uploaded_files = [];
        $upload_path = './uploads/quotations/';
        
        // Ensure upload directory exists
        if (!is_dir($upload_path)) {
            mkdir($upload_path, 0755, true);
        }

        $files_to_upload = [
            'technical_proposal' => ['max_size' => 10240, 'types' => 'pdf|doc|docx'],
            'financial_proposal' => ['max_size' => 10240, 'types' => 'pdf|doc|docx|xls|xlsx'],
            'methodology_document' => ['max_size' => 5120, 'types' => 'pdf|doc|docx'],
            'team_cv' => ['max_size' => 15360, 'types' => 'pdf|doc|docx|zip']
        ];

        foreach ($files_to_upload as $field => $config) {
            if (!empty($_FILES[$field]['name'])) {
                $config_upload = [
                    'upload_path' => $upload_path,
                    'allowed_types' => $config['types'],
                    'max_size' => $config['max_size'],
                    'file_name' => time() . '_' . $field . '_' . $_FILES[$field]['name']
                ];

                $this->upload->initialize($config_upload);

                if ($this->upload->do_upload($field)) {
                    $upload_data = $this->upload->data();
                    $uploaded_files[$field] = $upload_data['file_name'];
                } else {
                    $error = $this->upload->display_errors();
                    throw new Exception("Error uploading {$field}: {$error}");
                }
            }
        }

        return $uploaded_files;
    }
}

/* End of file Vendor_quotation.php */
/* Location: ./application/controllers/Vendor_quotation.php */