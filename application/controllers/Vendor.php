<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Vendor extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('M_vendor');
        $this->load->model('M_tender');
        $this->load->library('form_validation');
        $this->load->library('upload');
        $this->load->helper('url');
        $this->load->helper('file');
    }

    /**
     * Public vendor registration page
     */
    public function register()
    {
        // Jika sudah login sebagai vendor, redirect ke dashboard
        if ($this->session->userdata('role_id') == 5) {
            redirect('vendor/dashboard');
        }

        $data['title'] = 'Registrasi Vendor';

        $this->load->view('vendor/registration', $data);
    }

    /**
     * Process vendor registration - SINGLE STEP (User + Vendor)
     */


    // TAMBAHKAN METHOD INI KE CONTROLLER VENDOR ANDA
    // Replace method process_registration yang existing

    /**
     * Process vendor registration - DENGAN DEBUG ERROR HANDLING
     */
    public function process_registration()
    {
        try {
            // Set content type untuk JSON response
            header('Content-Type: application/json');

            // Log request untuk debugging
            log_message('info', 'Vendor registration started for email: ' . $this->input->post('email'));

            $this->form_validation->set_rules('company_name', 'Nama Perusahaan', 'required|min_length[3]');
            $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
            $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');
            $this->form_validation->set_rules('confirm_password', 'Konfirmasi Password', 'required|matches[password]');
            $this->form_validation->set_rules('contact_person', 'Nama Contact Person', 'required');
            $this->form_validation->set_rules('phone', 'Nomor Telepon', 'required');
            $this->form_validation->set_rules('address', 'Alamat', 'required');
            $this->form_validation->set_rules('business_category[]', 'Kategori Bisnis', 'required');

            if ($this->form_validation->run() == FALSE) {
                $response = array(
                    'status' => 'error',
                    'message' => validation_errors(),
                    'debug' => 'Validation failed'
                );
                log_message('error', 'Vendor registration validation failed: ' . validation_errors());
            } else {

                // Check email uniqueness manually
                $email = $this->input->post('email');
                $existing_user = $this->db->where('email', $email)->get('user')->row();
                if ($existing_user) {
                    $response = array(
                        'status' => 'error',
                        'message' => 'Email sudah terdaftar. Gunakan email lain.',
                        'debug' => 'Email already exists'
                    );
                    log_message('error', 'Email already exists: ' . $email);
                } else {

                    $this->db->trans_start();

                    // STEP 1: Generate unique user_id
                    $user_id = $this->_generate_vendor_user_id();
                    log_message('info', 'Generated user_id: ' . $user_id);

                    $company_name = $this->input->post('company_name');

                    // STEP 2: Create user account
                    $user_data = array(
                        'user_id' => $user_id,
                        'nama' => $company_name,
                        'email' => $email,
                        'password' => md5($this->input->post('password')),
                        'role_id' => 5,
                        'is_active' => 1,
                        'date_created' => date('Y-m-d H:i:s')
                    );

                    log_message('info', 'Inserting user data: ' . json_encode($user_data));
                    $user_insert = $this->db->insert('user', $user_data);

                    if (!$user_insert) {
                        throw new Exception('Failed to insert user: ' . $this->db->last_query());
                    }

                    // STEP 3: Create vendor profile
                    $business_categories = $this->input->post('business_category');
                    $vendor_data = array(
                        'user_id' => $user_id,
                        'company_name' => $company_name,
                        'business_license' => $this->input->post('business_license'),
                        'npwp' => $this->input->post('npwp'),
                        'address' => $this->input->post('address'),
                        'phone' => $this->input->post('phone'),
                        'email' => $email,
                        'contact_person' => $this->input->post('contact_person'),
                        'website' => $this->input->post('website'),
                        'business_category' => implode(',', $business_categories),
                        'company_size' => $this->input->post('company_size'),
                        'experience_years' => $this->input->post('experience_years') ?: 0,
                        'registration_status' => 'pending'
                    );

                    log_message('info', 'Inserting vendor data: ' . json_encode($vendor_data));
                    $vendor_id = $this->M_vendor->insert($vendor_data);

                    if (!$vendor_id) {
                        throw new Exception('Failed to insert vendor: ' . $this->db->last_query());
                    }

                    // STEP 4: Handle file uploads (optional, skip jika error)
                    try {
                        $this->_handle_document_upload($vendor_id);
                    } catch (Exception $e) {
                        log_message('error', 'File upload error (non-critical): ' . $e->getMessage());
                    }

                    $this->db->trans_complete();

                    if ($this->db->trans_status() === FALSE) {
                        throw new Exception('Transaction failed');
                    } else {
                        $response = array(
                            'status' => 'success',
                            'message' => 'Registrasi berhasil! Akun Anda akan direview oleh admin. Anda sudah bisa login dengan email dan password yang dibuat.',
                            'user_id' => $user_id,
                            'vendor_id' => $vendor_id,
                            'debug' => 'Registration completed successfully'
                        );

                        log_message('info', 'Vendor registration completed: ' . $user_id);

                        // Send email notification (optional, skip jika error)
                        try {
                            $this->_send_registration_notification($vendor_data, $user_id);
                        } catch (Exception $e) {
                            log_message('error', 'Email notification error (non-critical): ' . $e->getMessage());
                        }
                    }
                }
            }
        } catch (Exception $e) {
            // Rollback transaction jika ada error
            $this->db->trans_rollback();

            $response = array(
                'status' => 'error',
                'message' => 'Terjadi kesalahan sistem: ' . $e->getMessage(),
                'debug' => array(
                    'error' => $e->getMessage(),
                    'line' => $e->getLine(),
                    'file' => $e->getFile()
                )
            );

            log_message('error', 'Vendor registration error: ' . $e->getMessage());
        }

        // Pastikan response dalam format JSON
        echo json_encode($response);
        exit; // Penting: stop execution
    }

    /**
     * Generate unique user_id - DENGAN ERROR HANDLING
     */
    private function _generate_vendor_user_id()
    {
        $max_attempts = 10;
        $attempt = 0;

        do {
            $attempt++;
            // Format: VEND + YmdHis + random 2 digit
            $user_id = 'VEND' . date('YmdHis') . sprintf('%02d', rand(1, 99));

            // Cek apakah user_id sudah ada
            $exists = $this->db->where('user_id', $user_id)->get('user')->num_rows() > 0;

            if ($exists && $attempt < $max_attempts) {
                // Jika sudah ada, tunggu sebentar dan coba lagi
                usleep(100000); // 0.1 second
            }

            if ($attempt >= $max_attempts) {
                throw new Exception('Failed to generate unique user_id after ' . $max_attempts . ' attempts');
            }
        } while ($exists);

        return $user_id;
    }

    /**
     * Test method untuk cek koneksi database
     */
    public function test_db()
    {
        try {
            $this->db->select('COUNT(*) as total');
            $this->db->from('user');
            $result = $this->db->get()->row();

            echo json_encode([
                'status' => 'success',
                'message' => 'Database connection OK',
                'total_users' => $result->total
            ]);
        } catch (Exception $e) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Database error: ' . $e->getMessage()
            ]);
        }
    }
    /**
     * Vendor dashboard
     */
    public function dashboard()
    {
        // Check if user is logged in as vendor
        if ($this->session->userdata('role_id') != 5) {
            redirect('auth/login');
        }

        $user_id = $this->session->userdata('user_id');
        $vendor = $this->M_vendor->get_by_user_id($user_id);

        if (!$vendor) {
            show_404();
        }

        $data['title'] = 'Dashboard Vendor';
        $data['vendor'] = $vendor;

        // Get available tenders for this vendor
        $data['available_tenders'] = $this->M_tender->get_available_for_vendor($vendor->business_category);

        // Get vendor's quotations (will implement this later)
        // $data['my_quotations'] = $this->M_vendor_quotation->get_by_vendor($vendor->id_vendor);

        $this->load->view('vendor/dashboard', $data);
    }

    /**
     * Vendor profile management
     */
    public function profile()
    {
        if ($this->session->userdata('role_id') != 5) {
            redirect('auth/login');
        }

        $user_id = $this->session->userdata('user_id');
        $vendor = $this->M_vendor->get_by_user_id($user_id);

        if (!$vendor) {
            show_404();
        }

        $data['title'] = 'Profile Vendor';
        $data['vendor'] = $vendor;
        $data['documents'] = $this->M_vendor->get_vendor_documents($vendor->id_vendor);

        $this->load->view('vendor/profile', $data);
    }

    /**
     * Update vendor profile
     */
    public function update_profile()
    {
        if ($this->session->userdata('role_id') != 5) {
            redirect('auth/login');
        }

        $user_id = $this->session->userdata('user_id');
        $vendor = $this->M_vendor->get_by_user_id($user_id);

        if (!$vendor) {
            show_404();
        }

        $this->form_validation->set_rules('company_name', 'Nama Perusahaan', 'required');
        $this->form_validation->set_rules('contact_person', 'Contact Person', 'required');
        $this->form_validation->set_rules('phone', 'Telepon', 'required');
        $this->form_validation->set_rules('address', 'Alamat', 'required');

        if ($this->form_validation->run() == FALSE) {
            $response = array(
                'status' => 'error',
                'message' => validation_errors()
            );
        } else {
            $business_categories = $this->input->post('business_category');
            $update_data = array(
                'company_name' => $this->input->post('company_name'),
                'business_license' => $this->input->post('business_license'),
                'npwp' => $this->input->post('npwp'),
                'address' => $this->input->post('address'),
                'phone' => $this->input->post('phone'),
                'contact_person' => $this->input->post('contact_person'),
                'website' => $this->input->post('website'),
                'business_category' => implode(',', $business_categories),
                'company_size' => $this->input->post('company_size'),
                'experience_years' => $this->input->post('experience_years')
            );

            if ($this->M_vendor->update($vendor->id_vendor, $update_data)) {
                // Update user table juga
                $user_update = array(
                    'nama' => $this->input->post('company_name')
                );
                $this->db->where('user_id', $user_id);
                $this->db->update('user', $user_update);

                $response = array(
                    'status' => 'success',
                    'message' => 'Profile berhasil diupdate!'
                );
            } else {
                $response = array(
                    'status' => 'error',
                    'message' => 'Gagal mengupdate profile!'
                );
            }
        }

        echo json_encode($response);
    }

    /**
     * Upload document
     */
    public function upload_document()
    {
        if ($this->session->userdata('role_id') != 5) {
            redirect('auth/login');
        }

        $user_id = $this->session->userdata('user_id');
        $vendor = $this->M_vendor->get_by_user_id($user_id);

        if (!$vendor) {
            show_404();
        }

        $document_type = $this->input->post('document_type');
        $document_name = $this->input->post('document_name');

        // Configure upload
        $config['upload_path'] = './uploads/vendor_documents/';
        $config['allowed_types'] = 'pdf|doc|docx|jpg|jpeg|png';
        $config['max_size'] = 5120; // 5MB
        $config['file_name'] = 'vendor_' . $vendor->id_vendor . '_' . $document_type . '_' . time();

        // Create directory if not exists
        if (!is_dir($config['upload_path'])) {
            mkdir($config['upload_path'], 0777, true);
        }

        $this->upload->initialize($config);

        if ($this->upload->do_upload('document_file')) {
            $upload_data = $this->upload->data();

            $document_data = array(
                'id_vendor' => $vendor->id_vendor,
                'document_type' => $document_type,
                'document_name' => $document_name,
                'file_path' => 'uploads/vendor_documents/' . $upload_data['file_name'],
                'file_size' => $upload_data['file_size'] * 1024 // Convert to bytes
            );

            if ($this->M_vendor->insert_document($document_data)) {
                $response = array(
                    'status' => 'success',
                    'message' => 'Dokumen berhasil diupload!'
                );
            } else {
                $response = array(
                    'status' => 'error',
                    'message' => 'Gagal menyimpan data dokumen!'
                );
            }
        } else {
            $response = array(
                'status' => 'error',
                'message' => $this->upload->display_errors('', '')
            );
        }

        echo json_encode($response);
    }

    /**
     * Delete document
     */
    public function delete_document($id_document)
    {
        if ($this->session->userdata('role_id') != 5) {
            redirect('auth/login');
        }

        // Get document info
        $this->db->select('vendor_documents.*, vendor.user_id');
        $this->db->from('vendor_documents');
        $this->db->join('vendor', 'vendor.id_vendor = vendor_documents.id_vendor');
        $this->db->where('vendor_documents.id_document', $id_document);
        $this->db->where('vendor.user_id', $this->session->userdata('user_id'));
        $document = $this->db->get()->row();

        if (!$document) {
            $response = array(
                'status' => 'error',
                'message' => 'Dokumen tidak ditemukan!'
            );
        } else {
            // Delete file
            if (file_exists($document->file_path)) {
                unlink($document->file_path);
            }

            // Delete from database
            if ($this->M_vendor->delete_document($id_document)) {
                $response = array(
                    'status' => 'success',
                    'message' => 'Dokumen berhasil dihapus!'
                );
            } else {
                $response = array(
                    'status' => 'error',
                    'message' => 'Gagal menghapus dokumen!'
                );
            }
        }

        echo json_encode($response);
    }

    /**
     * Handle document upload during registration
     */
    private function _handle_document_upload($vendor_id)
    {
        $config['upload_path'] = './uploads/vendor_documents/';
        $config['allowed_types'] = 'pdf|doc|docx|jpg|jpeg|png';
        $config['max_size'] = 5120; // 5MB

        // Create directory if not exists
        if (!is_dir($config['upload_path'])) {
            mkdir($config['upload_path'], 0777, true);
        }

        $this->upload->initialize($config);

        // Handle multiple document types
        $document_types = array('siup', 'npwp', 'akta', 'portfolio');

        foreach ($document_types as $type) {
            if (!empty($_FILES[$type . '_file']['name'])) {
                $config['file_name'] = 'vendor_' . $vendor_id . '_' . $type . '_' . time();
                $this->upload->initialize($config);

                if ($this->upload->do_upload($type . '_file')) {
                    $upload_data = $this->upload->data();

                    $document_data = array(
                        'id_vendor' => $vendor_id,
                        'document_type' => $type,
                        'document_name' => ucfirst($type) . ' Document',
                        'file_path' => 'uploads/vendor_documents/' . $upload_data['file_name'],
                        'file_size' => $upload_data['file_size'] * 1024
                    );

                    $this->M_vendor->insert_document($document_data);
                }
            }
        }
    }

    /**
     * Send registration notification to admin
     */
    private function _send_registration_notification($vendor_data, $user_id)
    {
        // Implementation untuk send email notification
        // Bisa menggunakan CI email library atau service lain

        $this->load->library('email');

        // Basic email config (sesuaikan dengan server email Anda)
        $config['protocol'] = 'smtp';
        $config['smtp_host'] = 'your_smtp_host';
        $config['smtp_user'] = 'your_email';
        $config['smtp_pass'] = 'your_password';
        $config['smtp_port'] = 587;
        $config['mailtype'] = 'html';

        $this->email->initialize($config);

        $this->email->from('noreply@yourcompany.com', 'E-Procurement System');
        $this->email->to('admin@yourcompany.com'); // Email admin procurement
        $this->email->subject('Registrasi Vendor Baru - ' . $vendor_data['company_name']);

        $message = "
            <h3>Registrasi Vendor Baru</h3>
            <p>Vendor baru telah mendaftar di sistem E-Procurement:</p>
            
            <table border='1' cellpadding='5' cellspacing='0'>
                <tr><td><strong>User ID</strong></td><td>{$user_id}</td></tr>
                <tr><td><strong>Nama Perusahaan</strong></td><td>{$vendor_data['company_name']}</td></tr>
                <tr><td><strong>Email</strong></td><td>{$vendor_data['email']}</td></tr>
                <tr><td><strong>Contact Person</strong></td><td>{$vendor_data['contact_person']}</td></tr>
                <tr><td><strong>Telepon</strong></td><td>{$vendor_data['phone']}</td></tr>
                <tr><td><strong>Kategori Bisnis</strong></td><td>{$vendor_data['business_category']}</td></tr>
                <tr><td><strong>NPWP</strong></td><td>{$vendor_data['npwp']}</td></tr>
                <tr><td><strong>Business License</strong></td><td>{$vendor_data['business_license']}</td></tr>
            </table>
            
            <p><strong>Status:</strong> Pending - Menunggu approval admin</p>
            
            <p>Silakan login ke sistem untuk melakukan review dan approval vendor baru ini.</p>
            
            <p>Link Admin Panel: <a href='" . base_url('admin_vendor') . "'>Admin Vendor Management</a></p>
        ";

        $this->email->message($message);

        // Uncomment line below to actually send email
        // $this->email->send();

        // Log registration untuk tracking
        log_message('info', 'New vendor registration: ' . $user_id . ' - ' . $vendor_data['company_name']);
    }
}

/* End of file Vendor.php */
/* Location: ./application/controllers/Vendor.php */