<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Purchase_request extends CI_Controller
{
    public $data = [];

    public function __construct()
    {
        parent::__construct();
        is_logged_in();
        $this->load->model('M_purchase_request');
        $this->load->model('App');
    }

    public function index()
    {
        $this->data['title']   = 'Purchase Request';
        $this->data['app']     = $this->App->aplikasi();
        $this->data['create']  = 'Create PR';
        $this->data['delete']  = 'Delete PR';
        $this->data['m']       = 'Purchase Request';
        $this->data['ml']      = 'Pengajuan PR';

        // $this->data['purchase_requests'] = $this->M_purchase_request->get_all();

        $this->template->load('templates/master', 'pengaju/purchase_request/list_pr', $this->data);
    }

    public function create()
    {
        $this->data['app']   = $this->App->aplikasi();
        $this->data['m']     = 'Purchase Request';

        // Tangkap kategori dari URL query
        $kategori = $this->input->get('kategori');

        if ($kategori == 'investasi') {
            $this->data['title'] = 'Tambah Purchase Request - Investasi';
            $this->data['ml']    = 'Form Investasi';
            $this->template->load('templates/master', 'pengaju/purchase_request/form_investasi', $this->data);
        } elseif ($kategori == 'non-investasi') {
            $this->data['title'] = 'Tambah Purchase Request - Non-Investasi';
            $this->data['ml']    = 'Form Non-Investasi';
            $this->template->load('templates/master', 'pengaju/purchase_request/form_non_investasi', $this->data);
        } else {
            // Jika kategori belum dipilih, tampilkan halaman pilih kategori
            $this->data['title'] = 'Pilih Kategori PR';
            $this->data['ml']    = 'Tambah Form';
            $this->template->load('templates/master', 'pengaju/purchase_request/tambah_pr', $this->data);
        }
    }
}
