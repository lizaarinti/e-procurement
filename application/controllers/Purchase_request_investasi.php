<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Purchase_request_investasi extends CI_Controller
{
    public $data = [];

    public function __construct()
    {
        parent::__construct();
        is_logged_in();
        $this->load->model('M_pengajuan_pembelian_investasi', 'purchase_request_investasi');
        $this->load->model('App');
        $this->load->library('upload');
    }
    public function ajax_list()
    {
        $list = $this->purchase_request_investasi->get_datatables();
        $data = [];
        $no   = $_POST['start'];

        foreach ($list as $purchase_request_investasi) {
            $no++;
            $row = [];

            $row[] = $no;

            // --- AWAL PERUBAHAN UNTUK TOMBOL AKSI DAN APPROVAL ---
            $actions = '';
            // Tombol aksi berdasarkan role_id
            // Misalkan role_id 1 = Super Admin, role_id 2 = Admin biasa, role_id 3 = Approver
            if (in_array($this->App->aplikasi()['role_id'], [1, 2])) {
                $id        = "'" . encrypt_url($purchase_request_investasi->id_pengajuan_pembelian_investasi) . "'";
                $btnUpdate = '<button href="javascript:void(0)" title="Update" class="btn-xs btn-primary waves-effect waves-light mr-1" %s onclick="update_investasi(' . $id . ')"><i class="fas fa-edit"></i> Update </button>';
                $btnDelete = '<button href="javascript:void(0)" title="Hapus" class="btn-xs btn-danger waves-effect waves-light" %s onclick="deletedatainvestasi(' . $id . ')"><i class="fas fa-trash"></i> Delete </button>';

                switch ($purchase_request_investasi->status) {
                    case 'diproses':
                    case 'disetujui':
                        $actions .= sprintf($btnUpdate, 'disabled') . sprintf($btnDelete, 'disabled');
                        break;
                    case 'ditolak':
                        $actions .= sprintf($btnUpdate, '') . sprintf($btnDelete, 'disabled');
                        break;
                    case 'direview':
                        $actions .= sprintf($btnUpdate, '') . sprintf($btnDelete, '');
                        break;
                }
                // $actions .= sprintf($btnUpdate, '') . sprintf($btnDelete, '');
            }

            // Tombol Approval untuk role_id 3 (Approver)
            // Tombol ini hanya muncul jika status pengajuan adalah 'diproses' atau 'direview'
            if (in_array($this->App->aplikasi()['role_id'], [3, 4])) {
                if ($purchase_request_investasi->status == 'diproses' || $purchase_request_investasi->status == 'direview') {
                    $actions .= '<a href="javascript:void(0)" title="Approval" class="btn-xs btn-success waves-effect waves-light" onclick="submit_approval_status_investasi(' . "'" . encrypt_url($purchase_request_investasi->id_pengajuan_pembelian_investasi) . "'" . ')"><i class="fas fa-check-circle"></i> Approval </a>';
                } else {
                    $actions .= $purchase_request_investasi->status == 'disetujui'
                    ? '<span class="badge badge-success">Disetujui</span>'
                    : '<span class="badge badge-danger">Ditolak</span>';

                }
            }
            $row[] = $actions; // Kolom Aksi (bisa berisi Update, Delete, atau Approval)
                               // --- AKHIR PERUBAHAN UNTUK TOMBOL AKSI DAN APPROVAL ---

            $row[] = '<a href="javascript:void(0)" onclick="show_detail(\'' . encrypt_url($purchase_request_investasi->id_pengajuan_pembelian_investasi) . '\')" title="Detail Purchase Request" class="btn-xs btn-info waves-effect waves-light"><i class="fas fa-users"></i> Detail </a>';
            // --- AWAL PENAMBAHAN KOLOM STATUS ---
            $status_badge = '';
            switch (strtolower($purchase_request_investasi->status)) { // strtolower untuk konsistensi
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
                    $status_badge = '<span class="badge badge-secondary">' . ucfirst($purchase_request_investasi->status) . '</span>';
            }
            $row[] = $status_badge; // Kolom Status baru
                                    // --- AKHIR PENAMBAHAN KOLOM STATUS ---

            $row[] = $purchase_request_investasi->pr_number;
            $row[] = $purchase_request_investasi->perusahaan;

            $row[] = $purchase_request_investasi->investasi;
            $row[] = $purchase_request_investasi->id_klasifikasi;
            $row[] = $purchase_request_investasi->sifat;
            $row[] = $purchase_request_investasi->nilai_investasi;
            $row[] = $purchase_request_investasi->wilayah_operasi;
            $row[] = $purchase_request_investasi->file_fsnbd;

            $data[] = $row;
        }

        $output = [
            "draw"            => $_POST['draw'],
            "recordsTotal"    => $this->purchase_request_investasi->count_all(),
            "recordsFiltered" => $this->purchase_request_investasi->count_filtered(),
            "data"            => $data,
        ];
        echo json_encode($output);
    }

    private function generate_id_pengajuan_pembelian_investasi()
    {
        $ci       = get_instance();
        $query    = "SELECT MAX(CAST((substr(id_pengajuan_pembelian_investasi,4)) as unsigned)) as maxKode from pengajuan_pembelian_investasi";
        $data     = $ci->db->query($query)->row();
        $kode     = $data->maxKode;
        $kodeBaru = $kode + 1;
        $id       = 'BK_' . $kodeBaru;
        return $id;
    }

    public function insert()
    {
        $post         = $this->input->post();
        $id_pengajuan = $this->generate_id_pengajuan_pembelian_investasi();
        $file_name    = '';

        if (! empty($_FILES['file_fsnbd']['name'])) {
            $config['upload_path']   = "./image/memo";
            $config['allowed_types'] = 'jpg|jpeg|png|pdf|docx|xlsx';
            $config['max_size']      = 2048; // dalam KB (2MB)

            $this->load->library('upload', $config);
            $this->upload->initialize($config);
            if (! $this->upload->do_upload('file_fsnbd')) {
                echo json_encode([
                    'status'  => false,
                    'message' => $this->upload->display_errors('', ''),
                ]);
                return;
            } else {
                $upload_data = $this->upload->data();
                $file_name   = $upload_data['file_name'];

            }
        } else {
            echo json_encode([
                'status'  => false,
                'message' => 'File belum dipilih.',
            ]);
            return;
        }

        $data = [
            'id_pengajuan_pembelian_investasi' => $id_pengajuan,
            'perusahaan'                       => $post['perusahaan'] ?? '',
            'direktur'                         => $post['direktur'] ?? '',
            'nik'                              => $post['nik'] ?? '',
            'investasi'                        => $post['investasi'] ?? '',
            'id_klasifikasi'                   => $post['klasifikasi'] ?? '',
            'sifat'                            => $post['sifat'] ?? '',
            'nilai_investasi'                  => $post['nilai_investasi'] ?? 0,
            'wilayah_operasi'                  => $post['wilayah_operasi'] ?? '',
            'unit_bisnis'                      => $post['unit_bisnis'] ?? '',
            'justifikasi'                      => $post['justifikasi'] ?? '',
            'pajak'                            => $post['pajak'] ?? '',
            'unit_layanan'                     => $post['unit_layanan'] ?? '',
            'tahun_anggaran'                   => $post['tahun_anggaran'] ?? '',
            'file_fsnbd'                       => $upload_data['file_name'] ?? '',
            'equity'                           => $post['equity'] ?? '',
            'kurs'                             => $post['kurs'] ?? '',
            'interest_rate'                    => $post['interest_rate'] ?? '',
            'usia_ekonomis'                    => $post['usia_ekonomis'] ?? '',
            'company_tax'                      => $post['company_tax'] ?? '',
            'jumlah_unit'                      => $post['jumlah_unit'] ?? '',
            'waktu_pengerjaan'                 => $post['waktu_pengerjaan'] ?? '',
            'bagian'                           => $post['bagian'] ?? '',
            'mata_anggaran'                    => $post['mata_anggaran'] ?? '',
            'pr_number'                        => $post['pr_number'] ?? '',
            'jenis_pengadaan'                  => $post['jenis_pengadaan'] ?? '',
            'status'                           => 'diproses',
        ];

        $insert_header = $this->purchase_request_investasi->insert($data);

        // DEBUG: tampilkan payload response
        echo json_encode([
            "status"      => true,
            "message"     => "Data berhasil disimpan",
            "data_header" => $data,
        ]);
    }

    public function get_by_id($id_encrypted)
    {
        $id   = decrypt_url($id_encrypted);
        $data = $this->purchase_request_investasi->get_by_id($id);

        echo json_encode($data);
    }

    public function update()
    {
        $id = $this->input->post('id_pengajuan_pembelian_investasi');

        if (! empty($_FILES['file_fsnbd']['name'])) {
            $config['upload_path']   = "./image/memo";
            $config['allowed_types'] = 'jpg|jpeg|png|pdf|docx|xlsx';
            $config['max_size']      = 2048; // dalam KB (2MB)

            $this->load->library('upload', $config);
            $this->upload->initialize($config);
            if (! $this->upload->do_upload('file_fsnbd')) {
                echo json_encode([
                    'status'  => false,
                    'message' => $this->upload->display_errors('', ''),
                ]);
                return;
            } else {
                $upload_data = $this->upload->data();
                $file_name   = $upload_data['file_name'];

            }
        } else {
            echo json_encode([
                'status'  => false,
                'message' => 'File belum dipilih.',
            ]);
            return;
        }

        $data = [
            'pr_number'        => $this->input->post('pr_number'),
            'jenis_pengadaan'  => $this->input->post('jenis_pengadaan'),
            'perusahaan'       => $this->input->post('perusahaan'),
            'unit_bisnis'      => $this->input->post('unit_bisnis'),
            'direktur'         => $this->input->post('direktur'),
            'nik'              => $this->input->post('nik'),
            'investasi'        => $this->input->post('investasi'),
            'nilai_investasi'  => $this->input->post('nilai_investasi'),
            'pajak'            => $this->input->post('pajak'),
            'equity'           => $this->input->post('equity'),
            'kurs'             => $this->input->post('kurs'),
            'interest_rate'    => $this->input->post('interest_rate'),
            'usia_ekonomis'    => $this->input->post('usia_ekonomis'),
            'company_tax'      => $this->input->post('company_tax'),
            'id_klasifikasi'   => $this->input->post('klasifikasi'),
            'sifat'            => $this->input->post('sifat'),
            'jumlah_unit'      => $this->input->post('jumlah_unit'),
            'waktu_pengerjaan' => $this->input->post('waktu_pengerjaan'),
            'bagian'           => $this->input->post('bagian'),
            'unit_layanan'     => $this->input->post('unit_layanan'),
            'mata_anggaran'    => $this->input->post('mata_anggaran'),
            'tahun_anggaran'   => $this->input->post('tahun_anggaran'),
            'wilayah_operasi'  => $this->input->post('wilayah_operasi'),
            'justifikasi'      => $this->input->post('justifikasi'),
            'file_fsnbd'       => $upload_data['file_name'] ?? '',
        ];

        // Penanganan file upload
        $updated = $this->purchase_request_investasi->update($id, "pengajuan_pembelian_investasi", $data);

        if ($updated) {
            echo json_encode(["status" => true, "message" => "Data berhasil diperbarui"]);
        } else {
            echo json_encode(["status" => false, "message" => "Gagal memperbarui data"]);
        }
    }

    public function delete()
    {
        $id = str_replace("'", "", $this->input->post('id'));
        $this->purchase_request_investasi->delete(decrypt_url($id), 'pengajuan_pembelian_investasi');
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
        $this->purchase_request_investasi->update($id, 'pengajuan_pembelian_investasi', $data);
        echo json_encode(["status" => true]);
    }

    // TAMBAHKAN FUNGSI BARU INI:
    public function update_status()
    {
                                                      // Pastikan hanya role yang berhak (misal role_id 3) yang bisa akses
        if ($this->App->aplikasi()['role_id'] != 4) { // Sesuaikan role_id jika berbeda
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
            $updated = $this->purchase_request_investasi->update($id, 'pengajuan_pembelian_investasi', $data_update);

            if ($updated) {
                echo json_encode(["status" => true, "message" => "Status berhasil diperbarui menjadi '" . ucfirst($new_status) . "'"]);
            } else {
                echo json_encode(["status" => false, "message" => "Gagal memperbarui status di database.", "data" => $data_update]);
            }

        } catch (Exception $e) {
            log_message('error', 'Error pada Purchase_request/update_status: ' . $e->getMessage() . ' | Encrypted ID: ' . $id_encrypted);
            echo json_encode(["status" => false, "message" => "Terjadi kesalahan internal: " . $e->getMessage()]);
        }
    }
    

}
