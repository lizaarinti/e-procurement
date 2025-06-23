<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_tender extends CI_Model 
{
    var $table = 'tender';
    var $id = 'id_tender';
    
    // Untuk DataTables
    var $column_order = array('tender.id_tender', 'tender.tender_number', 'tender.title', 'tender.jenis_pengadaan', 'tender.status', 'tender.submission_deadline');
    var $column_search = array('tender.tender_number', 'tender.title', 'tender.jenis_pengadaan', 'pr.pr_number');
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
        $this->db->select('tender.*, pr.pr_number, pr.document_date, pr.jenis_pengadaan as pr_jenis_pengadaan, pr.total_pengajuan, pr.order_text, pr.delivery_date, user.nama as created_by_name');
        $this->db->from($this->table);
        $this->db->join('pengajuan_pembelian_non_investasi pr', 'pr.id_pengajuan_pembelian_non_investasi = tender.id_pengajuan_pembelian_non_investasi', 'left');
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
     * Insert new tender
     */
    public function insert($data)
    {
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }

    /**
     * Update tender data
     */
    public function update($id_tender, $data)
    {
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
        
        // Format: SPP/001/MM/YYYY
        $this->db->select('tender_number');
        $this->db->from($this->table);
        $this->db->like('tender_number', "SPP/%/$month/$year");
        $this->db->order_by('tender_number', 'DESC');
        $this->db->limit(1);
        
        $last_tender = $this->db->get()->row();
        
        if ($last_tender) {
            // Extract number dari format SPP/001/MM/YYYY
            $parts = explode('/', $last_tender->tender_number);
            $last_number = intval($parts[1]);
            $new_number = $last_number + 1;
        } else {
            $new_number = 1;
        }
        
        return sprintf("SPP/%03d/%s/%s", $new_number, $month, $year);
    }

    /**
     * Generate tender from approved PR
     */
    public function generate_from_pr($id_pr, $created_by)
    {
        // Get PR data
        $this->db->select('*');
        $this->db->from('pengajuan_pembelian_non_investasi');
        $this->db->where('id_pengajuan_pembelian_non_investasi', $id_pr);
        $pr = $this->db->get()->row();
        
        if (!$pr) {
            return false;
        }
        
        // Check if PR status is approved
        if ($pr->status !== 'disetujui') {
            return false;
        }
        
        // Check if tender already exists for this PR
        $existing_tender = $this->get_by_pr_id($id_pr);
        if ($existing_tender) {
            return $existing_tender->id_tender; // Return existing tender ID
        }
        
        // Create new tender
        $tender_data = array(
            'id_pengajuan_pembelian_non_investasi' => $id_pr,
            'tender_number' => $this->generate_tender_number(),
            'title' => 'Pengadaan ' . ucfirst(str_replace('_', ' ', $pr->jenis_pengadaan)) . ' - ' . $pr->pr_number,
            'description' => $pr->order_text,
            'jenis_pengadaan' => $pr->jenis_pengadaan,
            'estimated_budget' => 0, // Will be updated later if needed
            'status' => 'draft',
            'created_by' => $created_by,
            'created_at' => date('Y-m-d H:i:s')
        );
        
        return $this->insert($tender_data);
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
}

/* End of file M_tender.php */
/* Location: ./application/models/M_tender.php */