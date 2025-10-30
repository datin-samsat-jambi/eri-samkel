<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Login extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        if ($this->session->userdata('login')) {
            redirect('home');
        }
        $this->load->model('model_user');
    }
    public function index()
    {
        $this->load->view('page/login');
    }

    public function process_login()
    {

        $username = $this->input->post('username');
        $password = $this->input->post('password');

        // Check user credentials against the database
        $user = $this->model_user->check_login($username, $password);

        if ($user) {
            // if (!$user->kd_user == 'sk' || !$user->kd_user == 'x') {
            //     $this->session->set_flashdata('gagal', 'Aplikasi ini hanya untuk petugas samkel');
            //     redirect('login');
            // }
            // Set user data in session
            $user_data = array(
                'user_id' => $user->id,
                'username' => $user->username,
                'nama_lengkap' => $user->nama_lengkap,
                'kd_wilayah' => $user->kd_wilayah,
                'kd_lokasi' => $user->kd_lokasi,
                'kd_user' => $user->kd_user,
                'printer_id' => $user->printer_term,
                'login' => true,
            );

            $this->session->set_userdata($user_data);

            // Redirect to dashboard or any other page upon successful login
            $this->session->set_flashdata('info', 'Login Berhasil');

            redirect('home');
        } else {
            // If login fails, redirect back to login page with an error message
            $this->session->set_flashdata('gagal', 'Username atau Password Salah');
            redirect('login');
        }

    }

}
