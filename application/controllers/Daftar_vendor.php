<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Daftar_vendor extends CI_Controller
{
    public $data = [];

    public function __construct()
    {
        parent::__construct();
        is_logged_in();
        $this->load->model('M_DaftarVendor');
        $this->load->model('App');
    }

    private function blocked()
    {
        $this->data['title'] = 'Page Is Blocked';
        $this->load->view('admin/auth/blocked', $this->data);
    }

    public function index()
    {
        $data['title']  = 'Daftar Vendor';
        $data['app']    = $this->App->aplikasi();
        $data['m']      = 'Master Vendor';
        $data['ml']     = 'Daftar Vendor';

        $this->template->load('templates/master', 'admin/daftar_vendor/list_daftar_vendor', $data);
    }
}
