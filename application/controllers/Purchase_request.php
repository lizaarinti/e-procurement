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

        $this->template->load('templates/master', 'pengaju/purchase_request/list_non_investasi', $this->data);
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


            $row[] = '<a href="' . base_url() . 'purchase_request/detail/' . encrypt_url($purchase_request->id_pengajuan_pembelian_non_investasi) . '" title="Detail Pegawai" class="btn-xs btn-info waves-effect waves-light"><i class="fas fa-users"></i> Detail </a>';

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

        // DEBUG: log semua post data
        log_message('error', 'POST Data Insert: ' . print_r($post, true));

        $data = [
            'id_pengajuan_pembelian_non_investasi' => $id_pengajuan,
            'pr_number'         => $id_pengajuan,
            'document_date'     => $post['document_date'] ?? date('Y-m-d'),
            'delivery_date'     => $post['delivery_date'] ?? date('Y-m-d'),
            'order'             => $post['order'] ?? '',
            'location'          => $post['location'] ?? '',
            'address'           => $post['address'] ?? '',
            'pemohon'           => $post['pemohon_nama'] ?? '',
            'jabatan_pemohon'   => $post['jabatan_pemohon'] ?? '',
            'penyetuju'         => $post['penyetuju_nama'] ?? '',
            'jabatan_penyetuju' => $post['jabatan_penyetuju'] ?? '',
            'recepient'         => $post['recepient'] ?? '',
            'requisitioner'     => $post['requisitioner'] ?? '',
            'opsional'          => $post['opsional'] ?? '',
            'nama_barang'       => $post['nama_barang'] ?? '',
            'deskripsi'         => $post['deskripsi'] ?? ''
        ];

        $insert_header = $this->purchase_request->insert($data);

        // DEBUG: apakah insert header berhasil?
        if (!$insert_header) {
            echo json_encode([
                "status" => false,
                "message" => "Gagal menyimpan data header",
                "debug" => $this->db->error()
            ]);
            return;
        }

        if (!isset($post['item']) || !is_array($post['item'])) {
            echo json_encode([
                "status" => false,
                "message" => "Data item tidak valid.",
                "debug" => $post
            ]);
            return;
        }

        $query = "SELECT MAX(CAST(SUBSTR(id_pengajuan_pembelian_non_investasi_item, 4) AS UNSIGNED)) as maxKode FROM pengajuan_pembelian_non_investasi_item";
        $dataKode = $this->db->query($query)->row();
        $lastKode = $dataKode->maxKode ?? 0;

        $items = [];
        for ($i = 0; $i < count($post['item']); $i++) {
            if (empty($post['item'][$i]) && empty($post['material_number'][$i])) continue;

            $lastKode++;
            $items[] = [
                'id_pengajuan_pembelian_non_investasi_item' => 'BK_' . $lastKode,
                'id_pengajuan_pembelian_non_investasi'      => $id_pengajuan,
                'item'             => $post['item'][$i],
                'material_number'  => $post['material_number'][$i],
                'description'      => $post['description'][$i],
                'qty'              => $post['qty'][$i],
                'unit'             => $post['unit'][$i],
                'price'            => $post['price'][$i],
                'currency'         => $post['currency'][$i],
                'note'             => $post['note'][$i] ?? null
            ];
        }

        if (!empty($items)) {
            $insert_items = $this->db->insert_batch('pengajuan_pembelian_non_investasi_item', $items);

            // DEBUG: jika gagal simpan item
            if (!$insert_items) {
                echo json_encode([
                    "status" => false,
                    "message" => "Gagal menyimpan detail item.",
                    "debug" => $this->db->error()
                ]);
                return;
            }
        }

        // DEBUG: tampilkan payload response
        echo json_encode([
            "status" => true,
            "message" => "Data berhasil disimpan",
            "data_header" => $data,
            "data_items" => $items
        ]);
    }

    public function get_by_id($id_encrypted)
    {
        $id = decrypt_url($id_encrypted);
        $data = $this->purchase_request->get_by_id($id);
        echo json_encode($data);
    }


    public function update()
    {
        $this->_validate(); // panggil validasi input

        $id = str_replace("'", "", $this->input->post('id_pengajuan_pembelian_non_investasi'));
        $data = array(
            'document_date'       => str_replace("'", "", $this->input->post('document_date')),
            'delivery_date'       => str_replace("'", "", $this->input->post('delivery_date')),
            'order'               => str_replace("'", "", $this->input->post('order_text')),
            'location'            => str_replace("'", "", $this->input->post('location')),
            'address'             => str_replace("'", "", $this->input->post('address')),
            'pemohon'             => str_replace("'", "", $this->input->post('pemohon_nama')),
            'jabatan_pemohon'     => str_replace("'", "", $this->input->post('pemohon_jabatan')),
            'penyetuju'           => str_replace("'", "", $this->input->post('penyetuju_nama')),
            'jabatan_penyetuju'   => str_replace("'", "", $this->input->post('penyetuju_jabatan')),
            'recepient'           => str_replace("'", "", $this->input->post('recepient')),
            'requisitioner'       => str_replace("'", "", $this->input->post('requisitioner')),
            'opsional'            => str_replace("'", "", $this->input->post('opsional')),
            'nama_barang'         => str_replace("'", "", $this->input->post('nama_barang')),
            'deskripsi'           => str_replace("'", "", $this->input->post('deskripsi')),
        );

        $this->purchase_request->update($id, 'pengajuan_pembelian_non_investasi', $data);
        echo json_encode(array("status" => true));
    }

    public function delete()
    {
        $id = str_replace("'", "", $this->input->post('id'));
        $this->purchase_request->delete(decrypt_url($id), 'pengajuan_pembelian_non_investasi');
        echo json_encode(array("status" => true));
    }

    private function _validate()
    {
        $data = array();
        $data['error_string'] = array();
        $data['inputerror'] = array();
        $data['status'] = true;

        if ($this->input->post('document_date') == '') {
            $data['inputerror'][] = 'document_date';
            $data['error_string'][] = 'Tanggal dokumen tidak boleh kosong';
            $data['status'] = false;
        }

        if ($this->input->post('delivery_date') == '') {
            $data['inputerror'][] = 'delivery_date';
            $data['error_string'][] = 'Tanggal pengiriman tidak boleh kosong';
            $data['status'] = false;
        }

        if ($this->input->post('location') == '') {
            $data['inputerror'][] = 'location';
            $data['error_string'][] = 'Lokasi tidak boleh kosong';
            $data['status'] = false;
        }

        // Tambahkan validasi lain sesuai kebutuhan...

        if ($data['status'] === false) {
            echo json_encode($data);
            exit();
        }
    }
}
