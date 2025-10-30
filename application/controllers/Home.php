<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Home extends CI_Controller
{
    private $dzconf;
    private $pub;
    public function __construct()
    {
        parent::__construct();
        if (!$this->session->userdata('login')) {
            redirect('login');
        }
        $this->load->helper('dzconf');
        $this->dzconf = getConfDz();

    }
    public function index()
    {

        $data_header['page_title'] = "Dashboard";
        $this->pub['config'] = $this->dzconf;
        $this->pub['pagelevel'] = 'ZenixadminController_form_element';
        $this->pub['header'] = $this->load->view('elements/header', $data_header, true);
        $this->pub['sidebar'] = $this->load->view('elements/sidebar', null, true);
        $this->pub['footer'] = $this->load->view('elements/footer', null, true);
        $this->pub['scriptjs'] = $this->load->view('script_js/home_js', null, true);

        $this->pub['content'] = $this->load->view('page/home', null, true);
        $this->load->view('layout/default', $this->pub);
    }
}
