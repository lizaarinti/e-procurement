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

        $data['contents'] = $this->load->view('admin/daftar_vendor/list_daftar_vendor', $data, TRUE);
        $this->load->view('templates/master', $data);
    }

    public function ajax_list()
    {
        header('Content-Type: application/json');
        
        try {
            log_message('info', 'Daftar_vendor ajax_list called');
            log_message('info', 'POST data: ' . json_encode($_POST));
            log_message('info', 'Session user_id: ' . ($this->session->userdata('user_id') ?: 'NOT SET'));
            
            // Simulate POST data if not set (for direct access testing)
            if (empty($_POST)) {
                $_POST = [
                    'draw' => 1,
                    'start' => 0,
                    'length' => 25,
                    'search' => ['value' => ''],
                    'order' => [['column' => 5, 'dir' => 'desc']]
                ];
                log_message('info', 'Simulated POST data for testing');
            }
            
            $list = $this->M_DaftarVendor->get_datatables();
            log_message('info', 'Vendor list count: ' . count($list));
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

            log_message('info', 'Final output: ' . json_encode($output));
            echo json_encode($output);
        } catch (Exception $e) {
            // Log error
            log_message('error', 'Daftar_vendor ajax_list error: ' . $e->getMessage());
            log_message('error', 'Stack trace: ' . $e->getTraceAsString());
            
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

    public function approve_vendor($id)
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
            $vendor = $this->M_DaftarVendor->get_by_id($id);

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
                $data = array(
                    'registration_status' => 'active',
                    'approved_by' => $this->session->userdata('user_id'),
                    'approved_date' => date('Y-m-d H:i:s'),
                    'rejection_reason' => null // clear rejection reason
                );

                $update = $this->M_DaftarVendor->update($id, $data);

                if ($update) {
                    $response = array(
                        'status' => 'success',
                        'message' => 'Vendor berhasil disetujui'
                    );
                } else {
                    $response = array(
                        'status' => 'error',
                        'message' => 'Gagal menyetujui vendor'
                    );
                }
            }
        } catch (Exception $e) {
            log_message('error', 'Approve vendor error: ' . $e->getMessage());
            $response = array(
                'status' => 'error',
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            );
        }

        echo json_encode($response);
    }

    public function reject_vendor($id)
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
                    'message' => 'Alasan penolakan harus diisi'
                );
            } else {
                $vendor = $this->M_DaftarVendor->get_by_id($id);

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
                    $rejection_reason = $this->input->post('rejection_reason');

                    $data = array(
                        'registration_status' => 'rejected',
                        'approved_by' => $this->session->userdata('user_id'),
                        'approved_date' => date('Y-m-d H:i:s'),
                        'rejection_reason' => $rejection_reason
                    );

                    $update = $this->M_DaftarVendor->update($id, $data);

                    if ($update) {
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
        // Allow AJAX requests
        if (!$this->input->is_ajax_request() && ENVIRONMENT !== 'development') {
            show_404();
        }
        
        // Set content type untuk JSON response
        header('Content-Type: application/json');

        try {
            log_message('info', 'get_vendor_documents called for vendor ID: ' . $id_vendor);
            
            // Cek apakah vendor ada
            $vendor = $this->M_DaftarVendor->get_by_id($id_vendor);
            
            log_message('info', 'Vendor data: ' . json_encode($vendor));

            if (!$vendor) {
                $response = array(
                    'status' => 'error',
                    'message' => 'Vendor tidak ditemukan'
                );
            } else {
                // Build documents array from vendor data
                $documents = array();
                
                // Check each document field
                if (!empty($vendor->siup_file)) {
                    $documents[] = array(
                        'id_document' => $id_vendor . '/siup',
                        'document_type' => 'SIUP/NIB',
                        'file_path' => $vendor->siup_file,
                        'file_size' => $this->_get_file_size('uploads/vendor_documents/' . $vendor->siup_file),
                        'created_at' => $vendor->created_at
                    );
                }
                
                if (!empty($vendor->npwp_file)) {
                    $documents[] = array(
                        'id_document' => $id_vendor . '/npwp',
                        'document_type' => 'NPWP',
                        'file_path' => $vendor->npwp_file,
                        'file_size' => $this->_get_file_size('uploads/vendor_documents/' . $vendor->npwp_file),
                        'created_at' => $vendor->created_at
                    );
                }
                
                if (!empty($vendor->akta_file)) {
                    $documents[] = array(
                        'id_document' => $id_vendor . '/akta',
                        'document_type' => 'Akta Pendirian',
                        'file_path' => $vendor->akta_file,
                        'file_size' => $this->_get_file_size('uploads/vendor_documents/' . $vendor->akta_file),
                        'created_at' => $vendor->created_at
                    );
                }
                
                if (!empty($vendor->portfolio_file)) {
                    $documents[] = array(
                        'id_document' => $id_vendor . '/portfolio',
                        'document_type' => 'Portfolio',
                        'file_path' => $vendor->portfolio_file,
                        'file_size' => $this->_get_file_size('uploads/vendor_documents/' . $vendor->portfolio_file),
                        'created_at' => $vendor->created_at
                    );
                }

                log_message('info', 'Documents found: ' . count($documents));
                log_message('info', 'Documents data: ' . json_encode($documents));
                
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
     * Get file size in bytes
     */
    private function _get_file_size($file_path)
    {
        $full_path = FCPATH . $file_path;
        if (file_exists($full_path)) {
            return filesize($full_path);
        }
        return 0;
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

        $data['contents'] = $this->load->view('admin/daftar_vendor/detail_vendor', $data, TRUE);
        $this->load->view('templates/master', $data);
    }

    /**
     * Download vendor document
     */
    public function download_document($id_vendor, $file_type)
    {
        // Check permission
        if (!in_array($this->session->userdata('role_id'), [1, 2, 3])) {
            show_404();
        }

        $vendor = $this->M_DaftarVendor->get_by_id($id_vendor);
        if (!$vendor) {
            show_404();
        }

        // Get file path based on type
        $file_path = null;
        $file_name = null;
        
        switch ($file_type) {
            case 'siup':
                $file_name = $vendor->siup_file;
                break;
            case 'npwp':
                $file_name = $vendor->npwp_file;
                break;
            case 'akta':
                $file_name = $vendor->akta_file;
                break;
            case 'portfolio':
                $file_name = $vendor->portfolio_file;
                break;
            default:
                show_404();
        }

        if (empty($file_name)) {
            show_404();
        }

        $file_path = FCPATH . 'uploads/vendor_documents/' . $file_name;
        
        if (!file_exists($file_path)) {
            log_message('error', 'File not found: ' . $file_path);
            show_404();
        }

        // Force download
        $this->load->helper('download');
        $data = file_get_contents($file_path);
        force_download($file_name, $data);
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

    public function test_direct()
    {
        echo "Controller Daftar_vendor berhasil diakses!<br>";
        echo "Model M_DaftarVendor: " . (class_exists('M_DaftarVendor') ? 'OK' : 'NOT FOUND') . "<br>";
        
        try {
            $count = $this->M_DaftarVendor->count_all();
            echo "Total vendor di database: " . $count . "<br>";
            
            $vendors = $this->M_DaftarVendor->get_datatables();
            echo "Vendor dari get_datatables: " . count($vendors) . "<br>";
            
            if (count($vendors) > 0) {
                echo "Contoh vendor pertama:<br>";
                echo "<pre>" . print_r($vendors[0], true) . "</pre>";
            }
        } catch (Exception $e) {
            echo "Error: " . $e->getMessage() . "<br>";
        }
    }
}
