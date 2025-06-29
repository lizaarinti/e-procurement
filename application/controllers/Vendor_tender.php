<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * VENDOR TENDER CONTROLLER - REAL DATABASE IMPLEMENTATION
 * File: application/controllers/Vendor_tender.php
 * Replace controller yang lama dengan yang ini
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
     * Vendor tender list page - REAL DATABASE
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
        
        // Get available tender categories for this vendor - REAL DATABASE
        $this->data['tender_categories'] = $this->M_tender->get_categories_for_vendor($vendor->business_category);
        
        // Get vendor statistics - REAL DATABASE
        $this->data['tender_stats'] = $this->M_tender->get_vendor_tender_stats($vendor->id_vendor);
        
        // Load template
        $this->template->load('templates/master', 'vendor/tender/list_tender', $this->data);
    }

    /**
     * AJAX: Get tender list for DataTables - REAL DATABASE
     */
    public function ajax_list()
    {
        try {
            // Get vendor info
            $vendor = $this->M_vendor->get_by_user_id($this->session->userdata('user_id'));
            
            if (!$vendor) {
                echo json_encode([
                    'draw' => intval($_POST['draw']),
                    'recordsTotal' => 0,
                    'recordsFiltered' => 0,
                    'data' => [],
                    'error' => 'Vendor tidak ditemukan'
                ]);
                return;
            }

            // Get REAL data dari database
            $list = $this->M_tender->get_datatables_vendor($vendor->business_category, $vendor->id_vendor);
            $data = array();
            $no = $_POST['start'];

            foreach ($list as $tender) {
                $no++;
                $row = array();

                // No
                $row[] = $no;

                // Action buttons - REAL DATABASE logic
                $actions = $this->_generate_action_buttons($tender, $vendor->id_vendor);
                $row[] = $actions;

                // Tender Info - REAL data
                $tender_info = '<strong>' . ($tender->tender_number ?: 'N/A') . '</strong><br>';
                $tender_info .= '<small class="text-muted">' . ($tender->title ?: 'No Title') . '</small>';
                $row[] = $tender_info;

                // Kategori dengan badge - REAL data
                $row[] = $this->_get_kategori_badge($tender->jenis_pengadaan);

                // Budget - REAL data
                $budget = ($tender->estimated_budget && $tender->estimated_budget > 0) ? 
                    'Rp ' . number_format($tender->estimated_budget, 0, ',', '.') : 
                    '<span class="text-muted">Tidak ditentukan</span>';
                $row[] = $budget;

                // Deadline - REAL data
                $row[] = $this->_format_deadline($tender->submission_deadline);

                // Status Quotation - REAL data
                $row[] = $this->_get_quotation_status_badge($tender);

                // Tanggal Publish - REAL data
                $publish_date = ($tender->publish_date) ? 
                    date('d/m/Y', strtotime($tender->publish_date)) : 
                    '<span class="text-muted">-</span>';
                $row[] = $publish_date;

                $data[] = $row;
            }

            // Count REAL data
            $recordsTotal = $this->M_tender->count_all_vendor($vendor->business_category, $vendor->id_vendor);
            $recordsFiltered = $this->M_tender->count_filtered_vendor($vendor->business_category, $vendor->id_vendor);

            // Output format sama seperti Purchase Request
            $output = array(
                "draw" => intval($_POST['draw']),
                "recordsTotal" => $recordsTotal,
                "recordsFiltered" => $recordsFiltered,
                "data" => $data,
            );

            echo json_encode($output);

        } catch (Exception $e) {
            // Error handling
            $output = array(
                "draw" => intval($_POST['draw']),
                "recordsTotal" => 0,
                "recordsFiltered" => 0,
                "data" => array(),
                "error" => $e->getMessage()
            );

            log_message('error', 'Vendor_tender ajax_list error: ' . $e->getMessage());
            echo json_encode($output);
        }
    }

    /**
     * View tender detail - REAL DATABASE
     */
    public function detail($id_tender)
    {
        $vendor = $this->M_vendor->get_by_user_id($this->session->userdata('user_id'));
        
        if (!$vendor) {
            show_404();
        }

        // Check access - REAL DATABASE
        $access_check = $this->M_tender->check_vendor_tender_access($id_tender, $vendor->business_category);
        if (!$access_check['status']) {
            $this->session->set_flashdata('message', 
                '<div class="alert alert-danger">' . $access_check['message'] . '</div>');
            redirect('vendor_tender');
        }

        // Get tender detail - REAL DATABASE
        $tender = $this->M_tender->get_tender_detail_for_vendor($id_tender, $vendor->id_vendor);
        
        if (!$tender) {
            show_404();
        }

        // Setup data untuk detail page
        $this->data['title'] = 'Detail Tender - ' . ($tender->tender_number ?: 'N/A');
        $this->data['app'] = $this->App->aplikasi();
        $this->data['m'] = 'Tender';
        $this->data['ml'] = 'Detail Tender';
        $this->data['tender'] = $tender;
        $this->data['vendor'] = $vendor;

        $this->template->load('templates/master', 'vendor/tender/detail_tender', $this->data);
    }

    /**
     * AJAX: Get vendor statistics for dashboard widget
     */
    public function ajax_stats()
    {
        $vendor = $this->M_vendor->get_by_user_id($this->session->userdata('user_id'));
        
        if (!$vendor) {
            echo json_encode(['error' => 'Vendor tidak ditemukan']);
            return;
        }

        $stats = $this->M_tender->get_vendor_tender_stats($vendor->id_vendor);
        echo json_encode($stats);
    }

    /**
     * AJAX: Get tender categories
     */
    public function ajax_categories()
    {
        $vendor = $this->M_vendor->get_by_user_id($this->session->userdata('user_id'));
        
        if (!$vendor) {
            echo json_encode(['error' => 'Vendor tidak ditemukan']);
            return;
        }

        $categories = $this->M_tender->get_categories_for_vendor($vendor->business_category);
        echo json_encode($categories);
    }

    /**
     * Create/Submit quotation for tender
     */
    public function submit_quotation($id_tender)
    {
        $vendor = $this->M_vendor->get_by_user_id($this->session->userdata('user_id'));
        
        if (!$vendor) {
            show_404();
        }

        // Check access
        $access_check = $this->M_tender->check_vendor_tender_access($id_tender, $vendor->business_category);
        if (!$access_check['status']) {
            $this->session->set_flashdata('message', 
                '<div class="alert alert-danger">' . $access_check['message'] . '</div>');
            redirect('vendor_tender');
        }

        // Get tender detail
        $tender = $this->M_tender->get_tender_detail_for_vendor($id_tender, $vendor->id_vendor);
        
        if (!$tender) {
            show_404();
        }

        // Setup data untuk quotation form
        $this->data['title'] = 'Submit Quotation - ' . ($tender->tender_number ?: 'N/A');
        $this->data['app'] = $this->App->aplikasi();
        $this->data['m'] = 'Tender';
        $this->data['ml'] = 'Submit Quotation';
        $this->data['tender'] = $tender;
        $this->data['vendor'] = $vendor;

        $this->template->load('templates/master', 'vendor/tender/submit_quotation', $this->data);
    }

    /**
     * Debug method - REAL DATABASE
     */
    public function debug()
    {
        if (ENVIRONMENT !== 'development') {
            show_404();
        }

        $vendor = $this->M_vendor->get_by_user_id($this->session->userdata('user_id'));
        
        echo '<h3>🔍 Debug Vendor Tender - REAL DATABASE</h3>';
        
        // Test database connection
        echo '<h4>Database Connection Test:</h4>';
        $connection_test = $this->M_tender->test_connection();
        echo '<pre>' . print_r($connection_test, true) . '</pre>';
        
        // Debug kategori yang tersedia di database
        echo '<h4>All Categories in Database:</h4>';
        $all_categories = $this->M_tender->debug_tender_categories();
        echo '<table border="1" cellpadding="5">';
        echo '<tr><th>Jenis Pengadaan</th><th>Status</th><th>Count</th></tr>';
        foreach ($all_categories as $cat) {
            echo '<tr>';
            echo '<td>' . $cat->jenis_pengadaan . '</td>';
            echo '<td>' . $cat->status . '</td>';
            echo '<td>' . $cat->count . '</td>';
            echo '</tr>';
        }
        echo '</table>';
        
        if ($vendor) {
            echo '<h4>Vendor Info:</h4>';
            echo '<pre>' . print_r($vendor, true) . '</pre>';
            
            echo '<h4>Available Categories for Vendor (REAL DATABASE):</h4>';
            try {
                $categories = $this->M_tender->get_categories_for_vendor($vendor->business_category);
                echo '<pre>' . print_r($categories, true) . '</pre>';
            } catch (Exception $e) {
                echo '<p style="color: red;"><strong>Categories Error:</strong> ' . $e->getMessage() . '</p>';
            }
            
            echo '<h4>Vendor Statistics (REAL DATABASE):</h4>';
            try {
                $stats = $this->M_tender->get_vendor_tender_stats($vendor->id_vendor);
                echo '<pre>' . print_r($stats, true) . '</pre>';
            } catch (Exception $e) {
                echo '<p style="color: red;"><strong>Stats Error:</strong> ' . $e->getMessage() . '</p>';
            }
            
            echo '<h4>SQL Query Preview:</h4>';
            try {
                $query = $this->M_tender->debug_vendor_query($vendor->business_category, $vendor->id_vendor);
                echo '<pre>' . $query . '</pre>';
            } catch (Exception $e) {
                echo '<p style="color: red;"><strong>Query Preview Error:</strong> ' . $e->getMessage() . '</p>';
            }
            
            echo '<h4>Sample Query Execution:</h4>';
            try {
                // Test dengan minimal POST data
                $_POST['start'] = 0;
                $_POST['length'] = 5;
                $_POST['search'] = array('value' => '');
                $_POST['order'] = array(array('column' => 4, 'dir' => 'asc'));
                
                $sample_results = $this->M_tender->get_datatables_vendor($vendor->business_category, $vendor->id_vendor);
                echo '<p><strong>Found ' . count($sample_results) . ' tender(s)</strong></p>';
                
                if (!empty($sample_results)) {
                    echo '<table border="1" cellpadding="5">';
                    echo '<tr><th>ID</th><th>Number</th><th>Title</th><th>Jenis</th><th>Source</th><th>Deadline</th><th>Status</th></tr>';
                    foreach ($sample_results as $tender) {
                        echo '<tr>';
                        echo '<td>' . $tender->id_tender . '</td>';
                        echo '<td>' . ($tender->tender_number ?: 'N/A') . '</td>';
                        echo '<td>' . ($tender->title ?: 'N/A') . '</td>';
                        echo '<td>' . ($tender->jenis_pengadaan ?: 'N/A') . '</td>';
                        echo '<td>' . (isset($tender->source_type) ? $tender->source_type : 'N/A') . '</td>';
                        echo '<td>' . ($tender->submission_deadline ?: 'N/A') . '</td>';
                        echo '<td>' . (isset($tender->quotation_status) ? $tender->quotation_status : 'not_submitted') . '</td>';
                        echo '</tr>';
                    }
                    echo '</table>';
                } else {
                    echo '<p><em>No tender data found. Sample data shows tender with:</em></p>';
                    echo '<ul>';
                    echo '<li>- ID: 4, Status: published, Jenis: jasa_konsultasi</li>';
                    echo '<li>- Deadline: 2025-07-27 15:48:38 (should be available)</li>';
                    echo '<li>- Check if vendor business_category contains "jasa_konsultasi"</li>';
                    echo '</ul>';
                }
                
            } catch (Exception $e) {
                echo '<p style="color: red;"><strong>Query Error:</strong> ' . $e->getMessage() . '</p>';
            }
        } else {
            echo '<h4>❌ No Vendor Found for current user</h4>';
            echo '<p>Current user_id: ' . $this->session->userdata('user_id') . '</p>';
        }
        
        echo '<h4>Database Table Check:</h4>';
        echo '<ul>';
        $tables = ['tender', 'vendor', 'vendor_quotation', 'pengajuan_pembelian_non_investasi', 'pengajuan_pembelian_investasi'];
        foreach ($tables as $table) {
            if ($this->db->table_exists($table)) {
                $count = $this->db->count_all($table);
                echo '<li>✅ Table <strong>' . $table . '</strong>: EXISTS (' . $count . ' records)</li>';
            } else {
                echo '<li>❌ Table <strong>' . $table . '</strong>: NOT EXISTS</li>';
            }
        }
        echo '</ul>';
        
        // Check sample tender data
        echo '<h4>Sample Tender Check (ID=4):</h4>';
        try {
            $this->db->where('id_tender', 4);
            $sample_tender = $this->db->get('tender')->row();
            if ($sample_tender) {
                echo '<pre>' . print_r($sample_tender, true) . '</pre>';
            } else {
                echo '<p>❌ No tender found with ID=4</p>';
            }
        } catch (Exception $e) {
            echo '<p style="color: red;">Error checking sample tender: ' . $e->getMessage() . '</p>';
        }
    }

    /**
     * HELPER METHODS untuk REAL DATABASE
     */
    
    private function _generate_action_buttons($tender, $vendor_id)
    {
        $buttons = array();
        
        // View button - always available
        $buttons[] = '<button href="javascript:void(0)" title="View Detail" class="btn btn-xs btn-info waves-effect waves-light mr-1" onclick="view_tender_detail(' . $tender->id_tender . ')">
                        <i class="fe-eye"></i>
                      </button>';

        // Logic untuk submit/edit buttons berdasarkan REAL data
        $can_submit = true;
        $has_draft = false;
        
        if (isset($tender->quotation_status)) {
            switch ($tender->quotation_status) {
                case 'submitted':
                    $can_submit = false;
                    break;
                case 'draft':
                    $can_submit = true;
                    $has_draft = true;
                    break;
            }
        }
        
        // Check deadline
        if ($tender->submission_deadline && strtotime($tender->submission_deadline) <= time()) {
            $can_submit = false;
        }

        // Submit button
        if ($can_submit && !$has_draft) {
            $buttons[] = '<button href="javascript:void(0)" title="Submit Quotation" class="btn btn-xs btn-success waves-effect waves-light mr-1" onclick="submit_quotation(' . $tender->id_tender . ')">
                            <i class="fe-send"></i>
                          </button>';
        }
        
        // Edit draft button
        if ($has_draft && isset($tender->id_quotation)) {
            $buttons[] = '<button href="javascript:void(0)" title="Edit Draft" class="btn btn-xs btn-warning waves-effect waves-light mr-1" onclick="edit_quotation(' . $tender->id_quotation . ')">
                            <i class="fe-edit"></i>
                          </button>';
        }
        
        return implode(' ', $buttons);
    }
    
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
    
    private function _format_deadline($deadline)
    {
        if (!$deadline) {
            return '<span class="text-muted">-</span>';
        }
        
        $remaining_time = strtotime($deadline) - time();
        $deadline_formatted = date('d/m/Y H:i', strtotime($deadline));
        
        if ($remaining_time <= 0) {
            return '<span class="text-danger"><strong>EXPIRED</strong><br><small>' . $deadline_formatted . '</small></span>';
        } elseif ($remaining_time <= 86400) { // 1 hari
            $hours = floor($remaining_time / 3600);
            return '<span class="text-danger"><strong>URGENT</strong><br><small>' . $hours . ' jam lagi</small></span>';
        } elseif ($remaining_time <= 259200) { // 3 hari
            $days = floor($remaining_time / 86400);
            return '<span class="text-warning"><strong>' . $days . ' hari lagi</strong><br><small>' . $deadline_formatted . '</small></span>';
        } else {
            $days = floor($remaining_time / 86400);
            return '<span class="text-success"><strong>' . $days . ' hari lagi</strong><br><small>' . $deadline_formatted . '</small></span>';
        }
    }
    
    private function _get_quotation_status_badge($tender)
    {
        $status = isset($tender->quotation_status) ? $tender->quotation_status : 'not_submitted';
        
        switch ($status) {
            case 'submitted':
                $badge = '<span class="badge badge-success">Submitted</span>';
                if (isset($tender->quotation_submitted_at)) {
                    $badge .= '<br><small class="text-muted">' . date('d/m/Y H:i', strtotime($tender->quotation_submitted_at)) . '</small>';
                }
                
                if (isset($tender->is_winner) && $tender->is_winner == 1) {
                    $badge .= '<br><span class="badge badge-warning"><i class="fe-award"></i> WINNER</span>';
                }
                return $badge;
                
            case 'draft':
                return '<span class="badge badge-secondary">Draft</span><br><small class="text-muted">Belum submit</small>';
                
            case 'not_submitted':
            default:
                return '<span class="badge badge-light">Belum Submit</span>';
        }
    }
}