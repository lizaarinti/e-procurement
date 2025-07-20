<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_App extends CI_Model
{
    var $table = 'user';

    private static $cached_aplikasi = null;

    public function __construct()
    {
        parent::__construct();
    }

    // FIXED: Support vendor tanpa relasi pegawai
    function data_login()
    {
        $id_application = $this->session->userdata('id_application');
        $role_id = $this->session->userdata('role_id');
        $id_pegawai = $this->session->userdata('id_pegawai');
        $email = $this->session->userdata('email');

        // UNTUK VENDOR (role_id = 5) - TIDAK PERLU RELASI PEGAWAI
        if ($role_id == 5) {
            return $this->_get_vendor_login_data($id_application, $email);
        }

        // UNTUK SEMUA INTERNAL STAFF (role_id 1,3,4,6,7) - PERLU RELASI PEGAWAI
        // 1=Admin, 3=Pengaju, 4=CPI, 6=Direktur, 7=VP
        if (in_array($role_id, [1, 3, 4, 6, 7])) {
            return $this->_get_internal_login_data($id_application, $role_id, $id_pegawai);
        }

        // FALLBACK untuk role tidak dikenali
        log_message('error', 'Unknown role_id: ' . $role_id);
        return null;
    }


    /**
     * Get login data untuk vendor (tanpa relasi pegawai)
     */
    // Method _get_vendor_login_data() - PERBAIKI QUERY dan ADD FALLBACK
    private function _get_vendor_login_data($id_application, $user_id, $email)
    {
        // STEP 1: Main query dengan JOIN
        $this->db->select('
        _application.nm_application,
        _application.nm_perusahaan,
        _application.alamat,
        _application.kel,
        _application.kec,
        _application.kab_kota,
        _application.prov,
        _application.email as app_email,
        _application.website,
        _application.logo,
        _application.favicon,

        user.user_id,
        user.nama as nama_user,
        user.email as email_user,
        user.image as image_user,
        user.is_active as is_active_user,
        user.date_created as date_created_user,

        _user_role.role,
        _user_role.id as role_id,

        vendor.id_vendor,
        vendor.company_name,
        vendor.contact_person,
        vendor.phone,
        vendor.address as vendor_address,
        vendor.registration_status,
        
        # MAPPING untuk compatibility - JANGAN OVERRIDE IMAGE KOSONG
        COALESCE(vendor.company_name, user.nama) as nama,
        vendor.contact_person as nik,
        COALESCE(vendor.company_name, user.nama) as nama_panggilan,
        user.image as image,
        "Vendor" as nm_unit_level,
        "External" as nm_unit_kerja_sub,  
        "Vendor Portal" as nm_unit_usaha,
        "External Partners" as nm_unit_organisasi,
        "External" as nm_unit_kerja,
        "External" as nm_unit_bisnis,
        "" as id_unit_usaha,
        "" as id_unit_level,
        "" as id_unit_kerja,
        "" as id_unit_kerja_sub,
        "" as id_unit_organisasi,
        "" as id_unit_bisnis
    ');

        // WHERE clause
        $this->db->where('user.user_id', $user_id);
        $this->db->where('user.role_id', 5);

        // JOIN sequence
        $this->db->join('_user_role', '_user_role.id = user.role_id', 'left');
        $this->db->join('vendor', 'vendor.user_id = user.user_id', 'left');
        $this->db->join('_application', '_application.id_application = user.id_application', 'left');

        $query = $this->db->get($this->table);
        $result = $query->row_array();

        log_message('info', 'VENDOR DEBUG - Fixed query executed: ' . $this->db->last_query());

        // Jika query berhasil dan ada data vendor
        if ($result && !empty($result['id_vendor'])) {
            log_message('info', 'VENDOR DEBUG - JOIN query SUCCESS: ' . json_encode($result));
            return $result;
        }

        // STEP 2: Direct vendor query jika JOIN gagal
        log_message('info', 'VENDOR DEBUG - JOIN failed, trying direct vendor query');

        $this->db->select('
        user.user_id,
        user.nama,
        user.email,
        user.image,  # BIARKAN KOSONG JIKA MEMANG KOSONG
        _user_role.role,
        _user_role.id as role_id,
        vendor.id_vendor,
        vendor.company_name,
        vendor.contact_person,
        vendor.phone,
        vendor.address,
        vendor.registration_status
    ');
        $this->db->from('user');
        $this->db->join('_user_role', '_user_role.id = user.role_id', 'left');
        $this->db->join('vendor', 'vendor.user_id = user.user_id', 'inner');
        $this->db->where('user.user_id', $user_id);
        $this->db->where('user.role_id', 5);

        $vendor_query = $this->db->get();
        $vendor_result = $vendor_query->row_array();

        log_message('info', 'VENDOR DEBUG - Direct vendor result: ' . json_encode($vendor_result));

        if ($vendor_result) {
            // Merge dengan default application data - TANPA OVERRIDE IMAGE
            $default_app = array(
                'nm_application' => 'E-Procurement System',
                'nm_perusahaan' => 'Vendor Portal',
                'alamat' => '',
                'email' => $vendor_result['email'],
                'website' => '',
                'logo' => 'default-logo.png',
                'favicon' => 'favicon.ico',
                'nama' => $vendor_result['company_name'] ?: $vendor_result['nama'],
                'image' => $vendor_result['image'], # TETAP GUNAKAN DARI USER - BISA KOSONG
                'nm_unit_level' => 'Vendor',
                'nm_unit_usaha' => 'External',
                'role_id' => 5,
                'role' => 'Vendor',
                'kel' => '',
                'kec' => '',
                'kab_kota' => '',
                'prov' => '',
                'id_vendor' => $vendor_result['id_vendor'],
                'company_name' => $vendor_result['company_name'],
                'registration_status' => $vendor_result['registration_status']
            );

            return $default_app;
        }

        // STEP 3: Basic user fallback - TETAP BIARKAN IMAGE KOSONG
        log_message('error', 'VENDOR DEBUG - All queries failed, using basic fallback');

        $this->db->select('user.user_id, user.nama, user.email, user.image, _user_role.role, _user_role.id as role_id');
        $this->db->where('user.user_id', $user_id);
        $this->db->where('user.role_id', 5);
        $this->db->join('_user_role', '_user_role.id = user.role_id', 'left');

        $basic_user = $this->db->get($this->table)->row_array();

        if ($basic_user) {
            // Merge dengan default - JANGAN OVERRIDE IMAGE KOSONG
            $default_app = array(
                'nm_application' => 'E-Procurement System',
                'nm_perusahaan' => 'Vendor Portal',
                'alamat' => '',
                'email' => $basic_user['email'],
                'website' => '',
                'logo' => 'default-logo.png',
                'favicon' => 'favicon.ico',
                'nama' => $basic_user['nama'],
                'image' => $basic_user['image'], # BIARKAN KOSONG SEPERTI SEMULA
                'nm_unit_level' => 'Vendor',
                'nm_unit_usaha' => 'External',
                'role_id' => 5,
                'role' => 'Vendor',
                'kel' => '',
                'kec' => '',
                'kab_kota' => '',
                'prov' => ''
            );

            return $default_app;
        }

        return null;
    }
    /**
     * Get login data untuk internal staff (dengan relasi pegawai)
     */
    private function _get_internal_login_data($id_application, $role_id, $id_pegawai)
    {
        // JIKA ID_PEGAWAI NULL - return fallback immediately
        if (!$id_pegawai) {
            log_message('error', 'INTERNAL DEBUG - id_pegawai is null for role: ' . $role_id);
            return $this->_get_internal_fallback($role_id, $this->session->userdata('user_id'), $this->session->userdata('email'), $id_pegawai);
        }

        // COBA QUERY STEP BY STEP UNTUK DEBUGGING

        // 1. Cek user basic data dulu
        $user_check = $this->db->select('user_id, nama, email, image, id_pegawai')
            ->where('role_id', $role_id)
            ->where('id_pegawai', $id_pegawai)
            ->get('user')
            ->row_array();

        if (!$user_check) {
            log_message('error', 'INTERNAL DEBUG - User not found for role ' . $role_id . ', id_pegawai ' . $id_pegawai);
            return null;
        }

        log_message('info', 'INTERNAL DEBUG - User found: ' . json_encode($user_check));

        // 2. Cek pegawai data
        $pegawai_check = $this->db->select('id_pegawai, nama, nik, image')
            ->where('id_pegawai', $id_pegawai)
            ->get('pegawai')
            ->row_array();

        log_message('info', 'INTERNAL DEBUG - Pegawai data: ' . json_encode($pegawai_check));
        
        // 2.1. If pegawai doesn't exist, use fallback immediately
        if (!$pegawai_check) {
            log_message('info', 'INTERNAL DEBUG - Pegawai not found for id_pegawai: ' . $id_pegawai . ', using fallback');
            return $this->_get_internal_fallback($role_id, $this->session->userdata('user_id'), $this->session->userdata('email'), $id_pegawai);
        }

        // 3. Query FULL dengan minimal JOIN untuk reduce error
        $this->db->select('
        user.user_id,
        user.nama as nama_user,
        user.email as email_user,
        user.image as image_user,

        _user_role.role,
        _user_role.id as role_id,

        pegawai.nama,
        pegawai.nik,
        pegawai.image,

        _application.nm_application,
        _application.nm_perusahaan,
        _application.alamat,
        _application.email,
        _application.logo,
        _application.favicon
    ');

        $this->db->where('user.role_id', $role_id);
        $this->db->where('user.id_pegawai', $id_pegawai);

        if ($id_application) {
            $this->db->where('user.id_application', $id_application);
        }

        // MINIMAL JOINS - reduce complexity
        $this->db->join('_user_role', '_user_role.id = user.role_id', 'left');
        $this->db->join('pegawai', 'pegawai.id_pegawai = user.id_pegawai', 'left');
        $this->db->join('_application', '_application.id_application = user.id_application', 'left');

        $query = $this->db->get($this->table);
        $result = $query->row_array();

        log_message('info', 'INTERNAL DEBUG - Minimal query executed: ' . $this->db->last_query());
        log_message('info', 'INTERNAL DEBUG - Minimal query result: ' . json_encode($result));

        // Jika berhasil, tambahkan default values
        if ($result) {
            $result['kel'] = '';
            $result['kec'] = '';
            $result['kab_kota'] = '';
            $result['prov'] = '';
            $result['website'] = $result['website'] ?? '';
            $result['nm_unit_level'] = $result['role'] ?? 'Staff';
            $result['nm_unit_usaha'] = 'Internal';
            $result['nm_unit_kerja'] = '';
            $result['nm_unit_kerja_sub'] = '';
            $result['id_unit_usaha'] = '';
            $result['id_unit_level'] = '';
            $result['id_unit_kerja'] = '';
            $result['id_unit_kerja_sub'] = '';
        }

        return $result;
    }

    // ORIGINAL user() function dengan fix untuk vendor
    function user($id_application, $role_id, $id_pegawai)
    {
        // UNTUK VENDOR (role_id = 5)
        if ($role_id == 5) {
            // Ambil data berdasarkan user_id dari session
            $user_id = $this->session->userdata('user_id');
            return $this->_get_vendor_user_data($id_application, $user_id);
        }

        // UNTUK INTERNAL STAFF (role_id 1-4)
        return $this->_get_internal_user_data($id_application, $role_id, $id_pegawai);
    }

    private function _get_vendor_user_data($id_application, $user_id)
    {
        $this->db->select('
            _application.nm_application,
            _application.nm_perusahaan,
            _application.alamat,
            _application.kel,
            _application.kec,
            _application.kab_kota,
            _application.prov,
            _application.email,
            _application.website,
            _application.logo,
            _application.favicon,

            user.user_id,
            user.nama as nama_user,
            user.email as email_user,
            user.image as image_user,
            user.is_active as is_active_user,
            user.date_created as date_created_user,

            _user_role.role,
            _user_role.id as role_id,

            vendor.id_vendor,
            vendor.company_name,
            vendor.contact_person,
            vendor.phone,
            vendor.address,
            vendor.registration_status,
            
            vendor.company_name as nama,
            vendor.contact_person as nik,
            vendor.company_name as nama_panggilan,
            "Vendor" as nm_unit_level,
            "External" as nm_unit_kerja_sub,  
            "Vendor Portal" as nm_unit_usaha,
            "External Partners" as nm_unit_organisasi,
            "External" as nm_unit_kerja,
            "External" as nm_unit_bisnis,
            "" as id_unit_usaha,
            "" as id_unit_level,
            "" as id_unit_kerja,
            "" as id_unit_kerja_sub,
            "" as id_unit_organisasi,
            "" as id_unit_bisnis,
            vendor.contact_person as image
        ');

        $this->db->where(array(
            '_application.id_application' => $id_application,
            'user.user_id' => $user_id,
            'user.role_id' => 5
        ));

        $this->db->join('_application', '_application.id_application = user.id_application', 'left');
        $this->db->join('_user_role', '_user_role.id = user.role_id', 'left');
        $this->db->join('vendor', 'vendor.user_id = user.user_id', 'left');

        $query = $this->db->get($this->table);
        return $query->row_array();
    }

    private function _get_internal_user_data($id_application, $role_id, $id_pegawai)
    {
        $this->db->select('
            _application.nm_application,
            _application.nm_perusahaan,
            _application.alamat,
            _application.kel,
            _application.kec,
            _application.kab_kota,
            _application.prov,
            _application.email,
            _application.website,
            _application.logo,
            _application.favicon,

            pegawai.id_pegawai,
            pegawai.nik,
            pegawai.nama,
            pegawai.image as image_pegawai,

            user.user_id,
            user.nama as nama_user,
            user.email as email_user,
            user.image as image_user,
            user.is_active as is_active_user,
            user.date_created as date_created_user,

            _user_role.role,
            _user_role.id as role_id,

            unit_level.nm_unit_level,
            unit_level.id_unit_level,

            unit_bisnis.nm_unit_bisnis,
            unit_bisnis.id_unit_bisnis,

            unit_usaha.nm_unit_usaha,
            unit_usaha.id_unit_usaha,

            unit_organisasi.nm_unit_organisasi,
            unit_organisasi.id_unit_organisasi,

            unit_kerja.nm_unit_kerja,
            unit_kerja.id_unit_kerja,

            unit_kerja_sub.nm_unit_kerja_sub,
            unit_kerja_sub.id_unit_kerja_sub,

            pegawai_penempatan.id_unit_usaha
        ');

        $this->db->where(array(
            '_application.id_application' => $id_application,
            '_user_role.id' => $role_id,
            'pegawai.id_pegawai' => $id_pegawai,
        ));

        $this->db->join('_application', '_application.id_application = user.id_application', 'left');
        $this->db->join('_user_role', '_user_role.id = user.role_id', 'left');
        $this->db->join('pegawai', 'pegawai.id_pegawai = user.id_pegawai', 'left');
        $this->db->join('pegawai_penempatan', 'pegawai_penempatan.id_pegawai = pegawai.id_pegawai', 'left');
        $this->db->join('pegawai_izin', 'pegawai_izin.id_pegawai = pegawai.id_pegawai', 'left');
        $this->db->join('pegawai_cuti', 'pegawai_cuti.id_pegawai = pegawai.id_pegawai', 'left');
        $this->db->join('jenis_izin_list', 'jenis_izin_list.id_jenis_izin = pegawai_izin.id_jenis_izin', 'left');

        $this->db->join('unit_level', 'unit_level.id_unit_level = pegawai_penempatan.id_unit_level', 'left');
        $this->db->join('unit_bisnis', 'unit_bisnis.id_unit_bisnis = pegawai_penempatan.id_unit_bisnis', 'left');
        $this->db->join('unit_usaha', 'unit_usaha.id_unit_usaha = pegawai_penempatan.id_unit_usaha', 'left');
        $this->db->join('unit_organisasi', 'unit_organisasi.id_unit_organisasi = pegawai_penempatan.id_unit_organisasi', 'left');
        $this->db->join('unit_kerja', 'unit_kerja.id_unit_kerja = pegawai_penempatan.id_unit_kerja', 'left');
        $this->db->join('unit_kerja_sub', 'unit_kerja_sub.id_unit_kerja_sub = pegawai_penempatan.id_unit_kerja_sub', 'left');

        $query = $this->db->get($this->table);
        return $query->row_array();
    }

    // ORIGINAL aplikasi() function yang lama - DIGANTI DENGAN VERSI BARU
    function aplikasi()
    {
        // Cache untuk menghindari query berulang
        if (self::$cached_aplikasi !== null) {
            return self::$cached_aplikasi;
        }

        $id_application = $this->session->userdata('id_application');
        $role_id = $this->session->userdata('role_id');
        $id_pegawai = $this->session->userdata('id_pegawai');
        $email = $this->session->userdata('email');
        $user_id = $this->session->userdata('user_id');

        // DEBUGGING untuk semua role
        log_message('info', 'APLIKASI DEBUG - Session data: ' . json_encode([
            'user_id' => $user_id,
            'email' => $email,
            'role_id' => $role_id,
            'id_pegawai' => $id_pegawai,
            'id_application' => $id_application
        ]));

        // UNTUK VENDOR (role_id = 5)
        if ($role_id == 5) {
            $result = $this->_get_vendor_login_data($id_application, $user_id, $email);

            if (!$result || empty($result)) {
                log_message('error', 'VENDOR DEBUG - Using fallback data');
                $result = $this->_get_vendor_fallback($email, $user_id);
            }

            self::$cached_aplikasi = $result;
            return $result;
        }

        // UNTUK SEMUA INTERNAL STAFF (1,3,4,6,7)
        if (in_array($role_id, [1, 3, 4, 6, 7])) {
            try {
                $result = $this->_get_internal_login_data($id_application, $role_id, $id_pegawai);

                log_message('info', 'INTERNAL DEBUG - Role ' . $role_id . ' query result: ' . json_encode($result));

                // JIKA RESULT NULL UNTUK INTERNAL STAFF
                if (!$result || empty($result)) {
                    log_message('error', 'INTERNAL DEBUG - Query failed for role ' . $role_id . ', using fallback');
                    $result = $this->_get_internal_fallback($role_id, $user_id, $email, $id_pegawai);
                }
            } catch (Exception $e) {
                log_message('error', 'APLIKASI DEBUG - Exception for role ' . $role_id . ': ' . $e->getMessage());
                $result = $this->_get_internal_fallback($role_id, $user_id, $email, $id_pegawai);
            }

            self::$cached_aplikasi = $result;
            return $result;
        }

        // UNTUK ROLE YANG TIDAK DIKENALI
        log_message('error', 'APLIKASI DEBUG - Unknown role_id: ' . $role_id);
        $result = $this->_get_universal_fallback($role_id, $user_id, $email);

        self::$cached_aplikasi = $result;
        return $result;
    }

    // METHOD BARU: Fallback untuk vendor
    // private function _get_vendor_fallback($email, $user_id)
    // {
    //     return array(
    //         'nm_application' => 'E-Procurement System',
    //         'nm_perusahaan' => 'Vendor Portal',
    //         'nama' => $this->session->userdata('nama') ?: 'Vendor User',
    //         'image' => '',
    //         'email' => $email ?: 'vendor@system.com',
    //         'logo' => 'default-logo.png',
    //         'favicon' => 'favicon.ico',
    //         'nm_unit_level' => 'Vendor',
    //         'role_id' => 5,
    //         'role' => 'Vendor',
    //         'alamat' => '',
    //         'website' => '',
    //         'kel' => '',
    //         'kec' => '',
    //         'kab_kota' => '',
    //         'prov' => '',
    //         'nm_unit_usaha' => 'External',
    //         'nm_unit_kerja' => '',
    //         'nm_unit_kerja_sub' => '',
    //         'id_unit_usaha' => '',
    //         'id_unit_level' => '',
    //         'id_unit_kerja' => '',
    //         'id_unit_kerja_sub' => ''
    //     );
    // }

    private function _get_vendor_fallback($email, $user_id)
    {
        return array(
            'nm_application' => 'E-Procurement System',
            'nm_perusahaan' => 'Vendor Portal',
            'nama' => $this->session->userdata('nama') ?: 'Vendor User',
            'image' => '',
            'email' => $email ?: 'vendor@system.com',
            'logo' => 'default-logo.png',
            'favicon' => 'favicon.ico',
            'nm_unit_level' => 'Vendor',
            'role_id' => 5,
            'role' => 'Vendor',
            'alamat' => '',
            'website' => '',
            'kel' => '',
            'kec' => '',
            'kab_kota' => '',
            'prov' => '',
            'nm_unit_usaha' => 'External',
            'nm_unit_kerja' => '',
            'nm_unit_kerja_sub' => '',
            'id_unit_usaha' => '',
            'id_unit_level' => '',
            'id_unit_kerja' => '',
            'id_unit_kerja_sub' => ''
        );
    }

    // METHOD BARU: Fallback untuk internal staff
    private function _get_internal_fallback($role_id, $user_id, $email, $id_pegawai)
    {
        // AMBIL BASIC USER DATA
        $basic_user = $this->db->select('user_id, nama, email, image')
            ->where('user_id', $user_id)
            ->get('user')
            ->row_array();

        // GET ROLE NAME
        $role_names = [
            1 => 'Admin',
            3 => 'Pengaju',
            4 => 'CPI',
            6 => 'Direktur',
            7 => 'VP'
        ];

        $role_name = $role_names[$role_id] ?? 'Staff';

        // AMBIL BASIC PEGAWAI DATA JIKA ADA
        $pegawai_data = null;
        if ($id_pegawai) {
            $pegawai_data = $this->db->select('nama, nik, image')
                ->where('id_pegawai', $id_pegawai)
                ->get('pegawai')
                ->row_array();
        }

        return array(
            'nm_application' => 'E-Procurement System',
            'nm_perusahaan' => 'Internal System',
            'alamat' => '',
            'email' => $basic_user['email'] ?? $email,
            'website' => '',
            'logo' => 'default-logo.png',
            'favicon' => 'favicon.ico',
            'nama' => $pegawai_data['nama'] ?? $basic_user['nama'] ?? $role_name . ' User',
            'image' => $pegawai_data['image'] ?? $basic_user['image'] ?? '',
            'nik' => $pegawai_data['nik'] ?? '',
            'nama_panggilan' => $pegawai_data['nama'] ?? $basic_user['nama'] ?? '',
            'nm_unit_level' => $role_name,
            'nm_unit_usaha' => 'Internal',
            'nm_unit_kerja' => $role_name,
            'nm_unit_kerja_sub' => '',
            'nm_unit_bisnis' => '',
            'nm_unit_organisasi' => '',
            'role_id' => $role_id,
            'role' => $role_name,
            'kel' => '',
            'kec' => '',
            'kab_kota' => '',
            'prov' => '',
            'id_unit_usaha' => '',
            'id_unit_level' => '',
            'id_unit_kerja' => '',
            'id_unit_kerja_sub' => '',
            'id_unit_bisnis' => '',
            'id_unit_organisasi' => ''
        );
    }

    // METHOD BARU: Universal fallback untuk role tidak dikenal
    private function _get_universal_fallback($role_id, $user_id, $email)
    {
        $basic_user = $this->db->select('user_id, nama, email, image')
            ->where('user_id', $user_id)
            ->get('user')
            ->row_array();

        return array(
            'nm_application' => 'E-Procurement System',
            'nm_perusahaan' => 'System',
            'alamat' => '',
            'email' => $basic_user['email'] ?? $email ?? 'user@system.com',
            'website' => '',
            'logo' => 'default-logo.png',
            'favicon' => 'favicon.ico',
            'nama' => $basic_user['nama'] ?? 'System User',
            'image' => $basic_user['image'] ?? '',
            'nm_unit_level' => 'System',
            'nm_unit_usaha' => 'System',
            'role_id' => $role_id,
            'role' => 'User',
            'kel' => '',
            'kec' => '',
            'kab_kota' => '',
            'prov' => '',
            'nm_unit_kerja' => '',
            'nm_unit_kerja_sub' => '',
            'id_unit_usaha' => '',
            'id_unit_level' => '',
            'id_unit_kerja' => '',
            'id_unit_kerja_sub' => ''
        );
    }



    // TAMBAHAN: Function untuk debug session vendor
    function debug_vendor_session()
    {
        return [
            'user_id' => $this->session->userdata('user_id'),
            'email' => $this->session->userdata('email'),
            'role_id' => $this->session->userdata('role_id'),
            'id_application' => $this->session->userdata('id_application'),
            'id_pegawai' => $this->session->userdata('id_pegawai')
        ];
    }
}

/* End of file M_App.php */
/* Location: ./application/models/M_App.php */