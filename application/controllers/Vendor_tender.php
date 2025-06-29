<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * VENDOR TENDER CONTROLLER - CONSISTENT WITH EXISTING SYSTEM
 * File: application/controllers/Vendor_tender.php
 * Menggunakan pattern yang sama dengan Purchase Request
 */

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
     * Vendor tender list page - MAIN PAGE
     */
    public function index()
    {
        // Get vendor info
        $vendor = $this->M_vendor->get_by_user_id($this->session->userdata('user_id'));
        
        if (!$vendor || $vendor->registration_status !== 'active') {
            $this->session->set_flashdata('message', 
                '<div class="alert alert-warning">Akun vendor Anda belum aktif. Silakan hubungi administrator.</div>');
            redirect('vendor/dashboard');
        }
        
        // Setup data sesuai pattern yang ada
        $this->data['title'] = 'Daftar Tender - Vendor';
        $this->data['app'] = $this->App->aplikasi();
        $this->data['m'] = 'Tender';
        $this->data['ml'] = 'Daftar Tender';
        $this->data['vendor'] = $vendor;
        
        // Get available tender categories for this vendor
        $this->data['tender_categories'] = $this->_get_temp_categories($vendor->business_category);
        
        // Get vendor statistics untuk dashboard cards
        $this->data['tender_stats'] = $this->_get_temp_stats();
        
        // Load template sesuai pattern yang ada
        $this->template->load('templates/master', 'vendor/tender/list_tender', $this->data);
    }

    /**
     * AJAX: Get tender list for DataTables - SAMA SEPERTI PURCHASE REQUEST PATTERN
     */
    public function ajax_list()
    {
        // Get vendor info
        $vendor = $this->M_vendor->get_by_user_id($this->session->userdata('user_id'));
        
        if (!$vendor) {
            echo json_encode(['data' => []]);
            return;
        }

        // Get sample data (nanti akan diganti dengan real data dari model)
        $list = $this->_get_sample_tender_data();
        $data = array();
        $no = $_POST['start'];

        foreach ($list as $tender) {
            $no++;
            $row = array();

            // No - SAMA seperti Purchase Request
            $row[] = $no;

            // Action buttons - SAMA seperti Purchase Request pattern
            $id = $tender['id'];
            $actions = '';
            
            // View button
            $actions .= '<button href="javascript:void(0)" title="View Detail" class="btn btn-xs btn-info waves-effect waves-light mr-1" onclick="view_tender_detail(' . $id . ')">
                            <i class="fe-eye"></i>
                        </button>';
            
            // Submit quotation button
            if ($tender['can_submit']) {
                $actions .= '<button href="javascript:void(0)" title="Submit Quotation" class="btn btn-xs btn-success waves-effect waves-light mr-1" onclick="submit_quotation(' . $id . ')">
                                <i class="fe-send"></i>
                            </button>';
            }
            
            // Edit draft button (jika ada draft)
            if ($tender['has_draft']) {
                $actions .= '<button href="javascript:void(0)" title="Edit Draft" class="btn btn-xs btn-warning waves-effect waves-light mr-1" onclick="edit_quotation(' . $tender['quotation_id'] . ')">
                                <i class="fe-edit"></i>
                            </button>';
            }
            
            $row[] = $actions;

            // Tender Info - format seperti Purchase Request
            $tender_info = '<strong>' . $tender['tender_number'] . '</strong><br>';
            $tender_info .= '<small class="text-muted">' . $tender['title'] . '</small>';
            $row[] = $tender_info;

            // Kategori dengan badge - SAMA seperti status di Purchase Request
            $kategori_badge = '';
            switch ($tender['jenis_pengadaan']) {
                case 'barang':
                    $kategori_badge = '<span class="badge badge-primary">Pengadaan Barang</span>';
                    break;
                case 'jasa_konsultasi':
                    $kategori_badge = '<span class="badge badge-info">Jasa Konsultasi</span>';
                    break;
                case 'jasa_kontruksi':
                    $kategori_badge = '<span class="badge badge-success">Jasa Konstruksi</span>';
                    break;
                default:
                    $kategori_badge = '<span class="badge badge-secondary">' . ucfirst($tender['jenis_pengadaan']) . '</span>';
            }
            $row[] = $kategori_badge;

            // Budget
            $budget = $tender['estimated_budget'] > 0 ? 
                'Rp ' . number_format($tender['estimated_budget'], 0, ',', '.') : 
                '<span class="text-muted">-</span>';
            $row[] = $budget;

            // Deadline dengan warning colors
            $deadline_info = $this->_format_deadline($tender['submission_deadline']);
            $row[] = $deadline_info;

            // Status Quotation dengan badge
            $status_badge = $this->_get_quotation_status_badge($tender['quotation_status'], $tender['is_winner']);
            $row[] = $status_badge;

            // Tanggal Publish
            $publish_date = $tender['publish_date'] ? 
                date('d/m/Y', strtotime($tender['publish_date'])) : 
                '<span class="text-muted">-</span>';
            $row[] = $publish_date;

            $data[] = $row;
        }

        // Output format SAMA seperti Purchase Request
        $output = array(
            "draw" => intval($_POST['draw']),
            "recordsTotal" => count($list),
            "recordsFiltered" => count($list),
            "data" => $data,
        );

        echo json_encode($output);
    }

    /**
     * View tender detail
     */
    public function detail($id_tender)
    {
        $vendor = $this->M_vendor->get_by_user_id($this->session->userdata('user_id'));
        
        if (!$vendor) {
            show_404();
        }

        // Setup data untuk detail page
        $this->data['title'] = 'Detail Tender';
        $this->data['app'] = $this->App->aplikasi();
        $this->data['m'] = 'Tender';
        $this->data['ml'] = 'Detail Tender';
        $this->data['vendor'] = $vendor;
        $this->data['tender_id'] = $id_tender;

        $this->template->load('templates/master', 'vendor/tender/detail_tender', $this->data);
    }

    /**
     * HELPER METHODS - untuk generate sample data
     */
    
    private function _get_temp_categories($business_category)
    {
        $categories = array();
        
        if ($business_category) {
            $vendor_categories = explode(',', $business_category);
            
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
    
    private function _get_temp_stats()
    {
        return array(
            'available_tenders' => 5,
            'submitted_quotations' => 2,
            'draft_quotations' => 1,
            'won_tenders' => 1
        );
    }
    
    private function _get_sample_tender_data()
    {
        // Sample data array - nanti akan diganti dengan real data dari database
        $sample_data = array();
        
        for ($i = 1; $i <= 5; $i++) {
            $sample_data[] = array(
                'id' => $i,
                'tender_number' => 'TDR/00' . $i . '/06/2025',
                'title' => 'Sample Tender ' . $i . ' - Pengadaan untuk Kantor',
                'jenis_pengadaan' => ($i % 2 == 0) ? 'jasa_konsultasi' : 'barang',
                'estimated_budget' => 50000000 + ($i * 10000000),
                'submission_deadline' => date('Y-m-d H:i:s', strtotime('+' . (5 + $i) . ' days')),
                'publish_date' => date('Y-m-d H:i:s', strtotime('-' . $i . ' days')),
                'quotation_status' => $this->_get_random_status($i),
                'is_winner' => ($i == 1) ? 1 : 0,
                'can_submit' => ($i > 2) ? true : false,
                'has_draft' => ($i == 3) ? true : false,
                'quotation_id' => ($i == 3) ? 100 + $i : null
            );
        }
        
        return $sample_data;
    }
    
    private function _get_random_status($index)
    {
        $statuses = ['not_submitted', 'draft', 'submitted', 'submitted', 'not_submitted'];
        return $statuses[($index - 1) % count($statuses)];
    }
    
    private function _format_deadline($deadline)
    {
        if (!$deadline) {
            return '<span class="text-muted">-</span>';
        }

        $remaining_time = strtotime($deadline) - time();
        $deadline_class = '';
        $deadline_text = '';
        
        if ($remaining_time <= 0) {
            $deadline_class = 'text-danger font-weight-bold';
            $deadline_text = 'EXPIRED';
        } elseif ($remaining_time <= 86400) { // 1 day
            $deadline_class = 'text-danger';
            $hours = ceil($remaining_time / 3600);
            $deadline_text = 'Sisa ' . $hours . ' jam';
        } elseif ($remaining_time <= 259200) { // 3 days
            $deadline_class = 'text-warning';
            $days = ceil($remaining_time / 86400);
            $deadline_text = 'Sisa ' . $days . ' hari';
        } else {
            $deadline_class = 'text-success';
            $days = ceil($remaining_time / 86400);
            $deadline_text = 'Sisa ' . $days . ' hari';
        }

        $formatted_date = date('d/m/Y H:i', strtotime($deadline));
        
        return '<div class="text-center">' .
               '<small class="' . $deadline_class . '">' . $deadline_text . '</small><br>' .
               '<span class="text-muted" style="font-size: 11px;">' . $formatted_date . '</span>' .
               '</div>';
    }
    
    private function _get_quotation_status_badge($status, $is_winner = 0)
    {
        if ($is_winner == 1) {
            return '<span class="badge badge-success"><i class="fe-award"></i> PEMENANG</span>';
        }
        
        switch ($status) {
            case 'submitted':
                return '<span class="badge badge-info">Sudah Submit</span>';
            case 'draft':
                return '<span class="badge badge-warning">Draft</span>';
            case 'not_submitted':
            default:
                return '<span class="badge badge-light">Belum Submit</span>';
        }
    }
}