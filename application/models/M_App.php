<?php
defined('BASEPATH') OR exit('No direct script access allowed');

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
    private function _get_vendor_login_data($id_application, $email)
    {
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
            
            # TAMBAHAN: Default values untuk field yang diharapkan dashboard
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
            'user.email' => $email,
            'user.role_id' => 5
        ));

        $this->db->join('_application', '_application.id_application = user.id_application', 'left');
        $this->db->join('_user_role', '_user_role.id = user.role_id', 'left');
        $this->db->join('vendor', 'vendor.user_id = user.user_id', 'left');

        $query = $this->db->get($this->table);
        return $query->row_array();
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
            
            # TAMBAHAN: Default values untuk compatibility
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
        $role_id        = $this->session->userdata('role_id');   
        $id_pegawai     = $this->session->userdata('id_pegawai');   
        $email          = $this->session->userdata('email');   
        
        // PERBAIKAN: Gunakan data_login() yang sudah ada dan lengkap
        return $this->data_login();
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