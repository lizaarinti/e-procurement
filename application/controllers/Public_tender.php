<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Public_tender extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->helper('url');
        $this->load->helper('date');
        
        // Load model only if exists
        if (file_exists(APPPATH . 'models/M_tender.php')) {
            $this->load->model('M_tender');
        }
    }

    /**
     * Public tender listing page - NO LOGIN REQUIRED
     */
    public function index()
    {
        $data = array();
        $data['title'] = 'Portal Tender Publik';
        $data['page_title'] = 'Portal Tender Publik';
        $data['meta_description'] = 'Lihat daftar tender aktif yang sedang dibuka untuk umum';
        
        // Initialize safe default data
        $data['stats'] = array(
            'total_active' => 0,
            'closing_soon' => 0,
            'new_this_week' => 0,
            'total_budget' => 0
        );
        
        $data['tenders'] = array();
        $data['categories'] = array();
        $data['current_filters'] = array(
            'category' => '',
            'search' => '',
            'status' => ''
        );
        
        // Try to get real data if model exists
        if (isset($this->M_tender)) {
            try {
                // Get published tenders
                if (method_exists($this->M_tender, 'get_published_tenders')) {
                    $tenders = $this->M_tender->get_published_tenders();
                    if ($tenders) {
                        $data['tenders'] = $tenders;
                    }
                }
                
                // Get simple statistics
                if (method_exists($this->M_tender, 'get_all')) {
                    $all_tenders = $this->M_tender->get_all();
                    if ($all_tenders) {
                        $data['stats']['total_active'] = count($all_tenders);
                    }
                }
                
            } catch (Exception $e) {
                // Log error but continue with default data
                log_message('error', 'Public Tender Error: ' . $e->getMessage());
            }
        } else {
            // Create sample data for testing
            $data['stats'] = array(
                'total_active' => 5,
                'closing_soon' => 2,
                'new_this_week' => 1,
                'total_budget' => 1000000000
            );
            
            // Sample tender data
            $sample_tender = new stdClass();
            $sample_tender->id_tender = 1;
            $sample_tender->tender_number = 'SPP/001/06/2025';
            $sample_tender->title = 'Pengadaan Laptop Kantor';
            $sample_tender->jenis_pengadaan = 'barang';
            $sample_tender->status = 'published';
            $sample_tender->submission_deadline = date('Y-m-d H:i:s', strtotime('+7 days'));
            $sample_tender->has_documents = 1;
            
            $data['tenders'] = array($sample_tender);
            
            $data['categories'] = array(
                array('value' => 'barang', 'label' => 'Barang'),
                array('value' => 'jasa', 'label' => 'Jasa'),
                array('value' => 'konstruksi', 'label' => 'Konstruksi')
            );
        }
        
        // Load view
        $this->load->view('public/tender_portal', $data);
    }

    /**
     * Tender detail page
     */
    public function detail($id_tender = null)
    {
        if (!$id_tender || !is_numeric($id_tender)) {
            show_404();
            return;
        }
        
        $data = array();
        $data['title'] = 'Detail Tender';
        
        // Try to get tender details
        if (isset($this->M_tender) && method_exists($this->M_tender, 'get_by_id')) {
            try {
                $tender = $this->M_tender->get_by_id($id_tender);
                if ($tender) {
                    $data['tender'] = $tender;
                    $data['title'] = 'Detail Tender - ' . $tender->tender_number;
                } else {
                    show_404();
                    return;
                }
            } catch (Exception $e) {
                log_message('error', 'Tender Detail Error: ' . $e->getMessage());
                show_404();
                return;
            }
        } else {
            // Create sample tender for testing
            $tender = new stdClass();
            $tender->id_tender = $id_tender;
            $tender->tender_number = 'SPP/001/06/2025';
            $tender->title = 'Pengadaan Laptop Kantor - Sample';
            $tender->description = 'Ini adalah contoh tender untuk testing sistem.';
            $tender->jenis_pengadaan = 'barang';
            $tender->status = 'published';
            $tender->submission_deadline = date('Y-m-d H:i:s', strtotime('+7 days'));
            $tender->estimated_budget = 50000000;
            $tender->specifications = 'Laptop dengan spesifikasi minimum Intel Core i5, RAM 8GB, SSD 256GB';
            $tender->terms_conditions = 'Vendor harus memiliki izin usaha yang valid dan pengalaman minimal 2 tahun.';
            $tender->pr_number = 'PR/2025/001';
            $tender->created_by_name = 'Admin';
            $tender->created_at = date('Y-m-d H:i:s');
            
            $data['tender'] = $tender;
        }
        
        // Initialize other required data
        $data['remaining_time'] = null;
        if (isset($data['tender']->submission_deadline)) {
            $deadline = strtotime($data['tender']->submission_deadline);
            $now = time();
            $data['remaining_time'] = $deadline - $now;
        }
        
        $data['documents'] = array();
        $data['is_vendor_logged_in'] = false;
        $data['vendor_can_submit'] = false;
        
        // Check if user is logged in as vendor
        if ($this->session->userdata('role_id') == 5) {
            $data['is_vendor_logged_in'] = true;
        }
        
        $this->load->view('public/tender_detail', $data);
    }

    /**
     * Download documents (placeholder)
     */
    public function download_documents($id_tender = null)
    {
        if (!$id_tender || !is_numeric($id_tender)) {
            show_404();
            return;
        }
        
        // For now, show message
        $this->session->set_flashdata('info', 'Fitur download dokumen akan tersedia setelah implementasi lengkap.');
        redirect('public_tender/detail/' . $id_tender);
    }

    /**
     * Calendar view (placeholder)
     */
    public function calendar()
    {
        $this->session->set_flashdata('info', 'Fitur kalender tender akan tersedia segera.');
        redirect('public_tender');
    }

    /**
     * AJAX tender list (simplified)
     */
    public function ajax_tender_list()
    {
        header('Content-Type: application/json');
        
        try {
            $output = array(
                "draw" => intval($this->input->post('draw')),
                "recordsTotal" => 0,
                "recordsFiltered" => 0,
                "data" => array()
            );
            
            // If model exists, try to get real data
            if (isset($this->M_tender) && method_exists($this->M_tender, 'get_published_tenders')) {
                $tenders = $this->M_tender->get_published_tenders();
                if ($tenders) {
                    $data = array();
                    foreach ($tenders as $tender) {
                        $row = array();
                        $row[] = '<strong>' . $tender->tender_number . '</strong><br>' . $tender->title;
                        $row[] = '<span class="badge badge-primary">' . ucfirst(str_replace('_', ' ', $tender->jenis_pengadaan)) . '</span>';
                        $row[] = '<span class="badge badge-info">Published</span>';
                        $row[] = $tender->submission_deadline ? date('d/m/Y H:i', strtotime($tender->submission_deadline)) : '-';
                        $row[] = '<a href="' . base_url('public_tender/detail/' . $tender->id_tender) . '" class="btn btn-info btn-sm">Detail</a>';
                        $data[] = $row;
                    }
                    
                    $output['data'] = $data;
                    $output['recordsTotal'] = count($data);
                    $output['recordsFiltered'] = count($data);
                }
            }
            
            echo json_encode($output);
            
        } catch (Exception $e) {
            echo json_encode(array(
                "draw" => intval($this->input->post('draw')),
                "recordsTotal" => 0,
                "recordsFiltered" => 0,
                "data" => array(),
                "error" => "Error loading data"
            ));
        }
    }
}