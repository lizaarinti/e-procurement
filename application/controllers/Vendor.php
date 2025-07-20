<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Vendor extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('M_vendor');
        $this->load->model('M_tender');
        $this->load->model('M_App');
        $this->load->library('form_validation');
        $this->load->library('upload');
        $this->load->helper('url');
        $this->load->helper('file');
        $this->load->helper('text'); // For character_limiter function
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
            redirect('vendors/complete_profile');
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
            $data['my_won_tenders'] = $this->_get_won_tenders($vendor->id_vendor);
            
        } catch (Exception $e) {
            log_message('error', 'Error loading vendor data: ' . $e->getMessage());
            // Default values jika error
            $data['my_recent_proposals'] = array();
            $data['available_tender_list'] = array();
            $data['recent_notifications'] = array();
            $data['my_won_tenders'] = array();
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
        return $this->db->get('tender')->result();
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
            redirect('vendors/dashboard');
        }

        $data['title'] = 'Lengkapi Profile Vendor';
        $data['user_id'] = $user_id;

        try {
            $this->load->view('vendor/complete_profile', $data);
        } catch (Exception $e) {
            log_message('error', 'Error loading complete_profile view: ' . $e->getMessage());
            
            // Fallback: redirect to vendor registration
            $this->session->set_flashdata(
                'message',
                '<div class="alert alert-warning">Halaman tidak tersedia. Silakan gunakan form registrasi.</div>'
            );
            redirect('vendors/register');
        }
    }

    /**
     * Public vendor registration page
     */
    public function register()
    {
        // Jika sudah login sebagai vendor, redirect ke dashboard
        if ($this->session->userdata('role_id') == 5) {
            redirect('vendors/dashboard');
        }

        $data['title'] = 'Registrasi Vendor';
        $this->load->view('vendor/registration', $data);
    }

    /**
     * Process vendor registration
     */
    public function process_registration()
    {
        try {
            // Set content type untuk JSON response
            header('Content-Type: application/json');

            // Log request untuk debugging
            log_message('info', 'Vendor registration started for email: ' . $this->input->post('email'));

            // Set custom validation messages
            $this->form_validation->set_message('required', '{field} wajib diisi');
            $this->form_validation->set_message('min_length', '{field} minimal {param} karakter');
            $this->form_validation->set_message('valid_email', 'Format email tidak valid');
            $this->form_validation->set_message('matches', 'Konfirmasi password tidak sesuai');
            $this->form_validation->set_message('alpha_numeric', '{field} hanya boleh berisi huruf dan angka');
            $this->form_validation->set_message('numeric', '{field} hanya boleh berisi angka');
            
            // Set validation rules
            $this->form_validation->set_rules('company_name', 'Nama Perusahaan', 'required|min_length[3]|max_length[100]');
            $this->form_validation->set_rules('email', 'Email', 'required|valid_email|max_length[100]');
            $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]|max_length[50]');
            $this->form_validation->set_rules('confirm_password', 'Konfirmasi Password', 'required|matches[password]');
            $this->form_validation->set_rules('contact_person', 'Nama Contact Person', 'required|min_length[3]|max_length[100]');
            $this->form_validation->set_rules('phone', 'Nomor Telepon', 'required|min_length[10]|max_length[20]');
            $this->form_validation->set_rules('address', 'Alamat', 'required|min_length[10]|max_length[500]');
            $this->form_validation->set_rules('business_category[]', 'Kategori Bisnis', 'required');
            
            // Optional fields validation
            if ($this->input->post('business_license')) {
                $this->form_validation->set_rules('business_license', 'Nomor SIUP/NIB', 'max_length[50]');
            }
            if ($this->input->post('npwp')) {
                $this->form_validation->set_rules('npwp', 'NPWP', 'max_length[20]');
            }
            if ($this->input->post('website')) {
                $this->form_validation->set_rules('website', 'Website', 'valid_url|max_length[100]');
            }
            if ($this->input->post('experience_years')) {
                $this->form_validation->set_rules('experience_years', 'Pengalaman', 'numeric|greater_than_equal_to[0]');
            }

            if ($this->form_validation->run() == FALSE) {
                // Format validation errors for better display
                $errors = array();
                
                // Get individual field errors
                $field_errors = $this->form_validation->error_array();
                foreach ($field_errors as $field => $error) {
                    $errors[$field] = strip_tags($error);
                }
                
                // Handle business_category array field specifically
                if (form_error('business_category[]')) {
                    $errors['business_category'] = strip_tags(form_error('business_category[]'));
                }
                
                // Additional validation for business categories
                $business_categories = $this->input->post('business_category');
                if (empty($business_categories) || !is_array($business_categories)) {
                    $errors['business_category'] = 'Minimal pilih satu kategori bisnis';
                }
                
                // Validate terms agreement
                if (!$this->input->post('terms_agreement')) {
                    $errors['terms_agreement'] = 'Anda harus menyetujui syarat dan ketentuan';
                }
                
                $response = array(
                    'status' => 'error',
                    'message' => 'Mohon perbaiki kesalahan pada form berikut:',
                    'errors' => $errors
                );
                log_message('error', 'Vendor registration validation failed: ' . json_encode($errors));
            } else {

                // Check email uniqueness manually
                $email = $this->input->post('email');
                $existing_user = $this->db->where('email', $email)->get('user')->row();
                if ($existing_user) {
                    $response = array(
                        'status' => 'error',
                        'message' => 'Email sudah terdaftar. Gunakan email lain.',
                        'errors' => array(
                            'email' => 'Email sudah terdaftar. Gunakan email lain.'
                        )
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

                    // STEP 3: Handle file uploads
                    $uploaded_files = array();
                    try {
                        $uploaded_files = $this->_handle_document_uploads($user_id);
                        log_message('info', 'File upload results: ' . json_encode($uploaded_files));
                    } catch (Exception $e) {
                        log_message('error', 'File upload failed: ' . $e->getMessage());
                        // Continue registration even if file upload fails
                    }
                    
                    // STEP 4: Create vendor profile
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
                        'registration_status' => 'pending',
                        'siup_file' => $uploaded_files['siup_file'] ?? null,
                        'npwp_file' => $uploaded_files['npwp_file'] ?? null,
                        'akta_file' => $uploaded_files['akta_file'] ?? null,
                        'portfolio_file' => $uploaded_files['portfolio_file'] ?? null
                    );

                    log_message('info', 'Inserting vendor data: ' . json_encode($vendor_data));
                    $vendor_id = $this->M_vendor->insert($vendor_data);

                    if (!$vendor_id) {
                        $db_error = $this->db->error();
                        $last_query = $this->db->last_query();
                        log_message('error', 'Vendor insert failed: ' . print_r($db_error, true));
                        log_message('error', 'Last query: ' . $last_query);
                        
                        // More detailed error message
                        $error_msg = 'Failed to insert vendor';
                        if (!empty($db_error['message'])) {
                            $error_msg .= ': ' . $db_error['message'];
                        } else {
                            $error_msg .= ': Database constraint violation or auto-increment issue';
                        }
                        
                        throw new Exception($error_msg);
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
            );

            log_message('error', 'Vendor registration error: ' . $e->getMessage());
        }

        // Pastikan response dalam format JSON
        echo json_encode($response);
        exit; // Penting: stop execution
    }

    /**
     * Generate unique user_id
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
            redirect('vendors/complete_profile');
        }

        $data['title'] = 'Profile Vendor';
        $data['vendor'] = $vendor;

        $this->load->view('vendor/profile', $data);
    }

    /**
     * Get won tenders with details for vendor dashboard
     */
    private function _get_won_tenders($id_vendor)
    {
        if (!$this->db->table_exists('vendor_quotation') || !$this->db->table_exists('tender')) {
            return array();
        }

        $this->db->select('vq.*, t.tender_number, t.title as tender_title, t.estimated_budget as total_estimation, vq.total_price, vq.updated_at as awarded_date');
        $this->db->from('vendor_quotation vq');
        $this->db->join('tender t', 't.id_tender = vq.id_tender', 'left');
        $this->db->where('vq.id_vendor', $id_vendor);
        $this->db->where('vq.is_winner', 1);
        $this->db->order_by('vq.updated_at', 'DESC');
        $this->db->limit(5); // Limit untuk recent won tenders

        return $this->db->get()->result();
    }

    /**
     * Handle document uploads during vendor registration
     */
    private function _handle_document_uploads($user_id)
    {
        $uploaded_files = array();
        $upload_path = './uploads/vendor_documents/';
        
        // Create upload directory if it doesn't exist
        if (!is_dir($upload_path)) {
            if (!mkdir($upload_path, 0755, true)) {
                log_message('error', 'Failed to create upload directory: ' . $upload_path);
                throw new Exception('Failed to create upload directory');
            }
        }

        // File upload configuration
        $config = array(
            'upload_path' => $upload_path,
            'allowed_types' => 'pdf|doc|docx|jpg|jpeg|png',
            'max_size' => 5120, // 5MB
            'encrypt_name' => FALSE, // We'll handle naming manually
            'remove_spaces' => TRUE,
            'overwrite' => FALSE
        );

        $this->upload->initialize($config);

        // Files to process
        $files_to_upload = array(
            'siup_file' => 'SIUP/NIB',
            'npwp_file' => 'NPWP', 
            'akta_file' => 'Akta Pendirian',
            'portfolio_file' => 'Portfolio'
        );

        foreach ($files_to_upload as $field_name => $description) {
            log_message('info', 'Checking file upload for: ' . $field_name);
            
            if (!empty($_FILES[$field_name]['name'])) {
                log_message('info', 'File found for ' . $field_name . ': ' . $_FILES[$field_name]['name']);
                
                // Generate unique filename
                $file_info = pathinfo($_FILES[$field_name]['name']);
                $new_filename = $user_id . '_' . $field_name . '_' . time() . '.' . $file_info['extension'];
                $config['file_name'] = $new_filename;
                $this->upload->initialize($config);

                if ($this->upload->do_upload($field_name)) {
                    $upload_data = $this->upload->data();
                    $uploaded_files[$field_name] = $upload_data['file_name'];
                    
                    log_message('info', 'File uploaded successfully: ' . $description . ' -> ' . $upload_data['file_name']);
                } else {
                    $error = $this->upload->display_errors('', '');
                    log_message('error', 'File upload failed for ' . $description . ': ' . $error);
                    
                    // Don't throw exception, just log the error and continue
                    // This allows registration to continue even if some files fail
                }
            } else {
                log_message('info', 'No file uploaded for: ' . $field_name);
            }
        }

        return $uploaded_files;
    }

    /**
     * Display SPK (Surat Perintah Kerja) list for vendor
     */
    public function spk()
    {
        // Check if user is logged in as vendor
        if ($this->session->userdata('role_id') != 5) {
            redirect('auth/login');
        }

        $user_id = $this->session->userdata('user_id');
        
        if (!$user_id) {
            redirect('auth/login');
        }

        // Get vendor information
        $vendor = $this->db->get_where('vendor', ['user_id' => $user_id])->row();
        
        if (!$vendor) {
            show_error('Vendor data not found', 404);
        }

        // Debug mode to check data availability
        $debug = $this->input->get('debug') == '1';
        
        if ($debug) {
            echo "<h3>Debug Mode - SPK Data Check</h3>";
            echo "<p><strong>User ID:</strong> " . $user_id . "</p>";
            echo "<p><strong>Vendor Company:</strong> " . ($vendor->company_name ?? 'N/A') . "</p>";
            echo "<p><strong>Vendor Name:</strong> " . ($vendor->nama ?? 'N/A') . "</p>";
            echo "<hr>";
        }

        // Get SPK data from PR where this vendor is selected
        $this->db->select('
            pr.id_pengajuan_pembelian_non_investasi,
            pr.pr_number,
            pr.jenis_pengadaan,
            pr.order_text as project_title,
            pr.catatan,
            pr.document_date,
            pr.delivery_date,
            pr.status,
            pr.pemohon,
            "spk" as document_type
        ');
        
        $this->db->select('"Admin Procurement" as jabatan_pemohon', FALSE);
        $this->db->select('"BTM Office" as location', FALSE);
        $this->db->select('"Jl. Gatot Subroto, Jakarta" as address', FALSE);
        
        $this->db->from('pengajuan_pembelian_non_investasi pr');
        
        // Only for service procurements that have been completed with SPK
        $this->db->where_in('pr.jenis_pengadaan', ['jasa_konsultasi', 'jasa_konstruksi', 'jasa_kontruksi']);
        // Check for both 'selesai' status OR catatan contains 'SELESAI'
        $this->db->group_start();
        $this->db->where('pr.status', 'selesai');
        $this->db->or_like('pr.catatan', 'SELESAI');
        $this->db->group_end();
        
        // Check if vendor is selected in the catatan field
        $vendor_company = $vendor->company_name ?? '';
        $vendor_user = $user_id;
        
        // Build search conditions for vendor - more flexible matching
        $this->db->group_start();
        
        // Search by user ID
        $this->db->like('pr.catatan', 'Vendor: ' . $vendor_user);
        
        // Search by company name if available
        if (!empty($vendor_company)) {
            $this->db->or_like('pr.catatan', 'Vendor: ' . $vendor_company);
            // Also search without "Vendor: " prefix
            $this->db->or_like('pr.catatan', $vendor_company);
        }
        
        // Search by vendor name if available
        if (!empty($vendor->nama)) {
            $this->db->or_like('pr.catatan', 'Vendor: ' . $vendor->nama);
            // Also search without "Vendor: " prefix
            $this->db->or_like('pr.catatan', $vendor->nama);
        }
        
        // Search by email if available
        if (!empty($vendor->email)) {
            $this->db->or_like('pr.catatan', $vendor->email);
        }
        
        $this->db->group_end();
        
        // Must have SPK in catatan
        $this->db->like('pr.catatan', 'SPK:');
        
        $this->db->order_by('pr.document_date', 'DESC');
        
        if ($debug) {
            // Show the SQL query for debugging
            $sql = $this->db->get_compiled_select();
            echo "<h4>SQL Query:</h4>";
            echo "<pre>" . $sql . "</pre>";
            $this->db->reset_query();
            
            // Re-run the query
            $this->db->select('
                pr.id_pengajuan_pembelian_non_investasi,
                pr.pr_number,
                pr.jenis_pengadaan,
                pr.order_text as project_title,
                pr.catatan,
                pr.document_date,
                pr.delivery_date,
                pr.status,
                pr.pemohon
            ');
            
            $this->db->select('"Admin Procurement" as jabatan_pemohon', FALSE);
            $this->db->select('"BTM Office" as location', FALSE);
            $this->db->select('"Jl. Gatot Subroto, Jakarta" as address', FALSE);
            
            $this->db->from('pengajuan_pembelian_non_investasi pr');
            $this->db->where_in('pr.jenis_pengadaan', ['jasa_konsultasi', 'jasa_konstruksi', 'jasa_kontruksi']);
            // Check for both 'selesai' status OR catatan contains 'SELESAI'
            $this->db->group_start();
            $this->db->where('pr.status', 'selesai');
            $this->db->or_like('pr.catatan', 'SELESAI');
            $this->db->group_end();
            
            $this->db->group_start();
            $this->db->like('pr.catatan', 'Vendor: ' . $vendor_user);
            if (!empty($vendor_company)) {
                $this->db->or_like('pr.catatan', 'Vendor: ' . $vendor_company);
                $this->db->or_like('pr.catatan', $vendor_company);
            }
            if (!empty($vendor->nama)) {
                $this->db->or_like('pr.catatan', 'Vendor: ' . $vendor->nama);
                $this->db->or_like('pr.catatan', $vendor->nama);
            }
            if (!empty($vendor->email)) {
                $this->db->or_like('pr.catatan', $vendor->email);
            }
            $this->db->group_end();
            
            $this->db->like('pr.catatan', 'SPK:');
            $this->db->order_by('pr.document_date', 'DESC');
            
            // Also check for any completed service PRs to understand data
            $test_query = $this->db->get_compiled_select();
            $this->db->reset_query();
            
            $this->db->select('COUNT(*) as total');
            $this->db->from('pengajuan_pembelian_non_investasi');
            $this->db->where_in('jenis_pengadaan', ['jasa_konsultasi', 'jasa_konstruksi', 'jasa_kontruksi']);
            $this->db->group_start();
            $this->db->where('status', 'selesai');
            $this->db->or_like('catatan', 'SELESAI');
            $this->db->group_end();
            $total_completed = $this->db->get()->row()->total;
            
            echo "<h4>Total Completed Service PRs: " . $total_completed . "</h4>";
            
            // Show some examples
            if ($total_completed > 0) {
                $this->db->select('pr_number, jenis_pengadaan, status, catatan');
                $this->db->from('pengajuan_pembelian_non_investasi');
                $this->db->where_in('jenis_pengadaan', ['jasa_konsultasi', 'jasa_konstruksi', 'jasa_kontruksi']);
                $this->db->group_start();
                $this->db->where('status', 'selesai');
                $this->db->or_like('catatan', 'SELESAI');
                $this->db->group_end();
                $this->db->limit(3);
                $examples = $this->db->get()->result();
                
                echo "<h4>Example Completed PRs:</h4>";
                echo "<table border='1' style='border-collapse: collapse; margin-bottom: 20px;'>";
                echo "<tr><th>PR Number</th><th>Type</th><th>Status</th><th>Catatan</th></tr>";
                foreach ($examples as $ex) {
                    echo "<tr>";
                    echo "<td>" . $ex->pr_number . "</td>";
                    echo "<td>" . $ex->jenis_pengadaan . "</td>";
                    echo "<td>" . $ex->status . "</td>";
                    echo "<td style='max-width: 400px; word-wrap: break-word;'>" . htmlspecialchars($ex->catatan) . "</td>";
                    echo "</tr>";
                }
                echo "</table>";
            }
            
            // Re-run main query
            $this->db->reset_query();
            $this->db->select('
                pr.id_pengajuan_pembelian_non_investasi,
                pr.pr_number,
                pr.jenis_pengadaan,
                pr.order_text as project_title,
                pr.catatan,
                pr.document_date,
                pr.delivery_date,
                pr.status,
                pr.pemohon
            ');
            
            $this->db->select('"Admin Procurement" as jabatan_pemohon', FALSE);
            $this->db->select('"BTM Office" as location', FALSE);
            $this->db->select('"Jl. Gatot Subroto, Jakarta" as address', FALSE);
            
            $this->db->from('pengajuan_pembelian_non_investasi pr');
            $this->db->where_in('pr.jenis_pengadaan', ['jasa_konsultasi', 'jasa_konstruksi', 'jasa_kontruksi']);
            // Check for both 'selesai' status OR catatan contains 'SELESAI'
            $this->db->group_start();
            $this->db->where('pr.status', 'selesai');
            $this->db->or_like('pr.catatan', 'SELESAI');
            $this->db->group_end();
            $this->db->group_start();
            $this->db->like('pr.catatan', 'Vendor: ' . $vendor_user);
            if (!empty($vendor_company)) {
                $this->db->or_like('pr.catatan', 'Vendor: ' . $vendor_company);
                $this->db->or_like('pr.catatan', $vendor_company);
            }
            if (!empty($vendor->nama)) {
                $this->db->or_like('pr.catatan', 'Vendor: ' . $vendor->nama);
                $this->db->or_like('pr.catatan', $vendor->nama);
            }
            if (!empty($vendor->email)) {
                $this->db->or_like('pr.catatan', $vendor->email);
            }
            $this->db->group_end();
            $this->db->like('pr.catatan', 'SPK:');
            $this->db->order_by('pr.document_date', 'DESC');
        }
        
        $spk_list = $this->db->get()->result();
        
        // Also get Work Orders from vendor_quotation (these are also SPK documents)
        $this->db->reset_query();
        $this->db->select('
            vq.id_quotation,
            CONCAT("WO-", vq.id_quotation) as pr_number,
            t.jenis_pengadaan,
            t.title as project_title,
            CONCAT("Work Order untuk tender: ", t.title, " | File: ", vq.work_order_file) as catatan,
            vq.work_order_uploaded_at as document_date,
            DATE_ADD(vq.work_order_uploaded_at, INTERVAL 30 DAY) as delivery_date,
            "work_order" as status,
            t.created_by as pemohon,
            vq.work_order_file as spk_filename,
            "work_order" as document_type
        ');
        
        $this->db->select('"Admin Procurement" as jabatan_pemohon', FALSE);
        $this->db->select('"BTM Office" as location', FALSE);
        $this->db->select('"Jl. Gatot Subroto, Jakarta" as address', FALSE);
        
        $this->db->from('vendor_quotation vq');
        $this->db->join('tender t', 't.id_tender = vq.id_tender', 'left');
        $this->db->join('vendor v', 'v.id_vendor = vq.id_vendor', 'left');
        
        // Only for this vendor and where work order has been uploaded
        $this->db->where('vq.id_vendor', $vendor->id_vendor);
        $this->db->where('vq.work_order_file IS NOT NULL');
        $this->db->where('vq.work_order_uploaded_at IS NOT NULL');
        
        $this->db->order_by('vq.work_order_uploaded_at', 'DESC');
        
        $work_orders = $this->db->get()->result();
        
        // Merge SPK and Work Orders
        $combined_list = array_merge($spk_list, $work_orders);
        
        // Sort by date descending
        usort($combined_list, function($a, $b) {
            return strtotime($b->document_date) - strtotime($a->document_date);
        });
        
        $spk_list = $combined_list;
        
        if ($debug) {
            echo "<h4>Combined SPK + Work Order Results Found: " . count($spk_list) . "</h4>";
            echo "<h5>Original SPK: " . (count($spk_list) - count($work_orders)) . ", Work Orders: " . count($work_orders) . "</h5>";
            if (!empty($spk_list)) {
                echo "<pre>";
                print_r($spk_list);
                echo "</pre>";
            }
            echo "<hr>";
            echo "<p><a href='" . base_url('vendor/spk') . "'>View Normal Page</a></p>";
            exit;
        }

        // Format the data to match the view expectations and extract SPK filename
        foreach ($spk_list as $spk) {
            $spk->recepient = $vendor->company_name ?? $vendor->nama ?? $user_id;
            
            // Handle different types
            if (isset($spk->spk_filename) && !empty($spk->spk_filename)) {
                // This is already a work order with filename
                // No need to extract from catatan
            } else {
                // Extract SPK filename from catatan (traditional SPK)
                if (preg_match('/SPK:\s*([^\s|]+)/i', $spk->catatan, $matches)) {
                    $spk->spk_filename = trim($matches[1]);
                } else {
                    $spk->spk_filename = 'SPK_' . $spk->pr_number . '.pdf';
                }
            }
            
            // Clean up notes for display (only for traditional SPK)
            if (!isset($spk->document_type) || $spk->document_type !== 'work_order') {
                $spk->catatan = preg_replace('/SELESAI - Vendor:.*?\|/', '', $spk->catatan);
                $spk->catatan = preg_replace('/\| SPK:.*?\|/', '', $spk->catatan);
                $spk->catatan = trim($spk->catatan) ?: 'SPK untuk ' . $spk->project_title;
            }
        }

        $data = [
            'title' => 'SPK - Surat Perintah Kerja',
            'm' => 'Vendor',
            'ml' => 'SPK',
            'spk_list' => $spk_list,
            'app' => $this->M_App->aplikasi()
        ];

        $this->template->load('templates/master', 'vendor/spk/list_spk', $data);
    }

    /**
     * Get all SPK data for debug
     */
    public function get_all_spk()
    {
        // Check if user is logged in as vendor
        if ($this->session->userdata('role_id') != 5) {
            redirect('auth/login');
        }

        // Get all PRs with SPK regardless of vendor
        $this->db->select('
            pr.id_pengajuan_pembelian_non_investasi,
            pr.pr_number,
            pr.jenis_pengadaan,
            pr.order_text as project_title,
            pr.catatan,
            pr.document_date,
            pr.delivery_date,
            pr.status,
            pr.pemohon
        ');
        
        $this->db->from('pengajuan_pembelian_non_investasi pr');
        
        // Only for service procurements that have SPK
        $this->db->where_in('pr.jenis_pengadaan', ['jasa_konsultasi', 'jasa_konstruksi', 'jasa_kontruksi']);
        $this->db->like('pr.catatan', 'SPK:');
        
        $this->db->order_by('pr.document_date', 'DESC');
        
        $all_spk = $this->db->get()->result();
        
        echo "<h3>All SPK Data in System</h3>";
        echo "<p>Total SPK found: " . count($all_spk) . "</p>";
        
        if (!empty($all_spk)) {
            echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
            echo "<tr><th>PR Number</th><th>Type</th><th>Status</th><th>Date</th><th>Catatan</th></tr>";
            
            foreach ($all_spk as $spk) {
                echo "<tr>";
                echo "<td>" . $spk->pr_number . "</td>";
                echo "<td>" . $spk->jenis_pengadaan . "</td>";
                echo "<td>" . $spk->status . "</td>";
                echo "<td>" . date('Y-m-d', strtotime($spk->document_date)) . "</td>";
                echo "<td style='max-width: 500px; word-wrap: break-word;'>" . htmlspecialchars($spk->catatan) . "</td>";
                echo "</tr>";
            }
            
            echo "</table>";
        }
        
        // Get current vendor info
        $user_id = $this->session->userdata('user_id');
        $vendor = $this->db->get_where('vendor', ['user_id' => $user_id])->row();
        
        echo "<hr>";
        echo "<h3>Current Vendor Info</h3>";
        echo "<p><strong>User ID:</strong> " . $user_id . "</p>";
        echo "<p><strong>Company Name:</strong> " . ($vendor->company_name ?? 'N/A') . "</p>";
        echo "<p><strong>Vendor Name:</strong> " . ($vendor->nama ?? 'N/A') . "</p>";
        
        echo "<hr>";
        echo "<p><a href='" . base_url('vendor/spk') . "'>Back to SPK Page</a></p>";
    }

    /**
     * Temporary debug method to check SPK data
     */
    public function check_spk_data()
    {
        // Check if user is logged in as vendor
        if ($this->session->userdata('role_id') != 5) {
            echo "Not logged in as vendor";
            return;
        }

        $user_id = $this->session->userdata('user_id');
        $vendor = $this->db->get_where('vendor', ['user_id' => $user_id])->row();
        
        echo "<h3>Debug SPK Data</h3>";
        echo "<p><strong>Current User ID:</strong> " . $user_id . "</p>";
        echo "<p><strong>Vendor Company:</strong> " . ($vendor->company_name ?? 'N/A') . "</p>";
        
        // Check for completed service PRs
        $this->db->select('id_pengajuan_pembelian_non_investasi, pr_number, jenis_pengadaan, status, catatan');
        $this->db->from('pengajuan_pembelian_non_investasi');
        $this->db->where_in('jenis_pengadaan', ['jasa_konsultasi', 'jasa_konstruksi', 'jasa_kontruksi']);
        $this->db->where('status', 'selesai');
        $this->db->limit(5);
        $completed_prs = $this->db->get()->result();
        
        echo "<h4>Completed Service PRs (Jasa):</h4>";
        if (empty($completed_prs)) {
            echo "<p style='color: red;'>❌ No completed service PRs found</p>";
        } else {
            echo "<p style='color: green;'>✅ Found " . count($completed_prs) . " completed service PRs</p>";
            echo "<table border='1' style='border-collapse: collapse;'>";
            echo "<tr><th>PR ID</th><th>PR Number</th><th>Type</th><th>Catatan</th></tr>";
            foreach ($completed_prs as $pr) {
                echo "<tr>";
                echo "<td>" . $pr->id_pengajuan_pembelian_non_investasi . "</td>";
                echo "<td>" . $pr->pr_number . "</td>";
                echo "<td>" . $pr->jenis_pengadaan . "</td>";
                echo "<td style='max-width: 300px; word-wrap: break-word;'>" . htmlspecialchars($pr->catatan) . "</td>";
                echo "</tr>";
            }
            echo "</table>";
        }
        
        // Check for PRs with SPK
        $this->db->reset_query();
        $this->db->select('id_pengajuan_pembelian_non_investasi, pr_number, catatan');
        $this->db->from('pengajuan_pembelian_non_investasi');
        $this->db->where('catatan LIKE', '%SPK:%');
        $this->db->limit(5);
        $spk_prs = $this->db->get()->result();
        
        echo "<h4>PRs with SPK mentioned:</h4>";
        if (empty($spk_prs)) {
            echo "<p style='color: red;'>❌ No PRs with SPK found</p>";
        } else {
            echo "<p style='color: green;'>✅ Found " . count($spk_prs) . " PRs with SPK</p>";
            echo "<table border='1' style='border-collapse: collapse;'>";
            echo "<tr><th>PR ID</th><th>PR Number</th><th>Catatan</th></tr>";
            foreach ($spk_prs as $pr) {
                echo "<tr>";
                echo "<td>" . $pr->id_pengajuan_pembelian_non_investasi . "</td>";
                echo "<td>" . $pr->pr_number . "</td>";
                echo "<td style='max-width: 400px; word-wrap: break-word;'>" . htmlspecialchars($pr->catatan) . "</td>";
                echo "</tr>";
            }
            echo "</table>";
        }
        
        // Check what patterns we should look for
        echo "<h4>Vendor Name Patterns to Search:</h4>";
        echo "<ul>";
        echo "<li>Vendor: " . $user_id . "</li>";
        if ($vendor && $vendor->company_name) {
            echo "<li>Vendor: " . $vendor->company_name . "</li>";
        }
        echo "</ul>";
    }


    /**
     * Download SPK file for vendor
     */
    public function download_spk($pr_id)
    {
        // Check if user is logged in as vendor
        if ($this->session->userdata('role_id') != 5) {
            show_error('Unauthorized access', 403);
        }

        $user_id = $this->session->userdata('user_id');

        // Get vendor information for access verification
        $vendor = $this->db->get_where('vendor', ['user_id' => $user_id])->row();
        
        if (!$vendor) {
            show_error('Vendor data not found', 404);
        }

        // Check if this is a Work Order (starts with WO-)
        if (strpos($pr_id, 'WO-') === 0) {
            // This is a Work Order download
            $quotation_id = str_replace('WO-', '', $pr_id);
            
            // Get quotation data and verify vendor access
            $quotation = $this->db->get_where('vendor_quotation', [
                'id_quotation' => $quotation_id,
                'id_vendor' => $vendor->id_vendor
            ])->row();
            
            if (!$quotation || empty($quotation->work_order_file)) {
                show_error('Work Order not found or access denied', 404);
            }
            
            $file_path = FCPATH . 'uploads/work_orders/' . $quotation->work_order_file;
            $download_name = 'Work_Order_' . $quotation_id . '_' . $quotation->work_order_file;
            
        } else {
            // Traditional SPK download
            // Get PR data and check if vendor is the selected one
            $pr = $this->db->get_where('pengajuan_pembelian_non_investasi', 
                ['id_pengajuan_pembelian_non_investasi' => $pr_id])->row();

            if (!$pr) {
                show_error('Purchase Request not found', 404);
            }

            // Check if this vendor is selected in the PR notes and has SPK
            $catatan = $pr->catatan;
            $vendor_pattern = '/Vendor:\s*' . preg_quote($vendor->company_name ?? $user_id, '/') . '/i';
            $spk_pattern = '/SPK:\s*([^\s|]+)/i';
            
            // Also check alternative vendor name patterns
            $vendor_user_pattern = '/Vendor:\s*' . preg_quote($user_id, '/') . '/i';
            
            $vendor_found = preg_match($vendor_pattern, $catatan) || preg_match($vendor_user_pattern, $catatan);
            $spk_matches = [];
            $spk_found = preg_match($spk_pattern, $catatan, $spk_matches);

            if (!$vendor_found || !$spk_found) {
                show_error('SPK not found or access denied for this vendor', 404);
            }

            $spk_filename = trim($spk_matches[1]);
            $file_path = FCPATH . 'uploads/spk/' . $spk_filename;
            
            // Generate download filename
            $pr_number = $pr->pr_number ?: $pr_id;
            $download_name = 'SPK_' . $pr_number . '_' . $spk_filename;
        }

        // Check file exists
        if (!file_exists($file_path)) {
            show_error('File not found on server: ' . basename($file_path), 404);
        }

        // Download file
        $this->load->helper('download');
        force_download($download_name, file_get_contents($file_path));
    }

}

/* End of file Vendor.php */
/* Location: ./application/controllers/Vendor.php */