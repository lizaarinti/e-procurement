<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Purchase_request extends CI_Controller
{
    public $data = [];

    public function __construct()
    {
        parent::__construct();
        is_logged_in();
        $this->load->model('M_pengajuan_pembelian_non_investasi', 'purchase_request');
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

    public function ajax_list()
    {
        $list = $this->purchase_request->get_datatables();
        $data = array();
        $no = $_POST['start'];
        foreach ($list as $purchase_request) {
            $no++;
            $row = array();

            $row[] = $no;

            // if ($this->App->aplikasi()['role_id']==1) {
            //     if (((empty($purchase_request->qr_code) && empty($purchase_request->barcode)) OR empty($purchase_request->qr_code)) OR empty($purchase_request->bar_code)) {
            //         $row[] = '<a href="javascript:void(0)" title="Code" class="btn-xs btn-primary waves-effect waves-light" onclick="codeimage(' . "'" . encrypt_url($purchase_request->id_pengajuan_pembelian_non_investasi) . "'" . ')"><i class="fas fa-edit"> </i> Code Image </a>';
            //     } else {
            //         $row[] = '<img src="'.base_url().$purchase_request->qr_code.'" class="img-thumbnail" alt="qr_code"><br><img src="'.base_url().$purchase_request->bar_code.'" class="img-thumbnail" alt="barcode">';
            //     }
            // }

            if ($this->App->aplikasi()['role_id'] == 1) {

                $row[] =
                    '<a href="javascript:void(0)" title="Update" class="btn-xs btn-primary waves-effect waves-light" onclick="update(' . "'" . encrypt_url($purchase_request->id_pengajuan_pembelian_non_investasi) . "'" . ')"><i class="fas fa-edit"> </i> Update </a>

                <a href="javascript:void(0)" title="Hapus" class="btn-xs btn-danger waves-effect waves-light" onclick="deletedata(' . "'" . encrypt_url($purchase_request->id_pengajuan_pembelian_non_investasi) . "'" . ')"><i class="fas fa-trash"></i> Delete </a>';
            }

            if ($this->App->aplikasi()['role_id'] == 2) {

                $row[] =
                    '<a href="javascript:void(0)" title="Update" class="btn-xs btn-primary waves-effect waves-light" onclick="update(' . "'" . encrypt_url($purchase_request->id_pengajuan_pembelian_non_investasi) . "'" . ')"><i class="fas fa-edit"> </i> Update </a>

                <a href="javascript:void(0)" title="Hapus" class="btn-xs btn-danger waves-effect waves-light" onclick="deletedata(' . "'" . encrypt_url($purchase_request->id_pengajuan_pembelian_non_investasi) . "'" . ')"><i class="fas fa-trash"></i> Delete </a>';
            }

            // if ($purchase_request->status_aktif == 1) {
            //     $purchase_request->status_aktif = '<a href="javascript:void(0)" title="Non AKtif Pegawai" class="btn-xs btn-success waves-effect waves-light" onclick="nonaktif_pegawai(' . "'" . encrypt_url($purchase_request->id_pengajuan_pembelian_non_investasi) . "'" . ')"><i class="fas fa-check"></i> Aktif </a>';
            // } else {

            //     $purchase_request->status_aktif = '<a href="javascript:void(0)" title="Tidak Aktif" class="btn-xs btn-danger waves-effect waves-light" onclick="active(' . "'" . encrypt_url($purchase_request->id_pengajuan_pembelian_non_investasi) . "'" . ')"><i class="fe-x"></i> TIdak Aktif </a>';
            // }

            // $row[] = $purchase_request->status_aktif;

            $row[] = '<a href="' . base_url() . 'pegawai/detail/' . encrypt_url($purchase_request->id_pengajuan_pembelian_non_investasi) . '" title="Detail Pegawai" class="btn-xs btn-info waves-effect waves-light"><i class="fas fa-users"></i> Detail </a>';

            $row[] = $purchase_request->location;
            $row[] = $purchase_request->address;
            $row[] = $purchase_request->delivery_date;
            $row[] = $purchase_request->order;
            $row[] = $purchase_request->pr_number;
            $row[] = $purchase_request->document_date;
            $row[] = $purchase_request->recepient;
            $row[] = $purchase_request->requisitioner;
            $row[] = $purchase_request->pemohon;
            $row[] = $purchase_request->jabatan_pemohon;
            $row[] = $purchase_request->penyetuju;
            $row[] = $purchase_request->jabatan_penyetuju;
            $row[] = $purchase_request->opsional;


            $data[] = $row;
        }


        $output = array(
            "draw"              => $_POST['draw'],
            "recordsTotal"      => $this->purchase_request->count_all(),
            "recordsFiltered"   => $this->purchase_request->count_filtered(),
            "data"              => $data,
        );

        echo json_encode($output);
    }

    private function generate_id_pengajuan_pembelian_non_investasi()
    {
        $ci         = get_instance();
        $query      = "SELECT MAX(CAST((substr(id_pengajuan_pembelian_non_investasi,4)) as unsigned)) as maxKode from pengajuan_pembelian_non_investasi";
        $data       = $ci->db->query($query)->row();
        $kode       = $data->maxKode;
        $kodeBaru   = $kode + 1;
        $id         = 'BK_' . $kodeBaru;
        return $id;
    }

    public function insert()
    {
        $post = $this->input->post();

        $id_pengajuan = $this->generate_id_pengajuan_pembelian_non_investasi();

        $data  = array(
            'id_pengajuan_pembelian_non_investasi' => $id_pengajuan,
            'pr_number'        => $id_pengajuan,
            'document_date'    => str_replace("'", "", $this->input->post('document_date')),
            'delivery_date'    => str_replace("'", "", $this->input->post('delivery_date')),
        );

        // Cek apakah ada item dikirim
        if (!isset($post['item']) || !is_array($post['item'])) {
            echo json_encode(array("status" => FALSE, "message" => "Data item tidak valid."));
            return;
        }

        // Generate id_pengajuan_pembelian_non_investasi_item per item
        $ci = get_instance();
        $query = "SELECT MAX(CAST(SUBSTR(id_pengajuan_pembelian_non_investasi_item, 4) AS UNSIGNED)) as maxKode FROM pengajuan_pembelian_non_investasi_item";
        $dataKode = $ci->db->query($query)->row();
        $lastKode = $dataKode->maxKode ?? 0;

        $jumlah_data = count($post['item']);
        $items = [];

        for ($i = 0; $i < $jumlah_data; $i++) {
            if (empty($post['item'][$i]) && empty($post['material_number'][$i])) {
                continue; // skip baris kosong
            }

            $lastKode++;
            $id_item = 'BK_' . $lastKode;

            $items[] = [
                'id_pengajuan_pembelian_non_investasi_item' => $id_item,
                'id_pengajuan_pembelian_non_investasi'      => $id_pengajuan,
                'item'             => $post['item'][$i],
                'material_number'  => $post['material_number'][$i],
                'description'      => $post['description'][$i],
                'qty'              => $post['qty'][$i],
                'unit'             => $post['unit'][$i],
                'price'            => $post['price'][$i],
                'currency'         => $post['currency'][$i],
                'note'             => $post['note'][$i],
            ];
        }

        $this->db->insert("pengajuan_pembelian_non_investasi", $data);

        if (!empty($items)) {
            $this->db->insert_batch('pengajuan_pembelian_non_investasi_item', $items);
        }

        echo json_encode(["status" => TRUE]);
    }
}
