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

        // Get SPK data for this vendor from pengajuan_pembelian_non_investasi table
        // First, get vendor information
        $vendor = $this->db->get_where('vendor', ['user_id' => $user_id])->row();
        $vendor_user = $this->db->get_where('user', ['user_id' => $user_id])->row();
        
        $this->db->select('
            ppni.id_pengajuan_pembelian_non_investasi,
            ppni.pr_number,
            ppni.jenis_pengadaan,
            ppni.document_date,
            ppni.delivery_date,
            ppni.catatan,
            ppni.status,
            ppni.pemohon,
            ppni.jabatan_pemohon,
            ppni.recepient,
            ppni.location,
            ppni.address
        ');
        $this->db->from('pengajuan_pembelian_non_investasi ppni');
        
        // Cari semua record yang memiliki vendor dalam catatan, apapun statusnya
        $this->db->where('ppni.catatan IS NOT NULL');
        
        // Check if vendor name is mentioned in catatan
        if ($vendor && $vendor->company_name) {
            $this->db->like('ppni.catatan', $vendor->company_name);
        } elseif ($vendor && $vendor->contact_person) {
            $this->db->like('ppni.catatan', $vendor->contact_person);
        } elseif ($vendor_user && $vendor_user->nama) {
            $this->db->like('ppni.catatan', $vendor_user->nama);
        } else {
            // Fallback: search by user_id in catatan
            $this->db->like('ppni.catatan', $user_id);
        }
        
        $this->db->order_by('ppni.document_date', 'DESC');
        
        $spk_list = $this->db->get()->result();

        $data = [
            'title' => 'SPK - Surat Perintah Kerja',
            'm' => 'Vendor',
            'ml' => 'SPK',
            'spk_list' => $spk_list
        ];

        // Load the SPK content view into contents variable
        $data['contents'] = $this->load->view('vendor/spk/list_spk', $data, TRUE);
        
        $this->load->view('templates/vendor_master', $data);
    }

    /**
     * Download SPK file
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
        $vendor_user = $this->db->get_where('user', ['user_id' => $user_id])->row();

        // Get SPK data and verify vendor access
        $this->db->select('ppni.catatan, ppni.pr_number');
        $this->db->from('pengajuan_pembelian_non_investasi ppni');
        $this->db->where('ppni.id_pengajuan_pembelian_non_investasi', $pr_id);
        $this->db->where('ppni.catatan IS NOT NULL');
        
        // Use same logic as spk() method for vendor matching
        if ($vendor && $vendor->company_name) {
            $this->db->like('ppni.catatan', $vendor->company_name);
        } elseif ($vendor && $vendor->contact_person) {
            $this->db->like('ppni.catatan', $vendor->contact_person);
        } elseif ($vendor_user && $vendor_user->nama) {
            $this->db->like('ppni.catatan', $vendor_user->nama);
        } else {
            $this->db->like('ppni.catatan', $user_id);
        }
        
        $spk_data = $this->db->get()->row();

        if (!$spk_data) {
            show_error('SPK not found or access denied', 404);
        }

        // Extract SPK filename from catatan
        $catatan = $spk_data->catatan;
        preg_match('/SPK: ([^|]+)/', $catatan, $matches);
        
        if (!isset($matches[1])) {
            show_error('SPK file not found', 404);
        }

        $spk_filename = trim($matches[1]);
        $file_path = './uploads/spk/' . $spk_filename;

        if (!file_exists($file_path)) {
            show_error('SPK file not found on server', 404);
        }

        // Download file
        $this->load->helper('download');
        force_download($file_path, NULL);
    }

}

/* End of file Vendor.php */
/* Location: ./application/controllers/Vendor.php */