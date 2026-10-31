<?php
defined('BASEPATH') OR exit('No direct script access allowed');
 
    // "Setiap kali Controller Auth ini diakses, method __construct akan
    // dijalankan pertama kali. Tugasnya adalah memuat library form_validation
    // yang akan kita gunakan untuk memeriksa input dari form login."
class Auth extends CI_Controller 
{
    public function __construct()
    {
        parent::__construct();
        $this->load->library('form_validation');
    }
// "Method 'index' adalah yang pertama kali dijalankan saat pengguna mengakses
    // halaman login. Logikanya adalah, jika pengguna SUDAH login (memiliki session),
    // ia akan langsung diarahkan ke dashboard. Jika BELUM, maka akan ditampilkan
    // halaman login."
    public function index()
    {
        if ($this->session->userdata('email')) {
            redirect('dashboard');
        }
// "Di sini kita menetapkan aturan validasi untuk form:
        // 'email' harus diisi, formatnya harus email yang valid, dan tidak ada spasi.
        // 'password' juga harus diisi."
        $this->form_validation->set_rules('email', 'Email', 'trim|required|valid_email');
        $this->form_validation->set_rules('password', 'Password', 'trim|required');
// "Selanjutnya, kita jalankan validasi."
        if ($this->form_validation->run() == false) {
             // "Jika validasi gagal, yang artinya pengguna baru membuka halaman
            // atau mengosongkan form, maka kita tampilkan halaman login (view)."
            $data['title'] = 'Login Admin Page';
            $this->load->view('admin/auth/login',$data);
        } else {
            // "Jika form sudah diisi dan validasi dasar berhasil, kita panggil
            // method '_login' untuk memulai proses verifikasi."
            $this->_login();
        }
    }
  // "Method '_login' inilah yang menjadi jantung dari proses autentikasi.
    // Ini adalah method private, artinya hanya bisa dipanggil dari dalam controller ini
    private function _login()
    {
        // " mengambil data email dan password dari form."
        $email      = $this->input->post('email');
        $password   = $this->input->post('password');
// ", Controller melakukan query langsung ke database untuk
        // mencari data pengguna berdasarkan email."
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
                //jika password valid
                if ($password_valid) {
                   // "Jika password cocok, kita siapkan data untuk dimasukkan ke dalam SESSION."
                    // "Ini adalah data dasar yang dimiliki semua pengguna."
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