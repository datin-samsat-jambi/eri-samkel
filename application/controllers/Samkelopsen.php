<?php

defined('BASEPATH') or exit('No direct script access allowed');
class Samkelopsen extends CI_Controller
{
    private $dzconf;
    private $pub;
    private $fn;
    protected $db_conn;
    public function __construct()
    {
        parent::__construct();
        $this->load->config('custom_config');
        $this->load->library("Func");
        $this->fn = new Func();
        $this->load->model("model_penetapan");
        $this->load->model("model_samkel");
        $this->load->model("model_printer");
        $this->load->model("model_notice");
        $this->load->model("model_penetapan_samsat_induk");
        if (! $this->session->userdata('login') || $this->session->userdata('kd_user') != "sk") {
            redirect('login');
        }
        $this->load->helper('dzconf');

        $this->dzconf          = getConfDz();
        $this->pub['scriptjs'] = $this->load->view('page/samkelopsen/samkel_js', null, true);
        $this->db_conn         = $this->model_samkel->get_db_conn();

        date_default_timezone_set('Asia/Jakarta');

    }
    public function index()
    {
        $no_notice = $this->no_notice_terakhir();
        $kd_lokasi = $this->session->userdata('kd_lokasi');
        $tglskrng  = date('Y-m-d');

        $data_trn_induk = $this->model_samkel->cek_t_trnkb_induk_today($tglskrng, $kd_lokasi);

        $jamAwalSamkel = $this->model_samkel->getJamAwalSamkel()->nilai;

        $jamAkhirSamkel = $this->model_samkel->getJamAkhirSamkel()->nilai;

        // Ambil jam saat ini
        $jamSekarang = date('H:i:s');

        // Periksa apakah masih dalam jam operasional
        $isBukanJamOperasional = ($jamSekarang < $jamAwalSamkel || $jamSekarang > $jamAkhirSamkel);

        $data = [
            'kd_lokasi'              => $kd_lokasi,
            'no_notice'              => $no_notice,
            'is_today_already_close' => $data_trn_induk > 0,
            'isBukanJamOperasional'  => $isBukanJamOperasional,

        ];

        $data_header['page_title'] = "Samsat Tahunan";
        $this->pub['config']       = $this->dzconf;
        $this->pub['pagelevel']    = 'ZenixadminController_form_element';
        $this->pub['header']       = $this->load->view('elements/header', $data_header, true);
        $this->pub['page_title']   = $data_header['page_title'];
        $this->pub['sidebar']      = $this->load->view('elements/sidebar', null, true);
        $this->pub['footer']       = $this->load->view('elements/footer', null, true);
        $this->pub['scriptjs']     = $this->load->view('page/samkelopsen/index_js', $data, true);

        $this->pub['content'] = $this->load->view('page/samkelopsen/index', $data, true);
        $this->load->view('layout/default', $this->pub);
    }
    public function get_nopol()
    {
        $no_notice = $this->input->post('no_notice');
        $kd_lokasi = $this->session->userdata('kd_lokasi');
        $tglskrng  = date('Y-m-d');

        $data_trn_induk = $this->model_samkel->cek_t_trnkb_induk_today($tglskrng, $kd_lokasi);

        $jamAwalSamkel = $this->model_samkel->getJamAwalSamkel()->nilai;

        $jamAkhirSamkel = $this->model_samkel->getJamAkhirSamkel()->nilai;

        // Ambil jam saat ini
        $jamSekarang = date('H:i:s');

        // Periksa apakah masih dalam jam operasional
        $isBukanJamOperasional = ($jamSekarang < $jamAwalSamkel || $jamSekarang > $jamAkhirSamkel);

        $data_header['page_title'] = "Samsat Tahunan";
        $data                      = [
            'no_notice'              => $no_notice,
            'is_today_already_close' => $data_trn_induk > 0,
            'isBukanJamOperasional'  => $isBukanJamOperasional,
        ];
        $this->pub['config']     = $this->dzconf;
        $this->pub['pagelevel']  = 'ZenixadminController_form_element';
        $this->pub['header']     = $this->load->view('elements/header', $data_header, true);
        $this->pub['page_title'] = $data_header['page_title'];
        $this->pub['sidebar']    = $this->load->view('elements/sidebar', null, true);
        $this->pub['footer']     = $this->load->view('elements/footer', null, true);
        $this->pub['scriptjs']   = $this->load->view('page/samkelopsen/index_js', $data, true);

        $this->pub['content'] = $this->load->view('page/samkelopsen/input_nopol', $data, true);
        $this->load->view('layout/default', $this->pub);
    }

    public function cekData()
    {
        $no_polisi = 'BH ' . $this->input->post('no_polisi');

        // Get the 'seri' value and check if it's null or empty
        $seri = $this->input->post('seri');
        if (! empty($seri)) {
            $no_polisi .= ' ' . $seri;
        }
        $no_notice = $this->input->post('no_notice');

        $t_blokir = $this->model_samkel->cek_t_blokir($no_polisi)->row();

        if ($t_blokir) {
            if ($t_blokir->kd_status == 'B') {
                $this->session->set_flashdata('gagal', "Kendaraan DiBlokir Oleh $t_blokir->nm_pemohon Pada Tanggal $t_blokir->tg_mohon, Ket : $t_blokir->ket1");
                redirect('samkelopsen');
            }
        }

        $data_kendaraan = $this->get_kendaraan($no_polisi);
        if ($data_kendaraan['data_gateway']->no_hp) {
            // Set the data to be sent
            $data = json_encode([
                'no_polisi' => $no_polisi,
                'no_hp'     => $data_kendaraan['data_gateway']->no_hp,
            ]);

            // Set the headers
            $headers = [
                'Content-Type: application/json',
                'APIKEY: a1b2c3d4',
            ];
            $ch = curl_init();

            // Set cURL options
            curl_setopt($ch, CURLOPT_URL, 'http://jambisamsat.net/insert_no_hp_api.php');
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
            curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

            // Execute the cURL request
            $response = curl_exec($ch);

            // Close cURL session
            curl_close($ch);
        }

        $t_trnkb_induk = $this->model_samkel->cek_data_trnkb_induk($data_kendaraan['data_gateway']->no_daftar, $data_kendaraan['data_gateway']->no_polisi)->row();

        if ($t_trnkb_induk) {
            switch ($t_trnkb_induk->kd_status) {
                // case '2 ':
                //     $this->errorResponse("Transaksi Kendaraan Sudah Melakukan Penetapan");
                //     break;
                case '4 ':
                    $this->session->set_flashdata('gagal', 'Transaksi Kendaraan Sudah Melakukan Pembayaran');
                    redirect('samkelopsen');
                    break;
                case '5 ':
                    $this->session->set_flashdata('gagal', 'Transaksi Kendaraan Sudah Melakukan Cetak Notice');
                    redirect('samkelopsen');
                    break;
                case '9 ':
                    $this->session->set_flashdata('gagal', 'Transaksi Kendaraan Sudah Selesai');
                    redirect('samkelopsen');
                    break;
            }
        }

        $tg_daftar = $data_kendaraan['data_gateway']->tg_data;

        $data_kendaraan['no_notice'] = $no_notice;
        $data_header['page_title']   = "Detail Penetapan";
        $this->pub['config']         = $this->dzconf;
        $this->pub['pagelevel']      = 'ZenixadminController_form_wizard';
        $this->pub['header']         = $this->load->view('elements/header', $data_header, true);
        $this->pub['page_title']     = $data_header['page_title'];
        $this->pub['sidebar']        = $this->load->view('elements/sidebar', null, true);
        $this->pub['footer']         = $this->load->view('elements/footer', null, true);
        $this->pub['content']        = $this->load->view('page/samkelopsen/cek-data', $data_kendaraan, true);
        $this->load->view('layout/default', $this->pub);
    }

    public function penetapan()
    {
        $tgl         = date('Ymd');
        $tgl_reverse = date('dmY');
        $no_polisi   = $this->input->post('no_polisi');
        $no_notice   = $this->input->post('no_notice');
        $tg_daftar   = $this->input->post('tg_daftar');

        $responseApi = $this->getDataFromSamkelAPI($no_polisi, $tg_daftar);

        if ($responseApi == null) {
            $this->errorResponse("Tidak Dapat Terkoneksi ke API SAMKEL");
        }

        if ($responseApi->data == null) {
            $this->errorResponse($responseApi->message);
        }

        $data_kendaraan = (object) $responseApi->data;

        $t_nourut_trnkb = $this->model_penetapan->get_no_urut_trnkb($tgl)->row();

        $kode_user_penetapan = '201';
        $kd_lokasi           = $this->session->userdata('kd_lokasi');
        $term_id             = 'term' . str_replace('.', '', $kd_lokasi) . '201';
        $no_urut             = $t_nourut_trnkb->no_urut_baru;
        $no_urut_trn         = $t_nourut_trnkb->no_urut_trn_baru;
        $no_daftar           = $this->input->post('no_daftar');
        $no_trn              = $no_urut . '/' . $kd_lokasi . '/' . $kode_user_penetapan . '/' . $tgl;
        $jam_skrg            = date("Y-m-d H:i:s");
        $year                = date('Y');
        $no_urut_kohir       = $this->model_penetapan->get_no_urut_kohir($year, $kd_lokasi)->row();
        $no_kohir            = $no_urut_kohir->no_urut_kohir_baru . '/' . $kd_lokasi . '/' . $year;

        $t_trnkb          = $this->model_samkel->cek_data_trnkb(date('Y-m-d', strtotime($tg_daftar)), $no_polisi)->row();
        $t_trnkb_terakhir = $this->model_samkel->getDataTransaksiTerakhir($no_polisi);

        if ($t_trnkb) {
            switch ($t_trnkb->kd_status) {
                // case '2 ':
                //     $this->errorResponse("Transaksi Kendaraan Sudah Melakukan Penetapan");
                //     break;
                case '4 ':
                    $this->errorResponse("Transaksi Kendaraan Sudah Melakukan Pembayaran");
                    break;
                case '5 ':
                    $this->errorResponse("Transaksi Kendaraan Sudah Melakukan Cetak Notice");
                    break;
                case '9 ':
                    $this->errorResponse("Transaksi Kendaraan Sudah Selesai");
                    break;

                default:
                    $no_daftar   = $t_trnkb->no_daftar;
                    $no_urut_trn = $t_trnkb->no_urut_trn;
                    $no_kohir    = $t_trnkb->no_kohir;
            }
        }

        $tg_akhir_stnk = $this->input->post('tg_akhir_stnk'); // e.g., 2030-01-03
        $tg_awal_stnk  = $t_trnkb_terakhir->tg_awal_stnk;

        if (! empty($tg_akhir_stnk)) {
            $date = new DateTime($tg_akhir_stnk);
            $date->modify('-5 years');              // Subtract 5 years
            $tg_awal_stnk = $date->format('Y-m-d'); // Format it to Y-m-d
        }
        $swd_berjalan = $data_kendaraan->NILAI_KD_0 + $data_kendaraan->NILAI_SW_0 + $data_kendaraan->NILAI_PRORATA;
        $swd_tgk1     = $data_kendaraan->NILAI_KD_1 + $data_kendaraan->NILAI_SW_1;
        $swd_tgk2     = $data_kendaraan->NILAI_KD_2 + $data_kendaraan->NILAI_SW_2;
        $swd_tgk3     = $data_kendaraan->NILAI_KD_3 + $data_kendaraan->NILAI_SW_3;
        $swd_tgk4     = $data_kendaraan->NILAI_KD_4 + $data_kendaraan->NILAI_SW_4;

        $total_pok_swd = $swd_berjalan + $swd_tgk1 + $swd_tgk2 + $swd_tgk3 + $swd_tgk4;

        $total_den_swd   = $data_kendaraan->NILAI_DD_0 + $data_kendaraan->NILAI_DD_1 + $data_kendaraan->NILAI_DD_2 + $data_kendaraan->NILAI_DD_3 + $data_kendaraan->NILAI_DD_4;
        $total_akhir_swd = $total_pok_swd + $total_den_swd;

        $data_trn = [
            'no_trn'           => $no_trn,
            'kd_lokasi'        => $kd_lokasi,
            'tg_daftar'        => date('Y-m-d', strtotime($tg_daftar)),
            'tg_faktur'        => $this->to_dbdate($data_kendaraan->tg_faktur),
            'no_urut_trn'      => $no_urut_trn,
            'no_daftar'        => $this->input->post('no_daftar'),
            'kd_pengurus'      => '-',
            'no_urut_dft'      => '-',
            'kd_status'        => '2 ',
            'kd_mohon'         => $data_kendaraan->kd_mohon,
            'no_polisi'        => $no_polisi,
            'nopol_lama'       => $this->input->post('nopol_lama'),
            'kd_wilayah'       => $this->input->post('kd_wilayah'),
            'nm_pemilik'       => substr($this->input->post('nm_pemilik', true), 0, 60),
            'al_pemilik'       => substr($this->input->post('al_pemilik', true), 0, 80),

            'kd_kec'           => $this->input->post('kd_kec'),
            'no_ktp'           => $this->input->post('no_ktp') ? $this->input->post('no_ktp') : '-',
            'no_kk'            => $this->input->post('no_kk') ? $this->input->post('no_kk') : '-',

            'kd_plat'          => $data_kendaraan->kd_plat,
            'kd_fungsi'        => $data_kendaraan->kd_fungsi,
            'kd_jen_milik'     => $data_kendaraan->kd_jen_milik,
            'kd_kel_kb'        => $t_trnkb_terakhir->kd_kel_kb, // ???
            'kd_obyek'         => $t_trnkb_terakhir->kd_obyek,  // ???
            'kd_import'        => $t_trnkb_terakhir->kd_import,
            'no_bpkb'          => $this->input->post('no_bpkb'),
            'no_stnk'          => $this->input->post('no_stnk'),
            'kd_jenis_kb'      => $data_kendaraan->kd_jenis_kb,
            'kd_merek_kb'      => $data_kendaraan->kd_merek_kb,
            'nm_merek_kb'      => $data_kendaraan->nm_merek_kb,
            'nm_model_kb'      => $data_kendaraan->nm_model_kb,
            'nm_jenis_kb'      => $data_kendaraan->nm_jenis_kb,
            'warna_kb'         => $this->input->post('warna_kb'),
            'kd_bbm'           => $data_kendaraan->kd_bbm,
            'no_chasis'        => $this->input->post('no_chasis'),
            'no_mesin'         => $this->input->post('no_mesin'),
            'jumlah_roda'      => $this->input->post('jml_roda'),
            'jumlah_org'       => $this->input->post('jumlah_org'),
            'jumlah_cc'        => intval($t_trnkb_terakhir->jumlah_cc),
            'jumlah_sumbu'     => $this->input->post('jumlah_sumbu') ? $this->input->post('jumlah_sumbu') : $t_trnkb_terakhir->jumlah_sumbu,
            'berat_max'        => $t_trnkb_terakhir->berat_max,
            'th_buatan'        => $this->input->post('th_buatan'),
            'th_rakitan'       => $this->input->post('th_rakitan'),
            'milik_ke'         => $this->input->post('milik_ke'),
            'tg_awal_stnk'     => $tg_awal_stnk,
            'tg_akhir_stnk'    => $tg_akhir_stnk,

            'tg_awal_pkb'      => $this->to_dbdate($data_kendaraan->tg_awal_pkb),
            'tg_akhir_pkb'     => $this->to_dbdate($data_kendaraan->tg_akhir_pkb),
            'tg_awal_jr'       => $this->to_dbdate($data_kendaraan->tg_awal_jr),
            'tg_akhir_jr'      => $this->to_dbdate($data_kendaraan->tg_akhir_jr),
            'tg_tetap'         => date('Y-m-d'),
            'no_kohir'         => $no_kohir,
            'kd_trf_swdkllj'   => $this->input->post('kd_trf_swd'),
            'user_id_tetap'    => $this->session->userdata('username'),

            'tg_pre_stnk'      => $t_trnkb_terakhir->tg_akhir_stnk,
            'tg_pre_pkb'       => $t_trnkb_terakhir->tg_akhir_pkb,
            'tg_pre_jr'        => $t_trnkb_terakhir->tg_akhir_jr,

            'jml_thn_pkb'      => $data_kendaraan->jml_thn_pkb,
            'jml_bln_pkb'      => $data_kendaraan->jml_bln_pkb,
            'jml_thn_jr'       => $data_kendaraan->jml_thn_jr,
            'jml_bln_jr'       => $data_kendaraan->jml_bln_jr,
            'bea_pkb_pok'      => $data_kendaraan->pkb_pok[0] ?? 0,
            'bea_pkb_den'      => $data_kendaraan->pkb_den[0] ?? 0,
            'bea_pkb_tgk1'     => $data_kendaraan->pkb_pok[1] ?? 0,
            'bea_pkb_den1'     => $data_kendaraan->pkb_den[1] ?? 0,
            'bea_pkb_tgk2'     => $data_kendaraan->pkb_pok[2] ?? 0,
            'bea_pkb_den2'     => $data_kendaraan->pkb_den[2] ?? 0,
            'bea_pkb_tgk3'     => $data_kendaraan->pkb_pok[3] ?? 0,
            'bea_pkb_den3'     => $data_kendaraan->pkb_den[3] ?? 0,
            'bea_pkb_tgk4'     => $data_kendaraan->pkb_pok[4] ?? 0,
            'bea_pkb_den4'     => $data_kendaraan->pkb_den[4] ?? 0,
            'bea_pkb_tgk5'     => $data_kendaraan->pkb_pok[5] ?? 0,
            'bea_pkb_den5'     => $data_kendaraan->pkb_den[5] ?? 0,

            'bea_bbn1_pok'     => 0,
            'bea_bbn1_den'     => 0,
            'bea_bbn2_pok'     => 0,
            'bea_bbn2_den'     => 0,

            'bea_bbn_tgk1'     => 0,
            'bea_bbn_den1'     => 0,
            'bea_bbn_tgk2'     => 0,
            'bea_bbn_den2'     => 0,

            'bea_swdkllj_pok'  => $swd_berjalan ?? 0,
            'bea_swdkllj_den'  => $data_kendaraan->NILAI_DD_0 ?? 0,
            'bea_swdkllj_tgk1' => $swd_tgk1 ?? 0,
            'bea_swdkllj_den1' => $data_kendaraan->NILAI_DD_1 ?? 0,
            'bea_swdkllj_tgk2' => $swd_tgk2 ?? 0,
            'bea_swdkllj_den2' => $data_kendaraan->NILAI_DD_2 ?? 0,
            'bea_swdkllj_tgk3' => $swd_tgk3 ?? 0,
            'bea_swdkllj_den3' => $data_kendaraan->NILAI_DD_3 ?? 0,
            'bea_swdkllj_tgk4' => $swd_tgk4 ?? 0,
            'bea_swdkllj_den4' => $data_kendaraan->NILAI_DD_4 ?? 0,

            'bea_denkas_pkb'   => 0,
            'bea_denkas_bbn1'  => 0,
            'bea_denkas_bbn2'  => 0,
            'bea_denkas_swd'   => 0,

            'bea_adm_stnk'     => 0,
            'bea_plat_nomor'   => 0,

            'bea_leges_pkb'    => 0,
            'bea_leges_bbn'    => 0,
            'bea_leges_frm'    => 0,
            'bea_leges_fis'    => 0,
            'bea_leges_fad'    => 0,
            'bea_penning'      => 0,
        ];

        $data_opsen = [
            "no_trn"         => $no_trn,
            "no_polisi"      => $no_polisi,
            'tg_awal_pkb'    => $this->to_dbdate($data_kendaraan->tg_awal_pkb),
            'tg_akhir_pkb'   => $this->to_dbdate($data_kendaraan->tg_akhir_pkb),

            "opsen_bbn1_pok" => 0,
            "opsen_bbn1_den" => 0,

            "opsen_bbn2_pok" => 0,
            "opsen_bbn2_den" => 0,

            "opsen_bbn_tgk1" => 0,
            "opsen_bbn_den1" => 0,

            "opsen_bbn_tgk2" => 0,
            "opsen_bbn_den2" => 0,

            "opsen_pkb_pok"  => $data_kendaraan->opsen_pkb_pok[0],
            "opsen_pkb_den"  => $data_kendaraan->opsen_pkb_den[0],

            "opsen_pkb_tgk1" => $data_kendaraan->opsen_pkb_pok[1],
            "opsen_pkb_den1" => $data_kendaraan->opsen_pkb_den[1],

            "opsen_pkb_tgk2" => $data_kendaraan->opsen_pkb_pok[2],
            "opsen_pkb_den2" => $data_kendaraan->opsen_pkb_den[2],

            "opsen_pkb_tgk3" => $data_kendaraan->opsen_pkb_pok[3],
            "opsen_pkb_den3" => $data_kendaraan->opsen_pkb_den[3],

            "opsen_pkb_tgk4" => $data_kendaraan->opsen_pkb_pok[4],
            "opsen_pkb_den4" => $data_kendaraan->opsen_pkb_den[4],

            "opsen_pkb_tgk5" => $data_kendaraan->opsen_pkb_pok[5],
            "opsen_pkb_den5" => $data_kendaraan->opsen_pkb_den[5],
        ];

        // echo json_encode($data_trn);die();

        $data_t_log_trn = [
            'no_trn'     => $no_trn,
            'no_polisi'  => $no_polisi,
            'tg_daftar'  => date('Y-m-d', strtotime($tg_daftar)),
            'kd_lokasi'  => $kd_lokasi,
            'kd_proses'  => '2 ',
            'kd_status'  => '1 ',
            'jam_proses' => $jam_skrg,
            'term_id'    => $term_id,
            'user_id'    => $this->session->userdata('username'),
        ];

        $data_t_log_trnkb = [
            'no_trn'       => $no_trn,
            'no_polisi'    => $no_polisi,
            'nopol_lama'   => $this->input->post('nopol_lama'),
            'tg_daftar'    => date('Y-m-d', strtotime($tg_daftar)),
            'kd_mohon'     => $data_kendaraan->kd_mohon,
            'kd_proses'    => '2 ',
            'jam_proses'   => $jam_skrg,
            'nm_merek_kb'  => $data_kendaraan->nm_merek_kb,
            'nm_model_kb'  => $data_kendaraan->nm_model_kb,
            'nm_jenis_kb'  => $data_kendaraan->nm_jenis_kb,
            'th_rakitan'   => $this->input->post('th_rakitan'),
            'nilai_jual'   => $data_kendaraan->nilai_jual,
            'tg_akhir_pkb' => $this->to_dbdate($data_kendaraan->tg_akhir_pkb),
            'pkb_pok'      => $data_kendaraan->pok_pkb_akhir,
            'pkb_den'      => $data_kendaraan->den_pkb_akhir,
            'bbn1_pok'     => 0,
            'bbn1_den'     => 0,
            'bbn2_pok'     => 0,
            'bbn2_den'     => 0,
            'swd_pok'      => $total_pok_swd,
            'swd_den'      => $total_den_swd,
        ];

        $data_t_monitor = [
            'no_trn'     => $no_trn,
            'no_polisi'  => $no_polisi,
            'tg_daftar'  => date('Y-m-d', strtotime($tg_daftar)),
            'kd_lokasi'  => $kd_lokasi,
            'kd_upt'     => substr($kd_lokasi, 0, 2),
            'kd_proses'  => '2',
            'tg_proses'  => date('Y-m-d'),
            'jam_proses' => $jam_skrg,
            'jml_pkb'    => $data_kendaraan->tot_pkb_akhir,
            'jml_bbn1'   => 0,
            'jml_bbn2'   => 0,
            'jml_swd'    => $total_akhir_swd,
            'kd_status'  => 1,
        ];
        $data_pemutihan = [
            'no_trn'       => $no_trn,
            'no_polisi'    => $no_polisi,
            'kd_lokasi'    => $kd_lokasi,
            'kd_wilayah'   => $this->input->post('kd_wilayah', true),
            'tg_awal_pkb'  => $this->to_dbdate($data_kendaraan->tg_akhir_pkb),
            'tg_akhir_pkb' => $this->to_dbdate($data_kendaraan->tg_akhir_pkb_yad),
            'tg_awal_jr'   => $this->to_dbdate($data_kendaraan->tg_akhir_jr),
            'tg_akhir_jr'  => $this->to_dbdate($data_kendaraan->tg_akhir_jr_yad),
            'tg_tetap'     => date('Y-m-d'),
            'kd_mohon'     => $data_kendaraan->kd_mohon,
            'jumlah_pkb'   => $data_kendaraan->pok_pkb_akhir,
            'jumlah_swd'   => $total_pok_swd,
        ];

        if ($data_kendaraan->d_tgl > 730) {
            $this->model_samkel->tambah_data_t_monitor($data_t_monitor);
            $this->model_samkel->tambah_data_t_trnkb($data_trn);
            $this->model_samkel->tambah_data_t_log_trn($data_t_log_trn);
            $this->model_samkel->tambah_data_t_log_trnkb($data_t_log_trnkb);
            $this->model_samkel->tambah_data_cweb_t_opsen($data_opsen);
            $this->model_samkel->tambah_data_pemutihan($data_pemutihan);

        } else {
            $this->model_samkel->tambah_data_t_monitor($data_t_monitor);
            $this->model_samkel->tambah_data_t_trnkb($data_trn);
            $this->model_samkel->tambah_data_t_log_trn($data_t_log_trn);
            $this->model_samkel->tambah_data_t_log_trnkb($data_t_log_trnkb);
            $this->model_samkel->tambah_data_cweb_t_opsen($data_opsen);
        }
        $data_kendaraan->no_trn                              = $no_trn;
        $data_kendaraan->no_notice                           = $no_notice;
        $data_kendaraan->data_penetapan                      = $data_trn;
        $data_kendaraan->data_penetapan['tg_awal_pkb_baru']  = $this->to_dbdate($data_kendaraan->tg_akhir_pkb);
        $data_kendaraan->data_penetapan['tg_akhir_pkb_baru'] = $this->to_dbdate($data_kendaraan->tg_akhir_pkb_yad);
        $data_kendaraan->data_penetapan['tg_awal_jr_baru']   = $this->to_dbdate($data_kendaraan->tg_akhir_jr);
        $data_kendaraan->data_penetapan['tg_akhir_jr_baru']  = $this->to_dbdate($data_kendaraan->tg_akhir_jr_yad);
        // echo json_encode($data_kendaraan);die();
        $this->successResponse($data_kendaraan, "Berhasil Melakukan Penetapan");
    }

    public function bayar()
    {
        $no_polisi = $this->input->post('nopol');

        $no_trn    = $this->input->post('no_trn');
        $no_notice = $this->session->userdata('kd_lokasi') . " " . $this->input->post('nomor_notice');
        $log_trnkb = $this->model_samkel->get_log_trnkb_lokal($no_polisi, $no_trn);

        if (empty($log_trnkb)) {
            $this->session->set_flashdata('gagal', 'Log Transaksi sebelumnya tidak ditemukan');
            redirect('pembayaran');
        }

        $this->db_conn->trans_begin();
        try {
            $this->model_samkel->tambahDataPembayaran($log_trnkb);
            sleep(2);

            $this->model_samkel->tambahDataNotice($log_trnkb);

            $this->db_conn->trans_commit();
        } catch (Exception $e) {
            // Rollback transaction if any operation fails
            $this->db_conn->trans_rollback();
            $this->errorResponse("Gagal menyimpan ke database", $e->getMessage());
            // Error message or handling
        }

        $data_t_monitor = [
            'kd_proses' => '4',
            'tg_bayar'  => date('Y-m-d'),
        ];
        $this->model_samkel->update_t_monitor($no_trn, $no_polisi, $data_t_monitor);

        $t_trnkb = $this->model_penetapan->get_data_trnkb_by_no_trn($no_trn)->row();
        $opsen   = $this->model_penetapan->get_data_opsen_by_no_trn($no_trn)->row();

        $t_mstkb           = $this->model_penetapan_samsat_induk->t_mstkb($no_polisi)->row();
        $t_no_hp           = $this->model_penetapan_samsat_induk->t_no_hp($no_polisi)->row();
        $t_izin_ang        = $this->model_penetapan->t_izin_ang($no_polisi)->row();
        $t_izin_ang_induk  = $this->model_penetapan_samsat_induk->t_izin_ang($no_polisi)->row();
        $t_wilayah         = $this->model_penetapan->t_wilayah($t_trnkb->kd_wilayah)->row();
        $t_wilayahList     = $this->model_penetapan->t_wilayah();
        $t_plat            = $this->model_penetapan->t_plat($t_trnkb->kd_plat)->row();
        $t_platlist        = $this->model_penetapan->t_plat();
        $t_bbm             = $this->model_penetapan->t_bbm($t_trnkb->kd_bbm)->row();
        $t_bbmList         = $this->model_penetapan->t_bbm();
        $t_fungsikb        = $this->model_penetapan->t_fungsikb($t_trnkb->kd_fungsi)->row();
        $t_fungsikbList    = $this->model_penetapan->t_fungsikb();
        $t_jen_milik       = $this->model_penetapan->t_jen_milik($t_trnkb->kd_jen_milik)->row();
        $t_jen_milikList   = $this->model_penetapan->t_jen_milik();
        $t_progresif_induk = $this->model_penetapan_samsat_induk->t_progresif($no_polisi)->row();
        $t_nm_lokasi       = $this->model_penetapan->get_nm_lokasi_by_kd_lokasi($t_trnkb->kd_lokasi)->row();
        $t_tera            = $this->model_penetapan->get_cap_tera($no_trn, $no_polisi)->row();

        $bea_opsen_pkb_pok = $opsen->opsen_pkb_pok + $opsen->opsen_pkb_tgk1 + $opsen->opsen_pkb_tgk2 + $opsen->opsen_pkb_tgk3 + $opsen->opsen_pkb_tgk4 + $opsen->opsen_pkb_tgk5;
        $bea_opsen_pkb_den = $opsen->opsen_pkb_den + $opsen->opsen_pkb_den1 + $opsen->opsen_pkb_den2 + $opsen->opsen_pkb_den3 + $opsen->opsen_pkb_den4 + $opsen->opsen_pkb_den5;
        $bea_opsen_pkb     = $bea_opsen_pkb_pok + $bea_opsen_pkb_den;

        $bea_pkb_pok = $t_trnkb->bea_pkb_pok + $t_trnkb->bea_pkb_tgk1 + $t_trnkb->bea_pkb_tgk2 + $t_trnkb->bea_pkb_tgk3 + $t_trnkb->bea_pkb_tgk4 + $t_trnkb->bea_pkb_tgk5;
        $bea_pkb_den = $t_trnkb->bea_pkb_den + $t_trnkb->bea_pkb_den1 + $t_trnkb->bea_pkb_den2 + $t_trnkb->bea_pkb_den3 + $t_trnkb->bea_pkb_den4 + $t_trnkb->bea_pkb_den5;
        $bea_pkb     = $bea_pkb_pok + $bea_pkb_den;

        $bea_swdkllj_pok = $t_trnkb->bea_swdkllj_pok + $t_trnkb->bea_swdkllj_tgk1 + $t_trnkb->bea_swdkllj_tgk2 + $t_trnkb->bea_swdkllj_tgk3 + $t_trnkb->bea_swdkllj_tgk4;
        $bea_swdkllj_den = $t_trnkb->bea_swdkllj_den + $t_trnkb->bea_swdkllj_den1 + $t_trnkb->bea_swdkllj_den2 + $t_trnkb->bea_swdkllj_den3 + $t_trnkb->bea_swdkllj_den4;
        $bea_swdkllj     = $bea_swdkllj_pok + $bea_swdkllj_den;

        $total_pokok     = $bea_pkb_pok + $bea_opsen_pkb_pok + $bea_swdkllj_pok + $t_trnkb->bea_adm_stnk + $t_trnkb->bea_plat_nomor;
        $total_denda     = $bea_pkb_den + $bea_opsen_pkb_den + $bea_swdkllj_den;
        $total_penetapan = $bea_pkb + $bea_opsen_pkb + $bea_swdkllj + $t_trnkb->bea_adm_stnk + $t_trnkb->bea_plat_nomor;

        $ttd_dirlantas = $this->model_penetapan->get_ttd_notice('TTD-DIRLANTAS')->row();
        $ttd_kacab_jr  = $this->model_penetapan->get_ttd_notice('TTD-KACABJR')->row();
        $ttd_kaban     = $this->model_penetapan->get_ttd_notice('TTD-KADISPENDA')->row();

        $qr_nopol_code = "http://jambisamsat.net/infokb.php?no_polisi=$no_polisi";
        $qr_nopol      = $this->createQrNopol($qr_nopol_code, $no_polisi);

        // buat ke pdf

        $parts_no_trn = explode("/", $t_trnkb->no_trn);

        $rawDate = $parts_no_trn[count($parts_no_trn) - 1]; // Assuming the date is always the last part

        // Reformat the date from yyyymmdd to ddmmyyyy
        $formattedDate = substr($rawDate, 6, 2) . substr($rawDate, 4, 2) . substr($rawDate, 0, 4);

        $no_urut     = $parts_no_trn[0] . "/" . $formattedDate;
        $data_notice = [
            'user_id'           => $this->session->userdata('nama_lengkap'),
            'no_polisi'         => $no_polisi,
            'nopol_lama'        => $t_trnkb->nopol_lama,
            'nm_pemilik'        => $t_trnkb->nm_pemilik,
            'al_pemilik'        => $t_trnkb->al_pemilik,
            'nik_pemilik'       => $t_trnkb->no_ktp ?? $t_izin_ang->no_izin_ang ?? "-",
            'no_hp_pemilik'     => $t_no_hp->no_hp ?? "-",
            'nm_merek_kb'       => $t_trnkb->nm_merek_kb,
            'nm_model_kb'       => $t_trnkb->nm_model_kb,
            'nm_jenis_kb'       => $t_trnkb->nm_jenis_kb,
            'nm_plat'           => $t_plat->nm_plat,
            'nm_bbm'            => $t_bbm->nm_bbm,
            'th_buatan'         => $t_trnkb->th_buatan,
            'th_rakitan'        => $t_trnkb->th_rakitan,
            'jumlah_cc'         => $t_trnkb->jumlah_cc . ($t_trnkb->kd_bbm == 5 ? ' kWh' : ' cc'),
            'jumlah_sumbu'      => $t_trnkb->jumlah_sumbu,
            'warna_kb'          => $t_trnkb->warna_kb,
            'no_chasis'         => $t_trnkb->no_chasis,
            'no_mesin'          => $t_trnkb->no_mesin,
            'tg_tetap'          => $t_trnkb->tg_tetap,
            'no_bpkb'           => $t_trnkb->no_bpkb,
            'kd_lokasi'         => $t_trnkb->kd_lokasi,
            'no_trn'            => $t_trnkb->no_trn,
            'no_urut'           => $no_urut,
            'no_kohir'          => $t_trnkb->no_kohir,
            'no_skum'           => "",
            'no_daftar'         => $t_trnkb->no_daftar,
            't_bbm'             => $t_bbm,
            'nm_lokasi'         => $t_nm_lokasi->nm_lokasi,
            'cap_tera'          => $t_tera->cap_tera,

            'tg_awal_stnk'      => $t_trnkb->tg_awal_stnk,
            'tg_akhir_stnk'     => $t_trnkb->tg_akhir_stnk,
            'tg_awal_pkb'       => $t_trnkb->tg_awal_pkb,
            'tg_akhir_pkb'      => $t_trnkb->tg_akhir_pkb,
            'tg_awal_jr'        => $t_trnkb->tg_awal_jr,
            'tg_akhir_jr'       => $t_trnkb->tg_akhir_jr,

            'tg_tetap'          => $t_trnkb->tg_tetap,
            'user_id_tetap'     => $t_trnkb->user_id_tetap,
            'user_id_korektor'  => $t_trnkb->user_id_korektor,

            'bea_bbn_pok'       => 0,
            'bea_bbn_den'       => 0,
            'bea_bbn'           => 0,

            'bea_pkb_pok'       => $bea_pkb_pok,
            'bea_pkb_den'       => $bea_pkb_den,
            'bea_pkb'           => $bea_pkb,

            'bea_adm_stnk'      => $t_trnkb->bea_adm_stnk,
            'bea_plat_nomor'    => $t_trnkb->bea_plat_nomor,

            'bea_swdkllj_pok'   => $bea_swdkllj_pok,
            'bea_swdkllj_den'   => $bea_swdkllj_den,
            'bea_swdkllj'       => $bea_swdkllj,

            'bea_opsen_bbn_pok' => 0,
            'bea_opsen_bbn_den' => 0,
            'bea_opsen_bbn'     => 0,

            'bea_opsen_pkb_pok' => $bea_opsen_pkb_pok,
            'bea_opsen_pkb_den' => $bea_opsen_pkb_den,
            'bea_opsen_pkb'     => $bea_opsen_pkb,

            'total_pokok'       => $total_pokok,
            'total_denda'       => $total_denda,
            'total_penetapan'   => $total_penetapan,

            'ttd_dirlantas'     => $ttd_dirlantas,
            'ttd_kacabjr'       => $ttd_kacab_jr,
            'ttd_kaban'         => $ttd_kaban,
            'jam_skrg'          => date("H:i:s"),
        ];

        //   $this->load->view('page/samkelopsen/notice', $data_notice, true);
        $html               = $this->load->view('page/samkelopsen/notice', $data_notice, true);
        $timestamp          = time();
        $no_polisi_no_space = str_replace(' ', '', $data_notice['no_polisi']);
        $file_pdf           = 'notice_' . $timestamp . '_' . $no_polisi_no_space;
        $pdfPath            = 'kutipan/' . $file_pdf . '.pdf';
        $this->makePDF($html, $pdfPath);
        $baseURL = base_url();
        $pdfURL  = $baseURL . $pdfPath;

        $printer_id = $this->session->userdata('printer_id');

        $statusPrinter = $this->cekStatusPrinter($printer_id);
        if (! $statusPrinter) {
            $this->session->set_flashdata('error', 'Printer tidak tersedia');
            redirect('samkelopsen');
        }

        $this->model_printer->updateStatus($printer_id, 1, $pdfURL);

        // $data_t_cetak = [
        //     'no_trn' => $no_trn,
        //     'kd_lokasi' => $this->session->userdata('kd_lokasi'),
        //     'no_polisi' => $no_polisi,
        //     'tg_daftar' => $this->input->post('tgl_daftar', true),
        //     'tg_awal_pkb' => $this->input->post('tg_awal_pkb_baru', true),
        //     'tg_akhir_pkb' => $this->input->post('tg_akhir_pkb_baru', true),
        //     'tg_cetak' => date('Y-m-d'),
        //     'no_notice' => $no_notice,
        //     'user_id' => $this->session->userdata('username'),
        //     'file_path' => $pdfURL,
        // ];

        // $this->model_samkel->saveOrUpdateCetak($data_t_cetak);

        $this->session->set_flashdata('info', 'Berhasil cetak notice');
        redirect('samkelopsen');
    }

    public function makePDF($html, $filename)
    {
        try {
            // $height = 76;
            // $width = 216;
            $mpdf = new Mpdf\Mpdf([
                'format'        => [213, 80],
                'margin_left'   => 0,
                'margin_right'  => 0,
                'margin_top'    => 0,
                'margin_bottom' => 0,
                'margin_header' => 0,
                'margin_footer' => 0,
                'default_font'  => 'FreeSans',

            ]);

            // $mpdf->SetWatermarkText('SAMSAT PROVINSI JAMBI', 0.1); // The second argument sets the opacity
            // $mpdf->showWatermarkText = true;
            // $mpdf->watermark_font = 'DejaVuSansCondensed'; // Use a standard font
            // $mpdf->watermarkTextAlpha = 0.1;

            // $mpdf->SetWatermarkImage('https://samkel.jambisamsat.net/images/pemprov-jambi.png', 0.15, 8, "", true, );
            // $mpdf->showWatermarkImage = true;

            // $mpdf->AddPage('P', [$width, $height]);
            $mpdf->SetDisplayMode('fullpage');
            $mpdf->WriteHTML($html);
            $mpdf->Output($filename, 'F');

        } catch (\Exception $e) {
            echo 'Caught exception: ', $e->getMessage(), "\n";
        }
    }

    public function get_kendaraan($nopol)
    {

        if ($nopol) {
            $no_polisi = $nopol;
        } else {
            $no_polisi = 'BH ' . $this->input->post('no_polisi') . ' ' . $this->input->post('seri');
        }

        $data_gateway = $this->getDataFromERI($no_polisi);
        // echo json_encode($data_gateway);die();

        if ($data_gateway == null) {
            $this->session->set_flashdata('gagal', 'Tidak dapat terknokesi dengan ERI Kepolisian!!!');
            redirect('samkelopsen');
        }
        if ($data_gateway->status == 0 || $data_gateway->status == '0') {
            $this->session->set_flashdata('gagal', 'Maaf kendaraan belum didaftarkan di kepolisian!!!');
            redirect('samkelopsen');
        }

        if ($data_gateway->kd_mohon != "2") {
            $this->session->set_flashdata('gagal', 'Layanan Samsat Tahunan Hanya Melayani Kode Mohon 2 !');
            redirect('samkelopsen');
        }

        if ($data_gateway->cetak_stnk) {
            $this->session->set_flashdata('gagal', 'Kendaraan Sudah Harus Perpanjang Masa STNK.Samsat Tahunan Tidak Melayani Perpanjangan STNK');
            redirect('samkelopsen');
        }

        // TO DO
        // Cek Apakah Perpanjang STNK

        $tg_daftar = strtotime($data_gateway->tg_data);

        $tg_akhir_stnk = strtotime($data_gateway->tg_akhir_stnk);

        // Mendapatkan tanggal 3 bulan setelah tanggal daftar
        $tiga_bulan_setelah_daftar = strtotime('+3 months', $tg_daftar);

        if ($tg_daftar >= $tg_akhir_stnk || $tiga_bulan_setelah_daftar >= $tg_akhir_stnk) {
            // Jika tanggal akhir STNK lebih besar dari tanggal daftar
            // atau jika 3 bulan setelah tanggal daftar lebih besar dari tanggal akhir STNK
            // maka validasi gagal
            $this->session->set_flashdata('gagal', 'Kendaraan Sudah Harus Perpanjang Masa STNK.Samsat Tahunan Tidak Melayani Perpanjangan STNK');
            redirect('samkelopsen');
        }

        $t_mstkb_induk    = $this->model_penetapan_samsat_induk->t_mstkb($data_gateway->no_polisi)->row();
        $t_trnkb_terakhir = $this->model_samkel->getDataTransaksiTerakhir($no_polisi);
        // echo json_encode($t_mstkb_induk);die();

        if (empty($t_mstkb_induk)) {
            $t_kec = null;
        } else {
            $t_kec = $this->model_penetapan_samsat_induk->t_kec_by_kd_wilayah($t_mstkb_induk->kd_wilayah)->result();
        }

        $year = date("Y");

        if (empty($t_mstkb_induk->kd_wilayah)) {

            $this->session->set_flashdata('gagal', 'Kendaraan dengan no polisi ini tidak ada di database t_mstkb_induk');
            redirect('samkelopsen');
        }
        $t_wilayah  = $this->model_penetapan_samsat_induk->t_wilayah($t_mstkb_induk->kd_wilayah)->row();
        $t_trf_swd  = $this->model_penetapan_samsat_induk->t_trf_swd($t_mstkb_induk->kd_trf_swdkllj)->row();
        $t_plat     = $this->model_penetapan->t_plat($t_mstkb_induk->kd_plat)->row();
        $t_bbm      = $this->model_penetapan_samsat_induk->t_bbm($t_mstkb_induk->kd_bbm)->row();
        $t_jeniskb  = $this->model_penetapan->t_jeniskb($t_mstkb_induk->kd_jenis_kb)->row();
        $t_fungsikb = $this->model_penetapan->t_fungsikb($t_mstkb_induk->kd_fungsi)->row();

        if (strlen($t_mstkb_induk->kd_jen_milik) == 1) {
            $t_mstkb_induk->kd_jen_milik = "0" . $t_mstkb_induk->kd_jen_milik;
        }

        $t_jen_milik   = $this->model_penetapan->t_jen_milik($t_mstkb_induk->kd_jen_milik)->row();
        $t_blockir     = $this->model_penetapan_samsat_induk->t_blockir($t_mstkb_induk->no_polisi);
        $t_jenis_kb_rk = $this->model_samkel->t_jeniskb();

        $strnmmerekmodel             = $this->escapespecialcharacter($t_mstkb_induk->nm_merek_kb . $t_mstkb_induk->nm_model_kb);
        $data_merekkb_by_merek_model = $this->model_penetapan_samsat_induk->get_data_merekkb_by_strmerekkb($strnmmerekmodel);

        if (empty($t_fungsikb)) {
            $this->session->set_flashdata('gagal', 'Kode fungsi KB tidak ditemukan, silahkan hubungi RK');
            redirect('samkelopsen');
        }

        if (empty($t_plat)) {
            $this->session->set_flashdata('gagal', 'Kode plat tidak ditemukan, silahkan hubungi RK');
            redirect('samkelopsen');
        }

        if (empty($t_jeniskb)) {
            $this->session->set_flashdata('gagal', 'Kode jenis KB tidak ditemukan, silahkan hubungi RK');
            redirect('samkelopsen');
        }

        if (empty($t_bbm)) {
            $this->session->set_flashdata('gagal', 'Kode BBM tidak ditemukan, silahkan hubungi RK');
            redirect('samkelopsen');
        }

        // if (empty($data_merekkb_by_merek_model)) {
        //     $this->session->set_flashdata('gagal', 'Merek KB tidak ditemukan, silahkan hubungi RK');
        //     redirect('samkelopsen');
        // }

        if ($data_gateway->kd_plat == "3") {
            $this->session->set_flashdata('gagal', 'Layanan Samsat Tahunan Bukan Untuk Plat Kuning!!!');
            redirect('samkelopsen');
        }

        $progresif = 0;
        if ($data_gateway->kd_plat == "1") {
            $t_progresif_induk = $this->model_penetapan_samsat_induk->t_progresif($data_gateway->no_polisi)->row();
            $t_progresif_lokal = $this->model_penetapan->t_progresif($data_gateway->no_polisi)->row();
            $is_induk_exist    = true;
            $is_lokal_exist    = true;

            if (empty($t_progresif_induk)) {
                $is_induk_exist = false;
            } else {
                $progresif = $t_progresif_induk->no_urut;
            }

            if (empty($t_progresif_lokal)) {
                $is_lokal_exist = false;
            } else {
                $progresif = $t_progresif_lokal->no_urut;
            }

            // if ($is_induk_exist == false && $is_lokal_exist == false && $t_mstkb_induk->kd_fungsi == '01' && ($t_mstkb_induk->kd_jen_milik == '01' || $t_mstkb_induk->kd_jen_milik == '02')) {
            //     if ($t_jeniskb->kd_jenis_kb == 'R') {
            //         $this->session->set_flashdata('gagal', 'Progresif Data Kendaraan Belum Diset, Mohon Lakukan Setting Kendaraan di RK');
            //         redirect('samkelopsen');
            //     } else {
            //         $progresif = 1;
            //     }
            // }
        } else {
            $progresif = 0;
        }

        $data = [
            'no_polisi'             => $no_polisi,
            'data_gateway'          => $data_gateway,
            't_trnkb_terakhir'      => $t_trnkb_terakhir,
            't_mstkb_induk'         => $t_mstkb_induk,
            't_wilayah'             => $t_wilayah,
            't_kec'                 => $t_kec,
            't_trf_swd'             => $t_trf_swd,
            't_plat'                => $t_plat,
            't_bbm'                 => $t_bbm,
            't_fungsikb'            => $t_fungsikb,
            't_jen_milik'           => $t_jen_milik,
            't_jeniskb'             => $t_jeniskb,
            't_jenis_kb_rk'         => $t_jenis_kb_rk,
            'merekkb_bymerek_model' => $data_merekkb_by_merek_model,
            'progresif'             => $progresif,
            'page'                  => 'detailpenetapan_wizzard',
            'aksi'                  => 'cek',
        ];

        return $data;
    }

    public function gatewayDataPolisi($no_polisi)
    {

        $na = explode(" ", $no_polisi)[0];
        $nb = explode(" ", $no_polisi)[1];
        $nc = explode(" ", $no_polisi)[2];

        $base_url_jambi_samsat = $this->config->item('base_url_jambi_samsat');

        // $url = "http://192.168.0.2/monitoring/api_getway.php/data?na=" . $na . "&nb=" . $nb . "&nc=" . $nc;
        $url = "$base_url_jambi_samsat/monitoring/api_getway.php/data?na=$na&nb=$nb&nc=$nc";

        $response = file_get_contents($url);
        $data     = json_decode($response);

        if (is_array($data)) {
            $data = null;
        } else {
            $data->th_buatan  = $data->th_rakitan;
            $tgldaftar        = $data->tg_data;
            $data->al_pemilik = substr($data->al_pemilik, 0, 80);
        }

        return $data;
    }

    public function getDataFromERI($no_polisi)
    {

        $no_polisi = trim($no_polisi); // Remove any leading or trailing spaces

        // Split the $no_polisi into parts
        $parts = explode(" ", $no_polisi);

                                                   // Assign parts safely with fallback values
        $na = isset($parts[0]) ? $parts[0] : null; // First part
        $nb = isset($parts[1]) ? $parts[1] : null; // Second part
        $nc = isset($parts[2]) ? $parts[2] : null; // Third part

        $base_url_eri = $this->config->item('base_url_eri');
        $username_eri = $this->config->item('username_eri');
        $password_eri = $this->config->item('password_eri');

        $url = "$base_url_eri/webservices/bapenda/pendaftaran.php?nopola=$na&nopolb=$nb&nopolc=$nc&username=$username_eri&password=$password_eri";

        $response = file_get_contents($url);
        if ($response === false) {
            return null;
        }
        $responseData = json_decode($response);
        if (empty($responseData) && isset($responseData[0])) {
            return null;
        }
        $dataEri = $responseData[0];

        if ($dataEri->STATUS == 0) {
            $data = [
                'status'  => $dataEri->STATUS,
                'message' => 'Data kendaraan belum didaftarkan / tidak ditemukan di ERI Kepolisian',
            ];
        } else {
            $data = [
                'status'        => $dataEri->STATUS,
                'kd_mohon'      => $dataEri->KodeJenisPendaftaran,
                'no_polisi'     => $no_polisi,
                'nopol_lama'    => $dataEri->NopolALama . ' ' . $dataEri->NopolBLama . ' ' . $dataEri->NopolCLama,
                'tg_data'       => $dataEri->TglDaftar,
                'no_daftar'     => $dataEri->NoPendaftaran,
                'tg_faktur'     => $dataEri->TglFaktur,

                'nm_pemilik'    => $dataEri->NamaPemilik,
                'al_pemilik'    => substr($dataEri->Alamat, 0, 80),
                'no_ktp'        => $dataEri->NoKTP,
                'no_kk'         => $dataEri->NoKK,
                'no_hp'         => $dataEri->NoHP,
                'nm_wilayah'    => $dataEri->Wilayah,

                'no_bpkb'       => $dataEri->NoBPKB,
                'no_stnk'       => $dataEri->NoRegisterSTNK,
                'nm_jenis_kb'   => $dataEri->JenisKendaraan,
                'warna_kb'      => $dataEri->Warna,
                'jumlah_roda'   => $dataEri->JmlRoda,
                'nm_merek_kb'   => $dataEri->Merk,
                'nm_model_kb'   => $dataEri->Type,
                'jumlah_cc'     => $dataEri->IsiCylinder,
                'jumlah_sumbu'  => $dataEri->JmlSumbu,
                'nm_plat'       => $dataEri->TNKB,
                'nm_bbm'        => $dataEri->BBM,
                'th_buatan'     => $dataEri->TahunPembuatan,
                'th_rakitan'    => $dataEri->TahunPembuatan,
                'no_rangka'     => $dataEri->NoRangka,
                'no_mesin'      => $dataEri->NoMesin,
                'kd_fungsi'     => $dataEri->KodeFungsi,
                'nm_fungsi'     => $dataEri->Fungsi,
                'kd_plat'       => $dataEri->KodeTNKB,
                'cetak_stnk'    => $dataEri->CetakSTNK,
                'tg_awal_stnk'  => $dataEri->TglSTNKLalu,
                'tg_akhir_stnk' => $dataEri->TglSTNK,
            ];

        }

        // echo json_encode($dataEri = $responseData[0]);die();

        return (object) $data;
    }

    public function getDataFromSamkelAPI($no_polisi, $tg_daftar)
    {
        $this->load->library('infopkb');
        $tg_daftar = str_replace("-", "/", date('d-m-Y', strtotime($tg_daftar)));

        $result = $this->infopkb->getInfoPKB($no_polisi, $tg_daftar);

        $data = (object) $result;

        // Periksa jika terdapat kesalahan permintaan API
        if ($data === false) {
            // Tangani kesalahan permintaan API
            return null;
        }

        // Dekode respons API
        // $data = json_decode($response);

        if (! isset($data) || ! $data->status) {
            return null;
        }

        return $data;
    }

    public function generateQris()
    {

        // Get current time and date
        $currentTime     = time();
        $currentDate     = date('Y-m-d', $currentTime);
        $currentDateTime = date('Y-m-d H:i:s', $currentTime);

                                                         // Calculate expiration time
        $expirationTime     = $currentTime + (120 * 60); // 120 minutes
        $expirationDateTime = date('Y-m-d H:i:s', $expirationTime);

        // Get QRIS login token
        $token = $this->getQrisLoginToken();

        if (! $token) {
            // Handle token retrieval failure
            return $this->errorResponse("Failed to retrieve QRIS login token.");
        }

        // Prepare data for QRIS generation
        $maxCrc        = $this->model_samkel->max_crc();
        $nextCrcNumber = (int) substr($maxCrc['crc'], 2, 7) + 1;
        $newCrc        = '07' . sprintf("%06s", $nextCrcNumber);

        $requestData = [
            'crc'             => $newCrc,
            'id_tagihan'      => $newCrc,
            'nama'            => $this->input->post('no_polisi', true),
            'nama_produk'     => 'Pajak Kendaraan',
            'nominal'         => $this->input->post('jml_total', true),
            'denda'           => '0',
            'periode'         => $currentDate,
            'buka_transaksi'  => $currentDateTime,
            'tutup_transaksi' => $expirationDateTime,
        ];
        // echo json_encode($requestData);die();

        $base_url_bank_jambi = $this->config->item('base_url_bank_jambi');

        // Set the endpoint URL
        $endpointUrl = "$base_url_bank_jambi/api/Ware9/postQRIS";

        // Set request headers
        $headers = ['Authorization: Bearer ' . $token];

        // Initialize cURL session
        $curl = curl_init();

        // Set cURL options
        curl_setopt($curl, CURLOPT_URL, $endpointUrl);
        curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_POST, true);
        curl_setopt($curl, CURLOPT_POSTFIELDS, $requestData);

        // Execute cURL request
        $result = curl_exec($curl);

        // Check for cURL errors
        if ($result === false) {
            // Handle cURL error
            $errorMessage = curl_error($curl);
            curl_close($curl);
            return $this->errorResponse("cURL Error: $errorMessage");
        }

        // Close cURL session
        curl_close($curl);

        // Decode the JSON response
        $resultData = json_decode($result, true);
        // echo json_encode($result);die();

        // Check for JSON decoding errors
        if ($resultData === null) {
            // Handle JSON decoding error
            return $this->errorResponse("Failed to decode JSON response.", $resultData);
        }

        // Check if QRIS generation was successful
        if (isset($resultData['QRIS'], $resultData['crc'])) {
            // QRIS generation successful
            $this->qr($resultData['QRIS'], $resultData['crc']);
            // Prepare response data
            $responseData = [
                'crc'             => $resultData['crc'],
                'nama'            => $this->input->post('no_polisi', true),
                'nominal'         => $this->input->post('jml_total', true),
                'tutup_transaksi' => $expirationDateTime,
            ];
            $data_t_post_qris = [
                'crc'             => $resultData['crc'],
                'noVA'            => $resultData['noVA'],
                'nama'            => $resultData['nama'],
                'nama_produk'     => $resultData['nama_produk'],
                'nominal'         => $resultData['nominal'],
                'denda'           => $resultData['denda'],
                'periode'         => $resultData['periode'],
                'buka_transaksi'  => $resultData['buka_transaksi'],
                'tutup_transaksi' => $resultData['tutup_transaksi'],
                'kd_lokasi'       => $this->session->userdata('kd_lokasi'),
                'status_bayar'    => 'B',
                'no_trn'          => $this->input->post('no_trn', true),
                'tg_awal_pkb'     => $this->input->post('tg_awal_pkb', true),
                'tg_akhir_pkb'    => $this->input->post('tg_akhir_pkb', true),
                'tg_awal_jr'      => $this->input->post('tg_awal_swdkllj', true),
                'tg_akhir_jr'     => $this->input->post('tg_akhir_swdkllj', true),
                'tg_daftar'       => $this->input->post('tg_daftar', true),
                'user_id'         => $this->session->userdata('username'),
            ];
            // echo json_encode($data_t_post_qris);die();

            $this->model_samkel->tambahdata_qris($data_t_post_qris);
            // Return success response
            return $this->successResponse($responseData);
        } else {
            // Handle QRIS generation failure
            return $this->errorResponse("Failed to generate QRIS. Response: " . print_r($resultData, true));
        }
    }

    public function cekstatuspembayaran()
    {
        $no_polisi = $this->input->post('no_polisi', true);
        $no_trn    = $this->input->post('no_trn', true);

        $status = $this->model_samkel->cek_status_pembayaran($no_polisi, $no_trn);

        if (empty($status)) {
            echo json_encode(['isPaid' => false, 'ket' => 'Data tidak ditemukan']);
            exit;
        }

        if ($status['kd_status'] != '4 ') {
            echo json_encode(['isPaid' => false, 'ket' => 'Belum melakukan pembayaran']);
            exit;
        }

        echo json_encode(['isPaid' => true, 'ket' => 'Sudah Bayar']);
    }

    public function printQRCode()
    {
        $imagePath   = dirname(__DIR__, 2) . "\\qr\\" . $this->input->post('crc') . '.png';
        $qrisLogo    = dirname(__DIR__, 2) . "\\images\\qris_logo_small.png";
        $batas_bayar = $this->input->post('batas_bayar');
        $total       = $this->input->post('total');
        $no_polisi   = $this->input->post('no_polisi');
        try {
            // require_once APPPATH . 'path/to/escpos-php/autoload.php';
            $connector = new Mike42\Escpos\PrintConnectors\WindowsPrintConnector("XP-80C");
            $printer   = new Mike42\Escpos\Printer($connector);
            $printer->setJustification(Mike42\Escpos\Printer::JUSTIFY_CENTER);
            $printer->setTextSize(1, 2.5);
            // Print the QR code image
            $printer->text('Pembayaran PKB ' . $no_polisi . "\n\n");
            $printer->bitImage(Mike42\Escpos\EscposImage::load($qrisLogo));
            $printer->bitImage(Mike42\Escpos\EscposImage::load($imagePath));
            $printer->setTextSize(2, 3);
            $printer->text($total . "\n");
            $printer->setTextSize(1, 1);
            $printer->text('Silahkan Scan QR Code di atas' . "\n");
            $printer->text('QR Code berlaku hingga: ' . $batas_bayar . "\n");

            $printer->cut();
            $printer->close();

            // Set appropriate headers for printing
            // header('Content-Type: application/octet-stream');
            // header('Content-Disposition: attachment; filename="printout.bin"');
            $this->successResponse("Berhasil Cetak QR Code");
        } catch (Exception $e) {
            // Handle any exceptions
            $this->errorResponse($e->getMessage());
        }
    }

    public function cekStatusPrinter($terminalName)
    {
        $status = $this->model_printer->cekStatus($terminalName);
        return $status;
    }

    private function getDataTransaksiTerakhir($no_polisi)
    {
        $query = "SELECT * FROM t_trnkb
				WHERE no_polisi = '$no_polisi' AND tg_bayar IS NOT NULL
            	ORDER BY tg_bayar DESC, no_urut_trn DESC
				LIMIT 1";

        return $this->db_conn->query($query)->row();
    }

    private function format_date($input_date)
    {
        // Parse the input date
        $date = date_create($input_date);

        // Format the date
        $formatted_date = date_format($date, 'Y-m-d');

        return $formatted_date;
    }

    private function to_dbdate($tgl)
    {
        if ($tgl) {
            list($d, $m, $y) = explode("/", $tgl);
            $tgl             = "$y-$m-$d";
        }
        return $tgl;
    }

    private function to_date($s)
    {
        list($d, $m, $y) = preg_split('/[-\/]/', $s);
        if (checkdate($m, $d, $y)) {
            return mktime(0, 0, 0, $m, $d, $y);
        } else {
            return false;
        }
    }

    public function carikodemerk()
    {
        echo $this->model_penetapan->cari_kode_merk();
    }

    public function cariKodeJenisKB()
    {
        $nm_jenis_kb = $this->input->post('nm_jenis_kb');

        if (
            strpos($nm_jenis_kb, "SPD") !== false ||
            strpos($nm_jenis_kb, "SEPEDA") !== false ||
            strpos($nm_jenis_kb, "MOTOR") !== false ||
            strpos($nm_jenis_kb, "MTR") !== false ||
            strpos($nm_jenis_kb, "SOLO") !== false
        ) {
            $nm_jenis_kb = "SEPEDA MOTOR";
        }

        if (strpos($nm_jenis_kb, "LIGHT TRUCK") !== false) {
            $nm_jenis_kb = "LIGHT TRUCK";
        } else {
            if (strpos($nm_jenis_kb, "TRUCK") !== false || strpos($nm_jenis_kb, "TRONTON") !== false) {
                $nm_jenis_kb = "TRUCK";
            }
        }

        if (strpos($nm_jenis_kb, "MICROBUS") !== false) {
            $nm_jenis_kb = "MIKROBUS";
        }

        if (strpos($nm_jenis_kb, "PICK UP") !== false) {
            $nm_jenis_kb = "PICK UP";
        }

        $data_db = $this->model_penetapan->getKodejeniskb($nm_jenis_kb)->row();

        $data = [
            'kd_jenis_kb' => $data_db->kd_jenis_kb,
        ];

        echo json_encode($data);
    }
    public function getKodeTarifSWDKLLJ($kd_plat, $jumlah_cc, $nm_jenis_kb)
    {
        $spd_motor = null;

        if (
            strpos($nm_jenis_kb, "SPD") !== false ||
            strpos($nm_jenis_kb, "SEPEDA") !== false ||
            strpos($nm_jenis_kb, "MOTOR") !== false ||
            strpos($nm_jenis_kb, "MTR") !== false ||
            strpos($nm_jenis_kb, "SOLO") !== false
        ) {
            $spd_motor = "SEPEDA MOTOR";
        }

        if (
            strpos($nm_jenis_kb, "AMBULANCE") !== false ||
            strpos($nm_jenis_kb, "DAMKAR") !== false ||
            strpos($nm_jenis_kb, "MOBIL JENAZAH") !== false ||
            ($spd_motor != null && 50 >= $jumlah_cc && $jumlah_cc > 0)
        ) {
            return 'A';
        }

        if (strpos($nm_jenis_kb, "ALAT BERAT") !== false) {
            return 'B';
        }

        if (
            strpos($nm_jenis_kb, "MINIBUS R3") !== false ||
            ($spd_motor != null && 250 >= $jumlah_cc && $jumlah_cc > 50)
        ) {
            return 'C1';
        }

        if ($spd_motor != null && $jumlah_cc > 250) {
            return 'C2';
        }

        if (
            strpos($nm_jenis_kb, "SEDAN") !== false ||
            strpos($nm_jenis_kb, "JEEP") !== false ||
            (strpos($nm_jenis_kb, "MINIBUS") !== false && $kd_plat != "2") ||
            (strpos($nm_jenis_kb, "PICK UP") !== false && $jumlah_cc <= 2400)
        ) {
            return 'DP';
        }

        if ((strpos($nm_jenis_kb, "SEDAN") !== false && $kd_plat == "2" && $jumlah_cc <= 1600) ||
            (strpos($nm_jenis_kb, "MINIBUS") !== false && $kd_plat == "2" && $jumlah_cc <= 1600)
        ) {
            return 'DU';
        }

        if (
            strpos($nm_jenis_kb, "MICRO BUS") !== false || strpos($nm_jenis_kb, "MICROBUS") !== false ||
            (strpos($nm_jenis_kb, "BUS") !== false && $kd_plat != "2")
        ) {
            return 'EP';
        }

        if ((strpos($nm_jenis_kb, "SEDAN") !== false && $kd_plat == "2" && $jumlah_cc > 1600) ||
            (strpos($nm_jenis_kb, "MINIBUS") !== false && $kd_plat == "2" && $jumlah_cc > 1600) ||
            ((strpos($nm_jenis_kb, "MICRO BUS") !== false || strpos($nm_jenis_kb, "MICROBUS") !== false) && $kd_plat == "2") ||
            (strpos($nm_jenis_kb, "BUS") !== false && $kd_plat == "2")
        ) {
            return 'EU';
        }

        if ((strpos($nm_jenis_kb, "PICK UP") !== false && $jumlah_cc > 2400) ||
            strpos($nm_jenis_kb, "TRUCK") !== false
        ) {
            return 'F';
        }
    }

    public function getKodeJenisKB($nm_jenis_kb)
    {
        if (
            strpos($nm_jenis_kb, "SPD") !== false ||
            strpos($nm_jenis_kb, "SEPEDA") !== false ||
            strpos($nm_jenis_kb, "MOTOR") !== false ||
            strpos($nm_jenis_kb, "MTR") !== false ||
            strpos($nm_jenis_kb, "SCOOTER") !== false ||
            strpos($nm_jenis_kb, "SOLO") !== false
        ) {
            $nm_jenis_kb = "SEPEDA MOTOR";
        }

        if (strpos($nm_jenis_kb, "LIGHT TRUCK") !== false) {
            $nm_jenis_kb = "LIGHT TRUCK";
        } else {
            if (strpos($nm_jenis_kb, "TRUCK") !== false || strpos($nm_jenis_kb, "TRONTON") !== false) {
                $nm_jenis_kb = "TRUCK";
            }
        }

        if (strpos($nm_jenis_kb, "MINIBUS") !== false) {
            $nm_jenis_kb = "MINIBUS";
        }

        if (strpos($nm_jenis_kb, "MICROBUS") !== false) {
            $nm_jenis_kb = "MIKROBUS";
        }

        if (strpos($nm_jenis_kb, "PICK UP") !== false) {
            $nm_jenis_kb = "PICK UP";
        }

        $data = $this->CI->model_penetapan->getKodejeniskb($nm_jenis_kb)->row();
        return $data;
    }

    public function escapespecialcharacter($data)
    {
        $match   = [']', '\\', ';', "'", ',', '.', '/', '~', '`', '=', '(', ')', '-', ' ', '+'];
        $replace = ['', '', '', '', '', '', '', '', '', '', '', '', '', '', ''];
        $data    = str_replace($match, $replace, $data);

        return $data;
    }

    public function getQrisLoginToken()
    {
        $data_login = [
            'username' => $this->config->item('username_qris_bank_jambi'),
            'password' => $this->config->item('password_qris_bank_jambi'),
        ];
        $base_url_bank_jambi = $this->config->item('base_url_bank_jambi');
        $endpointUrl         = "$base_url_bank_jambi/api/Ware9/login";

        $curl = curl_init();

        // prod
        // curl_setopt($curl, CURLOPT_URL, 'http://183.91.87.162:4446/api/Ware9/login');

        // dev
        curl_setopt($curl, CURLOPT_URL, $endpointUrl);
        //curl_setopt($curl, CURLOPT_HTTPHEADER, $header);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($curl, CURLOPT_POST, true);
        curl_setopt($curl, CURLOPT_POSTFIELDS, $data_login);
        $result = curl_exec($curl);
        curl_close($curl);
        $result = json_decode($result, true);

        if (! isset($result["accessToken"])) {
            return false;
        }
        $waktu    = time();
        $passwor  = $this->config->item('password_qris_bank_jambi');
        $user     = $result['user_login']['username'];
        $password = md5($passwor);
        $token    = $result['accessToken'];
        $tglsk    = date('Y-m-d H:i:s', $waktu);
        //$this->session->set_userdata('token',$token);
        $this->model_penetapan->tambah_adm($user, $password, $token, $tglsk);

        return $token;
    }

    public function qr($kodeqr, $crc)
    {
        if ($kodeqr) {
            $filename = 'qr/' . $crc;
            if (! file_exists($filename)) {
                $this->load->library('ciqrcode');
                $params['data']     = $kodeqr;
                $params['level']    = 'H';
                $params['size']     = 6;
                $params['savename'] = FCPATH . 'qr/' . $crc . ".png";

                return $this->ciqrcode->generate($params);
            }
        }
    }

    public function createQrNopol($kodeqr, $nopol)
    {
        if ($kodeqr) {
            $filename = 'qr/' . $nopol;
            if (! file_exists($filename)) {
                $this->load->library('ciqrcode');
                $params['data']     = $kodeqr;
                $params['level']    = 'H';
                $params['size']     = 6;
                $params['savename'] = FCPATH . 'qr/' . $nopol . ".png";

                return $this->ciqrcode->generate($params);
            }
        }
    }

    public function no_notice_terakhir()
    {
        $result    = $this->model_notice->get_no_notice_terakhir($this->session->userdata('username'), $this->session->userdata('kd_lokasi'));
        $no_notice = 0;
        if (isset($result)) {
            $no_notice = substr($result['no_notice'], 6);
        }
        $next_no_notice = (int) $no_notice + 1;

        // Ensure the number is always 7 digits
        return str_pad($next_no_notice, 7, '0', STR_PAD_LEFT);
    }

    // Helper method to return success response
    private function successResponse($data = null, $message = "Berhasil")
    {
        echo json_encode(['success' => true, 'data' => $data]);
        exit;
    }

    // Helper method to return error response
    private function errorResponse($message, $detail = null)
    {
        echo json_encode(['success' => false, 'error' => $message, 'detail' => $detail]);
        exit;
    }
}
