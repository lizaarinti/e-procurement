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
        // Reset query builder to prevent conflicts
        $this->db->reset_query();
        
        // Start building the base query
        $this->db->select($this->table . '.*');
        $this->db->from($this->table);
        $this->db->where('type !=', 'investasi');
        
        // Apply role-specific filters
        $role_id = $this->session->userdata('role_id');
        
        if ($role_id == 3) { // Pengaju
            // Filter berdasarkan user yang membuat pengajuan
            $user_id = $this->session->userdata('user_id');
            $app_data = $this->App->aplikasi();
            $user_name = $app_data['nama']; // Nama dari App->aplikasi()
            
            if (!empty($user_id)) {
                // Filter berdasarkan created_by atau pemohon untuk data lama
                $where_clause = "(";
                $where_clause .= $this->table . ".created_by = '" . $this->db->escape_str($user_id) . "'";
                
                // Fallback untuk data lama yang memiliki created_by = 0, NULL, atau empty
                if (!empty($user_name)) {
                    $where_clause .= " OR (";
                    $where_clause .= "(" . $this->table . ".created_by IS NULL OR " . $this->table . ".created_by = '' OR " . $this->table . ".created_by = '0')";
                    $where_clause .= " AND " . $this->table . ".pemohon = '" . $this->db->escape_str($user_name) . "'";
                    $where_clause .= ")";
                }
                $where_clause .= ")";
                
                $this->db->where($where_clause);
            } else {
                // Jika user_id kosong, tampilkan data kosong
                $this->db->where('1=0');
            }
        }

        $i = 0;
        foreach ($this->column_search as $item) {
            if (isset($_POST['search']['value']) && !empty($_POST['search']['value'])) {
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

        if (isset($_POST['order']) && isset($_POST['order'][0]['column'])) {
            // Pastikan index kolom pada $_POST['order']['0']['column'] valid
            if (isset($this->column_order[$_POST['order'][0]['column']])) {
                $this->db->order_by($this->column_order[$_POST['order'][0]['column']], $_POST['order'][0]['dir']);
            }
        } else {
            // Try to order by created_at if exists, fallback to ID
            if ($this->db->field_exists('created_at', $this->table)) {
                $this->db->order_by($this->table . '.created_at', 'DESC');
            } else {
                $this->db->order_by($this->table . '.id_pengajuan_pembelian_non_investasi', 'DESC');
            }
        }
    }

    public function get_datatables()
    {
        $this->db->reset_query();
        $this->db->select($this->table . '.*');
        $this->db->from($this->table);
        $this->db->where('type !=', 'investasi');
        
        // Apply role-based filtering - HANYA untuk role_id = 3 (Pengaju)
        $role_id = $this->session->userdata('role_id');
        if ($role_id == 3) { // HANYA Pengaju yang difilter berdasarkan user
            $user_id = $this->session->userdata('user_id');
            
            if (!empty($user_id)) {
                // Create a separate database instance to get user name without interfering with main query
                $db2 = $this->load->database('', TRUE);
                $user_query = $db2->get_where('user', ['user_id' => $user_id]);
                $user_name = null;
                if ($user_query->num_rows() > 0) {
                    $user_data = $user_query->row();
                    $user_name = isset($user_data->nama) ? $user_data->nama : (isset($user_data->name) ? $user_data->name : null);
                    
                    // Debug log untuk melihat nama user dari database vs session
                    log_message('debug', 'FILTER DEBUG - user_id: ' . $user_id);
                    log_message('debug', 'FILTER DEBUG - nama from db: ' . $user_name);
                }
                $db2->close();
                
                // Apply filter: prioritize created_by, fallback to pemohon
                $this->db->group_start();
                
                // Filter berdasarkan created_by yang valid
                $this->db->where($this->table . '.created_by', $user_id);
                
                // ATAU data lama dengan created_by kosong/0 DAN pemohon yang sesuai
                if (!empty($user_name)) {
                    $this->db->or_group_start();
                    $this->db->where('(' . $this->table . '.created_by IS NULL OR ' . $this->table . '.created_by = "" OR ' . $this->table . '.created_by = "0")');
                    $this->db->where($this->table . '.pemohon', $user_name);
                    $this->db->group_end();
                }
                
                $this->db->group_end();
            } else {
                $this->db->where('1=0'); // No user_id, show nothing
            }
        }
        // Role selain 3 (Admin, CPI, VP, Direktur) dapat melihat SEMUA data tanpa filter tambahan
        
        // Apply search filter
        if (isset($_POST['search']['value']) && !empty($_POST['search']['value'])) {
            $search_value = $_POST['search']['value'];
            $this->db->group_start();
            $first = true;
            foreach ($this->column_search as $item) {
                if ($first) {
                    $this->db->like($item, $search_value);
                    $first = false;
                } else {
                    $this->db->or_like($item, $search_value);
                }
            }
            $this->db->group_end();
        }
        
        // Apply ordering
        if (isset($_POST['order']) && isset($_POST['order'][0]['column'])) {
            if (isset($this->column_order[$_POST['order'][0]['column']])) {
                $this->db->order_by($this->column_order[$_POST['order'][0]['column']], $_POST['order'][0]['dir']);
            }
        } else {
            // Try to order by created_at if exists, fallback to ID
            if ($this->db->field_exists('created_at', $this->table)) {
                $this->db->order_by($this->table . '.created_at', 'DESC');
            } else {
                $this->db->order_by($this->table . '.id_pengajuan_pembelian_non_investasi', 'DESC');
            }
        }
        
        // Apply limit
        if (isset($_POST['length']) && $_POST['length'] != -1) {
            $start = isset($_POST['start']) ? (int)$_POST['start'] : 0;
            $length = (int)$_POST['length'];
            $this->db->limit($length, $start);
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
        $this->db->reset_query();
        $this->db->from($this->table);
        $this->db->where('type !=', 'investasi');
        
        // Apply role-based filtering - HANYA untuk role_id = 3 (Pengaju)
        $role_id = $this->session->userdata('role_id');
        if ($role_id == 3) { // HANYA Pengaju yang difilter berdasarkan user
            $user_id = $this->session->userdata('user_id');
            
            if (!empty($user_id)) {
                // Create a separate database instance to get user name
                $db2 = $this->load->database('', TRUE);
                $user_query = $db2->get_where('user', ['user_id' => $user_id]);
                $user_name = null;
                if ($user_query->num_rows() > 0) {
                    $user_data = $user_query->row();
                    $user_name = isset($user_data->nama) ? $user_data->nama : (isset($user_data->name) ? $user_data->name : null);
                }
                $db2->close();
                
                // Apply filter
                $where_parts = [];
                
                // If user_id is valid (not '0'), look for exact match
                if ($user_id !== '0' && $user_id !== 0) {
                    $where_parts[] = $this->table . ".created_by = '" . $this->db->escape_str($user_id) . "'";
                }
                
                // Always include fallback for data with NULL/empty/0 created_by AND matching pemohon
                if (!empty($user_name)) {
                    $where_parts[] = "((" . $this->table . ".created_by IS NULL OR " . $this->table . ".created_by = '' OR " . $this->table . ".created_by = '0') AND " . $this->table . ".pemohon = '" . $this->db->escape_str($user_name) . "')";
                }
                
                if (!empty($where_parts)) {
                    $this->db->where('(' . implode(' OR ', $where_parts) . ')');
                } else {
                    $this->db->where('1=0');
                }
            } else {
                $this->db->where('1=0');
            }
        }
        // Role selain 3 (Admin, CPI, VP, Direktur) dapat melihat SEMUA data tanpa filter tambahan
        
        // Apply search filter if exists
        if (isset($_POST['search']['value']) && !empty($_POST['search']['value'])) {
            $search_value = $_POST['search']['value'];
            $this->db->group_start();
            $first = true;
            foreach ($this->column_search as $item) {
                if ($first) {
                    $this->db->like($item, $search_value);
                    $first = false;
                } else {
                    $this->db->or_like($item, $search_value);
                }
            }
            $this->db->group_end();
        }
        
        return $this->db->count_all_results();
    }

    public function count_all()
    {
        $this->db->reset_query();
        $this->db->from($this->table);
        $this->db->where('type !=', 'investasi');
        
        // Apply role-based filtering - HANYA untuk role_id = 3 (Pengaju)
        $role_id = $this->session->userdata('role_id');
        if ($role_id == 3) { // HANYA Pengaju yang difilter berdasarkan user
            $user_id = $this->session->userdata('user_id');
            
            if (!empty($user_id)) {
                // Create a separate database instance to get user name
                $db2 = $this->load->database('', TRUE);
                $user_query = $db2->get_where('user', ['user_id' => $user_id]);
                $user_name = null;
                if ($user_query->num_rows() > 0) {
                    $user_data = $user_query->row();
                    $user_name = isset($user_data->nama) ? $user_data->nama : (isset($user_data->name) ? $user_data->name : null);
                }
                $db2->close();
                
                // Apply filter
                $where_parts = [];
                
                // If user_id is valid (not '0'), look for exact match
                if ($user_id !== '0' && $user_id !== 0) {
                    $where_parts[] = $this->table . ".created_by = '" . $this->db->escape_str($user_id) . "'";
                }
                
                // Always include fallback for data with NULL/empty/0 created_by AND matching pemohon
                if (!empty($user_name)) {
                    $where_parts[] = "((" . $this->table . ".created_by IS NULL OR " . $this->table . ".created_by = '' OR " . $this->table . ".created_by = '0') AND " . $this->table . ".pemohon = '" . $this->db->escape_str($user_name) . "')";
                }
                
                if (!empty($where_parts)) {
                    $this->db->where('(' . implode(' OR ', $where_parts) . ')');
                } else {
                    $this->db->where('1=0');
                }
            } else {
                $this->db->where('1=0');
            }
        }
        // Role selain 3 (Admin, CPI, VP, Direktur) dapat melihat SEMUA data tanpa filter tambahan
        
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
        $this->db->order_by('pr_number', 'DESC');
    }
}
}
/* End of file M_pengajuan_pembelian_non_investasi.php */
/* Location: ./application/models/M_pengajuan_pembelian_non_investasi.php */
