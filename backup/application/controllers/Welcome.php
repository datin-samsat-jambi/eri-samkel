<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Welcome extends CI_Controller {

	/**
	 * Index Page for this controller.
	 *
	 * Maps to the following URL
	 * 		http://example.com/index.php/welcome
	 *	- or -
	 * 		http://example.com/index.php/welcome/index
	 *	- or -
	 * Since this controller is set as the default controller in
	 * config/routes.php, it's displayed at http://example.com/
	 *
	 * So any other public methods not prefixed with an underscore will
	 * map to /index.php/welcome/<method_name>
	 * @see https://codeigniter.com/user_guide/general/urls.html
	 */
	public function index()
	{
		//status kendaraan kd_fungsi jen_milik = pkb , fungsi= pengenaan, njkb,bobot = kd kendaraan , tarif, njkb, bobot, pengenaan
		//kd kendaraan 
		//kd_jenis_kb
		header('Content-Type: application/json');
		$wilayah = $this->db->query("SELECT*FROM t_mstkb_lama limit 5")->result();
		echo json_encode($wilayah);
	}
}
