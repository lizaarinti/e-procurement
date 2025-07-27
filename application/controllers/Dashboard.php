<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Dashboard extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        is_logged_in();
        $this->load->model('M_admin');
        $this->load->model('M_pegawai', 'pegawai');
        
        // Load text helper for character_limiter function
        $this->load->helper('text');

        // Load models yang diperlukan untuk role-based dashboard
        if ($this->db->table_exists('vendor')) {
            $this->load->model('M_vendor');
        }
        if ($this->db->table_exists('tender')) {
            $this->load->model('M_tender');
        }
    }

    public function index()
    {
        $role_id = $this->session->userdata('role_id');

        // Redirect vendor ke vendor dashboard
        if ($role_id == 5) {
            redirect('vendors/dashboard');
        }

        // Untuk semua role internal (1,2,3,4) gunakan template yang sama
        // Tapi data yang ditampilkan berbeda berdasarkan role

        $data['title'] = 'Dashboard';
        $data['app'] = $this->App->aplikasi();

        // Data berdasarkan role
        switch ($role_id) {
            case 1: // Super Admin
                $data = array_merge($data, $this->_get_admin_data());
                $data['role_type'] = 'admin';
                break;

            case 2: // Admin
                $data = array_merge($data, $this->_get_admin_data());
                $data['role_type'] = 'admin';
                break;

            case 3: // Pengaju
                $data = array_merge($data, $this->_get_pengaju_data());
                $data['role_type'] = 'pengaju';
                break;

            case 4: // Staff
                $data = array_merge($data, $this->_get_staff_data());
                $data['role_type'] = 'staff';
                break;

            default:
                // Default fallback untuk role yang tidak dikenali
                $data['title'] = 'Dashboard';
                $data['role_type'] = 'default';
        }

        // Semua menggunakan template master yang sama
        $this->template->load('templates/master', 'admin/dashboard', $data);
    }


    // /**
    //  * Data untuk Admin & Super Admin
    //  */
    // private function _get_admin_data()
    // {
    //     return array(
    //         // Statistics cards
    //         'total_users' => $this->_safe_count_users(),
    //         'total_vendors' => $this->_safe_count_vendors(),
    //         'pending_vendors' => $this->_safe_count_pending_vendors(),
    //         'total_tenders' => $this->_safe_count_tenders(),
    //         'active_tenders' => $this->_safe_count_active_tenders(),

    //         // Recent activities
    //         'recent_vendor_registrations' => $this->_safe_get_recent_vendor_registrations(),
    //         'recent_pengajuan' => $this->_safe_get_recent_pengajuan(),

    //         // Pending actions yang perlu admin action
    //         'pending_approvals' => $this->_get_pending_admin_approvals(),

    //         // Show admin-specific widgets
    //         'show_vendor_management' => true,
    //         'show_user_management' => true,
    //         'show_system_stats' => true
    //     );
    // }

    /**
     * Data untuk Pengaju
     */
    private function _get_pengaju_data()
    {
        $user_id = $this->session->userdata('user_id');

        return array(
            'my_total_pengajuan' => $this->_safe_count_my_pengajuan($user_id),
            'my_pending_pengajuan' => $this->_safe_count_my_pending_pengajuan($user_id),
            'my_approved_pengajuan' => $this->_safe_count_my_approved_pengajuan($user_id),
            'available_tenders' => $this->_safe_count_available_tenders(),
            'my_recent_pengajuan' => $this->_safe_get_my_recent_pengajuan($user_id),
            'my_pending_approvals' => $this->_safe_get_my_pending_approvals($user_id)
        );
    }

    /**
     * Data untuk Staff
     */
    private function _get_staff_data()
    {
        $id_pegawai = $this->session->userdata('id_pegawai');

        return array(
            // Statistics cards untuk staff
            'assigned_reviews' => 5, // placeholder
            'completed_reviews' => 3, // placeholder
            'pending_reviews' => 2, // placeholder
            'available_tenders' => $this->_safe_count_available_tenders(),

            // Task yang ditugaskan
            'assigned_pengajuan' => array(), // placeholder
            'recent_completed' => array(), // placeholder

            // Tender info
            'recent_tenders' => $this->_safe_get_recent_available_tenders(),

            // Show staff-specific widgets
            'show_assigned_tasks' => true,
            'show_workload' => true,
            'show_tender_info' => true
        );
    }

    // ========================================
    // SAFE HELPER METHODS - ALL WITH ERROR HANDLING
    // ========================================

    private function _safe_count_users()
    {
        try {
            return $this->db->count_all('user');
        } catch (Exception $e) {
            log_message('error', 'Error counting users: ' . $e->getMessage());
            return 0;
        }
    }

    private function _safe_count_vendors()
    {
        try {
            if ($this->db->table_exists('vendor')) {
                return $this->db->count_all('vendor');
            }
            return 0;
        } catch (Exception $e) {
            log_message('error', 'Error counting vendors: ' . $e->getMessage());
            return 0;
        }
    }

    private function _safe_count_pending_vendors()
    {
        try {
            if ($this->db->table_exists('vendor')) {
                $this->db->where('registration_status', 'pending');
                return $this->db->count_all_results('vendor');
            }
            return 0;
        } catch (Exception $e) {
            log_message('error', 'Error counting pending vendors: ' . $e->getMessage());
            return 0;
        }
    }

    private function _safe_count_tenders()
    {
        try {
            if ($this->db->table_exists('tender')) {
                return $this->db->count_all('tender');
            }
            return 0;
        } catch (Exception $e) {
            log_message('error', 'Error counting tenders: ' . $e->getMessage());
            return 0;
        }
    }

    private function _safe_count_active_tenders()
    {
        try {
            if ($this->db->table_exists('tender')) {
                $columns = $this->db->list_fields('tender');

                $this->db->where('status', 'active');

                // Check apakah kolom submission_deadline ada
                if (in_array('submission_deadline', $columns)) {
                    $this->db->where('submission_deadline >', date('Y-m-d H:i:s'));
                }

                return $this->db->count_all_results('tender');
            }
            return 0;
        } catch (Exception $e) {
            log_message('error', 'Error counting active tenders: ' . $e->getMessage());
            return 0;
        }
    }

    private function _safe_count_available_tenders()
    {
        try {
            if ($this->db->table_exists('tender')) {
                $columns = $this->db->list_fields('tender');

                $this->db->where('status', 'active');

                // Check apakah kolom submission_deadline ada
                if (in_array('submission_deadline', $columns)) {
                    $this->db->where('submission_deadline >', date('Y-m-d H:i:s'));
                }

                return $this->db->count_all_results('tender');
            }
            return 0;
        } catch (Exception $e) {
            log_message('error', 'Error counting available tenders: ' . $e->getMessage());
            return 0;
        }
    }

    private function _safe_get_recent_vendor_registrations($limit = 5)
    {
        try {
            if ($this->db->table_exists('vendor')) {
                $this->db->select('company_name, contact_person, registration_status, created_at');
                $this->db->from('vendor');
                $this->db->order_by('created_at', 'DESC');
                $this->db->limit($limit);
                return $this->db->get()->result_array();
            }
            return array();
        } catch (Exception $e) {
            log_message('error', 'Error getting recent vendor registrations: ' . $e->getMessage());
            return array();
        }
    }

    private function _safe_get_recent_pengajuan($limit = 5)
    {
        try {
            if ($this->db->table_exists('pengajuan_pembelian_non_investasi')) {
                $columns = $this->db->list_fields('pengajuan_pembelian_non_investasi');

                // Build select berdasarkan kolom yang ada
                $select_fields = array();

                // Required fields dengan fallback
                if (in_array('pr_number', $columns)) {
                    $select_fields[] = 'pr_number as no_pengajuan';
                } elseif (in_array('id_pengajuan_pembelian_non_investasi', $columns)) {
                    $select_fields[] = 'id_pengajuan_pembelian_non_investasi as no_pengajuan';
                }

                // Nama barang dengan fallback
                if (in_array('nama_barang', $columns)) {
                    $select_fields[] = 'nama_barang';
                } elseif (in_array('description', $columns)) {
                    $select_fields[] = 'description as nama_barang';
                } elseif (in_array('order_text', $columns)) {
                    $select_fields[] = 'order_text as nama_barang';
                } else {
                    $select_fields[] = '"Pengajuan Pembelian" as nama_barang';
                }

                // Nilai dengan fallback
                if (in_array('total_pengajuan', $columns)) {
                    $select_fields[] = 'total_pengajuan as nilai_pengajuan';
                } elseif (in_array('nilai_pengajuan', $columns)) {
                    $select_fields[] = 'nilai_pengajuan';
                } else {
                    $select_fields[] = '0 as nilai_pengajuan';
                }

                // Status
                if (in_array('status', $columns)) {
                    $select_fields[] = 'status';
                } else {
                    $select_fields[] = '"pending" as status';
                }

                // Date dengan fallback
                $date_column = null;
                if (in_array('created_at', $columns)) {
                    $date_column = 'created_at';
                    $select_fields[] = 'created_at';
                } elseif (in_array('document_date', $columns)) {
                    $date_column = 'document_date';
                    $select_fields[] = 'document_date as created_at';
                } elseif (in_array('tanggal_pengajuan', $columns)) {
                    $date_column = 'tanggal_pengajuan';
                    $select_fields[] = 'tanggal_pengajuan as created_at';
                } elseif (in_array('date_created', $columns)) {
                    $date_column = 'date_created';
                    $select_fields[] = 'date_created as created_at';
                } else {
                    $select_fields[] = 'NOW() as created_at';
                }

                if (!empty($select_fields)) {
                    $this->db->select(implode(', ', $select_fields));
                    $this->db->from('pengajuan_pembelian_non_investasi');

                    // Order by date column jika ada
                    if ($date_column) {
                        $this->db->order_by($date_column, 'DESC');
                    } else {
                        // Fallback order by ID jika tidak ada date column
                        if (in_array('id_pengajuan_pembelian_non_investasi', $columns)) {
                            $this->db->order_by('id_pengajuan_pembelian_non_investasi', 'DESC');
                        }
                    }

                    $this->db->limit($limit);
                    return $this->db->get()->result_array();
                }
            }
            return array();
        } catch (Exception $e) {
            log_message('error', 'Error getting recent pengajuan: ' . $e->getMessage());
            return array();
        }
    }

    private function _get_pending_admin_approvals()
    {
        $pending = array();

        try {
            // Pending vendor approvals
            if ($this->db->table_exists('vendor')) {
                $this->db->where('registration_status', 'pending');
                $pending_vendors = $this->db->count_all_results('vendor');
                if ($pending_vendors > 0) {
                    $pending[] = array(
                        'type' => 'vendor_approval',
                        'count' => $pending_vendors,
                        'title' => 'Vendor menunggu persetujuan',
                        'url' => 'admin_vendor/pending'
                    );
                }
            }

            // Pending pengajuan approvals
            if ($this->db->table_exists('pengajuan_pembelian_non_investasi')) {
                $this->db->where('status', 'pending');
                $pending_pengajuan = $this->db->count_all_results('pengajuan_pembelian_non_investasi');
                if ($pending_pengajuan > 0) {
                    $pending[] = array(
                        'type' => 'pengajuan_approval',
                        'count' => $pending_pengajuan,
                        'title' => 'Pengajuan menunggu persetujuan',
                        'url' => 'pengajuan'
                    );
                }
            }
        } catch (Exception $e) {
            log_message('error', 'Error getting pending approvals: ' . $e->getMessage());
        }

        return $pending;
    }

    // Methods untuk data pengaju
    private function _safe_count_my_pengajuan($user_id)
    {
        try {
            if (!$this->db->table_exists('pengajuan_pembelian_non_investasi') || empty($user_id)) {
                return 0;
            }

            // Use same logic as in model filter
            $this->db->reset_query();
            $this->db->from('pengajuan_pembelian_non_investasi');
            $this->db->where('type !=', 'investasi');
            
            // Get user name for fallback
            $db2 = $this->load->database('', TRUE);
            $user_query = $db2->get_where('user', ['user_id' => $user_id]);
            $user_name = null;
            if ($user_query->num_rows() > 0) {
                $user_data = $user_query->row();
                $user_name = isset($user_data->nama) ? $user_data->nama : (isset($user_data->name) ? $user_data->name : null);
            }
            $db2->close();
            
            // Apply filter: prioritize created_by, fallback to pemohon
            $this->db->group_start();
            $this->db->where('created_by', $user_id);
            
            if (!empty($user_name)) {
                $this->db->or_group_start();
                $this->db->where('(created_by IS NULL OR created_by = "" OR created_by = "0")');
                $this->db->where('pemohon', $user_name);
                $this->db->group_end();
            }
            
            $this->db->group_end();
            
            $count_non_investasi = $this->db->count_all_results();
            
            // Also count investasi data
            $count_investasi = $this->_safe_count_my_pengajuan_investasi($user_id);
            
            return $count_non_investasi + $count_investasi;
        } catch (Exception $e) {
            log_message('error', 'Error counting my total pengajuan: ' . $e->getMessage());
            return 0;
        }
    }
    
    private function _safe_count_my_pengajuan_investasi($user_id)
    {
        try {
            if (!$this->db->table_exists('pengajuan_pembelian_investasi') || empty($user_id)) {
                return 0;
            }

            // Use same logic as in model filter for investasi
            $this->db->reset_query();
            $this->db->from('pengajuan_pembelian_investasi');
            
            // Get user name for fallback
            $db2 = $this->load->database('', TRUE);
            $user_query = $db2->get_where('user', ['user_id' => $user_id]);
            $user_name = null;
            if ($user_query->num_rows() > 0) {
                $user_data = $user_query->row();
                $user_name = isset($user_data->nama) ? $user_data->nama : (isset($user_data->name) ? $user_data->name : null);
            }
            $db2->close();
            
            // Apply filter: prioritize created_by, fallback to perusahaan (for investasi)
            $this->db->group_start();
            $this->db->where('created_by', $user_id);
            
            if (!empty($user_name)) {
                $this->db->or_group_start();
                $this->db->where('(created_by IS NULL OR created_by = "" OR created_by = "0")');
                $this->db->where('perusahaan', $user_name);
                $this->db->group_end();
            }
            
            $this->db->group_end();
            
            return $this->db->count_all_results();
        } catch (Exception $e) {
            log_message('error', 'Error counting my investasi pengajuan: ' . $e->getMessage());
            return 0;
        }
    }

    private function _safe_count_my_pending_pengajuan($user_id)
    {
        try {
            if (!$this->db->table_exists('pengajuan_pembelian_non_investasi') || empty($user_id)) {
                return 0;
            }

            $this->db->reset_query();
            $this->db->from('pengajuan_pembelian_non_investasi');
            $this->db->where('type !=', 'investasi');
            $this->db->where_in('status', ['diproses', 'pending', 'direview']);
            
            // Get user name for fallback
            $db2 = $this->load->database('', TRUE);
            $user_query = $db2->get_where('user', ['user_id' => $user_id]);
            $user_name = null;
            if ($user_query->num_rows() > 0) {
                $user_data = $user_query->row();
                $user_name = isset($user_data->nama) ? $user_data->nama : (isset($user_data->name) ? $user_data->name : null);
            }
            $db2->close();
            
            // Apply filter: prioritize created_by, fallback to pemohon
            $this->db->group_start();
            $this->db->where('created_by', $user_id);
            
            if (!empty($user_name)) {
                $this->db->or_group_start();
                $this->db->where('(created_by IS NULL OR created_by = "" OR created_by = "0")');
                $this->db->where('pemohon', $user_name);
                $this->db->group_end();
            }
            
            $this->db->group_end();
            
            $count_non_investasi = $this->db->count_all_results();
            
            // Also count investasi pending data
            $count_investasi = $this->_safe_count_my_pending_pengajuan_investasi($user_id);
            
            return $count_non_investasi + $count_investasi;
        } catch (Exception $e) {
            log_message('error', 'Error counting my pending pengajuan: ' . $e->getMessage());
            return 0;
        }
    }
    
    private function _safe_count_my_pending_pengajuan_investasi($user_id)
    {
        try {
            if (!$this->db->table_exists('pengajuan_pembelian_investasi') || empty($user_id)) {
                return 0;
            }

            $this->db->reset_query();
            $this->db->from('pengajuan_pembelian_investasi');
            $this->db->where_in('status', ['diproses', 'pending', 'direview']);
            
            // Get user name for fallback
            $db2 = $this->load->database('', TRUE);
            $user_query = $db2->get_where('user', ['user_id' => $user_id]);
            $user_name = null;
            if ($user_query->num_rows() > 0) {
                $user_data = $user_query->row();
                $user_name = isset($user_data->nama) ? $user_data->nama : (isset($user_data->name) ? $user_data->name : null);
            }
            $db2->close();
            
            // Apply filter: prioritize created_by, fallback to perusahaan
            $this->db->group_start();
            $this->db->where('created_by', $user_id);
            
            if (!empty($user_name)) {
                $this->db->or_group_start();
                $this->db->where('(created_by IS NULL OR created_by = "" OR created_by = "0")');
                $this->db->where('perusahaan', $user_name);
                $this->db->group_end();
            }
            
            $this->db->group_end();
            
            return $this->db->count_all_results();
        } catch (Exception $e) {
            log_message('error', 'Error counting my pending investasi pengajuan: ' . $e->getMessage());
            return 0;
        }
    }

    private function _safe_count_my_approved_pengajuan($user_id)
    {
        try {
            if (!$this->db->table_exists('pengajuan_pembelian_non_investasi') || empty($user_id)) {
                return 0;
            }

            $this->db->reset_query();
            $this->db->from('pengajuan_pembelian_non_investasi');
            $this->db->where('type !=', 'investasi');
            $this->db->where_in('status', ['disetujui', 'approved']);
            
            // Get user name for fallback
            $db2 = $this->load->database('', TRUE);
            $user_query = $db2->get_where('user', ['user_id' => $user_id]);
            $user_name = null;
            if ($user_query->num_rows() > 0) {
                $user_data = $user_query->row();
                $user_name = isset($user_data->nama) ? $user_data->nama : (isset($user_data->name) ? $user_data->name : null);
            }
            $db2->close();
            
            // Apply filter: prioritize created_by, fallback to pemohon
            $this->db->group_start();
            $this->db->where('created_by', $user_id);
            
            if (!empty($user_name)) {
                $this->db->or_group_start();
                $this->db->where('(created_by IS NULL OR created_by = "" OR created_by = "0")');
                $this->db->where('pemohon', $user_name);
                $this->db->group_end();
            }
            
            $this->db->group_end();
            
            $count_non_investasi = $this->db->count_all_results();
            
            // Also count investasi approved data
            $count_investasi = $this->_safe_count_my_approved_pengajuan_investasi($user_id);
            
            return $count_non_investasi + $count_investasi;
        } catch (Exception $e) {
            log_message('error', 'Error counting my approved pengajuan: ' . $e->getMessage());
            return 0;
        }
    }
    
    private function _safe_count_my_approved_pengajuan_investasi($user_id)
    {
        try {
            if (!$this->db->table_exists('pengajuan_pembelian_investasi') || empty($user_id)) {
                return 0;
            }

            $this->db->reset_query();
            $this->db->from('pengajuan_pembelian_investasi');
            $this->db->where_in('status', ['disetujui', 'approved']);
            
            // Get user name for fallback
            $db2 = $this->load->database('', TRUE);
            $user_query = $db2->get_where('user', ['user_id' => $user_id]);
            $user_name = null;
            if ($user_query->num_rows() > 0) {
                $user_data = $user_query->row();
                $user_name = isset($user_data->nama) ? $user_data->nama : (isset($user_data->name) ? $user_data->name : null);
            }
            $db2->close();
            
            // Apply filter: prioritize created_by, fallback to perusahaan
            $this->db->group_start();
            $this->db->where('created_by', $user_id);
            
            if (!empty($user_name)) {
                $this->db->or_group_start();
                $this->db->where('(created_by IS NULL OR created_by = "" OR created_by = "0")');
                $this->db->where('perusahaan', $user_name);
                $this->db->group_end();
            }
            
            $this->db->group_end();
            
            return $this->db->count_all_results();
        } catch (Exception $e) {
            log_message('error', 'Error counting my approved investasi pengajuan: ' . $e->getMessage());
            return 0;
        }
    }
    private function _safe_get_my_recent_pengajuan($user_id, $limit = 5)
    {
        try {
            $all_pengajuan = array();
            
            // Get user name for fallback
            $db2 = $this->load->database('', TRUE);
            $user_query = $db2->get_where('user', ['user_id' => $user_id]);
            $user_name = null;
            if ($user_query->num_rows() > 0) {
                $user_data = $user_query->row();
                $user_name = isset($user_data->nama) ? $user_data->nama : (isset($user_data->name) ? $user_data->name : null);
            }
            $db2->close();
            
            // Get Non-Investasi pengajuan
            if ($this->db->table_exists('pengajuan_pembelian_non_investasi') && !empty($user_id)) {
                $this->db->reset_query();
                $this->db->select('pr_number, jenis_pengadaan, status, document_date, order_text as nama_barang, "non_investasi" as type');
                $this->db->from('pengajuan_pembelian_non_investasi');
                $this->db->where('type !=', 'investasi');
                
                // Apply filter: prioritize created_by, fallback to pemohon
                $this->db->group_start();
                $this->db->where('created_by', $user_id);
                
                if (!empty($user_name)) {
                    $this->db->or_group_start();
                    $this->db->where('(created_by IS NULL OR created_by = "" OR created_by = "0")');
                    $this->db->where('pemohon', $user_name);
                    $this->db->group_end();
                }
                
                $this->db->group_end();
                
                $non_investasi = $this->db->get()->result_array();
                $all_pengajuan = array_merge($all_pengajuan, $non_investasi);
            }
            
            // Get Investasi pengajuan
            if ($this->db->table_exists('pengajuan_pembelian_investasi') && !empty($user_id)) {
                $this->db->reset_query();
                // Use CURRENT_DATE() as document_date since the column might not exist
                $this->db->select('pr_number, jenis_pengadaan, status, CURRENT_DATE() as document_date, investasi as nama_barang, "investasi" as type');
                $this->db->from('pengajuan_pembelian_investasi');
                
                // Apply filter: prioritize created_by, fallback to perusahaan
                $this->db->group_start();
                $this->db->where('created_by', $user_id);
                
                if (!empty($user_name)) {
                    $this->db->or_group_start();
                    $this->db->where('(created_by IS NULL OR created_by = "" OR created_by = "0")');
                    $this->db->where('perusahaan', $user_name);
                    $this->db->group_end();
                }
                
                $this->db->group_end();
                
                $investasi = $this->db->get()->result_array();
                $all_pengajuan = array_merge($all_pengajuan, $investasi);
            }
            
            // Sort by date and limit
            usort($all_pengajuan, function($a, $b) {
                return strtotime($b['document_date']) - strtotime($a['document_date']);
            });
            
            return array_slice($all_pengajuan, 0, $limit);
            
        } catch (Exception $e) {
            log_message('error', 'Error getting my recent pengajuan: ' . $e->getMessage());
            return array();
        }
    }


    private function _safe_get_my_pending_approvals($user_id, $limit = 5)
    {
        try {
            if (!$this->db->table_exists('pengajuan_pembelian_non_investasi') || empty($user_id)) {
                return array();
            }

            $this->db->reset_query();
            $this->db->from('pengajuan_pembelian_non_investasi');
            $this->db->where('type !=', 'investasi');
            $this->db->where_in('status', ['diproses', 'pending', 'direview']);
            
            // Get user name for fallback
            $db2 = $this->load->database('', TRUE);
            $user_query = $db2->get_where('user', ['user_id' => $user_id]);
            $user_name = null;
            if ($user_query->num_rows() > 0) {
                $user_data = $user_query->row();
                $user_name = isset($user_data->nama) ? $user_data->nama : (isset($user_data->name) ? $user_data->name : null);
            }
            $db2->close();
            
            // Apply filter: prioritize created_by, fallback to pemohon
            $this->db->group_start();
            $this->db->where('created_by', $user_id);
            
            if (!empty($user_name)) {
                $this->db->or_group_start();
                $this->db->where('(created_by IS NULL OR created_by = "" OR created_by = "0")');
                $this->db->where('pemohon', $user_name);
                $this->db->group_end();
            }
            
            $this->db->group_end();
            
            $this->db->order_by('document_date', 'DESC');
            $this->db->limit($limit);
            
            return $this->db->get()->result_array();
        } catch (Exception $e) {
            log_message('error', 'Error getting my pending approvals: ' . $e->getMessage());
            return array();
        }
    }


    private function _safe_get_recent_available_tenders($limit = 5)
    {
        try {
            if ($this->db->table_exists('tender')) {
                $columns = $this->db->list_fields('tender');

                $this->db->where('status', 'active');

                // Check submission_deadline column untuk filter
                if (in_array('submission_deadline', $columns)) {
                    $this->db->where('submission_deadline >', date('Y-m-d H:i:s'));
                }

                // Check untuk date columns untuk order - berbagai kemungkinan nama
                if (in_array('submission_deadline', $columns)) {
                    $this->db->order_by('submission_deadline', 'ASC');
                } elseif (in_array('created_at', $columns)) {
                    $this->db->order_by('created_at', 'DESC');
                } elseif (in_array('publish_date', $columns)) {
                    $this->db->order_by('publish_date', 'DESC');
                } else {
                    // Fallback order by ID jika tidak ada date column
                    if (in_array('id_tender', $columns)) {
                        $this->db->order_by('id_tender', 'DESC');
                    }
                }

                $this->db->limit($limit);
                return $this->db->get('tender')->result_array();
            }
            return array();
        } catch (Exception $e) {
            log_message('error', 'Error getting recent available tenders: ' . $e->getMessage());
            return array();
        }
    }

    // ========================================
    // EXISTING METHODS - PRESERVED
    // ========================================

    public function get_by_id($id_pegawai)
    {
        $data = $this->pegawai->get_by_id(decrypt_url($id_pegawai));
        echo json_encode($data);
    }

    public function update()
    {
        $this->_validate();
        $id = str_replace("'", "", $this->input->post('id_pegawai'));
        $data = array(
            'nik'               => str_replace("'", "", $this->input->post('nik')),
            'nama'              => str_replace("'", "", $this->input->post('nama')),
            'nm_pgl'            => str_replace("'", "", $this->input->post('nm_pgl')),
            'gelar1'            => str_replace("'", "", $this->input->post('gelar1')),
            'gelar2'            => str_replace("'", "", $this->input->post('gelar2')),
            'jenis_kelamin'     => str_replace("'", "", $this->input->post('jenis_kelamin')),
            'tpt_lahir'         => str_replace("'", "", $this->input->post('tpt_lahir')),
            'tgl_lahir'         => str_replace("'", "", $this->input->post('tgl_lahir')),
            'pend_terakhir'     => str_replace("'", "", $this->input->post('pend_terakhir')),
            'gol_dar'           => str_replace("'", "", $this->input->post('gol_dar')),
            'tinggi'            => str_replace("'", "", $this->input->post('tinggi')),
            'berat'             => str_replace("'", "", $this->input->post('berat')),
            'agama'             => str_replace("'", "", $this->input->post('agama')),
            'no_ktp'            => str_replace("'", "", $this->input->post('no_ktp')),
            'no_kk'             => str_replace("'", "", $this->input->post('no_kk')),
            'alamat_ktp'        => str_replace("'", "", $this->input->post('alamat_ktp')),
            'alamat_dom'        => str_replace("'", "", $this->input->post('alamat_dom')),
            'telpon1'           => str_replace("'", "", $this->input->post('telpon1')),
            'telpon2'           => str_replace("'", "", $this->input->post('telpon2')),
            'no_telp_keluarga'  => str_replace("'", "", $this->input->post('no_telp_keluarga')),
            'email'             => str_replace("'", "", $this->input->post('email')),
            'status_pegawai'    => str_replace("'", "", $this->input->post('status_pegawai')),
            'fungsi'            => str_replace("'", "", $this->input->post('fungsi')),
            'status_kwn'        => str_replace("'", "", $this->input->post('status_kwn')),
            'no_bpjs_tkerja'    => str_replace("'", "", $this->input->post('no_bpjs_tkerja')),
            'tgl_kerja'         => str_replace("'", "", $this->input->post('tgl_kerja')),
            'no_dplk'           => str_replace("'", "", $this->input->post('noDPLK')),
            'no_bpjs_kes'       => str_replace("'", "", $this->input->post('no_bpjs_kes')),
            'tgl_diangkat_pwtt' => str_replace("'", "", $this->input->post('tgl_diangkat_pwtt')),
            'tgl_cuti'          => str_replace("'", "", $this->input->post('tgl_cuti')),
            'tgl_strsip'        => str_replace("'", "", $this->input->post('datestrsip')),
            'id_medis'          => str_replace("'", "", $this->input->post('id_medis')),
            'no_strsip'         => str_replace("'", "", $this->input->post('strsip')),
            'gol'               => str_replace("'", "", $this->input->post('gol')),
            'tmt_gol'           => str_replace("'", "", $this->input->post('tmt_gol')),
            'sgt'               => str_replace("'", "", $this->input->post('sgt')),
            'tmt_sgt'           => str_replace("'", "", $this->input->post('tmt_sgt')),
            'id_eselon'         => str_replace("'", "", $this->input->post('id_eselon')),
            'tmt_eselon'        => str_replace("'", "", $this->input->post('tmt_eselon')),
            'stat_pajak'        => str_replace("'", "", $this->input->post('stat_pajak')),
            'tk_pajak'          => str_replace("'", "", $this->input->post('tk_pajak')),
            'pjk_mulai'         => str_replace("'", "", $this->input->post('pjk_mulai')),
            'pjk_akhir'         => str_replace("'", "", $this->input->post('pjk_akhir')),
            'npwp'              => str_replace("'", "", $this->input->post('npwp')),
            'tgl_npwp'          => str_replace("'", "", $this->input->post('tgl_npwp')),
            'no_rek'            => str_replace("'", "", $this->input->post('noRek')),
            'id_bank'           => str_replace("'", "", $this->input->post('s_bank')),
            'atas_nm'           => str_replace("'", "", $this->input->post('anRek')),
        );

        $this->pegawai->update(decrypt_url($id), 'pegawai', $data);
        echo json_encode(array("status" => true));
    }

    private function _do_upload()
    {
        $config['upload_path']          = 'image/image_pegawai';
        $config['allowed_types']        = 'gif|jpg|png';
        $config['max_size']             = 100;
        $config['max_width']            = 1000;
        $config['max_height']           = 1000;
        $config['file_name']            = round(microtime(true) * 1000);

        $this->load->library('upload', $config);
        $this->upload->initialize($config);

        if (!$this->upload->do_upload('image')) {
            $data['inputerror'][] = 'image';
            $data['error_string'][] = 'Upload error: ' . $this->upload->display_errors('', '');
            $data['status'] = FALSE;
            echo json_encode($data);
            exit();
        }
        return $this->upload->data('file_name');
    }

    private function _validate()
    {
        $data = array();
        $data['error_string'] = array();
        $data['inputerror'] = array();
        $data['status'] = TRUE;

        if ($this->input->post('nik') == '') {
            $data['inputerror'][] = 'nik';
            $data['error_string'][] = 'NIK Tidak Boleh Kosong';
            $data['status'] = FALSE;
        }

        if ($this->input->post('nama') == '') {
            $data['inputerror'][] = 'nama';
            $data['error_string'][] = 'Nama Pegawai Tidak Boleh Kosong';
            $data['status'] = FALSE;
        }

        if ($this->input->post('jenis_kelamin') == '') {
            $data['inputerror'][] = 'jenis_kelamin';
            $data['error_string'][] = 'Jenis Kelamin Tidak Boleh Kosong';
            $data['status'] = FALSE;
        }

        if ($this->input->post('tpt_lahir') == '') {
            $data['inputerror'][] = 'tpt_lahir';
            $data['error_string'][] = 'Tempat Lahir Tidak Boleh Kosong';
            $data['status'] = FALSE;
        }

        if ($this->input->post('tgl_lahir') == '') {
            $data['inputerror'][] = 'tgl_lahir';
            $data['error_string'][] = 'Tanggal Lahir Tidak Boleh Kosong';
            $data['status'] = FALSE;
        }

        if ($this->input->post('gol_dar') == '') {
            $data['inputerror'][] = 'gol_dar';
            $data['error_string'][] = 'Golongan Darah Tidak Boleh Kosong';
            $data['status'] = FALSE;
        }

        if ($this->input->post('tinggi') == '') {
            $data['inputerror'][] = 'tinggi';
            $data['error_string'][] = 'Tinggi Badan Tidak Boleh Kosong';
            $data['status'] = FALSE;
        }

        if ($this->input->post('berat') == '') {
            $data['inputerror'][] = 'berat';
            $data['error_string'][] = 'Berat Badan Tidak Boleh Kosong';
            $data['status'] = FALSE;
        }

        if ($this->input->post('agama') == '') {
            $data['inputerror'][] = 'agama';
            $data['error_string'][] = 'Agama Tidak Boleh Kosong';
            $data['status'] = FALSE;
        }

        if ($this->input->post('no_ktp') == '') {
            $data['inputerror'][] = 'no_ktp';
            $data['error_string'][] = 'No KTP Tidak Boleh Kosong';
            $data['status'] = FALSE;
        }

        if ($this->input->post('no_kk') == '') {
            $data['inputerror'][] = 'no_kk';
            $data['error_string'][] = 'No KK Tidak Boleh Kosong';
            $data['status'] = FALSE;
        }

        if ($this->input->post('alamat_ktp') == '') {
            $data['inputerror'][] = 'alamat_ktp';
            $data['error_string'][] = 'Alamat Sesuai KTP Tidak Boleh Kosong';
            $data['status'] = FALSE;
        }

        if ($this->input->post('alamat_dom') == '') {
            $data['inputerror'][] = 'alamat_dom';
            $data['error_string'][] = 'Alamat Domisili Tidak Boleh Kosong';
            $data['status'] = FALSE;
        }

        if ($this->input->post('telpon1') == '') {
            $data['inputerror'][] = 'telpon1';
            $data['error_string'][] = 'Telepon Tidak Boleh Kosong';
            $data['status'] = FALSE;
        }

        if ($this->input->post('telpon2') == '') {
            $data['inputerror'][] = 'telpon2';
            $data['error_string'][] = 'Telepon Ke-2 Tidak Boleh Kosong';
            $data['status'] = FALSE;
        }

        if ($this->input->post('no_telp_keluarga') == '') {
            $data['inputerror'][] = 'no_telp_keluarga';
            $data['error_string'][] = 'Nomor telepon keluarga Tidak Boleh Kosong';
            $data['status'] = FALSE;
        }

        if ($this->input->post('email') == '') {
            $data['inputerror'][] = 'email';
            $data['error_string'][] = 'Alamat e-mail Tidak Boleh Kosong';
            $data['status'] = FALSE;
        }

        if ($this->input->post('pend_terakhir') == '') {
            $data['inputerror'][] = 'pend_terakhir';
            $data['error_string'][] = 'Pendidikan Terakhir Tidak Boleh Kosong';
            $data['status'] = FALSE;
        }

        if ($this->input->post('status_pegawai') == '') {
            $data['inputerror'][] = 'status_pegawai';
            $data['error_string'][] = 'Status Pegawai Tidak Boleh Kosong';
            $data['status'] = FALSE;
        }

        if ($this->input->post('fungsi') == '') {
            $data['inputerror'][] = 'fungsi';
            $data['error_string'][] = 'Fungsi Tidak Boleh Kosong';
            $data['status'] = FALSE;
        }

        if ($this->input->post('status_kwn') == '') {
            $data['inputerror'][] = 'status_kwn';
            $data['error_string'][] = 'Status Kawin Tidak Boleh Kosong';
            $data['status'] = FALSE;
        }

        if ($this->input->post('no_bpjs_kes') == '') {
            $data['inputerror'][] = 'no_bpjs_kes';
            $data['error_string'][] = 'No BPJS Kesehatan Tidak Boleh Kosong';
            $data['status'] = FALSE;
        }

        if ($this->input->post('no_bpjs_tkerja') == '') {
            $data['inputerror'][] = 'no_bpjs_tkerja';
            $data['error_string'][] = 'No BPJS Tenaga Kerja Tidak Boleh Kosong';
            $data['status'] = FALSE;
        }

        if ($this->input->post('tgl_kerja') == '') {
            $data['inputerror'][] = 'tgl_kerja';
            $data['error_string'][] = 'Tanggal Kerja Tidak Boleh Kosong';
            $data['status'] = FALSE;
        }

        if ($this->input->post('tgl_diangkat_pwtt') == '') {
            $data['inputerror'][] = 'tgl_diangkat_pwtt';
            $data['error_string'][] = 'Tanggal Diangkat PWTT Tidak Boleh Kosong';
            $data['status'] = FALSE;
        }

        if ($this->input->post('tgl_cuti') == '') {
            $data['inputerror'][] = 'tgl_cuti';
            $data['error_string'][] = 'Tanggal Cuti Tidak Boleh Kosong';
            $data['status'] = FALSE;
        }

        if ($this->input->post('id_medis') == '') {
            $data['inputerror'][] = 'id_medis';
            $data['error_string'][] = 'ID Medis Tidak Boleh Kosong';
            $data['status'] = FALSE;
        }

        if ($this->input->post('strsip') == '') {
            $data['inputerror'][] = 'strsip';
            $data['error_string'][] = 'STR SIP Tidak Boleh Kosong';
            $data['status'] = FALSE;
        }

        if ($this->input->post('gol') == '') {
            $data['inputerror'][] = 'gol';
            $data['error_string'][] = 'Golongan Tidak Boleh Kosong';
            $data['status'] = FALSE;
        }

        if ($this->input->post('sgt') == '') {
            $data['inputerror'][] = 'sgt';
            $data['error_string'][] = 'Sangat Tidak Boleh Kosong';
            $data['status'] = FALSE;
        }

        if ($this->input->post('id_eselon') == '') {
            $data['inputerror'][] = 'id_eselon';
            $data['error_string'][] = 'Eselon Tidak Boleh Kosong';
            $data['status'] = FALSE;
        }

        if ($this->input->post('tmt_sgt') == '') {
            $data['inputerror'][] = 'tmt_sgt';
            $data['error_string'][] = 'TMT SGT Tidak Boleh Kosong';
            $data['status'] = FALSE;
        }

        if ($this->input->post('tmt_gol') == '') {
            $data['inputerror'][] = 'tmt_gol';
            $data['error_string'][] = 'TMT Golongan Tidak Boleh Kosong';
            $data['status'] = FALSE;
        }

        if ($this->input->post('tmt_eselon') == '') {
            $data['inputerror'][] = 'tmt_eselon';
            $data['error_string'][] = 'TMT Eselon Tidak Boleh Kosong';
            $data['status'] = FALSE;
        }

        if ($this->input->post('stat_pajak') == '') {
            $data['inputerror'][] = 'stat_pajak';
            $data['error_string'][] = 'Status Pajak Tidak Boleh Kosong';
            $data['status'] = FALSE;
        }

        if ($this->input->post('tk_pajak') == '') {
            $data['inputerror'][] = 'tk_pajak';
            $data['error_string'][] = 'TK Pajak Tidak Boleh Kosong';
            $data['status'] = FALSE;
        }

        if ($this->input->post('pjk_mulai') == '') {
            $data['inputerror'][] = 'pjk_mulai';
            $data['error_string'][] = 'Pajak Mulai Tidak Boleh Kosong';
            $data['status'] = FALSE;
        }

        if ($this->input->post('pjk_akhir') == '') {
            $data['inputerror'][] = 'pjk_akhir';
            $data['error_string'][] = 'Pajak Akhir Tidak Boleh Kosong';
            $data['status'] = FALSE;
        }

        if ($this->input->post('npwp') == '') {
            $data['inputerror'][] = 'npwp';
            $data['error_string'][] = 'NPWP Tidak Boleh Kosong';
            $data['status'] = FALSE;
        }

        if ($this->input->post('tgl_npwp') == '') {
            $data['inputerror'][] = 'tgl_npwp';
            $data['error_string'][] = 'Tanggal NPWP Tidak Boleh Kosong';
            $data['status'] = FALSE;
        }

        if ($data['status'] === FALSE) {
            echo json_encode($data);
            exit();
        }
    }


    private function _get_admin_data()
    {
        // Load required models
        $this->load->model('M_Quotation');
        if ($this->db->table_exists('tender_negotiation')) {
            $this->load->model('M_negotiation');
        }

        // Get quotation stats
        $quotation_stats = $this->_get_quotation_statistics();
        
        return array(
            // Enhanced statistics for new dashboard
            'total_users' => $this->_safe_count_users(),
            'total_vendors' => $this->_safe_count_vendors(),
            'pending_vendors' => $this->_safe_count_pending_vendors(),
            'total_tenders' => $this->_safe_count_tenders(),
            'active_tenders' => $this->_safe_count_active_tenders(),
            
            // Quotation statistics
            'total_quotations' => $quotation_stats['total_quotations'],
            'pending_evaluations' => $quotation_stats['pending_quotations'],
            'winner_quotations' => $quotation_stats['winner_quotations'],
            
            // Enhanced dashboard data
            'urgent_actions' => $this->_get_urgent_actions(),
            'deadline_alerts' => $this->_get_deadline_alerts(),
            'quotation_stats' => $quotation_stats,
            'recent_quotations' => $this->_get_recent_quotations(),
            'tender_analytics' => $this->_get_tender_analytics(),

            // Recent activities
            'recent_vendor_registrations' => $this->_safe_get_recent_vendor_registrations(),
            'recent_pengajuan' => $this->_safe_get_recent_pengajuan(),
            'recent_tender_activities' => $this->_get_recent_tender_activities(),

            // Legacy pending actions
            'pending_approvals' => $this->_get_pending_admin_approvals(),

            // Widget controls
            'show_vendor_management' => true,
            'show_user_management' => true,
            'show_system_stats' => true,
            'show_quotation_management' => true,
            'show_enhanced_dashboard' => true
        );
    }

    /**
     * Get quotation statistics for admin dashboard
     */
    private function _get_quotation_statistics()
    {
        try {
            if (!$this->db->table_exists('vendor_quotation')) {
                return array(
                    'total_quotations' => 0,
                    'pending_quotations' => 0,
                    'submitted_quotations' => 0,
                    'evaluated_quotations' => 0,
                    'winner_quotations' => 0
                );
            }

            return array(
                'total_quotations' => $this->M_Quotation->count_all_quotations(),
                'pending_quotations' => $this->M_Quotation->count_quotations_by_status('draft'),
                'submitted_quotations' => $this->M_Quotation->count_quotations_by_status('submitted'),
                'evaluated_quotations' => $this->M_Quotation->count_evaluated_quotations(),
                'winner_quotations' => $this->M_Quotation->count_winner_quotations()
            );
        } catch (Exception $e) {
            return array(
                'total_quotations' => 0,
                'pending_quotations' => 0,
                'submitted_quotations' => 0,
                'evaluated_quotations' => 0,
                'winner_quotations' => 0
            );
        }
    }

    /**
     * Get recent quotations for dashboard widget
     */
    private function _get_recent_quotations($limit = 5)
    {
        try {
            if (!$this->db->table_exists('vendor_quotation')) {
                return array();
            }

            return $this->M_Quotation->get_recent_quotations($limit);
        } catch (Exception $e) {
            return array();
        }
    }

    /**
     * Get quotations pending evaluation
     */
    private function _get_pending_evaluations($limit = 10)
    {
        try {
            if (!$this->db->table_exists('vendor_quotation')) {
                return array();
            }

            return $this->M_Quotation->get_pending_evaluations($limit);
        } catch (Exception $e) {
            return array();
        }
    }

    /**
     * Update method _get_pending_admin_approvals untuk include quotation actions
     */
    // private function _get_pending_admin_approvals()
    // {
    //     $pending = array();

    //     // Existing pending approvals
    //     $pending['vendor_registrations'] = $this->_safe_count_pending_vendors();
    //     $pending['pending_pengajuan'] = $this->_safe_count_pending_pengajuan();

    //     // NEW: Quotation pending actions
    //     try {
    //         $this->load->model('M_Quotation');
    //         $pending['quotation_evaluations'] = $this->M_Quotation->count_quotations_by_status('submitted');
    //         $pending['quotation_reviews'] = $this->M_Quotation->count_quotations_needing_review();
    //     } catch (Exception $e) {
    //         $pending['quotation_evaluations'] = 0;
    //         $pending['quotation_reviews'] = 0;
    //     }

    //     return $pending;
    // }

    /**
     * AJAX endpoint untuk quotation statistics (untuk real-time updates)
     */
    public function ajax_quotation_stats()
    {
        if (!$this->input->is_ajax_request()) {
            show_404();
            return;
        }

        // Only allow admin access
        if (!in_array($this->session->userdata('role_id'), [1, 2, 3])) {
            echo json_encode(array('error' => 'Unauthorized'));
            return;
        }

        $stats = $this->_get_quotation_statistics();
        $recent = $this->_get_recent_quotations(3);

        echo json_encode(array(
            'status' => 'success',
            'statistics' => $stats,
            'recent_quotations' => $recent,
            'timestamp' => date('Y-m-d H:i:s')
        ));
    }

    /**
     * Dashboard API untuk mobile/external access
     */
    public function api_dashboard_summary()
    {
        // API authentication check
        $api_key = $this->input->get_request_header('X-API-Key');
        if (!$this->_validate_api_key($api_key)) {
            $this->output
                ->set_status_header(401)
                ->set_content_type('application/json')
                ->set_output(json_encode(array('error' => 'Invalid API key')));
            return;
        }

        $role_id = $this->session->userdata('role_id');

        $summary = array(
            'timestamp' => date('c'),
            'user_info' => array(
                'role_id' => $role_id,
                'username' => $this->session->userdata('username')
            )
        );

        if (in_array($role_id, [1, 2, 3])) {
            // Admin summary
            $summary['admin_data'] = array(
                'vendor_stats' => array(
                    'total' => $this->_safe_count_vendors(),
                    'pending' => $this->_safe_count_pending_vendors()
                ),
                'tender_stats' => array(
                    'total' => $this->_safe_count_tenders(),
                    'active' => $this->_safe_count_active_tenders()
                ),
                'quotation_stats' => $this->_get_quotation_statistics(),
                'pending_actions' => $this->_get_pending_admin_approvals()
            );
        } elseif ($role_id == 4) {
            // Vendor summary
            $id_vendor = $this->session->userdata('id_vendor');
            $summary['vendor_data'] = array(
                'my_quotations' => $this->_count_vendor_quotations($id_vendor),
                'active_quotations' => $this->_count_active_quotations($id_vendor),
                'won_tenders' => $this->_count_won_tenders($id_vendor),
                'available_tenders' => $this->_count_available_tenders_for_vendor()
            );
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($summary));
    }

    /**
     * Helper method untuk API key validation
     */
    private function _validate_api_key($api_key)
    {
        // Implement your API key validation logic
        // For now, simple check
        $valid_keys = array(
            'admin_key_123',
            'mobile_app_key_456'
        );

        return in_array($api_key, $valid_keys);
    }

    /**
     * Safe count methods untuk quotation
     */
    private function _safe_count_quotations()
    {
        try {
            if (!$this->db->table_exists('vendor_quotation')) {
                return 0;
            }
            $this->load->model('M_Quotation');
            return $this->M_Quotation->count_all_quotations();
        } catch (Exception $e) {
            return 0;
        }
    }

    private function _count_vendor_quotations($id_vendor)
    {
        try {
            if (!$this->db->table_exists('vendor_quotation')) {
                return 0;
            }
            $this->load->model('M_Quotation');
            return $this->M_Quotation->count_vendor_quotations($id_vendor);
        } catch (Exception $e) {
            return 0;
        }
    }

    private function _count_active_quotations($id_vendor)
    {
        try {
            if (!$this->db->table_exists('vendor_quotation')) {
                return 0;
            }
            $this->load->model('M_Quotation');
            return $this->M_Quotation->count_active_quotations($id_vendor);
        } catch (Exception $e) {
            return 0;
        }
    }

    /**
     * Auto-refresh dashboard data via AJAX
     */
    public function refresh_dashboard_widgets()
    {
        if (!$this->input->is_ajax_request()) {
            show_404();
            return;
        }

        $widget = $this->input->post('widget');
        $response = array('status' => 'error');

        switch ($widget) {
            case 'quotation_stats':
                $response = array(
                    'status' => 'success',
                    'data' => $this->_get_quotation_statistics()
                );
                break;

            case 'recent_quotations':
                $response = array(
                    'status' => 'success',
                    'data' => $this->_get_recent_quotations(5)
                );
                break;

            case 'pending_evaluations':
                $response = array(
                    'status' => 'success',
                    'data' => $this->_get_pending_evaluations(5)
                );
                break;

            default:
                $response['message'] = 'Widget tidak ditemukan';
        }

        echo json_encode($response);
    }

    /**
     * Export dashboard data
     */
    public function export_dashboard_summary()
    {
        // Only allow admin
        if (!in_array($this->session->userdata('role_id'), [1, 2, 3])) {
            show_404();
            return;
        }

        $this->load->library('excel');

        $data = array(
            'vendor_stats' => array(
                'total' => $this->_safe_count_vendors(),
                'pending' => $this->_safe_count_pending_vendors()
            ),
            'tender_stats' => array(
                'total' => $this->_safe_count_tenders(),
                'active' => $this->_safe_count_active_tenders()
            ),
            'quotation_stats' => $this->_get_quotation_statistics(),
            'export_date' => date('Y-m-d H:i:s'),
            'exported_by' => $this->session->userdata('username')
        );

        // Create Excel file
        $filename = 'dashboard_summary_' . date('Ymd_His') . '.xlsx';

        // Implementation depends on your Excel library
        // For now, just return JSON
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode(array(
                'status' => 'success',
                'message' => 'Export berhasil dibuat',
                'filename' => $filename,
                'data' => $data
            )));
    }

    /**
     * Get urgent actions that require immediate attention
     */
    private function _get_urgent_actions()
    {
        $urgent = array();
        
        try {
            // 1. Tenders closing soon (within 3 days)
            if ($this->db->table_exists('tender')) {
                $this->db->where('status', 'published');
                $this->db->where('submission_deadline <=', date('Y-m-d H:i:s', strtotime('+3 days')));
                $this->db->where('submission_deadline >=', date('Y-m-d H:i:s'));
                $closing_soon = $this->db->count_all_results('tender');
                
                if ($closing_soon > 0) {
                    $urgent[] = array(
                        'count' => $closing_soon,
                        'title' => 'Tender closing within 3 days',
                        'description' => 'Consider extending deadlines if needed',
                        'url' => 'admin_tender?filter_status=published',
                        'urgency' => 'high'
                    );
                }
            }

            // 2. Pending vendor approvals
            $pending_vendors = $this->_safe_count_pending_vendors();
            if ($pending_vendors > 0) {
                $urgent[] = array(
                    'count' => $pending_vendors,
                    'title' => 'Vendor registrations awaiting approval',
                    'description' => 'New vendors waiting for activation',
                    'url' => 'admin/vendor?status=pending',
                    'urgency' => 'medium'
                );
            }

            // 3. Quotations awaiting evaluation
            if ($this->db->table_exists('vendor_quotation')) {
                $this->db->where('submission_status', 'submitted');
                $pending_eval = $this->db->count_all_results('vendor_quotation');
                
                if ($pending_eval > 0) {
                    $urgent[] = array(
                        'count' => $pending_eval,
                        'title' => 'Quotations awaiting evaluation',
                        'description' => 'Vendor quotations ready for review',
                        'url' => 'tender_evaluation',
                        'urgency' => 'high'
                    );
                }
            }

            // 4. Active negotiations requiring response
            if ($this->db->table_exists('tender_negotiation')) {
                $this->db->where('status', 'active');
                $active_negotiations = $this->db->count_all_results('tender_negotiation');
                
                if ($active_negotiations > 0) {
                    $urgent[] = array(
                        'count' => $active_negotiations,
                        'title' => 'Active negotiations',
                        'description' => 'Ongoing vendor negotiations',
                        'url' => 'tender_negotiation',
                        'urgency' => 'medium'
                    );
                }
            }

        } catch (Exception $e) {
            log_message('error', 'Error getting urgent actions: ' . $e->getMessage());
        }

        return $urgent;
    }

    /**
     * Get deadline alerts for dashboard monitoring
     */
    private function _get_deadline_alerts()
    {
        $alerts = array();
        
        try {
            if (!$this->db->table_exists('tender')) {
                return $alerts;
            }

            // Get tenders with approaching deadlines (within 7 days)
            $this->db->select('id_tender, tender_number, title, submission_deadline, evaluation_deadline, status');
            $this->db->where('status IN', "('published', 'submission_open', 'evaluation')", FALSE);
            $this->db->where('(submission_deadline <= "' . date('Y-m-d H:i:s', strtotime('+7 days')) . '" OR evaluation_deadline <= "' . date('Y-m-d H:i:s', strtotime('+7 days')) . '")');
            $this->db->order_by('submission_deadline', 'ASC');
            $this->db->limit(10);
            
            $tenders = $this->db->get('tender')->result();

            foreach ($tenders as $tender) {
                // Check submission deadline
                if (!empty($tender->submission_deadline)) {
                    $deadline_time = strtotime($tender->submission_deadline);
                    $now = time();
                    $time_diff = $deadline_time - $now;
                    
                    if ($time_diff > 0 && $time_diff <= (7 * 24 * 60 * 60)) { // Within 7 days
                        $urgency = $this->_calculate_deadline_urgency($time_diff);
                        
                        $alerts[] = array(
                            'id_tender' => $tender->id_tender,
                            'tender_number' => $tender->tender_number,
                            'title' => $tender->title,
                            'deadline_type' => 'Submission',
                            'deadline_formatted' => date('d/m/Y H:i', $deadline_time),
                            'time_remaining' => $this->_format_time_remaining($time_diff),
                            'urgency_class' => $urgency['class'],
                            'urgency_color' => $urgency['color'],
                            'status' => ucfirst($tender->status),
                            'status_color' => $this->_get_status_color($tender->status)
                        );
                    }
                }

                // Check evaluation deadline
                if (!empty($tender->evaluation_deadline)) {
                    $deadline_time = strtotime($tender->evaluation_deadline);
                    $now = time();
                    $time_diff = $deadline_time - $now;
                    
                    if ($time_diff > 0 && $time_diff <= (7 * 24 * 60 * 60)) { // Within 7 days
                        $urgency = $this->_calculate_deadline_urgency($time_diff);
                        
                        $alerts[] = array(
                            'id_tender' => $tender->id_tender,
                            'tender_number' => $tender->tender_number,
                            'title' => $tender->title,
                            'deadline_type' => 'Evaluation',
                            'deadline_formatted' => date('d/m/Y H:i', $deadline_time),
                            'time_remaining' => $this->_format_time_remaining($time_diff),
                            'urgency_class' => $urgency['class'],
                            'urgency_color' => $urgency['color'],
                            'status' => ucfirst($tender->status),
                            'status_color' => $this->_get_status_color($tender->status)
                        );
                    }
                }
            }

        } catch (Exception $e) {
            log_message('error', 'Error getting deadline alerts: ' . $e->getMessage());
        }

        return $alerts;
    }

    /**
     * Calculate deadline urgency level
     */
    private function _calculate_deadline_urgency($time_diff)
    {
        $days = $time_diff / (24 * 60 * 60);
        
        if ($days <= 1) {
            return array('class' => 'table-danger', 'color' => 'danger');
        } elseif ($days <= 3) {
            return array('class' => 'table-warning', 'color' => 'warning');
        } else {
            return array('class' => '', 'color' => 'primary');
        }
    }

    /**
     * Format time remaining in human readable format
     */
    private function _format_time_remaining($time_diff)
    {
        $days = floor($time_diff / (24 * 60 * 60));
        $hours = floor(($time_diff % (24 * 60 * 60)) / (60 * 60));
        
        if ($days > 0) {
            return $days . ' hari' . ($hours > 0 ? ', ' . $hours . ' jam' : '');
        } else {
            return $hours . ' jam';
        }
    }

    /**
     * Get status color for badges
     */
    private function _get_status_color($status)
    {
        $colors = array(
            'draft' => 'secondary',
            'published' => 'primary',
            'submission_open' => 'success',
            'evaluation' => 'warning',
            'awarded' => 'info',
            'cancelled' => 'danger'
        );
        
        return isset($colors[$status]) ? $colors[$status] : 'secondary';
    }

    /**
     * Get tender analytics data
     */
    private function _get_tender_analytics()
    {
        $analytics = array();
        
        try {
            if (!$this->db->table_exists('tender')) {
                return $analytics;
            }

            // Tender by category
            $this->db->select('jenis_pengadaan, COUNT(*) as count');
            $this->db->group_by('jenis_pengadaan');
            $category_stats = $this->db->get('tender')->result_array();
            
            $analytics['by_category'] = $category_stats;

            // Tender by status
            $this->db->select('status, COUNT(*) as count');
            $this->db->group_by('status');
            $status_stats = $this->db->get('tender')->result_array();
            
            $analytics['by_status'] = $status_stats;

            // Monthly tender creation trend (last 6 months)
            $monthly_stats = array();
            for ($i = 5; $i >= 0; $i--) {
                $month_start = date('Y-m-01', strtotime("-$i months"));
                $month_end = date('Y-m-t', strtotime("-$i months"));
                
                $this->db->where('created_at >=', $month_start);
                $this->db->where('created_at <=', $month_end . ' 23:59:59');
                $count = $this->db->count_all_results('tender');
                
                $monthly_stats[] = array(
                    'month' => date('M Y', strtotime($month_start)),
                    'count' => $count
                );
            }
            
            $analytics['monthly_trend'] = $monthly_stats;

        } catch (Exception $e) {
            log_message('error', 'Error getting tender analytics: ' . $e->getMessage());
        }

        return $analytics;
    }

    /**
     * Get recent tender activities
     */
    private function _get_recent_tender_activities()
    {
        $activities = array();
        
        try {
            if (!$this->db->table_exists('tender')) {
                return $activities;
            }

            $this->db->select('tender_number, title, status, created_at, publish_date');
            $this->db->order_by('created_at', 'DESC');
            $this->db->limit(5);
            
            $recent_tenders = $this->db->get('tender')->result();

            foreach ($recent_tenders as $tender) {
                $activities[] = array(
                    'tender_number' => $tender->tender_number,
                    'title' => $tender->title,
                    'status' => $tender->status,
                    'created_at' => $tender->created_at,
                    'publish_date' => $tender->publish_date
                );
            }

        } catch (Exception $e) {
            log_message('error', 'Error getting recent tender activities: ' . $e->getMessage());
        }

        return $activities;
    }
}

/* End of file Dashboard.php */
/* Location: ./application/controllers/Dashboard.php */