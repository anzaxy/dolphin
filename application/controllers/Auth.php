<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct() {
        parent::__construct();
        // Pastikan model M_user sudah dibuat dan namanya benar
        $this->load->model('M_user'); 
    }

    public function index() {
        // Jika sudah login, lempar ke dashboard masing-masing
        if ($this->session->userdata('user_id')) {
            $this->_redirect_by_role();
        }
        $this->load->view('auth/login');
    }

    public function proses() {
        $username = $this->input->post('username');
        $password = $this->input->post('password');

        // Panggil model M_user (yang sudah pakai MD5)
        $user = $this->M_user->cek_login($username, $password);

        if ($user) {
            $data_session = array(
                'user_id'   => $user->id,
                'username'  => $user->username,
                'nama'      => $user->nama_lengkap,
                'role'      => $user->role,
                'instansi_id' => $user->instansi_id,
                'logged_in' => TRUE
            );
            $this->session->set_userdata($data_session);
            
            // Arahkan ke dashboard sesuai role
            $this->_redirect_by_role();
            
        } else {
            $this->session->set_flashdata('error', 'Username atau password salah!');
            redirect('auth');
        }
    }

    private function _redirect_by_role() {
        if ($this->session->userdata('role') === 'admin_yayasan') {
            redirect('yayasan/dashboard');
        } elseif ($this->session->userdata('role') === 'admin_dolphin') {
            redirect('dolphin/dashboard');
        } else {
            $this->session->sess_destroy();
            redirect('auth');
        }
    }

    public function logout() {
        $this->session->sess_destroy();
        redirect('auth');
    }
}