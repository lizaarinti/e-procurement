<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * VENDOR QUOTATION CONTROLLER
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
        $this->load->model('M_quotation');
        $this->load->model('App');
        
        // Set upload configuration
        $this->_set_upload_config();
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

        $this->data['title'] = 'Daftar Quotation';
        $this->data['app'] = $this->App->aplikasi();
        $this->data['m'] = 'Quotation';
        $this->data['ml'] = 'Daftar Quotation';
        $this->data['vendor'] = $vendor;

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

        // Check if vendor can submit quotation
        $can_submit = $this->M_quotation->can_submit_quotation($id_tender, $vendor->id_vendor);
        if (!$can_submit['status']) {
            $this->session->set_flashdata('message', 
                '<div class="alert alert-danger">' . $can_submit['message'] . '</div>');
            redirect('vendor_tender');
        }

        // Get tender detail
        $tender = $this->M_tender->get_tender_detail_for_vendor($id_tender, $vendor->id_vendor);
        if (!$tender) {
            show_404();
        }

        // Check if draft exists
        $existing_quotation = $this->M_quotation->get_by_tender_vendor($id_tender, $vendor->id_vendor);

        // Handle form submission
        if ($this->input->post()) {
            $this->_handle_quotation_submission($id_tender, $vendor->id_vendor, $existing_quotation);
            return;
        }

        $this->data['title'] = 'Submit Quotation - ' . $tender->tender_number;
        $this->data['app'] = $this->App->aplikasi();
        $this->data['m'] = 'Quotation';
        $this->data['ml'] = 'Submit Quotation';
        $this->data['tender'] = $tender;
        $this->data['vendor'] = $vendor;
        $this->data['quotation'] = $existing_quotation;

        $this->template->load('templates/master', 'vendor/quotation/create_quotation', $this->data);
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

        // Handle form submission
        if ($this->input->post()) {
            $this->_handle_quotation_submission($quotation->id_tender, $vendor->id_vendor, $quotation);
            return;
        }

        // Get tender detail
        $tender = $this->M_tender->get_tender_detail_for_vendor($quotation->id_tender, $vendor->id_vendor);

        $this->data['title'] = 'Edit Quotation - ' . $tender->tender_number;
        $this->data['app'] = $this->App->aplikasi();
        $this->data['m'] = 'Quotation';
        $this->data['ml'] = 'Edit Quotation';
        $this->data['tender'] = $tender;
        $this->data['vendor'] = $vendor;
        $this->data['quotation'] = $quotation;
        $this->data['is_edit'] = true;

        $this->template->load('templates/master', 'vendor/quotation/create_quotation', $this->data);
    }

    /**
     * Submit quotation (change status from draft to submitted)
     */
    public function submit($id_quotation)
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

        // Check if quotation is still draft
        if ($quotation->submission_status !== 'draft') {
            $this->session->set_flashdata('message', 
                '<div class="alert alert-warning">Quotation sudah disubmit sebelumnya.</div>');
            redirect('vendor_quotation');
        }

        // Validate required fields
        if (!$quotation->total_price || !$quotation->technical_proposal || !$quotation->financial_proposal) {
            $this->session->set_flashdata('message', 
                '<div class="alert alert-danger">Quotation belum lengkap. Pastikan harga dan file proposal sudah diisi.</div>');
            redirect('vendor_quotation/edit/' . $id_quotation);
        }

        // Submit quotation
        if ($this->M_quotation->submit_quotation($id_quotation)) {
            $this->session->set_flashdata('message', 
                '<div class="alert alert-success">Quotation berhasil disubmit!</div>');
            
            // Send notification email (optional)
            $this->_send_submission_notification($quotation);
        } else {
            $this->session->set_flashdata('message', 
                '<div class="alert alert-danger">Gagal submit quotation. Silakan coba lagi.</div>');
        }

        redirect('vendor_quotation');
    }

    /**
     * Withdraw submitted quotation
     */
    public function withdraw($id_quotation)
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

        // Only allow withdrawing submitted quotations
        if ($quotation->submission_status !== 'submitted') {
            $this->session->set_flashdata('message', 
                '<div class="alert alert-warning">Quotation tidak dapat ditarik.</div>');
            redirect('vendor_quotation');
        }

        if ($this->M_quotation->withdraw_quotation($id_quotation)) {
            $this->session->set_flashdata('message', 
                '<div class="alert alert-success">Quotation berhasil ditarik.</div>');
        } else {
            $this->session->set_flashdata('message', 
                '<div class="alert alert-danger">Gagal menarik quotation.</div>');
        }

        redirect('vendor_quotation');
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

        $list = $this->M_quotation->get_datatables_vendor_quotations($vendor->id_vendor);
        $data = array();
        $no = $_POST['start'];

        foreach ($list as $quotation) {
            $no++;
            $row = array();

            // Tender info
            $row[] = '<div>
                        <strong>' . ($quotation->tender_number ?: 'N/A') . '</strong><br>
                        <small class="text-muted">' . character_limiter($quotation->tender_title, 50) . '</small>
                      </div>';

            // Category
            $row[] = $this->_get_kategori_badge($quotation->jenis_pengadaan);

            // Price
            $price_display = $quotation->total_price > 0 ? 
                'Rp ' . number_format($quotation->total_price, 0, ',', '.') : 
                '<span class="text-muted">Belum diisi</span>';
            $row[] = $price_display;

            // Status
            $row[] = $this->_get_status_badge($quotation->submission_status);

            // Submission date
            $submission_date = $quotation->submitted_at ? 
                date('d/m/Y H:i', strtotime($quotation->submitted_at)) : 
                '<span class="text-muted">Draft</span>';
            $row[] = $submission_date;

            // Score (if evaluated)
            $score_display = $quotation->total_score > 0 ? 
                number_format($quotation->total_score, 2) : 
                '<span class="text-muted">-</span>';
            $row[] = $score_display;

            // Actions
            $row[] = $this->_generate_quotation_action_buttons($quotation);

            $data[] = $row;
        }

        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->M_quotation->count_all_vendor_quotations($vendor->id_vendor),
            "recordsFiltered" => $this->M_quotation->count_filtered_vendor_quotations($vendor->id_vendor),
            "data" => $data,
        );

        echo json_encode($output);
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

        $stats = $this->M_quotation->get_vendor_quotation_stats($vendor->id_vendor);
        echo json_encode($stats);
    }

    /**
     * Handle quotation form submission
     */
    private function _handle_quotation_submission($id_tender, $id_vendor, $existing_quotation = null)
    {
        $this->load->library('form_validation');

        // Validation rules
        $this->form_validation->set_rules('total_price', 'Total Harga', 'required|numeric');
        $this->form_validation->set_rules('currency', 'Mata Uang', 'required');
        $this->form_validation->set_rules('delivery_days', 'Waktu Pengiriman', 'required|numeric|greater_than[0]');
        $this->form_validation->set_rules('payment_terms_type', 'Syarat Pembayaran', 'required');

        if ($this->form_validation->run() == FALSE) {
            return; // Return to form with validation errors
        }

        // Prepare data
        $submission_type = $this->input->post('submission_type'); // 'draft' or 'submit'
        
        $data = array(
            'id_tender' => $id_tender,
            'id_vendor' => $id_vendor,
            'total_price' => str_replace('.', '', $this->input->post('total_price')), // Remove thousand separators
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
            $data = array_merge($data, $upload_result['data']);
        } else {
            $this->session->set_flashdata('message', 
                '<div class="alert alert-danger">' . $upload_result['message'] . '</div>');
            return;
        }

        // Save quotation
        if ($existing_quotation) {
            // Update existing
            if ($this->M_quotation->update($existing_quotation->id_quotation, $data)) {
                $message = $submission_type === 'submit' ? 
                    'Quotation berhasil disubmit!' : 
                    'Draft quotation berhasil disimpan!';
                
                $this->session->set_flashdata('message', 
                    '<div class="alert alert-success">' . $message . '</div>');
                
                if ($submission_type === 'submit') {
                    $this->_send_submission_notification($existing_quotation);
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
            'technical_proposal' => array('required' => true, 'types' => 'pdf|doc|docx', 'max_size' => 10240),
            'financial_proposal' => array('required' => true, 'types' => 'pdf|xls|xlsx', 'max_size' => 5120),
            'company_profile' => array('required' => false, 'types' => 'pdf', 'max_size' => 5120),
            'supporting_docs' => array('required' => false, 'types' => 'pdf|doc|docx|jpg|jpeg|png', 'max_size' => 20480)
        );

        foreach ($files as $field => $config) {
            if (!empty($_FILES[$field]['name'])) {
                // Configure upload
                $upload_config = array(
                    'upload_path' => $upload_path,
                    'allowed_types' => $config['types'],
                    'max_size' => $config['max_size'],
                    'file_name' => $field . '_' . time() . '_' . uniqid()
                );

                $this->upload->initialize($upload_config);

                if ($this->upload->do_upload($field)) {
                    $upload_info = $this->upload->data();
                    $upload_data[$field] = $upload_info['file_name'];
                } else {
                    if ($config['required'] && !$existing_quotation) {
                        return array(
                            'status' => false, 
                            'message' => 'Upload ' . $field . ' gagal: ' . $this->upload->display_errors('', '')
                        );
                    }
                }
            }
        }

        return array('status' => true, 'data' => $upload_data);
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
        $buttons[] = '<button title="View Detail" class="btn btn-xs btn-info mr-1" onclick="view_quotation_detail(' . $quotation->id_quotation . ')">
                        <i class="fe-eye"></i>
                      </button>';

        // Edit button (only for drafts)
        if ($quotation->submission_status === 'draft') {
            $buttons[] = '<button title="Edit" class="btn btn-xs btn-warning mr-1" onclick="edit_quotation(' . $quotation->id_quotation . ')">
                            <i class="fe-edit"></i>
                          </button>';

            $buttons[] = '<button title="Submit" class="btn btn-xs btn-success mr-1" onclick="submit_quotation(' . $quotation->id_quotation . ')">
                            <i class="fe-send"></i>
                          </button>';
        }

        // Withdraw button (only for submitted)
        if ($quotation->submission_status === 'submitted') {
            $buttons[] = '<button title="Withdraw" class="btn btn-xs btn-danger mr-1" onclick="withdraw_quotation(' . $quotation->id_quotation . ')">
                            <i class="fe-x"></i>
                          </button>';
        }

        return implode(' ', $buttons);
    }

    /**
     * Get status badge
     */
    private function _get_status_badge($status)
    {
        switch ($status) {
            case 'draft':
                return '<span class="badge badge-secondary">Draft</span>';
            case 'submitted':
                return '<span class="badge badge-success">Submitted</span>';
            case 'withdrawn':
                return '<span class="badge badge-danger">Withdrawn</span>';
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
                return '<span class="badge badge-primary">Pengadaan Barang</span>';
            case 'jasa_konsultasi':
                return '<span class="badge badge-success">Jasa Konsultasi</span>';
            case 'jasa_kontruksi':
                return '<span class="badge badge-warning">Jasa Konstruksi</span>';
            default:
                return '<span class="badge badge-info">' . ucfirst(str_replace('_', ' ', $jenis_pengadaan)) . '</span>';
        }
    }

    /**
     * Set upload configuration
     */
    private function _set_upload_config()
    {
        $this->load->library('upload');
    }

    /**
     * Send notification email when quotation is submitted
     */
    private function _send_submission_notification($quotation)
    {
        // Implementation for email notification
        // This is optional and can be implemented based on your email system
        
        // Example:
        // $this->load->library('email');
        // $this->email->from('noreply@company.com', 'Tender System');
        // $this->email->to('admin@company.com');
        // $this->email->subject('New Quotation Submitted');
        // $this->email->message('A new quotation has been submitted for tender: ' . $quotation->tender_number);
        // $this->email->send();
    }
}

/* End of file Vendor_quotation.php */
/* Location: ./application/controllers/Vendor_quotation.php */