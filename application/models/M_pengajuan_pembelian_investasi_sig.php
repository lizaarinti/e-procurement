<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_pengajuan_pembelian_investasi_sig extends CI_Model
{
    public $table = 'pengajuan_pembelian_investasi_sig';
    public $id    = 'id_pengajuan_pembelian_investasi_sig'; // Primary key column name

    // --- AWAL PERUBAHAN: Penyesuaian column_order & column_search ---
    public $column_order = [
        null,                                       // Kolom No (tidak bisa diorder)
        null,                                       // Kolom Aksi (tidak bisa diorder)
        null,                                       // Kolom Detail (tidak bisa diorder)
        'pengajuan_pembelian_investasi_sig.nm_sig', // Kolom Status Baru (index 3)
        'pengajuan_pembelian_investasi_sig.is_sig',
    ];

    public $column_search = [
        'pengajuan_pembelian_investasi_sig.nm_sig',
        'pengajuan_pembelian_investasi_sig.is_sig',
    ];
    // --- AKHIR PERUBAHAN: Penyesuaian column_order & column_search ---

    public $order = ['pengajuan_pembelian_investasi_sig.id_pengajuan_pembelian_investasi_sig' => 'DESC'];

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

        $this->db->select($this->table . '.*');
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

    public function get_by_id($id_pengajuan_pembelian_investasi_sig)
    {
                                                                            // Pastikan kolom status juga terpilih. SELECT * sudah mencakup ini.
        $this->db->select($this->table . '.*');                             // Eksplisit memilih semua kolom dari tabel utama
        $this->db->where($this->id, $id_pengajuan_pembelian_investasi_sig); // Gunakan $this->id
        return $this->db->get($this->table)->row();
    }

    public function get_detail_by_id($id_pengajuan_pembelian_investasi_sig)
    {
        // Pastikan kolom status juga terpilih. SELECT * sudah mencakup ini.
        $this->db->where($this->table . '.id_pengajuan_pembelian_investasi_sig', $id_pengajuan_pembelian_investasi_sig);
        $this->db->select([
            $this->table . '.*', // Ambil semua kolom dari tabel utama, termasuk status
            'item.nm_sig',
            'item.is_sig', // Alias jika nama kolom 'item' ambigu
            'item.tanggal_sig',
            'item.tipe_sig',
            'item.nm_file_sig',
            'item.id_pengajuan_pembelian_investasi',
            
        ]);
        return $this->db->get($this->table)->row(); 
    }

    public function insert($data)
    {
        $this->db->insert($this->table, $data);
        return $this->db->affected_rows() > 0; // Memberikan feedback boolean
    }

                                                          // Fungsi update Anda sudah benar dan generik.
    public function update($id_value, $table_name, $data) // $id_value adalah nilai dari primary key
    {
        $this->db->where($this->id, $id_value); // Gunakan $this->id untuk nama kolom primary key
        $this->db->update($table_name, $data);  // $table_name bisa diganti $this->table jika selalu tabel ini
        return $this->db->affected_rows() > 0;  // Memberikan feedback boolean
    }

                                                   // Fungsi delete Anda sudah benar.
    public function delete($id_value, $table_name) // $id_value adalah nilai dari primary key
    {
        $this->db->where($this->id, $id_value); 
        $this->db->delete($table_name);  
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
/* End of file M_pengajuan_pembelian_investasi_sig.php */
/* Location: ./application/models/M_pengajuan_pembelian_investasi_sig.php */
