<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Vendor_tender extends CI_Controller 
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
    }

    /**
     * Vendor tender list page
     */
    public function index()
    {
        // Get vendor info
        $vendor = $this->M_vendor->get_by_user_id($this->session->userdata('user_id'));
        
        if (!$vendor || $vendor->registration_status !== 'active') {
            redirect('vendor/dashboard');
        }
        
        $data['title'] = 'Daftar Tender - Vendor';
        $data['app'] = $this->App->aplikasi();
        $data['m'] = 'Tender';
        $data['ml'] = 'Daftar Tender';
        $data['vendor'] = $vendor;
        
        // Get available tender categories for this vendor
        $data['tender_categories'] = $this->M_tender->get_categories_for_vendor($vendor->business_category);
        
        $this->template->load('templates/master', 'vendor/tender/list_tender_vendor', $data);
    }

    /**
     * AJAX: Get tender list for DataTables (Vendor view - filtered by business category)
     */
    public function ajax_list()
    {
        // Get vendor info
        $vendor = $this->M_vendor->get_by_user_id($this->session->userdata('user_id'));
        
        if (!$vendor) {
            echo json_encode(['data' => []]);
            return;
        }
        
        $list = $this->M_tender->get_datatables_vendor($vendor->business_category);
        $data = array();
        $no = $_POST['start'];

        foreach ($list as $tender) {
            $no++;
            $row = array();

            // No
            $row[] = $no;

            // Tender Number & Title
            $row[] = '<strong>' . $tender->tender_number . '</strong><br>' . 
                     '<small class="text-muted">' . $tender->title . '</small>';

            // Jenis Pengadaan
            $row[] = '<span class="badge badge-info">' . ucfirst(str_replace('_', ' ', $tender->jenis_pengadaan)) . '</span>';

            // Budget
            $row[] = 'Rp ' . number_format($tender->estimated_budget, 0, ',', '.');

            // Submission Deadline
            $remaining_time = strtotime($tender->submission_deadline) - time();
            $deadline_class = '';
            $deadline_text = '';
            
            if ($remaining_time <= 0) {
                $deadline_class = 'text-danger';
                $deadline_text = 'Expired';
            } elseif ($remaining_time <= 86400) { // 1 day
                $deadline_class = 'text-danger';
                $deadline_text = 'Berakhir dalam ' . ceil($remaining_time / 3600) . ' jam';
            } elseif ($remaining_time <= 259200) { // 3 days
                $deadline_class = 'text-warning';
                $deadline_text = 'Berakhir dalam ' . ceil($remaining_time / 86400) . ' hari';
            } else {
                $deadline_class = 'text-success';
                $deadline_text = date('d/m/Y H:i', strtotime($tender->submission_deadline));
            }
            
            $row[] = '<span class="' . $deadline_class . '">' . $deadline_text . '</span>';

            // My Quotation Status
            $quotation = $this->M_quotation->get_by_tender_vendor($tender->id_tender, $vendor->id_vendor);
            if ($quotation) {
                $quotation_status = $this->_get_quotation_status_badge($quotation->submission_status);
                if ($quotation->is_winner) {
                    $quotation_status .= ' <span class="badge badge-success"><i class="fa fa-trophy"></i> Winner</span>';
                }
            } else {
                $quotation_status = '<span class="badge badge-light">Belum Submit</span>';
            }
            $row[] = $quotation_status;

            // Published Date
            $row[] = date('d/m/Y', strtotime($tender->publish_date));

            // Actions
            $row[] = $this->_get_vendor_actions($tender, $quotation, $remaining_time);

            $data[] = $row;
        }

        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->M_tender->count_all_vendor($vendor->business_category),
            "recordsFiltered" => $this->M_tender->count_filtered_vendor($vendor->business_category),
            "data" => $data,
        );

        echo json_encode($output);
    }

    /**
     * View tender detail for vendor
     */
    public function detail($id_tender)
    {
        $vendor = $this->M_vendor->get_by_user_id($this->session->userdata('user_id'));
        $tender = $this->M_tender->get_by_id($id_tender);
        
        if (!$tender || !$vendor) {
            show_404();
        }
        
        // Check if vendor's business category matches tender
        $vendor_categories = explode(',', $vendor->business_category);
        if (!in_array($tender->jenis_pengadaan, $vendor_categories)) {
            show_404();
        }
        
        $data['title'] = 'Detail Tender - ' . $tender->tender_number;
        $data['app'] = $this->App->aplikasi();
        $data['tender'] = $tender;
        $data['vendor'] = $vendor;
        $data['tender_documents'] = $this->M_tender->get_tender_documents($id_tender);
        $data['my_quotation'] = $this->M_quotation->get_by_tender_vendor($id_tender, $vendor->id_vendor);
        
        // Calculate remaining time
        $data['remaining_time'] = strtotime($tender->submission_deadline) - time();
        
        $this->template->load('templates/master', 'vendor/tender/detail_tender', $data);
    }

    /**
     * Submit quotation page
     */
    public function submit_quotation($id_tender)
    {
        $vendor = $this->M_vendor->get_by_user_id($this->session->userdata('user_id'));
        $tender = $this->M_tender->get_by_id($id_tender);
        
        if (!$tender || !$vendor) {
            show_404();
        }
        
        // Check if tender is still open for submission
        if (strtotime($tender->submission_deadline) <= time()) {
            $this->session->set_flashdata('error', 'Tender sudah melewati batas waktu submission.');
            redirect('vendor/tender');
        }
        
        // Check if already submitted
        $existing_quotation = $this->M_quotation->get_by_tender_vendor($id_tender, $vendor->id_vendor);
        if ($existing_quotation && $existing_quotation->submission_status === 'submitted') {
            $this->session->set_flashdata('info', 'Anda sudah submit quotation untuk tender ini.');
            redirect('vendor/tender/detail/' . $id_tender);
        }
        
        $data['title'] = 'Submit Quotation - ' . $tender->tender_number;
        $data['app'] = $this->App->aplikasi();
        $data['tender'] = $tender;
        $data['vendor'] = $vendor;
        $data['quotation'] = $existing_quotation; // for edit mode
        
        $this->template->load('templates/master', 'vendor/tender/submit_quotation', $data);
    }

    /**
     * Get quotation status badge
     */
    private function _get_quotation_status_badge($status)
    {
        $badges = [
            'draft' => '<span class="badge badge-secondary">Draft</span>',
            'submitted' => '<span class="badge badge-primary">Submitted</span>',
            'withdrawn' => '<span class="badge badge-warning">Withdrawn</span>'
        ];
        
        return isset($badges[$status]) ? $badges[$status] : '<span class="badge badge-info">' . ucfirst($status) . '</span>';
    }

    /**
     * Get vendor action buttons
     */
    private function _get_vendor_actions($tender, $quotation, $remaining_time)
    {
        $actions = '<div class="btn-group btn-group-sm">';
        
        // View Detail
        $actions .= '<a href="' . base_url('vendor_tender/detail/' . $tender->id_tender) . '" 
                        class="btn btn-info btn-sm" title="Detail">
                        <i class="fa fa-eye"></i>
                     </a>';
        
        // Submit/Edit Quotation (only if tender is still open)
        if ($remaining_time > 0) {
            if (!$quotation) {
                $actions .= '<a href="' . base_url('vendor_tender/submit_quotation/' . $tender->id_tender) . '" 
                                class="btn btn-success btn-sm" title="Submit Quotation">
                                <i class="fa fa-paper-plane"></i>
                             </a>';
            } elseif ($quotation->submission_status === 'draft') {
                $actions .= '<a href="' . base_url('vendor_tender/submit_quotation/' . $tender->id_tender) . '" 
                                class="btn btn-warning btn-sm" title="Edit Draft">
                                <i class="fa fa-edit"></i>
                             </a>';
            } elseif ($quotation->submission_status === 'submitted') {
                $actions .= '<span class="btn btn-light btn-sm disabled" title="Already Submitted">
                                <i class="fa fa-check"></i>
                             </span>';
            }
        } else {
            $actions .= '<span class="btn btn-secondary btn-sm disabled" title="Expired">
                            <i class="fa fa-clock"></i>
                         </span>';
        }
        
        $actions .= '</div>';
        
        return $actions;
    }
}