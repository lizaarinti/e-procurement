<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_pengajuan_pembelian_non_investasi extends CI_Model
{
    var $table          = 'pengajuan_pembelian_non_investasi';
    var $id             = 'id_pengajuan_pembelian_non_investasi';
    var $column_order   = array(
        'pengajuan_pembelian_non_investasi.location',
        'pengajuan_pembelian_non_investasi.address',
        'pengajuan_pembelian_non_investasi.delivery_date',
        'pengajuan_pembelian_non_investasi.order',
        'pengajuan_pembelian_non_investasi.pr_number',
        'pengajuan_pembelian_non_investasi.document_date',
        'pengajuan_pembelian_non_investasi.recepient',
        'pengajuan_pembelian_non_investasi.requisitioner',
        'pengajuan_pembelian_non_investasi.pemohon',
        'pengajuan_pembelian_non_investasi.jabatan_pemohon',
        'pengajuan_pembelian_non_investasi.penyetuju',
        'pengajuan_pembelian_non_investasi.jabatan_penyetuju',
        'pengajuan_pembelian_non_investasi.opsional'
    );

    var $column_search  = array(
        'pengajuan_pembelian_non_investasi.id_pengajuan_pembelian_non_investasi',
        'pengajuan_pembelian_non_investasi.address',
        'pengajuan_pembelian_non_investasi.delivery_date',
        'pengajuan_pembelian_non_investasi.order',
        'pengajuan_pembelian_non_investasi.pr_number',
        'pengajuan_pembelian_non_investasi.document_date',
        'pengajuan_pembelian_non_investasi.recepient',
        'pengajuan_pembelian_non_investasi.requisitioner',
        'pengajuan_pembelian_non_investasi.pemohon',
        'pengajuan_pembelian_non_investasi.penyetuju'
    );

    var $order          = array('pengajuan_pembelian_non_investasi.id_pengajuan_pembelian_non_investasi' => 'DESC');
    // ,'unit_usaha.id_unit_usaha' => 'ASC'

    public function __construct()
    {
        parent::__construct();
    }

    function get()
    {
        $query = $this->db->get($this->table)->result_array();
        return $query;
    }

    private function _get_datatables_query()
    {
        //jika yang login bukan role id 1 = Administrator      
        if ($this->session->userdata('role_id') == 1) {
            $this->db->select('*');
            $this->db->from($this->table);
        } else if ($this->session->userdata('role_id') == 2) {
            $this->db->select('*');
            // $this->db->where(array(
            //     'status_aktif'=>1,
            //     ),
            // );

            $this->db->from($this->table);
        } else if ($this->session->userdata('role_id') == 3) {


            $this->db->where(
                array(
                    // 'pengajuan_pembelian_non_investasi_penempatan.id_unit_level'=>$this->App->aplikasi()['id_unit_level'],
                    // 'pengajuan_pembelian_non_investasi_penempatan.id_unit_bisnis'=>$this->App->aplikasi()['id_unit_bisnis'],
                    'pengajuan_pembelian_non_investasi_penempatan.id_unit_usaha' => $this->App->aplikasi()['id_unit_usaha'],
                    'pengajuan_pembelian_non_investasi.status_aktif' => 1,
                    // 'pengajuan_pembelian_non_investasi_penempatan.id_unit_organisasi'=>$this->App->aplikasi()['id_unit_organisasi'],
                    // 'pengajuan_pembelian_non_investasi_penempatan.id_unit_kerja'=>$this->App->aplikasi()['id_unit_kerja'],
                )
            );

            $this->db->join('pengajuan_pembelian_non_investasi_penempatan', 'pengajuan_pembelian_non_investasi_penempatan.id_pengajuan_pembelian_non_investasi = pengajuan_pembelian_non_investasi.id_pengajuan_pembelian_non_investasi', 'left');
            $this->db->join('unit_usaha', 'unit_usaha.id_unit_usaha = pengajuan_pembelian_non_investasi_penempatan.id_unit_usaha', 'left');
            $this->db->select('*');
            $this->db->from($this->table);
        } else if ($this->session->userdata('role_id') == 4) {

            $this->db->where(
                array(
                    'pengajuan_pembelian_non_investasi_penempatan.id_unit_level' => $this->App->aplikasi()['id_unit_level'],
                    'pengajuan_pembelian_non_investasi_penempatan.id_unit_bisnis' => $this->App->aplikasi()['id_unit_bisnis'],
                    'pengajuan_pembelian_non_investasi_penempatan.id_unit_usaha' => $this->App->aplikasi()['id_unit_usaha'],
                    'pengajuan_pembelian_non_investasi_penempatan.id_unit_organisasi' => $this->App->aplikasi()['id_unit_organisasi'],
                    'pengajuan_pembelian_non_investasi_penempatan.id_unit_kerja' => $this->App->aplikasi()['id_unit_kerja'],
                    'pengajuan_pembelian_non_investasi_penempatan.id_unit_kerja_sub' => $this->App->aplikasi()['id_unit_kerja_sub'],
                    'pengajuan_pembelian_non_investasi_penempatan.id_pengajuan_pembelian_non_investasi' => $this->App->aplikasi()['id_pengajuan_pembelian_non_investasi'],
                )
            );


            $this->db->join('pengajuan_pembelian_non_investasi_penempatan', 'pengajuan_pembelian_non_investasi_penempatan.id_pengajuan_pembelian_non_investasi = pengajuan_pembelian_non_investasi.id_pengajuan_pembelian_non_investasi', 'left');
            $this->db->join('unit_usaha', 'unit_usaha.id_unit_usaha = pengajuan_pembelian_non_investasi_penempatan.id_unit_usaha', 'left');
            $this->db->select('*');
            $this->db->from($this->table);
        }


        $i = 0;

        foreach ($this->column_search as $item) {
            if ($_POST['search']['value']) {

                if ($i === 0) // first loop
                {
                    $this->db->group_start();
                    $this->db->like($item, $_POST['search']['value']);
                } else {
                    $this->db->or_like($item, $_POST['search']['value']);
                }

                if (count($this->column_search) - 1 == $i)
                    $this->db->group_end();
            }
            $i++;
        }

        if (isset($_POST['order'])) {
            $this->db->order_by($this->column_order[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
        } else if (isset($this->order)) {
            $order = $this->order;
            $this->db->order_by(key($order), $order[key($order)]);
        }
    }

    function get_datatables()
    {
        $this->_get_datatables_query();
        if ($_POST['length'] != -1)
            $this->db->limit($_POST['length'], $_POST['start']);
        $query = $this->db->get();
        return $query->result();
    }

    function count_filtered()
    {
        $this->_get_datatables_query();
        $query = $this->db->get();
        return $query->num_rows();
    }

    public function count_all()
    {
        $this->_get_datatables_query();
        return $this->db->count_all_results();
    }


    function get_by_id($id_pengajuan_pembelian_non_investasi)
    {
        $this->db->where('id_pengajuan_pembelian_non_investasi', $id_pengajuan_pembelian_non_investasi);
        $this->db->select([
            // Kolom dari tabel utama
            'pengajuan_pembelian_non_investasi.location',
            'pengajuan_pembelian_non_investasi.address',
            'pengajuan_pembelian_non_investasi.delivery_date',
            'pengajuan_pembelian_non_investasi.order',
            'pengajuan_pembelian_non_investasi.pr_number',
            'pengajuan_pembelian_non_investasi.document_date',
            'pengajuan_pembelian_non_investasi.recepient',
            'pengajuan_pembelian_non_investasi.requisitioner',
            'pengajuan_pembelian_non_investasi.pemohon',
            'pengajuan_pembelian_non_investasi.jabatan_pemohon',
            'pengajuan_pembelian_non_investasi.penyetuju',
            'pengajuan_pembelian_non_investasi.jabatan_penyetuju',
            'pengajuan_pembelian_non_investasi.opsional',

            // // Kolom dari tabel item
            // 'pengajuan_pembelian_non_investasi_item.id_pengajuan_pembelian_non_investasi_item',
            // 'pengajuan_pembelian_non_investasi_item.material_name',
            // 'pengajuan_pembelian_non_investasi_item.material_description',
            // 'pengajuan_pembelian_non_investasi_item.qty',
            // 'pengajuan_pembelian_non_investasi_item.unit',
            // 'pengajuan_pembelian_non_investasi_item.price',
            // 'pengajuan_pembelian_non_investasi_item.currency',

            // // Kolom dari tabel rekan
            // 'pengajuan_pembelian_non_investasi_rekan.id_rekanan',
            // 'pengajuan_pembelian_non_investasi_rekan.name AS rekanan_name'
        ]);

        // $this->db->join('pengajuan_pembelian_non_investasi_item', 'pengajuan_pembelian_non_investasi_item.id_pengajuan_pembelian_non_investasi = pengajuan_pembelian_non_investasi.id_pengajuan_pembelian_non_investasi', 'left');
        // $this->db->join('pengajuan_pembelian_non_investasi_rekan', 'pengajuan_pembelian_non_investasi.id_pengajuan_pembelian_non_investasi = pengajuan_pembelian_non_investasi_rekan.id_pengajuan_pembelian_non_investasi', 'left');

        return $this->db->get($this->table)->row();
    }

    function get_detail_by_id($id_pengajuan_pembelian_non_investasi)
    {
        $this->db->where('id_pengajuan_pembelian_non_investasi', $id_pengajuan_pembelian_non_investasi);
        $this->db->select([
            // Kolom dari tabel utama
            'pengajuan_pembelian_non_investasi.location',
            'pengajuan_pembelian_non_investasi.address',
            'pengajuan_pembelian_non_investasi.delivery_date',
            'pengajuan_pembelian_non_investasi.order',
            'pengajuan_pembelian_non_investasi.pr_number',
            'pengajuan_pembelian_non_investasi.document_date',
            'pengajuan_pembelian_non_investasi.recepient',
            'pengajuan_pembelian_non_investasi.requisitioner',
            'pengajuan_pembelian_non_investasi.pemohon',
            'pengajuan_pembelian_non_investasi.jabatan_pemohon',
            'pengajuan_pembelian_non_investasi.penyetuju',
            'pengajuan_pembelian_non_investasi.jabatan_penyetuju',
            'pengajuan_pembelian_non_investasi.opsional',

            // Kolom dari tabel item
            'pengajuan_pembelian_non_investasi_item.id_pengajuan_pembelian_non_investasi_item',
            'pengajuan_pembelian_non_investasi_item.material_name',
            'pengajuan_pembelian_non_investasi_item.material_description',
            'pengajuan_pembelian_non_investasi_item.qty',
            'pengajuan_pembelian_non_investasi_item.unit',
            'pengajuan_pembelian_non_investasi_item.price',
            'pengajuan_pembelian_non_investasi_item.currency',

            // Kolom dari tabel rekan
            'pengajuan_pembelian_non_investasi_rekan.id_rekanan',
            'pengajuan_pembelian_non_investasi_rekan.name AS rekanan_name'
        ]);

        $this->db->join('pengajuan_pembelian_non_investasi_item', 'pengajuan_pembelian_non_investasi_item.id_pengajuan_pembelian_non_investasi = pengajuan_pembelian_non_investasi.id_pengajuan_pembelian_non_investasi', 'left');
        $this->db->join('pengajuan_pembelian_non_investasi_rekan', 'pengajuan_pembelian_non_investasi.id_pengajuan_pembelian_non_investasi = pengajuan_pembelian_non_investasi_rekan.id_pengajuan_pembelian_non_investasi', 'left');

        return $this->db->get($this->table)->row();
    }


    function insert($table, $data)
    {
        $query = $this->db->insert($table, $data);
        return $query;
    }


    function update($id, $table, $data)
    {
        $this->db->where('id_pengajuan_pembelian_non_investasi', $id);
        $this->db->update($table, $data);
    }


    function delete($id, $table)
    {
        $this->db->where('id_pengajuan_pembelian_non_investasi', $id);
        $this->db->delete($table);
    }
}

/* End of file M_pengajuan_pembelian_non_investasi.php */
/* Location: ./application/models/M_pengajuan_pembelian_non_investasi.php */
// $2y$10$ocTikbJfbC4Plas6pbFXlOVPr1ZVBvgi0epI/uvHX5IPThdp04D/C