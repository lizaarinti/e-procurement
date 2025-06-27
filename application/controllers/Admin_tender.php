<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin_tender extends CI_Controller 
{
    public $data = [];

    public function __construct()
    {
        parent::__construct();
        is_logged_in();
        
        // Only allow admin (role_id = 1)
        if ($this->session->userdata('role_id') != 1) {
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
     * AJAX: Get tender list for DataTables (Admin view - all tenders) - FINAL VERSION
     */
    public function ajax_list()
    {
        // Set default POST values jika tidak ada
        if (!isset($_POST['start'])) $_POST['start'] = 0;
        if (!isset($_POST['length'])) $_POST['length'] = 10;
        if (!isset($_POST['draw'])) $_POST['draw'] = 1;
        if (!isset($_POST['search'])) $_POST['search'] = array('value' => '');
        
        // Set proper content type
        header('Content-Type: application/json');
        
        try {
            $list = $this->M_tender->get_datatables_admin();
            $data = array();
            $no = $_POST['start'];

            foreach ($list as $tender) {
                $no++;
                $row = array();

                // No
                $row[] = $no;

                // Tender Number & Title - DON'T escape HTML for DataTables
                $tender_display = '<strong>' . ($tender->tender_number ?? 'N/A') . '</strong><br>';
                $tender_display .= '<small class="text-muted">' . ($tender->title ?? 'No Title') . '</small>';
                $row[] = $tender_display;

                // PR Number & Date - DON'T escape HTML
                if (isset($tender->pr_number) && $tender->pr_number) {
                    $pr_display = '<strong>' . $tender->pr_number . '</strong><br>';
                    $pr_display .= '<small class="text-muted">' . date('d/m/Y', strtotime($tender->pr_date)) . '</small>';
                    $row[] = $pr_display;
                } else {
                    $pr_display = '<span class="text-muted">No PR</span><br>';
                    $pr_display .= '<small class="text-muted">' . date('d/m/Y', strtotime($tender->created_at)) . '</small>';
                    $row[] = $pr_display;
                }

                // Jenis Pengadaan - DON'T escape HTML
                $category = ucfirst(str_replace('_', ' ', $tender->jenis_pengadaan ?? 'N/A'));
                $row[] = '<span class="badge badge-info">' . $category . '</span>';

                // Budget - Simple text, can escape
                $budget = 'Rp ' . number_format($tender->estimated_budget ?? 0, 0, ',', '.');
                $row[] = $budget;

                // Submission Deadline
                if ($tender->submission_deadline) {
                    $deadline_class = '';
                    if (strtotime($tender->submission_deadline) < time()) {
                        $deadline_class = 'text-danger';
                    } elseif (strtotime($tender->submission_deadline) < strtotime('+3 days')) {
                        $deadline_class = 'text-warning';
                    }
                    $deadline_display = '<span class="' . $deadline_class . '">';
                    $deadline_display .= date('d/m/Y H:i', strtotime($tender->submission_deadline));
                    $deadline_display .= '</span>';
                    $row[] = $deadline_display;
                } else {
                    $row[] = '-';
                }

                // Quotations Count
                $quotation_count = $this->M_tender->count_quotations($tender->id_tender);
                $row[] = '<span class="badge badge-primary">' . $quotation_count . ' Penawaran</span>';

                // Status - use existing method
                $row[] = $this->_get_status_badge($tender->status);

                // Created Date
                $row[] = date('d/m/Y H:i', strtotime($tender->created_at));

                // Actions - use existing method
                $row[] = $this->_get_admin_actions($tender);

                $data[] = $row;
            }

            $output = array(
                "draw" => intval($_POST['draw']),
                "recordsTotal" => $this->M_tender->count_all_admin(),
                "recordsFiltered" => $this->M_tender->count_filtered_admin(),
                "data" => $data,
            );

        } catch (Exception $e) {
            $output = array(
                "draw" => intval($_POST['draw']),
                "recordsTotal" => 0,
                "recordsFiltered" => 0,
                "data" => array(),
                "error" => $e->getMessage()
            );
        }

        echo json_encode($output);
    }

    // HAPUS METHOD _get_status_badge() dan _get_admin_actions() yang duplikat
    // Gunakan yang sudah ada di file

    /**
     * View tender detail
     */
    public function detail($id_tender)
    {
        $tender = $this->M_tender->get_by_id($id_tender);
        
        if (!$tender) {
            show_404();
        }
        
        $data['title'] = 'Detail Tender - ' . $tender->tender_number;
        $data['app'] = $this->App->aplikasi();
        $data['tender'] = $tender;
        $data['quotations'] = $this->M_tender->get_tender_quotations($id_tender);
        $data['tender_documents'] = $this->M_tender->get_tender_documents($id_tender);
        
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
        $badges = [
            'draft' => '<span class="badge badge-secondary">Draft</span>',
            'published' => '<span class="badge badge-primary">Published</span>',
            'submission_open' => '<span class="badge badge-success">Open</span>',
            'evaluation' => '<span class="badge badge-warning">Evaluasi</span>',
            'awarded' => '<span class="badge badge-success">Awarded</span>',
            'cancelled' => '<span class="badge badge-danger">Cancelled</span>'
        ];
        
        return isset($badges[$status]) ? $badges[$status] : '<span class="badge badge-info">' . ucfirst($status) . '</span>';
    }

    /**
     * Get admin action buttons
     */
    private function _get_admin_actions($tender)
    {
        $actions = '<div class="btn-group btn-group-sm">';
        
        // View Detail
        $actions .= '<a href="' . base_url('admin/tender/detail/' . $tender->id_tender) . '" 
                        class="btn btn-info btn-sm" title="Detail">
                        <i class="fa fa-eye"></i>
                     </a>';
        
        // Edit (only for draft status)
        if ($tender->status === 'draft') {
            $actions .= '<a href="' . base_url('admin/tender/edit/' . $tender->id_tender) . '" 
                            class="btn btn-warning btn-sm" title="Edit">
                            <i class="fa fa-edit"></i>
                         </a>';
        }
        
        // Publish (only for draft status)
        if ($tender->status === 'draft') {
            $actions .= '<button type="button" class="btn btn-success btn-sm" 
                            onclick="publish_tender(' . $tender->id_tender . ')" title="Publish">
                            <i class="fa fa-paper-plane"></i>
                         </button>';
        }
        
        // Cancel (except for awarded and cancelled)
        if (!in_array($tender->status, ['awarded', 'cancelled'])) {
            $actions .= '<button type="button" class="btn btn-danger btn-sm" 
                            onclick="cancel_tender(' . $tender->id_tender . ')" title="Cancel">
                            <i class="fa fa-times"></i>
                         </button>';
        }
        
        $actions .= '</div>';
        
        return $actions;
    }
}