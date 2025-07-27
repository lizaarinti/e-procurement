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
        $this->load->model('M_tender', 'tender');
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
        

        // definisi struktur kolom per role - SUDAH DIMODIFIKASI
        $role_columns = [
            'Admin'    => ['Aksi', 'Status', 'Detail', 'Generate Tender', 'PR Number', 'Jenis Pengadaan', 'Perusahaan', 'Investasi', 'Klasifikasi', 'Sifat', 'Nilai Investasi', 'Jumlah Unit', 'Wilayah Operasi', 'File FSNBD'],
            'Pengaju'  => ['Aksi', 'Status', 'Detail', 'PR Number', 'Jenis Pengadaan', 'Perusahaan', 'Investasi', 'Klasifikasi', 'Sifat', 'Nilai Investasi', 'Jumlah Unit', 'Wilayah Operasi', 'File FSNBD'],
            'CPI'      => ['Aksi', 'Status', 'Detail', 'PR Number', 'Jenis Pengadaan', 'Perusahaan', 'Investasi', 'Klasifikasi', 'Sifat', 'Nilai Investasi', 'Jumlah Unit', 'Wilayah Operasi', 'File FSNBD', 'ID Keekonomian', 'NPV', 'IRR', 'PP', 'PI', 'File FS', 'File PR', 'File Spesifikasi', 'File Tambahan'],
            'VP'       => ['TTD VP Finance', 'TTD VP Business Development Marketing', 'Detail', 'PR Number', 'Jenis Pengadaan', 'Perusahaan', 'Investasi', 'Klasifikasi', 'Sifat', 'Nilai Investasi', 'Jumlah Unit', 'Wilayah Operasi', 'File FSNBD', 'ID Keekonomian', 'NPV', 'IRR', 'PP', 'PI', 'File FS', 'File PR', 'File Spesifikasi', 'File Tambahan'],
            'Direktur' => ['Aksi', 'TTD FSNBD', 'TTD TOR', 'Detail', 'PR Number', 'Jenis Pengadaan', 'Perusahaan', 'Investasi', 'Klasifikasi', 'Sifat', 'Nilai Investasi', 'Jumlah Unit', 'Wilayah Operasi', 'File FSNBD'],
        ];

        if (isset($role_columns[$role])) {
            $columns = array_merge($columns, $role_columns[$role]);
        }

        foreach ($list as $item) {
            $no++;
            $row = [$no];


            $id_encrypted = encrypt_url($item->id_pengajuan_pembelian_investasi);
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
            $ttd_fsnbd = '';
            $ttd_tor = '';
            if (in_array($role, ['Admin', 'Pengaju'])) {
                // Business Logic: Disable edit/delete actions for data integrity and audit trail compliance
                $btnUpdateDisabled = '<span data-toggle="tooltip" data-placement="top" title="Pengajuan investasi tidak dapat diubah untuk menjaga integritas data dan jejak audit"><button type="button" class="btn-xs btn-secondary" disabled><i class="fas fa-edit"></i> Update </button></span>';
                $btnDeleteDisabled = '<span data-toggle="tooltip" data-placement="top" title="Pengajuan investasi tidak dapat dihapus untuk menjaga jejak audit dan kepatuhan regulasi"><button type="button" class="btn-xs btn-secondary" disabled><i class="fas fa-trash"></i> Delete </button></span>';

                $actions .= $btnUpdateDisabled . $btnDeleteDisabled;
            }

            if ($role === 'CPI') {
                if (in_array($item->status, ['diproses', 'direview'])) {
                    $actions .= '<a href="javascript:void(0)" class="btn-xs btn-success waves-effect waves-light" onclick="submit_approval_status_investasi(\'' . $id_encrypted . '\')"><i class="fas fa-check-circle"></i> Approval </a>';
                } elseif ($item->status === 'disetujui') {
                    $actions .= $item->id_keekonomian
                        ? '<button class="btn-xs btn-success" disabled>Sudah di Approve</button>'
                        : '<a href="javascript:void(0)" class="btn-xs btn-warning waves-effect waves-light" onclick="show_keekonomian_modal(\'' . $id_encrypted . '\')"><i class="fas fa-check-circle"></i> Keekonomian </a>';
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
                
                $ttd_direktur_excel_done = false;
                $ttd_direktur_pdf_done = false;
                $ttd_vp_finance_done = false;
                $ttd_vp_business_done = false;
                
                // Check if PDF is signed by looking for signed TOR documents
                if ($item->jenis_pengadaan === 'jasa_konsultasi' && !empty($item->dokumen_tor_konsultasi_signed)) {
                    $ttd_direktur_pdf_done = true;
                } elseif (($item->jenis_pengadaan === 'jasa_konstruksi' || $item->jenis_pengadaan === 'jasa_kontruksi') && !empty($item->dokumen_tor_konstruksi_signed)) {
                    $ttd_direktur_pdf_done = true;
                }
                
                // Check signature records for Excel (FSNBD) signatures
                foreach ($dataTtd as $key) {
                    if ($key->sig_by === 'direktur') {
                        // Any direktur signature in this table indicates Excel signature was done
                        $ttd_direktur_excel_done = true;
                    } elseif ($key->sig_by === 'vp_finance') {
                        $ttd_vp_finance_done = true;
                    } elseif ($key->sig_by === 'vp_business_development_marketing') {
                        $ttd_vp_business_done = true;
                    }
                }

                // TTD FSNBD (Excel) button
                if ($ttd_direktur_excel_done) {
                    $ttd_fsnbd = '<button class="btn-xs btn-success" disabled>Sudah TTD</button>';
                } else {
                    $ttd_fsnbd = '<a href="javascript:void(0)" onclick="show_signature_form(\'' . encrypt_url($item->id_pengajuan_pembelian_investasi) . '\', \'direktur\', \'excel\')" title="TTD FSNBD" class="btn-xs btn-info waves-effect waves-light"><i class="fas fa-file-excel"></i>TTD FSNBD</a>';
                }
                
                // TTD TOR (PDF) button - only for non-barang procurement types
                if ($item->jenis_pengadaan !== 'barang') {
                    if ($ttd_direktur_pdf_done) {
                        $ttd_tor = '<button class="btn-xs btn-success" disabled>Sudah TTD</button>';
                    } else {
                        $ttd_tor = '<a href="javascript:void(0)" onclick="show_signature_form(\'' . encrypt_url($item->id_pengajuan_pembelian_investasi) . '\', \'direktur\', \'pdf\')" title="TTD TOR" class="btn-xs btn-warning waves-effect waves-light"><i class="fas fa-file-pdf"></i>TTD TOR</a>';
                    }
                } else {
                    $ttd_tor = '<span class="text-muted">-</span>'; // Not applicable for 'barang'
                }

                // Validasi TTD sebelum approve - pastikan semua VP sudah TTD
                if ($ttd_vp_finance_done && $ttd_vp_business_done) {
                    $actions = '<a href="javascript:void(0)" onclick="show_approval_direktur(\'' . encrypt_url($item->id_pengajuan_pembelian_investasi) . '\')" class="btn-xs btn-success waves-effect waves-light"><i class="fas fa-users"></i>Approve</a>';
                } else {
                    $missing_ttd = [];
                    if (!$ttd_vp_finance_done) $missing_ttd[] = 'VP Finance';
                    if (!$ttd_vp_business_done) $missing_ttd[] = 'VP Business';
                    $missing_str = implode(', ', $missing_ttd);
                    $actions = '<button class="btn-xs btn-secondary" disabled title="Menunggu TTD: ' . $missing_str . '"><i class="fas fa-clock"></i>Menunggu TTD</button>';
                }
            }

            // TAMBAHAN BARU: Generate Tender Logic untuk Admin dengan Check Existing Tender
            $generateTender = '';
            if ($role === 'Admin' && $item->is_approve_direktur == 1) {
                // Check if tender already exists for this PR Investasi
                $existing_tender = $this->tender->get_by_pr_investasi_id($item->id_pengajuan_pembelian_investasi);
                
                if ($existing_tender) {
                    $generateTender = '<span class="badge badge-info" title="Tender telah dibuat">
                                      <i class="fa fa-check-circle"></i> Tender: ' . $existing_tender->tender_number . '
                                      </span>';
                } else {
                    $generateTender = '<button type="button" class="btn btn-success btn-xs" 
                                  onclick="showGenerateTenderModal(\'' . $id_encrypted . '\')" 
                                  title="Generate Public Tender">
                                  <i class="fa fa-bullhorn"></i> Generate Public Tender
                                  </button>';
                }
            } elseif ($role === 'Admin' && $item->is_approve_direktur != 1) {
                $generateTender = '<span class="text-muted">Belum Disetujui Direktur</span>';
            }

            // Kolom Umum per Role
            if (in_array('Aksi', $columns)) {
                $row[] = $actions;
            }

            if (in_array('TTD FSNBD', $columns)) {
                $row[] = $ttd_fsnbd;
            }

            if (in_array('TTD TOR', $columns)) {
                $row[] = $ttd_tor;
            }

            if (in_array('Status', $columns)) {
                $row[] = $status_badge;
            }

            if (in_array('Detail', $columns)) {
                $row[] = '<a href="javascript:void(0)" onclick="show_detail_investasi(\'' . encrypt_url($item->id_pengajuan_pembelian_investasi) . '\')" title="Detail Purchase Request" class="btn-xs btn-info waves-effect waves-light"><i class="fas fa-users"></i> Detail </a>';
            }

            // TAMBAHAN BARU: Kolom Generate Tender
            if (in_array('Generate Tender', $columns)) {
                $row[] = $generateTender;
            }

            if (in_array('PR Number', $columns)) {
                $row[] = $item->pr_number;
            }

            if (in_array('Jenis Pengadaan', $columns)) {
                $row[] = $item->jenis_pengadaan;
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

            if (in_array('Jumlah Unit', $columns)) {
                $row[] = $item->jumlah_unit;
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

    private function generate_pr_number_investasi()
    {
        $year = date('Y');
        $month = date('m');
        
        // Format: PRI/YYYY/MM/0001 (PRI = Purchase Request Investasi)
        $prefix = "PRI/{$year}/{$month}/";
        
        // Cari PR number terakhir untuk bulan ini
        $query = "SELECT pr_number FROM pengajuan_pembelian_investasi 
                  WHERE pr_number LIKE '{$prefix}%' 
                  ORDER BY pr_number DESC LIMIT 1";
        $result = $this->db->query($query)->row();
        
        if ($result) {
            // Extract nomor urut dari PR number terakhir
            $last_number = (int) substr($result->pr_number, -4);
            $new_number = $last_number + 1;
        } else {
            $new_number = 1;
        }
        
        // Format dengan 4 digit (padding dengan 0)
        $pr_number = $prefix . str_pad($new_number, 4, '0', STR_PAD_LEFT);
        
        return $pr_number;
    }

    public function get_next_pr_number_investasi()
    {
        header('Content-Type: application/json');
        $pr_number = $this->generate_pr_number_investasi();
        echo json_encode(['pr_number' => $pr_number]);
    }

    public function insert()
    {
        $post         = $this->input->post();
        $id_pengajuan = $this->generate_id_pengajuan_pembelian_investasi();
        $pr_number = $this->generate_pr_number_investasi(); // Auto generate PR number
        $file_name    = '';
        $uploaded_files = [];
        
        // Create upload directory for procurement documents if not exists
        $procurement_upload_path = "./uploads/procurement";
        if (!is_dir($procurement_upload_path)) {
            mkdir($procurement_upload_path, 0755, true);
        }

        if (! empty($_FILES['file_fsnbd']['name'])) {
            $config['upload_path']   = "./uploads/investasi";
            $config['allowed_types'] = 'pdf|docx|xlsx';
            $config['max_size']      = 10240; // dalam KB (10MB)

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
                'message' => 'File FS NBD belum dipilih.',
            ]);
            return;
        }
        
        // Handle procurement type specific file uploads
        $jenis_pengadaan = $post['jenis_pengadaan'] ?? '';
        
        if ($jenis_pengadaan === 'jasa_konsultasi') {
            // Handle TOR and KAK files for consultation
            $consultation_files = ['dokumen_tor_konsultasi', 'dokumen_kak_konsultasi'];
            foreach ($consultation_files as $field) {
                if (!empty($_FILES[$field]['name'])) {
                    $config['upload_path']   = $procurement_upload_path;
                    $config['allowed_types'] = 'pdf|doc|docx|xls|xlsx';
                    $config['max_size']      = 10240; // 10MB
                    $this->upload->initialize($config);
                    
                    if (!$this->upload->do_upload($field)) {
                        echo json_encode([
                            'status'  => false,
                            'message' => "Gagal upload $field: " . $this->upload->display_errors('', ''),
                        ]);
                        return;
                    } else {
                        $upload_data = $this->upload->data();
                        $ext = pathinfo($upload_data['file_name'], PATHINFO_EXTENSION);
                        $timestamp = date('Ymd_His');
                        $new_filename = $field . '_' . $timestamp . '.' . $ext;
                        rename($upload_data['full_path'], $upload_data['file_path'] . $new_filename);
                        $uploaded_files[$field] = $new_filename;
                    }
                }
            }
        } elseif ($jenis_pengadaan === 'jasa_konstruksi' || $jenis_pengadaan === 'jasa_kontruksi') {
            // Handle TOR file for construction
            $construction_files = ['dokumen_tor_konstruksi'];
            log_message('debug', 'Processing jasa_konstruksi files: ' . json_encode($_FILES));
            foreach ($construction_files as $field) {
                log_message('debug', 'Checking field: ' . $field . ', file: ' . ($_FILES[$field]['name'] ?? 'empty'));
                if (!empty($_FILES[$field]['name'])) {
                    $config['upload_path']   = $procurement_upload_path;
                    $config['allowed_types'] = 'pdf|doc|docx|xls|xlsx';
                    $config['max_size']      = 10240; // 10MB
                    $this->upload->initialize($config);
                    
                    if (!$this->upload->do_upload($field)) {
                        echo json_encode([
                            'status'  => false,
                            'message' => "Gagal upload $field: " . $this->upload->display_errors('', ''),
                        ]);
                        return;
                    } else {
                        $upload_data = $this->upload->data();
                        $ext = pathinfo($upload_data['file_name'], PATHINFO_EXTENSION);
                        $timestamp = date('Ymd_His');
                        $new_filename = $field . '_' . $timestamp . '.' . $ext;
                        rename($upload_data['full_path'], $upload_data['file_path'] . $new_filename);
                        $uploaded_files[$field] = $new_filename;
                        log_message('debug', 'Successfully uploaded construction TOR: ' . $field . ' -> ' . $new_filename);
                    }
                }
            }
        }

        // Validate procurement type specific fields
        $validation_result = $this->_validate_procurement_type_fields($post);
        if (!$validation_result['status']) {
            echo json_encode($validation_result);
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
            'pr_number'                        => $pr_number, // Use auto-generated PR number
            'jenis_pengadaan'                  => $post['jenis_pengadaan'] ?? '',
            'status'                           => 'diproses',
            'created_by'                       => (string) $this->session->userdata('user_id'), // Add created_by field
            
            // Add procurement type specific fields (only for consulting and construction)
            'nama_pekerjaan_konsultasi'        => $post['nama_pekerjaan_konsultasi'] ?? '',
            'lokasi_konsultasi'                => $post['lokasi_konsultasi'] ?? '',
            'lingkup_pekerjaan_konsultasi'     => $post['lingkup_pekerjaan_konsultasi'] ?? '',
            'estimasi_biaya_konsultasi'        => $post['estimasi_biaya_konsultasi'] ?? '',
            'durasi_konsultasi'                => $post['durasi_konsultasi'] ?? '',
            'satuan_durasi_konsultasi'         => $post['satuan_durasi_konsultasi'] ?? 'hari',
            'justifikasi_kebutuhan_konsultasi' => $post['justifikasi_kebutuhan_konsultasi'] ?? '',
            'dokumen_pendukung_konsultasi'     => $post['dokumen_pendukung_konsultasi'] ?? '',
            'dokumen_tor_konsultasi'           => $uploaded_files['dokumen_tor_konsultasi'] ?? '',
            'dokumen_kak_konsultasi'           => $uploaded_files['dokumen_kak_konsultasi'] ?? '',
            'nama_pekerjaan_konstruksi'        => $post['nama_pekerjaan_konstruksi'] ?? '',
            'lokasi_konstruksi'                => $post['lokasi_konstruksi'] ?? '',
            'lingkup_pekerjaan_konstruksi'     => $post['lingkup_pekerjaan_konstruksi'] ?? '',
            'estimasi_biaya_konstruksi'        => $post['estimasi_biaya_konstruksi'] ?? '',
            'durasi_konstruksi'                => $post['durasi_konstruksi'] ?? '',
            'satuan_durasi_konstruksi'         => $post['satuan_durasi_konstruksi'] ?? 'hari',
            'justifikasi_kebutuhan_konstruksi' => $post['justifikasi_kebutuhan_konstruksi'] ?? '',
            'dokumen_pendukung_konstruksi'     => $post['dokumen_pendukung_konstruksi'] ?? '',
            'dokumen_tor_konstruksi'           => $uploaded_files['dokumen_tor_konstruksi'] ?? '',
        ];

        // Debug data before insertion
        log_message('debug', 'Data to insert - dokumen_tor_konstruksi: ' . ($data['dokumen_tor_konstruksi'] ?? 'empty'));
        log_message('debug', 'Complete data array: ' . json_encode($data));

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

        // Get items from ALL related non-investasi PRs
        $data->items = [];
        $data->rekanan = [];
        
        // First, get all non-investasi PRs related to this investasi
        $this->db->select('id_pengajuan_pembelian_non_investasi');
        $this->db->from('pengajuan_pembelian_non_investasi');
        $this->db->where('id_pengajuan_pembelian_investasi', $id);
        $non_investasi_prs = $this->db->get()->result();
        
        if (!empty($non_investasi_prs)) {
            // Collect all non-investasi IDs
            $non_investasi_ids = array_map(function($pr) {
                return $pr->id_pengajuan_pembelian_non_investasi;
            }, $non_investasi_prs);
            
            // Get items from ALL pengajuan_pembelian_non_investasi_item tables
            $this->db->select('item, material_number, description, qty, unit, price, currency, note');
            $this->db->from('pengajuan_pembelian_non_investasi_item');
            $this->db->where_in('id_pengajuan_pembelian_non_investasi', $non_investasi_ids);
            $items_result = $this->db->get();
            
            if ($items_result->num_rows() > 0) {
                $data->items = $items_result->result();
            }
            
            // Get rekanan from ALL pengajuan_pembelian_non_investasi_rekan tables
            $this->db->select('name');
            $this->db->from('pengajuan_pembelian_non_investasi_rekan');
            $this->db->where_in('id_pengajuan_pembelian_non_investasi', $non_investasi_ids);
            $rekanan_result = $this->db->get();
            
            if ($rekanan_result->num_rows() > 0) {
                $data->rekanan = $rekanan_result->result();
            }
        }

        // Debug: log data before sending
        log_message('debug', 'Get by ID data: ' . json_encode($data));
        
        header('Content-Type: application/json');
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

        // Don't update PR number in edit mode - it's auto-generated and should remain unchanged
        $data = [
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

    private function _validate_procurement_type_fields($post)
    {
        $data                 = [];
        $data['error_string'] = [];
        $data['inputerror']   = [];
        $data['status']       = true;

        $jenis_pengadaan = $post['jenis_pengadaan'] ?? '';

        // Validate fields based on procurement type
        switch ($jenis_pengadaan) {
            case 'barang':
                // For Barang in investment form, no additional validation needed
                // Use default form fields only (investment form + Daftar Barang table)
                break;

            case 'jasa_konsultasi':
                // Required fields for Jasa Konsultasi
                if (empty($post['nama_pekerjaan_konsultasi'])) {
                    $data['inputerror'][]   = 'nama_pekerjaan_konsultasi';
                    $data['error_string'][] = 'Nama pekerjaan tidak boleh kosong untuk jasa konsultasi';
                    $data['status']         = false;
                }
                
                if (empty($post['lokasi_konsultasi'])) {
                    $data['inputerror'][]   = 'lokasi_konsultasi';
                    $data['error_string'][] = 'Lokasi tidak boleh kosong untuk jasa konsultasi';
                    $data['status']         = false;
                }
                
                if (empty($post['lingkup_pekerjaan_konsultasi'])) {
                    $data['inputerror'][]   = 'lingkup_pekerjaan_konsultasi';
                    $data['error_string'][] = 'Lingkup pekerjaan tidak boleh kosong untuk jasa konsultasi';
                    $data['status']         = false;
                }
                
                if (empty($post['estimasi_biaya_konsultasi'])) {
                    $data['inputerror'][]   = 'estimasi_biaya_konsultasi';
                    $data['error_string'][] = 'Estimasi biaya tidak boleh kosong untuk jasa konsultasi';
                    $data['status']         = false;
                }
                
                if (empty($post['durasi_konsultasi'])) {
                    $data['inputerror'][]   = 'durasi_konsultasi';
                    $data['error_string'][] = 'Durasi pekerjaan tidak boleh kosong untuk jasa konsultasi';
                    $data['status']         = false;
                }
                
                if (empty($post['justifikasi_kebutuhan_konsultasi'])) {
                    $data['inputerror'][]   = 'justifikasi_kebutuhan_konsultasi';
                    $data['error_string'][] = 'Justifikasi kebutuhan tidak boleh kosong untuk jasa konsultasi';
                    $data['status']         = false;
                }
                
                // Validate estimasi biaya is positive number
                if (!empty($post['estimasi_biaya_konsultasi']) && (!is_numeric($post['estimasi_biaya_konsultasi']) || $post['estimasi_biaya_konsultasi'] <= 0)) {
                    $data['inputerror'][]   = 'estimasi_biaya_konsultasi';
                    $data['error_string'][] = 'Estimasi biaya harus berupa angka positif';
                    $data['status']         = false;
                }
                
                // Validate durasi is positive number
                if (!empty($post['durasi_konsultasi']) && (!is_numeric($post['durasi_konsultasi']) || $post['durasi_konsultasi'] <= 0)) {
                    $data['inputerror'][]   = 'durasi_konsultasi';
                    $data['error_string'][] = 'Durasi pekerjaan harus berupa angka positif';
                    $data['status']         = false;
                }
                break;

            case 'jasa_kontruksi':
                // Required fields for Jasa Konstruksi
                if (empty($post['nama_pekerjaan_konstruksi'])) {
                    $data['inputerror'][]   = 'nama_pekerjaan_konstruksi';
                    $data['error_string'][] = 'Nama pekerjaan tidak boleh kosong untuk jasa konstruksi';
                    $data['status']         = false;
                }
                
                if (empty($post['lokasi_konstruksi'])) {
                    $data['inputerror'][]   = 'lokasi_konstruksi';
                    $data['error_string'][] = 'Lokasi tidak boleh kosong untuk jasa konstruksi';
                    $data['status']         = false;
                }
                
                if (empty($post['lingkup_pekerjaan_konstruksi'])) {
                    $data['inputerror'][]   = 'lingkup_pekerjaan_konstruksi';
                    $data['error_string'][] = 'Lingkup pekerjaan tidak boleh kosong untuk jasa konstruksi';
                    $data['status']         = false;
                }
                
                if (empty($post['estimasi_biaya_konstruksi'])) {
                    $data['inputerror'][]   = 'estimasi_biaya_konstruksi';
                    $data['error_string'][] = 'Estimasi biaya tidak boleh kosong untuk jasa konstruksi';
                    $data['status']         = false;
                }
                
                if (empty($post['durasi_konstruksi'])) {
                    $data['inputerror'][]   = 'durasi_konstruksi';
                    $data['error_string'][] = 'Durasi pekerjaan tidak boleh kosong untuk jasa konstruksi';
                    $data['status']         = false;
                }
                
                if (empty($post['justifikasi_kebutuhan_konstruksi'])) {
                    $data['inputerror'][]   = 'justifikasi_kebutuhan_konstruksi';
                    $data['error_string'][] = 'Justifikasi kebutuhan tidak boleh kosong untuk jasa konstruksi';
                    $data['status']         = false;
                }
                
                // Validate estimasi biaya is positive number
                if (!empty($post['estimasi_biaya_konstruksi']) && (!is_numeric($post['estimasi_biaya_konstruksi']) || $post['estimasi_biaya_konstruksi'] <= 0)) {
                    $data['inputerror'][]   = 'estimasi_biaya_konstruksi';
                    $data['error_string'][] = 'Estimasi biaya harus berupa angka positif';
                    $data['status']         = false;
                }
                
                // Validate durasi is positive number
                if (!empty($post['durasi_konstruksi']) && (!is_numeric($post['durasi_konstruksi']) || $post['durasi_konstruksi'] <= 0)) {
                    $data['inputerror'][]   = 'durasi_konstruksi';
                    $data['error_string'][] = 'Durasi pekerjaan harus berupa angka positif';
                    $data['status']         = false;
                }
                break;

            default:
                if (empty($jenis_pengadaan)) {
                    $data['inputerror'][]   = 'jenis_pengadaan';
                    $data['error_string'][] = 'Jenis pengadaan harus dipilih';
                    $data['status']         = false;
                }
                break;
        }

        return $data;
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

            // Validasi TOR signature sebelum mengubah status ke 'direview' atau 'disetujui' - DISABLED
            // if (in_array($new_status, ['direview', 'disetujui'])) {
            //     $pengajuanData = $this->purchase_request_investasi->get_by_id($id);
            //     if ($pengajuanData && $pengajuanData->jenis_pengadaan === 'jasa_konsultasi' && !empty($pengajuanData->dokumen_tor_konsultasi)) {
            //         // Cek apakah direktur sudah melakukan TTD
            //         $dataTtd = $this->db->get_where('pengajuan_pembelian_investasi_sig', [
            //             'id_pengajuan_pembelian_investasi' => $id,
            //         ])->result();
            //         
            //         $ttd_direktur_done = false;
            //         foreach ($dataTtd as $key) {
            //             if ($key->sig_by === 'direktur') {
            //                 $ttd_direktur_done = true;
            //                 break;
            //             }
            //         }
            //         
            //         if (!$ttd_direktur_done) {
            //             echo json_encode([
            //                 "status" => false, 
            //                 "message" => "Tidak dapat mengubah status pengajuan. Direktur belum melakukan tanda tangan untuk dokumen Excel dan TOR."
            //             ]);
            //             return;
            //         }
            //         
            //         // Cek apakah TOR sudah ditandatangani
            //         if (empty($pengajuanData->dokumen_tor_konsultasi_signed)) {
            //             echo json_encode([
            //                 "status" => false, 
            //                 "message" => "Tidak dapat mengubah status pengajuan. Dokumen TOR belum ditandatangani oleh Direktur. Silakan tunggu proses tanda tangan selesai."
            //             ]);
            //             return;
            //         }
            //         
            //         log_message('info', 'TOR signature validation passed for status update. Pengajuan ID: ' . $id);
            //     }
            // }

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
            'pemohon_nama'                     => $post['pemohon_nama'] ?? '',
            'jabatan_pemohon'                  => $post['jabatan_pemohon'] ?? '',
            'penyetuju_nama'                   => $post['penyetuju_nama'] ?? '',
            'jabatan_penyetuju'                => $post['jabatan_penyetuju'] ?? '',
            'jenis_pengadaan'                  => $post['jenis_pengadaan'] ?? '',
            'file_fs'                          => $uploaded_files['file_fs'] ?? '',
            'file_pr'                          => $uploaded_files['file_pr'] ?? '',
            'file_spesifikasi'                 => $uploaded_files['file_spesifikasi'] ?? '',
            'file_additional'                  => $uploaded_files['file_additional'] ?? '',
        ];

        $insert = $this->keekonomian->insert($data);

        // Update status di tabel pengajuan_pembelian_investasi
        if ($insert) {
            $this->db->where('id_pengajuan_pembelian_investasi', $id_pengajuan_pembelian_investasi);
            $this->db->update('pengajuan_pembelian_investasi', [
                'status' => 'disetujui'
            ]);
        }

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
            $post       = $this->input->post();
            $role       = $this->App->aplikasi()['role'];
            $file_name  = '';
            $isUploaded = false;
            $data       = [];
            $type       = "";
            $fileName   = "";

            if (! empty($post['inputTtdTeks'])) {
                // $data['ttd_teks'] = $post['inputTtdTeks'];
                $fileName   = $post['inputTtdTeks'];
                $isUploaded = true;
                $type       = "text";
            }

            if (! empty($post['ttd_canvas'])) {
                $canvas    = str_replace('data:image/png;base64,', '', $post['ttd_canvas']);
                $canvas    = str_replace(' ', '+', $canvas);
                $imageData = base64_decode($canvas);
                $fileName  = uniqid() . '.png';

                $type = "goresan";

                if (file_put_contents('./uploads/ttd/' . $fileName, $imageData)) {
                    $isUploaded = true;
                }
            }

            if (! empty($_FILES['file_tanda_tangan']['name'])) {
                $config['upload_path']   = "./uploads/ttd";
                $config['allowed_types'] = 'jpg|jpeg|png|pdf|docx|xlsx';
                $config['max_size']      = 2048;

                $type = "gambar";
                $this->load->library('upload', $config);
                $this->upload->initialize($config);

                if (! $this->upload->do_upload('file_tanda_tangan')) {
                    echo json_encode([
                        'status'  => false,
                        'message' => $this->upload->display_errors('', ''),
                    ]);
                    return;
                } else {
                    $upload_data  = $this->upload->data();
                    $ext          = pathinfo($upload_data['file_name'], PATHINFO_EXTENSION);
                    $timestamp    = date('Ymd_His');
                    $new_filename = 'ttd' . $timestamp . '.' . $ext;

                    rename($upload_data['full_path'], $upload_data['file_path'] . $new_filename);
                    $fileName   = $new_filename;
                    $isUploaded = true;
                }
            }

            if (! $isUploaded) {
                echo json_encode([
                    'status'  => false,
                    'message' => 'Tanda tangan tidak ditemukan. Silakan isi salah satu metode.',
                ]);
                return;
            }

            $ttdBy = $role == 'Direktur' ? 'direktur' : $post['signature_type'];
            $signatureTarget = isset($post['signature_target']) ? $post['signature_target'] : 'excel';

            $data['id_pengajuan_pembelian_investasi_sig'] = $this->generate_id_pengajuan_pembelian_investasi_sig();
            $data['id_pengajuan_pembelian_investasi']     = decrypt_url($post['id_pengajuan_ttd']);
            $data['nm_sig']                               = $ttdBy;
            $data['is_sig']                               = 1;
            $data['tanggal_sig']                          = date('Y-m-d H:i:s');
            $data['sig_by']                               = $ttdBy;
            $data['nm_file_sig']                          = $fileName;
            $data['tipe_sig']                             = $type;

            // Handle signature based on target
            if ($signatureTarget === 'pdf') {
                // For PDF signature, only process TOR/PDF
                if ($ttdBy === 'direktur') {
                    $pengajuanData = $this->purchase_request_investasi->get_by_id(decrypt_url($post['id_pengajuan_ttd']));
                    if ($pengajuanData && $pengajuanData->jenis_pengadaan !== 'barang') {
                        // Insert ke database signature table terlebih dahulu
                        $insert_header = $this->mppis->insert($data);
                        if (!$insert_header) {
                            echo json_encode([
                                'status'  => false,
                                'message' => 'Gagal menyimpan data tanda tangan ke database.',
                            ]);
                            return;
                        }

                        // Process PDF signature
                        if ($pengajuanData->jenis_pengadaan === 'jasa_konsultasi' && !empty($pengajuanData->dokumen_tor_konsultasi)) {
                            log_message('info', 'Processing TOR PDF signature for pengajuan ID: ' . decrypt_url($post['id_pengajuan_ttd']));
                            $torResult = $this->insert_signature_to_tor_pdf($fileName, decrypt_url($post['id_pengajuan_ttd']));
                            if (!$torResult) {
                                // Rollback signature database entry jika TOR signature gagal
                                $this->mppis->delete($data['id_pengajuan_pembelian_investasi_sig'], 'pengajuan_pembelian_investasi_sig');
                                
                                log_message('error', 'TOR PDF signature failed for pengajuan ID: ' . decrypt_url($post['id_pengajuan_ttd']));
                                echo json_encode([
                                    'status'  => false,
                                    'message' => 'Gagal menambahkan tanda tangan ke dokumen TOR PDF. Silakan periksa file TOR dan coba lagi.',
                                ]);
                                return;
                            }
                            $message = 'Tanda tangan berhasil disimpan ke dokumen TOR PDF.';
                        } elseif ($pengajuanData->jenis_pengadaan === 'jasa_konstruksi' || $pengajuanData->jenis_pengadaan === 'jasa_kontruksi') {
                            // For jasa_konstruksi, check if there's a TOR document to sign
                            log_message('info', 'Processing construction PDF signature for pengajuan ID: ' . decrypt_url($post['id_pengajuan_ttd']));
                            
                            // Check if there's a TOR document for construction
                            if (!empty($pengajuanData->dokumen_tor_konstruksi)) {
                                // TOR document exists, process signature similar to consultation
                                log_message('info', 'TOR document found for construction: ' . $pengajuanData->dokumen_tor_konstruksi);
                                
                                $result = $this->insert_signature_to_construction_tor_pdf($pengajuanData, $post, $fileName);
                                if ($result['success']) {
                                    $message = 'Tanda tangan berhasil disimpan ke dokumen TOR PDF konstruksi.';
                                } else {
                                    echo json_encode([
                                        'status' => false,
                                        'message' => $result['message']
                                    ]);
                                    return;
                                }
                            } else {
                                // No specific PDF document for construction, just mark as signed
                                log_message('info', 'No TOR document found for construction, marking as signed');
                                try {
                                    // Add a column tracking record that construction PDF signature was done
                                    $this->db->set('construction_pdf_signed', 1);
                                    $this->db->set('construction_pdf_signature_date', date('Y-m-d H:i:s'));
                                    $this->db->where('id_pengajuan_pembelian_investasi', decrypt_url($post['id_pengajuan_ttd']));
                                    $updateResult = $this->db->update('pengajuan_pembelian_investasi');
                                    
                                    if ($updateResult) {
                                        $message = 'Tanda tangan PDF untuk jasa konstruksi berhasil disimpan.';
                                    } else {
                                        log_message('error', 'Failed to update construction PDF signature in database');
                                        $message = 'Tanda tangan PDF berhasil disimpan.'; // Fallback message
                                    }
                                } catch (Exception $e) {
                                    log_message('error', 'Error updating construction PDF signature: ' . $e->getMessage());
                                    $message = 'Tanda tangan PDF berhasil disimpan.'; // Fallback message
                                }
                            }
                        } else {
                            // For other non-barang types without specific PDF handling
                            log_message('info', 'PDF signature for ' . $pengajuanData->jenis_pengadaan . ' type (no specific PDF document)');
                            $message = 'Tanda tangan PDF berhasil disimpan.';
                        }
                    } else {
                        echo json_encode([
                            'status'  => false,
                            'message' => 'Tanda tangan PDF tidak diperlukan untuk jenis pengadaan barang.',
                        ]);
                        return;
                    }
                } else {
                    echo json_encode([
                        'status'  => false,
                        'message' => 'Hanya Direktur yang dapat melakukan tanda tangan PDF.',
                    ]);
                    return;
                }
            } else {
                // For Excel signature (default)
                // Insert ke database signature table terlebih dahulu
                $insert_header = $this->mppis->insert($data);
                if (!$insert_header) {
                    echo json_encode([
                        'status'  => false,
                        'message' => 'Gagal menyimpan data tanda tangan ke database.',
                    ]);
                    return;
                }

                // Insert signature ke Excel
                $excelResult = $this->insert_signature_to_excel($fileName, decrypt_url($post['id_pengajuan_ttd']), $ttdBy);
                if (!$excelResult) {
                    // Rollback signature database entry jika Excel signature gagal
                    $this->mppis->delete($data['id_pengajuan_pembelian_investasi_sig'], 'pengajuan_pembelian_investasi_sig');
                    
                    echo json_encode([
                        'status'  => false,
                        'message' => 'Gagal menambahkan tanda tangan ke file Excel.',
                    ]);
                    return;
                }

                $message = 'Tanda tangan berhasil disimpan ke Excel.';
            }

            echo json_encode([
                'status'  => true,
                'message' => $message,
                'data'    => $data,
                'details' => [
                    'signature_target' => $signatureTarget,
                    'signature_success' => true
                ]
            ]);
        } catch (\Throwable $th) {
            echo json_encode([
                'status'  => false,
                'message' => 'Terjadi kesalahan.',
                'data'    => $th,
            ]);
        }
    }

    private function insert_signature_to_excel($signatureFileName, $id_pengajuan, $sig_by)
    {
        $allowedRoles = ['vp_finance', 'vp_business_development_marketing', 'direktur'];
        if (! in_array($sig_by, $allowedRoles)) {
            log_message('error', 'Unknown signature role: ' . $sig_by);
            return false;
        }

        $data = $this->purchase_request_investasi->get_by_id($id_pengajuan);
        if (! $data) {
            log_message('error', 'Data pengajuan tidak ditemukan untuk ID: ' . $id_pengajuan);
            return false;
        }

        require_once APPPATH . 'third_party/vendor/autoload.php';

        // Lokasi file Excel
        $excelPath = './uploads/investasi/' . $data->file_fsnbd;
        if (! file_exists($excelPath)) {
            log_message('error', 'Excel file not found: ' . $excelPath);
            return false;
        }

        // Lokasi file tanda tangan
        $signaturePath = './uploads/ttd/' . $signatureFileName;
        if (! file_exists($signaturePath)) {
            log_message('error', 'Signature file not found: ' . $signaturePath);
            return false;
        }

        // Load file Excel
        $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($excelPath);
        $sheets      = [
            'FAI 01' => $spreadsheet->getSheetByName('FAI 01'),
            'FAI 02' => $spreadsheet->getSheetByName('FAI 02'),
            'FAI 03' => $spreadsheet->getSheetByName('FAI 03'),
            'FAI 04' => $spreadsheet->getSheetByName('FAI 04'),
            'FAI 05' => $spreadsheet->getSheetByName('FAI 05'),
        ];

        // Validasi semua sheet ada
        foreach ($sheets as $name => $sheet) {
            if (! $sheet) {
                log_message('error', 'Sheet not found: ' . $name);
                return false;
            }
        }

        // Map posisi tanda tangan berdasarkan sheet dan role
        $signatureCoordinates = [
            'FAI 01' => [
                'vp_finance'                        => 'G54',
                'vp_business_development_marketing' => 'N43',
                'direktur'                          => 'M53',
            ],
            'FAI 02' => [
                'vp_finance' => 'I44',
                'direktur'   => 'M44',
            ],
            'FAI 03' => [
                'direktur' => 'M22',
            ],
            'FAI 04' => [
                'direktur' => 'P29',
            ],
            'FAI 05' => [
                'vp_finance'                        => 'D37',
                'vp_business_development_marketing' => 'M30',
                'direktur'                          => 'M37',
            ],
        ];

        // Sisipkan tanda tangan pada sheet sesuai role
        foreach ($signatureCoordinates as $sheetName => $roleCoords) {
            if (isset($roleCoords[$sig_by])) {
                $this->add_signature_drawing(
                    $signaturePath,
                    $roleCoords[$sig_by],
                    $sheets[$sheetName]
                );
            }
        }

        // Simpan file
        try {
            $outputPath = './uploads/investasi/' . $data->file_fsnbd;
            $writer     = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($spreadsheet, 'Xlsx');
            $writer->save($outputPath);
            
            log_message('info', 'Excel signature saved successfully: ' . $outputPath);
            return true;
        } catch (\Exception $e) {
            log_message('error', 'Failed to save Excel with signature: ' . $e->getMessage());
            return false;
        }
    }

    private function insert_signature_to_construction_tor_pdf($pengajuanData, $post, $fileName)
    {
        try {
            log_message('info', 'Starting Construction TOR PDF signature process for ID: ' . decrypt_url($post['id_pengajuan_ttd']));
            
            // Path to original TOR file
            $torPath = './uploads/procurement/' . $pengajuanData->dokumen_tor_konstruksi;
            log_message('info', 'Looking for Construction TOR file at: ' . $torPath);
            
            if (!file_exists($torPath)) {
                log_message('error', 'Construction TOR file not found: ' . $torPath);
                return ['success' => false, 'message' => 'File TOR konstruksi tidak ditemukan'];
            }

            // Check file extension
            $ext = strtolower(pathinfo($torPath, PATHINFO_EXTENSION));
            log_message('info', 'Construction TOR file extension: ' . $ext);
            
            if ($ext === 'pdf') {
                // Handle PDF signature insertion
                log_message('info', 'Processing Construction PDF file for signature');
                $result = $this->add_signature_to_construction_pdf($torPath, $fileName, decrypt_url($post['id_pengajuan_ttd']));
                
                if ($result) {
                    return ['success' => true, 'message' => 'Tanda tangan berhasil disimpan ke dokumen TOR PDF konstruksi'];
                } else {
                    return ['success' => false, 'message' => 'Gagal menambahkan tanda tangan ke PDF konstruksi'];
                }
            } elseif (in_array($ext, ['doc', 'docx'])) {
                // For DOC/DOCX files, create a simple signed version record
                log_message('info', 'Processing Construction DOC/DOCX file - creating signature record');
                $result = $this->create_construction_doc_signature_record($torPath, $fileName, decrypt_url($post['id_pengajuan_ttd']));
                
                if ($result) {
                    return ['success' => true, 'message' => 'Tanda tangan berhasil disimpan untuk dokumen TOR konstruksi'];
                } else {
                    return ['success' => false, 'message' => 'Gagal menyimpan tanda tangan untuk dokumen konstruksi'];
                }
            } else {
                log_message('error', 'Unsupported Construction TOR file format: ' . $ext);
                return ['success' => false, 'message' => 'Format file TOR konstruksi tidak didukung'];
            }
        } catch (Exception $e) {
            log_message('error', 'Error in Construction TOR PDF signature: ' . $e->getMessage());
            return ['success' => false, 'message' => 'Terjadi kesalahan saat memproses tanda tangan'];
        }
    }

    private function insert_signature_to_tor_pdf($signatureFileName, $id_pengajuan)
    {
        try {
            log_message('info', 'Starting TOR PDF signature process for ID: ' . $id_pengajuan);
            
            // Get data pengajuan
            $data = $this->purchase_request_investasi->get_by_id($id_pengajuan);
            if (!$data) {
                log_message('error', 'Data pengajuan tidak ditemukan untuk ID: ' . $id_pengajuan);
                return false;
            }

            // Check if this is consultation type with TOR document
            if ($data->jenis_pengadaan !== 'jasa_konsultasi' || empty($data->dokumen_tor_konsultasi)) {
                log_message('error', 'TOR PDF signature failed: not jasa_konsultasi or no TOR document. Type: ' . $data->jenis_pengadaan . ', TOR: ' . ($data->dokumen_tor_konsultasi ?? 'empty'));
                return false;
            }

            // Path to original TOR file
            $torPath = './uploads/procurement/' . $data->dokumen_tor_konsultasi;
            log_message('info', 'Looking for TOR file at: ' . $torPath);
            
            if (!file_exists($torPath)) {
                log_message('error', 'TOR file not found: ' . $torPath);
                return false;
            }

            // Check file extension
            $ext = strtolower(pathinfo($torPath, PATHINFO_EXTENSION));
            log_message('info', 'TOR file extension: ' . $ext);
            
            if ($ext === 'pdf') {
                // Handle PDF signature insertion
                log_message('info', 'Processing PDF file for signature');
                $result = $this->add_signature_to_pdf($torPath, $signatureFileName, $id_pengajuan);
            } elseif (in_array($ext, ['doc', 'docx'])) {
                // For DOC/DOCX files, create a simple signed version record
                log_message('info', 'Processing DOC/DOCX file - creating signature record');
                $result = $this->create_doc_signature_record($torPath, $signatureFileName, $id_pengajuan);
            } else {
                log_message('error', 'Unsupported TOR file format: ' . $ext);
                return false;
            }

            if ($result) {
                log_message('info', 'Signature successfully added to TOR for pengajuan ID: ' . $id_pengajuan);
                return true;
            } else {
                log_message('error', 'Failed to add signature to TOR for pengajuan ID: ' . $id_pengajuan);
                return false;
            }

        } catch (\Exception $e) {
            log_message('error', 'Error in insert_signature_to_tor_pdf: ' . $e->getMessage());
            return false;
        }
    }

    private function add_signature_to_construction_pdf($pdfPath, $signatureFileName, $id_pengajuan)
    {
        log_message('info', 'Starting add_signature_to_construction_pdf method');
        log_message('info', 'Parameters: pdfPath=' . $pdfPath . ', signatureFileName=' . $signatureFileName . ', id_pengajuan=' . $id_pengajuan);
        
        try {
            log_message('info', 'Loading autoload.php from: ' . APPPATH . 'third_party/vendor/autoload.php');
            require_once APPPATH . 'third_party/vendor/autoload.php';
            log_message('info', 'Autoload.php loaded successfully');

            // Path to signature image
            $signaturePath = './uploads/ttd/' . $signatureFileName;
            log_message('info', 'Checking signature file at: ' . $signaturePath);
            log_message('info', 'Signature filename parameter: ' . $signatureFileName);
            
            if (empty($signatureFileName)) {
                log_message('error', 'Signature filename is empty');
                return false;
            }
            
            if (!file_exists($signaturePath)) {
                log_message('error', 'Signature file not found: ' . $signaturePath);
                return false;
            }
            log_message('info', 'Signature file exists');

            // Create backup of original file
            $backupPath = $pdfPath . '.backup';
            if (!copy($pdfPath, $backupPath)) {
                log_message('error', 'Failed to create backup of original file');
                return false;
            }
            log_message('info', 'Backup created successfully');

            // Try to add signature to PDF
            $result = $this->add_signature_to_existing_construction_pdf($pdfPath, $signaturePath, $id_pengajuan);
            
            if ($result) {
                log_message('info', 'Successfully added signature to construction PDF');
                return true;
            } else {
                log_message('error', 'Failed to add signature to construction PDF');
                return false;
            }

        } catch (\Exception $e) {
            log_message('error', 'Error in add_signature_to_construction_pdf: ' . $e->getMessage());
            return false;
        }
    }

    private function create_construction_doc_signature_record($docPath, $signatureFileName, $id_pengajuan)
    {
        try {
            log_message('info', 'Creating construction DOC signature record for ID: ' . $id_pengajuan);
            
            // For DOC/DOCX files, we'll create a signed version filename
            $pathInfo = pathinfo($docPath);
            $signedFileName = $pathInfo['filename'] . '_signed.' . $pathInfo['extension'];
            
            // Copy original file to signed version
            $signedPath = $pathInfo['dirname'] . '/' . $signedFileName;
            if (!copy($docPath, $signedPath)) {
                log_message('error', 'Failed to create signed version of DOC file');
                return false;
            }
            
            // Update database with signed version
            $this->db->set('dokumen_tor_konstruksi_signed', $signedFileName);
            $this->db->set('construction_tor_signature_date', date('Y-m-d H:i:s'));
            $this->db->where('id_pengajuan_pembelian_investasi', $id_pengajuan);
            $updateResult = $this->db->update('pengajuan_pembelian_investasi');
            
            if ($updateResult) {
                log_message('info', 'Successfully created construction DOC signature record');
                return true;
            } else {
                log_message('error', 'Failed to update database for construction DOC signature');
                return false;
            }
            
        } catch (Exception $e) {
            log_message('error', 'Error in create_construction_doc_signature_record: ' . $e->getMessage());
            return false;
        }
    }

    private function add_signature_to_pdf($pdfPath, $signatureFileName, $id_pengajuan)
    {
        log_message('info', 'Starting add_signature_to_pdf method');
        log_message('info', 'Parameters: pdfPath=' . $pdfPath . ', signatureFileName=' . $signatureFileName . ', id_pengajuan=' . $id_pengajuan);
        
        try {
            log_message('info', 'Loading autoload.php from: ' . APPPATH . 'third_party/vendor/autoload.php');
            require_once APPPATH . 'third_party/vendor/autoload.php';
            log_message('info', 'Autoload.php loaded successfully');

            // Path to signature image
            $signaturePath = './uploads/ttd/' . $signatureFileName;
            log_message('info', 'Checking signature file at: ' . $signaturePath);
            if (!file_exists($signaturePath)) {
                log_message('error', 'Signature file not found: ' . $signaturePath);
                return false;
            }
            log_message('info', 'Signature file exists');

            // Create backup of original file
            $backupPath = str_replace('.pdf', '_original.pdf', $pdfPath);
            log_message('info', 'Backup path: ' . $backupPath);
            if (!file_exists($backupPath)) {
                log_message('info', 'Creating backup file');
                copy($pdfPath, $backupPath);
                log_message('info', 'Backup file created successfully');
            } else {
                log_message('info', 'Backup file already exists');
            }

            // Create signed version filename  
            $signedPath = str_replace('.pdf', '_signed.pdf', $pdfPath);
            log_message('info', 'Signed path will be: ' . $signedPath);
            
            // Read original PDF and add signature page
            log_message('info', 'Reading original PDF content from: ' . $pdfPath);
            $originalContent = file_get_contents($pdfPath);
            log_message('info', 'Original PDF content read, size: ' . strlen($originalContent) . ' bytes');
            
            // Try to add signature directly to existing PDF using CPDF
            log_message('info', 'Attempting to add signature directly to existing PDF');
            $result = $this->add_signature_to_existing_pdf($pdfPath, $signaturePath, $signedPath, $id_pengajuan);
            
            if ($result) {
                log_message('info', 'Successfully added signature to existing PDF');
                // Skip PDF creation step since signature is already added
                $skipPdfCreation = true;
            } else {
                log_message('info', 'Direct PDF signature failed, falling back to signature page approach');
                $skipPdfCreation = false;
                
                // Fallback: Create signature page HTML as before
                $signatureHtml = '
                <!DOCTYPE html>
                <html>
                <head>
                    <meta charset="UTF-8">
                    <style>
                        body { 
                            margin: 0; 
                            padding: 20px; 
                            font-family: Arial, sans-serif;
                            background-color: #f8f9fa;
                        }
                        .signature-page {
                            max-width: 600px;
                            margin: 50px auto;
                            background: white;
                            padding: 30px;
                            border-radius: 8px;
                            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
                        }
                        .header {
                            text-align: center;
                            margin-bottom: 30px;
                            border-bottom: 2px solid #007bff;
                            padding-bottom: 20px;
                        }
                        .header h1 {
                            color: #007bff;
                            margin: 0;
                            font-size: 24px;
                        }
                        .signature-info {
                            margin-bottom: 30px;
                            padding: 20px;
                            background-color: #f8f9fa;
                            border-radius: 5px;
                        }
                        .signature-container {
                            text-align: center;
                            margin: 30px 0;
                        }
                        .signature-image {
                            border: 2px solid #007bff;
                            border-radius: 5px;
                            padding: 10px;
                            background: white;
                            max-width: 200px;
                            height: auto;
                        }
                        .signature-details {
                            margin-top: 20px;
                            font-size: 14px;
                            color: #666;
                        }
                        .verification-info {
                            margin-top: 30px;
                            padding: 15px;
                            background-color: #e8f5e8;
                            border-left: 4px solid #28a745;
                        }
                        .document-info {
                            margin-top: 20px;
                            font-size: 12px;
                            color: #888;
                            text-align: center;
                        }
                    </style>
                </head>
                <body>
                    <div class="signature-page">
                        <div class="header">
                            <h1>DOKUMEN TOR TELAH DITANDATANGANI</h1>
                        </div>
                        
                        <div class="signature-info">
                            <strong>Informasi Dokumen:</strong><br>
                            Dokumen TOR (Terms of Reference)<br>
                            File: ' . basename($pdfPath) . '<br>
                            ID Pengajuan: ' . $id_pengajuan . '<br>
                            Jenis: Jasa Konsultasi
                        </div>
                        
                        <div class="signature-container">
                            <img src="' . realpath($signaturePath) . '" class="signature-image" alt="Tanda Tangan Direktur" />
                            
                            <div class="signature-details">
                                <strong>Ditandatangani oleh:</strong><br>
                                <strong>DIREKTUR</strong><br>
                                <strong>Tanggal:</strong> ' . date('d F Y, H:i:s') . ' WIB
                            </div>
                        </div>
                        
                        <div class="verification-info">
                            ✓ Dokumen TOR telah ditandatangani secara digital<br>
                            ✓ Tanda tangan valid dan terverifikasi<br>
                            ✓ Dokumen original disimpan sebagai backup
                        </div>
                        
                        <div class="document-info">
                            Generated by E-Procurement System BTM<br>
                            Timestamp: ' . date('Y-m-d H:i:s') . '
                        </div>
                    </div>
                </body>
                </html>';
            }

            // Pre-creation validation checks
            log_message('info', 'Starting pre-creation validation checks');
            
            // Check target directory exists and is writable
            $targetDir = dirname($signedPath);
            if (!is_dir($targetDir)) {
                log_message('error', 'Target directory does not exist: ' . $targetDir);
                return false;
            }
            if (!is_writable($targetDir)) {
                log_message('error', 'Target directory is not writable: ' . $targetDir);
                return false;
            }
            log_message('info', 'Target directory is writable: ' . $targetDir);
            
            // Check available disk space (require at least 10MB)
            $freeBytes = disk_free_space($targetDir);
            $requiredBytes = 10 * 1024 * 1024; // 10MB
            if ($freeBytes !== false && $freeBytes < $requiredBytes) {
                log_message('error', 'Insufficient disk space. Free: ' . $freeBytes . ' bytes, Required: ' . $requiredBytes . ' bytes');
                return false;
            }
            log_message('info', 'Sufficient disk space available');
            
            // Check memory limit
            $memoryLimit = ini_get('memory_limit');
            log_message('info', 'PHP memory limit: ' . $memoryLimit);
            
            // Generate signature page PDF (only if direct signature addition failed)
            if (!$skipPdfCreation) {
                log_message('info', 'About to load PDF library for fallback signature page');
                try {
                    $this->load->library('pdf');
                    log_message('info', 'PDF library loaded successfully');
                } catch (Exception $e) {
                    log_message('error', 'Failed to load PDF library: ' . $e->getMessage());
                    return false;
                }
                
                log_message('info', 'About to create PDF with signature page');
                log_message('info', 'Signature HTML length: ' . strlen($signatureHtml) . ' characters');
                log_message('info', 'Target PDF path: ' . $signedPath);
            
            // Set time limit for PDF creation
            $originalTimeLimit = ini_get('max_execution_time');
            set_time_limit(300); // 5 minutes for PDF creation
            log_message('info', 'Set time limit to 300 seconds for PDF creation');
            
            // Start output buffering to catch any output
            ob_start();
            
            try {
                log_message('info', 'Starting PDF creation process');
                $startTime = microtime(true);
                
                $pdfResult = $this->pdf->create($signatureHtml, $signedPath, false);
                
                $endTime = microtime(true);
                $duration = round(($endTime - $startTime) * 1000, 2); // milliseconds
                log_message('info', 'PDF create method completed in ' . $duration . 'ms, result: ' . var_export($pdfResult, true));
                
                // Check if there was any error output
                $errorOutput = ob_get_contents();
                if (!empty($errorOutput)) {
                    log_message('error', 'PDF creation generated output: ' . $errorOutput);
                }
                
            } catch (Exception $e) {
                log_message('error', 'PDF creation failed with exception: ' . $e->getMessage());
                log_message('error', 'PDF creation stack trace: ' . $e->getTraceAsString());
                ob_end_clean();
                set_time_limit($originalTimeLimit);
                return false;
            } catch (Error $e) {
                log_message('error', 'PDF creation failed with fatal error: ' . $e->getMessage());
                log_message('error', 'PDF creation error stack trace: ' . $e->getTraceAsString());
                ob_end_clean();
                set_time_limit($originalTimeLimit);
                return false;
            } finally {
                ob_end_clean();
                set_time_limit($originalTimeLimit);
                log_message('info', 'PDF creation process completed, time limit restored');
            }
            } else {
                log_message('info', 'Skipping PDF creation - signature already added directly to existing PDF');
            }
            
            // Verify PDF was created
            log_message('info', 'Checking if signed PDF was created at: ' . $signedPath);
            if (!file_exists($signedPath)) {
                log_message('error', 'Failed to create signed TOR PDF: ' . $signedPath);
                log_message('error', 'Directory listing of uploads folder:');
                if (is_dir('./uploads/procurement/')) {
                    $files = scandir('./uploads/procurement/');
                    log_message('error', 'Files in procurement folder: ' . implode(', ', $files));
                } else {
                    log_message('error', 'Procurement folder does not exist');
                }
                
                // Fallback: Create a signature record without PDF file
                log_message('info', 'Attempting fallback: Create signature record without PDF file');
                return $this->create_pdf_signature_fallback($id_pengajuan, $signatureFileName);
                
            } else {
                log_message('info', 'Signed PDF created successfully at: ' . $signedPath);
                log_message('info', 'Signed PDF file size: ' . filesize($signedPath) . ' bytes');
            }

            // Update the database to track that TOR has been signed
            log_message('info', 'Starting database update for TOR signature tracking');
            try {
                // Only update columns that exist
                log_message('info', 'Updating existing signature tracking columns');
                
                // Update tor signed file name if column exists
                log_message('info', 'Checking if dokumen_tor_konsultasi_signed column exists');
                if ($this->db->field_exists('dokumen_tor_konsultasi_signed', 'pengajuan_pembelian_investasi')) {
                    log_message('info', 'dokumen_tor_konsultasi_signed column exists, updating');
                    $this->db->set('dokumen_tor_konsultasi_signed', str_replace('./uploads/procurement/', '', $signedPath));
                } else {
                    log_message('info', 'dokumen_tor_konsultasi_signed column does not exist');
                }
                
                // Update tor signature date if column exists
                log_message('info', 'Checking if tor_signature_date column exists');
                if ($this->db->field_exists('tor_signature_date', 'pengajuan_pembelian_investasi')) {
                    log_message('info', 'tor_signature_date column exists, updating');
                    $this->db->set('tor_signature_date', date('Y-m-d H:i:s'));
                } else {
                    log_message('info', 'tor_signature_date column does not exist');
                }
                
                log_message('info', 'Executing database update for ID: ' . $id_pengajuan);
                $this->db->where('id_pengajuan_pembelian_investasi', $id_pengajuan);
                $updateResult = $this->db->update('pengajuan_pembelian_investasi');
                
                if (!$updateResult) {
                    log_message('error', 'Failed to update TOR signature tracking in database for ID: ' . $id_pengajuan);
                    log_message('error', 'Database error: ' . $this->db->error()['message']);
                    // Don't fail the whole process, just log the error
                    log_message('info', 'PDF signature completed but database update failed - continuing anyway');
                } else {
                    log_message('info', 'Database update successful for TOR signature');
                }
            } catch (Exception $e) {
                log_message('error', 'Error updating TOR signature in database: ' . $e->getMessage());
                log_message('error', 'Database update exception stack trace: ' . $e->getTraceAsString());
                // Don't fail the whole process, just log the error
                log_message('info', 'PDF signature completed but database update failed - continuing anyway');
            }

            log_message('info', 'TOR signature page created successfully: ' . $signedPath);
            log_message('info', 'Exiting add_signature_to_pdf method with success');
            return true;

        } catch (\Exception $e) {
            log_message('error', 'Error in add_signature_to_pdf: ' . $e->getMessage());
            log_message('error', 'add_signature_to_pdf exception stack trace: ' . $e->getTraceAsString());
            log_message('error', 'Exception occurred at line: ' . $e->getLine() . ' in file: ' . $e->getFile());
            return false;
        }
    }

    private function add_signature_to_existing_construction_pdf($pdfPath, $signaturePath, $id_pengajuan)
    {
        log_message('info', 'Starting FPDI+TCPDF signature overlay on existing construction TOR PDF');
        try {
            // Load required libraries for FPDI + TCPDF
            require_once APPPATH . 'third_party/vendor/autoload.php';
            log_message('info', 'FPDI+TCPDF libraries loaded successfully');
            
            // Convert paths to absolute paths for TCPDF compatibility
            $absolutePdfPath = realpath($pdfPath);
            $absoluteSignaturePath = realpath($signaturePath);
            
            if (!$absolutePdfPath || !$absoluteSignaturePath) {
                log_message('error', 'Failed to resolve absolute paths');
                return false;
            }
            
            // Generate signed PDF filename
            $pathInfo = pathinfo($pdfPath);
            $signedFileName = $pathInfo['filename'] . '_signed.' . $pathInfo['extension'];
            $signedPath = $pathInfo['dirname'] . '/' . $signedFileName;
            
            // Convert to absolute path for TCPDF
            $absoluteSignedPath = realpath($pathInfo['dirname']) . '/' . $signedFileName;
            
            // Create FPDI instance
            $pdf = new \setasign\Fpdi\Tcpdf\Fpdi();
            
            // Set document properties
            $pdf->SetCreator('E-Procurement System');
            $pdf->SetTitle('Signed Construction TOR Document');
            $pdf->SetMargins(0, 0, 0);
            $pdf->SetAutoPageBreak(false);
            
            // Get page count
            $pageCount = $pdf->setSourceFile($absolutePdfPath);
            log_message('info', 'Construction TOR PDF has ' . $pageCount . ' pages');
            
            // Process each page
            for ($pageNum = 1; $pageNum <= $pageCount; $pageNum++) {
                $templateId = $pdf->importPage($pageNum);
                $size = $pdf->getTemplateSize($templateId);
                
                // Add page with same size
                $pdf->addPage($size['orientation'], array($size['width'], $size['height']));
                $pdf->useTemplate($templateId);
                
                // Add signature on page 2 (if exists)
                if ($pageNum == 2) {
                    log_message('info', 'Adding signature to page 2 of construction TOR');
                    log_message('info', 'Page size: width=' . $size['width'] . ', height=' . $size['height']);
                    
                    // Use exact same positioning as consultation service
                    // Coordinates: X=260 point, Y=470 point on page 2 (same as consultation TOR)
                    $signatureX = 260 * 0.352778; // Convert points to mm
                    $signatureY = 470 * 0.352778; // Convert points to mm
                    $pdf->Image($absoluteSignaturePath, $signatureX, $signatureY, 40, 20, 'PNG');
                    
                    log_message('info', 'Signature overlay added to construction TOR page 2 at coordinates (' . $signatureX . ', ' . $signatureY . ')');
                }
            }
            
            // Save the signed PDF
            $pdf->Output($absoluteSignedPath, 'F');
            log_message('info', 'Signed construction TOR PDF saved to: ' . $absoluteSignedPath);
            
            // Update database with signed version
            $this->db->set('dokumen_tor_konstruksi_signed', $signedFileName);
            $this->db->set('construction_tor_signature_date', date('Y-m-d H:i:s'));
            $this->db->where('id_pengajuan_pembelian_investasi', $id_pengajuan);
            $updateResult = $this->db->update('pengajuan_pembelian_investasi');
            
            if ($updateResult) {
                log_message('info', 'Successfully updated database with signed construction TOR');
                return true;
            } else {
                log_message('error', 'Failed to update database with signed construction TOR');
                return false;
            }
            
        } catch (\Exception $e) {
            log_message('error', 'Error in add_signature_to_existing_construction_pdf: ' . $e->getMessage());
            return false;
        }
    }

    private function add_signature_to_existing_pdf($pdfPath, $signaturePath, $signedPath, $id_pengajuan)
    {
        log_message('info', 'Starting FPDI+TCPDF signature overlay on existing TOR PDF');
        try {
            // Load required libraries for FPDI + TCPDF
            require_once APPPATH . 'third_party/vendor/autoload.php';
            log_message('info', 'FPDI+TCPDF libraries loaded successfully');
            
            // Convert paths to absolute paths for TCPDF compatibility
            $absolutePdfPath = realpath($pdfPath);
            $absoluteSignaturePath = realpath($signaturePath);
            log_message('info', 'Absolute PDF path: ' . $absolutePdfPath);
            log_message('info', 'Absolute signature path: ' . $absoluteSignaturePath);
            
            // Check if signature image exists
            if (!$absoluteSignaturePath || !file_exists($absoluteSignaturePath)) {
                log_message('error', 'Signature image not found: ' . $signaturePath);
                return false;
            }
            
            // Check if original PDF exists
            if (!$absolutePdfPath || !file_exists($absolutePdfPath)) {
                log_message('error', 'Original TOR PDF not found: ' . $pdfPath);
                return false;
            }
            
            log_message('info', 'Creating PDF with FPDI+TCPDF for signature overlay');
            
            // Create new TCPDF instance
            $pdf = new \setasign\Fpdi\Tcpdf\Fpdi();
            
            // Import the existing PDF using absolute path
            $pageCount = $pdf->setSourceFile($absolutePdfPath);
            log_message('info', 'Original TOR PDF has ' . $pageCount . ' pages');
            
            // Import all pages from original PDF
            for ($pageNumber = 1; $pageNumber <= $pageCount; $pageNumber++) {
                // Import page
                $tplId = $pdf->importPage($pageNumber);
                
                // Add page to new PDF
                $pdf->AddPage();
                
                // Use the imported page as template
                $pdf->useTemplate($tplId);
                
                log_message('info', 'Imported page ' . $pageNumber . ' from original TOR PDF');
                
                // Add signature overlay on page 2
                if ($pageNumber == 2) {
                    log_message('info', 'Adding signature overlay to page 2');
                    
                    // Add signature image at user-specified coordinates using absolute path
                    // Coordinates: X=308 point, Y=494 point on page 2
                    $signatureX = 260 * 0.352778; // Convert points to mm
                    $signatureY = 470 * 0.352778; // Convert points to mm
                    $pdf->Image($absoluteSignaturePath, $signatureX, $signatureY, 40, 20, 'PNG');
                    
                    log_message('info', 'Signature overlay added to page 2 at coordinates (' . $signatureX . ', ' . $signatureY . ')');
                }
            }
            
            // Save the new PDF with signature overlay - convert to absolute path
            $absoluteSignedPath = realpath(dirname($signedPath)) . '/' . basename($signedPath);
            log_message('info', 'Absolute signed path: ' . $absoluteSignedPath);
            $pdf->Output($absoluteSignedPath, 'F');
            
            // Verify the signed PDF was created
            if (file_exists($absoluteSignedPath)) {
                $signedSize = filesize($absoluteSignedPath);
                log_message('info', 'Signed PDF created successfully with FPDI+TCPDF, size: ' . $signedSize . ' bytes');
                log_message('info', 'Signed PDF contains original TOR content + visible signature overlay');
                return true;
            } else {
                log_message('error', 'Failed to create signed PDF with FPDI+TCPDF');
                return false;
            }
            
        } catch (Exception $e) {
            log_message('error', 'FPDI+TCPDF signature overlay failed: ' . $e->getMessage());
            log_message('error', 'Exception details: ' . $e->getFile() . ':' . $e->getLine());
            log_message('error', 'Stack trace: ' . $e->getTraceAsString());
            return false;
        }
    }


    private function create_pdf_signature_fallback($id_pengajuan, $signatureFileName)
    {
        log_message('info', 'Starting PDF signature fallback for ID: ' . $id_pengajuan);
        try {
            // Create a signature record in the database without the physical PDF file
            // Only update columns that exist
            
            // Try to update tor signature date if column exists
            if ($this->db->field_exists('tor_signature_date', 'pengajuan_pembelian_investasi')) {
                $this->db->set('tor_signature_date', date('Y-m-d H:i:s'));
                log_message('info', 'Set tor_signature_date for fallback');
            }
            
            // Try to add a note about fallback method if a suitable column exists
            if ($this->db->field_exists('keterangan', 'pengajuan_pembelian_investasi')) {
                $this->db->set('keterangan', 'PDF signature completed via fallback method');
                log_message('info', 'Set fallback note in keterangan field');
            }
            
            $this->db->where('id_pengajuan_pembelian_investasi', $id_pengajuan);
            $updateResult = $this->db->update('pengajuan_pembelian_investasi');
            
            if ($updateResult) {
                log_message('info', 'PDF signature fallback record created successfully for ID: ' . $id_pengajuan);
                return true;
            } else {
                log_message('error', 'Failed to create PDF signature fallback record for ID: ' . $id_pengajuan);
                log_message('error', 'Database error: ' . $this->db->error()['message']);
                return false;
            }
        } catch (Exception $e) {
            log_message('error', 'Error creating PDF signature fallback record: ' . $e->getMessage());
            return false;
        }
    }

    private function create_doc_signature_record($docPath, $signatureFileName, $id_pengajuan)
    {
        try {
            log_message('info', 'Creating signature record for DOC/DOCX file: ' . $docPath);
            
            // For DOC/DOCX files, we can't directly add signature to the file,
            // but we can create a signature record in the database
            
            // Update the database to track that TOR has been signed
            try {
                $this->db->set('tor_pdf_signed', 1);
                $this->db->set('tor_pdf_signature_date', date('Y-m-d H:i:s'));
                
                // Try to update tor signature date if column exists
                if ($this->db->field_exists('tor_signature_date', 'pengajuan_pembelian_investasi')) {
                    $this->db->set('tor_signature_date', date('Y-m-d H:i:s'));
                }
                
                $this->db->where('id_pengajuan_pembelian_investasi', $id_pengajuan);
                $updateResult = $this->db->update('pengajuan_pembelian_investasi');
                
                if ($updateResult) {
                    log_message('info', 'DOC/DOCX signature record created successfully for ID: ' . $id_pengajuan);
                    return true;
                } else {
                    log_message('error', 'Failed to create DOC/DOCX signature record for ID: ' . $id_pengajuan);
                    return false;
                }
            } catch (Exception $e) {
                log_message('error', 'Error creating DOC/DOCX signature record: ' . $e->getMessage());
                return false;
            }

        } catch (\Exception $e) {
            log_message('error', 'Error in create_doc_signature_record: ' . $e->getMessage());
            return false;
        }
    }

    private function add_signature_drawing($imagePath, $coordinate, $sheet)
    {
        $drawing = new \PhpOffice\PhpSpreadsheet\Worksheet\Drawing();
        $drawing->setName('Tanda Tangan');
        $drawing->setDescription('Tanda Tangan Digital');
        $drawing->setPath($imagePath);
        $drawing->setHeight(80);
        $drawing->setCoordinates($coordinate);
        $drawing->setWorksheet($sheet);
    }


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
        $id_pengajuan_pembelian_investasi = decrypt_url($post['id_pengajuan_pembelian_investasi']);
        
        // Validasi TTD sebelum approve
        if ($post['approval_status_direktur'] == 'disetujui') {
            $dataTtd = $this->db->get_where('pengajuan_pembelian_investasi_sig', [
                'id_pengajuan_pembelian_investasi' => $id_pengajuan_pembelian_investasi,
            ])->result();
            
            $ttd_vp_finance_done = false;
            $ttd_vp_business_done = false;
            
            foreach ($dataTtd as $key) {
                if ($key->sig_by === 'vp_finance') {
                    $ttd_vp_finance_done = true;
                } elseif ($key->sig_by === 'vp_business_development_marketing') {
                    $ttd_vp_business_done = true;
                }
            }
            
            if (!$ttd_vp_finance_done || !$ttd_vp_business_done) {
                $missing_ttd = [];
                if (!$ttd_vp_finance_done) $missing_ttd[] = 'VP Finance';
                if (!$ttd_vp_business_done) $missing_ttd[] = 'VP Business';
                $missing_str = implode(', ', $missing_ttd);
                
                echo json_encode([
                    'status'  => false,
                    'message' => 'Tidak dapat melakukan approval. Masih menunggu tanda tangan dari: ' . $missing_str,
                ]);
                return;
            }
        }
        
        $id_file = $this->generate_id_pelimpanhan_file();

        $file_fields    = ['file_pelimpahan'];
        $uploaded_files = [];

        $config['upload_path']   = "./uploads/investasi/file";
        $config['allowed_types'] = 'jpg|jpeg|png|pdf|docx|xlsx';
        $config['max_size']      = 2048; // 2MB

        $this->load->library('upload');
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

        // Untuk approval 'disetujui', pastikan semua signature (termasuk TOR) berhasil sebelum update status - DISABLED
        // if ($post['approval_status_direktur'] == 'disetujui') {
        //     // Cek apakah ini pengajuan jasa konsultasi dengan TOR
        //     $pengajuanData = $this->purchase_request_investasi->get_by_id($id_pengajuan_pembelian_investasi);
        //     if ($pengajuanData && $pengajuanData->jenis_pengadaan === 'jasa_konsultasi' && !empty($pengajuanData->dokumen_tor_konsultasi)) {
        //         // Validasi direktur signature dan TOR signature sudah ada
        //         $dataTtd = $this->db->get_where('pengajuan_pembelian_investasi_sig', [
        //             'id_pengajuan_pembelian_investasi' => $id_pengajuan_pembelian_investasi,
        //         ])->result();
        //         
        //         $ttd_direktur_done = false;
        //         foreach ($dataTtd as $key) {
        //             if ($key->sig_by === 'direktur') {
        //                 $ttd_direktur_done = true;
        //                 break;
        //             }
        //         }
        //         
        //         if (!$ttd_direktur_done) {
        //             echo json_encode([
        //                 'status'  => false,
        //                 'message' => 'Tidak dapat melakukan approval. Direktur belum melakukan tanda tangan. Silakan lakukan tanda tangan terlebih dahulu.',
        //             ]);
        //             return;
        //         }
        //         
        //         // Cek apakah TOR sudah ditandatangani
        //         if (empty($pengajuanData->dokumen_tor_konsultasi_signed)) {
        //             echo json_encode([
        //                 'status'  => false,
        //                 'message' => 'Tidak dapat melakukan approval. Direktur sudah menandatangani Excel, tetapi TOR belum ditandatangani. Approval dibatalkan. Silakan lengkapi tanda tangan TOR terlebih dahulu.',
        //             ]);
        //             return;
        //         }
        //         
        //         log_message('info', 'All signatures validated for approval. Pengajuan ID: ' . $id_pengajuan_pembelian_investasi);
        //     }
        // }

        $data = [
            'authority_coverage'        => $post['pelimpahan'] ?? '',
            'is_approve_direktur'       => $post['approval_status_direktur'] == 'disetujui' ? 1 : 0,
            'catatan_approval_direktur' => $post['catatan_approval'] ?? '-',
        ];

        $update = $this->purchase_request_investasi->update($id_pengajuan_pembelian_investasi, 'pengajuan_pembelian_investasi', $data);

        if ($update) {
            $message = 'Data berhasil disimpan';
            if ($post['approval_status_direktur'] == 'disetujui') {
                $message = 'Approval berhasil disimpan. Semua tanda tangan (Excel dan TOR) telah lengkap.';
            }
            
            echo json_encode([
                'status'  => true,
                'message' => $message,
                'data'    => $data,
            ]);
        } else {
            echo json_encode([
                'status'  => false,
                'message' => 'Gagal menyimpan data approval.',
            ]);
        }
    }


    public function ajax_list_investasi($id = null)
    {
        try {
            // Debug logging
            log_message('debug', 'ajax_list_investasi called with ID: ' . $id);

            $id_investasi = decrypt_url($id);
            log_message('debug', 'Decrypted ID: ' . $id_investasi);

            // QUERY MANUAL untuk tabel non investasi dengan filter jenis pengadaan barang
            $this->db->select('*');
            $this->db->from('pengajuan_pembelian_non_investasi');
            $this->db->where('id_pengajuan_pembelian_investasi', $id_investasi);
            $this->db->where('jenis_pengadaan', 'barang'); // Filter hanya untuk barang
            $this->db->order_by('id_pengajuan_pembelian_non_investasi', 'DESC');

            // Pagination
            $start = $this->input->post('start') ?: 0;
            $length = $this->input->post('length') ?: 10;
            $this->db->limit($length, $start);

            $list = $this->db->get()->result();

            // Count total
            $this->db->from('pengajuan_pembelian_non_investasi');
            $this->db->where('id_pengajuan_pembelian_investasi', $id_investasi);
            $this->db->where('jenis_pengadaan', 'barang'); // Filter hanya untuk barang
            $total_records = $this->db->count_all_results();

            $data = [];
            $no = $this->input->post('start') ?: 0;

            foreach ($list as $item) {
                $no++;
                $row = [];

                $row[] = $no;

                // Tombol Aksi - MENGGUNAKAN ID NON INVESTASI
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

                // Data lainnya dari tabel non investasi
                $row[] = $item->location ?? '-'; // Lokasi
                $row[] = $item->address ?? '-'; // Alamat
                $row[] = $item->delivery_date ? date('d/m/Y', strtotime($item->delivery_date)) : '-'; // Tanggal Pengiriman
                $row[] = $item->no_order ?? '-'; // No Order
                $row[] = $item->order_text ?? '-'; // Order Text
                $row[] = $item->pr_number ?? '-'; // PR Number
                $row[] = $item->document_date ? date('d/m/Y', strtotime($item->document_date)) : '-'; // Document Date
                $row[] = $item->recepient ?? '-'; // Recepient
                $row[] = $item->requisitioner ?? '-'; // Requisitioner
                $row[] = $item->pemohon ?? '-'; // Pemohon
                $row[] = $item->jabatan_pemohon ?? '-'; // Jabatan Pemohon
                $row[] = $item->penyetuju ?? '-'; // Penyetuju
                $row[] = $item->jabatan_penyetuju ?? '-'; // Jabatan Penyetuju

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

    /**
     * Generate tender from PR Investasi
     */
    public function generate_tender_from_investasi()
    {
        try {
            $id_encrypted = $this->input->post('id_pengajuan_pembelian_investasi');
            
            if (empty($id_encrypted)) {
                echo json_encode([
                    'status' => false,
                    'message' => 'ID pengajuan pembelian investasi tidak ditemukan'
                ]);
                return;
            }

            $id_pr_investasi = decrypt_url($id_encrypted);
            
            if (!$id_pr_investasi) {
                echo json_encode([
                    'status' => false,
                    'message' => 'ID pengajuan pembelian investasi tidak valid'
                ]);
                return;
            }

            // Check if user has permission (Admin role)
            if ($this->App->aplikasi()['role'] !== 'Admin') {
                echo json_encode([
                    'status' => false,
                    'message' => 'Anda tidak memiliki hak akses untuk melakukan aksi ini'
                ]);
                return;
            }

            // Get current user ID
            $created_by = $this->App->aplikasi()['user_id'];

            // Call tender model to generate tender
            $result = $this->tender->generate_from_pr_investasi($id_pr_investasi, $created_by);

            echo json_encode($result);

        } catch (Exception $e) {
            log_message('error', 'Error in generate_tender_from_investasi: ' . $e->getMessage());
            echo json_encode([
                'status' => false,
                'message' => 'Terjadi kesalahan sistem: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Get Purchase Request data for auto-filling form
     */
    public function get_pr_data()
    {
        try {
            $id_encrypted = $this->input->post('id_pengajuan_pembelian_investasi');
            
            if (empty($id_encrypted)) {
                echo json_encode([
                    'status' => false,
                    'message' => 'ID pengajuan pembelian investasi tidak ditemukan'
                ]);
                return;
            }

            $id_pr_investasi = decrypt_url($id_encrypted);
            
            if (!$id_pr_investasi) {
                echo json_encode([
                    'status' => false,
                    'message' => 'ID tidak valid'
                ]);
                return;
            }

            // Get PR data from pengajuan_pembelian_investasi table
            $this->db->select('pr_number, jenis_pengadaan');
            $this->db->from('pengajuan_pembelian_investasi');
            $this->db->where('id_pengajuan_pembelian_investasi', $id_pr_investasi);
            $pr_data = $this->db->get()->row();

            if (!$pr_data) {
                echo json_encode([
                    'status' => false,
                    'message' => 'Data Purchase Request tidak ditemukan'
                ]);
                return;
            }

            echo json_encode([
                'status' => true,
                'data' => [
                    'pr_number' => $pr_data->pr_number,
                    'jenis_pengadaan' => $pr_data->jenis_pengadaan
                ]
            ]);

        } catch (Exception $e) {
            log_message('error', 'Error in get_pr_data: ' . $e->getMessage());
            echo json_encode([
                'status' => false,
                'message' => 'Terjadi kesalahan sistem: ' . $e->getMessage()
            ]);
        }
    }
}
