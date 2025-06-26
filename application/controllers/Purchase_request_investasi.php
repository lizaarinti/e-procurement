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
        $this->load->model('M_pengajuan_pembelian_investasi_sig', 'mppis');
        $this->load->model('M_pengajuan_pembelian_non_investasi', 'purchase_request');
        $this->load->model('M_keekonomian', 'keekonomian');
        $this->load->model('M_pengajuan_pembelian_investasi_file', 'pbif');
        $this->load->model('App');
        $this->load->library('upload');
    }

    public function ajax_list()
    {
        $list    = $this->purchase_request_investasi->get_datatables();
        $data    = [];
        $columns = ['No']; // default kolom awal
        $role    = $this->App->aplikasi()['role'];
        $no      = $_POST['start'];

        // definisi struktur kolom per role
        $role_columns = [
            'Admin'    => ['Aksi', 'Status', 'Detail', 'PR Number', 'Perusahaan', 'Investasi', 'Klasifikasi', 'Sifat', 'Nilai Investasi', 'Wilayah Operasi', 'File FSNBD'],
            'Pengaju'  => ['Aksi', 'Status', 'Detail', 'PR Number', 'Perusahaan', 'Investasi', 'Klasifikasi', 'Sifat', 'Nilai Investasi', 'Wilayah Operasi', 'File FSNBD'],
            'CPI'      => ['Aksi', 'Status', 'Detail', 'PR Number', 'Perusahaan', 'Investasi', 'Klasifikasi', 'Sifat', 'Nilai Investasi', 'Wilayah Operasi', 'File FSNBD', 'ID Keekonomian', 'NPV', 'IRR', 'PP', 'PI', 'File FS', 'File PR', 'File Spesifikasi', 'File Tambahan'],
            'VP'       => ['TTD VP Finance', 'TTD VP Business Development Marketing', 'Detail', 'PR Number', 'Perusahaan', 'Investasi', 'Klasifikasi', 'Sifat', 'Nilai Investasi', 'Wilayah Operasi', 'File FSNBD', 'ID Keekonomian', 'NPV', 'IRR', 'PP', 'PI', 'File FS', 'File PR', 'File Spesifikasi', 'File Tambahan'],
            'Direktur' => ['Aksi', 'Review', 'Detail', 'PR Number', 'Perusahaan', 'Investasi', 'Klasifikasi', 'Sifat', 'Nilai Investasi', 'Wilayah Operasi', 'File FSNBD'],
        ];

        if (isset($role_columns[$role])) {
            $columns = array_merge($columns, $role_columns[$role]);
        }

        foreach ($list as $item) {
            $no++;
            $row = [$no];

            $id = "'" . encrypt_url($item->id_pengajuan_pembelian_investasi) . "'";
            switch (strtolower($item->status)) {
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
                    $status_badge = '<span class="badge badge-secondary">' . ucfirst($item->status) . '</span>';
            }

            $actions = '';
            $review  = '';
            if (in_array($role, ['Admin', 'Pengaju'])) {
                $btnUpdate = '<button class="btn-xs btn-primary" %s onclick="update_investasi(' . $id . ')"><i class="fas fa-edit"></i> Update </button>';
                $btnDelete = '<button class="btn-xs btn-danger" %s onclick="deletedatainvestasi(' . $id . ')"><i class="fas fa-trash"></i> Delete </button>';

                $updateDisabled = in_array($item->status, ['diproses', 'disetujui']) ? 'disabled' : '';
                $deleteDisabled = in_array($item->status, ['diproses', 'disetujui', 'ditolak']) ? 'disabled' : '';

                $actions .= sprintf($btnUpdate, $updateDisabled) . sprintf($btnDelete, $deleteDisabled);
            }

            if ($role === 'CPI') {
                if (in_array($item->status, ['diproses', 'direview'])) {
                    $actions .= '<a href="javascript:void(0)" class="btn-xs btn-success waves-effect waves-light" onclick="submit_approval_status_investasi(' . $id . ')"><i class="fas fa-check-circle"></i> Approval </a>';
                } elseif ($item->status === 'disetujui') {
                    $actions .= $item->id_keekonomian
                        ? '<button class="btn-xs btn-success" disabled>Sudah di Approve</button>'
                        : '<a href="javascript:void(0)" class="btn-xs btn-warning waves-effect waves-light" onclick="show_keekonomian_modal(' . $id . ')"><i class="fas fa-check-circle"></i> Keekonomian </a>';
                }
            }

            if ($role === 'VP') {
                $dataTtd = $this->db->get_where('pengajuan_pembelian_investasi_sig', [
                    'id_pengajuan_pembelian_investasi' => $item->id_pengajuan_pembelian_investasi,
                ])->result();

                $ttd_finance_done  = false;
                $ttd_business_done = false;

                foreach ($dataTtd as $key) {
                    if ($key->sig_by === 'vp_finance') {
                        $ttd_finance_done = true;
                    } elseif ($key->sig_by === 'vp_business_development_marketing') {
                        $ttd_business_done = true;
                    }
                }

                if ($ttd_finance_done) {
                    $row[] = 'sudah di ttd vp_finance';
                } else {
                    $row[] = '<a href="javascript:void(0)" onclick="show_signature_form(\'' . encrypt_url($item->id_pengajuan_pembelian_investasi) . '\', \'vp_finance\')" title="TTD VP Finance" class="btn-xs btn-success waves-effect waves-light"><i class="fas fa-users"></i>TTD VP 1</a>';
                }

                if ($ttd_business_done) {
                    $row[] = 'sudah di ttd vp_business_development_marketing';
                } else {
                    $row[] = '<a href="javascript:void(0)" onclick="show_signature_form(\'' . encrypt_url($item->id_pengajuan_pembelian_investasi) . '\', \'vp_business_development_marketing\')" title="TTD VP Business" class="btn-xs btn-success waves-effect waves-light"><i class="fas fa-users"></i>TTD VP 2</a>';
                }
            }

            if ($role === 'Direktur') {
                $dataTtd = $this->db->get_where('pengajuan_pembelian_investasi_sig', [
                    'id_pengajuan_pembelian_investasi' => $item->id_pengajuan_pembelian_investasi,
                ])->result();
                $ttd_direktur_done = false;
                foreach ($dataTtd as $key) {
                    if ($key->sig_by === 'direktur') {
                        $ttd_direktur_done = true;
                    }
                }

                if ($ttd_direktur_done) {
                    $review = '<button class="btn-xs btn-success" disabled>Sudah di Review</button>';
                } else {
                    $review = '<a href="javascript:void(0)" onclick="show_signature_form(\'' . encrypt_url($item->id_pengajuan_pembelian_investasi) . '\', \'vp_business_development_marketing\')" title="Review" class="btn-xs btn-info waves-effect waves-light"><i class="fas fa-users"></i>Review</a>';
                }

                $actions = '<a href="javascript:void(0)" onclick="show_approval_direktur(\'' . encrypt_url($item->id_pengajuan_pembelian_investasi) . '\')" class="btn-xs btn-success waves-effect waves-light"><i class="fas fa-users"></i>Approve</a>';
            }

            // Kolom Umum per Role
            if (in_array('Aksi', $columns)) {
                $row[] = $actions;
            }

            if (in_array('Review', $columns)) {
                $row[] = $review;
            }

            if (in_array('Status', $columns)) {
                $row[] = $status_badge;
            }

            if (in_array('Detail', $columns)) {
                $row[] = '<a href="javascript:void(0)" onclick="show_detail_investasi(\'' . encrypt_url($item->id_pengajuan_pembelian_investasi) . '\')" title="Detail Purchase Request" class="btn-xs btn-info waves-effect waves-light"><i class="fas fa-users"></i> Detail </a>';
            }

            if (in_array('PR Number', $columns)) {
                $row[] = $item->pr_number;
            }

            if (in_array('Perusahaan', $columns)) {
                $row[] = $item->perusahaan;
            }

            if (in_array('Investasi', $columns)) {
                $row[] = $item->investasi;
            }

            if (in_array('Klasifikasi', $columns)) {
                $row[] = $item->id_klasifikasi;
            }

            if (in_array('Sifat', $columns)) {
                $row[] = $item->sifat;
            }

            if (in_array('Nilai Investasi', $columns)) {
                $row[] = $item->nilai_investasi;
            }

            if (in_array('Wilayah Operasi', $columns)) {
                $row[] = $item->wilayah_operasi;
            }

            if (in_array('File FSNBD', $columns)) {
                $row[] = $item->file_fsnbd;
            }

            if (in_array('ID Keekonomian', $columns)) {
                $row[] = $item->id_keekonomian;
            }

            if (in_array('NPV', $columns)) {
                $row[] = $item->npv;
            }

            if (in_array('IRR', $columns)) {
                $row[] = $item->irr;
            }

            if (in_array('PP', $columns)) {
                $row[] = $item->pp;
            }

            if (in_array('PI', $columns)) {
                $row[] = $item->pi;
            }

            if (in_array('File FS', $columns)) {
                $row[] = $item->file_fs;
            }

            if (in_array('File PR', $columns)) {
                $row[] = $item->file_pr;
            }

            if (in_array('File Spesifikasi', $columns)) {
                $row[] = $item->file_spesifikasi;
            }

            if (in_array('File Tambahan', $columns)) {
                $row[] = $item->file_additional;
            }

            $data[] = $row;
        }

        echo json_encode([
            "draw"            => $_POST['draw'],
            "recordsTotal"    => $this->purchase_request_investasi->count_all(),
            "recordsFiltered" => $this->purchase_request_investasi->count_filtered(),
            "data"            => $data,
            "columns"         => $columns,
        ]);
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
            $config['upload_path']   = "./uploads/investasi";
            $config['allowed_types'] = 'pdf|docx|xlsx';
            $config['max_size']      = 10240; // dalam KB (2MB)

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

                $ext          = pathinfo($upload_data['file_name'], PATHINFO_EXTENSION);
                $timestamp    = date('Ymd_His');
                $new_filename = 'fsnbd_' . $timestamp . '.' . $ext;

                rename($upload_data['full_path'], $upload_data['file_path'] . $new_filename);
                $file_name = $new_filename;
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
            'file_fsnbd'                       => $file_name ?? '',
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

        $data->items   = $this->db->get_where('pengajuan_pembelian_non_investasi_item', ['id_pengajuan_pembelian_non_investasi' => $id])->result();
        $data->rekanan = $this->db->get_where('pengajuan_pembelian_non_investasi_rekan', ['id_pengajuan_pembelian_non_investasi' => $id])->result();

        echo json_encode($data);
    }

    public function update()
    {
        $id = $this->input->post('id_pengajuan_pembelian_investasi');

        if (! empty($_FILES['file_fsnbd']['name'])) {
            $config['upload_path']   = "./image/memo";
            $config['allowed_types'] = 'jpg|jpeg|png|pdf|docx|xlsx';
            $config['max_size']      = 2048;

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
        // Pastikan hanya role yang berhak (misal role 3) yang bisa akses
        if ($this->App->aplikasi()['role'] != 'CPI') { // Sesuaikan role jika berbeda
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

    private function generate_id_keekonomian()
    {
        $ci       = get_instance();
        $query    = "SELECT MAX(CAST((substr(id_keekonomian,4)) as unsigned)) as maxKode from keekonomian";
        $data     = $ci->db->query($query)->row();
        $kode     = $data->maxKode;
        $kodeBaru = $kode + 1;
        $id       = 'KK_' . $kodeBaru;
        return $id;
    }

    public function insert_keekonomian()
    {
        $post         = $this->input->post();
        $id_pengajuan = $this->generate_id_keekonomian();

        $file_fields    = ['file_spesifikasi', 'file_additional'];
        $uploaded_files = [];

        $config['upload_path']   = "./uploads/investasi/keekonomian";
        $config['allowed_types'] = 'jpg|jpeg|png|pdf|docx|xlsx';
        $config['max_size']      = 2048; // 2MB

        $this->load->library('upload');

        foreach ($file_fields as $field) {

            if (! empty($_FILES[$field]['name'])) {
                $this->upload->initialize($config);
                if (! $this->upload->do_upload($field)) {
                    echo json_encode([
                        'status'  => false,
                        'message' => "Gagal upload $field: " . $this->upload->display_errors('', ''),
                    ]);
                    return;
                }

                $upload_data = $this->upload->data();

                $ext          = pathinfo($upload_data['file_name'], PATHINFO_EXTENSION);
                $timestamp    = date('Ymd_His');
                $new_filename = $field . '_' . $timestamp . '.' . $ext;

                rename($upload_data['full_path'], $upload_data['file_path'] . $new_filename);
                $uploaded_files[$field] = $new_filename;
            } else {
                echo json_encode([
                    'status'  => false,
                    'message' => "File $field belum dipilih.",
                ]);
                return;
            }
        }
        $id_pengajuan_pembelian_investasi = decrypt_url($post['id_pengajuan_pembelian_investasi']);
        $data                             = [
            'id_keekonomian'                   => $id_pengajuan,
            'id_pengajuan_pembelian_investasi' => $id_pengajuan_pembelian_investasi ?? '',
            'npv'                              => $post['npv'] ?? '',
            'irr'                              => $post['irr'] ?? '',
            'pp'                               => $post['pp'] ?? '',
            'pi'                               => $post['pi'] ?? '',
            'file_fs'                          => $uploaded_files['file_fs'] ?? '',
            'file_pr'                          => $uploaded_files['file_pr'] ?? '',
            'file_spesifikasi'                 => $uploaded_files['file_spesifikasi'] ?? '',
            'file_additional'                  => $uploaded_files['file_additional'] ?? '',
        ];

        $insert = $this->keekonomian->insert($data);

        echo json_encode([
            'status'  => true,
            'message' => 'Data keekonomian berhasil disimpan',
            'data'    => $data,
        ]);
    }

    private function generate_id_pengajuan_pembelian_investasi_sig()
    {
        $ci       = get_instance();
        $query    = "SELECT MAX(CAST((substr(id_pengajuan_pembelian_investasi_sig,4)) as unsigned)) as maxKode from pengajuan_pembelian_investasi_sig";
        $data     = $ci->db->query($query)->row();
        $kode     = $data->maxKode;
        $kodeBaru = $kode + 1;
        $id       = 'TTD_' . $kodeBaru;
        return $id;
    }

    public function submit_tanda_tangan()
    {
        try {
            $post = $this->input->post();
            $role = $this->App->aplikasi()['role'];
            $isUploaded = false;
            $fileName = '';
            $type = '';
            $tempFileCreated = false;

            // Debug: Log input
            log_message('info', 'Submit signature started with data: ' . json_encode($post));

            // PASTIKAN PHPSPREADSHEET TERSEDIA SEBELUM MEMULAI
            $autoloadPaths = [
                APPPATH . 'third_party/vendor/autoload.php',
                APPPATH . '../vendor/autoload.php',
                FCPATH . 'vendor/autoload.php'
            ];

            $autoloadFound = false;
            foreach ($autoloadPaths as $path) {
                if (file_exists($path)) {
                    require_once $path;
                    log_message('info', 'PhpSpreadsheet autoload found at: ' . $path);
                    $autoloadFound = true;
                    break;
                }
            }

            if (!$autoloadFound) {
                echo json_encode([
                    'status' => false,
                    'message' => 'PhpSpreadsheet library tidak ditemukan. Hubungi administrator.',
                ]);
                return;
            }

            // Validasi input wajib
            if (empty($post['id_pengajuan_ttd'])) {
                echo json_encode([
                    'status' => false,
                    'message' => 'ID pengajuan tidak valid.',
                ]);
                return;
            }

            // Proses upload tanda tangan
            if (!empty($post['inputTtdTeks'])) {
                $type = "teks";
                $fileName = $post['inputTtdTeks'];
                $isUploaded = true;
                log_message('info', 'Text signature: ' . $fileName);
            }

            if (!empty($post['ttd_canvas'])) {
                $canvas = str_replace('data:image/png;base64,', '', $post['ttd_canvas']);
                $canvas = str_replace(' ', '+', $canvas);
                $imageData = base64_decode($canvas);

                if ($imageData === false) {
                    log_message('error', 'Failed to decode canvas data');
                    echo json_encode([
                        'status' => false,
                        'message' => 'Data canvas tidak valid.',
                    ]);
                    return;
                }

                $fileName = 'temp_' . uniqid() . '.png';
                $type = "goresan";

                // Pastikan folder uploads/ttd ada
                if (!is_dir('./uploads/ttd/')) {
                    mkdir('./uploads/ttd/', 0755, true);
                }

                if (file_put_contents('./uploads/ttd/' . $fileName, $imageData)) {
                    $isUploaded = true;
                    $tempFileCreated = true;
                    log_message('info', 'Canvas signature saved temporarily: ' . $fileName);
                } else {
                    log_message('error', 'Failed to save canvas signature');
                    echo json_encode([
                        'status' => false,
                        'message' => 'Gagal menyimpan tanda tangan canvas.',
                    ]);
                    return;
                }
            }

            if (!empty($_FILES['file_tanda_tangan']['name'])) {
                // Pastikan folder uploads/ttd ada
                if (!is_dir('./uploads/ttd/')) {
                    mkdir('./uploads/ttd/', 0755, true);
                }

                $config['upload_path'] = "./uploads/ttd";
                $config['allowed_types'] = 'jpg|jpeg|png|pdf|docx|xlsx';
                $config['max_size'] = 2048;
                $config['encrypt_name'] = FALSE;

                $type = "gambar";
                $this->load->library('upload', $config);
                $this->upload->initialize($config);

                if (!$this->upload->do_upload('file_tanda_tangan')) {
                    $error = $this->upload->display_errors('', '');
                    log_message('error', 'File upload error: ' . $error);
                    echo json_encode([
                        'status' => false,
                        'message' => 'Error upload file: ' . $error,
                    ]);
                    return;
                } else {
                    $upload_data = $this->upload->data();
                    $ext = pathinfo($upload_data['file_name'], PATHINFO_EXTENSION);
                    $timestamp = date('Ymd_His');
                    $new_filename = 'temp_ttd_' . $timestamp . '.' . $ext;

                    if (rename($upload_data['full_path'], $upload_data['file_path'] . $new_filename)) {
                        $fileName = $new_filename;
                        $isUploaded = true;
                        $tempFileCreated = true;
                        log_message('info', 'File signature uploaded temporarily: ' . $fileName);
                    } else {
                        log_message('error', 'Failed to rename uploaded file');
                        echo json_encode([
                            'status' => false,
                            'message' => 'Gagal memproses file upload.',
                        ]);
                        return;
                    }
                }
            }

            if (!$isUploaded) {
                log_message('error', 'No signature method provided');
                echo json_encode([
                    'status' => false,
                    'message' => 'Tanda tangan tidak ditemukan. Silakan isi salah satu metode.',
                ]);
                return;
            }

            // Tentukan signature type
            $ttdBy = $role == 'Direktur' ? 'direktur' : $post['signature_type'];
            log_message('info', 'Signature by: ' . $ttdBy);

            // Validasi signature type
            $allowedTypes = ['vp_finance', 'vp_business_development_marketing', 'direktur'];
            if (!in_array($ttdBy, $allowedTypes)) {
                // Hapus file temp jika ada
                if ($tempFileCreated && file_exists('./uploads/ttd/' . $fileName)) {
                    unlink('./uploads/ttd/' . $fileName);
                }
                echo json_encode([
                    'status' => false,
                    'message' => 'Tipe tanda tangan tidak valid.',
                ]);
                return;
            }

            // STEP 1: COBA INSERT SIGNATURE KE EXCEL DULU
            log_message('info', 'Starting Excel processing BEFORE database insert');
            $excel_result = $this->insert_signature_to_excel(
                $fileName,
                decrypt_url($post['id_pengajuan_ttd']),
                $ttdBy
            );

            if (!$excel_result) {
                // Hapus file temp jika proses Excel gagal
                if ($tempFileCreated && file_exists('./uploads/ttd/' . $fileName)) {
                    unlink('./uploads/ttd/' . $fileName);
                    log_message('info', 'Temporary file deleted due to Excel processing failure');
                }

                echo json_encode([
                    'status' => false,
                    'message' => 'Gagal memproses tanda tangan ke file Excel. Silakan coba lagi.',
                ]);
                return;
            }

            log_message('info', 'Excel signature processed successfully, proceeding to database');

            // STEP 2: JIKA EXCEL BERHASIL, RENAME FILE DAN SIMPAN KE DATABASE
            $finalFileName = $fileName;
            if ($tempFileCreated) {
                // Rename dari temp ke final name
                if ($type == "goresan") {
                    $finalFileName = 'ttd_canvas_' . date('Ymd_His') . '_' . uniqid() . '.png';
                } else {
                    $ext = pathinfo($fileName, PATHINFO_EXTENSION);
                    $finalFileName = 'ttd_upload_' . date('Ymd_His') . '_' . uniqid() . '.' . $ext;
                }

                if (!rename('./uploads/ttd/' . $fileName, './uploads/ttd/' . $finalFileName)) {
                    log_message('error', 'Failed to rename temp file to final name');
                    // Tidak return error karena Excel sudah berhasil, gunakan nama temp saja
                    $finalFileName = $fileName;
                } else {
                    log_message('info', 'File renamed from ' . $fileName . ' to ' . $finalFileName);
                }
            }

            // Siapkan data untuk database
            $data = [
                'id_pengajuan_pembelian_investasi_sig' => $this->generate_id_pengajuan_pembelian_investasi_sig(),
                'id_pengajuan_pembelian_investasi' => decrypt_url($post['id_pengajuan_ttd']),
                'nm_sig' => $ttdBy,
                'is_sig' => 1,
                'tanggal_sig' => date('Y-m-d H:i:s'),
                'sig_by' => $ttdBy,
                'nm_file_sig' => $finalFileName,
                'tipe_sig' => $type,
            ];

            // Start transaction untuk database
            $this->db->trans_start();

            // Insert ke database
            log_message('info', 'Inserting signature to database');
            $insert_header = $this->mppis->insert($data);

            if (!$insert_header) {
                $this->db->trans_rollback();
                $db_error = $this->db->error();
                log_message('error', 'Database insert failed: ' . json_encode($db_error));

                // Hapus file karena database gagal (Excel sudah berhasil, tapi untuk konsistensi)
                if (file_exists('./uploads/ttd/' . $finalFileName)) {
                    unlink('./uploads/ttd/' . $finalFileName);
                    log_message('info', 'File deleted due to database failure');
                }

                echo json_encode([
                    'status' => false,
                    'message' => 'Berhasil memproses Excel tapi gagal menyimpan ke database: ' . $db_error['message'],
                ]);
                return;
            }

            // Complete transaction
            $this->db->trans_complete();

            if ($this->db->trans_status() === FALSE) {
                log_message('error', 'Transaction failed');

                // Hapus file karena transaksi gagal
                if (file_exists('./uploads/ttd/' . $finalFileName)) {
                    unlink('./uploads/ttd/' . $finalFileName);
                    log_message('info', 'File deleted due to transaction failure');
                }

                echo json_encode([
                    'status' => false,
                    'message' => 'Gagal menyimpan data ke database.',
                ]);
                return;
            }

            log_message('info', 'Signature saved to database successfully');

            echo json_encode([
                'status' => true,
                'message' => 'Tanda tangan berhasil disimpan dan file Excel berhasil diperbarui.',
                'data' => $data,
            ]);
        } catch (Exception $e) {
            // Hapus file temp jika ada error
            if (isset($tempFileCreated) && $tempFileCreated && isset($fileName) && file_exists('./uploads/ttd/' . $fileName)) {
                unlink('./uploads/ttd/' . $fileName);
                log_message('info', 'Temporary file deleted due to exception');
            }

            log_message('error', 'Submit signature Exception: ' . $e->getMessage());
            log_message('error', 'Exception trace: ' . $e->getTraceAsString());
            echo json_encode([
                'status' => false,
                'message' => 'Error Exception: ' . $e->getMessage(),
                'file' => basename($e->getFile()),
                'line' => $e->getLine()
            ]);
        } catch (Throwable $th) {
            // Hapus file temp jika ada error
            if (isset($tempFileCreated) && $tempFileCreated && isset($fileName) && file_exists('./uploads/ttd/' . $fileName)) {
                unlink('./uploads/ttd/' . $fileName);
                log_message('info', 'Temporary file deleted due to throwable');
            }

            log_message('error', 'Submit signature Throwable: ' . $th->getMessage());
            log_message('error', 'Throwable trace: ' . $th->getTraceAsString());
            echo json_encode([
                'status' => false,
                'message' => 'Error Throwable: ' . $th->getMessage(),
                'file' => basename($th->getFile()),
                'line' => $th->getLine()
            ]);
        }
    }

    private function insert_signature_to_excel($signatureFileName, $id_pengajuan, $sig_by)
    {
        // Basic settings
        ini_set('memory_limit', '1024M');
        ini_set('max_execution_time', 300);

        log_message('info', 'Starting Excel processing for: ' . $sig_by);

        // Basic validations
        $allowedRoles = ['vp_finance', 'vp_business_development_marketing', 'direktur'];
        if (!in_array($sig_by, $allowedRoles)) {
            log_message('error', 'Invalid role: ' . $sig_by);
            return false;
        }

        $data = $this->purchase_request_investasi->get_by_id($id_pengajuan);
        if (!$data) {
            log_message('error', 'Data not found for ID: ' . $id_pengajuan);
            return false;
        }

        // File paths
        $excelPath = './uploads/investasi/' . $data->file_fsnbd;
        $signaturePath = './uploads/ttd/' . $signatureFileName;

        if (!file_exists($excelPath)) {
            log_message('error', 'Excel file not found: ' . $excelPath);
            return false;
        }

        if (!file_exists($signaturePath)) {
            log_message('error', 'Signature file not found: ' . $signaturePath);
            return false;
        }

        try {
            // Backup
            $backupPath = $excelPath . '.bak.' . time();
            copy($excelPath, $backupPath);
            log_message('info', 'Backup created: ' . basename($backupPath));

            // Load Excel
            log_message('info', 'Loading Excel file...');
            $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($excelPath);

            // Get sheets
            $sheets = [];
            $sheetNames = ['FAI 01', 'FAI 02', 'FAI 03', 'FAI 04', 'FAI 05'];

            foreach ($sheetNames as $sheetName) {
                try {
                    $sheet = $spreadsheet->getSheetByName($sheetName);
                    if ($sheet) {
                        $sheets[$sheetName] = $sheet;
                        log_message('info', 'Sheet found: ' . $sheetName);
                    }
                } catch (Exception $e) {
                    log_message('info', 'Sheet not found: ' . $sheetName);
                }
            }

            if (empty($sheets)) {
                throw new Exception('No sheets found');
            }

            // Signature coordinates
            $coordinates = [
                'FAI 01' => [
                    'vp_finance' => 'G54',
                    'vp_business_development_marketing' => 'N43',
                    'direktur' => 'M53',
                ],
                'FAI 02' => [
                    'vp_finance' => 'I44',
                    'direktur' => 'M44',
                ],
                'FAI 03' => [
                    'direktur' => 'M22',
                ],
                'FAI 04' => [
                    'direktur' => 'P29',
                ],
                'FAI 05' => [
                    'vp_finance' => 'D37',
                    'vp_business_development_marketing' => 'M30',
                    'direktur' => 'M37',
                ],
            ];

            // Add signatures
            $added = 0;
            foreach ($coordinates as $sheetName => $roleCoords) {
                if (isset($sheets[$sheetName]) && isset($roleCoords[$sig_by])) {
                    $coord = $roleCoords[$sig_by];
                    log_message('info', 'Adding signature to ' . $sheetName . ' at ' . $coord);

                    try {
                        $drawing = new \PhpOffice\PhpSpreadsheet\Worksheet\Drawing();
                        $drawing->setName('Signature');
                        $drawing->setPath($signaturePath);
                        $drawing->setHeight(100);
                        $drawing->setCoordinates($coord);
                        $drawing->setWorksheet($sheets[$sheetName]);
                        $added++;
                        log_message('info', 'Signature added successfully');
                    } catch (Exception $e) {
                        log_message('error', 'Failed to add signature: ' . $e->getMessage());
                    }
                }
            }

            if ($added == 0) {
                throw new Exception('No signatures were added');
            }

            // Save Excel
            log_message('info', 'Saving Excel file...');
            $writer = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($spreadsheet, 'Xlsx');

            // Hanya method yang pasti ada
            if (method_exists($writer, 'setPreCalculateFormulas')) {
                $writer->setPreCalculateFormulas(false);
            }

            $writer->save($excelPath);

            log_message('info', 'Excel saved successfully');
            log_message('info', 'Total signatures added: ' . $added);

            // Cleanup
            unset($spreadsheet, $writer);
            unlink($backupPath);

            return true;
        } catch (Exception $e) {
            log_message('error', 'Excel processing error: ' . $e->getMessage());

            // Restore backup
            if (isset($backupPath) && file_exists($backupPath)) {
                copy($backupPath, $excelPath);
                unlink($backupPath);
                log_message('info', 'Backup restored');
            }

            return false;
        }
    }
    // private function add_signature_drawing($imagePath, $coordinate, $sheet)
    // {
    //     try {
    //         // Validasi file gambar
    //         if (!file_exists($imagePath)) {
    //             log_message('error', 'Signature image not found: ' . $imagePath);
    //             return false;
    //         }

    //         // Check image file info
    //         $imageInfo = getimagesize($imagePath);
    //         log_message('info', 'Image info: ' . json_encode($imageInfo));

    //         $drawing = new \PhpOffice\PhpSpreadsheet\Worksheet\Drawing();
    //         $drawing->setName('TTD_Digital_' . uniqid());
    //         $drawing->setDescription('Digital Signature - VP Finance');
    //         $drawing->setPath($imagePath);

    //         // Force signature to be visible and large
    //         $drawing->setHeight(150);  // Lebih besar
    //         $drawing->setWidth(300);   // Lebih lebar

    //         // Set coordinate
    //         $drawing->setCoordinates($coordinate);

    //         // IMPORTANT: Set offset agar tidak tertimpa cell content
    //         $drawing->setOffsetX(5);   // 5px dari kiri cell
    //         $drawing->setOffsetY(5);   // 5px dari atas cell

    //         // Force to front layer
    //         $drawing->setWorksheet($sheet);

    //         // Log semua properti drawing
    //         log_message('info', "Signature drawing properties:");
    //         log_message('info', "- Name: " . $drawing->getName());
    //         log_message('info', "- Path: " . $drawing->getPath());
    //         log_message('info', "- Coordinate: " . $drawing->getCoordinates());
    //         log_message('info', "- Width: " . $drawing->getWidth());
    //         log_message('info', "- Height: " . $drawing->getHeight());
    //         log_message('info', "- OffsetX: " . $drawing->getOffsetX());
    //         log_message('info', "- OffsetY: " . $drawing->getOffsetY());

    //         // Verify signature file exists and readable
    //         $fileSize = filesize($imagePath);
    //         log_message('info', "Signature file size: {$fileSize} bytes");

    //         return true;
    //     } catch (Exception $e) {
    //         log_message('error', 'Error adding signature drawing: ' . $e->getMessage());
    //         log_message('error', 'Error trace: ' . $e->getTraceAsString());
    //         return false;
    //     }
    // }

    private function generate_id_pelimpanhan_file()
    {
        $ci       = get_instance();
        $query    = "SELECT MAX(CAST((substr(id_file,4)) as unsigned)) as maxKode from pengajuan_pembelian_investasi_file";
        $data     = $ci->db->query($query)->row();
        $kode     = $data->maxKode;
        $kodeBaru = $kode + 1;
        $id       = 'FF_' . $kodeBaru;
        return $id;
    }

    public function pelimpahan_wewenang($id = null)
    {
        $post    = $this->input->post();
        $id_file = $this->generate_id_pelimpanhan_file();

        $file_fields    = ['file_pelimpahan'];
        $uploaded_files = [];

        $config['upload_path']   = "./uploads/investasi/file";
        $config['allowed_types'] = 'jpg|jpeg|png|pdf|docx|xlsx';
        $config['max_size']      = 2048; // 2MB

        $this->load->library('upload');

        $id_pengajuan_pembelian_investasi = decrypt_url($post['id_pengajuan_pembelian_investasi']);
        if ($post['pelimpahan'] == 'unit') {
            foreach ($file_fields as $field) {
                if (! empty($_FILES[$field]['name'])) {
                    $this->upload->initialize($config);
                    if (! $this->upload->do_upload($field)) {
                        echo json_encode([
                            'status'  => false,
                            'message' => "Gagal upload $field: " . $this->upload->display_errors('', ''),
                        ]);
                        return;
                    }

                    $upload_data = $this->upload->data();

                    $ext          = pathinfo($upload_data['file_name'], PATHINFO_EXTENSION);
                    $timestamp    = date('Ymd_His');
                    $new_filename = $field . '_' . $timestamp . '.' . $ext;

                    rename($upload_data['full_path'], $upload_data['file_path'] . $new_filename);
                    $uploaded_files[$field] = $new_filename;
                } else {
                    echo json_encode([
                        'status'  => false,
                        'message' => "File $field belum dipilih.",
                    ]);
                    return;
                }
            }
            $dataFile = [
                'id_file'                          => $id_file,
                'id_pengajuan_pembelian_investasi' => $id_pengajuan_pembelian_investasi ?? '',
                'name'                             => $uploaded_files['file_pelimpahan'],
                'type'                             => $post['type'] ?? '-',
                'proses'                           => $post['proses'] ?? '-',
            ];
            $insert = $this->pbif->insert($dataFile);
        }

        $data = [
            'authority_coverage'        => $post['pelimpahan'] ?? '',
            'is_approve_direktur'       => $post['approval_status_direktur'] == 'disetujui' ? 1 : 0,
            'catatan_approval_direktur' => $post['catatan_approval'] ?? '-',
        ];

        $update = $this->purchase_request_investasi->update($id_pengajuan_pembelian_investasi, 'pengajuan_pembelian_investasi', $data);

        echo json_encode([
            'status'  => true,
            'message' => 'Data File berhasil disimpan',
            'data'    => $data,
        ]);
    }


    public function ajax_list_investasi($id = null)
    {
        try {
            // Debug logging
            log_message('debug', 'ajax_list_investasi called with ID: ' . $id);

            $id_investasi = decrypt_url($id);
            log_message('debug', 'Decrypted ID: ' . $id_investasi);

            // QUERY MANUAL karena kemungkinan method model tidak ada
            $this->db->select('*');
            $this->db->from('pengajuan_pembelian_non_investasi');
            $this->db->where('id_pengajuan_pembelian_investasi', $id_investasi);

            // Pagination
            $start = $this->input->post('start') ?: 0;
            $length = $this->input->post('length') ?: 10;
            $this->db->limit($length, $start);

            $list = $this->db->get()->result();

            // Count total
            $this->db->where('id_pengajuan_pembelian_investasi', $id_investasi);
            $total_records = $this->db->count_all_results('pengajuan_pembelian_non_investasi');

            $data = [];
            $no = $this->input->post('start') ?: 0;

            foreach ($list as $item) {
                $no++;
                $row = [];

                $row[] = $no;

                // Tombol Aksi - HAPUS FILTER ROLE YANG KETAT
                $id_item = "'" . encrypt_url($item->id_pengajuan_pembelian_non_investasi) . "'";
                $actions = '<button class="btn btn-sm btn-primary" onclick="edit_pr(' . $id_item . ')">
                        <i class="fe-edit"></i> Edit
                    </button>';
                $row[] = $actions;

                // Detail
                $row[] = '<button class="btn btn-sm btn-info" onclick="detail_pr(' . $id_item . ')">
                        <i class="fe-eye"></i> Detail
                    </button>';

                // Status
                $status_badge = '<span class="badge badge-info">' . ucfirst($item->status ?? 'Draft') . '</span>';
                $row[] = $status_badge;

                // Data lainnya
                $row[] = $item->location ?? '-';
                $row[] = $item->address ?? '-';
                $row[] = $item->delivery_date ? date('d/m/Y', strtotime($item->delivery_date)) : '-';
                $row[] = $item->no_order ?? '-';
                $row[] = $item->order_text ?? '-';
                $row[] = $item->pr_number ?? '-';
                $row[] = $item->document_date ? date('d/m/Y', strtotime($item->document_date)) : '-';
                $row[] = $item->recepient ?? '-';
                $row[] = $item->requisitioner ?? '-';
                $row[] = $item->pemohon ?? '-';
                $row[] = $item->jabatan_pemohon ?? '-';
                $row[] = $item->penyetuju ?? '-';
                $row[] = $item->jabatan_penyetuju ?? '-';

                $data[] = $row;
            }

            $output = [
                'draw' => intval($this->input->post('draw')),
                'recordsTotal' => $total_records,
                'recordsFiltered' => $total_records,
                'data' => $data,
                'debug_info' => [
                    'id_encrypted' => $id,
                    'id_decrypted' => $id_investasi,
                    'total_found' => count($list),
                    'query_executed' => 'success'
                ]
            ];

            log_message('debug', 'ajax_list_investasi response: ' . json_encode($output));
            echo json_encode($output);
        } catch (Exception $e) {
            log_message('error', 'ajax_list_investasi error: ' . $e->getMessage());

            echo json_encode([
                'draw' => intval($this->input->post('draw')),
                'recordsTotal' => 0,
                'recordsFiltered' => 0,
                'data' => [],
                'error' => $e->getMessage(),
                'debug_info' => [
                    'id_encrypted' => $id,
                    'error_occurred' => true
                ]
            ]);
        }
    }


    // private function insert_signature_to_excel($signatureFileName, $id_pengajuan, $sig_by)
    // {
    //     $data = $this->purchase_request_investasi->get_by_id($id_pengajuan);
    //     require_once APPPATH . '../vendor/autoload.php';

    //     // Lokasi file Excel
    //     $excelPath = './uploads/investasi/' . $data->file_fsnbd;
    //     if (! file_exists($excelPath)) {
    //         log_message('error', 'Excel file not found: ' . $excelPath);
    //         return false;
    //     }

    //     // Load file Excel
    //     $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($excelPath);
    //     $sheet1      = $spreadsheet->getSheetByName('FAI 01');
    //     $sheet2      = $spreadsheet->getSheetByName('FAI 02');
    //     $sheet3      = $spreadsheet->getSheetByName('FAI 03');
    //     $sheet4      = $spreadsheet->getSheetByName('FAI 04');
    //     $sheet5      = $spreadsheet->getSheetByName('FAI 05');

    //     // Lokasi tanda tangan
    //     $signaturePath = './uploads/ttd/' . $signatureFileName;
    //     if (! file_exists($signaturePath)) {
    //         log_message('error', 'Signature file not found: ' . $signaturePath);
    //         return false;
    //     }

    //     // Gambar untuk Sheet 1 - FAI 01
    //     $draw1 = new \PhpOffice\PhpSpreadsheet\Worksheet\Drawing();
    //     $draw1->setName('Tanda Tangan');
    //     $draw1->setDescription('Tanda Tangan Digital');
    //     $draw1->setPath($signaturePath);
    //     $draw1->setHeight(80);
    //     if ($sig_by == 'vp_finance') {
    //         $draw1->setCoordinates('G54');
    //     } elseif ($sig_by == 'vp_business_development_marketing') {
    //         $draw1->setCoordinates('N43');
    //     } elseif ($sig_by == 'direktur') {
    //         $draw1->setCoordinates('M53');
    //     }
    //     $draw1->setWorksheet($sheet1);

    //     // Gambar untuk Sheet 2 - FAI 02
    //     $draw2 = new \PhpOffice\PhpSpreadsheet\Worksheet\Drawing();
    //     $draw2->setName('Tanda Tangan');
    //     $draw2->setDescription('Tanda Tangan Digital');
    //     $draw2->setPath($signaturePath);
    //     $draw2->setHeight(80);
    //     if ($sig_by == 'vp_finance') {
    //         $draw2->setCoordinates('I44');
    //     } elseif ($sig_by == 'direktur') {
    //         $draw2->setCoordinates('M44');
    //     }
    //     $draw2->setWorksheet($sheet2);

    //     // Gambar untuk Sheet 3 - FAI 03
    //     $draw3 = new \PhpOffice\PhpSpreadsheet\Worksheet\Drawing();
    //     $draw3->setName('Tanda Tangan');
    //     $draw3->setDescription('Tanda Tangan Digital');
    //     $draw3->setPath($signaturePath);
    //     $draw3->setHeight(80);
    //     if ($sig_by == 'direktur') {
    //         $draw3->setCoordinates('M22');
    //     }
    //     $draw3->setWorksheet($sheet3);

    //     // Gambar untuk Sheet 4 - FAI 04
    //     $draw4 = new \PhpOffice\PhpSpreadsheet\Worksheet\Drawing();
    //     $draw4->setName('Tanda Tangan');
    //     $draw4->setDescription('Tanda Tangan Digital');
    //     $draw4->setPath($signaturePath);
    //     $draw4->setHeight(80);
    //     if ($sig_by == 'direktur') {
    //         $draw4->setCoordinates('P29');
    //     }
    //     $draw4->setWorksheet($sheet4);

    //     // Gambar untuk Sheet 3 - FAI 05
    //     $draw5 = new \PhpOffice\PhpSpreadsheet\Worksheet\Drawing();
    //     $draw5->setName('Tanda Tangan');
    //     $draw5->setDescription('Tanda Tangan Digital');
    //     $draw5->setPath($signaturePath);
    //     $draw5->setHeight(80);
    //     if ($sig_by == 'vp_finance') {
    //         $draw5->setCoordinates('D37');
    //     } elseif ($sig_by == 'vp_business_development_marketing') {
    //         $draw5->setCoordinates('M30');
    //     } elseif ($sig_by == 'direktur') {
    //         $draw5->setCoordinates('M37');
    //     }
    //     $draw5->setWorksheet($sheet5);

    //     // Simpan kembali ke file Excel
    //     $outputPath = './uploads/investasi/' . $data->file_fsnbd;
    //     $writer     = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($spreadsheet, 'Xlsx');

    //     // Optional: aktifkan cache jika loading lama
    //     // \PhpOffice\PhpSpreadsheet\Settings::setCacheStorageMethod(\PhpOffice\PhpSpreadsheet\CachedObjectStorageFactory::cache_in_memory_gzip);

    //     $writer->save($outputPath);

    //     return $outputPath;
    // }

    // private function insert_signature_to_excel($signatureFileName, $id_pengajuan, $sig_by)
    // {

    //     $data = $this->purchase_request_investasi->get_by_id($id_pengajuan);
    //     // var_dump($data->file_fsnbd);
    //     // exit();
    //     require_once APPPATH . '../vendor/autoload.php';

    //     // Lokasi file Excel yang akan dimodifikasi
    //     $excelPath = './uploads/investasi/' . $data->file_fsnbd;
    //     if (! file_exists($excelPath)) {
    //         log_message('error', 'Excel file not found: ' . $excelPath);
    //         return false;
    //     }

    //     // Load Excel
    //     $spreadsheet = IOFactory::load($excelPath);
    //     $sheet       = $spreadsheet->getSheetByName('FAI 01'); // Ganti jika sheet-nya beda
    //     $sheet1      = $spreadsheet->getSheetByName('FAI 02'); // Ganti jika sheet-nya beda
    //     $sheet2      = $spreadsheet->getSheetByName('FAI 05'); // Ganti jika sheet-nya beda

    //     // Path ke file PNG tanda tangan
    //     $signaturePath = './uploads/ttd/' . $signatureFileName;
    //     if (! file_exists($signaturePath)) {
    //         log_message('error', 'Signature image not found: ' . $signaturePath);
    //         return false;
    //     }

    //     // Sisipkan gambar ke sel tertentu
    //     $drawing = new Drawing();
    //     $drawing->setName('Tanda Tangan');
    //     $drawing->setDescription('Tanda Tangan Digital');
    //     $drawing->setPath($signaturePath);
    //     $drawing->setHeight(80);
    //     if ($sig_by == 'vp_finance') {
    //         $drawing->setCoordinates('G54');
    //     } else if ($sig_by == 'vp_business_development_marketing') {
    //         $drawing->setCoordinates('N43');
    //     }
    //     $drawing->setWorksheet($sheet);

    //     $drawing1 = new Drawing();
    //     $drawing1->setName('Tanda Tangan');
    //     $drawing1->setDescription('Tanda Tangan Digital');
    //     $drawing1->setPath($signaturePath);
    //     $drawing1->setHeight(80);
    //     if ($sig_by == 'vp_finance') {
    //         $drawing1->setCoordinates('I44');
    //     }

    //     $drawing1->setWorksheet($sheet1);

    //     $drawing2 = new Drawing();
    //     $drawing2->setName('Tanda Tangan');
    //     $drawing2->setDescription('Tanda Tangan Digital');
    //     $drawing2->setPath($signaturePath);
    //     $drawing2->setHeight(80);
    //     if ($sig_by == 'vp_finance') {
    //         $drawing2->setCoordinates('D37');
    //     } else if ($sig_by == 'vp_business_development_marketing') {
    //         $drawing2->setCoordinates('M30');
    //     }
    //     $drawing2->setWorksheet($sheet2);

    //     // Simpan file Excel baru (replace lama atau simpan baru)
    //     $outputPath = './uploads/investasi/' . $data->file_fsnbd;
    //     $writer     = IOFactory::createWriter($spreadsheet, 'Xlsx');
    //     $writer->save($outputPath);

    //     // Bisa juga update DB atau balikan file path
    //     return $outputPath;
    // }

    //  public function ajax_list()
    // {
    //     $list = $this->purchase_request_investasi->get_datatables();
    //     $data = [];
    //     $no   = $_POST['start'];

    //     foreach ($list as $item) {
    //         $no++;
    //         $row = [];

    //         $row[] = $no;

    //         $actions = '';
    //         $sig_1   = '';
    //         $sig_2   = '';
    //         $role    = $this->App->aplikasi()['role'];
    //         $id      = "'" . encrypt_url($item->id_pengajuan_pembelian_investasi) . "'";

    //         if (in_array($role, ['Admin', 'Pengaju'])) {
    //             $btnUpdate = '<button href="javascript:void(0)" title="Update" class="btn-xs btn-primary waves-effect waves-light mr-1" %s onclick="update_investasi(' . $id . ')"><i class="fas fa-edit"></i> Update </button>';
    //             $btnDelete = '<button href="javascript:void(0)" title="Hapus" class="btn-xs btn-danger waves-effect waves-light" %s onclick="deletedatainvestasi(' . $id . ')"><i class="fas fa-trash"></i> Delete </button>';

    //             switch ($item->status) {
    //                 case 'diproses':
    //                 case 'disetujui':
    //                     $actions .= sprintf($btnUpdate, 'disabled') . sprintf($btnDelete, 'disabled');
    //                     break;
    //                 case 'ditolak':
    //                     $actions .= sprintf($btnUpdate, '') . sprintf($btnDelete, 'disabled');
    //                     break;
    //                 case 'direview':
    //                     $actions .= sprintf($btnUpdate, '') . sprintf($btnDelete, '');
    //                     break;
    //             }
    //         }

    //         // Tombol Approval untuk CPI
    //         if ($role === 'CPI') {
    //             if (in_array($item->status, ['diproses', 'direview'])) {
    //                 $actions .= '<a href="javascript:void(0)" title="Approval" class="btn-xs btn-success waves-effect waves-light" onclick="submit_approval_status_investasi(' . $id . ')"><i class="fas fa-check-circle"></i> Approval </a>';
    //             } elseif ($item->status === 'disetujui') {
    //                 $actions .= $item->id_keekonomian
    //                 ? 'sudah di keekonomian'
    //                 : '<a href="javascript:void(0)" title="Keekonomian" class="btn-xs btn-warning waves-effect waves-light" onclick="show_keekonomian_modal(' . $id . ')"><i class="fas fa-check-circle"></i> Keekonomian </a>';
    //             } else {
    //                 $actions .= $item->status === 'disetujui'
    //                 ? '<span class="badge badge-success">Disetujui</span>'
    //                 : '<span class="badge badge-danger">Ditolak</span>';
    //             }
    //         }

    //         // Tombol Approval untuk Direktur
    //         if ($role === 'Direktur') {
    //             $actions .= '<a href="javascript:void(0)" title="Approval" class="btn-xs btn-success waves-effect waves-light" onclick="submit_approval_status_investasi(' . $id . ')"><i class="fas fa-check-circle"></i> Approval </a>';
    //         }

    //         // Tombol Approval untuk VP
    //         if ($role === 'VP') {
    //             $sig_1 .= '<a href="javascript:void(0)" title="Approval" class="btn-xs btn-success waves-effect waves-light" onclick="submit_approval_status_investasi(' . $id . ')"><i class="fas fa-check-circle"></i> Tanda Tangan VP 1  </a>';
    //             $sig_2 .= '<a href="javascript:void(0)" title="Approval" class="btn-xs btn-success waves-effect waves-light" onclick="submit_approval_status_investasi(' . $id . ')"><i class="fas fa-check-circle"></i> Tanda Tangan VP 1  </a>'; // Sama untuk sig_2
    //             $row[] = $sig_1;
    //             $row[] = $sig_2;
    //         }

    //         $row[] = $actions;

    //         // Tombol Detail
    //         $row[] = '<a href="javascript:void(0)" onclick="show_detail(\'' . encrypt_url($item->id_pengajuan_pembelian_investasi) . '\')" title="Detail Purchase Request" class="btn-xs btn-info waves-effect waves-light"><i class="fas fa-users"></i> Detail </a>';

    //         // Kolom Status
    //         switch (strtolower($item->status)) {
    //             case 'diproses':
    //                 $status_badge = '<span class="badge badge-warning">Diproses</span>';
    //                 break;
    //             case 'direview':
    //                 $status_badge = '<span class="badge badge-info">Direview</span>';
    //                 break;
    //             case 'disetujui':
    //                 $status_badge = '<span class="badge badge-success">Disetujui</span>';
    //                 break;
    //             case 'ditolak':
    //                 $status_badge = '<span class="badge badge-danger">Ditolak</span>';
    //                 break;
    //             default:
    //                 $status_badge = '<span class="badge badge-secondary">' . ucfirst($item->status) . '</span>';
    //                 break;
    //         }

    //         $columns = [
    //             'No',
    //             'Aksi', // atau 'Tindakan'
    //             'Detail',
    //             'Status',
    //             'PR Number',
    //             'Perusahaan',
    //             'Investasi',
    //             'Klasifikasi',
    //             'Sifat',
    //             'Nilai Investasi',
    //             'Wilayah Operasi',
    //             'File FSNBD',
    //         ];

    //         $row[] = $status_badge;

    //         // Kolom Data
    //         $row[] = $item->pr_number;
    //         $row[] = $item->perusahaan;
    //         $row[] = $item->investasi;
    //         $row[] = $item->id_klasifikasi;
    //         $row[] = $item->sifat;
    //         $row[] = $item->nilai_investasi;
    //         $row[] = $item->wilayah_operasi;
    //         $row[] = $item->file_fsnbd;

    //         // Tambahan data keekonomian jika role sesuai
    //         if (in_array($role, ['CPI', 'Direktur'])) {
    //             $columns = array_merge($columns, [
    //                 'ID Keekonomian',
    //                 'NPV',
    //                 'IRR',
    //                 'PP',
    //                 'PI',
    //                 'File FS',
    //                 'File PR',
    //                 'File Spesifikasi',
    //                 'File Tambahan',
    //             ]);
    //             $row[] = $item->id_keekonomian;
    //             $row[] = $item->npv;
    //             $row[] = $item->irr;
    //             $row[] = $item->pp;
    //             $row[] = $item->pi;
    //             $row[] = $item->file_fs;
    //             $row[] = $item->file_pr;
    //             $row[] = $item->file_spesifikasi;
    //             $row[] = $item->file_additional;
    //         }
    //         if (in_array($role, ['VP'])) {
    //             $row[] = $item->id_keekonomian;
    //             $row[] = $item->npv;
    //             $row[] = $item->irr;
    //             $row[] = $item->pp;
    //             $row[] = $item->pi;
    //             $row[] = $item->file_fs;
    //             $row[] = $item->file_pr;
    //             $row[] = $item->file_spesifikasi;
    //             $row[] = $item->file_additional;
    //         }

    //         $data[] = $row;
    //     }

    //     // Output response datatable
    //     $output = [
    //         "draw"            => $_POST['draw'],
    //         "recordsTotal"    => $this->purchase_request_investasi->count_all(),
    //         "recordsFiltered" => $this->purchase_request_investasi->count_filtered(),
    //         "data"            => $data,
    //         "columns"         => $columns,
    //     ];

    //     echo json_encode($output);
    // }

}
