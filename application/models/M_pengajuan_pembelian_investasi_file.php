<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_pengajuan_pembelian_investasi_file extends CI_Model
{
    public $table = 'pengajuan_pembelian_investasi_file';
    public $id    = 'id_file'; // Primary key column name

    public $column_order = [
        'keekonoid_file.name',
        'keekonoid_file.type',
        'keekonoid_file.pr_number',
    ];

    public $column_search = [
        'keekonoid_file.name',
        'keekonoid_file.type',
        'keekonoid_file.pr_number',
    ];

    public $order = ['keekonoid_file.id_file' => 'DESC'];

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

        $this->db->select($this->table . '.*'); // Pilih semua kolom dari tabel utama
        $this->db->from($this->table);

        $i = 0;
        foreach ($this->column_search as $item) {
            if ($_POST['search']['value']) {
                if ($i === 0) {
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
            // Pastikan index kolom pada $_POST['order']['0']['column'] valid
            if (isset($this->column_order[$_POST['order']['0']['column']])) {
                $this->db->order_by($this->column_order[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
            }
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
        $this->db->from($this->table);
        return $this->db->count_all_results();
    }

    public function get_by_id($id_file)
    {
                                                // Pastikan kolom perusahaan juga terpilih. SELECT * sudah mencakup ini.
        $this->db->select($this->table . '.*'); // Eksplisit memilih semua kolom dari tabel utama
        $this->db->where($this->id, $id_file);  // Gunakan $this->id
        return $this->db->get($this->table)->row();
    }

    public function get_detail_by_id($id_file)
    {
        // // Pastikan kolom perusahaan juga terpilih. SELECT * sudah mencakup ini.
        // $this->db->where($this->table . '.id_file', $id_file);
        // $this->db->select([
        //     $this->table . '.*', // Ambil semua kolom dari tabel utama, termasuk perusahaan
        //     'item.id_file_item',
        //     'item.item AS item_name', // Alias jika nama kolom 'item' ambigu
        //     'item.material_number',
        //     'item.description AS item_description',
        //     'item.qty',
        //     'item.unit',
        //     'item.price',
        //     'item.currency',
        //     'item.note AS item_note',
        //     'rekan.id_rekanan',
        //     'rekan.name AS rekanan_name',
        // ]);
        // $this->db->join('keekonoid_file_item item', 'item.id_file = ' . $this->table . '.id_file', 'left');
        // $this->db->join('keekonoid_file_rekan rekan', 'rekan.id_file = ' . $this->table . '.id_file', 'left');
        //                                             // Jika ingin mengambil semua item dan semua rekanan sebagai group, mungkin perlu query terpisah atau GROUP_CONCAT
        //                                             // Saat ini, jika ada multiple item/rekanan, akan menghasilkan multiple rows untuk PR yang sama.
        //                                             // Untuk detail view, ini mungkin oke jika di-handle di sisi view.
        // return $this->db->get($this->table)->row(); // atau result() jika detail bisa banyak baris karena join
    }

    public function insert($data)
    {
        $this->db->insert($this->table, $data);
        return $this->db->affected_rows() > 0; // Memberikan feedback boolean
    }

    public function update($id_value, $table_name, $data) // $id_value adalah nilai dari primary key
    {
        $this->db->where($this->id, $id_value); // Gunakan $this->id untuk nama kolom primary key
        $this->db->update($table_name, $data);  // $table_name bisa diganti $this->table jika selalu tabel ini
        return $this->db->affected_rows() > 0;  // Memberikan feedback boolean
    }

                                                   // Fungsi delete Anda sudah benar.
    public function delete($id_value, $table_name) // $id_value adalah nilai dari primary key
    {
        $this->db->where($this->id, $id_value); // Gunakan $this->id
        $this->db->delete($table_name);         // atau $this->delete($this->table);

        return $this->db->affected_rows() > 0; // Berguna jika Anda ingin tahu apakah ada yang terhapus
    }

    public function get_all()
    {
        return $this->db->get($this->table)->result();
    }

    public function get_where($where)
    {
        return $this->db->get_where($this->table, $where)->result();
    }
}
/* End of file M_keekonoid_file.php */
/* Location: ./application/models/M_keekonoid_file.php */
