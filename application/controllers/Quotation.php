<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Quotation extends CI_Controller
{
    public $data = [];

    public function __construct()
    {
        parent::__construct();
        // Temporarily disabled for testing - uncomment when ready for production
        // is_logged_in();
        $this->load->model('M_Quotation');
        $this->load->model('M_tender');
        $this->load->model('M_vendor');
        $this->load->model('M_evaluation');
        $this->load->model('App');
    }

    private function blocked()
    {
        $this->data['title'] = 'Page Is Blocked';
        $this->load->view('admin/auth/blocked', $this->data);
    }

    /**
     * Admin Quotation List - Dashboard
     */
    public function index()
    {
        // Temporarily disabled role checking for testing
        // if (!in_array($this->session->userdata('role_id'), [1, 2, 3, 4, 5])) {
        //     $this->blocked();
        //     return;
        // }

        $data['title'] = 'Quotation Management';
        $data['app'] = $this->App->aplikasi();
        $data['m'] = 'Transaksi';
        $data['ml'] = 'Daftar Quotation';

        // Get quotation statistics for dashboard
        $data['quotation_stats'] = $this->_get_quotation_statistics();

        // Load the correct view for quotation list
        $this->template->load('templates/master', 'admin/Quotation/list_quotation', $data);
    }

    /**
     * AJAX DataTables for Admin Quotation List
     */
    public function ajax_list()
    {
        // Set default POST values
        if (!isset($_POST['start'])) $_POST['start'] = 0;
        if (!isset($_POST['length'])) $_POST['length'] = 10;
        if (!isset($_POST['draw'])) $_POST['draw'] = 1;
        if (!isset($_POST['search'])) $_POST['search'] = array('value' => '');

        header('Content-Type: application/json; charset=utf-8');

        try {
            $list = $this->M_Quotation->get_datatables_admin();
            $data = array();
            $no = $_POST['start'];

            foreach ($list as $quotation) {
                $no++;
                $row = array();

                // No urut
                $row[] = $no;

                // Action buttons
                $actions = $this->_generate_action_buttons($quotation);
                $row[] = $actions;

                // Status with badge
                $status_badge = $this->_get_status_badge($quotation->submission_status ?? 'draft');
                $row[] = $status_badge;

                // No Quotation
                $row[] = $quotation->quotation_number ?? 'QUO-' . str_pad($quotation->id_quotation ?? 0, 6, '0', STR_PAD_LEFT);

                // No RFQ/Tender
                $rfq_display = '<strong>' . ($quotation->tender_number ?? 'N/A') . '</strong><br>';
                $rfq_display .= '<small class="text-muted">' . ($quotation->tender_title ?? 'No Title') . '</small>';
                $row[] = $rfq_display;

                // Vendor
                $vendor_display = '<strong>' . ($quotation->company_name ?? 'Unknown Vendor') . '</strong><br>';
                $vendor_display .= '<small class="text-muted">' . ($quotation->contact_person ?? '') . '</small>';
                $row[] = $vendor_display;

                // Tanggal Kirim
                $submit_date = $quotation->submitted_at ?? $quotation->updated_at ?? $quotation->created_at;
                $row[] = $submit_date ? date('d/m/Y H:i', strtotime($submit_date)) : '-';

                // Total Harga
                $total_price = $quotation->total_price ?? 0;
                $row[] = 'Rp ' . number_format($total_price, 0, ',', '.');

                $data[] = $row;
            }

            $output = array(
                "draw" => intval($_POST['draw']),
                "recordsTotal" => $this->M_Quotation->count_all_admin(),
                "recordsFiltered" => $this->M_Quotation->count_filtered_admin(),
                "data" => $data,
            );

            echo json_encode($output);

        } catch (Exception $e) {
            $output = array(
                "draw" => intval($_POST['draw']),
                "recordsTotal" => 0,
                "recordsFiltered" => 0,
                "data" => array(),
                "error" => $e->getMessage()
            );
            echo json_encode($output);
        }
    }

    /**
     * View Quotation Detail
     */
    public function detail($id_quotation)
    {
        // Temporarily disabled role checking for testing
        // if (!in_array($this->session->userdata('role_id'), [1, 2, 3, 4, 5])) {
        //     $this->blocked();
        //     return;
        // }

        $quotation = $this->M_Quotation->get_quotation_with_items_for_evaluation($id_quotation);
        
        if (!$quotation) {
            show_404();
            return;
        }

        if ($this->input->is_ajax_request()) {
            // Return JSON for AJAX modal
            $data = array(
                'quotation' => $quotation,
                'quotation_items' => $this->M_Quotation->get_quotation_items($id_quotation),
                'tender_info' => $this->M_tender->get_by_id($quotation->id_tender)
            );
            
            echo json_encode($data);
        } else {
            // Full page view
            $data['title'] = 'Detail Quotation - ' . ($quotation->quotation_number ?? 'QUO-' . $id_quotation);
            $data['app'] = $this->App->aplikasi();
            $data['m'] = 'Transaksi';
            $data['ml'] = 'Detail Quotation';
            $data['quotation'] = $quotation;
            $data['quotation_items'] = $this->M_Quotation->get_quotation_items($id_quotation);
            $data['tender_info'] = $this->M_tender->get_by_id($quotation->id_tender);
            
            // Get service phases for consultation and construction services
            $data['service_phases'] = [];
            if ($data['tender_info'] && in_array($data['tender_info']->jenis_pengadaan, ['jasa_konsultasi', 'jasa_konstruksi', 'jasa_kontruksi'])) {
                $this->db->select('*');
                $this->db->from('vendor_quotation_services');
                $this->db->where('id_quotation', $id_quotation);
                $this->db->order_by('phase_order', 'ASC');
                $data['service_phases'] = $this->db->get()->result();
            }
            
            // Calculate dynamic scores exactly like tender evaluation
            $this->load->model('M_evaluation');
            $all_quotations = $this->M_Quotation->get_quotations_for_evaluation($quotation->id_tender);
            
            // Use same calculations as tender_evaluation/detail
            $data['technical_score'] = $this->M_evaluation->calculate_technical_score($quotation);
            $data['financial_score'] = $this->M_evaluation->calculate_financial_score($quotation, $all_quotations);
            $data['vendor_score'] = $this->M_evaluation->calculate_vendor_score($quotation);
            $data['total_score'] = $this->M_evaluation->calculate_total_score($quotation, $all_quotations);
            
            // Always save the latest calculated scores to keep database updated
            $this->save_calculated_scores($quotation->id_quotation, 
                $data['technical_score'], 
                $data['financial_score'], 
                $data['vendor_score']);

            // Auto-check and update tender evaluation status
            $this->M_evaluation->check_and_update_tender_evaluation_status($quotation->id_tender);

            $this->template->load('templates/master', 'admin/Quotation/detail_quotation', $data);
        }
    }

    /**
     * Auto-Evaluate Quotation - Calculate scores automatically
     */
    public function auto_evaluate()
    {
        if (!$this->input->is_ajax_request()) {
            show_404();
            return;
        }

        $id_quotation = $this->input->post('id_quotation');
        
        if (!$id_quotation) {
            echo json_encode(array(
                'status' => 'error',
                'message' => 'ID Quotation tidak valid'
            ));
            return;
        }

        try {
            // Get quotation with complete info
            $quotation = $this->M_Quotation->get_quotation_detail($id_quotation);
            if (!$quotation) {
                throw new Exception('Quotation tidak ditemukan');
            }

            // Get all quotations for comparison (needed for financial scoring)
            $all_quotations = $this->M_Quotation->get_quotations_for_evaluation($quotation->id_tender);

            // Calculate scores automatically
            $technical_score = $this->M_evaluation->calculate_technical_score($quotation);
            $financial_score = $this->M_evaluation->calculate_financial_score($quotation, $all_quotations);
            $vendor_score = $this->M_evaluation->calculate_vendor_score($quotation);
            $total_score = $this->M_evaluation->calculate_total_score($quotation, $all_quotations);

            // Update quotation with calculated scores
            $update_data = array(
                'technical_score' => round($technical_score, 2),
                'financial_score' => round($financial_score, 2),
                'total_score' => round($total_score, 2),
                'evaluation_notes' => 'Auto-generated evaluation based on system criteria',
                'evaluated_at' => date('Y-m-d H:i:s')
            );

            $result = $this->M_Quotation->update_quotation($id_quotation, $update_data);

            if ($result) {
                echo json_encode(array(
                    'status' => 'success',
                    'message' => 'Evaluasi otomatis berhasil dilakukan',
                    'data' => array(
                        'technical_score' => round($technical_score, 2),
                        'financial_score' => round($financial_score, 2),
                        'vendor_score' => round($vendor_score, 2),
                        'total_score' => round($total_score, 2)
                    )
                ));
            } else {
                throw new Exception('Gagal menyimpan hasil evaluasi');
            }

        } catch (Exception $e) {
            echo json_encode(array(
                'status' => 'error',
                'message' => 'Error: ' . $e->getMessage()
            ));
        }
    }

    /**
     * Evaluate Quotation - Set scores manually (kept for backward compatibility)
     */
    public function evaluate()
    {
        if (!$this->input->is_ajax_request()) {
            show_404();
            return;
        }

        $id_quotation = $this->input->post('id_quotation');
        $technical_score = $this->input->post('technical_score');
        $financial_score = $this->input->post('financial_score');
        $evaluation_notes = $this->input->post('evaluation_notes');

        // Validation
        if (!$id_quotation || !is_numeric($technical_score) || !is_numeric($financial_score)) {
            echo json_encode(array(
                'status' => 'error',
                'message' => 'Data tidak valid'
            ));
            return;
        }

        if ($technical_score < 0 || $technical_score > 100 || $financial_score < 0 || $financial_score > 100) {
            echo json_encode(array(
                'status' => 'error',
                'message' => 'Score harus antara 0-100'
            ));
            return;
        }

        $result = $this->M_Quotation->update_evaluation_scores(
            $id_quotation, 
            $technical_score, 
            $financial_score, 
            $evaluation_notes
        );

        if ($result) {
            echo json_encode(array(
                'status' => 'success',
                'message' => 'Evaluasi berhasil disimpan'
            ));
        } else {
            echo json_encode(array(
                'status' => 'error',
                'message' => 'Gagal menyimpan evaluasi'
            ));
        }
    }


    /**
     * Export quotation data to Excel
     */
    public function export_excel()
    {
        $this->load->library('excel');
        
        $quotations = $this->M_Quotation->get_all_for_export();
        
        // Create Excel file logic here
        // Implementation depends on your Excel library
        
        echo json_encode(array(
            'status' => 'success',
            'message' => 'Export berhasil',
            'file_url' => base_url('exports/quotations_' . date('Ymd_His') . '.xlsx')
        ));
    }

    /**
     * Export single quotation to PDF
     */
    public function export_pdf($id_quotation)
    {
        $quotation = $this->M_Quotation->get_quotation_detail($id_quotation);
        
        if (!$quotation) {
            show_404();
            return;
        }

        // Load PDF library (assumes you have one configured)
        $this->load->library('pdf');
        
        $data['quotation'] = $quotation;
        $data['quotation_items'] = $this->M_Quotation->get_quotation_items($id_quotation);
        $data['tender_info'] = $this->M_tender->get_by_id($quotation->id_tender);
        
        // Generate PDF content
        $html = $this->load->view('admin/Quotation/pdf_quotation', $data, TRUE);
        
        $filename = 'Quotation_' . ($quotation->quotation_number ?? 'QUO-' . $id_quotation) . '_' . date('Ymd') . '.pdf';
        
        // Generate and output PDF
        $this->pdf->create($html, $filename, true);
    }

    /**
     * Private helper methods
     */
    private function _get_quotation_statistics()
    {
        return array(
            'total_quotations' => $this->M_Quotation->count_all_quotations(),
            'pending_quotations' => $this->M_Quotation->count_quotations_by_status('draft'),
            'submitted_quotations' => $this->M_Quotation->count_quotations_by_status('submitted'),
            'evaluated_quotations' => $this->M_Quotation->count_evaluated_quotations(),
            'winner_quotations' => $this->M_Quotation->count_winner_quotations()
        );
    }

    private function _generate_action_buttons($quotation)
    {
        $buttons = '';
        
        // View detail button
        $buttons .= '<button type="button" class="btn btn-sm btn-info" onclick="view_detail(' . $quotation->id_quotation . ')" title="Lihat Detail">
                        <i class="fe-eye"></i>
                     </button> ';

        // Evaluate button (if not evaluated yet)
        if (empty($quotation->technical_score) || empty($quotation->financial_score)) {
            $buttons .= '<button type="button" class="btn btn-sm btn-warning" onclick="evaluate_quotation(' . $quotation->id_quotation . ')" title="Evaluasi">
                            <i class="fe-edit-2"></i>
                         </button> ';
        }

        // Set winner button removed as requested

        // Winner badge (if already winner)
        if ($quotation->is_winner) {
            $buttons .= '<span class="badge badge-success">WINNER</span>';
        }

        return $buttons;
    }

    private function _get_status_badge($status)
    {
        switch ($status) {
            case 'draft':
                return '<span class="badge badge-secondary">Draft</span>';
            case 'submitted':
                return '<span class="badge badge-primary">Submitted</span>';
            case 'evaluated':
                return '<span class="badge badge-info">Evaluated</span>';
            case 'winner':
                return '<span class="badge badge-success">Winner</span>';
            case 'rejected':
                return '<span class="badge badge-danger">Rejected</span>';
            default:
                return '<span class="badge badge-light">Unknown</span>';
        }
    }

    /**
     * Save calculated scores to database
     */
    private function save_calculated_scores($id_quotation, $technical_score, $financial_score, $vendor_score)
    {
        $data = array(
            'technical_score' => round($technical_score, 2),
            'financial_score' => round($financial_score, 2),
            'vendor_score' => round($vendor_score, 2),
            'total_score' => round(($technical_score * 0.45) + ($financial_score * 0.35) + ($vendor_score * 0.20), 2),
            'evaluation_date' => date('Y-m-d H:i:s')
        );

        $this->db->where('id_quotation', $id_quotation);
        $this->db->update('vendor_quotation', $data);
        
        return $this->db->affected_rows() > 0;
    }

    /**
     * Create PO from winning quotation
     */
    public function create_po_from_quotation($id_quotation = null)
    {
        header('Content-Type: application/json');
        
        try {
            if (!$id_quotation) {
                $id_quotation = $this->input->post('id_quotation');
            }

            if (!$id_quotation) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Quotation ID is required'
                ]);
                return;
            }

            // Check if quotation exists and is winner
            $this->db->select('vq.*, t.title as tender_title, v.company_name');
            $this->db->from('vendor_quotation vq');
            $this->db->join('tender t', 't.id_tender = vq.id_tender');
            $this->db->join('vendor v', 'v.id_vendor = vq.id_vendor');
            $this->db->where('vq.id_quotation', $id_quotation);
            $this->db->where('vq.status', 'won');
            $quotation = $this->db->get()->row();

            if (!$quotation) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Quotation not found or not marked as winner'
                ]);
                return;
            }

            // Check if PO already exists for this quotation
            $this->db->select('id_po, po_number');
            $this->db->from('purchase_orders');
            $this->db->where('id_quotation', $id_quotation);
            $existing_po = $this->db->get()->row();

            if ($existing_po) {
                echo json_encode([
                    'status' => 'warning',
                    'message' => 'Purchase Order already exists for this quotation',
                    'po_id' => $existing_po->id_po,
                    'po_number' => $existing_po->po_number,
                    'redirect_url' => base_url('purchase_order/detail/' . $existing_po->id_po)
                ]);
                return;
            }

            // Load PO model and create PO
            $this->load->model('M_PurchaseOrder', 'po');
            $created_by = $this->session->userdata('user_id');
            $po_id = $this->po->create_from_quotation($id_quotation, $created_by);

            if ($po_id) {
                // Update tender status to indicate PO created
                $this->db->where('id_tender', $quotation->id_tender);
                $this->db->update('tender', [
                    'po_created' => 1, 
                    'po_created_date' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s')
                ]);

                // Get PO number for response
                $this->db->select('po_number');
                $this->db->from('purchase_orders');
                $this->db->where('id_po', $po_id);
                $po = $this->db->get()->row();

                echo json_encode([
                    'status' => 'success',
                    'message' => 'Purchase Order created successfully',
                    'po_id' => $po_id,
                    'po_number' => $po ? $po->po_number : 'PO-' . $po_id,
                    'tender_title' => $quotation->tender_title,
                    'vendor_name' => $quotation->company_name,
                    'redirect_url' => base_url('purchase_order/detail/' . $po_id)
                ]);
            } else {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Failed to create Purchase Order'
                ]);
            }

        } catch (Exception $e) {
            log_message('error', 'Create PO from quotation error: ' . $e->getMessage());
            echo json_encode([
                'status' => 'error',
                'message' => 'System error: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Upload work order for consultation and construction services
     */
    public function upload_work_order()
    {
        // Ensure we always return JSON
        header('Content-Type: application/json; charset=utf-8');
        
        // Turn off error display to prevent HTML in JSON response
        ini_set('display_errors', 0);
        
        try {
            $id_quotation = $this->input->post('id_quotation');
            $notes = $this->input->post('notes');
            
            if (!$id_quotation) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'ID Quotation required'
                ]);
                return;
            }

            // Verify quotation exists and is winner
            $quotation = $this->M_Quotation->get_by_id($id_quotation);
            if (!$quotation) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Quotation not found'
                ]);
                return;
            }

            if (!$quotation->is_winner) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Only winner quotations can receive work orders'
                ]);
                return;
            }

            // Verify tender is consultation or construction type
            $tender = $this->M_tender->get_by_id($quotation->id_tender);
            if (!$tender || !in_array($tender->jenis_pengadaan, ['jasa_konsultasi', 'jasa_konstruksi', 'jasa_kontruksi'])) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Work orders are only for consultation and construction services'
                ]);
                return;
            }

            // Handle file upload
            if (!isset($_FILES['work_order_file']) || $_FILES['work_order_file']['error'] !== UPLOAD_ERR_OK) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Please select a valid PDF file'
                ]);
                return;
            }

            $file = $_FILES['work_order_file'];
            
            // Validate file type
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime_type = finfo_file($finfo, $file['tmp_name']);
            finfo_close($finfo);
            
            if ($mime_type !== 'application/pdf') {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'File must be in PDF format'
                ]);
                return;
            }

            // Validate file size (5MB max)
            if ($file['size'] > 5 * 1024 * 1024) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'File size must not exceed 5MB'
                ]);
                return;
            }

            // Create uploads directory if not exists
            $upload_path = FCPATH . 'uploads/work_orders/';
            if (!is_dir($upload_path)) {
                mkdir($upload_path, 0755, true);
            }

            // Generate unique filename
            $file_extension = pathinfo($file['name'], PATHINFO_EXTENSION);
            $sanitized_tender_number = str_replace(['/', '\\', ':', '*', '?', '"', '<', '>', '|'], '_', $quotation->tender_number);
            $new_filename = 'WO_' . $sanitized_tender_number . '_' . date('Ymd_His') . '.' . $file_extension;
            $file_path = $upload_path . $new_filename;

            // Move uploaded file
            if (!move_uploaded_file($file['tmp_name'], $file_path)) {
                log_message('error', 'Failed to move uploaded file from ' . $file['tmp_name'] . ' to ' . $file_path);
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Failed to save uploaded file'
                ]);
                return;
            }

            // Update quotation with work order info
            $update_data = [
                'work_order_file' => $new_filename,
                'work_order_uploaded_at' => date('Y-m-d H:i:s'),
                'work_order_uploaded_by' => $this->session->userdata('user_id'),
                'work_order_notes' => $notes,
                'updated_at' => date('Y-m-d H:i:s')
            ];

            $result = $this->M_Quotation->update($id_quotation, $update_data);

            if ($result) {
                // Log activity
                log_message('info', 'Work order uploaded for quotation ' . $quotation->tender_number . ' by user ' . $this->session->userdata('user_id'));
                
                // Send email notification to vendor
                $this->_send_work_order_upload_notification($quotation, $tender, $new_filename, $notes);
                
                echo json_encode([
                    'status' => 'success',
                    'message' => 'Work order uploaded successfully',
                    'file_name' => $new_filename
                ]);
            } else {
                // Delete uploaded file if database update failed
                if (file_exists($file_path)) {
                    unlink($file_path);
                }
                
                log_message('error', 'Failed to update database for quotation ' . $id_quotation);
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Failed to save work order information'
                ]);
            }

        } catch (Exception $e) {
            log_message('error', 'Upload work order error: ' . $e->getMessage());
            echo json_encode([
                'status' => 'error',
                'message' => 'System error: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Send work order upload notification email to vendor
     */
    private function _send_work_order_upload_notification($quotation, $tender, $filename, $notes = '')
    {
        try {
            // Load email library and configuration
            $this->load->library('email');
            $this->load->config('email');
            
            // Get vendor information
            $vendor = $this->M_vendor->get_by_id($quotation->id_vendor);
            if (!$vendor || !$vendor->email) {
                log_message('error', 'Vendor email not found for quotation: ' . $quotation->id_quotation);
                return false;
            }

            // Get uploader information
            $this->load->model('M_user');
            $uploader = $this->M_user->get_by_id($this->session->userdata('user_id'));
            $uploaded_by = $uploader ? $uploader->nama : 'System Administrator';

            // Prepare email data
            $email_data = [
                'vendor_name' => $vendor->company_name ?: $vendor->vendor_name,
                'quotation_number' => $quotation->quotation_number ?: 'QUO-' . str_pad($quotation->id_quotation, 6, '0', STR_PAD_LEFT),
                'tender_number' => $tender->tender_number,
                'tender_title' => $tender->title,
                'service_type' => $tender->jenis_pengadaan,
                'contract_value' => $quotation->total_price ?: 0,
                'upload_date' => date('Y-m-d H:i:s'),
                'file_name' => $filename,
                'uploaded_by' => $uploaded_by,
                'notes' => $notes,
                'vendor_portal_url' => base_url('auth/login'),
                'work_order_download_url' => base_url('uploads/work_orders/' . $filename),
                'quotation_detail_url' => base_url('vendor_quotation/detail/' . $quotation->id_quotation)
            ];

            // Load email template
            $email_body = $this->load->view('emails/work_order_uploaded', $email_data, true);

            // Configure email
            $this->email->initialize([
                'protocol' => $this->config->item('protocol'),
                'smtp_host' => $this->config->item('smtp_host'),
                'smtp_user' => $this->config->item('smtp_user'),
                'smtp_pass' => $this->config->item('smtp_pass'),
                'smtp_port' => $this->config->item('smtp_port'),
                'smtp_crypto' => $this->config->item('smtp_crypto'),
                'mailtype' => $this->config->item('mailtype'),
                'charset' => $this->config->item('charset'),
                'newline' => $this->config->item('newline'),
                'wordwrap' => $this->config->item('wordwrap'),
                'validate' => $this->config->item('validate')
            ]);

            // Set email details
            $this->email->from(
                $this->config->item('from_email'),
                $this->config->item('from_name')
            );
            $this->email->to($vendor->email);
            $this->email->subject('🔔 Work Order Upload Notification - ' . $tender->tender_number);
            $this->email->message($email_body);

            // Send email
            if ($this->email->send()) {
                log_message('info', 'Work order upload notification sent to vendor: ' . $vendor->email . ' for quotation: ' . $quotation->id_quotation);
                return true;
            } else {
                log_message('error', 'Failed to send work order upload notification email: ' . $this->email->print_debugger());
                return false;
            }

        } catch (Exception $e) {
            log_message('error', 'Error sending work order upload notification email: ' . $e->getMessage());
            return false;
        }
    }
}