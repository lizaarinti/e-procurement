<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_klasifikasi extends CI_Model
{
    public $table         = 'klasifikasi_list';
    public $id            = 'id_klasifikasi';
    public $column_order  = ['', '', 'nm_klasifikasi'];
    public $column_search = ['nm_klasifikasi'];
    public $order         = ['id_klasifikasi' => 'ASC', '', 'nm_klasifikasi' => 'ASC'];

    public function __construct()
    {
        parent::__construct();
    }

    public function get()
    {
        $query = $this->db->get($this->table)->result_array();
        return $query;
    }

    private function _get_datatables_query()
    {
        $this->db->select('*');
        $this->db->from($this->table);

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

                if (count($this->column_search) - 1 == $i) {
                    $this->db->group_end();
                }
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

    public function get_datatables()
    {
        $this->_get_datatables_query();
        if ($_POST['length'] != -1) {
            $this->db->limit($_POST['length'], $_POST['start']);
        }

        $query = $this->db->get();
        return $query->result();
    }

    public function count_filtered()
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

    public function get_by_id($id_klasifikasi)
    {
        $this->db->where('id_klasifikasi', $id_klasifikasi);
        $this->db->select('
                            id_klasifikasi,
                            nm_klasifikasi,
                        ');

        return $this->db->get($this->table)->row();
    }

    /*

        function cek_user($email,$role_id) {   
            
                $this->db->where(array(
                    'user.email'=>$email,
                    'user.role_id'=> $role_id,
                    )
                );



            return $this->db->get('user');
        }

*/

    public function insert($table, $data)
    {
        $query = $this->db->insert($table, $data);
        return $query;
    }

    public function update($id, $table, $data)
    {
        $this->db->where('id_klasifikasi', $id);
        $this->db->update($table, $data);
    }

    public function delete($id, $table)
    {
        $this->db->where('id_klasifikasi', $id);
        $this->db->delete($table);
    }

    public function get_klasifikasi_like($searchTermBank = "")
    {
        $this->db->select('*');
        $this->db->where("nm_klasifikasi like '%" . $searchTermBank);
        $fetched_records = $this->db->get('klasifikasi');
        $klasifikasi            = $fetched_records->result_array();

        $data = [];
        foreach ($klasifikasi as $klasifikasi) {
            $data[] = ["id_klasifikasi" => $klasifikasi['nm_klasifikasi'], "text" => $klasifikasi['cabang'] . ' - ' . $klasifikasi['kota']];
        }
        return $data;
    }

    public function get_data_klasifikasi_by_nama_klasifikasi($nm_klasifikasi)
    {
        $hsl = $this->db->query("SELECT * FROM klasifikasi_list WHERE nm_klasifikasi='$nm_klasifikasi'");
        if ($hsl->num_rows() > 0) {
            foreach ($hsl->result() as $data) {

                $hasil = [
                    'id_klasifikasi' => $data->id_klasifikasi,
                    'nm_klasifikasi' => $data->nm_klasifikasi,
                ];
            }
        }
        return $hasil;
    }

    public function get_all()
    {
        return $this->db->order_by('nm_klasifikasi', 'ASC')->get('klasifikasi_list')->result();
    }
}

/* End of file M_user.php */
/* Location: ./application/models/M_user.php */
// $2y$10$ocTikbJfbC4Plas6pbFXlOVPr1ZVBvgi0epI/uvHX5IPThdp04D/C
