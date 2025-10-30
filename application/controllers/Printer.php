<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Printer extends CI_Controller
{
    private $dzconf;
    private $pub;
    public function __construct()
    {
        parent::__construct();
        $this->load->model('model_printer');
        $this->load->helper("url");
        // if (!$this->session->userdata('login') || $this->session->userdata('kd_user') != "x") {
		// 	$this->session->set_flashdata('error', 'Menu Hanya dapat Di Akses RK');
        //     redirect('login');
        // }
        $this->load->helper('dzconf');
        $this->dzconf = getConfDz();

    }
    public function index()
    {

        if ($this->session->userdata('kd_user') != 'x') {
            $this->session->set_flashdata('error', 'Menu Hanya dapat Di Akses RK');
            redirect('home');
        } else {
            $data['list_printer'] = $this->model_printer->get_all_printer()->result();

            $data_header['page_title'] = "Printer Management";
            $this->pub['config'] = $this->dzconf;
            $this->pub['pagelevel'] = 'User_management';
            $this->pub['header'] = $this->load->view('elements/header', $data_header, true);
            $this->pub['page_title'] = $data_header['page_title'];
            $this->pub['sidebar'] = $this->load->view('elements/sidebar', null, true);
            $this->pub['footer'] = $this->load->view('elements/footer', null, true);
            $this->pub['scriptjs'] = $this->load->view('page/printer/printer_management_js', null, true);
            $data['modal'] = $this->load->view('page/printer/modal', $data, true);
            $this->pub['content'] = $this->load->view('page/printer/index', $data, true);

            $this->load->view('layout/default', $this->pub);

        }
    }

    public function save()
    {
        // Ambil data dari formulir yang dikirim
        $term_id = $this->input->post('term_id');
        $printer_terminal = $this->input->post('printer_terminal');

        // Data yang akan disimpan ke dalam database
        $data = array(
            'term_id' => $term_id,
            'printer_terminal' => $printer_terminal,
        );

        // Call the simpan_user method to save user data
        $result = $this->model_printer->simpan_printer($data);

        // Check the result of the operation
        if ($result) {
            // If successful, set a success flash message
            $this->session->set_flashdata('info', 'Berhasil Tambah Printer');
        } else {
            // If not successful, set an error flash message
            $this->session->set_flashdata('error', 'Gagal Tambah Printer'); // Adjust the message as needed
        }

        // Redirect to the 'user' page
        redirect('printer');

    }
    public function update()
    {
        // Ambil data dari formulir yang dikirim
        $term_id = $this->input->post('term_id');
        $printer_terminal = $this->input->post('printer_terminal');

        // Data without updating the password
        $data = array(
            'term_id' => $term_id,
            'printer_terminal' => $printer_terminal,
        );

        // var_dump($data);die();

        // Call the update method to save user data
        $result = $this->model_printer->update_printer($term_id, $data);

        // Check the result of the operation
        if ($result) {
            // If successful, set a success flash message
            $this->session->set_flashdata('info', 'Berhasil Ubah Data Printer');
        } else {
            // If not successful, set an error flash message
            $this->session->set_flashdata('gagal', 'Gagal Ubah Data Printer'); // Adjust the message as needed
        }

        // Redirect to the 'user' page
        redirect('printer');
    }

    public function get_printer_detail($id)
    {
        $printer_detail = $this->model_printer->get_printer_detail($id);

        // Return the printer details as JSON
        echo json_encode(array('printerDetail' => $printer_detail));

    }

    public function hapus_printer()
    {
        try {
            // Get the user ID from the POST data
            $idPrinter = $this->input->post('term_id', true);
            // Call the delete_user method in the model to delete the user
            $this->model_printer->deletePrinter($idPrinter);

            // Set flashdata for informing the user
            $this->session->set_flashdata('info', 'Data printer Berhasil Di Hapus');
        } catch (Exception $e) {
            // Handle exceptions
            $this->session->set_flashdata('error', $e->getMessage());
        }

        // Redirect back to the 'user' controller
        redirect('printer');

    }

	public function cekstatus($terminal)
    {
        // $terminal = $this->input->post('terminal');
        $result = $this->model_printer->cekStatus($terminal);
        echo json_encode($result);
    }

    public function updatestatus()
    {
        $terminal = $this->input->post('terminal');
        $status = $this->input->post('status');
        $result = $this->model_printer->updateStatus($terminal, $status,'');
        echo "Berhasil";
    }

}
