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
     * Vendor dashboard - FIXED untuk user tanpa relasi pegawai
     */
    public function dashboard()
    {
        // Check if user is logged in as vendor
        if ($this->session->userdata('role_id') != 5) {
            redirect('auth/login');
        }

        $user_id = $this->session->userdata('user_id');
        
        if (!$user_id) {
            redirect('auth/login');
        }

        // Get vendor data
        $vendor = $this->M_vendor->get_by_user_id($user_id);

        if (!$vendor) {
            // Jika vendor belum ada profile, redirect ke complete registration
            $this->session->set_flashdata('message', 
                '<div class="alert alert-warning">Silakan lengkapi profile vendor Anda terlebih dahulu.</div>');
            redirect('vendor/complete_profile');
        }

        $data['title'] = 'Dashboard Vendor';
        $data['vendor'] = $vendor;

        // Get available tenders untuk kategori bisnis vendor ini
        try {
            $data['available_tenders'] = $this->M_tender->get_available_for_vendor($vendor->business_category);
        } catch (Exception $e) {
            $data['available_tenders'] = [];
            log_message('error', 'Error loading tenders: ' . $e->getMessage());
        }

        // Load dashboard view
        $this->load->view('vendor/dashboard', $data);
    }

    /**
     * Complete vendor profile (untuk user yang baru register tapi belum ada vendor profile)
     */
    public function complete_profile()
    {
        // Check if user is logged in as vendor
        if ($this->session->userdata('role_id') != 5) {
            redirect('auth/login');
        }

        $user_id = $this->session->userdata('user_id');
        
        // Check if vendor profile already exists
        $existing_vendor = $this->M_vendor->get_by_user_id($user_id);
        if ($existing_vendor) {
            redirect('vendor/dashboard');
        }

        $data['title'] = 'Lengkapi Profile Vendor';
        $data['user_id'] = $user_id;

        $this->load->view('vendor/complete_profile', $data);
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
                        'password' => md5($this->input->post('password')), // MD5 untuk compatibility
                        'role_id' => 5,
                        'is_active' => 1,
                        'id_application' => 1, // Default application ID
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
            redirect('vendor/complete_profile');
        }

        $data['title'] = 'Profile Vendor';
        $data['vendor'] = $vendor;

        $this->load->view('vendor/profile', $data);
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
     * Test login vendor
     */
    public function test_vendor_login()
    {
        $user_id = $this->session->userdata('user_id');
        $role_id = $this->session->userdata('role_id');
        
        echo json_encode([
            'status' => 'success',
            'session_data' => [
                'user_id' => $user_id,
                'role_id' => $role_id,
                'email' => $this->session->userdata('email')
            ],
            'message' => 'Vendor login test successful'
        ]);
    }
}

/* End of file Vendor.php */
/* Location: ./application/controllers/Vendor.php */