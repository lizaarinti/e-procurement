<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_tender extends CI_Model
{
    var $table = 'tender';
    var $id = 'id_tender';

    // Untuk DataTables
    var $column_order = array(
        'tender.id_tender',
        'tender.tender_number',
        'tender.title',
        'tender.jenis_pengadaan',
        'tender.source_type',      // NEW
        'tender.is_public',        // NEW
        'tender.status',
        'tender.submission_deadline'
    );
    var $column_search = array(
        'tender.tender_number',
        'tender.title',
        'tender.jenis_pengadaan',
        'tender.source_type',      // NEW
        'pr_non.pr_number',
        'pr_inv.pr_number'         // NEW for investasi
    );
    var $order = array('tender.created_at' => 'DESC');

    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Get all tenders with PR info
     */
    public function get_all()
    {
        $this->db->select('tender.*, pr.pr_number, pr.document_date, pr.total_pengajuan, user.nama as created_by_name');
        $this->db->from($this->table);
        $this->db->join('pengajuan_pembelian_non_investasi pr', 'pr.id_pengajuan_pembelian_non_investasi = tender.id_pengajuan_pembelian_non_investasi', 'left');
        $this->db->join('user', 'user.user_id = tender.created_by', 'left');
        $this->db->order_by('tender.created_at', 'DESC');

        return $this->db->get()->result();
    }

    /**
     * Get published tenders (for public view)
     */
    public function get_published_tenders()
    {
        $this->db->select('tender.*, pr.pr_number, pr.document_date');
        $this->db->from($this->table);
        $this->db->join('pengajuan_pembelian_non_investasi pr', 'pr.id_pengajuan_pembelian_non_investasi = tender.id_pengajuan_pembelian_non_investasi', 'left');
        $this->db->where_in('tender.status', array('published', 'submission_open'));
        $this->db->where('tender.submission_deadline >', date('Y-m-d H:i:s'));
        $this->db->order_by('tender.submission_deadline', 'ASC');

        return $this->db->get()->result();
    }

    /**
     * Get tender by ID with complete info
     */
    public function get_by_id($id_tender)
    {
        $this->db->select('tender.*, 
                           COALESCE(pr_non.pr_number, pr_inv.pr_number) as pr_number,
                           COALESCE(pr_non.document_date, NULL) as document_date,
                           COALESCE(pr_non.jenis_pengadaan, pr_inv.jenis_pengadaan, tender.jenis_pengadaan) as pr_jenis_pengadaan,
                           COALESCE(pr_non.total_pengajuan, pr_inv.total_pengajuan, pr_inv.nilai_investasi, tender.estimated_budget) as total_pengajuan,
                           pr_non.order_text,
                           COALESCE(pr_non.delivery_date, NULL) as delivery_date,
                           
                           pr_inv.nama_pekerjaan_konsultasi,
                           pr_inv.lokasi_konsultasi,
                           pr_inv.lingkup_pekerjaan_konsultasi,
                           pr_inv.estimasi_biaya_konsultasi,
                           pr_inv.durasi_konsultasi,
                           pr_inv.satuan_durasi_konsultasi,
                           pr_inv.justifikasi_kebutuhan_konsultasi,
                           
                           pr_inv.nama_pekerjaan_konstruksi,
                           pr_inv.lokasi_konstruksi,
                           pr_inv.lingkup_pekerjaan_konstruksi,
                           pr_inv.estimasi_biaya_konstruksi,
                           pr_inv.durasi_konstruksi,
                           pr_inv.satuan_durasi_konstruksi,
                           pr_inv.justifikasi_kebutuhan_konstruksi,
                           pr_inv.dokumen_pendukung_konstruksi,
                           pr_inv.dokumen_tor_konstruksi,
                           pr_inv.dokumen_tor_konstruksi_signed,
                           pr_inv.construction_tor_signature_date,
                           
                           pr_inv.dokumen_pendukung_konsultasi,
                           pr_inv.dokumen_kak_konsultasi,
                           
                           user.nama as created_by_name');
        $this->db->from($this->table);
        $this->db->join('pengajuan_pembelian_non_investasi pr_non', 'pr_non.id_pengajuan_pembelian_non_investasi = tender.id_pengajuan_pembelian_non_investasi', 'left');
        $this->db->join('pengajuan_pembelian_investasi pr_inv', 'pr_inv.id_pengajuan_pembelian_investasi = tender.id_pengajuan_pembelian_investasi', 'left');
        $this->db->join('user', 'user.user_id = tender.created_by', 'left');
        $this->db->where('tender.id_tender', $id_tender);

        return $this->db->get()->row();
    }

    /**
     * Get tender by PR ID
     */
    public function get_by_pr_id($id_pr)
    {
        $this->db->select('tender.*');
        $this->db->from($this->table);
        $this->db->where('tender.id_pengajuan_pembelian_non_investasi', $id_pr);

        return $this->db->get()->row();
    }

    /**
     * Override insert method with validation
     */
    public function insert($data)
    {
        return $this->safe_insert($data);
    }

    /**
     * Override update method with validation
     */
    public function update($id_tender, $data)
    {
        // If updating source-related fields, validate
        if (
            isset($data['id_pengajuan_pembelian_investasi']) ||
            isset($data['id_pengajuan_pembelian_non_investasi']) ||
            isset($data['source_type'])
        ) {

            // Get existing data and merge with updates
            $existing = $this->get_by_id($id_tender);
            if ($existing) {
                $merged_data = array_merge((array)$existing, $data);
                $this->validate_tender_source($merged_data);
            }
        }

        $this->db->where($this->id, $id_tender);
        $result = $this->db->update($this->table, $data);
        return $this->db->affected_rows() > 0;
    }

    /**
     * Delete tender
     */
    public function delete($id_tender)
    {
        $this->db->where($this->id, $id_tender);
        $result = $this->db->delete($this->table);
        return $this->db->affected_rows() > 0;
    }

    /**
     * Generate tender number
     */
    public function generate_tender_number()
    {
        $year = date('Y');
        $month = date('m');
        $max_retries = 3;
        $retry_count = 0;

        while ($retry_count < $max_retries) {
            try {
                // START TRANSACTION
                $this->db->trans_start();

                // FIXED: Gunakan query manual untuk menghindari syntax error
                $pattern = "SPP/%" . $month . "/" . $year;

                // Query sederhana untuk mendapatkan nomor terakhir
                $query = "SELECT tender_number 
                      FROM {$this->table} 
                      WHERE tender_number LIKE ?
                      ORDER BY tender_number DESC 
                      LIMIT 1";

                $result = $this->db->query($query, array($pattern));
                $last_tender = $result->row();

                $new_number = 1; // Default

                if ($last_tender) {
                    // Extract number dengan validasi
                    $parts = explode('/', $last_tender->tender_number);
                    if (count($parts) == 4 && $parts[0] == 'SPP' && $parts[2] == $month && $parts[3] == $year) {
                        $last_number = intval($parts[1]);
                        $new_number = $last_number + 1;
                    }
                }

                $tender_number = sprintf("SPP/%03d/%s/%s", $new_number, $month, $year);

                // Double check: pastikan nomor belum ada
                $check_query = "SELECT id_tender FROM {$this->table} WHERE tender_number = ? LIMIT 1";
                $check_result = $this->db->query($check_query, array($tender_number));

                if ($check_result->num_rows() > 0) {
                    // Jika masih ada, increment lagi
                    $new_number++;
                    $tender_number = sprintf("SPP/%03d/%s/%s", $new_number, $month, $year);
                }

                // Complete transaction
                $this->db->trans_complete();

                if ($this->db->trans_status() === FALSE) {
                    throw new Exception('Transaction failed');
                }

                return $tender_number;
            } catch (Exception $e) {
                $this->db->trans_rollback();
                log_message('error', 'Generate tender number error (attempt ' . ($retry_count + 1) . '): ' . $e->getMessage());

                $retry_count++;
                if ($retry_count >= $max_retries) {
                    // Fallback dengan timestamp
                    $fallback_number = sprintf(
                        "SPP/%03d/%s/%s",
                        (int)date('His') % 999 + 1,
                        $month,
                        $year
                    );
                    log_message('error', 'Using fallback tender number: ' . $fallback_number);
                    return $fallback_number;
                }

                // Wait sebentar sebelum retry
                usleep(100000); // 0.1 second
            }
        }
    }


    /**
     * Generate tender from approved PR
     */
    public function generate_from_pr($id_pr, $created_by)
    {
        try {
            // Start transaction
            $this->db->trans_start();

            // Get PR data
            $this->db->select('*');
            $this->db->from('pengajuan_pembelian_non_investasi');
            $this->db->where('id_pengajuan_pembelian_non_investasi', $id_pr);
            $pr = $this->db->get()->row();

            if (!$pr) {
                throw new Exception('Purchase Request tidak ditemukan');
            }

            // Check if PR status is approved
            if ($pr->status !== 'disetujui') {
                throw new Exception('Purchase Request belum disetujui');
            }

            // Check if tender already exists for this PR dengan lock
            $this->db->select('*');
            $this->db->from($this->table);
            $this->db->where('id_pengajuan_pembelian_non_investasi', $id_pr);
            $this->db->limit(1);
            $existing_tender = $this->db->get()->row();

            if ($existing_tender) {
                $this->db->trans_complete();
                return array(
                    'success' => true,
                    'message' => 'Tender sudah ada untuk PR ini',
                    'tender_id' => $existing_tender->id_tender,
                    'tender_number' => $existing_tender->tender_number
                );
            }

            // Generate tender number dengan retry mechanism
            $tender_number = $this->generate_tender_number();

            // Create new tender
            $tender_data = array(
                'id_pengajuan_pembelian_non_investasi' => $id_pr,
                'tender_number' => $tender_number,
                'title' => 'Pengadaan ' . ucfirst(str_replace('_', ' ', $pr->jenis_pengadaan)) . ' - ' . $pr->pr_number,
                'description' => $pr->order_text,
                'jenis_pengadaan' => $pr->jenis_pengadaan,
                'estimated_budget' => 0,
                'status' => 'draft',
                'created_by' => $created_by,
                'created_at' => date('Y-m-d H:i:s')
            );

            // Insert dengan error handling
            $this->db->insert($this->table, $tender_data);
            $tender_id = $this->db->insert_id();

            if (!$tender_id) {
                throw new Exception('Gagal menyimpan data tender: ' . $this->db->error()['message']);
            }

            $this->db->trans_complete();

            if ($this->db->trans_status() === FALSE) {
                throw new Exception('Transaction gagal');
            }

            return array(
                'success' => true,
                'message' => 'Tender berhasil dibuat',
                'tender_id' => $tender_id,
                'tender_number' => $tender_number
            );
        } catch (Exception $e) {
            $this->db->trans_rollback();
            log_message('error', 'Generate tender from PR error: ' . $e->getMessage());

            return array(
                'success' => false,
                'message' => $e->getMessage()
            );
        }
    }

    /**
     * Publish tender
     */
    public function publish_tender($id_tender, $publish_data)
    {
        $update_data = array(
            'status' => 'published',
            'publish_date' => date('Y-m-d H:i:s'),
            'submission_deadline' => $publish_data['submission_deadline'],
            'evaluation_deadline' => $publish_data['evaluation_deadline'],
            'specifications' => $publish_data['specifications'],
            'terms_conditions' => $publish_data['terms_conditions']
        );

        if (isset($publish_data['estimated_budget'])) {
            $update_data['estimated_budget'] = $publish_data['estimated_budget'];
        }

        return $this->update($id_tender, $update_data);
    }

    /**
     * Get tenders available for vendor
     */
    public function get_available_for_vendor($vendor_business_category)
    {
        $categories = explode(',', $vendor_business_category);

        $this->db->select('tender.*, pr.pr_number, pr.document_date');
        $this->db->from($this->table);
        $this->db->join('pengajuan_pembelian_non_investasi pr', 'pr.id_pengajuan_pembelian_non_investasi = tender.id_pengajuan_pembelian_non_investasi', 'left');
        $this->db->where_in('tender.status', array('published', 'submission_open'));
        $this->db->where('tender.submission_deadline >', date('Y-m-d H:i:s'));

        // Filter by vendor's business category
        $category_conditions = array();
        foreach ($categories as $category) {
            $category_conditions[] = "tender.jenis_pengadaan = '" . trim($category) . "'";
        }

        if (!empty($category_conditions)) {
            $this->db->where('(' . implode(' OR ', $category_conditions) . ')');
        }

        $this->db->order_by('tender.submission_deadline', 'ASC');

        return $this->db->get()->result();
    }

    /**
     * Get tender statistics
     */
    public function get_tender_statistics()
    {
        // Total tenders per status
        $this->db->select('status, COUNT(*) as count');
        $this->db->from($this->table);
        $this->db->group_by('status');
        $status_counts = $this->db->get()->result();

        // Total tenders per jenis_pengadaan
        $this->db->select('jenis_pengadaan, COUNT(*) as count');
        $this->db->from($this->table);
        $this->db->group_by('jenis_pengadaan');
        $category_counts = $this->db->get()->result();

        // Active tenders (published and open for submission)
        $this->db->select('COUNT(*) as count');
        $this->db->from($this->table);
        $this->db->where_in('status', array('published', 'submission_open'));
        $this->db->where('submission_deadline >', date('Y-m-d H:i:s'));
        $active_count = $this->db->get()->row()->count;

        return array(
            'status_counts' => $status_counts,
            'category_counts' => $category_counts,
            'active_count' => $active_count,
            'total_tenders' => $this->db->count_all($this->table)
        );
    }

    /**
     * For DataTables server-side processing
     */
    private function _get_datatables_query()
    {
        $this->db->select('tender.*, pr.pr_number, pr.document_date, user.nama as created_by_name');
        $this->db->from($this->table);
        $this->db->join('pengajuan_pembelian_non_investasi pr', 'pr.id_pengajuan_pembelian_non_investasi = tender.id_pengajuan_pembelian_non_investasi', 'left');
        $this->db->join('user', 'user.user_id = tender.created_by', 'left');

        // Search functionality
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

        // Order functionality
        if (isset($_POST['order'])) {
            $this->db->order_by($this->column_order[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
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
        $this->db->from($this->table);
        return $this->db->count_all_results();
    }

    // TAMBAHKAN METHODS INI KE FILE M_tender.php YANG SUDAH ADA

    /**
     * Get published tenders with filters for public view
     */
    public function get_published_tenders_filtered($category = null, $search = null, $status = null)
    {
        $this->db->select('tender.*, pr.pr_number, pr.document_date, 
                       CASE WHEN COUNT(td.id_document) > 0 THEN 1 ELSE 0 END as has_documents');
        $this->db->from($this->table);
        $this->db->join('pengajuan_pembelian_non_investasi pr', 'pr.id_pengajuan_pembelian_non_investasi = tender.id_pengajuan_pembelian_non_investasi', 'left');
        $this->db->join('tender_documents td', 'td.id_tender = tender.id_tender', 'left');
        $this->db->where_in('tender.status', array('published', 'submission_open'));
        $this->db->where('tender.submission_deadline >', date('Y-m-d H:i:s'));

        // Apply filters
        if ($category && $category != 'all') {
            $this->db->where('tender.jenis_pengadaan', $category);
        }

        if ($search) {
            $this->db->group_start();
            $this->db->like('tender.title', $search);
            $this->db->or_like('tender.tender_number', $search);
            $this->db->or_like('tender.description', $search);
            $this->db->group_end();
        }

        if ($status && $status != 'all') {
            $this->db->where('tender.status', $status);
        }

        $this->db->group_by('tender.id_tender');
        $this->db->order_by('tender.submission_deadline', 'ASC');

        return $this->db->get()->result();
    }

    /**
     * Get tender categories for filter
     */
    public function get_tender_categories()
    {
        $this->db->select('jenis_pengadaan');
        $this->db->from($this->table);
        $this->db->where_in('status', array('published', 'submission_open'));
        $this->db->where('submission_deadline >', date('Y-m-d H:i:s'));
        $this->db->group_by('jenis_pengadaan');
        $this->db->order_by('jenis_pengadaan', 'ASC');

        $result = $this->db->get()->result();

        $categories = array();
        foreach ($result as $row) {
            $categories[] = array(
                'value' => $row->jenis_pengadaan,
                'label' => ucfirst(str_replace('_', ' ', $row->jenis_pengadaan))
            );
        }

        return $categories;
    }

    /**
     * Get public tender statistics
     */
    public function get_public_tender_statistics()
    {
        // Total active tenders
        $this->db->where_in('status', array('published', 'submission_open'));
        $this->db->where('submission_deadline >', date('Y-m-d H:i:s'));
        $total_active = $this->db->count_all_results($this->table);

        // Closing soon (within 7 days)
        $this->db->where_in('status', array('published', 'submission_open'));
        $this->db->where('submission_deadline >', date('Y-m-d H:i:s'));
        $this->db->where('submission_deadline <=', date('Y-m-d H:i:s', strtotime('+7 days')));
        $closing_soon = $this->db->count_all_results($this->table);

        // New this week
        $this->db->where_in('status', array('published', 'submission_open'));
        $this->db->where('publish_date >=', date('Y-m-d H:i:s', strtotime('-7 days')));
        $new_this_week = $this->db->count_all_results($this->table);

        // Total value estimation
        $this->db->select_sum('estimated_budget');
        $this->db->where_in('status', array('published', 'submission_open'));
        $this->db->where('submission_deadline >', date('Y-m-d H:i:s'));
        $budget_result = $this->db->get($this->table)->row();
        $total_budget = $budget_result->estimated_budget ?: 0;

        return array(
            'total_active' => $total_active,
            'closing_soon' => $closing_soon,
            'new_this_week' => $new_this_week,
            'total_budget' => $total_budget
        );
    }

    /**
     * DataTables server-side processing for public tender list
     */
    public function get_datatables_public($category = null, $search = null, $status = null)
    {
        $this->_get_datatables_query_public($category, $search, $status);

        if ($_POST['length'] != -1) {
            $this->db->limit($_POST['length'], $_POST['start']);
        }

        $query = $this->db->get();
        return $query->result();
    }

    public function count_filtered_public()
    {
        $this->_get_datatables_query_public();
        $query = $this->db->get();
        return $query->num_rows();
    }

    public function count_all_public()
    {
        $this->db->where_in('status', array('published', 'submission_open'));
        $this->db->where('submission_deadline >', date('Y-m-d H:i:s'));
        return $this->db->count_all_results($this->table);
    }

    private function _get_datatables_query_public($category = null, $search = null, $status = null)
    {
        $this->db->select('tender.*, pr.pr_number, pr.document_date,
                       CASE WHEN COUNT(td.id_document) > 0 THEN 1 ELSE 0 END as has_documents');
        $this->db->from($this->table);
        $this->db->join('pengajuan_pembelian_non_investasi pr', 'pr.id_pengajuan_pembelian_non_investasi = tender.id_pengajuan_pembelian_non_investasi', 'left');
        $this->db->join('tender_documents td', 'td.id_tender = tender.id_tender', 'left');
        $this->db->where_in('tender.status', array('published', 'submission_open'));
        $this->db->where('tender.submission_deadline >', date('Y-m-d H:i:s'));

        // Apply filters
        if ($category && $category != 'all') {
            $this->db->where('tender.jenis_pengadaan', $category);
        }

        if ($status && $status != 'all') {
            $this->db->where('tender.status', $status);
        }

        // Search
        if (isset($_POST['search']['value']) && $_POST['search']['value']) {
            $search_value = $_POST['search']['value'];
            $this->db->group_start();
            $this->db->like('tender.title', $search_value);
            $this->db->or_like('tender.tender_number', $search_value);
            $this->db->or_like('tender.description', $search_value);
            $this->db->group_end();
        }

        $this->db->group_by('tender.id_tender');
        $this->db->order_by('tender.submission_deadline', 'ASC');
    }

    /**
     * Get tender detail for public view
     */
    public function get_public_tender_detail($id_tender)
    {
        $this->db->select('tender.*, pr.pr_number, pr.document_date, pr.total_pengajuan, 
                       pr.order_text, pr.delivery_date, user.nama as created_by_name');
        $this->db->from($this->table);
        $this->db->join('pengajuan_pembelian_non_investasi pr', 'pr.id_pengajuan_pembelian_non_investasi = tender.id_pengajuan_pembelian_non_investasi', 'left');
        $this->db->join('user', 'user.user_id = tender.created_by', 'left');
        $this->db->where('tender.id_tender', $id_tender);
        $this->db->where_in('tender.status', array('published', 'submission_open'));

        return $this->db->get()->row();
    }

    /**
     * Check vendor eligibility for tender
     */
    public function check_vendor_eligibility($user_id, $jenis_pengadaan)
    {
        $this->db->select('business_category, registration_status');
        $this->db->from('vendor');
        $this->db->where('user_id', $user_id);
        $this->db->where('registration_status', 'active');

        $vendor = $this->db->get()->row();

        if (!$vendor) {
            return false;
        }

        // Check if vendor's business category matches tender category
        $vendor_categories = explode(',', $vendor->business_category);
        return in_array($jenis_pengadaan, $vendor_categories);
    }

    /**
     * Log document download activity
     */
    public function log_document_download($id_tender, $ip_address)
    {
        $log_data = array(
            'id_tender' => $id_tender,
            'download_date' => date('Y-m-d H:i:s'),
            'ip_address' => $ip_address,
            'user_id' => $this->session->userdata('user_id') ?: null
        );

        $this->db->insert('tender_download_log', $log_data);
    }

    /**
     * Get calendar events for tender deadlines
     */
    public function get_tender_calendar_events()
    {
        $this->db->select('id_tender, tender_number, title, submission_deadline, status');
        $this->db->from($this->table);
        $this->db->where_in('status', array('published', 'submission_open'));
        $this->db->where('submission_deadline >', date('Y-m-d'));
        $this->db->where('submission_deadline <=', date('Y-m-d', strtotime('+6 months')));
        $this->db->order_by('submission_deadline', 'ASC');

        return $this->db->get()->result();
    }

    /**
     * Get calendar events within date range
     */
    public function get_calendar_events_range($start, $end)
    {
        $this->db->select('id_tender, tender_number, title, submission_deadline, status');
        $this->db->from($this->table);
        $this->db->where_in('status', array('published', 'submission_open'));
        $this->db->where('submission_deadline >=', $start);
        $this->db->where('submission_deadline <=', $end);
        $this->db->order_by('submission_deadline', 'ASC');

        return $this->db->get()->result();
    }

    /**
     * Get detailed statistics for dashboard
     */
    public function get_detailed_public_statistics()
    {
        $stats = array();

        // Statistics by category
        $this->db->select('jenis_pengadaan, COUNT(*) as count, SUM(estimated_budget) as total_budget');
        $this->db->from($this->table);
        $this->db->where_in('status', array('published', 'submission_open'));
        $this->db->where('submission_deadline >', date('Y-m-d H:i:s'));
        $this->db->group_by('jenis_pengadaan');
        $stats['by_category'] = $this->db->get()->result();

        // Monthly tender count (last 6 months)
        $this->db->select('DATE_FORMAT(publish_date, "%Y-%m") as month, COUNT(*) as count');
        $this->db->from($this->table);
        $this->db->where('publish_date >=', date('Y-m-d', strtotime('-6 months')));
        $this->db->group_by('month');
        $this->db->order_by('month', 'ASC');
        $stats['monthly_trend'] = $this->db->get()->result();

        // Deadline distribution
        $stats['deadline_distribution'] = array(
            'today' => $this->_count_tenders_by_deadline(0, 1),
            'this_week' => $this->_count_tenders_by_deadline(1, 7),
            'this_month' => $this->_count_tenders_by_deadline(7, 30),
            'beyond_month' => $this->_count_tenders_by_deadline(30, 365)
        );

        return $stats;
    }

    /**
     * Private helper for deadline distribution
     */
    private function _count_tenders_by_deadline($from_days, $to_days)
    {
        $this->db->where_in('status', array('published', 'submission_open'));
        $this->db->where('submission_deadline >=', date('Y-m-d H:i:s', strtotime("+{$from_days} days")));
        $this->db->where('submission_deadline <=', date('Y-m-d H:i:s', strtotime("+{$to_days} days")));

        return $this->db->count_all_results($this->table);
    }


    /**
     * Validate tender source data integrity
     */
    private function validate_tender_source($data)
    {
        // Rule 1: Exactly one source must be specified
        $has_investasi = !empty($data['id_pengajuan_pembelian_investasi']);
        $has_non_investasi = !empty($data['id_pengajuan_pembelian_non_investasi']);

        if (($has_investasi && $has_non_investasi) || (!$has_investasi && !$has_non_investasi)) {
            throw new Exception("Exactly one PR source must be specified");
        }

        // Rule 2: source_type must match the actual source
        if ($data['source_type'] === 'investasi' && !$has_investasi) {
            throw new Exception("Source type 'investasi' requires id_pengajuan_pembelian_investasi");
        }

        if ($data['source_type'] === 'non_investasi' && !$has_non_investasi) {
            throw new Exception("Source type 'non_investasi' requires id_pengajuan_pembelian_non_investasi");
        }

        // Rule 3: Public tenders should come from PR Investasi (business rule)
        if ($data['is_public'] && $data['source_type'] !== 'investasi') {
            throw new Exception("Public tenders should be generated from PR Investasi");
        }

        return true;
    }

    /**
     * Generate tender from approved PR Investasi
     */
    public function generate_from_pr_investasi($id_pr_investasi, $created_by)
    {
        // Get PR Investasi data
        $this->db->select('*');
        $this->db->from('pengajuan_pembelian_investasi');
        $this->db->where('id_pengajuan_pembelian_investasi', $id_pr_investasi);
        $pr = $this->db->get()->row();

        if (!$pr) {
            return array('success' => false, 'message' => 'PR Investasi tidak ditemukan');
        }

        // Check if PR is fully approved
        if ($pr->is_approve_direktur != 1) {
            return array('success' => false, 'message' => 'PR Investasi belum disetujui Direktur');
        }

        // Check if tender already exists for this PR Investasi
        $existing_tender = $this->get_by_pr_investasi_id($id_pr_investasi);
        if ($existing_tender) {
            return array(
                'success' => true,
                'message' => 'Tender sudah pernah dibuat untuk PR Investasi ini',
                'tender_id' => $existing_tender->id_tender,
                'tender_number' => $existing_tender->tender_number
            );
        }

        // Create new PUBLIC tender - LENGKAP
        $tender_data = array(
            'id_pengajuan_pembelian_investasi' => $id_pr_investasi,
            'id_pengajuan_pembelian_non_investasi' => NULL,
            'source_type' => 'investasi',
            'is_public' => TRUE,
            'tender_type' => 'public',
            'tender_number' => $this->generate_tender_number(),
            'title' => 'Public Tender - ' . $pr->investasi,
            'description' => $pr->justifikasi,
            'jenis_pengadaan' => $pr->jenis_pengadaan,
            'estimated_budget' => $pr->nilai_investasi,
            'status' => 'published',
            'publish_date' => date('Y-m-d H:i:s'), // TAMBAH INI
            'submission_deadline' => date('Y-m-d H:i:s', strtotime('+30 days')), // TAMBAH INI - 30 hari
            'evaluation_deadline' => date('Y-m-d H:i:s', strtotime('+37 days')), // TAMBAH INI - 7 hari setelah submission
            'currency' => 'IDR', // TAMBAH INI
            'specifications' => 'Spesifikasi teknis akan ditentukan berdasarkan kebutuhan: ' . $pr->justifikasi, // TAMBAH INI
            'terms_conditions' => 'Syarat dan ketentuan sesuai dengan peraturan pengadaan barang/jasa yang berlaku.', // TAMBAH INI
            'created_by' => $created_by,
            'created_at' => date('Y-m-d H:i:s')
        );

        try {
            $this->validate_tender_source($tender_data);
            $tender_id = $this->insert($tender_data);

            return array(
                'success' => true,
                'message' => 'Public tender berhasil dibuat dan dipublikasi dari PR Investasi',
                'tender_id' => $tender_id,
                'tender_number' => $tender_data['tender_number'],
                'submission_deadline' => $tender_data['submission_deadline'] // TAMBAH INFO DEADLINE
            );
        } catch (Exception $e) {
            return array('success' => false, 'message' => $e->getMessage());
        }
    }

    /**
     * Generate tender from approved PR Non-Investasi (existing logic, modified)
     */
    public function generate_from_pr_non_investasi($id_pr_non_investasi, $created_by)
    {
        // Get PR Non-Investasi data
        $this->db->select('*');
        $this->db->from('pengajuan_pembelian_non_investasi');
        $this->db->where('id_pengajuan_pembelian_non_investasi', $id_pr_non_investasi);
        $pr = $this->db->get()->row();

        if (!$pr) {
            return array('success' => false, 'message' => 'PR Non-Investasi tidak ditemukan');
        }

        // Check if PR status is approved
        if ($pr->status !== 'disetujui') {
            return array('success' => false, 'message' => 'PR Non-Investasi belum disetujui');
        }

        // Check if tender already exists for this PR Non-Investasi
        $existing_tender = $this->get_by_pr_id($id_pr_non_investasi);
        if ($existing_tender) {
            return array(
                'success' => true,
                'message' => 'Tender sudah pernah dibuat untuk PR Non-Investasi ini',
                'tender_id' => $existing_tender->id_tender,
                'tender_number' => $existing_tender->tender_number
            );
        }

        // Create new INTERNAL tender - LENGKAP
        $tender_data = array(
            'id_pengajuan_pembelian_investasi' => NULL,
            'id_pengajuan_pembelian_non_investasi' => $id_pr_non_investasi,
            'source_type' => 'non_investasi',
            'is_public' => FALSE,
            'tender_type' => 'internal',
            'tender_number' => $this->generate_tender_number(),
            'title' => 'Internal Tender - ' . ucfirst(str_replace('_', ' ', $pr->jenis_pengadaan)),
            'description' => $pr->order_text,
            'jenis_pengadaan' => $pr->jenis_pengadaan,
            'estimated_budget' => $pr->total_pengajuan,
            'status' => 'published',
            'publish_date' => date('Y-m-d H:i:s'),
            'submission_deadline' => date('Y-m-d H:i:s', strtotime('+14 days')), // 14 hari untuk internal
            'evaluation_deadline' => date('Y-m-d H:i:s', strtotime('+21 days')), // 21 hari total
            'currency' => 'IDR',
            'specifications' => 'Spesifikasi: ' . $pr->order_text,
            'terms_conditions' => 'Syarat dan ketentuan pengadaan internal sesuai prosedur perusahaan.',
            'created_by' => $created_by,
            'created_at' => date('Y-m-d H:i:s')
        );

        try {
            $this->validate_tender_source($tender_data);
            $tender_id = $this->insert($tender_data);

            return array(
                'success' => true,
                'message' => 'Internal tender berhasil dibuat dan dipublikasi dari PR Non-Investasi',
                'tender_id' => $tender_id,
                'tender_number' => $tender_data['tender_number'],
                'submission_deadline' => $tender_data['submission_deadline']
            );
        } catch (Exception $e) {
            return array('success' => false, 'message' => $e->getMessage());
        }
    }

    /**
     * Get tender by PR Investasi ID
     */
    public function get_by_pr_investasi_id($id_pr_investasi)
    {
        $this->db->select('tender.*');
        $this->db->from($this->table);
        $this->db->where('tender.id_pengajuan_pembelian_investasi', $id_pr_investasi);

        return $this->db->get()->row();
    }

    /**
     * Get all tenders with enhanced PR info (both types)
     */
    public function get_all_enhanced()
    {
        $this->db->select('
        tender.*,
        pr_non.pr_number as non_investasi_pr_number,
        pr_non.document_date as non_investasi_document_date,
        pr_non.total_pengajuan as non_investasi_total,
        pr_inv.pr_number as investasi_pr_number,
        pr_inv.investasi as investasi_name,
        pr_inv.nilai_investasi as investasi_total,
        user.nama as created_by_name
    ');
        $this->db->from($this->table);
        $this->db->join(
            'pengajuan_pembelian_non_investasi pr_non',
            'pr_non.id_pengajuan_pembelian_non_investasi = tender.id_pengajuan_pembelian_non_investasi',
            'left'
        );
        $this->db->join(
            'pengajuan_pembelian_investasi pr_inv',
            'pr_inv.id_pengajuan_pembelian_investasi = tender.id_pengajuan_pembelian_investasi',
            'left'
        );
        $this->db->join('user', 'user.user_id = tender.created_by', 'left');
        $this->db->order_by('tender.created_at', 'DESC');

        return $this->db->get()->result();
    }

    /**
     * Get published PUBLIC tenders (for vendor portal)
     */
    public function get_public_tenders()
    {
        $this->db->select('
        tender.*,
        pr_inv.investasi as investasi_name,
        pr_inv.nilai_investasi as investasi_total
    ');
        $this->db->from($this->table);
        $this->db->join(
            'pengajuan_pembelian_investasi pr_inv',
            'pr_inv.id_pengajuan_pembelian_investasi = tender.id_pengajuan_pembelian_investasi',
            'left'
        );
        $this->db->where('tender.is_public', TRUE);
        $this->db->where_in('tender.status', array('published', 'submission_open'));
        $this->db->where('tender.submission_deadline >', date('Y-m-d H:i:s'));
        $this->db->order_by('tender.submission_deadline', 'ASC');

        return $this->db->get()->result();
    }

    /**
     * Get internal tenders (for admin view)
     */
    public function get_internal_tenders()
    {
        $this->db->select('
        tender.*,
        pr_non.pr_number as non_investasi_pr_number,
        pr_non.total_pengajuan as non_investasi_total
    ');
        $this->db->from($this->table);
        $this->db->join(
            'pengajuan_pembelian_non_investasi pr_non',
            'pr_non.id_pengajuan_pembelian_non_investasi = tender.id_pengajuan_pembelian_non_investasi',
            'left'
        );
        $this->db->where('tender.is_public', FALSE);
        $this->db->order_by('tender.created_at', 'DESC');

        return $this->db->get()->result();
    }

    /**
     * SIMPLE DATATABLES - Tambahkan ke M_tender.php
     */

    // Kolom untuk DataTables Simple
    var $column_order_simple = array(
        'tender.id_tender',
        'tender.tender_number',
        'tender.title',
        'tender.jenis_pengadaan',
        'tender.estimated_budget',
        'tender.status',
        'tender.submission_deadline',
        'tender.created_at'
    );

    var $column_search_simple = array(
        'tender.tender_number',
        'tender.title',
        'tender.jenis_pengadaan',
        'tender.status'
    );

    /**
     * Get datatables simple
     */
    public function get_datatables_simple()
    {
        $this->_get_datatables_query_simple();
        if ($_POST['length'] != -1) {
            $this->db->limit($_POST['length'], $_POST['start']);
        }
        $query = $this->db->get();
        return $query->result();
    }

    public function count_filtered_simple()
    {
        $this->_get_datatables_query_simple();
        $query = $this->db->get();
        return $query->num_rows();
    }

    public function count_all_simple()
    {
        $this->db->from($this->table);
        return $this->db->count_all_results();
    }

    private function _get_datatables_query_simple()
    {
        // Query sederhana tanpa JOIN
        $this->db->select('tender.*');
        $this->db->from($this->table);

        // Search functionality
        $i = 0;
        foreach ($this->column_search_simple as $item) {
            if ($_POST['search']['value']) {
                if ($i === 0) {
                    $this->db->group_start();
                    $this->db->like($item, $_POST['search']['value']);
                } else {
                    $this->db->or_like($item, $_POST['search']['value']);
                }

                if (count($this->column_search_simple) - 1 == $i) {
                    $this->db->group_end();
                }
            }
            $i++;
        }

        // Order functionality
        if (isset($_POST['order'])) {
            $this->db->order_by($this->column_order_simple[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
        } else {
            $this->db->order_by('tender.created_at', 'DESC');
        }
    }

    // Kolom untuk DataTables Admin
    var $column_order_admin = array(
        'tender.id_tender',        // No (0)
        'tender.tender_number',    // Tender (1)
        'pr_non.pr_number',        // PR Number (2)
        'tender.jenis_pengadaan',  // Kategori (3)
        'tender.estimated_budget', // Budget (4)
        'tender.submission_deadline', // Deadline (5)
        'tender.id_tender',        // Penawaran (6) - not sortable
        'tender.status',           // Status (7)
        'tender.created_at',       // Dibuat (8)
        'tender.id_tender'         // Aksi (9) - not sortable
    );

    var $column_search_admin = array(
        'tender.tender_number',
        'tender.title',
        'pr_non.pr_number',
        'tender.jenis_pengadaan',
        'tender.status'
    );

    /**
     * Get datatables for admin (show all tenders) - WORKING VERSION
     */
    public function get_datatables_admin()
    {
        try {
            $this->_get_datatables_query_admin();
            if ($_POST['length'] != -1) {
                $this->db->limit($_POST['length'], $_POST['start']);
            }
            $query = $this->db->get();
            
            // Check for database errors
            if ($this->db->error()['code'] != 0) {
                $error = $this->db->error();
                log_message('error', 'Database error in get_datatables_admin: ' . $error['message']);
                throw new Exception('Database error: ' . $error['message']);
            }
            
            $result = $query->result();
            log_message('debug', 'get_datatables_admin query: ' . $this->db->last_query());
            return $result;
        } catch (Exception $e) {
            // Fallback ke query simple jika error
            log_message('error', 'get_datatables_admin error: ' . $e->getMessage());
            log_message('error', 'Falling back to simple query');
            return $this->get_datatables_admin_simple();
        }
    }

    /**
     * Count filtered records for admin datatables
     */
    public function count_filtered_admin()
    {
        try {
            $this->_get_datatables_query_admin();
            $query = $this->db->get();
            return $query->num_rows();
        } catch (Exception $e) {
            return $this->count_filtered_admin_simple();
        }
    }

    /**
     * Count all records for admin datatables
     */
    public function count_all_admin()
    {
        $this->db->from($this->table);
        return $this->db->count_all_results();
    }

    /**
     * Private method untuk build query admin datatables
     */
    private function _get_datatables_query_admin()
    {
        // Select dengan JOIN yang aman - hanya gunakan tabel yang pasti ada
        $this->db->select("
            tender.id_tender,
            tender.tender_number,
            tender.title,
            tender.jenis_pengadaan,
            tender.estimated_budget,
            tender.submission_deadline,
            COALESCE(tender.status, 'draft') as status,
            tender.created_at,
            tender.created_by,
            tender.updated_at,
            tender.id_pengajuan_pembelian_non_investasi,
            tender.id_pengajuan_pembelian_investasi,
            tender.source_type,
            tender.is_public,
            pr_non.pr_number,
            pr_non.document_date as pr_date,
            pr_non.total_pengajuan,
            user.nama as created_by_name
        ");

        $this->db->from($this->table);

        // JOIN hanya dengan tabel yang sudah terbukti ada
        $this->db->join(
            'pengajuan_pembelian_non_investasi pr_non',
            'pr_non.id_pengajuan_pembelian_non_investasi = tender.id_pengajuan_pembelian_non_investasi',
            'left'
        );

        $this->db->join(
            'user',
            'user.user_id = tender.created_by',
            'left'
        );

        // Apply filters dari POST data
        $this->_apply_admin_filters();

        // Search functionality
        $i = 0;
        foreach ($this->column_search_admin as $item) {
            if (!empty($_POST['search']['value'])) {
                if ($i === 0) {
                    $this->db->group_start();
                    $this->db->like($item, $_POST['search']['value']);
                } else {
                    $this->db->or_like($item, $_POST['search']['value']);
                }

                if (count($this->column_search_admin) - 1 == $i) {
                    $this->db->group_end();
                }
            }
            $i++;
        }

        // Order functionality
        if (isset($_POST['order'])) {
            $order_column = $_POST['order']['0']['column'];
            $order_direction = $_POST['order']['0']['dir'];

            if (isset($this->column_order_admin[$order_column])) {
                $this->db->order_by($this->column_order_admin[$order_column], $order_direction);
            }
        } else {
            // Default order
            $this->db->order_by('tender.created_at', 'DESC');
        }
    }

    /**
     * Apply filters untuk admin datatables
     */
    private function _apply_admin_filters()
    {
        // Filter by Status
        if (!empty($_POST['filter_status'])) {
            $this->db->where('tender.status', $_POST['filter_status']);
        }

        // Filter by Category/Jenis Pengadaan
        if (!empty($_POST['filter_category'])) {
            $this->db->where('tender.jenis_pengadaan', $_POST['filter_category']);
        }

        // Filter by Date Range
        if (!empty($_POST['filter_date_from'])) {
            $this->db->where('DATE(tender.created_at) >=', $_POST['filter_date_from']);
        }

        if (!empty($_POST['filter_date_to'])) {
            $this->db->where('DATE(tender.created_at) <=', $_POST['filter_date_to']);
        }
    }

    /**
     * FALLBACK - Method admin simple jika query kompleks gagal
     */
    public function get_datatables_admin_simple()
    {
        try {
            $this->_get_datatables_query_admin_simple();
            if ($_POST['length'] != -1) {
                $this->db->limit($_POST['length'], $_POST['start']);
            }
            $query = $this->db->get();
            
            // Check for database errors
            if ($this->db->error()['code'] != 0) {
                $error = $this->db->error();
                log_message('error', 'Database error in get_datatables_admin_simple: ' . $error['message']);
                return array(); // Return empty array on error
            }
            
            $result = $query->result();
            log_message('debug', 'get_datatables_admin_simple query: ' . $this->db->last_query());
            return $result;
        } catch (Exception $e) {
            log_message('error', 'get_datatables_admin_simple error: ' . $e->getMessage());
            return array(); // Return empty array on error
        }
    }

    public function count_filtered_admin_simple()
    {
        $this->_get_datatables_query_admin_simple();
        $query = $this->db->get();
        return $query->num_rows();
    }

    private function _get_datatables_query_admin_simple()
    {
        // Query tanpa JOIN - hanya tabel tender
        // Add fallback values for fields that might be null
        $this->db->select("
            tender.id_tender,
            tender.tender_number,
            tender.title,
            tender.jenis_pengadaan,
            tender.estimated_budget,
            tender.submission_deadline,
            COALESCE(tender.status, 'draft') as status,
            tender.created_at,
            tender.created_by,
            tender.updated_at,
            tender.id_pengajuan_pembelian_non_investasi,
            tender.id_pengajuan_pembelian_investasi,
            tender.source_type,
            tender.is_public,
            '' as pr_number,
            tender.created_at as pr_date,
            0 as total_pengajuan,
            'System' as created_by_name
        ");
        $this->db->from($this->table);

        // Apply filters
        $this->_apply_admin_filters_simple();

        // Search functionality - hanya pada kolom tender
        if (!empty($_POST['search']['value'])) {
            $search = $_POST['search']['value'];
            $this->db->group_start();
            $this->db->like('tender.tender_number', $search);
            $this->db->or_like('tender.title', $search);
            $this->db->or_like('tender.jenis_pengadaan', $search);
            $this->db->or_like('tender.status', $search);
            $this->db->group_end();
        }

        // Order functionality
        if (isset($_POST['order'])) {
            $order_column = $_POST['order']['0']['column'];
            $order_direction = $_POST['order']['0']['dir'];

            $simple_columns = array(
                0 => 'tender.id_tender',
                1 => 'tender.tender_number',
                2 => 'tender.title',
                3 => 'tender.jenis_pengadaan',
                4 => 'tender.estimated_budget',
                5 => 'tender.submission_deadline',
                6 => 'tender.status',
                7 => 'tender.created_at'
            );

            if (isset($simple_columns[$order_column])) {
                $this->db->order_by($simple_columns[$order_column], $order_direction);
            }
        } else {
            $this->db->order_by('tender.created_at', 'DESC');
        }
    }

    private function _apply_admin_filters_simple()
    {
        // Filter sederhana tanpa JOIN
        if (!empty($_POST['filter_status'])) {
            $this->db->where('tender.status', $_POST['filter_status']);
        }

        if (!empty($_POST['filter_category'])) {
            $this->db->where('tender.jenis_pengadaan', $_POST['filter_category']);
        }

        if (!empty($_POST['filter_date_from'])) {
            $this->db->where('DATE(tender.created_at) >=', $_POST['filter_date_from']);
        }

        if (!empty($_POST['filter_date_to'])) {
            $this->db->where('DATE(tender.created_at) <=', $_POST['filter_date_to']);
        }
    }

    /**
     * Count quotations for a tender
     */
    public function count_quotations($id_tender)
    {
        // Cek apakah tabel vendor_quotation ada (tanpa 's')
        if ($this->db->table_exists('vendor_quotation')) {
            $this->db->where('id_tender', $id_tender);
            $this->db->where('submission_status', 'submitted');
            $count = $this->db->count_all_results('vendor_quotation');
            
            // Debug logging
            log_message('debug', 'Count quotations for tender ' . $id_tender . ': ' . $count);
            
            return $count;
        }

        // Jika tabel tidak ada, log warning
        log_message('warning', 'Table vendor_quotation does not exist');
        return 0;
    }

    // Kolom untuk DataTables Vendor
    var $column_order_vendor = array(
        'tender.id_tender',
        'tender.tender_number',
        'tender.title',
        'tender.jenis_pengadaan',
        'tender.estimated_budget',
        'tender.submission_deadline',
        'vq.submission_status',
        'tender.publish_date'
    );

    var $column_search_vendor = array(
        'tender.tender_number',
        'tender.title',
        'tender.jenis_pengadaan'
    );

    /**
     * Get datatables untuk vendor - REAL DATABASE
     */
    public function get_datatables_vendor($business_category, $id_vendor = null)
    {
        // Build query step by step
        $this->db->select('t.*');
        $this->db->from('tender t');

        // Filter by business category
        if ($business_category) {
            $categories = explode(',', $business_category);
            $this->db->group_start();
            foreach ($categories as $category) {
                $this->db->or_where('t.jenis_pengadaan', trim($category));
            }
            $this->db->group_end();
        }

        // Filter by status
        $this->db->where_in('t.status', ['published', 'submission_open']);

        // Apply search if exists
        if (isset($_POST['search']['value']) && !empty($_POST['search']['value'])) {
            $search_value = $_POST['search']['value'];
            $this->db->group_start();
            $this->db->like('t.tender_number', $search_value);
            $this->db->or_like('t.title', $search_value);
            $this->db->or_like('t.jenis_pengadaan', $search_value);
            $this->db->group_end();
        }

        // Apply filters from POST
        if (!empty($_POST['filter_category'])) {
            $this->db->where('t.jenis_pengadaan', $_POST['filter_category']);
        }

        // Order by
        if (isset($_POST['order'])) {
            $columns = ['t.tender_number', '', 't.title', 't.jenis_pengadaan', 't.estimated_budget', 't.submission_deadline', '', 't.created_at'];
            $column_index = $_POST['order'][0]['column'];
            $direction = $_POST['order'][0]['dir'];

            if (isset($columns[$column_index]) && !empty($columns[$column_index])) {
                $this->db->order_by($columns[$column_index], $direction);
            }
        } else {
            $this->db->order_by('t.submission_deadline', 'ASC');
            $this->db->order_by('t.created_at', 'DESC');
        }

        // Apply limit for pagination
        if (isset($_POST['length']) && $_POST['length'] != -1) {
            $this->db->limit($_POST['length'], $_POST['start']);
        }

        return $this->db->get()->result();
    }

    public function count_filtered_vendor($business_category, $id_vendor = null)
    {
        $this->db->from('tender t');

        // Filter by business category
        if ($business_category) {
            $categories = explode(',', $business_category);
            $this->db->group_start();
            foreach ($categories as $category) {
                $this->db->or_where('t.jenis_pengadaan', trim($category));
            }
            $this->db->group_end();
        }

        // Filter by status
        $this->db->where_in('t.status', ['published', 'submission_open']);

        // Apply search if exists
        if (isset($_POST['search']['value']) && !empty($_POST['search']['value'])) {
            $search_value = $_POST['search']['value'];
            $this->db->group_start();
            $this->db->like('t.tender_number', $search_value);
            $this->db->or_like('t.title', $search_value);
            $this->db->or_like('t.jenis_pengadaan', $search_value);
            $this->db->group_end();
        }

        // Apply filters from POST
        if (!empty($_POST['filter_category'])) {
            $this->db->where('t.jenis_pengadaan', $_POST['filter_category']);
        }

        return $this->db->count_all_results();
    }


    public function count_all_vendor($business_category)
    {
        $this->db->from('tender t');

        // Filter by business category
        if ($business_category) {
            $categories = explode(',', $business_category);
            $this->db->group_start();
            foreach ($categories as $category) {
                $this->db->or_where('t.jenis_pengadaan', trim($category));
            }
            $this->db->group_end();
        }

        // Filter by status
        $this->db->where_in('t.status', ['published', 'submission_open']);

        return $this->db->count_all_results();
    }

    /**
     * DataTables query untuk vendor - REAL DATABASE
     */
    private function _get_datatables_query_vendor($vendor_business_category, $vendor_id = null)
    {
        $this->_get_datatables_basic_vendor($vendor_business_category, $vendor_id);

        // Search functionality
        $i = 0;
        if (isset($_POST['search']['value']) && $_POST['search']['value'] != '') {
            foreach ($this->column_search_vendor as $item) {
                if ($i === 0) {
                    $this->db->group_start();
                    $this->db->like($item, $_POST['search']['value']);
                } else {
                    $this->db->or_like($item, $_POST['search']['value']);
                }

                if (count($this->column_search_vendor) - 1 == $i) {
                    $this->db->group_end();
                }
                $i++;
            }
        }

        // Order functionality
        if (isset($_POST['order'])) {
            $this->db->order_by($this->column_order_vendor[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
        } else {
            $this->db->order_by('tender.submission_deadline', 'ASC');
        }
    }


    /**
     * Basic query untuk vendor tender - REAL DATABASE
     */
    private function _get_datatables_basic_vendor($vendor_business_category, $vendor_id = null)
    {
        // Main query dengan LEFT JOIN ke vendor_quotation
        $this->db->select('tender.*, 
                           pr.pr_number, 
                           pr.document_date,
                           COALESCE(vq.submission_status, "not_submitted") as quotation_status,
                           vq.id_quotation,
                           vq.total_price as quotation_price,
                           vq.submitted_at as quotation_submitted_at,
                           vq.is_winner');

        $this->db->from('tender');

        // JOIN dengan PR Non Investasi
        $this->db->join(
            'pengajuan_pembelian_non_investasi pr',
            'pr.id_pengajuan_pembelian_non_investasi = tender.id_pengajuan_pembelian_non_investasi',
            'left'
        );

        // LEFT JOIN dengan vendor_quotation untuk status
        if ($vendor_id) {
            $this->db->join(
                'vendor_quotation vq',
                'vq.id_tender = tender.id_tender AND vq.id_vendor = ' . (int)$vendor_id,
                'left'
            );
        }

        // Filter: hanya tender yang published/open
        $this->db->where_in('tender.status', array('published', 'submission_open'));

        // Filter: deadline belum lewat
        $this->db->where('tender.submission_deadline >', date('Y-m-d H:i:s'));

        // Filter: sesuai business category vendor
        if ($vendor_business_category) {
            $categories = explode(',', $vendor_business_category);
            $this->db->group_start();
            foreach ($categories as $category) {
                $this->db->or_where('tender.jenis_pengadaan', trim($category));
            }
            $this->db->group_end();
        }

        // Filter tambahan dari POST (untuk filter UI)
        if (isset($_POST['filter_category']) && $_POST['filter_category'] != '') {
            $this->db->where('tender.jenis_pengadaan', $_POST['filter_category']);
        }

        if (isset($_POST['filter_deadline']) && $_POST['filter_deadline'] != '') {
            $deadline_filter = $_POST['filter_deadline'];

            switch ($deadline_filter) {
                case 'urgent':
                    // Kurang dari 1 hari
                    $this->db->where('tender.submission_deadline <=', date('Y-m-d H:i:s', strtotime('+1 day')));
                    break;
                case 'soon':
                    // 1-3 hari
                    $this->db->where('tender.submission_deadline >', date('Y-m-d H:i:s', strtotime('+1 day')));
                    $this->db->where('tender.submission_deadline <=', date('Y-m-d H:i:s', strtotime('+3 days')));
                    break;
                case 'normal':
                    // Lebih dari 3 hari
                    $this->db->where('tender.submission_deadline >', date('Y-m-d H:i:s', strtotime('+3 days')));
                    break;
            }
        }

        if (isset($_POST['filter_status']) && $_POST['filter_status'] != '') {
            $status_filter = $_POST['filter_status'];

            switch ($status_filter) {
                case 'not_submitted':
                    if ($vendor_id) {
                        $this->db->where('(vq.submission_status IS NULL OR vq.submission_status = "draft")');
                    }
                    break;
                case 'submitted':
                    if ($vendor_id) {
                        $this->db->where('vq.submission_status', 'submitted');
                    }
                    break;
                case 'winner':
                    if ($vendor_id) {
                        $this->db->where('vq.is_winner', 1);
                    }
                    break;
            }
        }
    }


    /**
     * Get categories untuk vendor - REAL DATABASE (FIXED)
     */
    public function get_categories_for_vendor($vendor_business_category)
    {
        $categories = array();

        if ($vendor_business_category) {
            $vendor_categories = explode(',', $vendor_business_category);

            // Get available categories dari database - PERBAIKAN QUERY
            $this->db->select('jenis_pengadaan'); // HAPUS DISTINCT dari sini
            $this->db->from('tender');
            $this->db->where_in('status', array('published', 'submission_open'));
            $this->db->where('submission_deadline >', date('Y-m-d H:i:s'));
            $this->db->group_by('jenis_pengadaan'); // GUNAKAN GROUP BY sebagai gantinya
            $available_in_db = $this->db->get()->result();

            $db_categories = array();
            foreach ($available_in_db as $item) {
                $db_categories[] = $item->jenis_pengadaan;
            }

            foreach ($vendor_categories as $category) {
                $category = trim($category);

                // Hanya tampilkan kategori yang ada tender-nya di database
                if (in_array($category, $db_categories)) {
                    switch ($category) {
                        case 'barang':
                            $categories[] = array('value' => 'barang', 'label' => 'Pengadaan Barang');
                            break;
                        case 'jasa_konsultasi':
                            $categories[] = array('value' => 'jasa_konsultasi', 'label' => 'Jasa Konsultasi');
                            break;
                        case 'jasa_kontruksi':
                            $categories[] = array('value' => 'jasa_kontruksi', 'label' => 'Jasa Konstruksi');
                            break;
                        default:
                            // Untuk kategori lain yang mungkin ada di database
                            $categories[] = array(
                                'value' => $category,
                                'label' => ucfirst(str_replace('_', ' ', $category))
                            );
                            break;
                    }
                }
            }
        }

        return $categories;
    }
    public function get_tender_detail_for_vendor($id_tender, $vendor_id)
    {
        // Enhanced query with comprehensive PR data for both investment and non-investment
        $this->db->select('tender.*, 
                           COALESCE(pr_non.pr_number, pr_inv.pr_number) as pr_number,
                           COALESCE(pr_non.document_date, NULL) as document_date,
                           COALESCE(pr_non.jenis_pengadaan, pr_inv.jenis_pengadaan, tender.jenis_pengadaan) as pr_jenis_pengadaan,
                           COALESCE(pr_non.total_pengajuan, pr_inv.total_pengajuan, pr_inv.nilai_investasi, tender.estimated_budget) as total_pengajuan,
                           pr_non.order_text,
                           COALESCE(pr_non.delivery_date, NULL) as delivery_date,
                           pr_non.recepient,
                           pr_non.no_order,
                           pr_non.location,
                           pr_non.requisitioner,
                           pr_non.pemohon,
                           pr_non.jabatan_pemohon,
                           pr_non.penyetuju,
                           pr_non.jabatan_penyetuju,
                           pr_non.address,
                           
                           pr_inv.perusahaan as inv_perusahaan,
                           pr_inv.direktur as inv_direktur,
                           pr_inv.investasi as inv_investasi,
                           pr_inv.wilayah_operasi as inv_wilayah_operasi,
                           pr_inv.unit_bisnis as inv_unit_bisnis,
                           pr_inv.justifikasi as inv_justifikasi,
                           pr_inv.nama_pekerjaan_konsultasi as inv_nama_pekerjaan,
                           pr_inv.lokasi_konsultasi as inv_lokasi,
                           pr_inv.lingkup_pekerjaan_konsultasi as inv_lingkup_pekerjaan,
                           pr_inv.durasi_konsultasi as inv_durasi,
                           pr_inv.satuan_durasi_konsultasi as inv_satuan_durasi,
                           pr_inv.justifikasi_kebutuhan_konsultasi as inv_justifikasi_kebutuhan,
                           pr_inv.waktu_pengerjaan as inv_waktu_pengerjaan,
                           
                           pr_inv.nama_pekerjaan_konstruksi,
                           pr_inv.lokasi_konstruksi,
                           pr_inv.lingkup_pekerjaan_konstruksi,
                           pr_inv.estimasi_biaya_konstruksi,
                           pr_inv.durasi_konstruksi,
                           pr_inv.satuan_durasi_konstruksi,
                           pr_inv.justifikasi_kebutuhan_konstruksi,
                           pr_inv.dokumen_pendukung_konstruksi,
                           pr_inv.dokumen_tor_konstruksi,
                           pr_inv.dokumen_tor_konstruksi_signed,
                           pr_inv.construction_tor_signature_date,
                           
                           pr_inv.dokumen_pendukung_konsultasi,
                           pr_inv.dokumen_kak_konsultasi,
                           
                           user.nama as created_by_name,
                           vq.submission_status as quotation_status,
                           vq.id_quotation,
                           vq.total_price as quotation_price,
                           vq.submitted_at as quotation_submitted_at,
                           vq.is_winner');

        $this->db->from('tender');
        
        // Join PR Non-Investasi
        $this->db->join(
            'pengajuan_pembelian_non_investasi pr_non',
            'pr_non.id_pengajuan_pembelian_non_investasi = tender.id_pengajuan_pembelian_non_investasi',
            'left'
        );
        
        // Join PR Investasi 
        $this->db->join(
            'pengajuan_pembelian_investasi pr_inv',
            'pr_inv.id_pengajuan_pembelian_investasi = tender.id_pengajuan_pembelian_investasi',
            'left'
        );
        
        $this->db->join('user', 'user.user_id = tender.created_by', 'left');
        $this->db->join(
            'vendor_quotation vq',
            'vq.id_tender = tender.id_tender AND vq.id_vendor = ' . (int)$vendor_id,
            'left'
        );

        $this->db->where('tender.id_tender', $id_tender);
        $this->db->where_in('tender.status', array('published', 'submission_open'));

        $tender = $this->db->get()->row();
        
        
        if ($tender) {
            // Use the same logic as admin controller - check for actual PR IDs, not source_type
            if (!empty($tender->id_pengajuan_pembelian_non_investasi)) {
                // For tender from PR Non-Investasi directly
                $tender->pr_items = $this->get_pr_non_investasi_items($tender->id_pengajuan_pembelian_non_investasi);
                $tender->pr_rekanan = $this->get_pr_rekanan($tender->id_pengajuan_pembelian_non_investasi);
            } elseif (!empty($tender->id_pengajuan_pembelian_investasi)) {
                // For tender from PR Investasi - get PR Keekonomian data first
                $pr_keekonomian = $this->get_pr_keekonomian_by_investasi_id($tender->id_pengajuan_pembelian_investasi);
                
                if ($pr_keekonomian) {
                    $tender->pr_keekonomian = $pr_keekonomian;
                    // Get items from PR Keekonomian
                    $tender->pr_items = $this->get_pr_non_investasi_items($pr_keekonomian->id_pengajuan_pembelian_non_investasi);
                    // Get rekanan if available
                    $tender->pr_rekanan = $this->get_pr_rekanan($pr_keekonomian->id_pengajuan_pembelian_non_investasi);
                }
                
                // Get keekonomian data
                $tender->keekonomian_data = $this->get_keekonomian_by_investasi_id($tender->id_pengajuan_pembelian_investasi);
            }
            
            // Get tender documents, quotations, and stats
            $tender->tender_documents = $this->get_tender_documents($id_tender);
            $tender->quotations = $this->get_tender_quotations($id_tender);
            $tender->total_participants = $this->get_tender_participant_count($id_tender);
            $tender->total_submissions = $this->get_tender_submission_count($id_tender);
        }

        return $tender;
    }

    /**
     * Check vendor access - REAL DATABASE
     */
    public function check_vendor_tender_access($id_tender, $vendor_business_category)
    {
        $this->db->select('jenis_pengadaan, status, submission_deadline');
        $this->db->where('id_tender', $id_tender);
        $this->db->where_in('status', array('published', 'submission_open'));
        $tender = $this->db->get('tender')->row();

        if (!$tender) {
            return array('status' => false, 'message' => 'Tender tidak ditemukan atau tidak aktif');
        }

        // Check kategori bisnis
        $vendor_categories = explode(',', $vendor_business_category);
        if (!in_array($tender->jenis_pengadaan, $vendor_categories)) {
            return array('status' => false, 'message' => 'Tender tidak sesuai dengan kategori bisnis Anda');
        }

        // Check deadline
        if (strtotime($tender->submission_deadline) <= time()) {
            return array('status' => false, 'message' => 'Batas waktu submission telah berakhir');
        }

        return array('status' => true, 'message' => 'Akses diizinkan');
    }



    // /**
    //  * Check if vendor can access this tender
    //  */
    // public function check_vendor_tender_access($id_tender, $vendor_business_category)
    // {
    //     $this->db->select('jenis_pengadaan, status, submission_deadline');
    //     $this->db->where('id_tender', $id_tender);
    //     $this->db->where_in('status', array('published', 'submission_open'));
    //     $tender = $this->db->get('tender')->row();

    //     if (!$tender) {
    //         return array('status' => false, 'message' => 'Tender tidak ditemukan atau tidak aktif');
    //     }

    //     // Check kategori bisnis
    //     $vendor_categories = explode(',', $vendor_business_category);
    //     if (!in_array($tender->jenis_pengadaan, $vendor_categories)) {
    //         return array('status' => false, 'message' => 'Tender tidak sesuai dengan kategori bisnis Anda');
    //     }

    //     // Check deadline
    //     if (strtotime($tender->submission_deadline) <= time()) {
    //         return array('status' => false, 'message' => 'Batas waktu submission telah berakhir');
    //     }

    //     return array('status' => true, 'message' => 'Akses diizinkan');
    // }

    /**
     * Get vendor statistics - REAL DATABASE
     */
    public function get_vendor_tender_stats($vendor_id)
    {
        $vendor = $this->db->get_where('vendor', array('id_vendor' => $vendor_id))->row();

        if (!$vendor) {
            return array(
                'available_tenders' => 0,
                'submitted_quotations' => 0,
                'draft_quotations' => 0,
                'won_tenders' => 0
            );
        }

        $stats = array();

        // Available tenders untuk vendor
        $categories = explode(',', $vendor->business_category);
        $this->db->select('COUNT(*) as count');
        $this->db->from('tender');
        $this->db->where_in('status', array('published', 'submission_open'));
        $this->db->where('submission_deadline >', date('Y-m-d H:i:s'));

        if (!empty($categories)) {
            $this->db->group_start();
            foreach ($categories as $category) {
                $this->db->or_where('jenis_pengadaan', trim($category));
            }
            $this->db->group_end();
        }

        $available = $this->db->get()->row();
        $stats['available_tenders'] = $available ? $available->count : 0;

        // Submitted quotations
        $this->db->select('COUNT(*) as count');
        $this->db->from('vendor_quotation');
        $this->db->where('id_vendor', $vendor_id);
        $this->db->where('submission_status', 'submitted');
        $submitted = $this->db->get()->row();
        $stats['submitted_quotations'] = $submitted ? $submitted->count : 0;

        // Draft quotations
        $this->db->select('COUNT(*) as count');
        $this->db->from('vendor_quotation');
        $this->db->where('id_vendor', $vendor_id);
        $this->db->where('submission_status', 'draft');
        $draft = $this->db->get()->row();
        $stats['draft_quotations'] = $draft ? $draft->count : 0;

        // Won tenders
        $this->db->select('COUNT(*) as count');
        $this->db->from('vendor_quotation');
        $this->db->where('id_vendor', $vendor_id);
        $this->db->where('is_winner', 1);
        $won = $this->db->get()->row();
        $stats['won_tenders'] = $won ? $won->count : 0;

        return $stats;
    }

    public function safe_insert($data)
    {
        $max_retries = 3;
        $retry_count = 0;

        while ($retry_count < $max_retries) {
            try {
                // Jika tender_number tidak ada, generate
                if (!isset($data['tender_number']) || empty($data['tender_number'])) {
                    $data['tender_number'] = $this->generate_tender_number();
                }

                // Cek duplicate sebelum insert
                $this->db->select('id_tender');
                $this->db->from($this->table);
                $this->db->where('tender_number', $data['tender_number']);
                $existing = $this->db->get()->row();

                if ($existing) {
                    if ($retry_count < $max_retries - 1) {
                        // Generate nomor baru dan retry
                        $data['tender_number'] = $this->generate_tender_number();
                        $retry_count++;
                        continue;
                    } else {
                        throw new Exception('Gagal membuat tender number yang unik setelah beberapa percobaan');
                    }
                }

                // Insert data
                $this->db->insert($this->table, $data);
                $insert_id = $this->db->insert_id();

                log_message('debug', 'Tender insert result: insert_id=' . $insert_id . ', tender_number=' . $data['tender_number']);

                if (!$insert_id) {
                    $db_error = $this->db->error();
                    $last_query = $this->db->last_query();
                    log_message('error', 'Tender insert failed: ' . print_r($db_error, true));
                    log_message('error', 'Last query: ' . $last_query);
                    
                    // More detailed error message
                    $error_msg = 'Gagal insert data tender';
                    if (!empty($db_error['message'])) {
                        $error_msg .= ': ' . $db_error['message'];
                    } else {
                        $error_msg .= ': Auto-increment mungkin bermasalah atau constraint violation';
                    }
                    
                    throw new Exception($error_msg);
                }

                // Additional validation - check if tender was actually created
                $this->db->select('id_tender');
                $this->db->from($this->table);
                $this->db->where('id_tender', $insert_id);
                $verify_result = $this->db->get();
                
                if ($verify_result->num_rows() === 0) {
                    log_message('error', 'Tender insert verification failed: ID ' . $insert_id . ' not found in database');
                    throw new Exception('Tender berhasil di-insert tapi tidak ditemukan di database');
                }

                log_message('debug', 'Tender insert successful and verified: ID=' . $insert_id);
                return $insert_id;
            } catch (Exception $e) {
                log_message('error', 'Safe insert error (attempt ' . ($retry_count + 1) . '): ' . $e->getMessage());

                if ($retry_count >= $max_retries - 1) {
                    throw $e;
                }

                $retry_count++;
                usleep(100000); // Wait 0.1 second
            }
        }
    }

    public function get_datatables_vendor_with_quotation($business_category, $id_vendor)
    {
        $this->_get_datatables_query_vendor_with_quotation($business_category, $id_vendor);
        if ($_POST['length'] != -1) {
            $this->db->limit($_POST['length'], $_POST['start']);
        }
        $query = $this->db->get();
        return $query->result();
    }

    public function count_filtered_vendor_with_quotation($business_category, $id_vendor)
    {
        $this->_get_datatables_query_vendor_with_quotation($business_category, $id_vendor);
        $query = $this->db->get();
        return $query->num_rows();
    }

    private function _get_datatables_query_vendor_with_quotation($business_category, $id_vendor)
    {
        // Select fields including quotation status - FIXED SQL SYNTAX
        $this->db->select('t.*, 
                          vq.id_quotation,
                          vq.submission_status as quotation_status,
                          vq.total_price as quotation_price,
                          vq.is_winner,
                          (CASE 
                            WHEN vq.is_winner = 1 THEN "winner"
                            WHEN vq.submission_status = "submitted" THEN "submitted"
                            WHEN vq.submission_status = "draft" THEN "draft"
                            ELSE NULL 
                          END) as quotation_display_status', false); // false = don't escape

        $this->db->from($this->table . ' t');

        // Left join dengan vendor_quotation untuk status quotation
        $this->db->join('vendor_quotation vq', 't.id_tender = vq.id_tender AND vq.id_vendor = ' . $this->db->escape($id_vendor), 'left');

        // Filter untuk vendor yang sesuai kategori
        $this->_apply_vendor_category_filter($business_category);

        // Filter hanya tender yang published/open
        $this->db->where_in('t.status', ['published', 'submission_open']);

        // Apply search and filters
        $this->_apply_search_filters();

        // Apply additional filters from POST
        $this->_apply_post_filters();
    }

    private function _apply_vendor_category_filter($business_category)
    {
        if ($business_category) {
            $categories = explode(',', $business_category);
            $this->db->group_start();
            foreach ($categories as $category) {
                $this->db->or_where('t.jenis_pengadaan', trim($category));
            }
            $this->db->group_end();
        }
    }

    private function _apply_search_filters()
    {
        // Search columns
        $column_search = array('t.tender_number', 't.title', 't.jenis_pengadaan');

        $i = 0;
        foreach ($column_search as $item) {
            if ($_POST['search']['value']) {
                if ($i === 0) {
                    $this->db->group_start();
                    $this->db->like($item, $_POST['search']['value']);
                } else {
                    $this->db->or_like($item, $_POST['search']['value']);
                }

                if (count($column_search) - 1 == $i) {
                    $this->db->group_end();
                }
            }
            $i++;
        }
    }
    private function _apply_post_filters()
    {
        // Filter by category
        if (!empty($_POST['filter_category'])) {
            $this->db->where('t.jenis_pengadaan', $_POST['filter_category']);
        }

        // Filter by deadline
        if (!empty($_POST['filter_deadline'])) {
            switch ($_POST['filter_deadline']) {
                case 'today':
                    $this->db->where('DATE(t.submission_deadline)', date('Y-m-d'));
                    break;
                case 'this_week':
                    $this->db->where('t.submission_deadline >=', date('Y-m-d'));
                    $this->db->where('t.submission_deadline <=', date('Y-m-d', strtotime('+7 days')));
                    break;
                case 'expired':
                    $this->db->where('t.submission_deadline <', date('Y-m-d H:i:s'));
                    break;
            }
        }

        // Filter by quotation status
        if (!empty($_POST['filter_status'])) {
            switch ($_POST['filter_status']) {
                case 'not_submitted':
                    $this->db->where('vq.id_quotation IS NULL');
                    break;
                case 'draft':
                    $this->db->where('vq.submission_status', 'draft');
                    break;
                case 'submitted':
                    $this->db->where('vq.submission_status', 'submitted');
                    $this->db->where('vq.is_winner', 0);
                    break;
                case 'winner':
                    $this->db->where('vq.is_winner', 1);
                    break;
            }
        }

        // Order by
        $column_order = array('t.tender_number', null, 't.title', 't.jenis_pengadaan', 't.estimated_budget', 't.submission_deadline', 'vq.submission_status', 't.created_at');
        if (isset($_POST['order'])) {
            $this->db->order_by($column_order[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
        } else {
            $this->db->order_by('t.submission_deadline', 'ASC');
            $this->db->order_by('t.created_at', 'DESC');
        }
    }


    /**
     * Get PR Non-Investasi items by PR ID
     */
    public function get_pr_non_investasi_items($id_pengajuan_pembelian_non_investasi)
    {
        $this->db->select('*');
        $this->db->from('pengajuan_pembelian_non_investasi_item');
        $this->db->where('id_pengajuan_pembelian_non_investasi', $id_pengajuan_pembelian_non_investasi);
        $this->db->order_by('id_pengajuan_pembelian_non_investasi_item', 'ASC');

        return $this->db->get()->result();
    }

    /**
     * Get PR Keekonomian (PR Non-Investasi) yang terkait dengan PR Investasi
     */
    public function get_pr_keekonomian_by_investasi_id($id_pengajuan_pembelian_investasi)
    {
        $this->db->select('*');
        $this->db->from('pengajuan_pembelian_non_investasi');
        $this->db->where('id_pengajuan_pembelian_investasi', $id_pengajuan_pembelian_investasi);

        return $this->db->get()->row();
    }

    /**
     * Get rekanan dari PR Non-Investasi
     */
    public function get_pr_rekanan($id_pengajuan_pembelian_non_investasi)
    {
        $this->db->select('*');
        $this->db->from('pengajuan_pembelian_non_investasi_rekan');
        $this->db->where('id_pengajuan_pembelian_non_investasi', $id_pengajuan_pembelian_non_investasi);

        return $this->db->get()->result();
    }

    /**
     * Get tender by ID with complete PR info (enhanced version)
     */
    public function get_by_id_enhanced($id_tender)
    {
        $this->db->select('
        tender.*,
        pr_non.pr_number as non_investasi_pr_number,
        pr_non.document_date as non_investasi_document_date,
        pr_non.jenis_pengadaan as non_investasi_jenis_pengadaan,
        pr_non.total_pengajuan as non_investasi_total,
        pr_non.order_text as non_investasi_order_text,
        pr_non.delivery_date as non_investasi_delivery_date,
        pr_inv.pr_number as investasi_pr_number,
        pr_inv.investasi as investasi_name,
        pr_inv.nilai_investasi as investasi_total,
        user.nama as created_by_name
    ');

        $this->db->from($this->table);

        // Join dengan PR Non-Investasi (langsung atau via PR Investasi)
        $this->db->join(
            'pengajuan_pembelian_non_investasi pr_non',
            'pr_non.id_pengajuan_pembelian_non_investasi = tender.id_pengajuan_pembelian_non_investasi',
            'left'
        );

        // Join dengan PR Investasi
        $this->db->join(
            'pengajuan_pembelian_investasi pr_inv',
            'pr_inv.id_pengajuan_pembelian_investasi = tender.id_pengajuan_pembelian_investasi',
            'left'
        );

        $this->db->join('user', 'user.user_id = tender.created_by', 'left');
        $this->db->where('tender.id_tender', $id_tender);

        return $this->db->get()->row();
    }

    /**
     * Debug method untuk check struktur data
     */
    public function debug_pr_items_structure($id_pengajuan_pembelian_non_investasi)
    {
        // Check if table exists
        $table_exists = $this->db->table_exists('pengajuan_pembelian_non_investasi_item');

        if (!$table_exists) {
            return array(
                'error' => 'Table pengajuan_pembelian_non_investasi_item tidak ditemukan',
                'table_exists' => false
            );
        }

        // Get table structure
        $fields = $this->db->list_fields('pengajuan_pembelian_non_investasi_item');

        // Get sample data
        $this->db->limit(5);
        $sample_data = $this->db->get('pengajuan_pembelian_non_investasi_item')->result();

        // Check specific PR items
        $specific_items = $this->get_pr_non_investasi_items($id_pengajuan_pembelian_non_investasi);

        return array(
            'table_exists' => true,
            'fields' => $fields,
            'sample_data' => $sample_data,
            'total_records' => $this->db->count_all('pengajuan_pembelian_non_investasi_item'),
            'specific_pr_items' => $specific_items,
            'specific_pr_count' => count($specific_items)
        );
    }

    /**
     * Check relasi antara PR Investasi dan PR Keekonomian
     */
    public function debug_pr_investasi_keekonomian_relation($id_pengajuan_pembelian_investasi)
    {
        // Check PR Investasi
        $this->db->select('*');
        $this->db->from('pengajuan_pembelian_investasi');
        $this->db->where('id_pengajuan_pembelian_investasi', $id_pengajuan_pembelian_investasi);
        $pr_investasi = $this->db->get()->row();

        // Check PR Keekonomian yang berelasi
        $pr_keekonomian = $this->get_pr_keekonomian_by_investasi_id($id_pengajuan_pembelian_investasi);

        // Check items jika PR Keekonomian ada
        $items = array();
        if ($pr_keekonomian) {
            $items = $this->get_pr_non_investasi_items($pr_keekonomian->id_pengajuan_pembelian_non_investasi);
        }

        return array(
            'pr_investasi' => $pr_investasi,
            'pr_keekonomian' => $pr_keekonomian,
            'pr_keekonomian_exists' => !empty($pr_keekonomian),
            'items' => $items,
            'items_count' => count($items),
            'relation_valid' => !empty($pr_investasi) && !empty($pr_keekonomian)
        );
    }

    public function get_tender_quotations($id_tender)
    {
        $this->db->select('
        vq.*,
        v.company_name as vendor_name,
        v.email as vendor_email,
        v.contact_person,
        v.phone as vendor_phone,
        v.business_license,
        u.nama as vendor_contact_name,
        vq.total_price as quoted_price,
        vq.submitted_at as submission_date,
        vq.submission_status as status
    ');
        $this->db->from('vendor_quotation vq');
        $this->db->join('vendor v', 'v.id_vendor = vq.id_vendor', 'left');
        $this->db->join('user u', 'u.user_id = v.user_id', 'left');
        $this->db->where('vq.id_tender', $id_tender);
        $this->db->where('vq.submission_status', 'submitted'); // Hanya yang sudah disubmit
        $this->db->order_by('vq.total_score', 'DESC');
        $this->db->order_by('vq.submitted_at', 'DESC');

        return $this->db->get()->result();
    }

    /**
     * Get tender documents
     */
    public function get_tender_documents($id_tender)
    {
        $this->db->select('*');
        $this->db->from('tender_documents');
        $this->db->where('id_tender', $id_tender);
        $this->db->order_by('upload_date', 'DESC');

        return $this->db->get()->result();
    }

    public function get_keekonomian_by_investasi_id($id_pengajuan_pembelian_investasi)
    {
        $this->db->select('*');
        $this->db->from('keekonomian');
        $this->db->where('id_pengajuan_pembelian_investasi', $id_pengajuan_pembelian_investasi);

        return $this->db->get()->row();
    }

    /**
     * Count unique participants (vendors) for a tender
     */
    public function get_tender_participant_count($id_tender)
    {
        // Count unique vendors who have created quotations for this tender
        if ($this->db->table_exists('vendor_quotation')) {
            $this->db->select('COUNT(DISTINCT id_vendor) as count');
            $this->db->where('id_tender', $id_tender);
            $result = $this->db->get('vendor_quotation')->row();
            return $result ? $result->count : 0;
        }
        return 0;
    }

    /**
     * Count submitted quotations for a tender
     */
    public function get_tender_submission_count($id_tender)
    {
        // Count quotations that have been submitted (not draft)
        if ($this->db->table_exists('vendor_quotation')) {
            $this->db->where('id_tender', $id_tender);
            $this->db->where('submission_status', 'submitted');
            return $this->db->count_all_results('vendor_quotation');
        }
        return 0;
    }
}

/* End of file M_tender.php */
/* Location: ./application/models/M_tender.php */