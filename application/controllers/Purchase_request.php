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
        $this->load->library('upload');
        $this->load->library('encryption');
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

    public function create_non_investasi()
    {

        $this->data['title'] = 'Form PR - ' . ucfirst($jenis);
        $this->data['jenis'] = $jenis;
        $this->data['app']   = $this->App->aplikasi();

        // Ganti strip ke underscore agar sesuai dengan nama file
        $view_name = 'form_' . str_replace('-', '_', $jenis);
        $this->load->view('pengaju/purchase_request/' . $view_name, $this->data);
    }

    public function ajax_list()
    {
        $list = $this->purchase_request->get_datatables();
        $data = [];
        $no   = $_POST['start'];
        foreach ($list as $purchase_request_item) { // Mengganti nama variabel agar tidak konflik
            $no++;
            $row = [];

            $row[] = $no;

            // --- AWAL PERUBAHAN UNTUK TOMBOL AKSI DAN APPROVAL ---
            $actions = '';
            // Tombol aksi berdasarkan role_id
            // Misalkan role_id 1 = Super Admin, role_id 2 = Admin biasa, role_id 3 = Approver
            if (in_array($this->App->aplikasi()['role_id'], [1, 2, 3])) {
                $id_encrypted = encrypt_url($purchase_request_item->id_pengajuan_pembelian_non_investasi);
                $btnUpdate = '<button type="button" title="Update" class="btn-xs btn-primary waves-effect waves-light mr-1" %s onclick="update_data(\'' . $id_encrypted . '\')"><i class="fas fa-edit"></i> Update </button>';
                $btnDelete = '<button type="button" title="Hapus" class="btn-xs btn-danger waves-effect waves-light" %s onclick="deletedata(\'' . $id_encrypted . '\')"><i class="fas fa-trash"></i> Delete </button>';

                switch ($purchase_request_item->status) {
                    case 'disetujui':
                        $actions .= sprintf($btnUpdate, 'disabled') . sprintf($btnDelete, 'disabled');
                        break;
                    case 'ditolak':
                        $actions .= sprintf($btnUpdate, '') . sprintf($btnDelete, 'disabled');
                        break;
                    case 'diproses':
                    case 'direview':
                        $actions .= sprintf($btnUpdate, '') . sprintf($btnDelete, '');
                        break;
                }
            }

            // Tombol Approval untuk role_id 3 (Approver)
            // Tombol ini hanya muncul jika status pengajuan adalah 'diproses' atau 'direview'
            if (in_array($this->App->aplikasi()['role_id'], [4])) {
                if ($purchase_request_item->status == 'diproses' || $purchase_request_item->status == 'direview') {
                    $actions .= '<a href="javascript:void(0)" title="Approval" class="btn-xs btn-success waves-effect waves-light" onclick="show_approval_modal(' . "'" . encrypt_url($purchase_request_item->id_pengajuan_pembelian_non_investasi) . "'" . ')"><i class="fas fa-check-circle"></i> Approval </a>';
                } else {
                    $actions .= $purchase_request_item->status == 'disetujui'
                        ? '<span class="badge badge-success">Disetujui</span>'
                        : '<span class="badge badge-danger">Ditolak</span>';
                }
            }
            $row[] = $actions; // Kolom Aksi (bisa berisi Update, Delete, atau Approval)
            // --- AKHIR PERUBAHAN UNTUK TOMBOL AKSI DAN APPROVAL ---

            $row[] = '<a href="javascript:void(0)" onclick="show_detail(\'' . encrypt_url($purchase_request_item->id_pengajuan_pembelian_non_investasi) . '\')" title="Detail Purchase Request" class="btn-xs btn-info waves-effect waves-light"><i class="fas fa-users"></i> Detail </a>';
            // --- AWAL PENAMBAHAN KOLOM STATUS ---
            $status_badge = '';
            switch (strtolower($purchase_request_item->status)) { // strtolower untuk konsistensi
                case 'diproses':
                    $status_badge = '<span class="badge badge-warning">Diproses</span>';
                    break;
                case 'direview':
                    $status_badge = '<span class="badge badge-info">Direview</span>';
                    break;
                case 'disetujui':
                    $status_badge = '<span class="badge badge-success">Disetujui</span>';
                    break;
                case 'ditolak':
                    $status_badge = '<span class="badge badge-danger">Ditolak</span>';
                    break;
                default:
                    $status_badge = '<span class="badge badge-secondary">' . ucfirst($purchase_request_item->status) . '</span>';
            }
            $row[] = $status_badge; // Kolom Status baru
            // --- AKHIR PENAMBAHAN KOLOM STATUS ---

            $row[] = $purchase_request_item->location;
            $row[] = $purchase_request_item->address;
            $row[] = $purchase_request_item->delivery_date;
            $row[] = $purchase_request_item->no_order;
            $row[] = $purchase_request_item->order_text;
            $row[] = $purchase_request_item->pr_number;
            $row[] = $purchase_request_item->document_date;
            $row[] = $purchase_request_item->recepient;
            $row[] = $purchase_request_item->requisitioner;
            $row[] = $purchase_request_item->pemohon;
            $row[] = $purchase_request_item->jabatan_pemohon;
            $row[] = $purchase_request_item->penyetuju;
            $row[] = $purchase_request_item->jabatan_penyetuju;

            $data[] = $row;
        }

        $output = [
            "draw"            => $_POST['draw'],
            "recordsTotal"    => $this->purchase_request->count_all(),
            "recordsFiltered" => $this->purchase_request->count_filtered(),
            "data"            => $data,
        ];
        echo json_encode($output);
    }

    private function generate_id_pengajuan_pembelian_non_investasi()
    {
        $ci       = get_instance();
        $query    = "SELECT MAX(CAST((substr(id_pengajuan_pembelian_non_investasi,4)) as unsigned)) as maxKode from pengajuan_pembelian_non_investasi";
        $data     = $ci->db->query($query)->row();
        $kode     = $data->maxKode;
        $kodeBaru = $kode + 1;
        $id       = 'BK_' . $kodeBaru;
        return $id;
    }

    public function insert()
    {
        ini_set('upload_max_filesize', '10M');
        ini_set('post_max_size', '12M');
        ini_set('memory_limit', '256M');
        ini_set('max_execution_time', 300);

        $post = $this->input->post();
        $id_pengajuan = $this->generate_id_pengajuan_pembelian_non_investasi();
        $file_name = '';

        if (!empty($_FILES['berkas_memo']['name'])) {
            $config['upload_path'] = "./uploads/non_investasi/";
            $config['allowed_types'] = 'jpg|jpeg|png|pdf|docx|xlsx';
            $config['max_size'] = 10240; // 10MB dalam KB (ubah dari 2048)
            $config['encrypt_name'] = FALSE;

            $this->load->library('upload', $config);
            $this->upload->initialize($config);

            if (!$this->upload->do_upload('berkas_memo')) {
                echo json_encode([
                    'status' => false,
                    'message' => $this->upload->display_errors('', ''),
                    'debug' => [
                        'max_size_config' => $config['max_size'],
                        'file_size' => $_FILES['berkas_memo']['size'] ?? 0,
                        'upload_max_filesize' => ini_get('upload_max_filesize'),
                        'post_max_size' => ini_get('post_max_size')
                    ]
                ]);
                return;
            } else {
                $upload_data = $this->upload->data();
                $ext = pathinfo($upload_data['file_name'], PATHINFO_EXTENSION);
                $timestamp = date('Ymd_His');
                $new_filename = 'memo_' . $timestamp . '.' . $ext;

                rename($upload_data['full_path'], $upload_data['file_path'] . $new_filename);
                $file_name = $new_filename;
            }
        }

        $data = [
            'id_pengajuan_pembelian_non_investasi' => $id_pengajuan,
            'pr_number'                            => $post['pr_number'] ?? '',
            'jenis_pengadaan'                      => $post['jenis_pengadaan'] ?? '',
            'document_date'                        => $post['document_date'] ?? date('Y-m-d'),
            'delivery_date'                        => $post['delivery_date'] ?? date('Y-m-d'),
            'recepient'                            => $post['recepient'] ?? '',
            'requisitioner'                        => $post['requisitioner'] ?? '',
            'no_order'                             => $post['no_order'] ?? '',
            'order_text'                           => $post['order_text'] ?? '',
            'location'                             => $post['location'] ?? '',
            'address'                              => $post['address'] ?? '',
            'pemohon'                              => $post['pemohon_nama'] ?? '',
            'jabatan_pemohon'                      => $post['jabatan_pemohon'] ?? '',
            'penyetuju'                            => $post['penyetuju_nama'] ?? '',
            'jabatan_penyetuju'                    => $post['jabatan_penyetuju'] ?? '',
            'status'                               => $post['type_investasi'] ?? '' == 'investasi' ? 'disetujui' : 'diproses',
            'total_pengajuan'                      => 1,
            'memo'                                 => $file_name ?? '',
            'type'                                 => $post['type_investasi'] ?? 'non_investasi',

            // PERBAIKAN: Logic untuk ID investasi yang benar
            'id_pengajuan_pembelian_investasi'     => !empty($post['id_pengajuan_pembelian_investasi_keekonomian'])
                ? decrypt_url($post['id_pengajuan_pembelian_investasi_keekonomian'])
                : null,
        ];
        $insert_header = $this->purchase_request->insert($data);

        // DEBUG: apakah insert header berhasil?
        if (! $insert_header) {
            echo json_encode([
                "status"  => false,
                "message" => "Gagal menyimpan data header",
                "debug"   => $this->db->error(),
            ]);
            return;
        }

        if (! isset($post['item']) || ! is_array($post['item'])) {
            echo json_encode([
                "status"  => false,
                "message" => "Data item tidak valid.",
                "debug"   => $post,
            ]);
            return;
        }

        $query    = "SELECT MAX(CAST(SUBSTR(id_pengajuan_pembelian_non_investasi_item, 4) AS UNSIGNED)) as maxKode FROM pengajuan_pembelian_non_investasi_item";
        $dataKode = $this->db->query($query)->row();
        $lastKode = $dataKode->maxKode ?? 0;

        $items = [];
        for ($i = 0; $i < count($post['item']); $i++) {
            if (empty($post['item'][$i]) && empty($post['material_number'][$i])) {
                continue;
            }

            // Cari ID unik (hindari duplikat)
            do {
                $lastKode++;
                $newId = 'BKK_' . $lastKode;
                $cek   = $this->db->get_where('pengajuan_pembelian_non_investasi_item', ['id_pengajuan_pembelian_non_investasi_item' => $newId])->row();
            } while ($cek);

            $items[] = [
                'id_pengajuan_pembelian_non_investasi_item' => $newId,
                'id_pengajuan_pembelian_non_investasi'      => $id_pengajuan,
                'item'                                      => $post['item'][$i],
                'material_number'                           => $post['material_number'][$i],
                'description'                               => $post['description'][$i],
                'qty'                                       => $post['qty'][$i],
                'unit'                                      => $post['unit'][$i],
                'price'                                     => $post['price'][$i],
                'currency'                                  => $post['currency'][$i],
                'note'                                      => $post['note'][$i] ?? null,
            ];
        }

        if (! empty($items)) {
            $insert_items = $this->db->insert_batch('pengajuan_pembelian_non_investasi_item', $items);

            // DEBUG: jika gagal simpan item
            if (! $insert_items) {
                echo json_encode([
                    "status"  => false,
                    "message" => "Gagal menyimpan detail item.",
                    "debug"   => $this->db->error(),
                ]);
                return;
            }
        }

        $query1    = "SELECT MAX(CAST(SUBSTR(id_rekanan, 4) AS UNSIGNED)) as maxKode FROM pengajuan_pembelian_non_investasi_rekan";
        $dataKode  = $this->db->query($query1)->row();
        $lastKode1 = $dataKode->maxKode ?? 0;

        $items1 = [];
        for ($i = 0; $i < count($post['nameRekanan']); $i++) {
            if (empty($post['nameRekanan'][$i])) {
                continue;
            }

            // Cari ID unik (hindari duplikat)
            do {
                $lastKode1++;
                $newId = 'RKK_' . $lastKode1;
                $cek   = $this->db->get_where('pengajuan_pembelian_non_investasi_rekan', ['id_rekanan' => $newId])->row();
            } while ($cek);

            $items1[] = [
                'id_rekanan'                           => $newId,
                'id_pengajuan_pembelian_non_investasi' => $id_pengajuan,
                'name'                                 => $post['nameRekanan'][$i] ?? null,
            ];
        }

        if (! empty($items1)) {
            $insert_items = $this->db->insert_batch('pengajuan_pembelian_non_investasi_rekan', $items1);

            // DEBUG: jika gagal simpan item
            if (! $insert_items) {
                echo json_encode([
                    "status"  => false,
                    "message" => "Gagal menyimpan detail item.",
                    "debug"   => $this->db->error(),
                ]);
                return;
            }
        }

        // DEBUG: tampilkan payload response
        echo json_encode([
            "status"      => true,
            "message"     => "Data berhasil disimpan",
            "data_header" => $data,
            "data_items"  => $items,
        ]);
    }

    public function get_by_id($id_encrypted)
    {
        $id            = decrypt_url($id_encrypted);
        $data          = $this->purchase_request->get_by_id($id);
        $data->items   = $this->db->get_where('pengajuan_pembelian_non_investasi_item', ['id_pengajuan_pembelian_non_investasi' => $id])->result();
        $data->rekanan = $this->db->get_where('pengajuan_pembelian_non_investasi_rekan', ['id_pengajuan_pembelian_non_investasi' => $id])->result();

        echo json_encode($data);
    }

    public function update()
    {
        $this->_validate();

        $id   = str_replace("'", "", $this->input->post('id_pengajuan_pembelian_non_investasi'));
        $post = $this->input->post();

        $status_pengajuan = $this->db->get_where('pengajuan_pembelian_non_investasi', ['id_pengajuan_pembelian_non_investasi' => $id])->row()->status;
        $total_pengajuan  = $this->db->get_where('pengajuan_pembelian_non_investasi', ['id_pengajuan_pembelian_non_investasi' => $id])->row()->total_pengajuan;

        if ($status_pengajuan == 'ditolak') {
            $status_pengajuan = "diproses";
            $total_pengajuan  = $total_pengajuan + 1;
        }

        $data = [
            'pr_number'         => str_replace("'", "", $post['pr_number']),
            'document_date'     => str_replace("'", "", $post['document_date']),
            'delivery_date'     => str_replace("'", "", $post['delivery_date']),
            'no_order'          => str_replace("'", "", $post['no_order']),
            'jenis_pengadaan'   => str_replace("'", "", $post['jenis_pengadaan']),
            'order_text'        => str_replace("'", "", $post['order_text']),
            'location'          => str_replace("'", "", $post['location']),
            'address'           => str_replace("'", "", $post['address']),
            'pemohon'           => str_replace("'", "", $post['pemohon_nama']),
            'jabatan_pemohon'   => str_replace("'", "", $post['jabatan_pemohon']),
            'penyetuju'         => str_replace("'", "", $post['penyetuju_nama']),
            'jabatan_penyetuju' => str_replace("'", "", $post['jabatan_penyetuju']),
            'recepient'         => str_replace("'", "", $post['recepient']),
            'requisitioner'     => str_replace("'", "", $post['requisitioner']),
            'status'            => str_replace("'", "", $status_pengajuan),
            'total_pengajuan'   => str_replace("'", "", $total_pengajuan),
        ];

        // Update data utama
        $this->purchase_request->update($id, 'pengajuan_pembelian_non_investasi', $data);

        // Hapus item lama
        $this->db->where('id_pengajuan_pembelian_non_investasi', $id);
        $this->db->delete('pengajuan_pembelian_non_investasi_item');

        // Generate dan insert item baru dengan id otomatis
        $query    = "SELECT MAX(CAST(SUBSTR(id_pengajuan_pembelian_non_investasi_item, 5) AS UNSIGNED)) as maxKode FROM pengajuan_pembelian_non_investasi_item";
        $dataKode = $this->db->query($query)->row();
        $lastKode = $dataKode->maxKode ?? 0;

        $items = [];
        for ($i = 0; $i < count($post['item']); $i++) {
            if (empty($post['item'][$i]) && empty($post['material_number'][$i])) {
                continue;
            }

            // Cari ID unik (hindari duplikat)
            do {
                $lastKode++;
                $newId = 'BKK_' . $lastKode;
                $cek   = $this->db->get_where('pengajuan_pembelian_non_investasi_item', ['id_pengajuan_pembelian_non_investasi_item' => $newId])->row();
            } while ($cek);

            $items[] = [
                'id_pengajuan_pembelian_non_investasi_item' => $newId,
                'id_pengajuan_pembelian_non_investasi'      => $id,
                'item'                                      => $post['item'][$i],
                'material_number'                           => $post['material_number'][$i],
                'description'                               => $post['description'][$i],
                'qty'                                       => $post['qty'][$i],
                'unit'                                      => $post['unit'][$i],
                'price'                                     => $post['price'][$i],
                'currency'                                  => $post['currency'][$i],
                'note'                                      => $post['note'][$i],
            ];
        }

        if (count($items) > 0) {
            $this->db->insert_batch('pengajuan_pembelian_non_investasi_item', $items);
        }

        // Hapus rekanan lama
        $this->db->where('id_pengajuan_pembelian_non_investasi', $id);
        $this->db->delete('pengajuan_pembelian_non_investasi_rekan');

        // Generate id otomatis untuk rekanan, format misal RKN_1, RKN_2, ...
        $queryRekan    = "SELECT MAX(CAST(SUBSTR(id_rekanan, 5) AS UNSIGNED)) as maxKodeRekan FROM pengajuan_pembelian_non_investasi_rekan";
        $dataKodeRekan = $this->db->query($queryRekan)->row();
        $lastKodeRekan = $dataKodeRekan->maxKodeRekan ?? 0;

        $rekanans = [];
        if (isset($post['nameRekanan']) && is_array($post['nameRekanan'])) {
            foreach ($post['nameRekanan'] as $nama) {
                if (empty($nama)) {
                    continue;
                }

                do {
                    $lastKodeRekan++;
                    $newIdRekan = 'RKN_' . $lastKodeRekan;
                    $cekRekan   = $this->db->get_where('pengajuan_pembelian_non_investasi_rekan', ['id_rekanan' => $newIdRekan])->row();
                } while ($cekRekan);

                $rekanans[] = [
                    'id_rekanan'                           => $newIdRekan,
                    'id_pengajuan_pembelian_non_investasi' => $id,
                    'name'                                 => $nama,
                ];
            }
        }

        if (count($rekanans) > 0) {
            $this->db->insert_batch('pengajuan_pembelian_non_investasi_rekan', $rekanans);
        }

        echo json_encode(["status" => true]);
    }

    public function delete()
    {
        $id = str_replace("'", "", $this->input->post('id'));
        $this->purchase_request->delete(decrypt_url($id), 'pengajuan_pembelian_non_investasi');
        echo json_encode(["status" => true]);
    }

    private function _validate()
    {
        $data                 = [];
        $data['error_string'] = [];
        $data['inputerror']   = [];
        $data['status']       = true;

        if ($this->input->post('document_date') == '') {
            $data['inputerror'][]   = 'document_date';
            $data['error_string'][] = 'Tanggal dokumen tidak boleh kosong';
            $data['status']         = false;
        }

        if ($this->input->post('delivery_date') == '') {
            $data['inputerror'][]   = 'delivery_date';
            $data['error_string'][] = 'Tanggal pengiriman tidak boleh kosong';
            $data['status']         = false;
        }

        if ($this->input->post('location') == '') {
            $data['inputerror'][]   = 'location';
            $data['error_string'][] = 'Lokasi tidak boleh kosong';
            $data['status']         = false;
        }

        // Tambahkan validasi lain sesuai kebutuhan...

        if ($data['status'] === false) {
            echo json_encode($data);
            exit();
        }
    }

    // untuk approval user
    public function approval()
    {
        $id   = str_replace("'", "", $this->input->post('id'));
        $data = [
            'status' => str_replace("'", "", $post['status']),
        ];
        $this->purchase_request->update($id, 'pengajuan_pembelian_non_investasi', $data);
        echo json_encode(["status" => true]);
    }

    // TAMBAHKAN FUNGSI BARU INI:
    public function update_status()
    {
        // Pastikan hanya role yang berhak (misal role_id 3) yang bisa akses
        if ($this->App->aplikasi()['role_id'] != 3) { // Sesuaikan role_id jika berbeda
            echo json_encode(["status" => false, "message" => "Anda tidak memiliki hak akses untuk aksi ini."]);
            return;
        }

        $id_encrypted     = $this->input->post('id_pengajuan');     // Ambil ID yang di-encrypt dari AJAX
        $new_status       = $this->input->post('status');           // Ambil status baru dari AJAX
        $catatan_approval = $this->input->post('catatan_approval'); // Ambil status baru dari AJAX

        json_encode(["status" => false, "message" => $new_status]);
        if (empty($id_encrypted) || empty($new_status)) {
            echo json_encode(["status" => false, "message" => "Data tidak lengkap (ID atau status kosong)."]);
            return;
        }

        // Validasi status yang diperbolehkan
        $allowed_statuses = ['direview', 'disetujui', 'ditolak'];
        if (! in_array(strtolower($new_status), $allowed_statuses)) { // strtolower untuk konsistensi
            echo json_encode(["status" => false, "message" => "Status tidak valid."]);
            return;
        }

        try {
            $id = decrypt_url($id_encrypted); // Dekripsi ID
            if (! $id) {
                // Gagal dekripsi bisa karena ID salah atau kunci enkripsi berbeda
                log_message('error', 'Gagal dekripsi ID pada update_status. Encrypted ID: ' . $id_encrypted);
                echo json_encode(["status" => false, "message" => "ID pengajuan tidak valid atau tidak dapat didekripsi."]);
                return;
            }

            if ($new_status === 'ditolak' && empty($catatan_approval)) {
                echo json_encode(["status" => false, "message" => "Anda perlu menyertakan catatan penolakan."]);
                return;
            }

            $catatan_approval = $new_status == "ditolak" ? $catatan_approval : "-";
            $data_update      = [
                'status'  => strtolower($new_status),       // Simpan status dalam huruf kecil
                'catatan' => strtolower($catatan_approval), // Simpan status dalam huruf kecil
                // Anda bisa menambahkan kolom lain jika perlu, misal:
                // 'approved_by_user_id' => $this->session->userdata('user_id'),
                // 'approval_timestamp' => date('Y-m-d H:i:s'),
            ];

            // Panggil model untuk update. Diasumsikan model->update mengembalikan true/false
            $updated = $this->purchase_request->update($id, 'pengajuan_pembelian_non_investasi', $data_update);

            if ($updated) {
                echo json_encode(["status" => true, "message" => "Status berhasil diperbarui menjadi '" . ucfirst($new_status) . "'"]);
            } else {
                echo json_encode(["status" => false, "message" => "Gagal memperbarui status di database."]);
            }
        } catch (Exception $e) {
            log_message('error', 'Error pada Purchase_request/update_status: ' . $e->getMessage() . ' | Encrypted ID: ' . $id_encrypted);
            echo json_encode(["status" => false, "message" => "Terjadi kesalahan internal: " . $e->getMessage()]);
        }
    }

    // =======================================================
    // TAMBAHKAN METHOD-METHOD INI KE CONTROLLER Purchase_request YANG SUDAH ADA
    // Jangan buat file baru, copy paste method-method ini ke dalam class Purchase_request
    // =======================================================

    /**
     * Generate tender dari PR yang sudah disetujui
     */
    public function generate_tender($id_pr)
    {
        // Check user permission (admin atau approver)
        if (!in_array($this->session->userdata('role_id'), [1, 2, 3])) {
            $response = array(
                'status' => 'error',
                'message' => 'Anda tidak memiliki permission untuk generate tender'
            );
            echo json_encode($response);
            return;
        }

        // Load tender model
        $this->load->model('M_tender');

        // Get PR data
        $pr = $this->purchase_request->get_by_id($id_pr);

        if (!$pr) {
            $response = array(
                'status' => 'error',
                'message' => 'Purchase Request tidak ditemukan'
            );
            echo json_encode($response);
            return;
        }

        // Check if PR is approved
        if ($pr->status !== 'disetujui') {
            $response = array(
                'status' => 'error',
                'message' => 'Purchase Request belum disetujui, tidak bisa generate tender'
            );
            echo json_encode($response);
            return;
        }

        // Check if tender already exists
        $existing_tender = $this->M_tender->get_by_pr_id($id_pr);
        if ($existing_tender) {
            $response = array(
                'status' => 'info',
                'message' => 'Tender sudah pernah dibuat untuk PR ini',
                'tender_id' => $existing_tender->id_tender,
                'tender_number' => $existing_tender->tender_number
            );
            echo json_encode($response);
            return;
        }

        // Generate new tender
        $tender_id = $this->M_tender->generate_from_pr($id_pr, $this->session->userdata('user_id'));

        if ($tender_id) {
            $tender = $this->M_tender->get_by_id($tender_id);
            $response = array(
                'status' => 'success',
                'message' => 'Tender berhasil dibuat',
                'tender_id' => $tender_id,
                'tender_number' => $tender->tender_number
            );
        } else {
            $response = array(
                'status' => 'error',
                'message' => 'Gagal membuat tender'
            );
        }

        echo json_encode($response);
    }

    /**
     * View tender details
     */
    public function view_tender($id_tender)
    {
        $this->load->model('M_tender');

        $tender = $this->M_tender->get_by_id($id_tender);

        if (!$tender) {
            show_404();
        }

        $data['title'] = 'Detail Tender';
        $data['tender'] = $tender;

        // Load view sesuai dengan template yang Anda gunakan
        $this->load->view('purchase_request/tender_detail', $data);
    }

    /**
     * Update tender information
     */
    public function update_tender()
    {
        // Check user permission
        if (!in_array($this->session->userdata('role_id'), [1, 2, 3])) {
            $response = array(
                'status' => 'error',
                'message' => 'Anda tidak memiliki permission'
            );
            echo json_encode($response);
            return;
        }

        $this->load->model('M_tender');
        $this->load->library('form_validation');

        $this->form_validation->set_rules('id_tender', 'ID Tender', 'required|numeric');
        $this->form_validation->set_rules('title', 'Judul Tender', 'required');
        $this->form_validation->set_rules('specifications', 'Spesifikasi', 'required');

        if ($this->form_validation->run() == FALSE) {
            $response = array(
                'status' => 'error',
                'message' => validation_errors()
            );
        } else {
            $id_tender = $this->input->post('id_tender');

            $update_data = array(
                'title' => $this->input->post('title'),
                'description' => $this->input->post('description'),
                'specifications' => $this->input->post('specifications'),
                'terms_conditions' => $this->input->post('terms_conditions'),
                'estimated_budget' => $this->input->post('estimated_budget')
            );

            if ($this->M_tender->update($id_tender, $update_data)) {
                $response = array(
                    'status' => 'success',
                    'message' => 'Tender berhasil diupdate'
                );
            } else {
                $response = array(
                    'status' => 'error',
                    'message' => 'Gagal mengupdate tender'
                );
            }
        }

        echo json_encode($response);
    }

    /**
     * Publish tender to public
     */
    public function publish_tender()
    {
        // Check user permission
        if (!in_array($this->session->userdata('role_id'), [1, 2, 3])) {
            $response = array(
                'status' => 'error',
                'message' => 'Anda tidak memiliki permission'
            );
            echo json_encode($response);
            return;
        }

        $this->load->model('M_tender');
        $this->load->library('form_validation');

        $this->form_validation->set_rules('id_tender', 'ID Tender', 'required|numeric');
        $this->form_validation->set_rules('submission_deadline', 'Deadline Submission', 'required');
        $this->form_validation->set_rules('evaluation_deadline', 'Deadline Evaluation', 'required');

        if ($this->form_validation->run() == FALSE) {
            $response = array(
                'status' => 'error',
                'message' => validation_errors()
            );
        } else {
            $id_tender = $this->input->post('id_tender');

            $publish_data = array(
                'submission_deadline' => $this->input->post('submission_deadline'),
                'evaluation_deadline' => $this->input->post('evaluation_deadline'),
                'specifications' => $this->input->post('specifications'),
                'terms_conditions' => $this->input->post('terms_conditions'),
                'estimated_budget' => $this->input->post('estimated_budget')
            );

            if ($this->M_tender->publish_tender($id_tender, $publish_data)) {
                $response = array(
                    'status' => 'success',
                    'message' => 'Tender berhasil dipublikasi'
                );

                // Optional: Send notification to qualified vendors
                $this->_notify_qualified_vendors($id_tender);
            } else {
                $response = array(
                    'status' => 'error',
                    'message' => 'Gagal mempublikasi tender'
                );
            }
        }

        echo json_encode($response);
    }

    /**
     * Get tender list for admin
     */
    public function tender_list()
    {
        $this->load->model('M_tender');

        $data['title'] = 'Manajemen Tender';
        $data['tenders'] = $this->M_tender->get_all();

        // Load view sesuai dengan template yang Anda gunakan
        $this->load->view('purchase_request/tender_list', $data);
    }

    /**
     * AJAX: Get tender data for DataTables
     */
    public function ajax_tender_list()
    {
        $this->load->model('M_tender');

        $list = $this->M_tender->get_datatables();
        $data = array();
        $no = $_POST['start'];

        foreach ($list as $tender) {
            $no++;
            $row = array();
            $row[] = $no;
            $row[] = $tender->tender_number;
            $row[] = $tender->title;
            $row[] = ucfirst(str_replace('_', ' ', $tender->jenis_pengadaan));
            $row[] = $this->_get_status_badge($tender->status);
            $row[] = $tender->submission_deadline ? date('d/m/Y H:i', strtotime($tender->submission_deadline)) : '-';
            $row[] = $this->_get_tender_actions($tender);

            $data[] = $row;
        }

        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->M_tender->count_all(),
            "recordsFiltered" => $this->M_tender->count_filtered(),
            "data" => $data,
        );

        echo json_encode($output);
    }

    /**
     * Private: Get status badge for tender
     */
    private function _get_status_badge($status)
    {
        $badges = array(
            'draft' => '<span class="badge bg-secondary">Draft</span>',
            'published' => '<span class="badge bg-info">Published</span>',
            'submission_open' => '<span class="badge bg-success">Open</span>',
            'evaluation' => '<span class="badge bg-warning">Evaluation</span>',
            'awarded' => '<span class="badge bg-primary">Awarded</span>',
            'cancelled' => '<span class="badge bg-danger">Cancelled</span>'
        );

        return isset($badges[$status]) ? $badges[$status] : $status;
    }

    /**
     * Private: Get action buttons for tender
     */
    private function _get_tender_actions($tender)
    {
        $actions = '<div class="btn-group btn-group-sm">';

        // View button
        $actions .= '<a href="' . base_url('purchase_request/view_tender/' . $tender->id_tender) . '" class="btn btn-info btn-sm" title="Lihat Detail">
                    <i class="fas fa-eye"></i>
                 </a>';

        // Edit button (hanya untuk draft)
        if ($tender->status == 'draft') {
            $actions .= '<button type="button" class="btn btn-warning btn-sm" onclick="editTender(' . $tender->id_tender . ')" title="Edit">
                        <i class="fas fa-edit"></i>
                     </button>';
        }

        // Publish button (hanya untuk draft)
        if ($tender->status == 'draft') {
            $actions .= '<button type="button" class="btn btn-success btn-sm" onclick="publishTender(' . $tender->id_tender . ')" title="Publish">
                        <i class="fas fa-share"></i>
                     </button>';
        }

        // Cancel button (tidak untuk yang sudah awarded)
        if (!in_array($tender->status, ['awarded', 'cancelled'])) {
            $actions .= '<button type="button" class="btn btn-danger btn-sm" onclick="cancelTender(' . $tender->id_tender . ')" title="Cancel">
                        <i class="fas fa-times"></i>
                     </button>';
        }

        $actions .= '</div>';

        return $actions;
    }

    /**
     * Private: Notify qualified vendors about new tender
     */
    private function _notify_qualified_vendors($id_tender)
    {
        $this->load->model('M_vendor');

        $tender = $this->M_tender->get_by_id($id_tender);
        $qualified_vendors = $this->M_vendor->get_qualified_vendors($tender->jenis_pengadaan);

        // Send email notification to each qualified vendor
        // Implementation sesuai dengan email system yang Anda gunakan
        foreach ($qualified_vendors as $vendor) {
            // $this->_send_tender_notification($vendor, $tender);
        }
    }

    /**
     * Generate tender dari PR Investasi yang sudah disetujui Direktur
     */
    public function generate_tender_from_investasi($id_pr_investasi_encrypted)
    {
        // Check user permission (admin only)
        if ($this->session->userdata('role_id') != 1) {
            $response = array(
                'status' => 'error',
                'message' => 'Anda tidak memiliki permission untuk generate tender'
            );
            echo json_encode($response);
            return;
        }

        try {
            // Debug encrypted ID
            log_message('debug', 'Encrypted ID: ' . $id_pr_investasi_encrypted);

            // Decrypt ID menggunakan helper function
            $id_pr_investasi = decrypt_url($id_pr_investasi_encrypted);
            log_message('debug', 'Decrypted ID: ' . $id_pr_investasi);

            // Cari user_id berdasarkan id_pegawai dari session
            $id_pegawai = $this->session->userdata('id_pegawai');
            log_message('debug', 'ID Pegawai from session: ' . $id_pegawai);

            // Query untuk mendapatkan user_id
            $this->db->select('user_id');
            $this->db->from('user');
            $this->db->where('id_pegawai', $id_pegawai);
            $user_query = $this->db->get();

            if ($user_query->num_rows() > 0) {
                $created_by = $user_query->row()->user_id;
                log_message('debug', 'Found user_id: ' . $created_by);
            } else {
                throw new Exception('User ID tidak ditemukan untuk id_pegawai: ' . $id_pegawai);
            }

            // Validasi ID tidak kosong
            if (empty($id_pr_investasi)) {
                throw new Exception('ID PR Investasi tidak valid setelah decrypt');
            }

            // Load tender model
            $this->load->model('M_tender');

            // Generate tender
            $result = $this->M_tender->generate_from_pr_investasi($id_pr_investasi, $created_by);

            if ($result['success']) {
                $response = array(
                    'status' => 'success',
                    'message' => $result['message'],
                    'data' => array(
                        'tender_id' => $result['tender_id'],
                        'tender_number' => $result['tender_number']
                    )
                );
            } else {
                $response = array(
                    'status' => 'error',
                    'message' => $result['message']
                );
            }
        } catch (Exception $e) {
            log_message('error', 'Error generate_tender_from_investasi: ' . $e->getMessage());
            $response = array(
                'status' => 'error',
                'message' => 'Terjadi kesalahan sistem: ' . $e->getMessage()
            );
        }

        echo json_encode($response);
    }

    /**
     * Generate tender dari PR Non-Investasi (existing method, rename for clarity)
     */
    public function generate_tender_from_non_investasi($id_pr_non_investasi_encrypted)
    {
        // Check user permission (admin only)
        if ($this->session->userdata('role_id') != 1) {
            $response = array(
                'status' => 'error',
                'message' => 'Anda tidak memiliki permission untuk generate tender'
            );
            echo json_encode($response);
            return;
        }

        try {
            // Decrypt ID menggunakan helper function
            $id_pr_non_investasi = decrypt_url($id_pr_non_investasi_encrypted);

            // Cari user_id berdasarkan id_pegawai dari session
            $id_pegawai = $this->session->userdata('id_pegawai');

            // Query untuk mendapatkan user_id
            $this->db->select('user_id');
            $this->db->from('user');
            $this->db->where('id_pegawai', $id_pegawai);
            $user_query = $this->db->get();

            if ($user_query->num_rows() > 0) {
                $created_by = $user_query->row()->user_id;
            } else {
                throw new Exception('User ID tidak ditemukan untuk id_pegawai: ' . $id_pegawai);
            }

            // Load tender model
            $this->load->model('M_tender');

            // Generate tender
            $result = $this->M_tender->generate_from_pr_non_investasi($id_pr_non_investasi, $created_by);

            if ($result['success']) {
                $response = array(
                    'status' => 'success',
                    'message' => $result['message'],
                    'data' => array(
                        'tender_id' => $result['tender_id'],
                        'tender_number' => $result['tender_number']
                    )
                );
            } else {
                $response = array(
                    'status' => 'error',
                    'message' => $result['message']
                );
            }
        } catch (Exception $e) {
            log_message('error', 'Error generate_tender_from_non_investasi: ' . $e->getMessage());
            $response = array(
                'status' => 'error',
                'message' => 'Terjadi kesalahan sistem: ' . $e->getMessage()
            );
        }

        echo json_encode($response);
    }
}
