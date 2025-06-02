<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Klasifikasi extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        is_logged_in();
        $this->load->model('M_klasifikasi');
        $this->load->model('M_klasifikasi', 'klasifikasi');
    }

    public function index()
    {

        $this->data['title'] = 'Klasifikasi';

        $this->data['TombolCreate'] = '

                <h4 class="page-title"><button type="button" class="btn btn-sm btn-primary waves-effect waves-light" onclick="add()"><i class="fe-plus-square"></i> Create </button>

                <button type="button" class="btn btn-sm btn-primary waves-effect waves-light" onclick="reload_table()"><i class="fe-refresh-cw"></i> Reload </button>

                </h4>';

        $this->data['create'] = 'Create';
        $this->data['edit']   = 'Update';
        $this->data['delete'] = 'Delete';
        $this->data['m']      = 'Klasifikasi';
        $this->data['ml']     = 'Klasifikasi List';
        $this->data['app']    = $this->App->aplikasi();
        $this->template->load('templates/master', 'admin/klasifikasi/list', $this->data);
    }

    public function ajax_list()
    {
        $list = $this->klasifikasi->get_datatables();
        $data = [];
        $no   = $_POST['start'];
        foreach ($list as $klasifikasi) {
            $no++;
            $row = [];

            $row[] = $no;

            $row[] =
                '<a href="javascript:void(0)" title="Update" class="btn-xs btn-primary waves-effect waves-light" onclick="update(' . "'" . encrypt_url($klasifikasi->id_klasifikasi) . "'" . ')"><i class="fas fa-edit"> </i> Update </a>

                <a href="javascript:void(0)" title="Hapus" class="btn-xs btn-danger waves-effect waves-light" onclick="deletedata(' . "'" . encrypt_url($klasifikasi->id_klasifikasi) . "'" . ')"><i class="fas fa-trash"></i> Delete </a>';

            $row[] = $klasifikasi->nm_klasifikasi;

            $data[] = $row;
        }

        $output = [
            "draw"            => $_POST['draw'],
            "recordsTotal"    => $this->klasifikasi->count_all(),
            "recordsFiltered" => $this->klasifikasi->count_filtered(),
            "data"            => $data,
        ];

        echo json_encode($output);
    }

    public function get_klasifikasi_like()
    {
        $searchTermKlasifikasi = str_replace("'", "", $this->input->post('searchTermKlasifikasi'));
        $response              = $this->klasifikasi->get_klasifikasi_like($searchTermKlasifikasi);
        echo json_encode($response);
    }

    public function get_klasifikasi()
    {
        $nm_klasifikasi = $this->input->post('nm_klasifikasi');
        $data           = $this->klasifikasi->get_data_klasifikasi_by_id($id);
        echo json_encode($data);
    }

    private function id_klasifikasiOtomatis()
    {
        $ci       = get_instance();
        $query    = "SELECT MAX(CAST((substr(id_klasifikasi,4)) as unsigned)) as maxKode from klasifikasi_list";
        $data     = $ci->db->query($query)->row();
        $kode     = $data->maxKode;
        $kodeBaru = $kode + 1;
        $id       = 'Kl_' . $kodeBaru;
        return $id;
    }

    public function insert()
    {
        $this->_validate();
        $data = [
            'id_klasifikasi' => $this->id_klasifikasiOtomatis(),
            'nm_klasifikasi' => str_replace("'", "", $this->input->post('addNamaklasifikasi')),
        ];

        $insert = $this->klasifikasi->insert("klasifikasi_list", $data);
        echo json_encode(["status" => true]);
    }

    public function get_by_id($id_klasifikasi)
    {
        $data = $this->klasifikasi->get_by_id(decrypt_url($id_klasifikasi));

        echo json_encode($data);
    }

    public function update()
    {
        $this->_validate(); // Validasi input, pastikan fungsi ini memang ada

        $id = $this->input->post('id_klasifikasi', true); // true = XSS Filtering

        $data = [
            'nm_klasifikasi' => $this->input->post('addNamaklasifikasi', true),
        ];

        // Panggil model untuk update berdasarkan ID
        $this->klasifikasi->update($id, 'klasifikasi_list', $data);

        echo json_encode(['status' => true]);
    }

    public function delete()
    {
        $id = str_replace("'", "", $this->input->post('id_klasifikasi'));
        $this->klasifikasi->delete(decrypt_url($id), 'klasifikasi_list');
        echo json_encode(["status" => true]);
    }

    private function _validate()
    {
        $data                 = [];
        $data['error_string'] = [];
        $data['inputerror']   = [];
        $data['status']       = true;

        if ($this->input->post('addNamaklasifikasi') == '') {
            $data['inputerror'][]   = 'addNamaklasifikasi';
            $data['error_string'][] = 'Nama Klasifikasi Tidak Boleh Kosong';
            $data['status']         = false;
        }
    }

    public function get_klasifikasi_dropdown()
    {
        $klasifikasi = $this->klasifikasi->get_all();
        $data = [];
        foreach ($klasifikasi as $row) {
            $data[] = [
                'id_klasifikasi' => $row->id_klasifikasi,
                'nm_klasifikasi' => $row->nm_klasifikasi,
            ];
        }
        echo json_encode([
            'status' => 'success',
            'data' => $data,
        ]);
    }
}

/* End of file klasifikasi.php */
/* Location: ./application/controllers/Dashboard.php */
