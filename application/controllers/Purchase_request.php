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
        $this->data['title'] = 'Purchase Request';
        $this->data['app']   = $this->App->aplikasi();

        // Tombol Create akan buka modal, bukan langsung redirect
        $this->data['TombolCreate'] = '
            <h4 class="page-title">
                <button type="button" class="btn btn-sm btn-primary waves-effect waves-light" data-toggle="modal" data-target="#modalPilihJenis">
                    <i class="fe-plus-square"></i> Tambah
                </button>

                <button type="button" class="btn btn-sm btn-primary waves-effect waves-light" onclick="reload_table()">
                    <i class="fe-refresh-cw"></i> Reload
                </button>
            </h4>';

        $this->data['create'] = 'Create PR';
        $this->data['delete'] = 'Delete PR';
        $this->data['m']      = 'Purchase Request';
        $this->data['ml']     = 'Pengajuan PR';

        $this->template->load('templates/master', 'pengaju/purchase_request/list_pr', $this->data);
    }

    public function create($jenis = null)
    {
        if (!$jenis || !in_array($jenis, ['investasi', 'non-investasi'])) {
            show_404();
        }

        $this->data['title'] = 'Form PR - ' . ucfirst($jenis);
        $this->data['jenis'] = $jenis;
        $this->data['app']   = $this->App->aplikasi();

        // Ganti strip ke underscore agar sesuai dengan nama file
        $view_name = 'form_' . str_replace('-', '_', $jenis);

        if ($this->input->is_ajax_request()) {
            $this->load->view('pengaju/purchase_request/' . $view_name, $this->data);
        } else {
            show_404();
        }
    }
}
