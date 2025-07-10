<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_DaftarVendor extends CI_Model
{
    private $table = 'vendor';
    private $column_order = array(null, null, 'registration_status', 'company_name', 'business_category', 'created_at', null, null);
    private $column_search = array('company_name', 'contact_person', 'business_category', 'registration_status', 'email');
    private $order = array('created_at' => 'desc');

    public function __construct()
    {
        parent::__construct();
    }

    private function _get_datatables_query()
    {
        $this->db->from($this->table);

        // Apply status filter if provided
        if (isset($_POST['status']) && !empty($_POST['status'])) {
            $this->db->where('registration_status', $_POST['status']);
        }

        $i = 0;
        foreach ($this->column_search as $item) {
            if (isset($_POST['search']['value']) && $_POST['search']['value']) {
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
            $column_index = $_POST['order']['0']['column'];
            if (isset($this->column_order[$column_index]) && !is_null($this->column_order[$column_index])) {
                $this->db->order_by($this->column_order[$column_index], $_POST['order']['0']['dir']);
            } else {
                // Default order jika column tidak valid
                $order = $this->order;
                $this->db->order_by(key($order), $order[key($order)]);
            }
        } else if (isset($this->order)) {
            $order = $this->order;
            $this->db->order_by(key($order), $order[key($order)]);
        }
    }

    public function get_datatables()
    {
        $this->_get_datatables_query();
        if (isset($_POST['length']) && $_POST['length'] != -1) {
            $start = isset($_POST['start']) ? $_POST['start'] : 0;
            $this->db->limit($_POST['length'], $start);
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

    public function update($id, $data)
    {
        $this->db->where('id_vendor', $id);
        return $this->db->update($this->table, $data);
    }


    /**
     * Get vendor by ID dengan detail lengkap
     */
    public function get_by_id($id_vendor)
    {
        $this->db->select('v.*, u.nama as user_name, u.email as user_email');
        $this->db->from('vendor v');
        $this->db->join('user u', 'u.user_id = v.user_id', 'left');
        $this->db->where('v.id_vendor', $id_vendor);

        return $this->db->get()->row();
    }

    /**
     * Get vendor by user_id
     */
    public function get_by_user_id($user_id)
    {
        $this->db->select('v.*, u.nama as user_name, u.email as user_email');
        $this->db->from('vendor v');
        $this->db->join('user u', 'u.user_id = v.user_id', 'left');
        $this->db->where('v.user_id', $user_id);

        return $this->db->get()->row();
    }

    /**
     * Update vendor data
     */
    public function update_vendor($id_vendor, $data)
    {
        $data['updated_at'] = date('Y-m-d H:i:s');

        $this->db->where('id_vendor', $id_vendor);
        $result = $this->db->update('vendor', $data);

        return $this->db->affected_rows() > 0;
    }

    /**
     * Get vendor statistics
     */
    public function get_vendor_statistics()
    {
        // Total vendors per status
        $this->db->select('registration_status, COUNT(*) as count');
        $this->db->from('vendor');
        $this->db->group_by('registration_status');
        $status_stats = $this->db->get()->result();

        // Total vendors
        $total_vendors = $this->db->count_all('vendor');

        // Vendors registered this month
        $this->db->where('MONTH(created_at)', date('m'));
        $this->db->where('YEAR(created_at)', date('Y'));
        $this->month_vendors = $this->db->count_all_results('vendor');

        // Recent registrations (last 10)
        $this->db->select('v.*, u.nama as user_name');
        $this->db->from('vendor v');
        $this->db->join('user u', 'u.user_id = v.user_id', 'left');
        $this->db->order_by('v.created_at', 'DESC');
        $this->db->limit(10);
        $recent_vendors = $this->db->get()->result();

        return array(
            'status_stats' => $status_stats,
            'total_vendors' => $total_vendors,
            'month_vendors' => $this->month_vendors,
            'recent_vendors' => $recent_vendors
        );
    }

    /**
     * Get vendors by status
     */
    public function get_by_status($status)
    {
        $this->db->select('v.*, u.nama as user_name, u.email as user_email');
        $this->db->from('vendor v');
        $this->db->join('user u', 'u.user_id = v.user_id', 'left');
        $this->db->where('v.registration_status', $status);
        $this->db->order_by('v.created_at', 'DESC');

        return $this->db->get()->result();
    }

    /**
     * Get pending vendors count
     */
    public function get_pending_count()
    {
        $this->db->where('registration_status', 'pending');
        return $this->db->count_all_results('vendor');
    }

    /**
     * Search vendors
     */
    public function search_vendors($keyword)
    {
        $this->db->select('v.*, u.nama as user_name, u.email as user_email');
        $this->db->from('vendor v');
        $this->db->join('user u', 'u.user_id = v.user_id', 'left');

        $this->db->group_start();
        $this->db->like('v.company_name', $keyword);
        $this->db->or_like('v.email', $keyword);
        $this->db->or_like('v.contact_person', $keyword);
        $this->db->or_like('v.business_category', $keyword);
        $this->db->group_end();

        $this->db->order_by('v.created_at', 'DESC');

        return $this->db->get()->result();
    }

    /**
     * Get active vendors untuk dropdown/select
     */
    public function get_active_vendors_dropdown()
    {
        $this->db->select('id_vendor, company_name, business_category');
        $this->db->from('vendor');
        $this->db->where('registration_status', 'active');
        $this->db->order_by('company_name', 'ASC');

        return $this->db->get()->result();
    }

    /**
     * Check if email already exists
     */
    public function email_exists($email, $exclude_id = null)
    {
        $this->db->where('email', $email);

        if ($exclude_id) {
            $this->db->where('id_vendor !=', $exclude_id);
        }

        return $this->db->count_all_results('vendor') > 0;
    }

    /**
     * Get vendors dengan paginasi manual (jika diperlukan)
     */
    public function get_vendors_paginated($limit, $offset, $filters = array())
    {
        $this->db->select('v.*, u.nama as user_name, u.email as user_email');
        $this->db->from('vendor v');
        $this->db->join('user u', 'u.user_id = v.user_id', 'left');

        // Apply filters
        if (!empty($filters['status'])) {
            $this->db->where('v.registration_status', $filters['status']);
        }

        if (!empty($filters['business_category'])) {
            $this->db->like('v.business_category', $filters['business_category']);
        }

        if (!empty($filters['search'])) {
            $this->db->group_start();
            $this->db->like('v.company_name', $filters['search']);
            $this->db->or_like('v.email', $filters['search']);
            $this->db->or_like('v.contact_person', $filters['search']);
            $this->db->group_end();
        }

        $this->db->order_by('v.created_at', 'DESC');
        $this->db->limit($limit, $offset);

        return $this->db->get()->result();
    }

    /**
     * Count vendors dengan filter (untuk paginasi)
     */
    public function count_vendors_filtered($filters = array())
    {
        $this->db->from('vendor v');

        // Apply same filters as get_vendors_paginated
        if (!empty($filters['status'])) {
            $this->db->where('v.registration_status', $filters['status']);
        }

        if (!empty($filters['business_category'])) {
            $this->db->like('v.business_category', $filters['business_category']);
        }

        if (!empty($filters['search'])) {
            $this->db->group_start();
            $this->db->like('v.company_name', $filters['search']);
            $this->db->or_like('v.email', $filters['search']);
            $this->db->or_like('v.contact_person', $filters['search']);
            $this->db->group_end();
        }

        return $this->db->count_all_results();
    }

    /**
     * Bulk approve vendors
     */
    public function bulk_approve($vendor_ids, $approved_by)
    {
        $data = array(
            'registration_status' => 'active',
            'approved_by' => $approved_by,
            'approved_date' => date('Y-m-d H:i:s'),
            'rejection_reason' => null,
            'updated_at' => date('Y-m-d H:i:s')
        );

        $this->db->where_in('id_vendor', $vendor_ids);
        $this->db->where('registration_status', 'pending'); // Only approve pending vendors

        return $this->db->update('vendor', $data);
    }

    /**
     * Bulk reject vendors
     */
    public function bulk_reject($vendor_ids, $rejection_reason, $rejected_by)
    {
        $data = array(
            'registration_status' => 'rejected',
            'approved_by' => $rejected_by,
            'approved_date' => date('Y-m-d H:i:s'),
            'rejection_reason' => $rejection_reason,
            'updated_at' => date('Y-m-d H:i:s')
        );

        $this->db->where_in('id_vendor', $vendor_ids);
        $this->db->where('registration_status', 'pending'); // Only reject pending vendors

        return $this->db->update('vendor', $data);
    }

    /**
     * Export vendors ke CSV/Excel (data preparation)
     */
    public function get_export_data($filters = array())
    {
        $this->db->select('v.id_vendor, v.company_name, v.email, v.contact_person, v.phone, 
                       v.address, v.npwp, v.business_license, v.business_category, 
                       v.registration_status, v.created_at, u.nama as user_name');
        $this->db->from('vendor v');
        $this->db->join('user u', 'u.user_id = v.user_id', 'left');

        // Apply filters (sama seperti method lain)
        if (!empty($filters['status'])) {
            $this->db->where('v.registration_status', $filters['status']);
        }

        if (!empty($filters['business_category'])) {
            $this->db->like('v.business_category', $filters['business_category']);
        }

        if (!empty($filters['date_from'])) {
            $this->db->where('DATE(v.created_at) >=', $filters['date_from']);
        }

        if (!empty($filters['date_to'])) {
            $this->db->where('DATE(v.created_at) <=', $filters['date_to']);
        }

        $this->db->order_by('v.created_at', 'DESC');

        return $this->db->get()->result_array();
    }

    /**
     * Get vendor documents count
     */
    public function get_vendor_documents_count($id_vendor)
    {
        $this->db->where('id_vendor', $id_vendor);
        return $this->db->count_all_results('vendor_documents');
    }

    /**
     * Check vendor completeness (untuk validasi)
     */
    public function check_vendor_completeness($id_vendor)
    {
        $vendor = $this->get_by_id($id_vendor);

        if (!$vendor) {
            return false;
        }

        $required_fields = ['company_name', 'email', 'contact_person', 'phone', 'address', 'business_category'];
        $completeness = 0;
        $total_fields = count($required_fields);

        foreach ($required_fields as $field) {
            if (!empty($vendor->$field)) {
                $completeness++;
            }
        }

        $percentage = ($completeness / $total_fields) * 100;

        return array(
            'completed_fields' => $completeness,
            'total_fields' => $total_fields,
            'percentage' => round($percentage, 2),
            'is_complete' => $percentage >= 80 // 80% minimum completion
        );
    }
}
