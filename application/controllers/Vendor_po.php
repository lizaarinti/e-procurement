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
                
                if ($po->status == 'sent_to_vendor') {
                    $actions .= '<button class="btn btn-success" onclick="acknowledgePO(' . $po->id_po . ')" title="Acknowledge"><i class="fa fa-check"></i></button>';
                }
                
                if (in_array($po->status, ['acknowledged', 'in_progress'])) {
                    $actions .= '<button class="btn btn-warning" onclick="updateDelivery(' . $po->id_po . ')" title="Update Delivery"><i class="fa fa-truck"></i></button>';
                }
                
                $actions .= '<a href="' . base_url('vendor_po/download_po/' . $po->id_po) . '" class="btn btn-primary" title="Download PO" target="_blank"><i class="fa fa-download"></i></a>';
                $actions .= '</div>';
                $row[] = $actions;

                // Status badge
                $status_class = [
                    'sent_to_vendor' => 'info',
                    'acknowledged' => 'primary',
                    'in_progress' => 'warning',
                    'delivered' => 'success',
                    'completed' => 'success'
                ];
                $row[] = '<span class="badge badge-' . ($status_class[$po->status] ?? 'secondary') . '">' . ucwords(str_replace('_', ' ', $po->status)) . '</span>';

                $row[] = $po->po_number;
                $row[] = date('d/m/Y', strtotime($po->po_date));
                $row[] = $po->tender_title;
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

            // Verify PO belongs to vendor and is in correct status
            $this->db->select('*');
            $this->db->from('purchase_orders');
            $this->db->where('id_po', $id_po);
            $this->db->where('id_vendor', $vendor_id);
            $this->db->where('status', 'sent_to_vendor');
            $po = $this->db->get()->row();

            if (!$po) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'PO not found or cannot be acknowledged'
                ]);
                return;
            }

            $notes = $this->input->post('notes') ?: 'PO acknowledged by vendor';
            $result = $this->po->update_status($id_po, 'acknowledged', $user_id, $notes);

            if ($result) {
                echo json_encode([
                    'status' => 'success',
                    'message' => 'PO acknowledged successfully'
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
            
            // Debug: Log all POST data
            log_message('info', 'Update delivery POST data: ' . json_encode($this->input->post()));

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
            
            // Debug: Log delivery data before saving
            log_message('info', 'Delivery data to save: ' . json_encode($delivery_data));

            $result = $this->po->update_delivery($id_po, $delivery_data);
            
            // Debug: Log update result
            log_message('info', 'Update delivery result: ' . ($result ? 'success' : 'failed'));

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
     * Download PO Document
     */
    public function download_po($id_po)
    {
        $vendor_id = $this->get_vendor_id();
        
        // Verify PO belongs to vendor
        $this->db->select('*');
        $this->db->from('purchase_orders po');
        $this->db->where('po.id_po', $id_po);
        $this->db->where('po.id_vendor', $vendor_id);
        $po = $this->db->get()->row();

        if (!$po) {
            show_404();
        }

        // Redirect to admin PO PDF generation
        redirect('purchase_order/generate_pdf/' . $id_po);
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
}
?>