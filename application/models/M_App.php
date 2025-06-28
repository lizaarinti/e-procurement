<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_App extends CI_Model
{
    var $table = 'user';

    public function __construct()
    {
        parent::__construct();
    }

    // FIXED: Support vendor tanpa relasi pegawai
    function data_login()
    {
        $id_application = $this->session->userdata('id_application');
        $role_id = $this->session->userdata('role_id');
        $id_pegawai = $this->session->userdata('id_pegawai'); // Bisa NULL untuk vendor
        $email = $this->session->userdata('email');

        // UNTUK VENDOR (role_id = 5) - TIDAK PERLU RELASI PEGAWAI
        if ($role_id == 5) {
            return $this->_get_vendor_login_data($id_application, $email);
        }

        // UNTUK INTERNAL STAFF (role_id 1-4) - PERLU RELASI PEGAWAI
        return $this->_get_internal_login_data($id_application, $role_id, $id_pegawai);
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

            pegawai_penempatan.id_unit_usaha,
            
            # TAMBAHAN: Alias untuk compatibility dengan dashboard
            COALESCE(pegawai.nama, user.nama) as nama,
            COALESCE(pegawai.image, user.image, "default-avatar.png") as image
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
        $id_application = $this->session->userdata('id_application');
        $role_id = $this->session->userdata('role_id');
        $id_pegawai = $this->session->userdata('id_pegawai');
        $email = $this->session->userdata('email');
        $user_id = $this->session->userdata('user_id'); // PENTING: tambahkan ini

        // DEBUGGING: Log session data untuk vendor
        if ($role_id == 5) {
            log_message('info', 'VENDOR DEBUG - Session data: ' . json_encode([
                'user_id' => $user_id,
                'email' => $email,
                'role_id' => $role_id,
                'id_application' => $id_application
            ]));
        }

        // UNTUK VENDOR (role_id = 5)
        if ($role_id == 5) {
            $result = $this->_get_vendor_login_data($id_application, $user_id, $email);

            // DEBUGGING: Log query result
            log_message('info', 'VENDOR DEBUG - Query result: ' . json_encode($result));

            // FALLBACK jika masih null atau empty
            if (!$result || empty($result)) {
                log_message('error', 'VENDOR DEBUG - No data found, using fallback');

                return array(
                    'nm_application' => 'E-Procurement System',
                    'nm_perusahaan' => 'Vendor Portal',
                    'nama' => $this->session->userdata('nama') ?: 'Vendor User',
                    'image' => 'default-avatar.png',
                    'email' => $email ?: 'vendor@system.com',
                    'logo' => 'default-logo.png',
                    'favicon' => 'favicon.ico',
                    'nm_unit_level' => 'Vendor',
                    'role_id' => 5,
                    'role' => 'Vendor',
                    // Tambahkan semua field yang dibutuhkan template
                    'alamat' => '',
                    'website' => '',
                    'kel' => '',
                    'kec' => '',
                    'kab_kota' => '',
                    'prov' => ''
                );
            }

            return $result;
        }

        // UNTUK INTERNAL STAFF (role_id 1-4)
        return $this->_get_internal_login_data($id_application, $role_id, $id_pegawai);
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