<?php

defined('BASEPATH') or exit('No direct script access allowed');
class CetakUlang extends CI_Controller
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

        $this->dzconf  = getConfDz();
        $this->db_conn = $this->model_samkel->get_db_conn();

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

        $data_header['page_title'] = "Cetak Ulang Notice";
        $this->pub['config']       = $this->dzconf;
        $this->pub['pagelevel']    = 'ZenixadminController_form_element';
        $this->pub['header']       = $this->load->view('elements/header', $data_header, true);
        $this->pub['page_title']   = $data_header['page_title'];
        $this->pub['sidebar']      = $this->load->view('elements/sidebar', null, true);
        $this->pub['footer']       = $this->load->view('elements/footer', null, true);
        $this->pub['scriptjs']     = $this->load->view('page/cetak-ulang/index_js', $data, true);

        $this->pub['content'] = $this->load->view('page/cetak-ulang/index', $data, true);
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
        $this->pub['scriptjs']   = $this->load->view('page/cetak-ulang/index_js', $data, true);

        $this->pub['content'] = $this->load->view('page/cetak-ulang/input_nopol', $data, true);
        $this->load->view('layout/default', $this->pub);
    }

    public function cekData()
    {
        $no_polisi      = 'BH ' . $this->input->post('no_polisi') . ' ' . $this->input->post('seri');
        $no_notice_baru = $this->input->post('no_notice');

        $data_notice_kendaraan = $this->model_samkel->getDataTransaksiNoticeTerakhir($no_polisi);

        if (! $data_notice_kendaraan) {
            $this->session->set_flashdata('gagal', 'Kendaraan Belum Melakukan Cetak Notice');
            redirect('samkelopsen');
        }
        $no_trn  = $data_notice_kendaraan->no_trn;
        $t_trnkb = $this->model_samkel->getDataTransaksiByNoTrn($no_trn);

        if ($t_trnkb->kd_status != 5) {
            switch ($t_trnkb->kd_status) {
                // case '2 ':
                //     $this->errorResponse("Transaksi Kendaraan Sudah Melakukan Penetapan");
                //     break;
                case '2 ':
                    $this->session->set_flashdata('gagal', 'Kendaraan Belum Melakukan Cetak Notice Kode Status 2');
                    redirect('samkelopsen');
                    break;
                case '3 ':
                    $this->session->set_flashdata('gagal', 'Kendaraan Belum Melakukan Cetak Notice Kode Status 3');
                    redirect('samkelopsen');
                    break;
                case '4 ':
                    $this->session->set_flashdata('gagal', 'Kendaraan Belum Melakukan Cetak Notice Kode Status 4');
                    redirect('samkelopsen');
                    break;

                case '9 ':
                    $this->session->set_flashdata('gagal', 'Transaksi Kendaraan Sudah Selesai Kode Status 9');
                    redirect('samkelopsen');
                    break;
            }
        }

        $opsen = $this->model_penetapan->get_data_opsen_by_no_trn($no_trn)->row();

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

        $data = [
            't_trnkb'           => $t_trnkb,
            't_jen_milik'       => $t_jen_milik,
            't_fungsikb'        => $t_fungsikb,
            't_plat'            => $t_plat,
            't_bbm'             => $t_bbm,
            'bea_opsen_pkb_pok' => $bea_opsen_pkb_pok,
            'bea_opsen_pkb_den' => $bea_opsen_pkb_den,
            'bea_opsen_pkb'     => $bea_opsen_pkb,
            'bea_pkb_pok'       => $bea_pkb_pok,
            'bea_pkb_den'       => $bea_pkb_den,
            'bea_pkb'           => $bea_pkb,
            'bea_swdkllj_pok'   => $bea_swdkllj_pok,
            'bea_swdkllj_den'   => $bea_swdkllj_den,
            'bea_swdkllj'       => $bea_swdkllj,
            'total_pokok'       => $total_pokok,
            'total_denda'       => $total_denda,
            'total_penetapan'   => $total_penetapan,
            'no_notice_baru'    => $no_notice_baru,
        ];
        $data_header['page_title'] = "Cetak Ulang Notice No. " . $no_notice_baru . ' No Polisi ' . $no_polisi;
        $this->pub['config']       = $this->dzconf;
        $this->pub['pagelevel']    = 'ZenixadminController_form_wizard';
        $this->pub['header']       = $this->load->view('elements/header', $data_header, true);
        $this->pub['page_title']   = $data_header['page_title'];
        $this->pub['sidebar']      = $this->load->view('elements/sidebar', null, true);
        $this->pub['footer']       = $this->load->view('elements/footer', null, true);
        $this->pub['content']      = $this->load->view('page/cetak-ulang/cek-data', $data, true);
        $this->load->view('layout/default', $this->pub);
    }

    public function cetak()
    {
        $this->load->library('upload');

        $no_polisi              = $this->input->post('nopol');
        $data_notice_sebelumnya = $this->model_samkel->getDataTransaksiNoticeTerakhir($no_polisi);

        if (! $data_notice_sebelumnya) {
            $this->session->set_flashdata('gagal', 'Kendaraan Belum Melakukan Cetak Notice');
            redirect('CetakUlang');
        }
        $no_trn    = $data_notice_sebelumnya->no_trn;
        $no_notice = $this->session->userdata('kd_lokasi') . " " . $this->input->post('nomor_notice');
        $log_trnkb = $this->model_samkel->get_log_trnkb_lokal($no_polisi, $no_trn);

        $lampiran = '';

        // Handle File Upload
        if (! empty($_FILES['lampiran']['name'])) {
            $config['upload_path']   = './lampiran/'; // Make sure this folder exists
            $config['allowed_types'] = 'jpg|jpeg|png';
            $config['max_size']      = 2048; // 2MB
            $config['file_name']     = 'cetak_ulang_notice_no_' . preg_replace('/[^A-Za-z0-9_-]/', '_', $no_notice);

            $this->upload->initialize($config);

            if ($this->upload->do_upload('lampiran')) {
                $uploadData = $this->upload->data();
                $lampiran   = 'lampiran/' . $uploadData['file_name'];
            } else {
                $this->session->set_flashdata('error', $this->upload->display_errors());
                redirect('CetakUlang');
            }
        }

        $data_notice_baru = [
            'no_notice' => $no_notice,
            'catatan'   => $this->input->post('keterangan') . (! empty($lampiran) ? '-' . $lampiran : ''),
        ];

        $this->model_samkel->tambahDataNoticeCetakUlang($log_trnkb, $data_notice_baru, $data_notice_sebelumnya);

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

            'bea_bbn_pok'       => $bea_bbn_pok,
            'bea_bbn_den'       => $bea_bbn_den,
            'bea_bbn'           => $bea_bbn,

            'bea_pkb_pok'       => $bea_pkb_pok,
            'bea_pkb_den'       => $bea_pkb_den,
            'bea_pkb'           => $bea_pkb,

            'bea_adm_stnk'      => $t_trnkb->bea_adm_stnk,
            'bea_plat_nomor'    => $t_trnkb->bea_plat_nomor,

            'bea_swdkllj_pok'   => $bea_swdkllj_pok,
            'bea_swdkllj_den'   => $bea_swdkllj_den,
            'bea_swdkllj'       => $bea_swdkllj,

            'bea_opsen_bbn_pok' => $bea_opsen_bbn_pok,
            'bea_opsen_bbn_den' => $bea_opsen_bbn_den,
            'bea_opsen_bbn'     => $bea_opsen_bbn,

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

        //   $this->load->view('page/cetak-ulang/notice', $data_notice, true);
        $html               = $this->load->view('page/samkelopsen/notice', $data_notice, true);
        $timestamp          = time();
        $no_polisi_no_space = str_replace(' ', '', $data_notice['no_polisi']);
        $file_pdf           = 'notice_' . $timestamp . '_' . $no_polisi_no_space;
        $pdfPath            = 'kutipan/' . $file_pdf . '.pdf';
        $this->makePDF($html, $pdfPath);
        $baseURL    = base_url();
        $pdfURL     = $baseURL . $pdfPath;
        $printer_id = $this->session->userdata('printer_id');

        $statusPrinter = $this->cekStatusPrinter($printer_id);
        if (! $statusPrinter) {
            $this->session->set_flashdata('error', 'Printer tidak tersedia');
            redirect('CetakUlang');
        }

        $this->model_printer->updateStatus($printer_id, 1, $pdfURL);

        $this->session->set_flashdata('info', 'Berhasil Cetak Ulang Notice');
        redirect('CetakUlang');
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

    public function cekStatusPrinter($terminalName)
    {
        $status = $this->model_printer->cekStatus($terminalName);
        return $status;
    }

    public function escapespecialcharacter($data)
    {
        $match   = [']', '\\', ';', "'", ',', '.', '/', '~', '`', '=', '(', ')', '-', ' '];
        $replace = ['', '', '', '', '', '', '', '', '', '', '', '', '', ''];
        $data    = str_replace($match, $replace, $data);

        return $data;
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
            $no_notice = substr($result['no_notice'], 6) + 1;
        }

        // Ensure the number is always 7 digits
        return str_pad($no_notice, 7, '0', STR_PAD_LEFT);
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
