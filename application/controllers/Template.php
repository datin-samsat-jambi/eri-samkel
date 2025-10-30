<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Template extends CI_Controller
{
    private $dzconf;
    private $pub;
    private $fn;
    public function __construct()
    {
        parent::__construct();
        $this->load->library("Func");
        $this->fn = new Func();
        $this->load->model("model_penetapan");
        $this->load->model("model_penetapan_samsat_induk");
        $this->load->helper('dzconf');
        $this->dzconf = getConfDz();
        date_default_timezone_set('Asia/Jakarta');

    }

    public function index()
    {
        $no_notice = $this->no_notice_terakhir() - 1;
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

        $data_header['page_title'] = "Cetak Ulang Notice";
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
    public function cetakUlang()
    {

        // $no_notice = $this->input->post('no_notice');
        // $no_polisi = $this->input->post('nopol');
        $no_trn = '00002/01.96/201/20250121';
        // $t_notice = $this->model_penetapan->get_latest_data_notice_by_no_polisi($no_polisi)->row();

        // $no_trn = $t_notice->no_trn;
        $t_trnkb   = $this->model_penetapan->get_data_trnkb_by_no_trn($no_trn)->row();
        $opsen     = $this->model_penetapan->get_data_opsen_by_no_trn($no_trn)->row();
        $no_polisi = $t_trnkb->no_polisi;
        $no_notice = $t_trnkb->no_noticepp;
        $year      = date('Y');

        $t_mstkb           = $this->model_penetapan_samsat_induk->t_mstkb($no_polisi)->row();
        $t_no_hp           = $this->model_penetapan_samsat_induk->t_no_hp($no_polisi)->row();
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
        $t_izin_ang        = $this->model_penetapan->t_izin_ang($no_polisi)->row();

        $bea_bbn_pok = $t_trnkb->bea_bbn1_pok + $t_trnkb->bea_bbn2_pok;
        $bea_bbn_den = $t_trnkb->bea_bbn1_den + $t_trnkb->bea_bbn2_den;
        $bea_bbn     = $bea_bbn_pok + $bea_bbn_den;

        $bea_pkb_pok = $t_trnkb->bea_pkb_pok + $t_trnkb->bea_pkb_tgk1 + $t_trnkb->bea_pkb_tgk2 + $t_trnkb->bea_pkb_tgk3 + $t_trnkb->bea_pkb_tgk4 + $t_trnkb->bea_pkb_tgk5;
        $bea_pkb_den = $t_trnkb->bea_pkb_den + $t_trnkb->bea_pkb_den1 + $t_trnkb->bea_pkb_den2 + $t_trnkb->bea_pkb_den3 + $t_trnkb->bea_pkb_den4 + $t_trnkb->bea_pkb_den5;
        $bea_pkb     = $bea_pkb_pok + $bea_pkb_den;

        $bea_opsen_bbn_pok = $opsen->opsen_bbn1_pok + $opsen->opsen_bbn2_pok + $opsen->opsen_bbn_tgk1 + $opsen->opsen_bbn_tgk2;
        $bea_opsen_bbn_den = $opsen->opsen_bbn1_den + $opsen->opsen_bbn2_den + $opsen->opsen_bbn_den1 + $opsen->opsen_bbn_den2;
        $bea_opsen_bbn     = $bea_opsen_bbn_pok + $bea_opsen_bbn_den;

        $bea_opsen_pkb_pok = $opsen->opsen_pkb_pok + $opsen->opsen_pkb_tgk1 + $opsen->opsen_pkb_tgk2 + $opsen->opsen_pkb_tgk3 + $opsen->opsen_pkb_tgk4 + $opsen->opsen_pkb_tgk5;
        $bea_opsen_pkb_den = $opsen->opsen_pkb_den + $opsen->opsen_pkb_den1 + $opsen->opsen_pkb_den2 + $opsen->opsen_pkb_den3 + $opsen->opsen_pkb_den4 + $opsen->opsen_pkb_den5;
        $bea_opsen_pkb     = $bea_opsen_pkb_pok + $bea_opsen_pkb_den;

        $bea_swdkllj_pok = $t_trnkb->bea_swdkllj_pok + $t_trnkb->bea_swdkllj_tgk1 + $t_trnkb->bea_swdkllj_tgk2 + $t_trnkb->bea_swdkllj_tgk3 + $t_trnkb->bea_swdkllj_tgk4;
        $bea_swdkllj_den = $t_trnkb->bea_swdkllj_den + $t_trnkb->bea_swdkllj_den1 + $t_trnkb->bea_swdkllj_den2 + $t_trnkb->bea_swdkllj_den3 + $t_trnkb->bea_swdkllj_den4;
        $bea_swdkllj     = $bea_swdkllj_pok + $bea_swdkllj_den;

        $total_pokok     = $bea_bbn_pok + $bea_opsen_bbn_pok + $bea_pkb_pok + $bea_opsen_pkb_pok + $bea_swdkllj_pok + $t_trnkb->bea_adm_stnk + $t_trnkb->bea_plat_nomor;
        $total_denda     = $bea_bbn_den + $bea_opsen_bbn_den + $bea_pkb_den + $bea_opsen_pkb_den + $bea_swdkllj_den;
        $total_penetapan = $bea_bbn + $bea_opsen_bbn + $bea_pkb + $bea_opsen_pkb + $bea_swdkllj + $t_trnkb->bea_adm_stnk + $t_trnkb->bea_plat_nomor;

        $ttd_dirlantas = $this->model_penetapan->get_ttd_notice('TTD-DIRLANTAS')->row();
        $ttd_kacab_jr  = $this->model_penetapan->get_ttd_notice('TTD-KACABJR')->row();
        $ttd_kaban     = $this->model_penetapan->get_ttd_notice('TTD-KADISPENDA')->row();
        // echo json_encode($ttd_kaban);die();

        $parts_no_trn = explode("/", $t_trnkb->no_trn);

        $rawDate = $parts_no_trn[count($parts_no_trn) - 1]; // Assuming the date is always the last part

        // Reformat the date from yyyymmdd to ddmmyyyy
        $formattedDate = substr($rawDate, 6, 2) . substr($rawDate, 4, 2) . substr($rawDate, 0, 4);

        $no_urut = $parts_no_trn[0] . "/" . $formattedDate;

        // buat ke pdf

        $data_notice = [
            'user_id'           => $this->session->userdata('user_id'),
            'no_polisi'         => $no_polisi,
            'kd_mohon'          => $t_trnkb->kd_mohon,
            'nopol_lama'        => $t_trnkb->nopol_lama,
            'nm_pemilik'        => $t_trnkb->nm_pemilik,
            'al_pemilik'        => $t_trnkb->al_pemilik,
            'nik_pemilik'       => $t_trnkb->no_ktp ?? $t_izin_ang->no_izin_ang ?? "-",
            'no_hp_pemilik'     => $t_no_hp->no_hp ?? "-",
            'nm_jen_milik'      => $t_jen_milik->nm_jen_milik,
            'nm_merek_kb'       => $t_trnkb->nm_merek_kb,
            'nm_model_kb'       => $t_trnkb->nm_model_kb,
            'nm_jenis_kb'       => $t_trnkb->nm_jenis_kb,
            'nm_plat'           => $t_plat->nm_plat,
            'nm_bbm'            => $t_bbm->nm_bbm,
            'th_buatan'         => $t_trnkb->th_buatan,
            'th_rakitan'        => $t_trnkb->th_rakitan,
            'jumlah_cc'         => $t_trnkb->jumlah_cc,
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

            'bea_bbn_pok'       => $bea_bbn_pok,
            'bea_bbn_den'       => $bea_bbn_den,
            'bea_bbn'           => $bea_bbn,

            'bea_pkb_pok'       => $bea_pkb_pok,
            'bea_pkb_den'       => $bea_pkb_den,
            'bea_pkb'           => $bea_pkb,

            'bea_opsen_bbn_pok' => $bea_opsen_bbn_pok,
            'bea_opsen_bbn_den' => $bea_opsen_bbn_den,
            'bea_opsen_bbn'     => $bea_opsen_bbn,

            'bea_opsen_pkb_pok' => $bea_opsen_pkb_pok,
            'bea_opsen_pkb_den' => $bea_opsen_pkb_den,
            'bea_opsen_pkb'     => $bea_opsen_pkb,

            'bea_adm_stnk'      => $t_trnkb->bea_adm_stnk,
            'bea_plat_nomor'    => $t_trnkb->bea_plat_nomor,

            'bea_swdkllj_pok'   => $bea_swdkllj_pok,
            'bea_swdkllj_den'   => $bea_swdkllj_den,
            'bea_swdkllj'       => $bea_swdkllj,

            'total_pokok'       => $total_pokok,
            'total_denda'       => $total_denda,
            'total_penetapan'   => $total_penetapan,

            'jam_skrg'          => date("H:i:s"),

            'ttd_dirlantas'     => $ttd_dirlantas,
            'ttd_kacabjr'       => $ttd_kacab_jr,
            'ttd_kaban'         => $ttd_kaban,

        ];

        $html = $this->load->view('page/samkelopsen/notice', $data_notice, true);
        $this->makePDF($html, 'output.pdf');
        // $this->load->view('page/samkelopsen/sample-notice', $data_notice);

        // $this->load->view('index', $data);
    }

    public function makePDF($html, $filename)
    {
        try {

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

            // $mpdf->AddPage('P', [$width, $height]);
            $mpdf->SetDisplayMode('fullpage');
            $mpdf->WriteHTML($html);
            $mpdf->Output($filename, 'I');

        } catch (\Exception $e) {
            echo 'Caught exception: ', $e->getMessage(), "\n";
        }
    }
}