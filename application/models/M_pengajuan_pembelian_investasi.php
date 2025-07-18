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
        'pengajuan_pembelian_investasi.is_approve_admin',
        'pengajuan_pembelian_investasi.is_approve_cpi',
        'pengajuan_pembelian_investasi.is_approve_direktur',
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
        'pengajuan_pembelian_investasi.is_approve_admin',
        'pengajuan_pembelian_investasi.is_approve_cpi',
        'pengajuan_pembelian_investasi.is_approve_direktur',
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
        $role = $this->App->aplikasi()['role'];
        if ($role == 'Admin') {
            $this->db->select($this->table . '.*');
            $this->db->from($this->table);
        } else if ($role == 'Pengaju') {
            $this->db->select($this->table . '.*');
            $this->db->from($this->table);
        } else if (in_array($role, ['CPI', 'Direktur', 'VP'])) {
            $this->db->select($this->table . '.*,
                keekonomian.id_keekonomian,
                keekonomian.npv,
                keekonomian.irr,
                keekonomian.pp,
                keekonomian.pi,
                keekonomian.file_fs,
                keekonomian.file_pr,
                keekonomian.file_spesifikasi,
                keekonomian.file_additional,

                pengajuan_pembelian_non_investasi.id_pengajuan_pembelian_non_investasi,
                pengajuan_pembelian_non_investasi.status AS non_investasi_status,
                pengajuan_pembelian_non_investasi.location AS non_investasi_location,
                pengajuan_pembelian_non_investasi.address AS non_investasi_address,
                pengajuan_pembelian_non_investasi.delivery_date AS non_investasi_delivery_date,
                pengajuan_pembelian_non_investasi.no_order AS non_investasi_no_order,
                pengajuan_pembelian_non_investasi.order_text AS non_investasi_order_text,
                pengajuan_pembelian_non_investasi.pr_number AS non_investasi_pr_number,
                pengajuan_pembelian_non_investasi.document_date AS non_investasi_document_date,
                pengajuan_pembelian_non_investasi.recepient AS non_investasi_recepient,
                pengajuan_pembelian_non_investasi.requisitioner AS non_investasi_requisitioner,
                pengajuan_pembelian_non_investasi.pemohon AS non_investasi_pemohon,
                pengajuan_pembelian_non_investasi.jabatan_pemohon AS non_investasi_jabatan_pemohon,
                pengajuan_pembelian_non_investasi.penyetuju AS non_investasi_penyetuju,
                pengajuan_pembelian_non_investasi.jabatan_penyetuju AS non_investasi_jabatan_penyetuju,
                pengajuan_pembelian_non_investasi.jenis_pengadaan AS non_investasi_jenis_pengadaan,
                pengajuan_pembelian_non_investasi.memo AS non_investasi_memo
            ');
            $this->db->from($this->table); // ← hanya sekali
            $this->db->join('keekonomian', 'keekonomian.id_pengajuan_pembelian_investasi = ' . $this->table . '.id_pengajuan_pembelian_investasi', 'left');
            $this->db->join('pengajuan_pembelian_non_investasi', 'pengajuan_pembelian_non_investasi.id_pengajuan_pembelian_investasi = ' . $this->table . '.id_pengajuan_pembelian_investasi', 'left');

            if (in_array($role, ['Direktur', 'VP'])) {
                $this->db->where('keekonomian.id_keekonomian IS NOT NULL');
            }
        } else {
            $this->db->select($this->table . '.*');
            $this->db->from($this->table);
        }

        $i            = 0;
        $search_value = isset($_POST['search']['value']) ? $_POST['search']['value'] : null;

        foreach ($this->column_search as $item) {
            if (! empty($search_value)) {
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
        // if ($this->session->userdata('role_id') == 1) {
        //     $this->db->from($this->table);
        // } else if ($this->session->userdata('role_id') == 2) {
        //     $this->db->from($this->table);
        // } else if ($this->session->userdata('role_id') == 3) {
        //     $this->db->from($this->table);
        //     // $this->db->where_in($this->table . '.perusahaan', ['diproses', 'direview']); // Jika perlu
        // } else if ($this->session->userdata('role_id') == 4) {
        //     $this->db->from($this->table);
        //     // $this->db->where($this->table . '.id_unit_level', $this->App->aplikasi()['id_unit_level']);
        //     // ... filter unit lainnya
        // } else {
        //     $this->db->from($this->table);
        // }
        // return $this->db->count_all_results();
        $role = $this->App->aplikasi()['role'];

        if (in_array($role, ['Admin', 'Pengaju', 'CPI', 'Vendor'])) {
            $this->db->from($this->table);
        } else if (in_array($role, ['Direktur', 'VP'])) {
            $this->db->from($this->table);
            $this->db->join('keekonomian', 'keekonomian.id_pengajuan_pembelian_investasi = ' . $this->table . '.id_pengajuan_pembelian_investasi', 'left');
            $this->db->where('keekonomian.id_keekonomian IS NOT NULL');
        } else {
            $this->db->from($this->table);
        }

        return $this->db->count_all_results();
    }

    public function get_by_id($id_pengajuan_pembelian_investasi)
    {
        $this->db->select("
            pengajuan_pembelian_investasi.id_pengajuan_pembelian_investasi,
            pengajuan_pembelian_investasi.perusahaan,
            pengajuan_pembelian_investasi.direktur,
            pengajuan_pembelian_investasi.nik,
            pengajuan_pembelian_investasi.investasi,
            pengajuan_pembelian_investasi.id_klasifikasi,
            pengajuan_pembelian_investasi.sifat,
            pengajuan_pembelian_investasi.nilai_investasi,
            pengajuan_pembelian_investasi.wilayah_operasi,
            pengajuan_pembelian_investasi.unit_bisnis,
            pengajuan_pembelian_investasi.justifikasi,
            pengajuan_pembelian_investasi.pajak,
            pengajuan_pembelian_investasi.unit_layanan,
            pengajuan_pembelian_investasi.tahun_anggaran,
            pengajuan_pembelian_investasi.file_fsnbd,
            pengajuan_pembelian_investasi.equity,
            pengajuan_pembelian_investasi.kurs,
            pengajuan_pembelian_investasi.interest_rate,
            pengajuan_pembelian_investasi.usia_ekonomis,
            pengajuan_pembelian_investasi.company_tax,
            pengajuan_pembelian_investasi.jumlah_unit,
            pengajuan_pembelian_investasi.waktu_pengerjaan,
            pengajuan_pembelian_investasi.bagian,
            pengajuan_pembelian_investasi.mata_anggaran,
            pengajuan_pembelian_investasi.pr_number,
            pengajuan_pembelian_investasi.jenis_pengadaan,
            pengajuan_pembelian_investasi.status,
            pengajuan_pembelian_investasi.total_pengajuan,
            pengajuan_pembelian_investasi.catatan,
            pengajuan_pembelian_investasi.is_approve_admin,
            pengajuan_pembelian_investasi.is_approve_cpi,
            pengajuan_pembelian_investasi.is_approve_direktur,
            pengajuan_pembelian_investasi.authority_coverage,
            pengajuan_pembelian_investasi.catatan_approval_direktur,

            pengajuan_pembelian_investasi.nama_pekerjaan_konsultasi,
            pengajuan_pembelian_investasi.lokasi_konsultasi,
            pengajuan_pembelian_investasi.lingkup_pekerjaan_konsultasi,
            pengajuan_pembelian_investasi.estimasi_biaya_konsultasi,
            pengajuan_pembelian_investasi.durasi_konsultasi,
            pengajuan_pembelian_investasi.satuan_durasi_konsultasi,
            pengajuan_pembelian_investasi.justifikasi_kebutuhan_konsultasi,
            pengajuan_pembelian_investasi.dokumen_pendukung_konsultasi,
            pengajuan_pembelian_investasi.dokumen_tor_konsultasi,
            pengajuan_pembelian_investasi.dokumen_tor_konsultasi_signed,
            pengajuan_pembelian_investasi.tor_signature_date,
            pengajuan_pembelian_investasi.dokumen_kak_konsultasi,
            pengajuan_pembelian_investasi.nama_pekerjaan_konstruksi,
            pengajuan_pembelian_investasi.lokasi_konstruksi,
            pengajuan_pembelian_investasi.lingkup_pekerjaan_konstruksi,
            pengajuan_pembelian_investasi.estimasi_biaya_konstruksi,
            pengajuan_pembelian_investasi.durasi_konstruksi,
            pengajuan_pembelian_investasi.satuan_durasi_konstruksi,
            pengajuan_pembelian_investasi.justifikasi_kebutuhan_konstruksi,
            pengajuan_pembelian_investasi.dokumen_pendukung_konstruksi,
            pengajuan_pembelian_investasi.dokumen_tor_konstruksi,
            pengajuan_pembelian_investasi.dokumen_tor_konstruksi_signed,
            pengajuan_pembelian_investasi.construction_tor_signature_date,

            keekonomian.id_keekonomian,
            keekonomian.npv,
            keekonomian.irr,
            keekonomian.pp,
            keekonomian.pi,
            keekonomian.file_fs,
            keekonomian.file_pr,
            keekonomian.file_spesifikasi,
            keekonomian.file_additional,

            pengajuan_pembelian_non_investasi.id_pengajuan_pembelian_non_investasi,
            pengajuan_pembelian_non_investasi.status AS non_investasi_status,
            pengajuan_pembelian_non_investasi.location AS non_investasi_location,
            pengajuan_pembelian_non_investasi.address AS non_investasi_address,
            pengajuan_pembelian_non_investasi.jenis_pengadaan AS non_investasi_jenis_pengadaan,
            pengajuan_pembelian_non_investasi.delivery_date AS non_investasi_delivery_date,
            pengajuan_pembelian_non_investasi.no_order AS non_investasi_no_order,
            pengajuan_pembelian_non_investasi.order_text AS non_investasi_order_text,
            pengajuan_pembelian_non_investasi.pr_number AS non_investasi_pr_number,
            pengajuan_pembelian_non_investasi.document_date AS non_investasi_document_date,
            pengajuan_pembelian_non_investasi.recepient AS non_investasi_recepient,
            pengajuan_pembelian_non_investasi.requisitioner AS non_investasi_requisitioner,
            pengajuan_pembelian_non_investasi.pemohon AS non_investasi_pemohon,
            pengajuan_pembelian_non_investasi.jabatan_pemohon AS non_investasi_jabatan_pemohon,
            pengajuan_pembelian_non_investasi.penyetuju AS non_investasi_penyetuju,
            pengajuan_pembelian_non_investasi.jabatan_penyetuju AS non_investasi_jabatan_penyetuju
        ");

        $this->db->from('pengajuan_pembelian_investasi');
        $this->db->join('keekonomian', 'keekonomian.id_pengajuan_pembelian_investasi = pengajuan_pembelian_investasi.id_pengajuan_pembelian_investasi', 'left');
        $this->db->join('pengajuan_pembelian_non_investasi', 'pengajuan_pembelian_non_investasi.id_pengajuan_pembelian_investasi = pengajuan_pembelian_investasi.id_pengajuan_pembelian_investasi', 'left');
        $this->db->where('pengajuan_pembelian_investasi.id_pengajuan_pembelian_investasi', $id_pengajuan_pembelian_investasi);

        return $this->db->get()->row();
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
