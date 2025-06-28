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
     * Vendor dashboard - MENGGUNAKAN TEMPLATE YANG SAMA dengan admin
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
            $this->session->set_flashdata(
                'message',
                '<div class="alert alert-warning">Silakan lengkapi profile vendor Anda terlebih dahulu.</div>'
            );
            redirect('vendor/complete_profile');
        }

        $data['title'] = 'Dashboard Vendor';

        // FIXED: Coba ambil app data, jika null buat manual
        try {
            $app_data = $this->App->aplikasi();

            // Jika app data null atau tidak lengkap, buat manual
            if (!$app_data || !isset($app_data['nama'])) {
                $app_data = $this->_create_vendor_app_data($vendor);
            }

            $data['app'] = $app_data;
        } catch (Exception $e) {
            log_message('error', 'Error loading app data: ' . $e->getMessage());
            // Buat app data manual untuk vendor
            $data['app'] = $this->_create_vendor_app_data($vendor);
        }

        $data['vendor'] = $vendor;
        $data['role_type'] = 'vendor'; // Identifier untuk conditional content

        // Get vendor-specific statistics with error handling
        try {
            $data['total_proposals'] = $this->_count_vendor_proposals($vendor->id_vendor);
            $data['active_proposals'] = $this->_count_active_proposals($vendor->id_vendor);
            $data['won_tenders'] = $this->_count_won_tenders($vendor->id_vendor);
            $data['available_tenders'] = $this->_count_available_tenders_for_vendor($vendor->business_category);
        } catch (Exception $e) {
            log_message('error', 'Error loading vendor statistics: ' . $e->getMessage());
            // Default values jika error
            $data['total_proposals'] = 0;
            $data['active_proposals'] = 0;
            $data['won_tenders'] = 0;
            $data['available_tenders'] = 0;
        }

        // Get vendor-specific data with error handling
        try {
            $data['my_recent_proposals'] = $this->_get_recent_proposals($vendor->id_vendor);
            $data['available_tender_list'] = $this->_get_available_tenders_for_vendor($vendor->business_category);
            $data['recent_notifications'] = $this->_get_vendor_notifications($vendor->id_vendor);
            $data['profile_completion'] = $this->_check_profile_completion($vendor);
        } catch (Exception $e) {
            log_message('error', 'Error loading vendor data: ' . $e->getMessage());
            // Default values jika error
            $data['my_recent_proposals'] = array();
            $data['available_tender_list'] = array();
            $data['recent_notifications'] = array();
            $data['profile_completion'] = array(
                'percentage' => 50,
                'completed_fields' => 3,
                'total_fields' => 7,
                'missing_fields' => array()
            );
        }

        // Registration status check
        if (isset($vendor->registration_status) && $vendor->registration_status != 'active') {
            $data['registration_pending'] = true;
            $data['registration_status'] = $vendor->registration_status;
            $data['rejection_reason'] = isset($vendor->rejection_reason) ? $vendor->rejection_reason : '';
        } else {
            $data['registration_pending'] = false;
        }

        try {
            // MENGGUNAKAN TEMPLATE YANG SAMA dengan admin
            $this->template->load('templates/master', 'admin/dashboard', $data);
        } catch (Exception $e) {
            log_message('error', 'Error loading vendor dashboard template: ' . $e->getMessage());

            // Fallback - buat dashboard sederhana
            $this->load->view('vendor/dashboard_simple', $data);
        }
    }

    /**
     * FIXED: Create manual app data untuk vendor jika App->aplikasi() return null
     */
    private function _create_vendor_app_data($vendor)
    {
        // Get application data dari database
        $this->db->select('*');
        $this->db->from('_application');
        $this->db->where('id_application', 1); // Default application
        $app_basic = $this->db->get()->row_array();

        if (!$app_basic) {
            // Jika tabel _application juga tidak ada data, buat default
            $app_basic = array(
                'nm_application' => 'E-Procurement System',
                'nm_perusahaan' => 'E-Procurement BTM',
                'alamat' => '',
                'kel' => '',
                'kec' => '',
                'kab_kota' => '',
                'prov' => '',
                'email' => '',
                'website' => '',
                'logo' => '',
                'favicon' => ''
            );
        }

        // Combine dengan vendor data
        return array_merge($app_basic, array(
            // User data dari vendor
            'user_id' => $vendor->user_id,
            'nama_user' => $vendor->company_name,
            'email_user' => $vendor->email,
            'image_user' => null,
            'is_active_user' => 1,
            'date_created_user' => null,

            // Role data
            'role' => 'Vendor',
            'role_id' => 5,

            // Vendor specific data
            'id_vendor' => $vendor->id_vendor,
            'company_name' => $vendor->company_name,
            'contact_person' => $vendor->contact_person,
            'phone' => $vendor->phone,
            'vendor_address' => $vendor->address,
            'registration_status' => $vendor->registration_status,

            // Default values untuk compatibility dengan template
            'nama' => $vendor->company_name,
            'nik' => $vendor->contact_person ?: '',
            'nama_panggilan' => $vendor->company_name,
            'nm_unit_level' => 'Vendor',
            'nm_unit_kerja_sub' => 'External',
            'nm_unit_usaha' => 'Vendor Portal',
            'nm_unit_organisasi' => 'External Partners',
            'nm_unit_kerja' => 'External',
            'nm_unit_bisnis' => 'External',
            'id_unit_usaha' => '',
            'id_unit_level' => '',
            'id_unit_kerja' => '',
            'id_unit_kerja_sub' => '',
            'id_unit_organisasi' => '',
            'id_unit_bisnis' => '',
            'image' => $vendor->contact_person
        ));
    }

    // Helper methods untuk vendor dashboard data
    private function _count_vendor_proposals($id_vendor)
    {
        // FIXED: Gunakan tabel vendor_quotation, bukan vendor_proposal
        if (!$this->db->table_exists('vendor_quotation')) {
            return 0; // Return 0 jika tabel belum ada
        }

        $this->db->where('id_vendor', $id_vendor);
        return $this->db->count_all_results('vendor_quotation');
    }

    private function _count_active_proposals($id_vendor)
    {
        // FIXED: Gunakan tabel vendor_quotation dan kolom submission_status
        if (!$this->db->table_exists('vendor_quotation')) {
            return 0; // Return 0 jika tabel belum ada
        }

        $this->db->where('id_vendor', $id_vendor);
        $this->db->where('submission_status', 'submitted'); // FIXED: kolom yang benar
        return $this->db->count_all_results('vendor_quotation');
    }

    private function _count_won_tenders($id_vendor)
    {
        // FIXED: Gunakan tabel vendor_quotation dan kolom is_winner
        if (!$this->db->table_exists('vendor_quotation')) {
            return 0; // Return 0 jika tabel belum ada
        }

        $this->db->where('id_vendor', $id_vendor);
        $this->db->where('is_winner', true); // FIXED: kolom yang benar
        return $this->db->count_all_results('vendor_quotation');
    }

    private function _count_available_tenders_for_vendor($business_category)
    {
        // Check jika tabel tender ada
        if (!$this->db->table_exists('tender')) {
            return 0; // Return 0 jika tabel belum ada
        }

        $categories = explode(',', $business_category);

        // FIXED: Gunakan status yang ada di tabel tender
        $this->db->where('status', 'published'); // atau 'submission_open'
        $this->db->where('submission_deadline >', date('Y-m-d H:i:s'));

        if (!empty($categories)) {
            $this->db->group_start();
            foreach ($categories as $category) {
                $this->db->or_where('jenis_pengadaan', trim($category));
            }
            $this->db->group_end();
        }

        return $this->db->count_all_results('tender');
    }

    private function _get_recent_proposals($id_vendor, $limit = 5)
    {
        // Check jika tabel vendor_quotation ada
        if (!$this->db->table_exists('vendor_quotation')) {
            return array(); // Return empty jika tabel belum ada
        }

        // Check jika tabel tender ada
        if (!$this->db->table_exists('tender')) {
            // Return data quotation saja tanpa join
            $this->db->select('vendor_quotation.*');
            $this->db->from('vendor_quotation');
            $this->db->where('vendor_quotation.id_vendor', $id_vendor);
            $this->db->order_by('vendor_quotation.submitted_at', 'DESC');
            $this->db->limit($limit);
            return $this->db->get()->result_array();
        }

        $this->db->select('vendor_quotation.*, tender.title as tender_title, tender.submission_deadline');
        $this->db->from('vendor_quotation');
        $this->db->join('tender', 'tender.id_tender = vendor_quotation.id_tender', 'left');
        $this->db->where('vendor_quotation.id_vendor', $id_vendor);
        $this->db->order_by('vendor_quotation.submitted_at', 'DESC');
        $this->db->limit($limit);
        return $this->db->get()->result_array();
    }

    private function _get_available_tenders_for_vendor($business_category, $limit = 5)
    {
        // Check jika tabel tender ada
        if (!$this->db->table_exists('tender')) {
            return array(); // Return empty jika tabel belum ada
        }

        $categories = explode(',', $business_category);

        // FIXED: Gunakan status yang ada di tabel tender
        $this->db->where('status', 'published'); // atau 'submission_open'
        $this->db->where('submission_deadline >', date('Y-m-d H:i:s'));

        if (!empty($categories)) {
            $this->db->group_start();
            foreach ($categories as $category) {
                $this->db->or_where('jenis_pengadaan', trim($category));
            }
            $this->db->group_end();
        }

        $this->db->order_by('submission_deadline', 'ASC');
        $this->db->limit($limit);
        return $this->db->get('tender')->result_array();
    }

    private function _get_vendor_notifications($id_vendor, $limit = 5)
    {
        // Placeholder - implementasi tergantung struktur tabel notifikasi
        return array(
            array(
                'title' => 'Proposal Tender #001 Diterima',
                'message' => 'Selamat! Proposal Anda untuk tender konstruksi telah diterima.',
                'type' => 'success',
                'created_at' => date('Y-m-d H:i:s', strtotime('-2 hours'))
            ),
            array(
                'title' => 'Tender Baru Tersedia',
                'message' => 'Ada tender baru yang sesuai dengan kategori bisnis Anda.',
                'type' => 'info',
                'created_at' => date('Y-m-d H:i:s', strtotime('-1 day'))
            ),
            array(
                'title' => 'Dokumen Perlu Update',
                'message' => 'Silakan update dokumen SIUP Anda yang akan segera berakhir.',
                'type' => 'warning',
                'created_at' => date('Y-m-d H:i:s', strtotime('-3 days'))
            )
        );
    }

    private function _check_profile_completion($vendor)
    {
        $completion_fields = array(
            'company_name' => !empty($vendor->company_name),
            'contact_person' => !empty($vendor->contact_person),
            'phone' => !empty($vendor->phone),
            'address' => !empty($vendor->address),
            'business_license' => !empty($vendor->business_license),
            'npwp' => !empty($vendor->npwp),
            'business_category' => !empty($vendor->business_category)
        );

        $completed = array_sum($completion_fields);
        $total = count($completion_fields);

        return array(
            'percentage' => round(($completed / $total) * 100),
            'completed_fields' => $completed,
            'total_fields' => $total,
            'missing_fields' => array_keys(array_filter($completion_fields, function ($value) {
                return !$value;
            }))
        );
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