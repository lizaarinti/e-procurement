<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Daftar_vendor extends CI_Controller
{
    public $data = [];

    public function __construct()
    {
        parent::__construct();
        is_logged_in();
        $this->load->model('M_DaftarVendor');
        $this->load->model('App');
    }

    private function blocked()
    {
        $this->data['title'] = 'Page Is Blocked';
        $this->load->view('admin/auth/blocked', $this->data);
    }

    public function index()
    {
        $data['title']  = 'Daftar Vendor';
        $data['app']    = $this->App->aplikasi();
        $data['m']      = 'Master Vendor';
        $data['ml']     = 'Daftar Vendor';

        $this->template->load('templates/master', 'admin/daftar_vendor/list_daftar_vendor', $data);
    }

    public function ajax_list()
    {
        try {
            $list = $this->M_DaftarVendor->get_datatables();
            $data = array();
            $no = isset($_POST['start']) ? $_POST['start'] : 0;

        foreach ($list as $vendor) {
            $no++;
            $row = array();

            // Kolom sesuai dengan header table di view
            $row[] = $no; // No

            // Action buttons
            $row[] = '<div class="btn-group" role="group">
                        <button type="button" class="btn btn-sm btn-info" onclick="view_vendor(' . $vendor->id_vendor . ')">
                            <i class="fa fa-eye"></i> View
                        </button>
                        <button type="button" class="btn btn-sm btn-success" onclick="approve_vendor(' . $vendor->id_vendor . ')">
                            <i class="fa fa-check"></i> Approve
                        </button>
                        <button type="button" class="btn btn-sm btn-danger" onclick="reject_vendor(' . $vendor->id_vendor . ')">
                            <i class="fa fa-times"></i> Reject
                        </button>
                    </div>';

            // Status dengan badge - menggunakan registration_status
            $status_badge = '';
            switch ($vendor->registration_status) {
                case 'pending':
                    $status_badge = '<span class="badge badge-warning">Pending</span>';
                    break;
                case 'active':
                    $status_badge = '<span class="badge badge-success">Active</span>';
                    break;
                case 'rejected':
                    $status_badge = '<span class="badge badge-danger">Rejected</span>';
                    break;
                case 'suspended':
                    $status_badge = '<span class="badge badge-dark">Suspended</span>';
                    break;
                default:
                    $status_badge = '<span class="badge badge-info">New</span>';
            }
            $row[] = $status_badge; // Status

            $row[] = $vendor->company_name ?? 'N/A'; // Vendor
            $row[] = $vendor->business_category ?? 'N/A'; // Jenis Vendor (business_category)
            $row[] = date('d-m-Y', strtotime($vendor->created_at)); // Tanggal Bergabung (created_at)
            $row[] = ($vendor->contact_person ?? 'N/A') . '<br>' . ($vendor->phone ?? 'N/A'); // Kontak
            $row[] = $vendor->rejection_reason ?? '-'; // Catatan (rejection_reason)

            $data[] = $row;
        }

            $output = array(
                "draw" => isset($_POST['draw']) ? $_POST['draw'] : 1,
                "recordsTotal" => $this->M_DaftarVendor->count_all(),
                "recordsFiltered" => $this->M_DaftarVendor->count_filtered(),
                "data" => $data,
            );

            echo json_encode($output);
        } catch (Exception $e) {
            // Log error
            log_message('error', 'Daftar_vendor ajax_list error: ' . $e->getMessage());
            
            // Return error response
            $output = array(
                "draw" => isset($_POST['draw']) ? $_POST['draw'] : 1,
                "recordsTotal" => 0,
                "recordsFiltered" => 0,
                "data" => array(),
                "error" => "Terjadi kesalahan saat memuat data vendor: " . $e->getMessage()
            );

            echo json_encode($output);
        }
    }

    public function approve($id)
    {
        $data = array(
            'registration_status' => 'active',
            'approved_by' => $this->session->userdata('id_user'), // atau sesuaikan dengan session
            'approved_date' => date('Y-m-d H:i:s'),
            'rejection_reason' => null // clear rejection reason
        );

        $update = $this->M_DaftarVendor->update($id, $data);

        if ($update) {
            $response = array(
                'status' => true,
                'message' => 'Vendor berhasil di-approve'
            );
        } else {
            $response = array(
                'status' => false,
                'message' => 'Gagal approve vendor'
            );
        }

        echo json_encode($response);
    }

    public function reject($id)
    {
        $rejection_reason = $this->input->post('rejection_reason');

        $data = array(
            'registration_status' => 'rejected',
            'approved_by' => $this->session->userdata('id_user'), // atau sesuaikan dengan session
            'approved_date' => date('Y-m-d H:i:s'),
            'rejection_reason' => $rejection_reason
        );

        $update = $this->M_DaftarVendor->update($id, $data);

        if ($update) {
            $response = array(
                'status' => true,
                'message' => 'Vendor berhasil di-reject'
            );
        } else {
            $response = array(
                'status' => false,
                'message' => 'Gagal reject vendor'
            );
        }

        echo json_encode($response);
    }


    /**
     * Get vendor by ID dengan AJAX
     */
    public function get_by_id($id_vendor)
    {
        // Set content type untuk JSON response
        header('Content-Type: application/json');

        try {
            $vendor = $this->M_DaftarVendor->get_by_id($id_vendor);

            if (!$vendor) {
                $response = array(
                    'status' => 'error',
                    'message' => 'Vendor tidak ditemukan'
                );
            } else {
                $response = array(
                    'status' => 'success',
                    'data' => $vendor
                );
            }
        } catch (Exception $e) {
            $response = array(
                'status' => 'error',
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            );
        }

        echo json_encode($response);
    }

    /**
     * Get vendor documents dengan AJAX
     */
    public function get_vendor_documents($id_vendor)
    {
        // Set content type untuk JSON response
        header('Content-Type: application/json');

        try {
            // Cek apakah vendor ada
            $vendor = $this->M_DaftarVendor->get_by_id($id_vendor);

            if (!$vendor) {
                $response = array(
                    'status' => 'error',
                    'message' => 'Vendor tidak ditemukan'
                );
            } else {
                // Load model vendor untuk get documents
                $this->load->model('M_vendor');
                $documents = $this->M_vendor->get_vendor_documents($id_vendor);

                $response = array(
                    'status' => 'success',
                    'data' => $documents,
                    'count' => count($documents)
                );
            }
        } catch (Exception $e) {
            $response = array(
                'status' => 'error',
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            );
        }

        echo json_encode($response);
    }

    /**
     * View vendor details - untuk halaman detail terpisah (optional)
     */
    public function view_vendor($id_vendor)
    {
        $vendor = $this->M_DaftarVendor->get_by_id($id_vendor);

        if (!$vendor) {
            show_404();
        }

        $this->load->model('M_vendor');

        $data['title'] = 'Detail Vendor - ' . $vendor->company_name;
        $data['vendor'] = $vendor;
        $data['documents'] = $this->M_vendor->get_vendor_documents($id_vendor);
        $data['app'] = $this->App->aplikasi();
        $data['m'] = 'Master Vendor';
        $data['ml'] = 'Detail Vendor';

        $this->template->load('templates/master', 'admin/daftar_vendor/detail_vendor', $data);
    }

    /**
     * Download vendor document
     */
    public function download_document($id_document)
    {
        $this->load->model('M_vendor');

        // Get document info
        $document = $this->db->select('vd.*, v.company_name')
            ->from('vendor_documents vd')
            ->join('vendor v', 'v.id_vendor = vd.id_vendor')
            ->where('vd.id_document', $id_document)
            ->get()
            ->row();

        if (!$document) {
            show_404();
        }

        $file_path = FCPATH . $document->file_path;

        if (!file_exists($file_path)) {
            show_404();
        }

        // Force download
        $this->load->helper('download');
        $file_name = $document->company_name . '_' . $document->document_type . '_' . date('Y-m-d') . '.' . pathinfo($document->file_path, PATHINFO_EXTENSION);

        force_download($file_name, file_get_contents($file_path));
    }

    /**
     * Approve vendor - untuk admin
     */
    public function approve_vendor($id_vendor)
    {
        // Cek permission
        if (!in_array($this->session->userdata('role_id'), [1, 2, 3])) {
            $response = array(
                'status' => 'error',
                'message' => 'Tidak memiliki permission'
            );
            echo json_encode($response);
            return;
        }

        header('Content-Type: application/json');

        try {
            $vendor = $this->M_DaftarVendor->get_by_id($id_vendor);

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
                // Load model vendor
                $this->load->model('M_vendor');

                // Approve vendor
                $approved = $this->M_vendor->approve_vendor($id_vendor, $this->session->userdata('user_id'));

                if ($approved) {
                    // Optional: Send email notification
                    // $this->_send_approval_notification($vendor, 'approved');

                    $response = array(
                        'status' => 'success',
                        'message' => 'Vendor berhasil diapprove'
                    );
                } else {
                    $response = array(
                        'status' => 'error',
                        'message' => 'Gagal mengapprove vendor'
                    );
                }
            }
        } catch (Exception $e) {
            $response = array(
                'status' => 'error',
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            );
        }

        echo json_encode($response);
    }

    /**
     * Reject vendor - untuk admin
     */
    public function reject_vendor($id_vendor)
    {
        // Cek permission
        if (!in_array($this->session->userdata('role_id'), [1, 2, 3])) {
            $response = array(
                'status' => 'error',
                'message' => 'Tidak memiliki permission'
            );
            echo json_encode($response);
            return;
        }

        header('Content-Type: application/json');

        try {
            $this->form_validation->set_rules('rejection_reason', 'Alasan Penolakan', 'required');

            if ($this->form_validation->run() == FALSE) {
                $response = array(
                    'status' => 'error',
                    'message' => validation_errors()
                );
            } else {
                $vendor = $this->M_DaftarVendor->get_by_id($id_vendor);

                if (!$vendor) {
                    $response = array(
                        'status' => 'error',
                        'message' => 'Vendor tidak ditemukan'
                    );
                } else {
                    // Load model vendor
                    $this->load->model('M_vendor');

                    $rejection_reason = $this->input->post('rejection_reason');

                    // Reject vendor
                    $rejected = $this->M_vendor->reject_vendor($id_vendor, $rejection_reason, $this->session->userdata('user_id'));

                    if ($rejected) {
                        // Optional: Send email notification
                        // $this->_send_approval_notification($vendor, 'rejected', $rejection_reason);

                        $response = array(
                            'status' => 'success',
                            'message' => 'Vendor berhasil ditolak'
                        );
                    } else {
                        $response = array(
                            'status' => 'error',
                            'message' => 'Gagal menolak vendor'
                        );
                    }
                }
            }
        } catch (Exception $e) {
            $response = array(
                'status' => 'error',
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            );
        }

        echo json_encode($response);
    }

    /**
     * Private: Send notification email (optional)
     */
    private function _send_approval_notification($vendor, $status, $rejection_reason = null)
    {
        // Implementasi email notification jika diperlukan
        // Sesuaikan dengan email library yang digunakan

        /*
    $this->load->library('email');
    
    $config['mailtype'] = 'html';
    $this->email->initialize($config);
    
    $this->email->from('noreply@yourcompany.com', 'E-Procurement System');
    $this->email->to($vendor->email);
    
    if ($status == 'approved') {
        $this->email->subject('Registrasi Vendor Disetujui - ' . $vendor->company_name);
        
        $message = "
            <h3>Registrasi Vendor Disetujui</h3>
            <p>Selamat! Registrasi vendor Anda telah disetujui.</p>
            <p><strong>Nama Perusahaan:</strong> {$vendor->company_name}</p>
            <p><strong>Email:</strong> {$vendor->email}</p>
            <p>Anda sekarang dapat mengikuti tender yang tersedia di sistem.</p>
            <p>Login ke sistem: <a href='" . base_url('auth/login') . "'>Login Vendor</a></p>
        ";
    } else {
        $this->email->subject('Registrasi Vendor Ditolak - ' . $vendor->company_name);
        
        $message = "
            <h3>Registrasi Vendor Ditolak</h3>
            <p>Mohon maaf, registrasi vendor Anda ditolak.</p>
            <p><strong>Nama Perusahaan:</strong> {$vendor->company_name}</p>
            <p><strong>Alasan Penolakan:</strong> {$rejection_reason}</p>
            <p>Silakan perbaiki dokumen dan daftar ulang.</p>
        ";
    }
    
    $this->email->message($message);
    $this->email->send();
    */
    }

    /**
     * Get vendor statistics untuk dashboard
     */
    public function get_vendor_stats()
    {
        header('Content-Type: application/json');

        try {
            $this->load->model('M_vendor');
            $stats = $this->M_vendor->get_vendor_statistics();

            $response = array(
                'status' => 'success',
                'data' => $stats
            );
        } catch (Exception $e) {
            $response = array(
                'status' => 'error',
                'message' => 'Gagal memuat statistik'
            );
        }

        echo json_encode($response);
    }
}
