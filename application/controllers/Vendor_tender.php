<?php
defined('BASEPATH') or exit('No direct script access allowed');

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
            $this->session->set_flashdata(
                'message',
                '<div class="alert alert-warning">Akun vendor Anda belum aktif. Silakan hubungi administrator.</div>'
            );
            redirect('vendors/dashboard');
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
        // Set JSON header
        header('Content-Type: application/json');

        try {
            // Get vendor info
            $vendor = $this->M_vendor->get_by_user_id($this->session->userdata('user_id'));

            if (!$vendor) {
                echo json_encode([
                    'draw' => intval($_POST['draw'] ?? 1),
                    'recordsTotal' => 0,
                    'recordsFiltered' => 0,
                    'data' => [],
                    'error' => 'Vendor tidak ditemukan'
                ]);
                return;
            }

            // Get tender data using fixed method
            $list = $this->M_tender->get_datatables_vendor($vendor->business_category);
            $data = array();
            $no = $_POST['start'] ?? 0;

            foreach ($list as $tender) {
                $no++;
                $row = array();

                // No
                $row[] = $no;

                // Action buttons
                $row[] = $this->_generate_action_buttons_simple($tender, $vendor->id_vendor);

                // Tender Info - FIXED: Use substr instead of character_limiter
                $tender_info = '<div>';
                $tender_info .= '<strong>' . ($tender->tender_number ?: 'N/A') . '</strong><br>';

                $title = $tender->title ?: 'No Title';
                $title_truncated = strlen($title) > 50 ? substr($title, 0, 50) . '...' : $title;
                $tender_info .= '<small class="text-muted">' . $title_truncated . '</small>';
                $tender_info .= '</div>';
                $row[] = $tender_info;

                // Kategori
                $row[] = $this->_get_kategori_badge($tender->jenis_pengadaan);

                // Budget
                $budget = ($tender->estimated_budget && $tender->estimated_budget > 0) ?
                    'Rp ' . number_format($tender->estimated_budget, 0, ',', '.') :
                    '<span class="text-muted">-</span>';
                $row[] = $budget;

                // Deadline
                $deadline_display = $this->_format_deadline($tender->submission_deadline);
                $row[] = $deadline_display;

                // Status Quotation (simplified)
                $row[] = '<span class="badge badge-secondary">Belum Submit</span>';

                // Tanggal Publish
                $publish_date = $tender->created_at ?
                    date('d/m/Y', strtotime($tender->created_at)) :
                    '<span class="text-muted">-</span>';
                $row[] = $publish_date;

                $data[] = $row;
            }

            // Get counts
            $total_records = $this->M_tender->count_all_vendor($vendor->business_category);
            $filtered_records = $this->M_tender->count_filtered_vendor($vendor->business_category);

            $output = array(
                "draw" => intval($_POST['draw'] ?? 1),
                "recordsTotal" => $total_records,
                "recordsFiltered" => $filtered_records,
                "data" => $data,
            );

            echo json_encode($output);
        } catch (Exception $e) {
            echo json_encode([
                'draw' => intval($_POST['draw'] ?? 1),
                'recordsTotal' => 0,
                'recordsFiltered' => 0,
                'data' => [],
                'error' => 'Error: ' . $e->getMessage()
            ]);
        }
    }


    private function _format_deadline($deadline)
    {
        if (!$deadline) {
            return '<span class="text-muted">-</span>';
        }

        $deadline_formatted = date('d/m/Y H:i', strtotime($deadline));
        $now = time();
        $deadline_time = strtotime($deadline);

        if ($deadline_time > $now) {
            $time_diff = $deadline_time - $now;
            $days = floor($time_diff / (60 * 60 * 24));
            $hours = floor(($time_diff % (60 * 60 * 24)) / (60 * 60));

            if ($days > 0) {
                $countdown = $days . ' hari ' . $hours . ' jam';
                $countdown_class = $days <= 1 ? 'text-danger' : ($days <= 3 ? 'text-warning' : 'text-success');
            } else {
                $countdown = $hours . ' jam';
                $countdown_class = 'text-danger';
            }

            return $deadline_formatted . '<br><small class="' . $countdown_class . '">' . $countdown . ' lagi</small>';
        } else {
            return $deadline_formatted . '<br><small class="text-danger">Expired</small>';
        }
    }

    private function _generate_action_buttons_simple($tender, $vendor_id)
    {
        $buttons = array();

        // View button
        $buttons[] = '<button type="button" title="View Detail" class="btn btn-xs btn-info mr-1" onclick="view_tender_detail(' . $tender->id_tender . ')">
                        <i class="fe-eye"></i>
                      </button>';

        // Submit quotation button
        $buttons[] = '<button type="button" title="Submit Quotation" class="btn btn-xs btn-success mr-1" onclick="submit_quotation(' . $tender->id_tender . ')">
                        <i class="fe-send"></i>
                      </button>';

        return implode(' ', $buttons);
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
            $this->session->set_flashdata(
                'message',
                '<div class="alert alert-danger">' . $access_check['message'] . '</div>'
            );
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
     * HELPER METHODS untuk REAL DATABASE
     */

    private function _generate_action_buttons($tender, $vendor_id)
    {
        $buttons = array();

        // View button - always available
        $buttons[] = '<button type="button" title="View Detail" class="btn btn-xs btn-info mr-1" onclick="view_tender_detail(' . $tender->id_tender . ')">
                        <i class="fe-eye"></i>
                      </button>';

        // Logic untuk submit/edit buttons berdasarkan REAL data
        $can_submit = true;
        $has_draft = false;
        $is_submitted = false;
        $is_winner = false;

        // Check quotation status if exists
        if (isset($tender->quotation_status)) {
            switch ($tender->quotation_status) {
                case 'submitted':
                    $can_submit = false;
                    $is_submitted = true;
                    break;
                case 'draft':
                    $can_submit = true;
                    $has_draft = true;
                    break;
                case 'winner':
                    $can_submit = false;
                    $is_submitted = true;
                    $is_winner = true;
                    break;
            }
        }

        // Check deadline - tidak bisa submit jika deadline sudah lewat
        $deadline_passed = false;
        if ($tender->submission_deadline && strtotime($tender->submission_deadline) <= time()) {
            $can_submit = false;
            $deadline_passed = true;
        }

        // Check tender status - hanya bisa submit jika tender published/open
        if (!in_array($tender->status, ['published', 'submission_open'])) {
            $can_submit = false;
        }

        // Submit quotation button (hijau dengan icon send)
        if ($can_submit && !$has_draft && !$is_submitted) {
            $buttons[] = '<button type="button" title="Submit Quotation" class="btn btn-xs btn-success mr-1" onclick="submit_quotation(' . $tender->id_tender . ')">
                            <i class="fe-send"></i>
                          </button>';
        }

        // Edit draft button (kuning dengan icon edit)
        if ($has_draft && isset($tender->id_quotation)) {
            $buttons[] = '<button type="button" title="Edit Draft" class="btn btn-xs btn-warning mr-1" onclick="edit_quotation(' . $tender->id_quotation . ')">
                            <i class="fe-edit"></i>
                          </button>';

            // Submit draft button
            $buttons[] = '<button type="button" title="Submit Draft" class="btn btn-xs btn-success mr-1" onclick="submit_quotation_draft(' . $tender->id_quotation . ')">
                            <i class="fe-check"></i>
                          </button>';
        }

        // View quotation button (biru dengan icon file) - jika sudah submit
        if ($is_submitted && isset($tender->id_quotation)) {
            $buttons[] = '<button type="button" title="View Quotation" class="btn btn-xs btn-primary mr-1" onclick="view_quotation_detail(' . $tender->id_quotation . ')">
                            <i class="fe-file-text"></i>
                          </button>';

            // Winner badge
            if ($is_winner) {
                $buttons[] = '<span class="badge badge-warning" title="Winner">
                                <i class="fe-award"></i> Winner
                              </span>';
            }
        }

        // Deadline warning
        if ($deadline_passed) {
            $buttons[] = '<span class="badge badge-danger" title="Deadline Expired">
                            <i class="fe-clock"></i> Expired
                          </span>';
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

        // Redirect to quotation create page
        redirect('vendor_quotation/create/' . $id_tender);
    }
}
