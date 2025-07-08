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
            'in_progress' => 0,
            'completed' => 0
        ];

        $this->db->select('status, COUNT(*) as count');
        $this->db->from('purchase_orders');
        $this->db->group_by('status');
        $results = $this->db->get()->result();

        foreach ($results as $result) {
            $stats[$result->status] = $result->count;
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
                
                $actions .= '<a href="' . base_url('purchase_order/generate_pdf/' . $po->id_po) . '" class="btn btn-primary" title="Download PDF" target="_blank"><i class="fa fa-download"></i></a>';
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
                $row[] = $po->tender_title;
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
                return false;
            }

            // Configure email
            $config = [
                'protocol' => 'smtp',
                'smtp_host' => 'ssl://smtp.gmail.com',
                'smtp_port' => 465,
                'smtp_user' => 'your-email@gmail.com',
                'smtp_pass' => 'your-password',
                'mailtype' => 'html',
                'charset' => 'utf-8'
            ];

            $this->email->initialize($config);
            $this->email->from('noreply@company.com', 'E-Procurement System');
            $this->email->to($po->vendor_email);
            $this->email->subject('Purchase Order - ' . $po->po_number);

            $message = $this->load->view('emails/po_notification', ['po' => $po], TRUE);
            $this->email->message($message);

            return $this->email->send();

        } catch (Exception $e) {
            log_message('error', 'Send PO notification error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Generate PO PDF
     */
    public function generate_pdf($id_po)
    {
        $po = $this->po->get_po_with_details($id_po);
        
        if (!$po) {
            show_404();
        }

        // Load PDF library (assuming you have TCPDF or similar)
        $this->load->library('pdf');
        
        $html = $this->load->view('admin/purchase_order/po_pdf_template', ['po' => $po], TRUE);
        
        $this->pdf->createPDF($html, 'PO_' . $po->po_number, false);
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
        header('Content-Type: application/json');
        
        try {
            // Check if PO exists and is in draft status
            $this->db->select('*');
            $this->db->from('purchase_orders');
            $this->db->where('id_po', $id_po);
            $po = $this->db->get()->row();
            
            if (!$po || $po->status !== 'draft') {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'PO not found or not in draft status'
                ]);
                return;
            }
            
            $user_id = $this->session->userdata('user_id');
            $result = $this->po->update_status($id_po, 'sent_to_vendor', $user_id, 'PO sent directly to vendor');
            
            if ($result) {
                // Send notification to vendor
                $this->send_po_notification($id_po);
                
                echo json_encode([
                    'status' => 'success',
                    'message' => 'PO sent to vendor successfully'
                ]);
            } else {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Failed to send PO to vendor'
                ]);
            }
            
        } catch (Exception $e) {
            log_message('error', 'Send to vendor error: ' . $e->getMessage());
            echo json_encode([
                'status' => 'error',
                'message' => 'System error: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Download Document
     */
    public function download_document($id_document)
    {
        $this->db->select('*');
        $this->db->from('po_documents');
        $this->db->where('id_document', $id_document);
        $document = $this->db->get()->row();

        if (!$document || !file_exists($document->file_path)) {
            show_404();
        }

        force_download($document->document_name, file_get_contents($document->file_path));
    }
}
?>