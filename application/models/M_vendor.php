<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_vendor extends CI_Model 
{
    var $table = 'vendor';
    var $id = 'id_vendor';
    
    // Untuk DataTables
    var $column_order = array('vendor.id_vendor', 'vendor.company_name', 'vendor.business_category', 'vendor.registration_status', 'vendor.created_at');
    var $column_search = array('vendor.company_name', 'vendor.email', 'vendor.contact_person', 'vendor.business_category');
    var $order = array('vendor.created_at' => 'DESC');

    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Get all vendors with basic info
     */
    public function get_all()
    {
        $this->db->select('vendor.*, user.nama as user_name, user.email as user_email');
        $this->db->from($this->table);
        $this->db->join('user', 'user.user_id = vendor.user_id', 'left');
        $this->db->order_by('vendor.created_at', 'DESC');
        
        return $this->db->get()->result();
    }

    /**
     * Get vendor by ID
     */
    public function get_by_id($id_vendor)
    {
        // Debug logging
        log_message('debug', 'M_vendor->get_by_id called with vendor ID: ' . $id_vendor);
        log_message('debug', 'Vendor ID type: ' . gettype($id_vendor));
        
        $this->db->select('vendor.*, user.nama as user_name, user.email as user_email');
        $this->db->from($this->table);
        $this->db->join('user', 'user.user_id = vendor.user_id', 'left');
        $this->db->where('vendor.id_vendor', $id_vendor);
        
        // Log the actual SQL query
        $sql = $this->db->get_compiled_select();
        log_message('debug', 'SQL query for vendor lookup: ' . $sql);
        
        // Reset the query and execute it
        $this->db->select('vendor.*, user.nama as user_name, user.email as user_email');
        $this->db->from($this->table);
        $this->db->join('user', 'user.user_id = vendor.user_id', 'left');
        $this->db->where('vendor.id_vendor', $id_vendor);
        
        $result = $this->db->get()->row();
        log_message('debug', 'Vendor query result: ' . ($result ? json_encode($result) : 'NULL'));
        
        return $result;
    }

    /**
     * Get vendor by user_id (VARCHAR compatibility)
     */
    public function get_by_user_id($user_id)
    {
        $this->db->select('vendor.*, user.nama as user_name, user.email as user_email');
        $this->db->from($this->table);
        $this->db->join('user', 'user.user_id = vendor.user_id', 'left');
        $this->db->where('vendor.user_id', strval($user_id)); // Ensure VARCHAR compatibility
        
        return $this->db->get()->row();
    }

    /**
     * Get pending vendors for admin approval
     */
    public function get_pending_vendors()
    {
        $this->db->select('vendor.*, user.nama as user_name, user.email as user_email');
        $this->db->from($this->table);
        $this->db->join('user', 'user.user_id = vendor.user_id', 'left');
        $this->db->where('vendor.registration_status', 'pending');
        $this->db->order_by('vendor.created_at', 'ASC');
        
        return $this->db->get()->result();
    }

    /**
     * Get qualified vendors for specific tender
     */
    public function get_qualified_vendors($jenis_pengadaan)
    {
        $this->db->select('vendor.*, user.nama as user_name, user.email as user_email');
        $this->db->from($this->table);
        $this->db->join('user', 'user.user_id = vendor.user_id', 'left');
        $this->db->where('vendor.registration_status', 'active');
        $this->db->where("FIND_IN_SET('$jenis_pengadaan', vendor.business_category) > 0");
        $this->db->order_by('vendor.experience_years', 'DESC');
        
        return $this->db->get()->result();
    }

    /**
     * Insert new vendor
     */
    public function insert($data)
    {
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }

    /**
     * Update vendor data
     */
    public function update($id_vendor, $data)
    {
        $this->db->where($this->id, $id_vendor);
        $result = $this->db->update($this->table, $data);
        return $this->db->affected_rows() > 0;
    }

    /**
     * Delete vendor
     */
    public function delete($id_vendor)
    {
        $this->db->where($this->id, $id_vendor);
        $result = $this->db->delete($this->table);
        return $this->db->affected_rows() > 0;
    }

    /**
     * Approve vendor registration
     */
    public function approve_vendor($id_vendor, $approved_by)
    {
        $data = array(
            'registration_status' => 'active',
            'approved_by' => $approved_by,
            'approved_date' => date('Y-m-d H:i:s'),
            'rejection_reason' => null
        );
        
        return $this->update($id_vendor, $data);
    }

    /**
     * Reject vendor registration
     */
    public function reject_vendor($id_vendor, $rejection_reason, $rejected_by)
    {
        $data = array(
            'registration_status' => 'rejected',
            'approved_by' => $rejected_by,
            'approved_date' => date('Y-m-d H:i:s'),
            'rejection_reason' => $rejection_reason
        );
        
        return $this->update($id_vendor, $data);
    }

    /**
     * Get vendor statistics
     */
    public function get_vendor_statistics()
    {
        // Total vendors per status
        $this->db->select('registration_status, COUNT(*) as count');
        $this->db->from($this->table);
        $this->db->group_by('registration_status');
        $status_counts = $this->db->get()->result();

        // Total vendors per category
        $this->db->select('business_category, COUNT(*) as count');
        $this->db->from($this->table);
        $this->db->where('registration_status', 'active');
        $this->db->group_by('business_category');
        $category_counts = $this->db->get()->result();

        return array(
            'status_counts' => $status_counts,
            'category_counts' => $category_counts,
            'total_vendors' => $this->db->count_all($this->table)
        );
    }

    /**
     * Check if email already exists in user table
     */
    public function check_email_exists($email, $exclude_user_id = null)
    {
        $this->db->select('user_id');
        $this->db->from('user');
        $this->db->where('email', $email);
        
        if ($exclude_user_id) {
            $this->db->where('user_id !=', $exclude_user_id);
        }
        
        $result = $this->db->get()->row();
        return $result ? true : false;
    }

    /**
     * Check if user_id already exists
     */
    public function check_user_id_exists($user_id)
    {
        $this->db->select('user_id');
        $this->db->from('user');
        $this->db->where('user_id', $user_id);
        
        $result = $this->db->get()->row();
        return $result ? true : false;
    }

    /**
     * For DataTables server-side processing
     */
    private function _get_datatables_query()
    {
        $this->db->select('vendor.*, user.nama as user_name, user.email as user_email, user.is_active');
        $this->db->from($this->table);
        $this->db->join('user', 'user.user_id = vendor.user_id', 'left');

        // Filter by role (admin vs regular user)
        if ($this->session->userdata('role_id') != 1) { // Bukan admin
            // Vendor hanya bisa lihat data sendiri
            if ($this->session->userdata('role_id') == 5) {
                $this->db->where('vendor.user_id', $this->session->userdata('user_id'));
            }
        }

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
        
        // Apply same role-based filtering
        if ($this->session->userdata('role_id') != 1) {
            if ($this->session->userdata('role_id') == 5) {
                $this->db->where('user_id', $this->session->userdata('user_id'));
            }
        }
        
        return $this->db->count_all_results();
    }

    /**
     * Get vendor documents
     */
    public function get_vendor_documents($id_vendor)
    {
        $this->db->select('*');
        $this->db->from('vendor_documents');
        $this->db->where('id_vendor', $id_vendor);
        $this->db->order_by('uploaded_at', 'DESC');
        
        return $this->db->get()->result();
    }

    /**
     * Insert vendor document
     */
    public function insert_document($data)
    {
        $this->db->insert('vendor_documents', $data);
        return $this->db->insert_id();
    }

    /**
     * Delete vendor document
     */
    public function delete_document($id_document)
    {
        $this->db->where('id_document', $id_document);
        $result = $this->db->delete('vendor_documents');
        return $this->db->affected_rows() > 0;
    }
}

/* End of file M_vendor.php */
/* Location: ./application/models/M_vendor.php */