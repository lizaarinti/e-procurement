<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Keekonomian extends CI_Controller
{
    public $data = [];

    public function __construct()
    {
        parent::__construct();
        is_logged_in();
        $this->load->model('M_keekonomian', 'keekonomian');
        $this->load->model('App');
        $this->load->library('upload');
    }
    public function ajax_list()
    {
       
    }

    private function generate_id_keekonomian()
    {
        
    }

    public function insert()
    {
        
    }

    public function get_by_id($id_encrypted)
    {
    
    }

    public function update()
    {
    
    }

    public function delete()
    {
        
    }

    private function _validate()
    {
    
    }

    // untuk approval user
    public function approval()
    {
    
    }

    // TAMBAHKAN FUNGSI BARU INI:
    public function update_status()
    {
        
    }

}
