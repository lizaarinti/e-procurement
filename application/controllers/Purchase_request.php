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
        $this->data['title'] = 'Form PR - Non Investasi';
        $this->data['app']   = $this->App->aplikasi();

        $this->load->view('pengaju/purchase_request/form_non_investasi', $this->data);
    }

    public function get_next_pr_number()
    {
        header('Content-Type: application/json');
        $pr_number = $this->generate_pr_number();
        echo json_encode(['pr_number' => $pr_number]);
    }

    public function get_next_order_number()
    {
        header('Content-Type: application/json');
        try {
            $order_number = $this->generate_order_number();
            echo json_encode([
                'status' => true,
                'order_number' => $order_number
            ]);
        } catch (Exception $e) {
            echo json_encode([
                'status' => false,
                'message' => 'Failed to generate order number: ' . $e->getMessage()
            ]);
        }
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
            $vendor_spk_displayed = false; // Flag to prevent duplicate display
            // Tombol aksi berdasarkan role_id
            // Misalkan role_id 1 = Super Admin, role_id 2 = Admin biasa, role_id 3 = Approver
            if (in_array($this->App->aplikasi()['role_id'], [1, 2, 3])) {
                $id_encrypted = encrypt_url($purchase_request_item->id_pengajuan_pembelian_non_investasi);
                
                // Business Logic: Disable edit/delete actions for data integrity and audit trail compliance
                $btnUpdateDisabled = '<span data-toggle="tooltip" data-placement="top" title="Pengajuan tidak dapat diubah untuk menjaga integritas data dan jejak audit"><button type="button" class="btn-xs btn-secondary waves-effect waves-light mr-1" disabled><i class="fas fa-edit"></i> Update </button></span>';
                $btnDeleteDisabled = '<span data-toggle="tooltip" data-placement="top" title="Pengajuan tidak dapat dihapus untuk menjaga jejak audit dan kepatuhan regulasi"><button type="button" class="btn-xs btn-secondary waves-effect waves-light" disabled><i class="fas fa-trash"></i> Delete </button></span>';

                switch ($purchase_request_item->status) {
                    case 'disetujui':
                        // Disable actions for approved records to maintain audit trail
                        $actions .= $btnUpdateDisabled . $btnDeleteDisabled;
                        break;
                    case 'ditolak':
                        // Disable actions for rejected records to maintain audit trail
                        $actions .= $btnUpdateDisabled . $btnDeleteDisabled;
                        break;
                    case 'diproses':
                    case 'direview':
                        // Disable actions for records under review to prevent data tampering
                        $actions .= $btnUpdateDisabled . $btnDeleteDisabled;
                        break;
                    default:
                        // Disable all actions to maintain data integrity
                        $actions .= $btnUpdateDisabled . $btnDeleteDisabled;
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

            // Tombol Approve untuk Admin (role_id 1) - muncul jika status 'diproses' untuk approve
            // Tombol Pilih Vendor untuk Admin (role_id 1) - muncul jika status 'disetujui' untuk pilih vendor
            if (in_array($this->App->aplikasi()['role_id'], [1])) {
                if ($purchase_request_item->status == 'diproses') {
                    $actions .= '<a href="javascript:void(0)" title="Approve PR" class="btn-xs btn-success waves-effect waves-light ml-1" onclick="admin_approve(' . "'" . encrypt_url($purchase_request_item->id_pengajuan_pembelian_non_investasi) . "'" . ')"><i class="fas fa-check"></i> Approve </a>';
                } elseif ($purchase_request_item->status == 'disetujui') {
                    // Cek apakah PR sudah memiliki PO berdasarkan catatan
                    $pr_has_po = false;
                    $po_number = null;
                    
                    if (!empty($purchase_request_item->catatan) && strpos($purchase_request_item->catatan, 'PO Generated:') !== false) {
                        // Extract PO number from catatan
                        $pr_has_po = true;
                        preg_match('/PO Generated: (.+)/', $purchase_request_item->catatan, $matches);
                        $po_number = !empty($matches[1]) ? trim($matches[1]) : 'Unknown';
                    }
                    
                    // Cek apakah ada info vendor dan SPK dalam catatan untuk jasa konsultasi/konstruksi
                    $has_vendor_spk = false;
                    $vendor_name = '';
                    $spk_filename = '';
                    $is_service_completed = false;
                    
                    if (!empty($purchase_request_item->catatan)) {
                        $catatan = $purchase_request_item->catatan;
                        
                        // Cek apakah ada vendor yang dipilih
                        if (preg_match('/Vendor:\s*([^|]+)/', $catatan, $vendor_matches) || 
                            preg_match('/Vendor dipilih:\s*([^|]+)/', $catatan, $vendor_matches)) {
                            $has_vendor_spk = true;
                            $vendor_name = trim($vendor_matches[1]);
                        }
                        
                        // Cek apakah ada SPK
                        if (preg_match('/SPK:\s*([^|]+)/', $catatan, $spk_matches)) {
                            $spk_filename = trim($spk_matches[1]);
                        }
                        
                        // Cek apakah proses pengadaan jasa sudah selesai
                        if (strpos($catatan, 'SELESAI') !== false && strpos($catatan, 'Proses pengadaan jasa selesai') !== false) {
                            $is_service_completed = true;
                        }
                    }
                    
                    // Jika sudah ada PO (untuk barang), tampilkan status dan tombol lihat PO
                    if ($pr_has_po) {
                        // Remove PO Generated text display
                        // $actions .= '<span class="badge badge-success">PO Generated</span> ';
                        // $actions .= '<a href="javascript:void(0)" title="Lihat PO: ' . $po_number . '" class="btn-xs btn-info waves-effect waves-light ml-1" onclick="alert(\'PO Number: ' . $po_number . '\')"><i class="fas fa-eye"></i> ' . $po_number . ' </a>';
                    } elseif ($has_vendor_spk) {
                        // Jika ada vendor untuk jasa (konsultasi/konstruksi)
                        if (empty($spk_filename)) {
                            $actions .= '<span class="badge badge-warning">Vendor: ' . htmlspecialchars($vendor_name) . '</span> ';
                            $actions .= '<span class="badge badge-info">SPK Pending</span>';
                        } else {
                            // Jika sudah ada vendor dan SPK (untuk jasa)
                            if ($is_service_completed) {
                                $actions .= '<span class="badge badge-success">SPK Selesai</span> ';
                            } else {
                                $actions .= '<span class="badge badge-primary">SPK: ' . htmlspecialchars($spk_filename) . '</span> ';
                            }
                            $actions .= '<span class="badge badge-secondary">Vendor: ' . htmlspecialchars($vendor_name) . '</span>';
                        }
                        $vendor_spk_displayed = true; // Mark as displayed
                    } else {
                        // Jika belum ada PO dan belum ada vendor/SPK, tampilkan tombol Pilih Vendor
                        $actions .= '<a href="javascript:void(0)" title="Pilih Vendor" class="btn-xs btn-warning waves-effect waves-light ml-1" onclick="pilih_vendor(' . "'" . encrypt_url($purchase_request_item->id_pengajuan_pembelian_non_investasi) . "'" . ')"><i class="fas fa-user-tie"></i> Pilih Vendor </a>';
                    }
                } else {
                    // Untuk status selain 'diproses' dan 'disetujui', tetap tampilkan info vendor/SPK jika ada
                    if (!empty($purchase_request_item->catatan)) {
                        $catatan = $purchase_request_item->catatan;
                        $vendor_name = '';
                        $spk_filename = '';
                        $is_service_completed = false;
                        
                        // Cek apakah ada vendor yang dipilih
                        if (preg_match('/Vendor:\s*([^|]+)/', $catatan, $vendor_matches) || 
                            preg_match('/Vendor dipilih:\s*([^|]+)/', $catatan, $vendor_matches)) {
                            $vendor_name = trim($vendor_matches[1]);
                        }
                        
                        // Cek apakah ada SPK
                        if (preg_match('/SPK:\s*([^|]+)/', $catatan, $spk_matches)) {
                            $spk_filename = trim($spk_matches[1]);
                        }
                        
                        // Cek apakah proses pengadaan jasa sudah selesai
                        if (strpos($catatan, 'SELESAI') !== false && strpos($catatan, 'Proses pengadaan jasa selesai') !== false) {
                            $is_service_completed = true;
                        }
                        
                        // Tampilkan info jika ada vendor atau SPK
                        if (!empty($vendor_name) || !empty($spk_filename)) {
                            if ($is_service_completed) {
                                $actions .= '<span class="badge badge-success">SPK Selesai</span> ';
                                if (!empty($vendor_name)) {
                                    $actions .= '<span class="badge badge-secondary">Vendor: ' . htmlspecialchars($vendor_name) . '</span>';
                                }
                            } elseif (!empty($spk_filename)) {
                                $actions .= '<span class="badge badge-primary">SPK: ' . htmlspecialchars($spk_filename) . '</span> ';
                                if (!empty($vendor_name)) {
                                    $actions .= '<span class="badge badge-secondary">Vendor: ' . htmlspecialchars($vendor_name) . '</span>';
                                }
                            } elseif (!empty($vendor_name)) {
                                $actions .= '<span class="badge badge-warning">Vendor: ' . htmlspecialchars($vendor_name) . '</span>';
                            }
                            $vendor_spk_displayed = true; // Mark as displayed
                        }
                    }
                }
            }

            // Show vendor/SPK info if not already displayed
            if (!$vendor_spk_displayed && !empty($purchase_request_item->catatan)) {
                $catatan = $purchase_request_item->catatan;
                $vendor_name = '';
                $spk_filename = '';
                $is_service_completed = false;
                
                // Cek apakah ada vendor yang dipilih
                if (preg_match('/Vendor:\s*([^|]+)/', $catatan, $vendor_matches) || 
                    preg_match('/Vendor dipilih:\s*([^|]+)/', $catatan, $vendor_matches)) {
                    $vendor_name = trim($vendor_matches[1]);
                }
                
                // Cek apakah ada SPK
                if (preg_match('/SPK:\s*([^|]+)/', $catatan, $spk_matches)) {
                    $spk_filename = trim($spk_matches[1]);
                }
                
                // Cek apakah proses pengadaan jasa sudah selesai
                if (strpos($catatan, 'SELESAI') !== false && strpos($catatan, 'Proses pengadaan jasa selesai') !== false) {
                    $is_service_completed = true;
                }
                
                // Cek apakah ada PO Generated
                $has_po = strpos($catatan, 'PO Generated:') !== false;
                
                // Always append vendor/SPK info or PO info regardless of existing actions
                if (!empty($vendor_name) || !empty($spk_filename)) {
                    // Add separator if there are already actions
                    if (!empty($actions)) {
                        $actions .= ' ';
                    }
                    
                    if ($is_service_completed) {
                        $actions .= '<span class="badge badge-success">SPK Selesai</span> ';
                        if (!empty($vendor_name)) {
                            $actions .= '<span class="badge badge-secondary">Vendor: ' . htmlspecialchars($vendor_name) . '</span>';
                        }
                    } elseif (!empty($spk_filename)) {
                        $actions .= '<span class="badge badge-primary">SPK: ' . htmlspecialchars($spk_filename) . '</span> ';
                        if (!empty($vendor_name)) {
                            $actions .= '<span class="badge badge-secondary">Vendor: ' . htmlspecialchars($vendor_name) . '</span>';
                        }
                    } elseif (!empty($vendor_name)) {
                        $actions .= '<span class="badge badge-warning">Vendor: ' . htmlspecialchars($vendor_name) . '</span>';
                    }
                } elseif ($has_po) {
                    // Jika ada PO tapi tidak ada vendor/SPK info, tampilkan PO info
                    if (!empty($actions)) {
                        $actions .= ' ';
                    }
                    preg_match('/PO Generated:\s*([^|]+)/', $catatan, $po_matches);
                    $po_number = !empty($po_matches[1]) ? trim($po_matches[1]) : 'Unknown';
                    $actions .= '<span class="badge badge-success">PO Generated</span> ';
                    $actions .= '<span class="badge badge-info">' . htmlspecialchars($po_number) . '</span>';
                }
            }

            $row[] = $actions; // Kolom Aksi (bisa berisi Update, Delete, atau Approval)
            // --- AKHIR PERUBAHAN UNTUK TOMBOL AKSI DAN APPROVAL ---

            $row[] = '<a href="javascript:void(0)" onclick="show_detail(\'' . encrypt_url($purchase_request_item->id_pengajuan_pembelian_non_investasi) . '\')" title="Detail Purchase Request" class="btn-xs btn-info waves-effect waves-light"><i class="fas fa-users"></i> Detail </a>';
            // --- AWAL PENAMBAHAN KOLOM STATUS ---
            $status_badge = '';
            $status_value = !empty($purchase_request_item->status) ? trim($purchase_request_item->status) : 'unknown';
            
            // Check if SPK/Service is completed based on catatan
            $is_spk_completed = false;
            $has_po_generated = false;
            
            if (!empty($purchase_request_item->catatan)) {
                $catatan = $purchase_request_item->catatan;
                
                // Check if SPK is completed (for services)
                if (strpos($catatan, 'SELESAI') !== false && strpos($catatan, 'Proses pengadaan jasa selesai') !== false) {
                    $is_spk_completed = true;
                    $status_value = 'selesai'; // Override status to completed
                }
                
                // Check if PO is generated (for goods)
                if (strpos($catatan, 'PO Generated:') !== false) {
                    $has_po_generated = true;
                    if (strtolower($status_value) == 'disetujui') {
                        $status_value = 'selesai'; // Override status to completed for PO generated items
                    }
                }
            }
            
            switch (strtolower($status_value)) { // strtolower untuk konsistensi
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
                case 'selesai':
                    $status_badge = '<span class="badge badge-primary">Selesai</span>';
                    break;
                case 'unknown':
                case '':
                case null:
                    $status_badge = '<span class="badge badge-secondary">Tidak Diketahui</span>';
                    break;
                default:
                    $status_badge = '<span class="badge badge-secondary">' . ucfirst($status_value) . '</span>';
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

    private function generate_pr_number()
    {
        $year = date('Y');
        $month = date('m');
        
        // Format: PR/YYYY/MM/0001
        $prefix = "PR/{$year}/{$month}/";
        
        // Cari PR number terakhir untuk bulan ini
        $query = "SELECT pr_number FROM pengajuan_pembelian_non_investasi 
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

    private function generate_order_number()
    {
        $year = date('Y');
        $month = date('m');
        $day = date('d');
        
        // Format: ORD/YYYY/MM/DD/0001
        $prefix = "ORD/{$year}/{$month}/{$day}/";
        
        // Cari order number terakhir untuk hari ini
        $query = "SELECT no_order FROM pengajuan_pembelian_non_investasi 
                  WHERE no_order LIKE '{$prefix}%' 
                  ORDER BY no_order DESC LIMIT 1";
        $result = $this->db->query($query)->row();
        
        if ($result) {
            // Extract nomor urut dari order number terakhir
            $last_number = (int) substr($result->no_order, -4);
            $new_number = $last_number + 1;
        } else {
            $new_number = 1;
        }
        
        // Format dengan leading zero (4 digit)
        return $prefix . str_pad($new_number, 4, '0', STR_PAD_LEFT);
    }

    public function insert()
    {
        ini_set('upload_max_filesize', '10M');
        ini_set('post_max_size', '12M');
        ini_set('memory_limit', '256M');
        ini_set('max_execution_time', 300);

        $post = $this->input->post();
        $id_pengajuan = $this->generate_id_pengajuan_pembelian_non_investasi();
        $pr_number = $this->generate_pr_number(); // Auto generate PR number
        $file_name = '';
        $uploaded_files = [];

        // Handle berkas_memo file upload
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

        // Handle construction service document upload (TOR)
        $jenis_pengadaan = $post['jenis_pengadaan'] ?? '';
        if ($jenis_pengadaan === 'jasa_konstruksi' || $jenis_pengadaan === 'jasa_kontruksi') {
            // Handle TOR file for construction
            $construction_files = ['dokumen_tor_konstruksi'];
            log_message('debug', 'Processing jasa_konstruksi files (non-investasi): ' . json_encode($_FILES));
            foreach ($construction_files as $field) {
                log_message('debug', 'Checking field: ' . $field . ', file: ' . ($_FILES[$field]['name'] ?? 'empty'));
                if (!empty($_FILES[$field]['name'])) {
                    $config['upload_path']   = "./uploads/non_investasi/";
                    $config['allowed_types'] = 'pdf|doc|docx|xls|xlsx';
                    $config['max_size']      = 10240; // 10MB
                    $config['encrypt_name']  = FALSE;

                    $this->load->library('upload', $config);
                    $this->upload->initialize($config);

                    if (!$this->upload->do_upload($field)) {
                        echo json_encode([
                            'status' => false,
                            'message' => 'Error uploading ' . $field . ': ' . $this->upload->display_errors('', ''),
                            'debug' => [
                                'field' => $field,
                                'file_size' => $_FILES[$field]['size'] ?? 0,
                                'max_size_config' => $config['max_size']
                            ]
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
        }

        // Validate procurement type specific fields
        $validation_result = $this->_validate_procurement_type_fields($post);
        if (!$validation_result['status']) {
            echo json_encode($validation_result);
            return;
        }

        $data = [
            'id_pengajuan_pembelian_non_investasi' => $id_pengajuan,
            'pr_number'                            => $pr_number, // Use auto-generated PR number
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
            'status'                               => 'diproses',
            'total_pengajuan'                      => 1,
            'memo'                                 => $file_name ?? '',
            'type'                                 => 'non_investasi',
            'id_pengajuan_pembelian_investasi'     => decrypt_url($post['id_pengajuan_pembelian_investasi_keekonomian'] ?? ''), // Add connection to investasi
            'created_by'                           => (string) $this->session->userdata('user_id'), // Add created_by field
        ];
        
        // Validate session before insert
        $session_user_id = $this->session->userdata('user_id');
        $session_role_id = $this->session->userdata('role_id');
        
        // Debug log for created_by
        log_message('debug', 'INSERT DEBUG - user_id from session: ' . ($session_user_id ?: 'EMPTY'));
        log_message('debug', 'INSERT DEBUG - role_id from session: ' . ($session_role_id ?: 'EMPTY'));
        log_message('debug', 'INSERT DEBUG - created_by value: ' . ($session_user_id ?: 'EMPTY'));
        log_message('debug', 'INSERT DEBUG - pemohon field: ' . ($post['pemohon_nama'] ?? 'EMPTY'));
        
        // Jika session user_id kosong, return error
        if (empty($session_user_id)) {
            echo json_encode([
                'status' => false,
                'message' => 'Session expired. Please login again.',
                'debug' => 'user_id from session is empty'
            ]);
            return;
        }

        // Add procurement type specific fields based on jenis_pengadaan
        $jenis_pengadaan = $post['jenis_pengadaan'] ?? '';
        
        if ($jenis_pengadaan === 'jasa_konsultasi') {
            $data['nama_pekerjaan_konsultasi'] = $post['nama_pekerjaan_konsultasi'] ?? '';
            $data['lokasi_konsultasi'] = $post['lokasi_konsultasi'] ?? '';
            $data['lingkup_pekerjaan_konsultasi'] = $post['lingkup_pekerjaan_konsultasi'] ?? '';
            $data['estimasi_biaya_konsultasi'] = $post['estimasi_biaya_konsultasi'] ?? 0;
            $data['durasi_konsultasi'] = $post['durasi_konsultasi'] ?? 0;
            $data['justifikasi_kebutuhan_konsultasi'] = $post['justifikasi_kebutuhan_konsultasi'] ?? '';
            $data['dokumen_tor_konsultasi'] = $uploaded_files['dokumen_tor_konsultasi'] ?? '';
        } elseif ($jenis_pengadaan === 'jasa_kontruksi' || $jenis_pengadaan === 'jasa_konstruksi') {
            $data['nama_pekerjaan_konstruksi'] = $post['nama_pekerjaan_konstruksi'] ?? '';
            $data['lokasi_konstruksi'] = $post['lokasi_konstruksi'] ?? '';
            $data['lingkup_pekerjaan_konstruksi'] = $post['lingkup_pekerjaan_konstruksi'] ?? '';
            $data['estimasi_biaya_konstruksi'] = $post['estimasi_biaya_konstruksi'] ?? 0;
            $data['durasi_konstruksi'] = $post['durasi_konstruksi'] ?? 0;
            $data['justifikasi_kebutuhan_konstruksi'] = $post['justifikasi_kebutuhan_konstruksi'] ?? '';
            $data['dokumen_tor_konstruksi'] = $uploaded_files['dokumen_tor_konstruksi'] ?? '';
        }
        // Debug: Log data sebelum insert
        log_message('debug', 'INSERT DEBUG - Data to insert: ' . json_encode($data));
        
        $insert_header = $this->purchase_request->insert($data);
        
        // Debug: Check database error after insert
        $db_error = $this->db->error();
        if (!empty($db_error['code'])) {
            log_message('error', 'INSERT ERROR - Database error: ' . json_encode($db_error));
        }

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
        header('Content-Type: application/json');
        
        try {
            if (empty($id_encrypted)) {
                echo json_encode(['error' => 'ID parameter is required']);
                return;
            }

            $id = decrypt_url($id_encrypted);
            
            if (!$id) {
                echo json_encode(['error' => 'Invalid or corrupted ID']);
                return;
            }

            $data = $this->purchase_request->get_by_id($id);
            
            if (!$data) {
                echo json_encode(['error' => 'Purchase Request not found']);
                return;
            }

            // Get items safely
            $items_query = $this->db->get_where('pengajuan_pembelian_non_investasi_item', ['id_pengajuan_pembelian_non_investasi' => $id]);
            $data->items = $items_query ? $items_query->result() : [];

            // Get rekanan safely
            $rekanan_query = $this->db->get_where('pengajuan_pembelian_non_investasi_rekan', ['id_pengajuan_pembelian_non_investasi' => $id]);
            $data->rekanan = $rekanan_query ? $rekanan_query->result() : [];
            
            // Add jenis_pengadaan to response
            if (!isset($data->jenis_pengadaan)) {
                $data->jenis_pengadaan = 'barang'; // default
            }

            echo json_encode($data);
            
        } catch (Exception $e) {
            log_message('error', 'Get PR by ID error: ' . $e->getMessage());
            echo json_encode(['error' => 'System error: ' . $e->getMessage()]);
        }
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

        // Handle construction service document upload (TOR) for updates
        $uploaded_files = [];
        $jenis_pengadaan = $post['jenis_pengadaan'] ?? '';
        if ($jenis_pengadaan === 'jasa_konstruksi' || $jenis_pengadaan === 'jasa_kontruksi') {
            // Handle TOR file for construction
            $construction_files = ['dokumen_tor_konstruksi'];
            log_message('debug', 'Processing jasa_konstruksi files (non-investasi): ' . json_encode($_FILES));
            foreach ($construction_files as $field) {
                log_message('debug', 'Checking field: ' . $field . ', file: ' . ($_FILES[$field]['name'] ?? 'empty'));
                if (!empty($_FILES[$field]['name'])) {
                    $config['upload_path']   = "./uploads/non_investasi/";
                    $config['allowed_types'] = 'pdf|doc|docx|xls|xlsx';
                    $config['max_size']      = 10240; // 10MB
                    $config['encrypt_name']  = FALSE;

                    $this->load->library('upload', $config);
                    $this->upload->initialize($config);

                    if (!$this->upload->do_upload($field)) {
                        echo json_encode([
                            'status' => false,
                            'message' => 'Error uploading ' . $field . ': ' . $this->upload->display_errors('', ''),
                            'debug' => [
                                'field' => $field,
                                'file_size' => $_FILES[$field]['size'] ?? 0,
                                'max_size_config' => $config['max_size']
                            ]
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
        }

        // Don't update PR number in edit mode - it's auto-generated and should remain unchanged
        $data = [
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
            // Add construction service document fields
            'spesifikasi_teknis'       => str_replace("'", "", $post['spesifikasi_teknis'] ?? ''),
            'garansi'                  => str_replace("'", "", $post['garansi'] ?? ''),
            'metode_pengiriman'        => str_replace("'", "", $post['metode_pengiriman'] ?? ''),
            'syarat_pembayaran'        => str_replace("'", "", $post['syarat_pembayaran_barang'] ?? ''),
            'periode_mulai'            => str_replace("'", "", $post['periode_mulai'] ?? ''),
            'periode_selesai'          => str_replace("'", "", $post['periode_selesai'] ?? ''),
            'kualifikasi_konsultan'    => str_replace("'", "", $post['kualifikasi_konsultan'] ?? ''),
            'ruang_lingkup'            => str_replace("'", "", $post['ruang_lingkup'] ?? ''),
            'deliverables'             => str_replace("'", "", $post['deliverables'] ?? ''),
            'metode_pembayaran'        => str_replace("'", "", $post['metode_pembayaran_konsultasi'] ?? ''),
            'jangka_waktu'             => str_replace("'", "", $post['jangka_waktu'] ?? ''),
            'satuan_waktu'             => str_replace("'", "", $post['satuan_waktu'] ?? ''),
            'lokasi_pekerjaan'         => str_replace("'", "", $post['lokasi_pekerjaan'] ?? ''),
            'lingkup_konstruksi'       => str_replace("'", "", $post['lingkup_konstruksi'] ?? ''),
            'persyaratan_k3'           => str_replace("'", "", $post['persyaratan_k3'] ?? ''),
            'jenis_kontrak'            => str_replace("'", "", $post['jenis_kontrak'] ?? ''),
            'milestone_pekerjaan'      => str_replace("'", "", $post['milestone_pekerjaan'] ?? ''),
        ];

        // Only update dokumen_tor_konstruksi if a new file was uploaded
        if (!empty($uploaded_files['dokumen_tor_konstruksi'])) {
            $data['dokumen_tor_konstruksi'] = $uploaded_files['dokumen_tor_konstruksi'];
        }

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

        // Validate procurement type specific fields for updates
        $procurement_validation = $this->_validate_procurement_type_fields($this->input->post());
        if (!$procurement_validation['status']) {
            $data['inputerror'] = array_merge($data['inputerror'], $procurement_validation['inputerror']);
            $data['error_string'] = array_merge($data['error_string'], $procurement_validation['error_string']);
            $data['status'] = false;
        }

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
                // Required fields for Barang
                // COMMENTED OUT - Spesifikasi teknis dan garansi sekarang opsional
                /*
                if (empty($post['spesifikasi_teknis'])) {
                    $data['inputerror'][]   = 'spesifikasi_teknis';
                    $data['error_string'][] = 'Spesifikasi teknis tidak boleh kosong untuk pengadaan barang';
                    $data['status']         = false;
                }
                
                if (empty($post['garansi'])) {
                    $data['inputerror'][]   = 'garansi';
                    $data['error_string'][] = 'Garansi tidak boleh kosong untuk pengadaan barang';
                    $data['status']         = false;
                }
                */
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

            case 'jasa_konstruksi':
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

            $created_by = null;

            // Jika id_pegawai ada, cari berdasarkan id_pegawai
            if (!empty($id_pegawai)) {
                $this->db->select('user_id');
                $this->db->from('user');
                $this->db->where('id_pegawai', $id_pegawai);
                $user_query = $this->db->get();

                if ($user_query->num_rows() > 0) {
                    $created_by = $user_query->row()->user_id;
                    log_message('debug', 'Found user_id by id_pegawai: ' . $created_by);
                }
            }

            // Jika tidak berhasil atau id_pegawai null, cari berdasarkan user_id dari session
            if (empty($created_by)) {
                $user_id = $this->session->userdata('user_id');
                log_message('debug', 'Fallback to user_id from session: ' . $user_id);
                
                if (!empty($user_id)) {
                    // Validasi user_id exists
                    $this->db->select('user_id');
                    $this->db->from('user');
                    $this->db->where('user_id', $user_id);
                    $user_query = $this->db->get();
                    
                    if ($user_query->num_rows() > 0) {
                        $created_by = $user_id;
                        log_message('debug', 'Found user_id by session: ' . $created_by);
                    }
                }
            }

            // Validasi final
            if (empty($created_by)) {
                throw new Exception('User ID tidak ditemukan. Session: id_pegawai=' . $id_pegawai . ', user_id=' . $this->session->userdata('user_id'));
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
            log_message('debug', 'ID Pegawai from session: ' . $id_pegawai);

            $created_by = null;

            // Jika id_pegawai ada, cari berdasarkan id_pegawai
            if (!empty($id_pegawai)) {
                $this->db->select('user_id');
                $this->db->from('user');
                $this->db->where('id_pegawai', $id_pegawai);
                $user_query = $this->db->get();

                if ($user_query->num_rows() > 0) {
                    $created_by = $user_query->row()->user_id;
                    log_message('debug', 'Found user_id by id_pegawai: ' . $created_by);
                }
            }

            // Jika tidak berhasil atau id_pegawai null, cari berdasarkan user_id dari session
            if (empty($created_by)) {
                $user_id = $this->session->userdata('user_id');
                log_message('debug', 'Fallback to user_id from session: ' . $user_id);
                
                if (!empty($user_id)) {
                    // Validasi user_id exists
                    $this->db->select('user_id');
                    $this->db->from('user');
                    $this->db->where('user_id', $user_id);
                    $user_query = $this->db->get();
                    
                    if ($user_query->num_rows() > 0) {
                        $created_by = $user_id;
                        log_message('debug', 'Found user_id by session: ' . $created_by);
                    }
                }
            }

            // Validasi final
            if (empty($created_by)) {
                throw new Exception('User ID tidak ditemukan. Session: id_pegawai=' . $id_pegawai . ', user_id=' . $this->session->userdata('user_id'));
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

    /**
     * Admin approve untuk PO - fungsi sederhana untuk admin approve PR non-investasi
     */
    public function admin_approve()
    {
        // Check user permission (admin only)
        if ($this->session->userdata('role_id') != 1) {
            $response = array(
                'status' => false,
                'message' => 'Anda tidak memiliki permission untuk approve'
            );
            echo json_encode($response);
            return;
        }

        try {
            $id_encrypted = $this->input->post('id');
            
            if (empty($id_encrypted)) {
                throw new Exception('ID tidak ditemukan');
            }

            // Decrypt ID
            $id = decrypt_url($id_encrypted);
            
            if (empty($id)) {
                throw new Exception('ID tidak valid');
            }

            // Get PR data
            $pr = $this->purchase_request->get_by_id($id);
            
            if (!$pr) {
                throw new Exception('Purchase Request tidak ditemukan');
            }

            // Check if PR is ready for admin approval
            if ($pr->status !== 'diproses') {
                throw new Exception('Purchase Request tidak dalam status yang bisa di-approve');
            }

            // Update status menjadi 'disetujui' 
            $data_update = array(
                'status' => 'disetujui',
                'catatan' => 'Disetujui oleh admin'
            );

            $updated = $this->purchase_request->update($id, 'pengajuan_pembelian_non_investasi', $data_update);

            if ($updated) {
                $response = array(
                    'status' => true,
                    'message' => 'Purchase Request berhasil disetujui. Sekarang bisa pilih vendor.'
                );
            } else {
                throw new Exception('Gagal update database');
            }

        } catch (Exception $e) {
            $response = array(
                'status' => false,
                'message' => $e->getMessage()
            );
        }

        echo json_encode($response);
    }

    /**
     * Get vendor list for dropdown filtered by procurement type
     */
    public function get_vendor_list()
    {
        header('Content-Type: application/json');
        
        try {
            // Check admin/pengaju permission
            if (!in_array($this->session->userdata('role_id'), [1, 2, 3])) {
                echo json_encode(array('error' => 'Unauthorized access. Role ID: ' . $this->session->userdata('role_id')));
                return;
            }

        // Get PR ID to determine jenis pengadaan
        $pr_id = $this->input->get('pr_id');
        $jenis_pengadaan = null;
        
        if ($pr_id) {
            $pr_id_decrypted = decrypt_url($pr_id);
            $pr = $this->purchase_request->get_by_id($pr_id_decrypted);
            if ($pr && isset($pr->jenis_pengadaan)) {
                $jenis_pengadaan = $pr->jenis_pengadaan;
            }
        }

            $this->load->model('M_vendor');
            // Get all vendors and filter active ones
            $all_vendors = $this->M_vendor->get_all();
            
            // If no vendors from model, try direct query as fallback
            if (empty($all_vendors)) {
                $this->db->select('*');
                $this->db->from('vendor');
                $all_vendors = $this->db->get()->result();
            }
            
            $vendor_list = array();
            if ($all_vendors) {
                foreach ($all_vendors as $vendor) {
                    
                    // More flexible status filtering - check for multiple possible status values
                    $valid_statuses = ['approved', 'active', 'verified', '1', 1, true];
                    $is_valid_vendor = false;
                    
                    if (isset($vendor->registration_status)) {
                        $is_valid_vendor = in_array($vendor->registration_status, $valid_statuses, false);
                    }
                    
                    // If registration_status doesn't work, try other status fields
                    if (!$is_valid_vendor && isset($vendor->status)) {
                        $is_valid_vendor = in_array($vendor->status, $valid_statuses, false);
                    }
                    
                    // Filter by jenis pengadaan (procurement type)
                    $matches_procurement_type = true;
                    if ($jenis_pengadaan && isset($vendor->business_category) && !empty($vendor->business_category)) {
                        $matches_procurement_type = $this->_check_vendor_procurement_match($vendor->business_category, $jenis_pengadaan);
                    }
                    
                    // Only add valid vendors that match procurement type
                    if ($is_valid_vendor && $matches_procurement_type) {
                        $vendor_list[] = array(
                            'id_vendor' => $vendor->id_vendor,
                            'user_id' => $vendor->user_id, // Add user_id for backend processing
                            'nama_vendor' => $vendor->company_name ?: $vendor->contact_person ?: 'No Name', 
                            'email' => $vendor->user_email ?: $vendor->email ?: 'no-email@example.com',
                            'phone' => $vendor->phone ?? '',
                            'status' => $vendor->registration_status ?? $vendor->status ?? 'unknown',
                            'company_name' => $vendor->company_name ?? '',
                            'business_category' => $vendor->business_category ?? '',
                            'jenis_pengadaan_filter' => $jenis_pengadaan
                        );
                    }
                }
            }
            
            echo json_encode($vendor_list);
            
        } catch (Exception $e) {
            log_message('error', 'Error in get_vendor_list: ' . $e->getMessage());
            echo json_encode(array('error' => 'System error: ' . $e->getMessage()));
        }
    }

    /**
     * TEMPORARY: Clean up testing POs
     */
    public function cleanup_test_pos()
    {
        // Only allow admin to run this
        if ($this->session->userdata('role_id') != 1) {
            echo "Access denied";
            return;
        }
        
        $this->db->trans_start();
        
        // Delete PO records yang dibuat untuk testing (ID >= 20)
        $test_pos = $this->db->get_where('purchase_orders', 'id_po >= 20')->result();
        
        echo "<h3>Deleting Test POs:</h3>";
        echo "<ul>";
        
        foreach ($test_pos as $po) {
            echo "<li>PO ID: {$po->id_po} - {$po->po_number} - Status: {$po->status}</li>";
            
            // Delete related records
            $this->db->delete('purchase_order_items', array('id_po' => $po->id_po));
            $this->db->delete('purchase_order_delivery', array('id_po' => $po->id_po));
            $this->db->delete('purchase_order_history', array('id_po' => $po->id_po));
            
            // Delete main PO record
            $this->db->delete('purchase_orders', array('id_po' => $po->id_po));
        }
        
        echo "</ul>";
        
        // Also reset PR catatan yang mengandung "PO Generated"
        $this->db->set('catatan', '');
        $this->db->like('catatan', 'PO Generated:');
        $this->db->update('pengajuan_pembelian_non_investasi');
        
        $this->db->trans_complete();
        
        if ($this->db->trans_status() === FALSE) {
            echo "<p style='color: red;'>Error: Transaction failed</p>";
        } else {
            echo "<p style='color: green;'>Success: All test POs deleted</p>";
        }
        
        echo "<p><a href='" . base_url('purchase_request') . "'>Back to Purchase Request</a></p>";
    }

    /**
     * Generate PO directly from vendor selection (bypass tender)
     */
    public function generate_po_from_vendor()
    {
        // Check admin permission
        if ($this->session->userdata('role_id') != 1) {
            $response = array(
                'status' => false,
                'message' => 'Unauthorized access'
            );
            echo json_encode($response);
            return;
        }

        try {
            // FIRST: Check purchase_orders table structure
            $table_fields = $this->db->list_fields('purchase_orders');
            log_message('debug', 'Available fields in purchase_orders table: ' . json_encode($table_fields));

            // Get POST data
            $pr_id_encrypted = $this->input->post('pr_id');
            $vendor_id = $this->input->post('vendor_id');
            $manual_price = $this->input->post('manual_price');
            $currency = $this->input->post('currency');
            $notes = $this->input->post('notes');

            // Debug: Log all POST data
            log_message('debug', 'POST data received: ' . json_encode($_POST));
            log_message('debug', 'PR ID encrypted: ' . $pr_id_encrypted);
            log_message('debug', 'Vendor ID: ' . $vendor_id);
            log_message('debug', 'Manual price: ' . $manual_price);
            log_message('debug', 'Currency: ' . $currency);
            log_message('debug', 'Notes: ' . $notes);

            // Decrypt PR ID
            $pr_id = decrypt_url($pr_id_encrypted);
            log_message('debug', 'PR ID decrypted: ' . $pr_id);

            // Validation with detailed error messages
            if (empty($pr_id_encrypted)) {
                throw new Exception('PR ID tidak ditemukan');
            }
            if (empty($pr_id)) {
                throw new Exception('PR ID tidak valid atau tidak dapat didekripsi');
            }
            if (empty($vendor_id)) {
                throw new Exception('Vendor ID tidak ditemukan');
            }
            if (empty($manual_price)) {
                throw new Exception('Harga total tidak ditemukan');
            }

            if (!is_numeric($manual_price) || $manual_price <= 0) {
                throw new Exception('Harga tidak valid');
            }

            // Get PR data
            $pr = $this->purchase_request->get_by_id($pr_id);
            if (!$pr) {
                throw new Exception('Purchase Request tidak ditemukan');
            }

            if ($pr->status !== 'disetujui') {
                throw new Exception('Purchase Request belum disetujui');
            }

            // Load models
            $this->load->model('M_vendor');
            $this->load->model('M_PurchaseOrder');

            // Get vendor data (using user_id since frontend sends vendor.user_id)
            $vendor = $this->M_vendor->get_by_user_id($vendor_id);
            if (!$vendor) {
                throw new Exception('Vendor tidak ditemukan');
            }

            log_message('debug', 'Vendor data: ' . json_encode($vendor));
            log_message('debug', 'Vendor registration_status: ' . $vendor->registration_status);

            if ($vendor->registration_status !== 'active') {
                throw new Exception('Vendor belum disetujui. Status saat ini: ' . $vendor->registration_status);
            }

            // Start transaction with strict mode
            $this->db->trans_start();
            $this->db->trans_strict(TRUE); // Enable strict transaction mode for better error reporting

            // Create PO directly (without tender/quotation)
            $po_number = $this->M_PurchaseOrder->generate_po_number();
            
            // Check if PO number already exists and generate unique one
            $max_attempts = 10;
            $attempt = 0;
            
            log_message('debug', 'Initial PO number generated: ' . $po_number);
            
            // Force a fresh check outside of any transaction context
            $check_query = "SELECT id_po FROM purchase_orders WHERE po_number = " . $this->db->escape($po_number);
            log_message('debug', 'Duplicate check query: ' . $check_query);
            
            while ($attempt < $max_attempts) {
                $existing_po = $this->db->query($check_query)->row();
                
                log_message('debug', 'Checking PO number ' . $po_number . ' - Found: ' . ($existing_po ? 'YES' : 'NO'));
                
                if (!$existing_po) {
                    log_message('debug', 'PO number ' . $po_number . ' is unique, proceeding');
                    break; // PO number is unique
                }
                
                log_message('warning', 'PO number already exists: ' . $po_number . ', generating new one');
                // Generate a new one with timestamp to ensure uniqueness
                $po_number = 'PO/' . date('Y/m/') . sprintf('%04d', mt_rand(1000, 9999));
                $attempt++;
            }
            
            if ($attempt >= $max_attempts) {
                throw new Exception('Tidak dapat membuat nomor PO yang unik setelah ' . $max_attempts . ' percobaan');
            }
            
            // Calculate tax (10%)
            $tax_rate = 0.10;
            $tax_amount = $manual_price * $tax_rate;
            $grand_total = $manual_price + $tax_amount;

            // Create PO data (only use fields that exist in table)
            // Use default values for fields that can't be NULL
            $base_po_data = array(
                'po_number' => $po_number,
                'id_tender' => 0, // Use 0 as default for direct PO (no tender)
                'id_quotation' => 0, // Use 0 as default for direct PO (no quotation)
                'id_vendor' => (int)$vendor->id_vendor, // Use the numeric id_vendor from database (cast to int)
                'po_date' => date('Y-m-d'),
                'delivery_date' => (!empty($pr->delivery_date) && $pr->delivery_date != '0000-00-00') ? $pr->delivery_date : date('Y-m-d', strtotime('+7 days')),
                'status' => 'approved', // Direct PO sudah langsung approved karena admin yang buat
                'total_amount' => $manual_price,
                'tax_amount' => $tax_amount,
                'grand_total' => $grand_total,
                'payment_terms' => 'Net 30 days',
                'delivery_terms' => 'FOB Destination',
                'notes' => $notes ?: 'PO generated directly from PR without tender process',
                'created_by' => $this->session->userdata('user_id')
            );
            
            // Add optional fields if they exist
            if (!empty($currency)) {
                $base_po_data['currency'] = $currency;
            }
            if (!empty($pr_id)) {
                $base_po_data['id_pengajuan_pembelian_non_investasi'] = $pr_id;
            }
            
            // Filter PO data to only include fields that exist in the table
            $po_data = array();
            foreach ($base_po_data as $field => $value) {
                if (in_array($field, $table_fields)) {
                    $po_data[$field] = $value;
                } else {
                    log_message('debug', 'Skipping field that does not exist in table: ' . $field);
                }
            }
            
            log_message('debug', 'PO data to insert (filtered): ' . json_encode($po_data));
            log_message('debug', 'Fields being inserted: ' . implode(', ', array_keys($po_data)));

            // Get next ID manually since AUTO_INCREMENT is not set
            $max_id_result = $this->db->query("SELECT COALESCE(MAX(id_po), 0) + 1 as next_id FROM purchase_orders")->row();
            $next_id = $max_id_result ? $max_id_result->next_id : 1;
            
            // Add id_po to the data
            $po_data['id_po'] = $next_id;
            log_message('debug', 'Manually setting id_po to: ' . $next_id);
            
            $this->db->insert('purchase_orders', $po_data);
            $insert_error = $this->db->error();
            $po_id = $next_id; // Use the manually generated ID
            
            // If insert_id returns 0, try alternative method
            if (!$po_id && empty($insert_error['message'])) {
                // Try to get the last inserted ID using a query
                $last_po = $this->db->query("SELECT LAST_INSERT_ID() as last_id")->row();
                if ($last_po && $last_po->last_id) {
                    $po_id = $last_po->last_id;
                    log_message('debug', 'Got PO ID using LAST_INSERT_ID(): ' . $po_id);
                }
            }

            log_message('debug', 'Insert result - PO ID: ' . $po_id);
            log_message('debug', 'Database error after insert: ' . json_encode($insert_error));
            
            // Additional debug for insert failure
            if (!$po_id) {
                $last_query = $this->db->last_query();
                log_message('error', 'PO insert failed. Last query: ' . $last_query);
                log_message('error', 'Database error: ' . json_encode($this->db->error()));
                
                // Check if it's a duplicate key issue
                $db_error = $this->db->error();
                if ($db_error['code'] == 1062) {
                    log_message('error', 'Duplicate entry detected: ' . $db_error['message']);
                }
                
                // Try to get more info about the table
                $table_status = $this->db->query("SHOW TABLE STATUS LIKE 'purchase_orders'")->row();
                log_message('error', 'Table AUTO_INCREMENT value: ' . ($table_status ? $table_status->Auto_increment : 'Unknown'));
                log_message('error', 'Table status: ' . json_encode($table_status));
                
                // Check if we're in a transaction
                log_message('error', 'Transaction status: ' . ($this->db->trans_status() ? 'TRUE' : 'FALSE'));
                
                // Try a simple insert to test if inserts work at all
                $test_result = $this->db->query("SELECT 1 as test")->row();
                log_message('error', 'Database connection test: ' . ($test_result ? 'OK' : 'FAILED'));
            }

            if (!$po_id) {
                $error_msg = 'Gagal membuat Purchase Order';
                if (!empty($insert_error['message'])) {
                    $error_msg .= ': ' . $insert_error['message'];
                }
                throw new Exception($error_msg);
            }

            // Create PO items from PR items
            $pr_items = $this->db->get_where('pengajuan_pembelian_non_investasi_item', 
                array('id_pengajuan_pembelian_non_investasi' => $pr_id))->result();

            // Get available fields in purchase_order_items table
            $po_items_fields = $this->db->list_fields('purchase_order_items');
            log_message('debug', 'Available fields in purchase_order_items table: ' . json_encode($po_items_fields));

            if ($pr_items) {
                $po_items = array();
                foreach ($pr_items as $item) {
                    $base_item_data = array(
                        'id_po' => $po_id,
                        'item_name' => $item->item,
                        'item_description' => $item->description,
                        'material_number' => $item->material_number,
                        'quantity' => $item->qty,
                        'unit' => $item->unit,
                        'unit_price' => $item->price ?: ($manual_price / count($pr_items)), // Distribute price if no individual price
                        'total_price' => $item->price ?: ($manual_price / count($pr_items)),
                        'currency' => $item->currency ?: $currency
                    );
                    
                    // Filter item data to only include fields that exist in the table
                    $filtered_item_data = array();
                    foreach ($base_item_data as $field => $value) {
                        if (in_array($field, $po_items_fields)) {
                            $filtered_item_data[$field] = $value;
                        } else {
                            log_message('debug', 'Skipping PO item field that does not exist in table: ' . $field);
                        }
                    }
                    
                    $po_items[] = $filtered_item_data;
                }
                
                log_message('debug', 'Inserting PO items (filtered): ' . json_encode($po_items));
                $this->db->insert_batch('purchase_order_items', $po_items);
                $items_error = $this->db->error();
                log_message('debug', 'PO items insert error: ' . json_encode($items_error));
                
                if (!empty($items_error['message'])) {
                    throw new Exception('Gagal menyimpan item PO: ' . $items_error['message']);
                }
            } else {
                // Create single line item if no PR items found
                $base_item_data = array(
                    'id_po' => $po_id,
                    'item_name' => $pr->recepient ?: 'Services/Products',
                    'item_description' => 'Services/Products as per Purchase Request #' . $pr->pr_number,
                    'quantity' => 1,
                    'unit' => 'Lot',
                    'unit_price' => $manual_price,
                    'total_price' => $manual_price,
                    'currency' => $currency
                );
                
                // Filter item data to only include fields that exist in the table
                $po_item = array();
                foreach ($base_item_data as $field => $value) {
                    if (in_array($field, $po_items_fields)) {
                        $po_item[$field] = $value;
                    } else {
                        log_message('debug', 'Skipping single PO item field that does not exist in table: ' . $field);
                    }
                }
                
                log_message('debug', 'Inserting single PO item (filtered): ' . json_encode($po_item));
                $this->db->insert('purchase_order_items', $po_item);
                $item_error = $this->db->error();
                log_message('debug', 'Single PO item insert error: ' . json_encode($item_error));
                
                if (!empty($item_error['message'])) {
                    throw new Exception('Gagal menyimpan item PO: ' . $item_error['message']);
                }
            }

            // Create delivery record
            $base_delivery_data = array(
                'id_po' => $po_id,
                'delivery_status' => 'preparing',
                'delivery_address' => $pr->address ?: 'To be confirmed',
                'expected_delivery_date' => $pr->delivery_date
            );
            
            // Get available fields in purchase_order_delivery table
            $delivery_fields = $this->db->list_fields('purchase_order_delivery');
            log_message('debug', 'Available fields in purchase_order_delivery table: ' . json_encode($delivery_fields));
            
            // Filter delivery data to only include fields that exist in the table
            $delivery_data = array();
            foreach ($base_delivery_data as $field => $value) {
                if (in_array($field, $delivery_fields)) {
                    $delivery_data[$field] = $value;
                } else {
                    log_message('debug', 'Skipping delivery field that does not exist in table: ' . $field);
                }
            }
            
            log_message('debug', 'Inserting delivery data (filtered): ' . json_encode($delivery_data));
            $this->db->insert('purchase_order_delivery', $delivery_data);
            $delivery_error = $this->db->error();
            log_message('debug', 'Delivery insert error: ' . json_encode($delivery_error));
            
            if (!empty($delivery_error['message'])) {
                throw new Exception('Gagal menyimpan data pengiriman: ' . $delivery_error['message']);
            }

            // Log PO status history
            $base_history_data = array(
                'id_po' => $po_id,
                'status_from' => null,
                'status_to' => 'approved',
                'changed_by' => $this->session->userdata('user_id'),
                'changed_at' => date('Y-m-d H:i:s'),
                'notes' => 'PO created directly from PR without tender process'
            );
            
            // Get available fields in purchase_order_history table
            $history_fields = $this->db->list_fields('purchase_order_history');
            log_message('debug', 'Available fields in purchase_order_history table: ' . json_encode($history_fields));
            
            // Filter history data to only include fields that exist in the table
            $history_data = array();
            foreach ($base_history_data as $field => $value) {
                if (in_array($field, $history_fields)) {
                    $history_data[$field] = $value;
                } else {
                    log_message('debug', 'Skipping history field that does not exist in table: ' . $field);
                }
            }
            
            log_message('debug', 'Inserting history data (filtered): ' . json_encode($history_data));
            $this->db->insert('purchase_order_history', $history_data);
            $history_error = $this->db->error();
            log_message('debug', 'History insert error: ' . json_encode($history_error));
            
            if (!empty($history_error['message'])) {
                throw new Exception('Gagal menyimpan riwayat PO: ' . $history_error['message']);
            }

            // Update PR status to indicate PO has been generated (skip if columns don't exist)
            // Check if columns exist first
            $pr_table_fields = $this->db->list_fields('pengajuan_pembelian_non_investasi');
            log_message('debug', 'Available fields in PR table: ' . json_encode($pr_table_fields));
            
            $base_pr_update = array(
                'po_generated' => 1,
                'po_generated_at' => date('Y-m-d H:i:s'),
                'po_generated_by' => $this->session->userdata('user_id')
            );
            
            // Filter PR update data to only include fields that exist
            $pr_update = array();
            $has_valid_fields = false;
            foreach ($base_pr_update as $field => $value) {
                if (in_array($field, $pr_table_fields)) {
                    $pr_update[$field] = $value;
                    $has_valid_fields = true;
                } else {
                    log_message('debug', 'Skipping PR field that does not exist in table: ' . $field);
                }
            }
            
            if ($has_valid_fields) {
                log_message('debug', 'Updating PR with fields: ' . json_encode($pr_update));
                $this->db->where('id_pengajuan_pembelian_non_investasi', $pr_id);
                $this->db->update('pengajuan_pembelian_non_investasi', $pr_update);
                $pr_error = $this->db->error();
                log_message('debug', 'PR update error: ' . json_encode($pr_error));
            } else {
                log_message('debug', 'No valid fields to update in PR table - skipping PR update');
            }

            $this->db->trans_complete();

            if ($this->db->trans_status() === FALSE) {
                $trans_error = $this->db->error();
                log_message('error', 'Transaction failed with error: ' . json_encode($trans_error));
                throw new Exception('Gagal menyimpan data ke database: ' . ($trans_error['message'] ?: 'Unknown error'));
            }
            
            // Update PR status SETELAH transaction berhasil (di luar transaction)
            // This will help us track which PRs already have POs
            try {
                $this->db->where('id_pengajuan_pembelian_non_investasi', $pr_id);
                $this->db->update('pengajuan_pembelian_non_investasi', array('catatan' => 'PO Generated: ' . $po_number));
                log_message('debug', 'Updated PR catatan with PO number: ' . $po_number);
            } catch (Exception $e) {
                log_message('debug', 'Could not update PR catatan: ' . $e->getMessage());
            }

            $response = array(
                'status' => true,
                'message' => 'Purchase Order berhasil dibuat dengan nomor: ' . $po_number,
                'data' => array(
                    'po_id' => $po_id,
                    'po_number' => $po_number,
                    'vendor_name' => $vendor->company_name,
                    'total_amount' => $grand_total
                )
            );

        } catch (Exception $e) {
            $this->db->trans_rollback();
            $response = array(
                'status' => false,
                'message' => $e->getMessage()
            );
        }

        echo json_encode($response);
    }

    /**
     * Select vendor for service procurement (consultation/construction)
     * SPK will be uploaded manually by admin later
     */
    public function select_vendor_for_service()
    {
        try {
            // Get POST data
            $pr_id_encrypted = $this->input->post('pr_id');
            $vendor_id = $this->input->post('vendor_id');
            $notes = $this->input->post('notes');

            // Debug: Log all POST data
            log_message('debug', 'Service vendor selection POST data: ' . json_encode($_POST));

            // Decrypt PR ID
            $pr_id = decrypt_url($pr_id_encrypted);
            log_message('debug', 'Service vendor selection - PR ID decrypted: ' . $pr_id);

            // Validation
            if (empty($pr_id_encrypted)) {
                throw new Exception('PR ID tidak ditemukan');
            }
            if (empty($pr_id)) {
                throw new Exception('PR ID tidak valid atau tidak dapat didekripsi');
            }
            if (empty($vendor_id)) {
                throw new Exception('Vendor ID tidak ditemukan');
            }

            // Get PR data
            $pr = $this->db->get_where('pengajuan_pembelian_non_investasi', 
                ['id_pengajuan_pembelian_non_investasi' => $pr_id])->row();

            if (!$pr) {
                throw new Exception('Data Purchase Request tidak ditemukan');
            }

            // Validate procurement type is service
            if (!in_array($pr->jenis_pengadaan, ['jasa_konsultasi', 'jasa_kontruksi', 'jasa_konstruksi'])) {
                throw new Exception('Pemilihan vendor ini hanya untuk pengadaan jasa konsultasi atau konstruksi');
            }

            // Get vendor data
            $vendor = $this->db->get_where('user', ['user_id' => $vendor_id])->row();
            if (!$vendor) {
                throw new Exception('Data vendor tidak ditemukan');
            }

            $this->db->trans_start();

            // Update PR with selected vendor info
            $pr_update_data = [
                'catatan' => 'Vendor dipilih: ' . $vendor->nama . 
                           ($notes ? ' | Catatan: ' . $notes : '') . 
                           ' | SPK akan diupload manual oleh admin',
                'status' => 'vendor_selected' // Custom status for service procurement
            ];

            $this->db->where('id_pengajuan_pembelian_non_investasi', $pr_id);
            $this->db->update('pengajuan_pembelian_non_investasi', $pr_update_data);

            // Check if vendor selection record table exists
            if ($this->db->table_exists('vendor_selections')) {
                // Create vendor selection record
                $vendor_selection_data = [
                    'pr_id' => $pr_id,
                    'vendor_id' => $vendor_id,
                    'procurement_type' => $pr->jenis_pengadaan,
                    'selected_by' => $this->session->userdata('user_id'),
                    'selected_at' => date('Y-m-d H:i:s'),
                    'notes' => $notes,
                    'spk_status' => 'pending_upload' // SPK needs to be uploaded by admin
                ];
                
                $this->db->insert('vendor_selections', $vendor_selection_data);
            }

            $this->db->trans_complete();

            if ($this->db->trans_status() === FALSE) {
                throw new Exception('Gagal menyimpan data pemilihan vendor');
            }

            $response = [
                'status' => true,
                'message' => 'Vendor berhasil dipilih untuk pengadaan ' . $pr->jenis_pengadaan . 
                           '. Admin akan membuat dan mengupload SPK secara manual.',
                'data' => [
                    'pr_id' => $pr_id,
                    'vendor_name' => $vendor->nama,
                    'procurement_type' => $pr->jenis_pengadaan
                ]
            ];

        } catch (Exception $e) {
            $this->db->trans_rollback();
            $response = [
                'status' => false,
                'message' => $e->getMessage()
            ];
        }

        echo json_encode($response);
    }

    /**
     * Upload SPK and select vendor for service procurement
     */
    public function upload_spk_and_select_vendor()
    {
        try {
            // Get POST data
            $pr_id_encrypted = $this->input->post('pr_id');
            $vendor_id = $this->input->post('vendor_id');
            $notes = $this->input->post('notes');

            // Debug: Log all POST data
            log_message('debug', 'SPK upload and vendor selection POST data: ' . json_encode($_POST));

            // Decrypt PR ID
            $pr_id = decrypt_url($pr_id_encrypted);
            log_message('debug', 'SPK upload - PR ID decrypted: ' . $pr_id);

            // Validation
            if (empty($pr_id_encrypted)) {
                throw new Exception('PR ID tidak ditemukan');
            }
            if (empty($pr_id)) {
                throw new Exception('PR ID tidak valid atau tidak dapat didekripsi');
            }
            if (empty($vendor_id)) {
                throw new Exception('Vendor ID tidak ditemukan');
            }

            // Get PR data
            $pr = $this->db->get_where('pengajuan_pembelian_non_investasi', 
                ['id_pengajuan_pembelian_non_investasi' => $pr_id])->row();

            if (!$pr) {
                throw new Exception('Data Purchase Request tidak ditemukan');
            }

            // Validate procurement type is service
            if (!in_array($pr->jenis_pengadaan, ['jasa_konsultasi', 'jasa_kontruksi', 'jasa_konstruksi'])) {
                throw new Exception('Upload SPK ini hanya untuk pengadaan jasa konsultasi atau konstruksi');
            }

            // Get vendor data
            $vendor = $this->db->get_where('user', ['user_id' => $vendor_id])->row();
            if (!$vendor) {
                throw new Exception('Data vendor tidak ditemukan');
            }

            $spk_filename = '';

            // Handle SPK file upload
            if (!empty($_FILES['spk_file']['name'])) {
                $config['upload_path'] = "./uploads/spk/";
                $config['allowed_types'] = 'pdf|doc|docx';
                $config['max_size'] = 10240; // 10MB dalam KB
                $config['encrypt_name'] = FALSE;

                // Create directory if it doesn't exist
                if (!is_dir($config['upload_path'])) {
                    mkdir($config['upload_path'], 0755, true);
                }

                $this->load->library('upload', $config);
                $this->upload->initialize($config);

                if (!$this->upload->do_upload('spk_file')) {
                    throw new Exception('Error uploading SPK: ' . $this->upload->display_errors('', ''));
                } else {
                    $upload_data = $this->upload->data();
                    $ext = pathinfo($upload_data['file_name'], PATHINFO_EXTENSION);
                    $timestamp = date('Ymd_His');
                    $new_filename = 'SPK_' . $pr_id . '_' . $timestamp . '.' . $ext;

                    rename($upload_data['full_path'], $upload_data['file_path'] . $new_filename);
                    $spk_filename = $new_filename;
                    
                    log_message('debug', 'SPK file uploaded successfully: ' . $spk_filename);
                }
            } else {
                throw new Exception('File SPK harus diupload');
            }

            $this->db->trans_start();

            // Update PR with selected vendor info and SPK - FINAL STATUS for service procurement
            $pr_update_data = [
                'catatan' => 'SELESAI - Vendor: ' . $vendor->nama . 
                           ($notes ? ' | Catatan: ' . $notes : '') . 
                           ' | SPK: ' . $spk_filename . ' | Proses pengadaan jasa selesai',
                'status' => 'selesai' // FINAL status - no PO needed for service procurement
            ];

            $this->db->where('id_pengajuan_pembelian_non_investasi', $pr_id);
            $this->db->update('pengajuan_pembelian_non_investasi', $pr_update_data);

            // Check if vendor selection record table exists
            if ($this->db->table_exists('vendor_selections')) {
                // Create vendor selection record
                $vendor_selection_data = [
                    'pr_id' => $pr_id,
                    'vendor_id' => $vendor_id,
                    'procurement_type' => $pr->jenis_pengadaan,
                    'selected_by' => $this->session->userdata('user_id'),
                    'selected_at' => date('Y-m-d H:i:s'),
                    'notes' => $notes,
                    'spk_status' => 'completed', // Final status - SPK sent to vendor
                    'spk_filename' => $spk_filename
                ];
                
                $this->db->insert('vendor_selections', $vendor_selection_data);
            }

            $this->db->trans_complete();

            if ($this->db->trans_status() === FALSE) {
                throw new Exception('Gagal menyimpan data upload SPK dan pemilihan vendor');
            }

            // Send email notification to vendor
            $this->_send_spk_upload_notification($pr, $vendor, $spk_filename, $notes);

            $response = [
                'status' => true,
                'message' => 'PROSES SELESAI! SPK berhasil diupload dan dikirim ke vendor ' . 
                           $vendor->nama . 
                           ' untuk pengadaan ' . $pr->jenis_pengadaan . '. Tidak perlu PO - vendor akan langsung mengerjakan sesuai SPK.',
                'data' => [
                    'pr_id' => $pr_id,
                    'vendor_name' => $vendor->nama,
                    'procurement_type' => $pr->jenis_pengadaan,
                    'spk_filename' => $spk_filename,
                    'final_status' => 'selesai'
                ]
            ];

        } catch (Exception $e) {
            $this->db->trans_rollback();
            
            // Clean up uploaded file if transaction fails
            if (!empty($spk_filename) && file_exists("./uploads/spk/" . $spk_filename)) {
                unlink("./uploads/spk/" . $spk_filename);
            }
            
            $response = [
                'status' => false,
                'message' => $e->getMessage()
            ];
        }

        echo json_encode($response);
    }

    /**
     * Check if vendor's business category matches procurement type
     */
    private function _check_vendor_procurement_match($business_category, $jenis_pengadaan)
    {
        // Convert to lowercase for comparison
        $business_category = strtolower($business_category);
        $jenis_pengadaan = strtolower($jenis_pengadaan);
        
        // Direct exact match (most common case)
        if ($business_category === $jenis_pengadaan) {
            return true;
        }
        
        // For jasa_kontruksi, also check for jasa_konstruksi (typo variation)
        if ($jenis_pengadaan === 'jasa_kontruksi' && $business_category === 'jasa_konstruksi') {
            return true;
        }
        
        // Check if business category contains the jenis pengadaan
        if (strpos($business_category, $jenis_pengadaan) !== false) {
            return true;
        }
        
        // No match found
        return false;
    }

    /**
     * Send SPK upload notification email to vendor
     */
    private function _send_spk_upload_notification($pr, $vendor, $spk_filename, $notes = '')
    {
        try {
            // Load email library and configuration
            $this->load->library('email');
            $this->load->config('email');
            
            // Get vendor email - check if vendor has email, if not get from user table
            $vendor_email = null;
            
            // First try to get vendor record to get email
            $vendor_record = $this->db->get_where('vendor', ['user_id' => $vendor->user_id])->row();
            if ($vendor_record && !empty($vendor_record->email)) {
                $vendor_email = $vendor_record->email;
            } else {
                // Fallback to user table email
                $vendor_email = $vendor->email;
            }
            
            if (!$vendor_email) {
                log_message('error', 'Vendor email not found for SPK notification. User ID: ' . $vendor->user_id);
                return false;
            }

            // Get uploader information
            $uploader_name = $this->session->userdata('name') ?: $this->session->userdata('nama') ?: 'System Administrator';

            // Prepare service type display
            $service_type_mapping = [
                'jasa_konsultasi' => 'Jasa Konsultasi',
                'jasa_konstruksi' => 'Jasa Konstruksi',
                'jasa_kontruksi' => 'Jasa Konstruksi'
            ];
            $service_type_display = $service_type_mapping[$pr->jenis_pengadaan] ?? ucfirst(str_replace('_', ' ', $pr->jenis_pengadaan));

            // Prepare email data
            $email_data = [
                'vendor_name' => $vendor_record->company_name ?? $vendor->nama,
                'pr_number' => $pr->pr_number,
                'service_type_display' => $service_type_display,
                'project_description' => $pr->order_text ?? 'Pekerjaan ' . $service_type_display,
                'upload_date' => date('Y-m-d H:i:s'),
                'spk_filename' => $spk_filename,
                'uploaded_by' => $uploader_name,
                'notes' => $notes,
                'vendor_portal_url' => base_url('auth/login'),
                'spk_download_url' => base_url('vendors/download_spk/' . $pr->id_pengajuan_pembelian_non_investasi),
                'spk_list_url' => base_url('vendors/spk')
            ];

            // Load email template
            $email_body = $this->load->view('emails/spk_uploaded', $email_data, true);

            // Configure email
            $this->email->initialize([
                'protocol' => $this->config->item('protocol'),
                'smtp_host' => $this->config->item('smtp_host'),
                'smtp_user' => $this->config->item('smtp_user'),
                'smtp_pass' => $this->config->item('smtp_pass'),
                'smtp_port' => $this->config->item('smtp_port'),
                'smtp_crypto' => $this->config->item('smtp_crypto'),
                'mailtype' => $this->config->item('mailtype'),
                'charset' => $this->config->item('charset'),
                'newline' => $this->config->item('newline'),
                'wordwrap' => $this->config->item('wordwrap'),
                'validate' => $this->config->item('validate')
            ]);

            // Set email details
            $this->email->from(
                $this->config->item('from_email'),
                $this->config->item('from_name')
            );
            $this->email->to($vendor_email);
            $this->email->subject('🔔 SPK Upload Notification - ' . $pr->pr_number);
            $this->email->message($email_body);

            // Send email
            if ($this->email->send()) {
                log_message('info', 'SPK upload notification sent to vendor: ' . $vendor_email . ' for PR: ' . $pr->pr_number);
                return true;
            } else {
                log_message('error', 'Failed to send SPK upload notification email: ' . $this->email->print_debugger());
                return false;
            }

        } catch (Exception $e) {
            log_message('error', 'Error sending SPK upload notification email: ' . $e->getMessage());
            return false;
        }
    }
    
    public function test_ajax_debug()
    {
        try {
            echo "<h2>Test Ajax Response Debug</h2>";
            
            // Simulate DataTables POST data
            $_POST = [
                'draw' => 1,
                'start' => 0,
                'length' => 10,
                'search' => ['value' => ''],
                'order' => [['column' => 0, 'dir' => 'asc']]
            ];
            
            echo "<h3>Session Info:</h3>";
            echo "<p>User ID: " . $this->session->userdata('user_id') . "</p>";
            echo "<p>Role ID: " . $this->session->userdata('role_id') . "</p>";
            
            echo "<h3>1. Test Simple Query First</h3>";
            $this->db->reset_query();
            $this->db->select('*');
            $this->db->from('pengajuan_pembelian_non_investasi');
            $this->db->where('type !=', 'investasi');
            $this->db->limit(5);
            $query = $this->db->get();
            $simple_data = $query->result();
            echo "<p>✅ Simple query berhasil. Jumlah data: " . count($simple_data) . "</p>";
            
            echo "<h3>2. Test get_datatables()</h3>";
            $data = $this->purchase_request->get_datatables();
            echo "<p>✅ get_datatables() berhasil. Jumlah data: " . count($data) . "</p>";
            
            echo "<h3>3. Test count_all()</h3>";
            $count_all = $this->purchase_request->count_all();
            echo "<p>✅ count_all() berhasil. Total: " . $count_all . "</p>";
            
            echo "<h3>4. Test count_filtered()</h3>";
            $count_filtered = $this->purchase_request->count_filtered();
            echo "<p>✅ count_filtered() berhasil. Filtered: " . $count_filtered . "</p>";
            
            echo "<h3>5. Test Ajax Response Format</h3>";
            $output = [
                "draw" => $_POST['draw'],
                "recordsTotal" => $count_all,
                "recordsFiltered" => $count_filtered,
                "data" => []
            ];
            echo "<p>✅ Ajax response format:</p>";
            echo "<pre>" . json_encode($output, JSON_PRETTY_PRINT) . "</pre>";
            
        } catch (Exception $e) {
            echo "<p style='color: red;'>❌ Error: " . $e->getMessage() . "</p>";
            echo "<p>File: " . $e->getFile() . "</p>";
            echo "<p>Line: " . $e->getLine() . "</p>";
            echo "<p>Stack trace:</p>";
            echo "<pre>" . $e->getTraceAsString() . "</pre>";
        }
    }
}
