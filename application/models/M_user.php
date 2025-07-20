<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_user extends CI_Model 
{
    var $table          = 'user';
    var $id             = 'user_id';
    var $column_order   = array('user_id','pegawai.id_pegawai','user.nama','user.email','user.role_id','user.is_active','user.date_created');
    var $column_search  = array('user_id','pegawai.id_pegawai','user.nama','user.email','user.role_id','user.is_active','user.date_created');
    var $order          = array('_user_role.id' => 'ASC','unit_usaha.id_unit_usaha' => 'ASC'); 

    public function __construct()
    {
        parent::__construct();
    }

    private function _get_datatables_query()
    {
        //jika yang login bukan role id 1 = Administrator      
        if ($this->session->userdata('role_id') == 1) {
            $this->db->select('user.user_id,user.is_active,user.email,pegawai.nik,pegawai.nama,_user_role.role,unit_usaha.nm_unit_usaha,unit_kerja_sub.nm_unit_kerja_sub,unit_level.nm_unit_level,user.date_created');

            if ($this->input->post('filter_unit') AND $this->input->post('filter_role')) {
                $this->db->where(array("pegawai_penempatan.id_unit_usaha" => $this->input->post('filter_unit'),"user.role_id" => $this->input->post('filter_role')));
            } elseif ($this->input->post('filter_unit')) {
                $this->db->where(array("pegawai_penempatan.id_unit_usaha" => $this->input->post('filter_unit')));
            } elseif ($this->input->post('filter_role')) {
                $this->db->where(array("user.role_id" => $this->input->post('filter_role')));
            }

            $this->db->join('_application', '_application.id_application = user.id_application', 'left');
            $this->db->join('_user_role', '_user_role.id = user.role_id', 'left');
            $this->db->join('pegawai', 'pegawai.id_pegawai = user.id_pegawai', 'left');
            $this->db->join('pegawai_penempatan', 'pegawai_penempatan.id_pegawai = pegawai.id_pegawai', 'left');
            $this->db->join('unit_usaha', 'unit_usaha.id_unit_usaha = pegawai_penempatan.id_unit_usaha', 'left');
            $this->db->join('unit_level', 'unit_level.id_unit_level = pegawai_penempatan.id_unit_level', 'left');
            $this->db->join('unit_kerja_sub', 'unit_kerja_sub.id_unit_kerja_sub = pegawai_penempatan.id_unit_kerja_sub', 'left');
            $this->db->from($this->table);

        } else if ($this->session->userdata('role_id') == 2) { 
            $this->db->select('user.user_id,user.is_active,user.email,pegawai.nik,pegawai.nama,_user_role.role,unit_usaha.nm_unit_usaha,unit_kerja_sub.nm_unit_kerja_sub,unit_level.nm_unit_level,user.date_created');

            if ($this->input->post('filter_unit') AND $this->input->post('filter_role')) {
                $this->db->where(array("pegawai_penempatan.id_unit_usaha" => $this->input->post('filter_unit')));
                $this->db->where('user.role_id !=', 1);
                $this->db->or_where('user.role_id', $this->input->post('filter_role'));
            } elseif ($this->input->post('filter_unit')) {
                $this->db->where(array("pegawai_penempatan.id_unit_usaha" => $this->input->post('filter_unit')));
                $this->db->where('user.role_id !=', 1);
            } elseif ($this->input->post('filter_role')) {
                $this->db->where('user.role_id !=', 1);
                $this->db->where('user.role_id', $this->input->post('filter_role'));
            } else {
                $this->db->where('user.role_id !=', 1);
            }

            $this->db->join('_application', '_application.id_application = user.id_application', 'left');
            $this->db->join('_user_role', '_user_role.id = user.role_id', 'left');
            $this->db->join('pegawai', 'pegawai.id_pegawai = user.id_pegawai', 'left');
            $this->db->join('pegawai_penempatan', 'pegawai_penempatan.id_pegawai = pegawai.id_pegawai', 'left');
            $this->db->join('unit_usaha', 'unit_usaha.id_unit_usaha = pegawai_penempatan.id_unit_usaha', 'left');
            $this->db->join('unit_level', 'unit_level.id_unit_level = pegawai_penempatan.id_unit_level', 'left');
            $this->db->join('unit_kerja_sub', 'unit_kerja_sub.id_unit_kerja_sub = pegawai_penempatan.id_unit_kerja_sub', 'left');
            $this->db->from($this->table);

        } else if ($this->session->userdata('role_id') == 3) { 
            $this->db->select('user.user_id,user.is_active,user.email,pegawai.nik,pegawai.nama,_user_role.role,unit_usaha.nm_unit_usaha,unit_kerja_sub.nm_unit_kerja_sub,unit_level.nm_unit_level,user.date_created');

            if ($this->input->post('filter_unit_kerja_sub') AND $this->input->post('filter_role')) {
                $this->db->where('pegawai_penempatan.id_unit_kerja_sub', $this->input->post('filter_unit_kerja_sub'));
                $this->db->where('pegawai_penempatan.id_unit_usaha', $this->App->aplikasi()['id_unit_usaha']);
                $this->db->where('user.role_id', $this->input->post('filter_role'));
                $this->db->where('pegawai_penempatan.id_unit_kerja_sub', $this->input->post('filter_unit_kerja_sub'));
                $this->db->where('user.role_id !=', 1);
                $this->db->where('pegawai.status_aktif', 1);
            } elseif ($this->input->post('filter_unit_kerja_sub')) {
                $this->db->where('pegawai_penempatan.id_unit_usaha', $this->App->aplikasi()['id_unit_usaha']);
                $this->db->where('pegawai_penempatan.id_unit_kerja_sub', $this->input->post('filter_unit_kerja_sub'));
                $this->db->where('user.role_id !=', 1);
                $this->db->where('pegawai.status_aktif', 1);
            } elseif ($this->input->post('filter_role')) {
                $this->db->where('pegawai_penempatan.id_unit_usaha', $this->App->aplikasi()['id_unit_usaha']);
                $this->db->where('user.role_id', $this->input->post('filter_role'));
                $this->db->where('user.role_id !=', 1);
                $this->db->where('pegawai.status_aktif', 1);
            } else {
                $this->db->where('pegawai_penempatan.id_unit_usaha', $this->App->aplikasi()['id_unit_usaha']);
                $this->db->where('user.role_id !=', 1);
                $this->db->where('pegawai.status_aktif', 1);
            }

            $this->db->join('_application', '_application.id_application = user.id_application', 'left');
            $this->db->join('_user_role', '_user_role.id = user.role_id', 'left');
            $this->db->join('pegawai', 'pegawai.id_pegawai = user.id_pegawai', 'left');
            $this->db->join('pegawai_penempatan', 'pegawai_penempatan.id_pegawai = pegawai.id_pegawai', 'left');
            $this->db->join('unit_usaha', 'unit_usaha.id_unit_usaha = pegawai_penempatan.id_unit_usaha', 'left');
            $this->db->join('unit_level', 'unit_level.id_unit_level = pegawai_penempatan.id_unit_level', 'left');
            $this->db->join('unit_kerja_sub', 'unit_kerja_sub.id_unit_kerja_sub = pegawai_penempatan.id_unit_kerja_sub', 'left');
            $this->db->from($this->table);

        } else if ($this->session->userdata('role_id') == 4) { 
            $this->db->select('user.user_id,user.is_active,user.email,pegawai.nik,pegawai.nama,_user_role.role,unit_usaha.nm_unit_usaha,unit_kerja_sub.nm_unit_kerja_sub,unit_level.nm_unit_level,user.date_created');

            $this->db->where('pegawai_penempatan.id_unit_usaha', $this->App->aplikasi()['id_unit_usaha']);
            $this->db->where('user.role_id !=', 1);
            $this->db->where('user.role_id !=', 2);
            $this->db->where('user.role_id !=', 3);
            $this->db->where('pegawai.status_aktif', 1);

            $this->db->join('_application', '_application.id_application = user.id_application', 'left');
            $this->db->join('_user_role', '_user_role.id = user.role_id', 'left');
            $this->db->join('pegawai', 'pegawai.id_pegawai = user.id_pegawai', 'left');
            $this->db->join('pegawai_penempatan', 'pegawai_penempatan.id_pegawai = pegawai.id_pegawai', 'left');
            $this->db->join('unit_usaha', 'unit_usaha.id_unit_usaha = pegawai_penempatan.id_unit_usaha', 'left');
            $this->db->join('unit_level', 'unit_level.id_unit_level = pegawai_penempatan.id_unit_level', 'left');
            $this->db->join('unit_kerja_sub', 'unit_kerja_sub.id_unit_kerja_sub = pegawai_penempatan.id_unit_kerja_sub', 'left');
            $this->db->from($this->table);
        }

        // Column-specific search functionality
        if($this->input->post('search_email')) {
            $this->db->like('user.email', $this->input->post('search_email'));
        }
        if($this->input->post('search_nik')) {
            $this->db->like('pegawai.nik', $this->input->post('search_nik'));
        }
        if($this->input->post('search_nama')) {
            $this->db->like('pegawai.nama', $this->input->post('search_nama'));
        }
        if($this->input->post('search_role')) {
            $this->db->like('_user_role.role', $this->input->post('search_role'));
        }
        if($this->input->post('search_penempatan')) {
            $this->db->group_start();
            $this->db->like('unit_usaha.nm_unit_usaha', $this->input->post('search_penempatan'));
            $this->db->or_like('unit_kerja_sub.nm_unit_kerja_sub', $this->input->post('search_penempatan'));
            $this->db->or_like('unit_level.nm_unit_level', $this->input->post('search_penempatan'));
            $this->db->group_end();
        }

        // Global search functionality
        $i = 0;
        foreach ($this->column_search as $item) // loop column 
        {
            if($_POST['search']['value']) // if datatable send POST for search
            {
                if($i===0) // first loop
                {
                    $this->db->group_start(); // open bracket. query Where with OR clause better with bracket. because maybe can combine with other WHERE with AND.
                    $this->db->like($item, $_POST['search']['value']);
                } else {
                    $this->db->or_like($item, $_POST['search']['value']);
                }

                if(count($this->column_search) - 1 == $i) //last loop
                    $this->db->group_end(); // close bracket
            }
            $i++;
        }

        if(isset($_POST['order'])) // here order processing
        {
            $this->db->order_by($this->column_order[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
        } 
        else if(isset($this->order))
        {
            $order = $this->order;
            $this->db->order_by(key($order), $order[key($order)]);
        }
    }

    function get_datatables()
    {
        $this->_get_datatables_query();
        if($_POST['length'] != -1)
        $this->db->limit($_POST['length'], $_POST['start']);
        $query = $this->db->get();
        return $query->result();
    }

    function count_filtered()
    {
        $this->_get_datatables_query();
        $query = $this->db->get();
        return $query->num_rows();
    }

    public function count_all()
    {
        $this->_get_datatables_query();
        return $this->db->count_all_results();
    }

    function get()
    {
        return $this->db->get($this->table)->result_array();
    }

    function get_by_id($id)
    {
        $this->db->where($this->id, $id);
        return $this->db->get($this->table)->row();
    }

    function insert($data)
    {
        return $this->db->insert($this->table, $data);
    }

    function update($id, $data)
    {
        $this->db->where($this->id, $id);
        return $this->db->update($this->table, $data);
    }

    function delete($id)
    {
        $this->db->where($this->id, $id);
        return $this->db->delete($this->table);
    }

    // HELPER FUNCTIONS
    public function get_role(){
        if ($this->session->userdata('role_id') == 1) {
            $role = $this->db->get('_user_role');
            return $role->result_array();
        } else if ($this->session->userdata('role_id') == 2) {
            $this->db->where('id !=',1);
            $role = $this->db->get('_user_role');
            return $role->result_array();
        } else if ($this->session->userdata('role_id') == 3) {
            $this->db->where('id !=',1);
            $this->db->where('id !=',2);
            $role = $this->db->get('_user_role');
            return $role->result_array();
        }
    }

    public function get_unit_usaha(){
        $this->db->select('unit_usaha.id_unit_usaha, unit_usaha.nm_unit_usaha');
        $unit = $this->db->get('unit_usaha');
        return $unit->result_array();
    }

    // FIXED: Perbaikan function get_unit_kerja_sub yang aman untuk vendor
    public function get_unit_kerja_sub(){
        try {
            // SAFETY CHECK: Pastikan user memiliki akses ke unit usaha
            $app_data = $this->App->aplikasi();
            
            // Jika user adalah vendor (role_id = 5) atau tidak ada id_unit_usaha, return empty
            if ($this->session->userdata('role_id') == 5 || !isset($app_data['id_unit_usaha']) || empty($app_data['id_unit_usaha'])) {
                return array();
            }
            
            // PERBAIKAN: Gunakan query langsung untuk menghindari konflik SELECT
            $sql = "SELECT DISTINCT 
                        unit_kerja_sub.id_unit_kerja_sub, 
                        unit_kerja_sub.nm_unit_kerja_sub
                    FROM user
                    LEFT JOIN pegawai ON pegawai.id_pegawai = user.id_pegawai
                    LEFT JOIN pegawai_penempatan ON pegawai_penempatan.id_pegawai = pegawai.id_pegawai
                    LEFT JOIN unit_kerja_sub ON unit_kerja_sub.id_unit_kerja_sub = pegawai_penempatan.id_unit_kerja_sub
                    WHERE pegawai_penempatan.id_unit_usaha = ? 
                    AND unit_kerja_sub.id_unit_kerja_sub IS NOT NULL
                    ORDER BY unit_kerja_sub.nm_unit_kerja_sub ASC";
            
            $query = $this->db->query($sql, array($app_data['id_unit_usaha']));
            return $query->result_array();
            
        } catch (Exception $e) {
            // Fallback: Return empty array jika error
            log_message('error', 'Error in get_unit_kerja_sub: ' . $e->getMessage());
            return array();
        }
    }

    // TAMBAHAN: Method untuk debug session
    public function debug_session()
    {
        return [
            'user_id' => $this->session->userdata('user_id'),
            'role_id' => $this->session->userdata('role_id'),
            'id_pegawai' => $this->session->userdata('id_pegawai'),
            'email' => $this->session->userdata('email'),
            'id_application' => $this->session->userdata('id_application')
        ];
    }
}

/* End of file M_user.php */
/* Location: ./application/models/M_user.php */