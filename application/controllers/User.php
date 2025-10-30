<?php
defined('BASEPATH') or exit('No direct script access allowed');

class User extends CI_Controller
{
    private $dzconf;
    private $pub;
    public function __construct()
    {
        parent::__construct();
        $this->load->model('model_user');
        $this->load->model('csm/x_model', 'xmd');
        $this->load->helper("url");
        if (!$this->session->userdata('login') || $this->session->userdata('kd_user') != "x") {
            redirect('login');
        }
        $this->load->helper('dzconf');
        $this->dzconf = getConfDz();

    }
    public function index()
    {
        if ($this->session->userdata('kd_user') != 'x') {
            $this->session->set_flashdata('error', 'Menu Hanya dapat Di Akses RK');
            redirect('home');
        } else {

            $data['list_wilayah'] = $this->model_user->enum_t_wilayah();
            $data['list_printer'] = $this->model_user->enum_printer();
            $data['list_role'] = [
                "x" => 'Petugas RK(Ruang Kontrol)',
                "sk" => 'Petugas SAMKEL(Samsat Tahunan)',
            ];

            $data['list_user'] = $this->model_user->get_all_user()->result();
            // $data['list_user'] = $this->model_user->get_all_users_by_kd_lokasi($this->session->userdata('kd_lokasi'))->result();

            $data_header['page_title'] = "User Management";
            $this->pub['config'] = $this->dzconf;
            $this->pub['pagelevel'] = 'User_management';
            $this->pub['header'] = $this->load->view('elements/header', $data_header, true);
            $this->pub['page_title'] = $data_header['page_title'];
            $this->pub['sidebar'] = $this->load->view('elements/sidebar', null, true);
            $this->pub['footer'] = $this->load->view('elements/footer', null, true);
            $this->pub['scriptjs'] = $this->load->view('page/user/user_management_js', null, true);
            $data['modal'] = $this->load->view('page/user/modal', $data, true);
            $this->pub['content'] = $this->load->view('page/user/index', $data, true);

            $this->load->view('layout/default', $this->pub);

            // $this->load->view('rk', $data);
        }
    }

    public function save()
    {
        // Ambil data dari formulir yang dikirim
        $nama_lengkap = $this->input->post('nama_lengkap');
        $username = $this->input->post('username');
        $password = $this->input->post('password');
        $kd_wilayah = $this->input->post('kd_wilayah');
        $kd_lokasi = $this->input->post('kd_lokasi');
        $kd_user = $this->input->post('kd_user');

        // Hash password sebelum menyimpannya ke dalam database
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Data yang akan disimpan ke dalam database
        $data = array(
            'username' => $username,
            'nama_lengkap' => $nama_lengkap,
            'password' => $hashed_password,
            'kd_wilayah' => $kd_wilayah,
            'kd_lokasi' => $kd_lokasi,
            'kd_user' => $kd_user,
            'printer_term' => $kd_lokasi,
        );

        // Call the simpan_user method to save user data
        $result = $this->model_user->simpan_user($data);

        // Check the result of the operation
        if ($result) {
            // If successful, set a success flash message
            $this->session->set_flashdata('info', 'Berhasil Tambah User');
        } else {
            // If not successful, set an error flash message
            $this->session->set_flashdata('error', 'Gagal Tambah User'); // Adjust the message as needed
        }

        // Redirect to the 'user' page
        redirect('user');

    }
    public function update()
    {
        // Ambil data dari formulir yang dikirim
        $id = $this->input->post('id'); // Assuming you have an input field with name 'id'
        $nama_lengkap = $this->input->post('nama_lengkap');
        $username = $this->input->post('username');
        $password = $this->input->post('password');
        $kd_wilayah = $this->input->post('kd_wilayah');
        $kd_lokasi = $this->input->post('kd_lokasi');
        $kd_user = $this->input->post('kd_user');

        // Check if the password field is filled
        if (!empty($password)) {
            // Hash password only if it is filled
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // Data with updated password
            $data = array(
                'nama_lengkap' => $nama_lengkap,
                'username' => $username,
                'password' => $hashed_password,
                'kd_wilayah' => $kd_wilayah,
                'kd_lokasi' => $kd_lokasi,
                'kd_user' => $kd_user,
                'printer_term' => $kd_lokasi,
            );
        } else {
            // Data without updating the password
            $data = array(
                'nama_lengkap' => $nama_lengkap,
                'username' => $username,
                'kd_wilayah' => $kd_wilayah,
                'kd_lokasi' => $kd_lokasi,
                'kd_user' => $kd_user,
                'printer_term' => $kd_lokasi,
            );
        }
        // var_dump($data);die();

        // Call the update method to save user data
        $result = $this->model_user->update_user($id, $data);

        // Check the result of the operation
        if ($result) {
            // If successful, set a success flash message
            $this->session->set_flashdata('info', 'Berhasil Ubah Data User');
        } else {
            // If not successful, set an error flash message
            $this->session->set_flashdata('gagal', 'Gagal Ubah Data User'); // Adjust the message as needed
        }

        // Redirect to the 'user' page
        redirect('user');
    }

    public function get_kd_lokasi_options()
    {
        // Call the model method
        $kd_wilayah = $this->input->post('kd_wilayah');

        $kd_lokasi_options = $this->model_user->get_kd_lokasi_by_kd_wilayah($kd_wilayah);

        // Send the response as JSON
        header('Content-Type: application/json');
        echo json_encode($kd_lokasi_options);
    }

    public function get_user_details($id)
    {
        $user_details = $this->model_user->get_user_details($id);

        // Return the user details as JSON
        echo json_encode(array('userDetails' => $user_details));

    }

    public function hapus_user()
    {
        try {
            // Get the user ID from the POST data
            $idUser = $this->input->post('id', true);
            $id = intval($idUser);

            // Ensure $id is a valid integer
            if ($id <= 0) {
                throw new Exception('Gagal Hapus User');
            }

            // Assuming you have a model named "model_user"
            $this->load->model('model_user');

            // Call the delete_user method in the model to delete the user
            $this->model_user->deleteUser($id);

            // Set flashdata for informing the user
            $this->session->set_flashdata('info', 'Data User Berhasil Di Hapus');
        } catch (Exception $e) {
            // Handle exceptions
            $this->session->set_flashdata('error', $e->getMessage());
        }

        // Redirect back to the 'user' controller
        redirect('user');

    }

}
