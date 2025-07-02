<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_pengajuan_pembelian_non_investasi extends CI_Model
{
    public $table = 'pengajuan_pembelian_non_investasi';
    public $id    = 'id_pengajuan_pembelian_non_investasi'; // Primary key column name

    // --- AWAL PERUBAHAN: Penyesuaian column_order & column_search ---
    public $column_order = [
        null,                                       // Kolom No (tidak bisa diorder)
        null,                                       // Kolom Aksi (tidak bisa diorder)
        null,                                       // Kolom Detail (tidak bisa diorder)
        'pengajuan_pembelian_non_investasi.status', // Kolom Status Baru (index 3)
        'pengajuan_pembelian_non_investasi.location',
        'pengajuan_pembelian_non_investasi.address',
        'pengajuan_pembelian_non_investasi.delivery_date',
        'pengajuan_pembelian_non_investasi.no_order',
        'pengajuan_pembelian_non_investasi.order_text',
        'pengajuan_pembelian_non_investasi.pr_number',
        'pengajuan_pembelian_non_investasi.document_date',
        'pengajuan_pembelian_non_investasi.recepient',
        'pengajuan_pembelian_non_investasi.requisitioner',
        'pengajuan_pembelian_non_investasi.pemohon',
        'pengajuan_pembelian_non_investasi.jabatan_pemohon',
        'pengajuan_pembelian_non_investasi.penyetuju',
        'pengajuan_pembelian_non_investasi.jabatan_penyetuju',
    ];

    public $column_search = [
                                                    // Hapus 'pengajuan_pembelian_non_investasi.id_pengajuan_pembelian_non_investasi' jika tidak umum dicari
        'pengajuan_pembelian_non_investasi.status', // Tambahkan status jika ingin bisa dicari
        'pengajuan_pembelian_non_investasi.location',
        'pengajuan_pembelian_non_investasi.address',
        'pengajuan_pembelian_non_investasi.delivery_date',
        'pengajuan_pembelian_non_investasi.no_order',
        'pengajuan_pembelian_non_investasi.order_text',
        'pengajuan_pembelian_non_investasi.pr_number',
        'pengajuan_pembelian_non_investasi.document_date',
        'pengajuan_pembelian_non_investasi.recepient',
        'pengajuan_pembelian_non_investasi.requisitioner',
        'pengajuan_pembelian_non_investasi.pemohon',
        'pengajuan_pembelian_non_investasi.penyetuju',
    ];
    // --- AKHIR PERUBAHAN: Penyesuaian column_order & column_search ---

    public $order = ['pengajuan_pembelian_non_investasi.id_pengajuan_pembelian_non_investasi' => 'DESC'];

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
        // Penting: Pastikan kolom 'status' terpilih.
        // Kode Anda sebelumnya sudah menggunakan SELECT *, yang seharusnya sudah mencakup kolom 'status'.
        // Untuk kejelasan, kita bisa menggunakan SELECT explisit pada nama tabel.
        // Misalnya, $this->db->select($this->table . '.*');

        // Logika filtering berdasarkan role_id Anda:
        if ($this->session->userdata('role_id') == 1) {
            $this->db->select($this->table . '.*'); // Pilih semua kolom dari tabel utama
            $this->db->from($this->table);
            $this->db->where('type !=', 'investasi');
        } else if ($this->session->userdata('role_id') == 2) {
            $this->db->select($this->table . '.*');
            $this->db->from($this->table);
            $this->db->where('type !=', 'investasi');
        } else if ($this->session->userdata('role_id') == 3) { // Approver
            $this->db->select($this->table . '.*');
            $this->db->from($this->table);
            $this->db->where('type !=', 'investasi');
                                                                   // Opsional: Jika approver hanya boleh melihat status tertentu di tabel utama mereka
                                                                   // $this->db->where_in($this->table . '.status', ['diproses', 'direview']);
        } else if ($this->session->userdata('role_id') == 4) { // Pengaju
                                                                   // Query untuk role_id 4 (pengaju) dari kode Anda:
                                                                   // Perlu diperhatikan: JOIN ke tabel itu sendiri (pengajuan_pembelian_non_investasi)
                                                                   // biasanya tidak diperlukan kecuali ada alasan spesifik.
                                                                   // Jika tujuannya adalah memfilter berdasarkan data pengguna yang login,
                                                                   // biasanya cukup dengan WHERE clause.

            // $this->db->select($this->table . '.*, unit_usaha.nama_unit_usaha'); // Contoh jika ada kolom nama_unit_usaha
            $this->db->from($this->table);
            $this->db->where('type !=', 'investasi');
            // Contoh filter berdasarkan ID user pembuat, jika ada kolomnya
            // $this->db->where($this->table . '.created_by_user_id', $this->session->userdata('user_id'));

            // Menggunakan filter unit dari Applikasi helper Anda
            // Pastikan field ini ada di tabel $this->table
            // $this->db->where($this->table . '.id_unit_level', $this->App->aplikasi()['id_unit_level']);
            // $this->db->where($this->table . '.id_unit_bisnis', $this->App->aplikasi()['id_unit_bisnis']);
            // ... tambahkan filter unit lainnya jika ada dan relevan

            // Join ke unit_usaha jika memang diperlukan untuk filtering atau display
            // Pastikan foreign key dan primary key untuk join sudah benar
            // $this->db->join('unit_usaha', 'unit_usaha.id_unit_usaha = ' . $this->table . '.id_unit_usaha', 'left');

            // Hapus join ke tabel itu sendiri jika tidak diperlukan:
            // $this->db->join('pengajuan_pembelian_non_investasi', 'pengajuan_pembelian_non_investasi.id_pengajuan_pembelian_non_investasi = pengajuan_pembelian_non_investasi.id_pengajuan_pembelian_non_investasi', 'left');
        } else {
            // Default jika role tidak terdefinisi
            $this->db->select($this->table . '.*');
            $this->db->from($this->table);
            $this->db->where('type !=', 'investasi');
        }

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
    public function get_datatables_investasi($id)
    {
        $this->db->from($this->table);
        $this->db->where($this->table . '.id_pengajuan_pembelian_investasi', $id);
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
        // Untuk count_all, Anda mungkin ingin menghitung semua baris di tabel
        // tanpa filter pencarian, tetapi mungkin dengan filter role dasar.
        // Cara sederhana:
        // $this->db->from($this->table);
        // return $this->db->count_all_results();

        // Atau, jika ingin konsisten dengan filter dasar dari _get_datatables_query (tanpa search/order/limit)
        // Buat query dasar berdasarkan role:
        if ($this->session->userdata('role_id') == 1) {
            $this->db->from($this->table);
        } else if ($this->session->userdata('role_id') == 2) {
            $this->db->from($this->table);
        } else if ($this->session->userdata('role_id') == 3) {
            $this->db->from($this->table);
            // $this->db->where_in($this->table . '.status', ['diproses', 'direview']); // Jika perlu
        } else if ($this->session->userdata('role_id') == 4) {
            $this->db->from($this->table);
            // $this->db->where($this->table . '.id_unit_level', $this->App->aplikasi()['id_unit_level']);
            // ... filter unit lainnya
        } else {
            $this->db->from($this->table);
        }
        return $this->db->count_all_results();
    }

    public function get_by_id($id_pengajuan_pembelian_non_investasi)
    {
                                                                            // Pastikan kolom status juga terpilih. SELECT * sudah mencakup ini.
        $this->db->select($this->table . '.*');                             // Eksplisit memilih semua kolom dari tabel utama
        $this->db->where($this->id, $id_pengajuan_pembelian_non_investasi); // Gunakan $this->id
        return $this->db->get($this->table)->row();
    }

    public function get_detail_by_id($id_pengajuan_pembelian_non_investasi)
    {
        // Pastikan kolom status juga terpilih. SELECT * sudah mencakup ini.
        $this->db->where($this->table . '.id_pengajuan_pembelian_non_investasi', $id_pengajuan_pembelian_non_investasi);
        $this->db->select([
            $this->table . '.*', // Ambil semua kolom dari tabel utama, termasuk status
            'item.id_pengajuan_pembelian_non_investasi_item',
            'item.item AS item_name', // Alias jika nama kolom 'item' ambigu
            'item.material_number',
            'item.description AS item_description',
            'item.qty',
            'item.unit',
            'item.price',
            'item.currency',
            'item.note AS item_note',
            'rekan.id_rekanan',
            'rekan.name AS rekanan_name',
        ]);
        $this->db->join('pengajuan_pembelian_non_investasi_item item', 'item.id_pengajuan_pembelian_non_investasi = ' . $this->table . '.id_pengajuan_pembelian_non_investasi', 'left');
        $this->db->join('pengajuan_pembelian_non_investasi_rekan rekan', 'rekan.id_pengajuan_pembelian_non_investasi = ' . $this->table . '.id_pengajuan_pembelian_non_investasi', 'left');
                                                    // Jika ingin mengambil semua item dan semua rekanan sebagai group, mungkin perlu query terpisah atau GROUP_CONCAT
                                                    // Saat ini, jika ada multiple item/rekanan, akan menghasilkan multiple rows untuk PR yang sama.
                                                    // Untuk detail view, ini mungkin oke jika di-handle di sisi view.
        return $this->db->get($this->table)->row(); // atau result() jika detail bisa banyak baris karena join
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
        $this->db->where($this->id, $id_value); // Gunakan $this->id
        $this->db->delete($table_name);         // atau $this->delete($this->table);

        // Cascade delete untuk item dan rekanan (sudah ada di kode Anda)
        $this->db->where('id_pengajuan_pembelian_non_investasi', $id_value);
        $this->db->delete("pengajuan_pembelian_non_investasi_item");

        $this->db->where('id_pengajuan_pembelian_non_investasi', $id_value);
        $this->db->delete("pengajuan_pembelian_non_investasi_rekan");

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

    public function get_datatables_by_investasi($id_investasi)
{
    $this->_get_datatables_query_by_investasi($id_investasi);
    if ($_POST['length'] != -1) {
        $this->db->limit($_POST['length'], $_POST['start']);
    }
    $query = $this->db->get();
    return $query->result();
}

/**
 * Count all records dengan filter investasi
 */
public function count_all_by_investasi($id_investasi)
{
    $this->db->from($this->table);
    $this->db->where('id_pengajuan_pembelian_investasi', $id_investasi);
    return $this->db->count_all_results();
}

/**
 * Count filtered records dengan filter investasi
 */
public function count_filtered_by_investasi($id_investasi)
{
    $this->_get_datatables_query_by_investasi($id_investasi);
    $query = $this->db->get();
    return $query->num_rows();
}

/**
 * Private method untuk query datatables dengan filter investasi
 */
private function _get_datatables_query_by_investasi($id_investasi)
{
    $this->db->select('*');
    $this->db->from($this->table);
    $this->db->where('id_pengajuan_pembelian_investasi', $id_investasi);

    // Search functionality
    if (isset($_POST['search']['value']) && $_POST['search']['value'] != '') {
        $search_value = $_POST['search']['value'];
        $this->db->group_start();
        $this->db->like('pr_number', $search_value);
        $this->db->or_like('location', $search_value);
        $this->db->or_like('address', $search_value);
        $this->db->or_like('recepient', $search_value);
        $this->db->or_like('requisitioner', $search_value);
        $this->db->group_end();
    }

    // Order functionality
    if (isset($_POST['order'])) {
        $column_order = ['pr_number', 'location', 'status', 'delivery_date']; // Sesuaikan dengan kolom
        $this->db->order_by($column_order[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
    } else {
        $this->db->order_by('id_pengajuan_pembelian_non_investasi', 'DESC');
    }
}
}
/* End of file M_pengajuan_pembelian_non_investasi.php */
/* Location: ./application/models/M_pengajuan_pembelian_non_investasi.php */
