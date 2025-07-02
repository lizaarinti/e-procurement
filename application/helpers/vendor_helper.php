<?php
// File: application/helpers/vendor_helper.php
// Buat file ini untuk helper functions terkait vendor

if (!function_exists('is_vendor')) {
    /**
     * Check if current user is vendor
     */
    function is_vendor()
    {
        $CI =& get_instance();
        return ($CI->session->userdata('role_id') == 5);
    }
}

if (!function_exists('vendor_access_denied')) {
    /**
     * Redirect vendor to their dashboard if they try to access admin pages
     */
    function vendor_access_denied()
    {
        $CI =& get_instance();
        if (is_vendor()) {
            redirect('vendors/dashboard');
            return true;
        }
        return false;
    }
}

if (!function_exists('safe_get_unit_data')) {
    /**
     * Safely get unit data - returns empty array for vendors
     */
    function safe_get_unit_data($model_method)
    {
        $CI =& get_instance();
        
        if (is_vendor()) {
            return array();
        }
        
        try {
            return $CI->$model_method();
        } catch (Exception $e) {
            log_message('error', "Error in safe_get_unit_data: " . $e->getMessage());
            return array();
        }
    }
}

if (!function_exists('get_user_app_data')) {
    /**
     * Get application data yang aman untuk semua jenis user
     */
    function get_user_app_data()
    {
        $CI =& get_instance();
        
        try {
            $app_data = $CI->App->aplikasi();
            
            // Jika vendor, tambahkan default values untuk field yang tidak ada
            if (is_vendor()) {
                $defaults = [
                    'id_unit_usaha' => '',
                    'nm_unit_usaha' => '',
                    'id_unit_level' => '',
                    'nm_unit_level' => '',
                    'id_unit_kerja' => '',
                    'nm_unit_kerja' => '',
                    'id_unit_kerja_sub' => '',
                    'nm_unit_kerja_sub' => ''
                ];
                
                $app_data = array_merge($defaults, $app_data ?: array());
            }
            
            return $app_data;
            
        } catch (Exception $e) {
            log_message('error', "Error in get_user_app_data: " . $e->getMessage());
            return array();
        }
    }
}

/* End of file vendor_helper.php */
/* Location: ./application/helpers/vendor_helper.php */