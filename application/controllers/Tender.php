<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Tender extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('M_tender');
        $this->load->library('encryption');
        
        // Check if user is logged in
        if (!$this->session->userdata('user_id')) {
            redirect('auth/login');
        }
    }

    /**
     * Admin tender management dashboard
     */
    public function index()
    {
        // Only admin can access
        if ($this->session->userdata('role_id') != 1) {
            show_404();
        }

        $data['title'] = 'Tender Management';
        $data['tenders'] = $this->M_tender->get_all_enhanced();
        
        $this->load->view('admin/tender/list', $data);
    }

    /**
     * Public tender portal (for vendors)
     */
    public function public_portal()
    {
        $data['title'] = 'Public Tender Portal';
        $data['public_tenders'] = $this->M_tender->get_public_tenders();
        
        $this->load->view('public/tender/portal', $data);
    }

    /**
     * Internal tender list (for admin)
     */
    public function internal()
    {
        // Only admin can access
        if ($this->session->userdata('role_id') != 1) {
            show_404();
        }

        $data['title'] = 'Internal Tender Management';
        $data['internal_tenders'] = $this->M_tender->get_internal_tenders();
        
        $this->load->view('admin/tender/internal_list', $data);
    }

    /**
     * Tender detail view
     */
    public function detail($id_tender_encrypted)
    {
        try {
            $id_tender = $this->encryption->decrypt($id_tender_encrypted);
            $tender = $this->M_tender->get_by_id($id_tender);
            
            if (!$tender) {
                show_404();
            }

            // Check access permission
            if ($tender->is_public || $this->session->userdata('role_id') == 1) {
                $data['title'] = 'Tender Detail - ' . $tender->tender_number;
                $data['tender'] = $tender;
                
                $view_file = $tender->is_public ? 'public/tender/detail' : 'admin/tender/detail';
                $this->load->view($view_file, $data);
            } else {
                show_404();
            }
            
        } catch (Exception $e) {
            show_404();
        }
    }

    /**
     * Update tender status (admin only)
     */
    public function update_status()
    {
        if ($this->session->userdata('role_id') != 1) {
            echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
            return;
        }

        $id_tender = $this->input->post('id_tender');
        $new_status = $this->input->post('status');
        
        try {
            $result = $this->M_tender->update($id_tender, ['status' => $new_status]);
            
            if ($result) {
                echo json_encode([
                    'status' => 'success',
                    'message' => 'Status tender berhasil diupdate ke ' . $new_status
                ]);
            } else {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Gagal update status tender'
                ]);
            }
        } catch (Exception $e) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ]);
        }
    }
}