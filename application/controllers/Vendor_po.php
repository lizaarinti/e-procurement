<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Vendor_po extends CI_Controller
{
    public $data = [];

    public function __construct()
    {
        parent::__construct();
        is_logged_in();
        
        // Check if user is vendor (role_id = 5)
        if ($this->session->userdata('role_id') != 5) {
            redirect('auth/blocked');
        }
        
        $this->load->model('M_PurchaseOrder', 'po');
        $this->load->model('M_vendor', 'vendor');
        $this->load->model('App');
        
        $this->load->library('upload');
        $this->load->helper(['url', 'form', 'security', 'download']);
    }

    /**
     * Vendor PO Dashboard
     */
    public function index()
    {
        $vendor_id = $this->get_vendor_id();
        
        if (!$vendor_id) {
            $this->session->set_flashdata('error', 'Vendor profile not found');
            redirect('auth/logout');
        }

        $this->data['title'] = 'My Purchase Orders';
        $this->data['app'] = $this->App->aplikasi();
        $this->data['m'] = 'Purchase Orders';
        $this->data['ml'] = 'My POs';

        // Get PO statistics for vendor
        $this->data['stats'] = $this->get_vendor_po_statistics($vendor_id);

        $this->data['contents'] = $this->load->view('vendor/po/list_po', $this->data, TRUE);
        $this->load->view('templates/master', $this->data);
    }

    /**
     * Get vendor ID from session
     */
    private function get_vendor_id()
    {
        $user_id = $this->session->userdata('user_id');
        
        $this->db->select('id_vendor');
        $this->db->from('vendor');
        $this->db->where('user_id', $user_id);
        $vendor = $this->db->get()->row();
        
        return $vendor ? $vendor->id_vendor : null;
    }

    /**
     * Get PO Statistics for vendor
     */
    private function get_vendor_po_statistics($vendor_id)
    {
        $stats = [
            'total' => 0,
            'approved' => 0,
            'sent_to_vendor' => 0,
            'acknowledged' => 0,
            'in_progress' => 0,
            'delivered' => 0,
            'completed' => 0
        ];

        $this->db->select('status, COUNT(*) as count');
        $this->db->from('purchase_orders');
        $this->db->where('id_vendor', $vendor_id);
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
     * AJAX List for Vendor PO DataTable
     */
    public function ajax_list()
    {
        header('Content-Type: application/json');
        
        try {
            $vendor_id = $this->get_vendor_id();
            
            if (!$vendor_id) {
                echo json_encode([
                    "draw" => intval($this->input->post('draw')),
                    "recordsTotal" => 0,
                    "recordsFiltered" => 0,
                    "data" => [],
                    "error" => "Vendor not found"
                ]);
                return;
            }

            $filters = [
                'status' => $this->input->post('status')
            ];

            $list = $this->po->get_po_for_vendor($vendor_id, $filters);
            $data = [];
            $no = $this->input->post('start') ?: 0;

            foreach ($list as $po) {
                $no++;
                $row = [];

                $row[] = $no;
                
                // Actions
                $actions = '<div class="btn-group btn-group-sm">';
                $actions .= '<a href="' . base_url('vendor_po/detail/' . $po->id_po) . '" class="btn btn-info" title="Detail"><i class="fa fa-eye"></i></a>';
                
                // Acknowledge button - untuk PO yang sudah approved atau sent to vendor
                if (in_array($po->status, ['approved', 'sent_to_vendor'])) {
                    $actions .= '<button class="btn btn-success" onclick="acknowledgePO(' . $po->id_po . ')" title="Acknowledge"><i class="fa fa-check"></i></button>';
                }
                
                // Update delivery button - untuk PO yang sudah diakui atau approved (direct PO)
                if (in_array($po->status, ['approved', 'acknowledged', 'in_progress'])) {
                    $actions .= '<button class="btn btn-warning" onclick="updateDelivery(' . $po->id_po . ')" title="Update Delivery"><i class="fa fa-truck"></i></button>';
                }
                
                $actions .= '</div>';
                $row[] = $actions;

                // Status badge
                $status_class = [
                    'approved' => 'success',
                    'sent_to_vendor' => 'info',
                    'acknowledged' => 'primary',
                    'in_progress' => 'warning',
                    'delivered' => 'success',
                    'completed' => 'success'
                ];
                $row[] = '<span class="badge badge-' . ($status_class[$po->status] ?? 'secondary') . '">' . ucwords(str_replace('_', ' ', $po->status)) . '</span>';

                $row[] = $po->po_number;
                $row[] = date('d/m/Y', strtotime($po->po_date));
                $row[] = $po->tender_title ?: '<span class="text-muted">Direct PO (No Tender)</span>';
                $row[] = 'Rp ' . number_format($po->grand_total, 0, ',', '.');
                
                // Delivery status
                $delivery_status = $po->delivery_status ? ucwords($po->delivery_status) : '-';
                $tracking = $po->tracking_number ? '<br><small>Resi: ' . $po->tracking_number . '</small>' : '';
                $row[] = $delivery_status . $tracking;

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
            log_message('error', 'Vendor PO ajax_list error: ' . $e->getMessage());
            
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
     * PO Detail for Vendor
     */
    public function detail($id_po)
    {
        $vendor_id = $this->get_vendor_id();
        $po = $this->po->get_po_with_details($id_po);
        
        if (!$po || $po->id_vendor != $vendor_id) {
            show_404();
        }

        $this->data['title'] = 'Purchase Order - ' . $po->po_number;
        $this->data['po'] = $po;
        $this->data['app'] = $this->App->aplikasi();
        $this->data['m'] = 'Purchase Orders';
        $this->data['ml'] = 'PO Detail';

        $this->data['contents'] = $this->load->view('vendor/po/detail_po', $this->data, TRUE);
        $this->load->view('templates/master', $this->data);
    }

    /**
     * Acknowledge PO
     */
    public function acknowledge($id_po)
    {
        header('Content-Type: application/json');
        
        try {
            $vendor_id = $this->get_vendor_id();
            $user_id = $this->session->userdata('user_id');

            // Verify PO belongs to vendor and is in correct status for acknowledgment
            $this->db->select('*');
            $this->db->from('purchase_orders');
            $this->db->where('id_po', $id_po);
            $this->db->where('id_vendor', $vendor_id);
            $this->db->where_in('status', ['approved', 'sent_to_vendor']); // Allow both statuses
            $po = $this->db->get()->row();

            if (!$po) {
                // Debug: Check if PO exists at all
                $this->db->select('*');
                $this->db->from('purchase_orders');
                $this->db->where('id_po', $id_po);
                $debug_po = $this->db->get()->row();
                
                $debug_message = 'PO not found or cannot be acknowledged';
                if ($debug_po) {
                    $debug_message .= ". PO exists but status is '{$debug_po->status}' and vendor is '{$debug_po->id_vendor}' (expected vendor: {$vendor_id})";
                }
                
                log_message('debug', 'Acknowledge PO failed: ' . $debug_message);
                echo json_encode([
                    'status' => 'error',
                    'message' => $debug_message
                ]);
                return;
            }

            $notes = $this->input->post('notes') ?: 'PO acknowledged by vendor';
            $result = $this->po->update_status($id_po, 'acknowledged', $user_id, $notes);

            if ($result) {
                // Check if payment information exists
                $this->db->select('id_payment');
                $this->db->from('vendor_payment_info');
                $this->db->where('id_po', $id_po);
                $payment_info = $this->db->get()->row();

                $message = 'PO acknowledged successfully';
                if (!$payment_info) {
                    $message .= '. Please add your payment information before proceeding with delivery updates.';
                }

                echo json_encode([
                    'status' => 'success',
                    'message' => $message
                ]);
            } else {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Failed to acknowledge PO'
                ]);
            }

        } catch (Exception $e) {
            log_message('error', 'Acknowledge PO error: ' . $e->getMessage());
            echo json_encode([
                'status' => 'error',
                'message' => 'System error: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Update Delivery Information
     */
    public function update_delivery($id_po)
    {
        header('Content-Type: application/json');
        
        try {
            $vendor_id = $this->get_vendor_id();
            
            // Verify PO belongs to vendor
            $this->db->select('*');
            $this->db->from('purchase_orders');
            $this->db->where('id_po', $id_po);
            $this->db->where('id_vendor', $vendor_id);
            $po = $this->db->get()->row();

            if (!$po) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'PO not found'
                ]);
                return;
            }

            // Check if payment information exists
            $this->db->select('id_payment');
            $this->db->from('vendor_payment_info');
            $this->db->where('id_po', $id_po);
            $payment_info = $this->db->get()->row();

            if (!$payment_info) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Payment information must be submitted before updating delivery status. Please add your payment information first.'
                ]);
                return;
            }

            $delivery_data = [];
            
            // Update basic delivery info
            if ($this->input->post('tracking_number')) {
                $delivery_data['tracking_number'] = $this->input->post('tracking_number');
            }
            
            if ($this->input->post('courier_name')) {
                $delivery_data['courier_name'] = $this->input->post('courier_name');
            }
            
            if ($this->input->post('delivery_status')) {
                $delivery_data['delivery_status'] = $this->input->post('delivery_status');
                
                // Set dates based on status
                if ($this->input->post('delivery_status') == 'shipped') {
                    $delivery_data['shipped_date'] = date('Y-m-d H:i:s');
                } elseif ($this->input->post('delivery_status') == 'delivered') {
                    $delivery_data['delivered_date'] = date('Y-m-d H:i:s');
                    $delivery_data['recipient_name'] = $this->input->post('recipient_name');
                }
            }
            
            if ($this->input->post('notes')) {
                $delivery_data['notes'] = $this->input->post('notes');
            }

            // Handle proof image upload
            if (!empty($_FILES['proof_image']['name'])) {
                $config['upload_path'] = './uploads/delivery_proof/';
                $config['allowed_types'] = 'jpg|jpeg|png';
                $config['max_size'] = 2048; // 2MB
                $config['file_name'] = 'delivery_proof_' . $id_po . '_' . time();

                // Create directory if not exists
                if (!is_dir($config['upload_path'])) {
                    mkdir($config['upload_path'], 0755, true);
                }

                $this->upload->initialize($config);

                if ($this->upload->do_upload('proof_image')) {
                    $upload_data = $this->upload->data();
                    $delivery_data['proof_image'] = $config['upload_path'] . $upload_data['file_name'];
                } else {
                    echo json_encode([
                        'status' => 'error',
                        'message' => 'Image upload failed: ' . $this->upload->display_errors('', '')
                    ]);
                    return;
                }
            }

            if (empty($delivery_data)) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'No data to update'
                ]);
                return;
            }

            $result = $this->po->update_delivery($id_po, $delivery_data);

            if ($result) {
                // Update PO status if delivered
                if (isset($delivery_data['delivery_status']) && $delivery_data['delivery_status'] == 'delivered') {
                    $user_id = $this->session->userdata('user_id');
                    $this->po->update_status($id_po, 'delivered', $user_id, 'Items delivered by vendor');
                }

                echo json_encode([
                    'status' => 'success',
                    'message' => 'Delivery information updated successfully'
                ]);
            } else {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Failed to update delivery information'
                ]);
            }

        } catch (Exception $e) {
            log_message('error', 'Update delivery error: ' . $e->getMessage());
            echo json_encode([
                'status' => 'error',
                'message' => 'System error: ' . $e->getMessage()
            ]);
        }
    }


    /**
     * Upload Invoice/BAST Document
     */
    public function upload_document($id_po)
    {
        header('Content-Type: application/json');
        
        try {
            $vendor_id = $this->get_vendor_id();
            $document_type = $this->input->post('document_type');
            $user_id = $this->session->userdata('user_id');

            // Verify PO belongs to vendor
            $this->db->select('*');
            $this->db->from('purchase_orders');
            $this->db->where('id_po', $id_po);
            $this->db->where('id_vendor', $vendor_id);
            $po = $this->db->get()->row();

            if (!$po) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'PO not found'
                ]);
                return;
            }

            if (!in_array($document_type, ['invoice', 'bast', 'delivery_note'])) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Invalid document type'
                ]);
                return;
            }

            // Configure upload
            $config['upload_path'] = './uploads/vendor_documents/';
            $config['allowed_types'] = 'pdf|doc|docx|jpg|jpeg|png';
            $config['max_size'] = 5120; // 5MB
            $config['file_name'] = 'vendor_' . $document_type . '_' . $id_po . '_' . time();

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
            log_message('error', 'Vendor upload document error: ' . $e->getMessage());
            echo json_encode([
                'status' => 'error',
                'message' => 'System error: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Save payment information
     */
    public function save_payment_info($id_po)
    {
        header('Content-Type: application/json');
        
        try {
            $vendor_id = $this->get_vendor_id();
            
            // Get payment information from POST
            $payment_info = [
                'bank_name' => $this->input->post('bank_name'),
                'account_number' => $this->input->post('account_number'),
                'account_holder_name' => $this->input->post('account_holder_name'),
                'branch_name' => $this->input->post('branch_name') ?: null,
                'swift_code' => $this->input->post('swift_code') ?: null,
                'tax_id' => $this->input->post('tax_id') ?: null,
                'payment_notes' => $this->input->post('payment_notes') ?: null
            ];

            // Validate required payment fields
            if (empty($payment_info['bank_name']) || empty($payment_info['account_number']) || empty($payment_info['account_holder_name'])) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Bank name, account number, and account holder name are required'
                ]);
                return;
            }

            if (!$vendor_id) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Vendor profile not found'
                ]);
                return;
            }

            // Check if PO belongs to vendor
            $this->db->select('po.status, po.id_vendor');
            $this->db->from('purchase_orders po');
            $this->db->where('po.id_po', $id_po);
            $this->db->where('po.id_vendor', $vendor_id);
            $po = $this->db->get()->row();

            if (!$po) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'PO not found or does not belong to your company'
                ]);
                return;
            }

            // Save payment information
            $payment_data = [
                'id_po' => $id_po,
                'id_vendor' => $vendor_id,
                'bank_name' => $payment_info['bank_name'],
                'account_number' => $payment_info['account_number'],
                'account_holder_name' => $payment_info['account_holder_name'],
                'branch_name' => $payment_info['branch_name'],
                'swift_code' => $payment_info['swift_code'],
                'tax_id' => $payment_info['tax_id'],
                'payment_notes' => $payment_info['payment_notes']
            ];

            // Check if payment info already exists for this PO
            $this->db->select('id_payment');
            $this->db->from('vendor_payment_info');
            $this->db->where('id_po', $id_po);
            $existing = $this->db->get()->row();

            if ($existing) {
                // Update existing payment info
                $this->db->where('id_po', $id_po);
                $result = $this->db->update('vendor_payment_info', $payment_data);
                $action = 'updated';
            } else {
                // Insert new payment info
                $result = $this->db->insert('vendor_payment_info', $payment_data);
                $action = 'saved';
            }

            if ($result) {
                echo json_encode([
                    'status' => 'success',
                    'message' => 'Payment information ' . $action . ' successfully'
                ]);
            } else {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Failed to save payment information'
                ]);
            }

        } catch (Exception $e) {
            log_message('error', 'Vendor save payment info error: ' . $e->getMessage());
            echo json_encode([
                'status' => 'error',
                'message' => 'System error: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Vendor confirm BAST & NPP documents
     */
    public function confirm_final_documents($id_po)
    {
        header('Content-Type: application/json');
        
        try {
            $vendor_id = $this->get_vendor_id();
            
            if (!$vendor_id) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Vendor profile not found'
                ]);
                return;
            }

            // Check if PO belongs to vendor and is in documents_sent status
            $this->db->select('po.status, po.id_vendor');
            $this->db->from('purchase_orders po');
            $this->db->where('po.id_po', $id_po);
            $this->db->where('po.id_vendor', $vendor_id);
            $po = $this->db->get()->row();

            if (!$po) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'PO not found or does not belong to your company'
                ]);
                return;
            }

            if ($po->status !== 'documents_sent') {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'PO is not in documents_sent status. Current status: ' . $po->status
                ]);
                return;
            }

            // Check if BAST and NPP documents exist
            $this->db->select('*');
            $this->db->from('purchase_order_documents');
            $this->db->where('id_po', $id_po);
            $this->db->where_in('document_type', ['bast', 'npp']);
            $documents = $this->db->get()->result();

            if (count($documents) == 0) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'BAST or NPP documents not found'
                ]);
                return;
            }

            // Check if payment info already exists (should exist since it's required for delivery)
            $this->db->select('*');
            $this->db->from('vendor_payment_info');
            $this->db->where('id_po', $id_po);
            $existing_payment = $this->db->get()->row();

            if (!$existing_payment) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Payment information not found. Please contact support.'
                ]);
                return;
            }

            // Get confirmation notes
            $confirmation_notes = $this->input->post('confirmation_notes') ?: '';

            // Confirm documents using existing payment info
            $result = $this->po->confirm_final_documents_simple($id_po, $vendor_id, $confirmation_notes);

            if ($result) {
                echo json_encode([
                    'status' => 'success',
                    'message' => 'BAST & NPP documents confirmed successfully. PO is now completed.'
                ]);
            } else {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Failed to confirm documents'
                ]);
            }

        } catch (Exception $e) {
            log_message('error', 'Vendor confirm final documents error: ' . $e->getMessage());
            echo json_encode([
                'status' => 'error',
                'message' => 'System error: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Download document
     */
    public function download_document($id_document)
    {
        $vendor_id = $this->get_vendor_id();
        
        // Get document info and verify it belongs to vendor's PO
        $this->db->select('pod.*, po.id_vendor');
        $this->db->from('purchase_order_documents pod');
        $this->db->join('purchase_orders po', 'po.id_po = pod.id_po');
        $this->db->where('pod.id_document', $id_document);
        $this->db->where('po.id_vendor', $vendor_id);
        $document = $this->db->get()->row();
        
        if (!$document) {
            $this->session->set_flashdata('error', 'Document not found or access denied');
            redirect('vendor_po');
            return;
        }
        
        if (!file_exists($document->file_path)) {
            $this->session->set_flashdata('error', 'File not found on server');
            redirect('vendor_po/detail/' . $document->id_po);
            return;
        }
        
        // Force download
        force_download($document->document_name, file_get_contents($document->file_path));
    }
}
?>