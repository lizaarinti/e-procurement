<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Admin_tender extends CI_Controller
{
    public $data = [];

    public function __construct()
    {
        parent::__construct();
        
        // For AJAX requests, don't use is_logged_in() helper
        $is_ajax = $this->input->is_ajax_request() || 
                   strpos($this->uri->uri_string(), 'ajax_') !== false;
        
        if (!$is_ajax) {
            is_logged_in();
        }

        // Only allow admin (role_id = 1) - for non-AJAX, this will 404
        // For AJAX, this will be handled in the ajax_list method
        if (!$is_ajax && $this->session->userdata('role_id') != 1) {
            show_404();
        }

        $this->load->model('M_tender');
        $this->load->model('M_vendor');
        $this->load->model('App');
    }

    /**
     * Admin tender list page
     */
    public function index()
    {
        $data['title'] = 'Daftar Tender - Admin';
        $data['app'] = $this->App->aplikasi();
        $data['m'] = 'Tender Management';
        $data['ml'] = 'Daftar Tender';

        // Get tender statistics for dashboard cards
        $data['tender_stats'] = $this->M_tender->get_tender_statistics();

        $this->template->load('templates/master', 'admin/tender/list_tender_admin', $data);
    }

    /**
     * AJAX: Get tender list for DataTables (Admin view - all tenders) - FIXED VERSION
     */
    public function ajax_list()
    {
        // Set proper content type dan encoding first
        header('Content-Type: application/json; charset=utf-8');
        
        // Check authentication for AJAX request
        if (!$this->session->userdata('user_id') || $this->session->userdata('role_id') != 1) {
            echo json_encode(array(
                "draw" => isset($_POST['draw']) ? intval($_POST['draw']) : 1,
                "recordsTotal" => 0,
                "recordsFiltered" => 0,
                "data" => array(),
                "error" => "Unauthorized access"
            ));
            return;
        }
        
        // Set default POST values jika tidak ada
        if (!isset($_POST['start'])) $_POST['start'] = 0;
        if (!isset($_POST['length'])) $_POST['length'] = 10;
        if (!isset($_POST['draw'])) $_POST['draw'] = 1;
        if (!isset($_POST['search'])) $_POST['search'] = array('value' => '');

        try {
            // Enable error reporting for debugging
            error_reporting(E_ALL);
            ini_set('display_errors', 0);
            
            // Check if method exists
            if (!method_exists($this->M_tender, 'get_datatables_admin')) {
                throw new Exception('Method get_datatables_admin() tidak ditemukan di M_tender');
            }

            $list = $this->M_tender->get_datatables_admin();
            
            // Check if list is false or null
            if ($list === false || $list === null) {
                throw new Exception('Failed to get tender list from database');
            }
            
            // DEBUG: Log data yang diambil
            log_message('info', 'Admin_tender ajax_list: Found ' . count($list) . ' tenders');
            if (!empty($list)) {
                log_message('info', 'First tender status: ' . $list[0]->status);
            }
            $data = array();
            $no = $_POST['start'];

            foreach ($list as $tender) {
                $no++;
                $row = array();
                
                // Debug first tender data
                if ($no == 1) {
                    log_message('debug', 'First tender data: ' . json_encode($tender));
                }

                // No
                $row[] = $no;

                // Tender Number & Title - RAW HTML
                $tender_display = '<strong>' . html_escape($tender->tender_number ?? 'N/A') . '</strong><br>';
                $tender_display .= '<small class="text-muted">' . html_escape($tender->title ?? 'No Title') . '</small>';
                $row[] = $tender_display;

                // PR Number & Date - RAW HTML
                if (!empty($tender->pr_number)) {
                    $pr_display = '<strong>' . html_escape($tender->pr_number) . '</strong><br>';
                    $pr_display .= '<small class="text-muted">' . date('d/m/Y', strtotime($tender->pr_date)) . '</small>';
                    $row[] = $pr_display;
                } else {
                    $pr_display = '<span class="text-muted">No PR</span><br>';
                    $pr_display .= '<small class="text-muted">' . date('d/m/Y', strtotime($tender->created_at)) . '</small>';
                    $row[] = $pr_display;
                }

                // Jenis Pengadaan - RAW HTML
                $category = ucfirst(str_replace('_', ' ', $tender->jenis_pengadaan ?? 'N/A'));
                $row[] = '<span class="badge badge-info">' . html_escape($category) . '</span>';

                // Budget
                if (isset($tender->estimated_budget) && $tender->estimated_budget > 0) {
                    $budget = 'Rp ' . number_format($tender->estimated_budget, 0, ',', '.');
                } else {
                    $budget = '<span class="text-muted">Belum diset</span>';
                }
                $row[] = $budget;

                // Submission Deadline - RAW HTML
                if (!empty($tender->submission_deadline)) {
                    $deadline_class = '';
                    if (strtotime($tender->submission_deadline) < time()) {
                        $deadline_class = 'text-danger';
                    } elseif (strtotime($tender->submission_deadline) < strtotime('+3 days')) {
                        $deadline_class = 'text-warning';
                    } else {
                        $deadline_class = 'text-primary';
                    }
                    $deadline_display = '<span class="' . $deadline_class . '">';
                    $deadline_display .= date('d/m/Y H:i', strtotime($tender->submission_deadline));
                    $deadline_display .= '</span>';
                    $row[] = $deadline_display;
                } else {
                    $row[] = '<span class="text-muted">Belum diset</span>';
                }

                // Quotations Count
                try {
                    $quotation_count = $this->M_tender->count_quotations($tender->id_tender);
                    if ($quotation_count > 0) {
                        $row[] = '<span class="badge badge-success">' . $quotation_count . ' Penawaran</span>';
                    } else {
                        $row[] = '<span class="text-muted">Belum ada</span>';
                    }
                } catch (Exception $e) {
                    log_message('error', 'Error counting quotations for tender ' . $tender->id_tender . ': ' . $e->getMessage());
                    $row[] = '<span class="text-muted">Error</span>';
                }

                // Status - RAW HTML
                // Debug: Log the status value
                if (empty($tender->status)) {
                    log_message('warning', 'Empty status for tender ID: ' . $tender->id_tender);
                }
                $row[] = $this->_get_status_badge($tender->status);

                // Created Date - RAW HTML
                $created_date = date('d/m/Y H:i', strtotime($tender->created_at));
                $created_by = html_escape($tender->created_by_name ?? 'Unknown');
                $created_display = $created_date . '<br><small class="text-muted">oleh ' . $created_by . '</small>';
                $row[] = $created_display;

                // Actions - RAW HTML
                $actions = $this->_get_admin_actions($tender);
                // DEBUG: Log action buttons yang di-generate
                log_message('info', 'Tender ID ' . $tender->id_tender . ' Status: ' . $tender->status . ' Actions: ' . substr($actions, 0, 200));
                $row[] = $actions;

                $data[] = $row;
            }

            // Check if count methods exist
            $recordsTotal = method_exists($this->M_tender, 'count_all_admin') ?
                $this->M_tender->count_all_admin() : 0;

            $recordsFiltered = method_exists($this->M_tender, 'count_filtered_admin') ?
                $this->M_tender->count_filtered_admin() : count($data);

            $output = array(
                "draw" => intval($_POST['draw']),
                "recordsTotal" => $recordsTotal,
                "recordsFiltered" => $recordsFiltered,
                "data" => $data,
            );

            // Output tanpa encoding tambahan
            echo json_encode($output, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
            exit; // Ensure clean exit
        } catch (Exception $e) {
            $output = array(
                "draw" => intval($_POST['draw']),
                "recordsTotal" => 0,
                "recordsFiltered" => 0,
                "data" => array(),
                "error" => $e->getMessage()
            );

            // Log error untuk debugging
            log_message('error', 'Admin_tender ajax_list error: ' . $e->getMessage());
            echo json_encode($output, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
            exit; // Ensure clean exit
        }
    }

    /**
     * View tender detail
     */
    public function detail($id_tender)
    {
        // Validate tender ID
        if (empty($id_tender) || $id_tender == 0) {
            $this->session->set_flashdata('error', 'ID Tender tidak valid');
            redirect('admin_tender');
        }

        // Get basic tender info
        $tender = $this->M_tender->get_by_id($id_tender);

        if (!$tender) {
            $this->session->set_flashdata('error', 'Tender tidak ditemukan');
            redirect('admin_tender');
        }

        $data['title'] = 'Detail Tender - ' . $tender->tender_number;
        $data['app'] = $this->App->aplikasi();
        $data['m'] = 'Tender Management';
        $data['ml'] = 'Detail Tender';
        $data['tender'] = $tender;

        // Get PR items berdasarkan sumber tender
        if (!empty($tender->id_pengajuan_pembelian_non_investasi)) {
            // Untuk tender dari PR Non-Investasi langsung
            $data['pr_items'] = $this->M_tender->get_pr_non_investasi_items($tender->id_pengajuan_pembelian_non_investasi);
        } elseif (!empty($tender->id_pengajuan_pembelian_investasi)) {
            // Untuk tender dari PR Investasi - ambil data PR Keekonomian
            $pr_keekonomian = $this->M_tender->get_pr_keekonomian_by_investasi_id($tender->id_pengajuan_pembelian_investasi);

            if ($pr_keekonomian) {
                $data['pr_keekonomian'] = $pr_keekonomian;
                // Ambil items dari PR Keekonomian
                $data['pr_items'] = $this->M_tender->get_pr_non_investasi_items($pr_keekonomian->id_pengajuan_pembelian_non_investasi);
                // Ambil rekanan jika ada
                $data['pr_rekanan'] = $this->M_tender->get_pr_rekanan($pr_keekonomian->id_pengajuan_pembelian_non_investasi);
            } else {
                $data['pr_items'] = array();
                $data['pr_keekonomian'] = null;
            }
        } else {
            $data['pr_items'] = array();
        }

        // Get quotations for this tender
        try {
            $data['quotations'] = $this->M_tender->get_tender_quotations($id_tender);
        } catch (Exception $e) {
            $data['quotations'] = array();
        }

        // Get tender documents
        try {
            $data['tender_documents'] = $this->M_tender->get_tender_documents($id_tender);
        } catch (Exception $e) {
            $data['tender_documents'] = array();
        }

        // Get PR data for jasa konsultasi/konstruksi details
        $data['pr_data'] = null;
        
        if (!empty($tender->id_pengajuan_pembelian_non_investasi)) {
            // Load PR Non-Investasi data directly
            $this->load->model('M_pengajuan_pembelian_non_investasi');
            $data['pr_data'] = $this->M_pengajuan_pembelian_non_investasi->get_by_id($tender->id_pengajuan_pembelian_non_investasi);
        } elseif (!empty($tender->id_pengajuan_pembelian_investasi)) {
            // For PR Investasi, need to check if we have pr_keekonomian first
            if (isset($data['pr_keekonomian']) && !empty($data['pr_keekonomian']->id_pengajuan_pembelian_non_investasi)) {
                $this->load->model('M_pengajuan_pembelian_non_investasi');
                $data['pr_data'] = $this->M_pengajuan_pembelian_non_investasi->get_by_id($data['pr_keekonomian']->id_pengajuan_pembelian_non_investasi);
            } else {
                // If we don't have pr_keekonomian yet, we need to get it first
                $pr_keekonomian = $this->M_tender->get_pr_keekonomian_by_investasi_id($tender->id_pengajuan_pembelian_investasi);
                if ($pr_keekonomian && !empty($pr_keekonomian->id_pengajuan_pembelian_non_investasi)) {
                    $this->load->model('M_pengajuan_pembelian_non_investasi');
                    $data['pr_data'] = $this->M_pengajuan_pembelian_non_investasi->get_by_id($pr_keekonomian->id_pengajuan_pembelian_non_investasi);
                }
            }
            
            // If still no pr_data, try to get PR Investasi data directly for jasa konsultasi and jasa konstruksi fields
            if (!$data['pr_data'] && isset($tender->jenis_pengadaan) && 
                ($tender->jenis_pengadaan === 'jasa_konsultasi' || 
                 $tender->jenis_pengadaan === 'jasa_konstruksi' || 
                 $tender->jenis_pengadaan === 'jasa_kontruksi')) {
                $this->load->model('M_pengajuan_pembelian_investasi');
                $pr_investasi = $this->M_pengajuan_pembelian_investasi->get_by_id($tender->id_pengajuan_pembelian_investasi);
                if ($pr_investasi) {
                    $data['pr_data'] = $pr_investasi;
                }
            }
        }

        // Debug logging
        log_message('debug', 'Tender detail: tender_id=' . $id_tender . ', jenis_pengadaan=' . ($tender->jenis_pengadaan ?? 'null'));
        log_message('debug', 'PR data loaded: ' . ($data['pr_data'] ? 'Yes' : 'No'));
        if ($data['pr_data']) {
            log_message('debug', 'PR data fields: nama_pekerjaan_konsultasi=' . ($data['pr_data']->nama_pekerjaan_konsultasi ?? 'null'));
        }

        // Get keekonomian data if tender from PR Investasi
        if (!empty($tender->id_pengajuan_pembelian_investasi)) {
            try {
                $this->load->model('M_keekonomian');
                $data['keekonomian_data'] = $this->M_tender->get_keekonomian_by_investasi_id($tender->id_pengajuan_pembelian_investasi);
            } catch (Exception $e) {
                $data['keekonomian_data'] = null;
            }
        } else {
            $data['keekonomian_data'] = null;
        }

        // Load negotiation integration if available
        if (file_exists(APPPATH . 'models/M_negotiation.php')) {
            $this->load->model('M_negotiation');
            
            // Check if negotiation can be started
            $data['can_start_negotiation'] = $this->M_negotiation->can_start_negotiation($id_tender);
            
            // Get existing negotiations for this tender
            $data['existing_negotiations'] = $this->M_negotiation->get_by_tender($id_tender);
        } else {
            $data['can_start_negotiation'] = ['can_start' => false, 'reason' => 'Negotiation module not available'];
            $data['existing_negotiations'] = [];
        }

        $this->template->load('templates/master', 'admin/tender/detail_tender', $data);
    }

    /**
     * Publish tender
     */
    public function publish($id_tender)
    {
        $tender = $this->M_tender->get_by_id($id_tender);

        if (!$tender) {
            $response = ['status' => 'error', 'message' => 'Tender tidak ditemukan'];
        } elseif ($tender->status !== 'draft') {
            $response = ['status' => 'error', 'message' => 'Tender sudah dipublish sebelumnya'];
        } else {
            $data = [
                'status' => 'published',
                'publish_date' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ];

            $updated = $this->M_tender->update($id_tender, $data);

            if ($updated) {
                $response = ['status' => 'success', 'message' => 'Tender berhasil dipublish'];
            } else {
                $response = ['status' => 'error', 'message' => 'Gagal mempublish tender'];
            }
        }

        echo json_encode($response);
    }

    /**
     * Cancel tender
     */
    public function cancel($id_tender)
    {
        $tender = $this->M_tender->get_by_id($id_tender);

        if (!$tender) {
            $response = ['status' => 'error', 'message' => 'Tender tidak ditemukan'];
        } elseif (in_array($tender->status, ['awarded', 'cancelled'])) {
            $response = ['status' => 'error', 'message' => 'Tender tidak dapat dibatalkan'];
        } else {
            $data = [
                'status' => 'cancelled',
                'updated_at' => date('Y-m-d H:i:s')
            ];

            $updated = $this->M_tender->update($id_tender, $data);

            if ($updated) {
                $response = ['status' => 'success', 'message' => 'Tender berhasil dibatalkan'];
            } else {
                $response = ['status' => 'error', 'message' => 'Gagal membatalkan tender'];
            }
        }

        echo json_encode($response);
    }

    /**
     * Get status badge
     */
    private function _get_status_badge($status)
    {
        // Handle empty/null status
        if (empty($status)) {
            return '<span class="badge badge-secondary">No Status</span>';
        }
        
        $badges = [
            'draft' => '<span class="badge badge-secondary">Draft</span>',
            'published' => '<span class="badge badge-primary">Published</span>',
            'submission_open' => '<span class="badge badge-success">Open</span>',
            'evaluation' => '<span class="badge badge-warning">Evaluasi</span>',
            'awarded' => '<span class="badge badge-info">Awarded</span>',
            'cancelled' => '<span class="badge badge-danger">Cancelled</span>',
            'closed' => '<span class="badge badge-dark">Closed</span>',
            'completed' => '<span class="badge badge-success">Completed</span>'
        ];

        // Default to showing the status with proper casing if not in predefined list
        return isset($badges[$status]) ? $badges[$status] : '<span class="badge badge-info">' . ucfirst(str_replace('_', ' ', $status)) . '</span>';
    }

    /**
     * Get admin action buttons
     */
    private function _get_admin_actions($tender)
    {
        $actions = '<div class="btn-group btn-group-sm">';

        // View Detail
        $actions .= '<a href="' . base_url('admin_tender/detail/' . $tender->id_tender) . '" 
                        class="btn btn-info btn-sm" title="Detail">
                        <i class="fa fa-eye"></i>
                     </a>';

        // Edit (only for draft status)
        if ($tender->status === 'draft') {
            $actions .= '<a href="' . base_url('admin_tender/edit/' . $tender->id_tender) . '" 
                            class="btn btn-warning btn-sm" title="Edit">
                            <i class="fa fa-edit"></i>
                         </a>';
        }

        // Edit Deadline - SHOW FOR ALL STATUSES (FOR TESTING)
        $deadline = $tender->submission_deadline ? date('Y-m-d H:i:s', strtotime($tender->submission_deadline)) : '';
        $actions .= '<button type="button" class="btn btn-warning btn-sm" 
                        onclick="quick_edit_deadline(' . $tender->id_tender . ', \'' . $deadline . '\')" 
                        title="Quick Edit Deadline">
                        <i class="fa fa-clock"></i>
                     </button>';
        $actions .= '<a href="' . base_url('admin_tender/edit_deadline/' . $tender->id_tender) . '" 
                        class="btn btn-success btn-sm" title="Edit Deadline (Full)">
                        <i class="fa fa-calendar"></i>
                     </a>';

        // Publish (only for draft status)
        if ($tender->status === 'draft') {
            $actions .= '<button type="button" class="btn btn-success btn-sm btn-publish" 
                            data-id="' . $tender->id_tender . '" title="Publish">
                            <i class="fa fa-paper-plane"></i>
                         </button>';
        }

        // Cancel (except for awarded and cancelled)
        if (!in_array($tender->status, ['awarded', 'cancelled'])) {
            $actions .= '<button type="button" class="btn btn-danger btn-sm btn-cancel" 
                            data-id="' . $tender->id_tender . '" title="Cancel">
                            <i class="fa fa-times"></i>
                         </button>';
        }

        $actions .= '</div>';

        return $actions;
    }


    /**
     * Debug method untuk test AJAX endpoint
     */
    public function debug_ajax()
    {
        header('Content-Type: application/json');

        echo json_encode([
            'status' => 'success',
            'message' => 'AJAX endpoint berjalan',
            'controller' => 'Admin_tender',
            'method' => 'debug_ajax',
            'timestamp' => date('Y-m-d H:i:s'),
            'base_url' => base_url(),
            'post_data' => $_POST,
            'session_data' => [
                'user_id' => $this->session->userdata('user_id'),
                'role_id' => $this->session->userdata('role_id')
            ]
        ]);
    }

    /**
     * Test action buttons
     */
    public function test_actions()
    {
        header('Content-Type: application/json');
        
        // Create dummy tender object for testing
        $tender = (object) [
            'id_tender' => 1,
            'tender_number' => 'TND/2025/001',
            'title' => 'Test Tender',
            'status' => 'draft',
            'submission_deadline' => '2025-08-01 17:00:00'
        ];
        
        $actions = $this->_get_admin_actions($tender);
        
        echo json_encode([
            'status' => 'success',
            'tender' => $tender,
            'actions_html' => $actions,
            'timestamp' => date('Y-m-d H:i:s')
        ]);
    }

    /**
     * Debug database content
     */
    public function debug_db()
    {
        header('Content-Type: application/json');
        
        // Get tender count
        $tender_count = $this->db->count_all('tender');
        
        // Get sample tenders
        $tenders = $this->db->limit(5)->get('tender')->result();
        
        $sample_actions = [];
        foreach ($tenders as $tender) {
            $sample_actions[] = [
                'id' => $tender->id_tender,
                'status' => $tender->status,
                'actions' => $this->_get_admin_actions($tender)
            ];
        }
        
        echo json_encode([
            'status' => 'success',
            'tender_count' => $tender_count,
            'sample_tenders' => $tenders,
            'sample_actions' => $sample_actions,
            'timestamp' => date('Y-m-d H:i:s')
        ], JSON_UNESCAPED_SLASHES);
    }

    /**
     * Test method model M_tender
     */
    public function test_model()
    {
        header('Content-Type: application/json');

        try {
            // Test basic connection
            $count = $this->db->count_all('tender');

            // Test if method exists
            $method_exists = method_exists($this->M_tender, 'get_datatables_admin');

            $result = [
                'status' => 'success',
                'message' => 'Model test berhasil',
                'data' => [
                    'tender_count' => $count,
                    'method_exists' => $method_exists,
                    'available_methods' => get_class_methods($this->M_tender)
                ]
            ];

            // Test method jika ada
            if ($method_exists) {
                // Set minimal POST data
                $_POST['start'] = 0;
                $_POST['length'] = 5;
                $_POST['draw'] = 1;
                $_POST['search'] = ['value' => ''];

                $tenders = $this->M_tender->get_datatables_admin();
                $result['data']['test_data'] = $tenders;
                $result['data']['test_count'] = count($tenders);
                $result['data']['last_query'] = $this->db->last_query();
            }
        } catch (Exception $e) {
            $result = [
                'status' => 'error',
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ];
        }

        echo json_encode($result);
    }

    /**
     * Edit tender deadline form
     */
    public function edit_deadline($id_tender)
    {
        $tender = $this->M_tender->get_by_id($id_tender);

        if (!$tender) {
            show_404();
            return;
        }

        $data['title'] = 'Edit Deadline Tender';
        $data['app'] = $this->App->aplikasi();
        $data['m'] = 'Tender Management';
        $data['ml'] = 'Edit Deadline';
        $data['tender'] = $tender;

        $this->template->load('templates/master', 'admin/tender/edit_deadline', $data);
    }

    /**
     * Update tender submission deadline
     */
    public function update_deadline()
    {
        header('Content-Type: application/json');

        $id_tender = $this->input->post('id_tender');
        $submission_deadline = $this->input->post('submission_deadline');
        $evaluation_deadline = $this->input->post('evaluation_deadline');

        // Validation
        if (!$id_tender || !$submission_deadline) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Data tidak lengkap'
            ]);
            return;
        }

        $tender = $this->M_tender->get_by_id($id_tender);
        if (!$tender) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Tender tidak ditemukan'
            ]);
            return;
        }

        // Check if new deadline is valid (not in the past)
        if (strtotime($submission_deadline) <= time()) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Deadline submission harus di masa depan'
            ]);
            return;
        }

        // Check if evaluation deadline is after submission deadline
        if ($evaluation_deadline && strtotime($evaluation_deadline) <= strtotime($submission_deadline)) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Deadline evaluasi harus setelah deadline submission'
            ]);
            return;
        }

        // Prepare update data
        $update_data = [
            'submission_deadline' => $submission_deadline,
            'updated_at' => date('Y-m-d H:i:s')
        ];

        if ($evaluation_deadline) {
            $update_data['evaluation_deadline'] = $evaluation_deadline;
        }

        // Update tender
        $updated = $this->M_tender->update($id_tender, $update_data);

        if ($updated) {
            echo json_encode([
                'status' => 'success',
                'message' => 'Deadline tender berhasil diupdate'
            ]);
        } else {
            echo json_encode([
                'status' => 'error',
                'message' => 'Gagal mengupdate deadline tender'
            ]);
        }
    }

    /**
     * Quick edit deadline via AJAX (for inline editing)
     */
    public function quick_edit_deadline()
    {
        header('Content-Type: application/json');

        $id_tender = $this->input->post('id_tender');
        $submission_deadline = $this->input->post('submission_deadline');

        // Validation
        if (!$id_tender || !$submission_deadline) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Data tidak lengkap'
            ]);
            return;
        }

        $tender = $this->M_tender->get_by_id($id_tender);
        if (!$tender) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Tender tidak ditemukan'
            ]);
            return;
        }

        // Check if new deadline is valid (not in the past)
        if (strtotime($submission_deadline) <= time()) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Deadline submission harus di masa depan'
            ]);
            return;
        }

        // Update tender
        $updated = $this->M_tender->update($id_tender, [
            'submission_deadline' => $submission_deadline,
            'updated_at' => date('Y-m-d H:i:s')
        ]);

        if ($updated) {
            echo json_encode([
                'status' => 'success',
                'message' => 'Deadline berhasil diupdate',
                'new_deadline' => date('d/m/Y H:i', strtotime($submission_deadline))
            ]);
        } else {
            echo json_encode([
                'status' => 'error',
                'message' => 'Gagal mengupdate deadline'
            ]);
        }
    }

    /**
     * Finish tender now - set submission deadline to current time and change status to evaluation
     */
    public function finish_now()
    {
        header('Content-Type: application/json');

        $id_tender = $this->input->post('id_tender');

        // Validation
        if (!$id_tender) {
            echo json_encode([
                'status' => 'error',
                'message' => 'ID tender tidak ditemukan'
            ]);
            return;
        }

        $tender = $this->M_tender->get_by_id($id_tender);
        if (!$tender) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Tender tidak ditemukan'
            ]);
            return;
        }

        // Check if tender status allows finishing
        if (in_array($tender->status, ['awarded', 'cancelled', 'evaluation'])) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Tender tidak dapat diselesaikan dalam status ' . ucfirst($tender->status)
            ]);
            return;
        }

        // Check minimum quotation requirement (2 vendors)
        $this->load->model('M_Quotation');
        $quotation_count = $this->M_Quotation->count_quotations_by_tender($id_tender);
        
        if ($quotation_count < 2) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Minimal 2 vendor harus sudah submit quotation. Saat ini hanya ada ' . $quotation_count . ' quotation.'
            ]);
            return;
        }

        // Update tender - set submission deadline to now and change status to evaluation
        $update_data = [
            'submission_deadline' => date('Y-m-d H:i:s'),
            'status' => 'evaluation',
            'updated_at' => date('Y-m-d H:i:s')
        ];

        $updated = $this->M_tender->update($id_tender, $update_data);

        if ($updated) {
            echo json_encode([
                'status' => 'success',
                'message' => 'Tender berhasil diselesaikan dengan ' . $quotation_count . ' quotation. Status berubah ke Evaluasi.',
                'new_status' => 'evaluation',
                'quotation_count' => $quotation_count
            ]);
        } else {
            echo json_encode([
                'status' => 'error',
                'message' => 'Gagal menyelesaikan tender'
            ]);
        }
    }
}
