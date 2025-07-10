<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Purchase_order extends CI_Controller
{
    public $data = [];

    public function __construct()
    {
        parent::__construct();
        is_logged_in();
        
        $this->load->model('M_PurchaseOrder', 'po');
        $this->load->model('M_Quotation', 'quotation');
        $this->load->model('M_vendor', 'vendor');
        $this->load->model('App');
        
        $this->load->library('upload');
        $this->load->library('email');
        $this->load->helper(['url', 'form', 'security', 'download']);
    }

    /**
     * PO List/Dashboard
     */
    public function index()
    {
        $this->data['title'] = 'Purchase Order Management';
        $this->data['app'] = $this->App->aplikasi();
        $this->data['m'] = 'Purchase Management';
        $this->data['ml'] = 'Purchase Orders';

        // Get PO statistics
        $this->data['stats'] = $this->get_po_statistics();

        $this->data['contents'] = $this->load->view('admin/purchase_order/list_po', $this->data, TRUE);
        $this->load->view('templates/master', $this->data);
    }

    /**
     * Get PO Statistics
     */
    private function get_po_statistics()
    {
        $stats = [
            'total' => 0,
            'draft' => 0,
            'pending_approval' => 0,
            'approved' => 0,
            'sent_to_vendor' => 0,
            'in_progress' => 0,
            'completed' => 0,
            'cancelled' => 0
        ];

        $this->db->select('status, COUNT(*) as count');
        $this->db->from('purchase_orders');
        $this->db->group_by('status');
        $results = $this->db->get()->result();

        foreach ($results as $result) {
            if (isset($stats[$result->status])) {
                $stats[$result->status] = $result->count;
            }
            $stats['total'] += $result->count;
        }

        return $stats;
    }

    /**
     * AJAX List for DataTable
     */
    public function ajax_list()
    {
        header('Content-Type: application/json');
        
        try {
            $filters = [
                'status' => $this->input->post('status'),
                'vendor_id' => $this->input->post('vendor_id'),
                'date_from' => $this->input->post('date_from'),
                'date_to' => $this->input->post('date_to')
            ];

            $list = $this->po->get_po_list($filters);
            $data = [];
            $no = $this->input->post('start') ?: 0;

            foreach ($list as $po) {
                $no++;
                $row = [];

                $row[] = $no;

                // Actions
                $actions = '<div class="btn-group btn-group-sm">';
                $actions .= '<a href="' . base_url('purchase_order/detail/' . $po->id_po) . '" class="btn btn-info" title="Detail"><i class="fa fa-eye"></i></a>';
                
                if ($po->status == 'draft') {
                    $actions .= '<button class="btn btn-success" onclick="sendToVendor(' . $po->id_po . ')" title="Send to Vendor"><i class="fa fa-send"></i></button>';
                }
                
                $actions .= '</div>';
                $row[] = $actions;

                // Status badge
                $status_class = [
                    'draft' => 'secondary',
                    'pending_approval' => 'warning',
                    'approved' => 'success',
                    'sent_to_vendor' => 'info',
                    'acknowledged' => 'primary',
                    'in_progress' => 'info',
                    'delivered' => 'success',
                    'completed' => 'success',
                    'cancelled' => 'danger'
                ];
                $row[] = '<span class="badge badge-' . ($status_class[$po->status] ?? 'secondary') . '">' . ucwords(str_replace('_', ' ', $po->status)) . '</span>';

                $row[] = $po->po_number;
                $row[] = date('d/m/Y', strtotime($po->po_date));
                $row[] = $po->company_name;
                $row[] = $po->tender_title ?: '<span class="text-muted">Direct PO (No Tender)</span>';
                $row[] = 'Rp ' . number_format($po->grand_total, 0, ',', '.');
                $row[] = $po->created_by_name ?: $po->created_by;

                $data[] = $row;
            }

            $output = [
                "draw" => intval($this->input->post('draw')),
                "recordsTotal" => count($list),
                "recordsFiltered" => count($list),
                "data" => $data
            ];

            echo json_encode($output);

        } catch (Exception $e) {
            log_message('error', 'PO ajax_list error: ' . $e->getMessage());
            
            $output = [
                "draw" => intval($this->input->post('draw')),
                "recordsTotal" => 0,
                "recordsFiltered" => 0,
                "data" => [],
                "error" => "Error loading data: " . $e->getMessage()
            ];
            
            echo json_encode($output);
        }
    }

    /**
     * Create PO from winning quotation
     */
    public function create_from_quotation($id_quotation = null)
    {
        header('Content-Type: application/json');
        
        try {
            // Get quotation ID from parameter or POST data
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
            $this->db->select('*');
            $this->db->from('vendor_quotation');
            $this->db->where('id_quotation', $id_quotation);
            $this->db->where('is_winner', 1);
            $quotation = $this->db->get()->row();

            if (!$quotation) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Quotation not found or not marked as winner'
                ]);
                return;
            }

            // Check if PO already exists for this quotation
            $this->db->select('id_po');
            $this->db->from('purchase_orders');
            $this->db->where('id_quotation', $id_quotation);
            $existing_po = $this->db->get()->row();

            if ($existing_po) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Purchase Order already exists for this quotation',
                    'po_id' => $existing_po->id_po
                ]);
                return;
            }

            $created_by = $this->session->userdata('user_id');
            $po_result = $this->po->create_from_quotation($id_quotation, $created_by);

            if ($po_result) {
                echo json_encode([
                    'status' => 'success',
                    'message' => 'Purchase Order created successfully',
                    'id_po' => $po_result['id_po'],
                    'po_number' => $po_result['po_number']
                ]);
            } else {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Failed to create Purchase Order'
                ]);
            }

        } catch (Exception $e) {
            log_message('error', 'Create PO error: ' . $e->getMessage());
            echo json_encode([
                'status' => 'error',
                'message' => 'System error: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * PO Detail
     */
    public function detail($id_po)
    {
        $po = $this->po->get_po_with_details($id_po);
        
        if (!$po) {
            show_404();
        }

        $this->data['title'] = 'Purchase Order Detail - ' . $po->po_number;
        $this->data['po'] = $po;
        $this->data['app'] = $this->App->aplikasi();
        $this->data['m'] = 'Purchase Management';
        $this->data['ml'] = 'PO Detail';

        $this->data['contents'] = $this->load->view('admin/purchase_order/detail_po', $this->data, TRUE);
        $this->load->view('templates/master', $this->data);
    }

    /**
     * Update PO Status
     */
    public function update_status($id_po)
    {
        header('Content-Type: application/json');
        
        try {
            $new_status = $this->input->post('status');
            $notes = $this->input->post('notes') ?: '';
            $user_id = $this->session->userdata('user_id');

            if (!$new_status) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Status is required'
                ]);
                return;
            }

            $result = $this->po->update_status($id_po, $new_status, $user_id, $notes);

            if ($result) {
                // Send notification if needed
                if ($new_status == 'sent_to_vendor') {
                    $this->send_po_notification($id_po);
                }

                echo json_encode([
                    'status' => 'success',
                    'message' => 'PO status updated successfully'
                ]);
            } else {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Failed to update PO status'
                ]);
            }

        } catch (Exception $e) {
            log_message('error', 'Update PO status error: ' . $e->getMessage());
            echo json_encode([
                'status' => 'error',
                'message' => 'System error: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Send PO notification to vendor
     */
    private function send_po_notification($id_po)
    {
        try {
            $po = $this->po->get_po_with_details($id_po);
            
            if (!$po) {
                throw new Exception('PO details not found');
            }
            
            if (empty($po->vendor_email)) {
                throw new Exception('Vendor email not found');
            }

            // Load email configuration
            $this->config->load('email', TRUE);
            $email_config = $this->config->item('email');
            
            if (!$email_config) {
                // Fallback configuration
                $email_config = [
                    'protocol' => 'smtp',
                    'smtp_host' => 'smtp.hostinger.com',
                    'smtp_user' => 'hello@baharihari.com',
                    'smtp_pass' => 'Seni@ti12345',
                    'smtp_port' => 587,
                    'smtp_crypto' => 'tls',
                    'mailtype' => 'html',
                    'charset' => 'utf-8',
                    'newline' => "\r\n"
                ];
            }

            $this->email->initialize($email_config);
            $this->email->from($email_config['smtp_user'], 'E-Procurement System');
            $this->email->to($po->vendor_email);
            $this->email->subject('Purchase Order - ' . $po->po_number);

            // Create simple email message if template doesn't exist
            $message = "
                <h3>Purchase Order Notification</h3>
                <p>Dear Vendor,</p>
                <p>You have received a new Purchase Order: <strong>{$po->po_number}</strong></p>
                <p>Please log in to your vendor portal to view the details.</p>
                <p>Thank you.</p>
                <p>E-Procurement System</p>
            ";
            
            // Try to load template, fallback to simple message
            try {
                if (file_exists(APPPATH . 'views/emails/po_notification.php')) {
                    $message = $this->load->view('emails/po_notification', ['po' => $po], TRUE);
                }
            } catch (Exception $template_error) {
                log_message('warning', 'Email template not found, using fallback message');
            }
            
            $this->email->message($message);

            if (!$this->email->send()) {
                $error = $this->email->print_debugger();
                throw new Exception('Email send failed: ' . $error);
            }
            
            return true;

        } catch (Exception $e) {
            log_message('error', 'Send PO notification error: ' . $e->getMessage());
            throw $e;
        }
    }


    /**
     * Process Approval
     */
    public function process_approval($id_po)
    {
        header('Content-Type: application/json');
        
        try {
            $approval_status = $this->input->post('approval_status'); // 'approved' or 'rejected'
            $notes = $this->input->post('notes') ?: '';
            $user_id = $this->session->userdata('user_id');

            if (!in_array($approval_status, ['approved', 'rejected'])) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Invalid approval status'
                ]);
                return;
            }

            $result = $this->po->process_approval($id_po, $user_id, $approval_status, $notes);

            if ($result) {
                echo json_encode([
                    'status' => 'success',
                    'message' => 'Approval processed successfully'
                ]);
            } else {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Failed to process approval or you are not authorized'
                ]);
            }

        } catch (Exception $e) {
            log_message('error', 'Process approval error: ' . $e->getMessage());
            echo json_encode([
                'status' => 'error',
                'message' => 'System error: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Upload Document
     */
    public function upload_document($id_po)
    {
        header('Content-Type: application/json');
        
        try {
            $document_type = $this->input->post('document_type');
            $user_id = $this->session->userdata('user_id');

            if (!$document_type) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Document type is required'
                ]);
                return;
            }

            // Configure upload
            $config['upload_path'] = './uploads/po_documents/';
            $config['allowed_types'] = 'pdf|doc|docx|jpg|jpeg|png';
            $config['max_size'] = 5120; // 5MB
            $config['file_name'] = 'PO_' . $id_po . '_' . $document_type . '_' . time();

            // Create directory if not exists
            if (!is_dir($config['upload_path'])) {
                mkdir($config['upload_path'], 0755, true);
            }

            $this->upload->initialize($config);

            if ($this->upload->do_upload('document_file')) {
                $upload_data = $this->upload->data();
                
                $file_path = $config['upload_path'] . $upload_data['file_name'];
                $document_name = $this->input->post('document_name') ?: $upload_data['orig_name'];

                $result = $this->po->save_document($id_po, $document_type, $document_name, $file_path, $user_id);

                if ($result) {
                    echo json_encode([
                        'status' => 'success',
                        'message' => 'Document uploaded successfully',
                        'file_name' => $upload_data['file_name']
                    ]);
                } else {
                    // Delete uploaded file if database save failed
                    unlink($file_path);
                    echo json_encode([
                        'status' => 'error',
                        'message' => 'Failed to save document information'
                    ]);
                }
            } else {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Upload failed: ' . $this->upload->display_errors('', '')
                ]);
            }

        } catch (Exception $e) {
            log_message('error', 'Upload document error: ' . $e->getMessage());
            echo json_encode([
                'status' => 'error',
                'message' => 'System error: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Send PO directly to vendor (skip approval)
     */
    public function send_to_vendor($id_po)
    {
        // Set headers for JSON response
        header('Content-Type: application/json');
        header('Cache-Control: no-cache, must-revalidate');
        header('Expires: Mon, 26 Jul 1997 05:00:00 GMT');
        
        // Start output buffering to prevent any unwanted output
        ob_start();
        
        try {
            // Validate input
            if (empty($id_po) || !is_numeric($id_po)) {
                throw new Exception('Invalid PO ID');
            }
            
            // Check if PO exists and is in draft status
            $this->db->select('*');
            $this->db->from('purchase_orders');
            $this->db->where('id_po', $id_po);
            $po = $this->db->get()->row();
            
            if (!$po) {
                throw new Exception('PO not found');
            }
            
            if ($po->status !== 'draft') {
                throw new Exception('PO is not in draft status. Current status: ' . $po->status);
            }
            
            $user_id = $this->session->userdata('user_id');
            if (!$user_id) {
                throw new Exception('User session not found');
            }
            
            $result = $this->po->update_status($id_po, 'sent_to_vendor', $user_id, 'PO sent directly to vendor');
            
            if ($result) {
                // Try to send notification (but don't fail if email fails)
                try {
                    $this->send_po_notification($id_po);
                    $email_status = 'Email notification sent successfully';
                } catch (Exception $email_error) {
                    log_message('error', 'Email notification failed: ' . $email_error->getMessage());
                    $email_status = 'Status updated but email notification failed';
                }
                
                // Clear any output buffer
                ob_clean();
                
                echo json_encode([
                    'status' => 'success',
                    'message' => 'PO sent to vendor successfully',
                    'email_status' => $email_status
                ]);
            } else {
                throw new Exception('Failed to update PO status in database');
            }
            
        } catch (Exception $e) {
            // Clear any output buffer
            ob_clean();
            
            log_message('error', 'Send to vendor error: ' . $e->getMessage());
            echo json_encode([
                'status' => 'error',
                'message' => $e->getMessage()
            ]);
        }
        
        // End output buffering
        ob_end_flush();
        exit;
    }

    /**
     * Admin confirm delivery
     */
    public function confirm_delivery($id_po)
    {
        header('Content-Type: application/json');
        
        try {
            $notes = $this->input->post('notes') ?: '';
            $user_id = $this->session->userdata('user_id');

            // Check if user is admin (roles 1, 2, 3)
            $this->db->select('role_id');
            $this->db->from('user');
            $this->db->where('user_id', $user_id);
            $user = $this->db->get()->row();
            
            if (!$user || !in_array($user->role_id, [1, 2, 3])) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Only admin can confirm delivery'
                ]);
                return;
            }

            // Check if delivery status is 'delivered'
            $this->db->select('pod.delivery_status, po.status');
            $this->db->from('purchase_order_delivery pod');
            $this->db->join('purchase_orders po', 'po.id_po = pod.id_po');
            $this->db->where('pod.id_po', $id_po);
            $delivery = $this->db->get()->row();

            if (!$delivery) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Delivery information not found'
                ]);
                return;
            }

            if ($delivery->delivery_status !== 'delivered') {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Can only confirm when delivery status is "delivered"'
                ]);
                return;
            }

            $result = $this->po->confirm_delivery($id_po, $user_id, $notes);

            if ($result) {
                echo json_encode([
                    'status' => 'success',
                    'message' => 'Delivery confirmed successfully. Please upload BAST & NPP documents.'
                ]);
            } else {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Failed to confirm delivery'
                ]);
            }

        } catch (Exception $e) {
            log_message('error', 'Confirm delivery error: ' . $e->getMessage());
            echo json_encode([
                'status' => 'error',
                'message' => 'System error: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Upload BAST & NPP documents
     */
    public function upload_final_documents($id_po)
    {
        header('Content-Type: application/json');
        
        try {
            $notes = $this->input->post('notes') ?: '';
            $user_id = $this->session->userdata('user_id');

            // Check if user is admin
            $this->db->select('role_id');
            $this->db->from('user');
            $this->db->where('user_id', $user_id);
            $user = $this->db->get()->row();
            
            if (!$user || !in_array($user->role_id, [1, 2, 3])) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Only admin can upload final documents'
                ]);
                return;
            }

            // Check if PO status is 'documents_pending'
            $this->db->select('status');
            $this->db->from('purchase_orders');
            $this->db->where('id_po', $id_po);
            $po = $this->db->get()->row();

            if (!$po || $po->status !== 'documents_pending') {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'PO is not in documents_pending status'
                ]);
                return;
            }

            // Configure upload
            $config['upload_path'] = './uploads/po_final_documents/';
            $config['allowed_types'] = 'pdf|doc|docx';
            $config['max_size'] = 5120; // 5MB
            
            // Create directory if not exists
            if (!is_dir($config['upload_path'])) {
                mkdir($config['upload_path'], 0755, true);
            }

            $bast_file = null;
            $npp_file = null;

            // Upload BAST file
            if (!empty($_FILES['bast_file']['name'])) {
                $config['file_name'] = 'BAST_PO_' . $id_po . '_' . time();
                $this->upload->initialize($config);

                if ($this->upload->do_upload('bast_file')) {
                    $upload_data = $this->upload->data();
                    $bast_file = [
                        'document_name' => 'BAST - ' . $upload_data['orig_name'],
                        'file_path' => $config['upload_path'] . $upload_data['file_name']
                    ];
                } else {
                    echo json_encode([
                        'status' => 'error',
                        'message' => 'BAST upload failed: ' . $this->upload->display_errors('', '')
                    ]);
                    return;
                }
            }

            // Upload NPP file
            if (!empty($_FILES['npp_file']['name'])) {
                $config['file_name'] = 'NPP_PO_' . $id_po . '_' . time();
                $this->upload->initialize($config);

                if ($this->upload->do_upload('npp_file')) {
                    $upload_data = $this->upload->data();
                    $npp_file = [
                        'document_name' => 'NPP - ' . $upload_data['orig_name'],
                        'file_path' => $config['upload_path'] . $upload_data['file_name']
                    ];
                } else {
                    // Delete BAST file if NPP upload fails
                    if ($bast_file && file_exists($bast_file['file_path'])) {
                        unlink($bast_file['file_path']);
                    }
                    
                    echo json_encode([
                        'status' => 'error',
                        'message' => 'NPP upload failed: ' . $this->upload->display_errors('', '')
                    ]);
                    return;
                }
            }

            if (!$bast_file && !$npp_file) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Please upload at least one document (BAST or NPP)'
                ]);
                return;
            }

            $result = $this->po->upload_final_documents($id_po, $bast_file, $npp_file, $user_id, $notes);

            if ($result) {
                echo json_encode([
                    'status' => 'success',
                    'message' => 'Documents uploaded successfully. Waiting for vendor confirmation.'
                ]);
            } else {
                // Delete uploaded files if database save failed
                if ($bast_file && file_exists($bast_file['file_path'])) {
                    unlink($bast_file['file_path']);
                }
                if ($npp_file && file_exists($npp_file['file_path'])) {
                    unlink($npp_file['file_path']);
                }
                
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Failed to save document information'
                ]);
            }

        } catch (Exception $e) {
            log_message('error', 'Upload final documents error: ' . $e->getMessage());
            echo json_encode([
                'status' => 'error',
                'message' => 'System error: ' . $e->getMessage()
            ]);
        }
    }

}
?>