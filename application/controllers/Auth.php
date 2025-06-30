<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller 
{
    public function __construct()
    {
        parent::__construct();
        $this->load->library('form_validation');
    }

    public function index()
    {
        if ($this->session->userdata('email')) {
            redirect('dashboard');
        }

        $this->form_validation->set_rules('email', 'Email', 'trim|required|valid_email');
        $this->form_validation->set_rules('password', 'Password', 'trim|required');

        if ($this->form_validation->run() == false) {
            $data['title'] = 'Login Admin Page';
            $this->load->view('admin/auth/login',$data);
        } else {
            // validasinya success
            $this->_login();
        }
    }

    private function _login()
    {
        $email      = $this->input->post('email');
        $password   = $this->input->post('password');

        $user = $this->db->get_where('user', ['email' => $email])->row_array();

        // jika usernya ada
        if ($user) {
            // jika usernya aktif
            if ($user['is_active'] == 1) {
                // cek password - SUPPORT BOTH MD5 (existing) and password_verify (new)
                $password_valid = false;
                
                // Check if password is MD5 hash (32 chars) or bcrypt hash
                if (strlen($user['password']) == 32) {
                    // MD5 hash - untuk existing users
                    $password_valid = (md5($password) === $user['password']);
                } else {
                    // bcrypt hash - untuk new users
                    $password_valid = password_verify($password, $user['password']);
                }
                
                if ($password_valid) {
                    // BASIC SESSION DATA - YANG PASTI ADA UNTUK SEMUA USER
                    $data = [
                        'user_id'         => $user['user_id'],
                        'email'           => $user['email'],
                        'role_id'         => $user['role_id'],
                        'id_application'  => $user['id_application']
                    ];
                    
                    // CONDITIONAL DATA - HANYA UNTUK USER INTERNAL (ROLE 1-4)
                    if (in_array($user['role_id'], [1, 2, 3, 4]) && !empty($user['id_pegawai'])) {
                        $data['id_pegawai'] = $user['id_pegawai'];
                    }
                    
                    $this->session->set_userdata($data);
                    
                    // REDIRECT BERDASARKAN ROLE
                    if ($user['role_id'] == 5) {
                        // Vendor - redirect ke vendor dashboard
                        redirect('vendors/dashboard');
                    } else {
                        // Internal staff - redirect ke admin dashboard
                        redirect('dashboard');
                    }
                } else {
                    $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">Wrong password!</div>');
                    redirect('auth');
                }
            } else {
                $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">This email has not been activated!</div>');
                redirect('auth');
            }
        } else {
            $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">Email is not registered!</div>');
            redirect('auth');
        }
    }

    public function blocked()
    {
        $this->data['title'] = 'Page Is Blocked';
        $this->load->view('admin/auth/blocked', $this->data);
    }

    public function logout()
    {
        $this->session->unset_userdata('user_id');
        $this->session->unset_userdata('email');
        $this->session->unset_userdata('role_id');
        $this->session->unset_userdata('id_application');
        $this->session->unset_userdata('id_pegawai');

        $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">You have been logged out!</div>');
        redirect('auth');
    }
}

/* End of file Auth.php */
/* Location: ./application/controllers/Auth.php */