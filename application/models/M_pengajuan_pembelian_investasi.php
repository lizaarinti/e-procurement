<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_pengajuan_pembelian_investasi extends CI_Model
{
    public $table = 'pengajuan_pembelian_investasi';
    public $id    = 'id_pengajuan_pembelian_investasi'; // Primary key column name

    public $column_order = [
        'pengajuan_pembelian_investasi.perusahaan',
        'pengajuan_pembelian_investasi.direktur',
        'pengajuan_pembelian_investasi.nik',
        'pengajuan_pembelian_investasi.investasi',
        'pengajuan_pembelian_investasi.id_klasifikasi',
        'pengajuan_pembelian_investasi.sifat',
        'pengajuan_pembelian_investasi.nilai_investasi',
        'pengajuan_pembelian_investasi.wilayah_operasi',
        'pengajuan_pembelian_investasi.unit_bisnis',
        'pengajuan_pembelian_investasi.justifikasi',
        'pengajuan_pembelian_investasi.pajak',
        'pengajuan_pembelian_investasi.unit_layanan',
        'pengajuan_pembelian_investasi.tahun_anggaran',
        'pengajuan_pembelian_investasi.file_fsnbd',
        'pengajuan_pembelian_investasi.equity',
        'pengajuan_pembelian_investasi.kurs',
        'pengajuan_pembelian_investasi.interest_rate',
        'pengajuan_pembelian_investasi.usia_ekonomis',
        'pengajuan_pembelian_investasi.company_tax',
        'pengajuan_pembelian_investasi.jumlah_unit',
        'pengajuan_pembelian_investasi.waktu_pengerjaan',
        'pengajuan_pembelian_investasi.bagian',
        'pengajuan_pembelian_investasi.mata_anggaran',
        'pengajuan_pembelian_investasi.pr_number',
        'pengajuan_pembelian_investasi.jenis_pengadaan',
        'pengajuan_pembelian_investasi.status',
    ];

    public $column_search = [
        'pengajuan_pembelian_investasi.perusahaan',
        'pengajuan_pembelian_investasi.direktur',
        'pengajuan_pembelian_investasi.nik',
        'pengajuan_pembelian_investasi.investasi',
        'pengajuan_pembelian_investasi.id_klasifikasi',
        'pengajuan_pembelian_investasi.sifat',
        'pengajuan_pembelian_investasi.nilai_investasi',
        'pengajuan_pembelian_investasi.wilayah_operasi',
        'pengajuan_pembelian_investasi.unit_bisnis',
        'pengajuan_pembelian_investasi.justifikasi',
        'pengajuan_pembelian_investasi.pajak',
        'pengajuan_pembelian_investasi.unit_layanan',
        'pengajuan_pembelian_investasi.tahun_anggaran',
        'pengajuan_pembelian_investasi.file_fsnbd',
        'pengajuan_pembelian_investasi.equity',
        'pengajuan_pembelian_investasi.kurs',
        'pengajuan_pembelian_investasi.interest_rate',
        'pengajuan_pembelian_investasi.usia_ekonomis',
        'pengajuan_pembelian_investasi.company_tax',
        'pengajuan_pembelian_investasi.jumlah_unit',
        'pengajuan_pembelian_investasi.waktu_pengerjaan',
        'pengajuan_pembelian_investasi.bagian',
        'pengajuan_pembelian_investasi.mata_anggaran',
        'pengajuan_pembelian_investasi.pr_number',
        'pengajuan_pembelian_investasi.jenis_pengadaan',
        'pengajuan_pembelian_investasi.status',
    ];

    public $order = ['pengajuan_pembelian_investasi.id_pengajuan_pembelian_investasi' => 'DESC'];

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
        // Penting: Pastikan kolom 'perusahaan' terpilih.
        // Kode Anda sebelumnya sudah menggunakan SELECT *, yang seharusnya sudah mencakup kolom 'perusahaan'.
        // Untuk kejelasan, kita bisa menggunakan SELECT explisit pada nama tabel.
        // Misalnya, $this->db->select($this->table . '.*');

        // Logika filtering berdasarkan role_id Anda:
        if ($this->session->userdata('role_id') == 1) {
            $this->db->select($this->table . '.*'); // Pilih semua kolom dari tabel utama
            $this->db->from($this->table);
        } else if ($this->session->userdata('role_id') == 2) {
            $this->db->select($this->table . '.*');
            $this->db->from($this->table);
        } else if ($this->session->userdata('role_id') == 3) { // Approver
            $this->db->select($this->table . '.*');
            $this->db->from($this->table);
            // Opsional: Jika approver hanya boleh melihat perusahaan tertentu di tabel utama mereka
            // $this->db->where_in($this->table . '.perusahaan', ['diproses', 'direview']);
        } else if ($this->session->userdata('role_id') == 4) {
            $this->db->select($this->table . '.*, 
            keekonomian.id_keekonomian, 
            keekonomian.npv, 
            keekonomian.irr, 
            keekonomian.pp, 
            keekonomian.pi, 
            keekonomian.file_fs,
            keekonomian.file_pr,
            keekonomian.file_spesifikasi,
            keekonomian.file_additional
            
            '); // atau field keekonomian lainnya yang dibutuhkan
            $this->db->from($this->table);
            $this->db->join('keekonomian', 'keekonomian.id_pengajuan_pembelian_investasi = ' . $this->table . '.id_pengajuan_pembelian_investasi', 'left');

            // Pengaju
            // Query untuk role_id 4 (pengaju) dari kode Anda:
            // Perlu diperhatikan: JOIN ke tabel itu sendiri (pengajuan_pembelian_investasi)
            // biasanya tidak diperlukan kecuali ada alasan spesifik.
            // Jika tujuannya adalah memfilter berdasarkan data pengguna yang login,
            // biasanya cukup dengan WHERE clause.

            // $this->db->select($this->table . '.*, unit_usaha.nama_unit_usaha'); // Contoh jika ada kolom nama_unit_usaha
            // $this->db->from($this->table);
            // Contoh filter berdasarkan ID user pembuat, jika ada kolomnya
            // $this->db->where($this->table . '.created_by_user_id', $this->session->userdata('user_id'));

            // Menggunakan filter unit dari Applikasi helper Anda
            // Pastikan field ini ada di tabel $this->table
            // $this->db->where($this->table . '.id_unit_level', $this->App->aplikasi()['id_unit_level']);
            // $this->db->where($this->table . '.id_unit_bisnis', $this->App->aplikasi()['id_unit_bisnis']);
            // ... tambahkan filter unit lainnya jika ada dan relevan

            // Join ke unit_usaha jika memang diperlukan untuk filtering atau display
            // Pastikan foreign key dan primary key untuk join sudah benar
            // $this->db->join('keekonomian', 'keekonomian.id_pengajuan_pembelian_investasi = ' . $this->table . '.id_pengajuan_pembelian_investasi', 'left');

            // Hapus join ke tabel itu sendiri jika tidak diperlukan:
            // $this->db->join('pengajuan_pembelian_investasi', 'pengajuan_pembelian_investasi.id_pengajuan_pembelian_investasi = pengajuan_pembelian_investasi.id_pengajuan_pembelian_investasi', 'left');
        } else {
            // Default jika role tidak terdefinisi
            $this->db->select($this->table . '.*');
            $this->db->from($this->table);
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
            // $this->db->where_in($this->table . '.perusahaan', ['diproses', 'direview']); // Jika perlu
        } else if ($this->session->userdata('role_id') == 4) {
            $this->db->from($this->table);
            // $this->db->where($this->table . '.id_unit_level', $this->App->aplikasi()['id_unit_level']);
            // ... filter unit lainnya
        } else {
            $this->db->from($this->table);
        }
        return $this->db->count_all_results();
    }

    public function get_by_id($id_pengajuan_pembelian_investasi)
    {
                                                                        // Pastikan kolom perusahaan juga terpilih. SELECT * sudah mencakup ini.
        $this->db->select($this->table . '.*');                         // Eksplisit memilih semua kolom dari tabel utama
        $this->db->where($this->id, $id_pengajuan_pembelian_investasi); // Gunakan $this->id
        return $this->db->get($this->table)->row();
    }

    public function get_detail_by_id($id_pengajuan_pembelian_investasi)
    {
        // Pastikan kolom perusahaan juga terpilih. SELECT * sudah mencakup ini.
        $this->db->where($this->table . '.id_pengajuan_pembelian_investasi', $id_pengajuan_pembelian_investasi);
        $this->db->select([
            $this->table . '.*', // Ambil semua kolom dari tabel utama, termasuk perusahaan
            'item.id_pengajuan_pembelian_investasi_item',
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
        $this->db->join('pengajuan_pembelian_investasi_item item', 'item.id_pengajuan_pembelian_investasi = ' . $this->table . '.id_pengajuan_pembelian_investasi', 'left');
        $this->db->join('pengajuan_pembelian_investasi_rekan rekan', 'rekan.id_pengajuan_pembelian_investasi = ' . $this->table . '.id_pengajuan_pembelian_investasi', 'left');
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
/* End of file M_pengajuan_pembelian_investasi.php */
/* Location: ./application/models/M_pengajuan_pembelian_investasi.php */
