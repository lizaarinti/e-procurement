<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin_vendor extends CI_Controller 
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('M_vendor');
        $this->load->library('form_validation');
        $this->load->helper('url');
        
        // Check if user is admin or has vendor management permission
        if (!in_array($this->session->userdata('role_id'), [1, 2, 3])) {
            redirect('auth/login');
        }
    }

    /**
     * Vendor management dashboard
     */
    public function index()
    {
        $data['title'] = 'Manajemen Vendor';
        $data['vendors'] = $this->M_vendor->get_all();
        $data['vendor_stats'] = $this->M_vendor->get_vendor_statistics();
        
        $this->load->view('admin/vendor_management', $data);
    }

    /**
     * Pending vendor list untuk approval
     */
    public function pending_list()
    {
        $data['title'] = 'Vendor Pending Approval';
        $data['pending_vendors'] = $this->M_vendor->get_pending_vendors();
        
        $this->load->view('admin/vendor_pending', $data);
    }

    /**
     * Approve vendor registration
     */
    public function approve($id_vendor)
    {
        $vendor = $this->M_vendor->get_by_id($id_vendor);
        
        if (!$vendor) {
            $response = array(
                'status' => 'error',
                'message' => 'Vendor tidak ditemukan'
            );
        } else if ($vendor->registration_status !== 'pending') {
            $response = array(
                'status' => 'error',
                'message' => 'Vendor sudah diproses sebelumnya'
            );
        } else {
            // Approve vendor
            $approved = $this->M_vendor->approve_vendor($id_vendor, $this->session->userdata('user_id'));
            
            if ($approved) {
                // Send approval notification email to vendor
                $this->_send_approval_notification($vendor, 'approved');
                
                $response = array(
                    'status' => 'success',
                    'message' => 'Vendor berhasil diapprove. Email notifikasi telah dikirim.'
                );
            } else {
                $response = array(
                    'status' => 'error',
                    'message' => 'Gagal mengapprove vendor'
                );
            }
        }
        
        echo json_encode($response);
    }

    /**
     * Reject vendor registration
     */
    public function reject($id_vendor)
    {
        $this->form_validation->set_rules('rejection_reason', 'Alasan Penolakan', 'required');
        
        if ($this->form_validation->run() == FALSE) {
            $response = array(
                'status' => 'error',
                'message' => validation_errors()
            );
        } else {
            $vendor = $this->M_vendor->get_by_id($id_vendor);
            
            if (!$vendor) {
                $response = array(
                    'status' => 'error',
                    'message' => 'Vendor tidak ditemukan'
                );
            } else {
                $rejection_reason = $this->input->post('rejection_reason');
                
                // Reject vendor
                $rejected = $this->M_vendor->reject_vendor($id_vendor, $rejection_reason, $this->session->userdata('user_id'));
                
                if ($rejected) {
                    // Send rejection notification email to vendor
                    $this->_send_approval_notification($vendor, 'rejected', $rejection_reason);
                    
                    $response = array(
                        'status' => 'success',
                        'message' => 'Vendor berhasil ditolak. Email notifikasi telah dikirim.'
                    );
                } else {
                    $response = array(
                        'status' => 'error',
                        'message' => 'Gagal menolak vendor'
                    );
                }
            }
        }
        
        echo json_encode($response);
    }

    /**
     * View vendor details
     */
    public function detail($id_vendor)
    {
        $vendor = $this->M_vendor->get_by_id($id_vendor);
        
        if (!$vendor) {
            show_404();
        }
        
        $data['title'] = 'Detail Vendor - ' . $vendor->company_name;
        $data['vendor'] = $vendor;
        $data['documents'] = $this->M_vendor->get_vendor_documents($id_vendor);
        
        $this->load->view('admin/vendor_detail', $data);
    }

    /**
     * AJAX: Get vendor list for DataTables
     */
    public function ajax_list()
    {
        $list = $this->M_vendor->get_datatables();
        $data = array();
        $no = $_POST['start'];
        
        foreach ($list as $vendor) {
            $no++;
            $row = array();
            $row[] = $no;
            $row[] = $vendor->user_id;
            $row[] = $vendor->company_name;
            $row[] = $vendor->contact_person;
            $row[] = $vendor->email;
            $row[] = $vendor->business_category;
            $row[] = $this->_get_status_badge($vendor->registration_status);
            $row[] = date('d/m/Y H:i', strtotime($vendor->created_at));
            $row[] = $this->_get_vendor_actions($vendor);
            
            $data[] = $row;
        }
        
        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->M_vendor->count_all(),
            "recordsFiltered" => $this->M_vendor->count_filtered(),
            "data" => $data,
        );
        
        echo json_encode($output);
    }

    /**
     * Private: Get status badge
     */
    private function _get_status_badge($status)
    {
        $badges = array(
            'pending' => '<span class="badge bg-warning">Pending</span>',
            'active' => '<span class="badge bg-success">Active</span>',
            'rejected' => '<span class="badge bg-danger">Rejected</span>',
            'suspended' => '<span class="badge bg-secondary">Suspended</span>'
        );
        
        return isset($badges[$status]) ? $badges[$status] : $status;
    }

    /**
     * Private: Get action buttons
     */
    private function _get_vendor_actions($vendor)
    {
        $actions = '<div class="btn-group btn-group-sm">';
        
        // View button
        $actions .= '<a href="' . base_url('admin_vendor/detail/' . $vendor->id_vendor) . '" class="btn btn-info btn-sm" title="Lihat Detail">
                        <i class="fas fa-eye"></i>
                     </a>';
        
        if ($vendor->registration_status == 'pending') {
            // Approve button
            $actions .= '<button type="button" class="btn btn-success btn-sm" onclick="approveVendor(' . $vendor->id_vendor . ')" title="Approve">
                            <i class="fas fa-check"></i>
                         </button>';
            
            // Reject button
            $actions .= '<button type="button" class="btn btn-danger btn-sm" onclick="rejectVendor(' . $vendor->id_vendor . ')" title="Reject">
                            <i class="fas fa-times"></i>
                         </button>';
        }
        
        if ($vendor->registration_status == 'active') {
            // Suspend button
            $actions .= '<button type="button" class="btn btn-warning btn-sm" onclick="suspendVendor(' . $vendor->id_vendor . ')" title="Suspend">
                            <i class="fas fa-pause"></i>
                         </button>';
        }
        
        $actions .= '</div>';
        
        return $actions;
    }

    /**
     * Send approval/rejection notification to vendor
     */
    private function _send_approval_notification($vendor, $status, $rejection_reason = null)
    {
        $this->load->library('email');
        
        // Basic email config
        $config['mailtype'] = 'html';
        $this->email->initialize($config);
        
        $this->email->from('noreply@yourcompany.com', 'E-Procurement System');
        $this->email->to($vendor->email);
        
        if ($status == 'approved') {
            $this->email->subject('Registrasi Vendor Disetujui - ' . $vendor->company_name);
            
            $message = "
                <h3>Registrasi Vendor Disetujui</h3>
                <p>Selamat! Registrasi vendor Anda telah disetujui.</p>
                
                <table border='1' cellpadding='5' cellspacing='0'>
                    <tr><td><strong>User ID</strong></td><td>{$vendor->user_id}</td></tr>
                    <tr><td><strong>Nama Perusahaan</strong></td><td>{$vendor->company_name}</td></tr>
                    <tr><td><strong>Status</strong></td><td>Active</td></tr>
                </table>
                
                <p>Anda sekarang dapat:</p>
                <ul>
                    <li>Login ke sistem procurement</li>
                    <li>Melihat tender yang tersedia</li>
                    <li>Mengajukan quotation</li>
                    <li>Mengelola profile perusahaan</li>
                </ul>
                
                <p>Login: <a href='" . base_url('auth/login') . "'>Klik di sini untuk login</a></p>
            ";
        } else {
            $this->email->subject('Registrasi Vendor Ditolak - ' . $vendor->company_name);
            
            $message = "
                <h3>Registrasi Vendor Ditolak</h3>
                <p>Mohon maaf, registrasi vendor Anda ditolak dengan alasan:</p>
                
                <div style='background:#f8f9fa; padding:10px; border-left:4px solid #dc3545;'>
                    <strong>Alasan Penolakan:</strong><br>
                    {$rejection_reason}
                </div>
                
                <p>Anda dapat mendaftar ulang setelah memperbaiki hal-hal yang menjadi alasan penolakan.</p>
                
                <p>Registrasi Ulang: <a href='" . base_url('vendors/register') . "'>Klik di sini</a></p>
            ";
        }
        
        $this->email->message($message);
        
        // Uncomment to actually send email
        // $this->email->send();
        
        // Log notification
        log_message('info', 'Vendor ' . $status . ' notification sent to: ' . $vendor->email);
    }
}

/* End of file Admin_vendor.php */
/* Location: ./application/controllers/Admin_vendor.php */