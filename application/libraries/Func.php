<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Func
{
    protected $CI;

    public function __construct()
    {

        $this->CI = &get_instance();

        $this->CI->load->model("model_penetapan");
        $this->CI->load->model("model_samkel");
        $this->CI->load->model("model_penetapan_samsat_induk");
        $this->CI->load->model("model_user");
        // $this->CI->load->model("Model_samkel");

    }

    public function get_kendaraan($nopol, $isGateway = false)
    {

        if ($nopol) {
            $no_polisi = $nopol;
        } else {
            $no_polisi = 'BH ' . $this->CI->input->post('no_polisi') . ' ' . $this->CI->input->post('seri');
        }
        $case_ganpol_input = $this->CI->input->post('case_ganpol');

        $data_gateway = $this->gatewayDataPolisi($no_polisi);
        // print_r($data_gateway);die();
        if (count($data_gateway) == 0) {
            $this->CI->session->set_flashdata('gagal', 'Maaf kendaraan belum didaftarkan di kepolisian!!!');
            redirect('penetapan');
        }

        if ($case_ganpol_input == 'true') {
            $data_gateway['data']->kd_mohon .= ',6';
        }
        $data_gateway['data']->no_polisi = trim($data_gateway['data']->no_polisi);

        $nopol_lama = $data_gateway['data']->nopol_lama;

        $kd_mohon = explode(',', $data_gateway['data']->kd_mohon);

        $case_gateway = false;
        $case_ganpol = false;
        for ($i = 0; $i < count($kd_mohon); $i++) {
            if ($kd_mohon[$i] == '41') {
                $jualbeli = 'block';
                $hibah = 'none';
                $warisan = 'none';
            } else {
                $jualbeli = 'none';
                $hibah = 'none';
                $warisan = 'none';
            }

            if (
                $kd_mohon[$i] == '1' || $kd_mohon[$i] == '31' || $kd_mohon[$i] == '52'
                || $kd_mohon[$i] == '32' || $kd_mohon[$i] == '46' || $kd_mohon[$i] == '55'
            ) {
                $case_gateway = true;
            }
            if ($kd_mohon[$i] == '6') {
                $case_ganpol = true;
            }
        }

        if ($case_ganpol) {
            $t_mstkb_lokal = $this->CI->model_penetapan->t_mstkb($data_gateway['data']->nopol_lama)->row();
            $t_mstkb_induk = $this->CI->model_penetapan_samsat_induk->t_mstkb($data_gateway['data']->nopol_lama)->row();
        } else {
            $t_mstkb_lokal = $this->CI->model_penetapan->t_mstkb($data_gateway['data']->no_polisi)->row();
            $t_mstkb_induk = $this->CI->model_penetapan_samsat_induk->t_mstkb($data_gateway['data']->no_polisi)->row();
        }

        if (empty($t_mstkb_induk)) {
            $t_kec = null;
        } else {
            $t_kec = $this->CI->model_penetapan_samsat_induk->t_kec_by_kd_wilayah($t_mstkb_induk->kd_wilayah)->result();
        }

        if (empty($t_mstkb_induk) && empty($t_mstkb_lokal)) {
            $case_gateway = true;
        }

        $year = date("Y");
        // $t_wilayah_all = $this->CI->model_penetapan->t_wilayah()->result();
        // $t_jen_milik_all = $this->CI->model_penetapan->t_jen_milik()->result();
        // $t_fungsikb_all = $this->CI->model_penetapan->t_fungsikb()->result();
        // $t_plat_all = $this->CI->model_penetapan->t_plat()->result();

        $t_trnkb = $this->CI->model_penetapan->get_data_trnkb($year, $no_polisi)->row();

        if ($t_trnkb) {
            if ($t_trnkb->kd_status == "2 ") {
                $this->CI->session->set_flashdata('gagal', 'Data Transaksi Kendaraan Dengan No Polisi ' . $no_polisi . ' Sudah Melakukan Penetapan');
                redirect('penetapan');
            }

            if ($t_trnkb->kd_status == "4 ") {
                $this->CI->session->set_flashdata('gagal', 'Data Transaksi Kendaraan Dengan No Polisi ' . $no_polisi . ' Sudah Melakukan Pembayaran');
                redirect('penetapan');
            }
            if ($t_trnkb->kd_status == "9 " || $t_trnkb->kd_status == "5 ") {
                $this->CI->session->set_flashdata('gagal', 'Data Transaksi Kendaraan Dengan No Polisi ' . $no_polisi . ' Sudah Melakukan Cetak Notice');
                redirect('penetapan');
            }
        }

        if ($case_gateway == true) {

            $t_wilayah = $this->CI->model_penetapan_samsat_induk->t_wilayah($data_gateway['data']->kd_wilayah)->row();
            $t_kec = $this->CI->model_penetapan_samsat_induk->t_kec_by_kd_wilayah($data_gateway['data']->kd_wilayah)->result();

            $kd_swdkllj = $this->getKodeTarifSWDKLLJ($data_gateway['data']->kd_plat, $data_gateway['data']->jumlah_cc, $data_gateway['data']->nm_jenis_kb);
            $t_trf_swd = $this->CI->model_penetapan_samsat_induk->t_trf_swd($kd_swdkllj)->row();

            $t_plat = $this->CI->model_penetapan->t_plat($data_gateway['data']->kd_plat)->row();
            $t_bbm = $this->CI->model_penetapan->t_bbm($data_gateway['data']->kd_bbm)->row();

            $data_db = $this->getKodeJenisKB($data_gateway['data']->nm_jenis_kb);
            if (empty($data_db)) {
                $this->CI->session->set_flashdata('gagal', 'Kode Jenis KB tidak ditemukan, silahkan hubungi RK');
                redirect('penetapan');
            }

            $t_jeniskb = $this->CI->model_penetapan->t_jeniskb($data_db->kd_jenis_kb)->row();
            $t_fungsikb = $this->CI->model_penetapan->t_fungsikb($data_gateway['data']->kd_fungsi)->row();

            $t_jen_milik = $this->CI->model_penetapan->t_jen_milik($data_gateway['data']->kd_pemilik)->row();
            $t_blockir = $this->CI->model_penetapan_samsat_induk->t_blockir($data_gateway['data']->no_polisi); //double
            $t_jenis_kb_rk = $this->CI->model_samkel->t_jeniskb();

            $strnmmerekmodel = $this->escapespecialcharacter($data_gateway['data']->nm_merek_kb . $data_gateway['data']->nm_model_kb);

            $data_merekkb_by_merek_model = $this->CI->model_penetapan_samsat_induk->get_data_merekkb_by_strmerekkb($strnmmerekmodel);
        } else {

            if (empty($t_mstkb_induk->kd_wilayah)) {

                $this->CI->session->set_flashdata('gagal', 'Kendaraan dengan no polisi ini tidak ada di database t_mstkb_induk');
                redirect('penetapan');
            }
            $t_wilayah = $this->CI->model_penetapan_samsat_induk->t_wilayah($t_mstkb_induk->kd_wilayah)->row();
            $t_trf_swd = $this->CI->model_penetapan_samsat_induk->t_trf_swd($t_mstkb_induk->kd_trf_swdkllj)->row();
            $t_plat = $this->CI->model_penetapan->t_plat($t_mstkb_induk->kd_plat)->row();
            $t_bbm = $this->CI->model_penetapan_samsat_induk->t_bbm($t_mstkb_induk->kd_bbm)->row();
            $t_jeniskb = $this->CI->model_penetapan->t_jeniskb($t_mstkb_induk->kd_jenis_kb)->row();
            $t_fungsikb = $this->CI->model_penetapan->t_fungsikb($t_mstkb_induk->kd_fungsi)->row();

            if (strlen($t_mstkb_induk->kd_jen_milik) == 1) {
                $t_mstkb_induk->kd_jen_milik = "0" . $t_mstkb_induk->kd_jen_milik;
            }

            $t_jen_milik = $this->CI->model_penetapan->t_jen_milik($t_mstkb_induk->kd_jen_milik)->row();
            $t_blockir = $this->CI->model_penetapan_samsat_induk->t_blockir($t_mstkb_induk->no_polisi);
            $t_jenis_kb_rk = $this->CI->model_samkel->t_jeniskb();

            $strnmmerekmodel = $this->escapespecialcharacter($t_mstkb_induk->nm_merek_kb . $t_mstkb_induk->nm_model_kb);
            $data_merekkb_by_merek_model = $this->CI->model_penetapan_samsat_induk->get_data_merekkb_by_strmerekkb($strnmmerekmodel);
        }

        if (empty($t_fungsikb)) {
            $this->CI->session->set_flashdata('gagal', 'Kode fungsi KB tidak ditemukan, silahkan hubungi RK');
            redirect('penetapan');
        }

        if (empty($t_plat)) {
            $this->CI->session->set_flashdata('gagal', 'Kode plat tidak ditemukan, silahkan hubungi RK');
            redirect('penetapan');
        }

        if (empty($t_jeniskb)) {
            $this->CI->session->set_flashdata('gagal', 'Kode jenis KB tidak ditemukan, silahkan hubungi RK');
            redirect('penetapan');
        }

        if (empty($t_bbm)) {
            $this->CI->session->set_flashdata('gagal', 'Kode BBM tidak ditemukan, silahkan hubungi RK');
            redirect('penetapan');
        }

        if (empty($data_merekkb_by_merek_model)) {
            $this->CI->session->set_flashdata('gagal', 'Merek KB tidak ditemukan, silahkan hubungi RK');
            redirect('penetapan');
        }

        if ($data_gateway['data']->kd_plat == "2") {
            $t_izin_ang_induk = $this->CI->model_penetapan_samsat_induk->t_izin_ang($data_gateway['data']->no_polisi);
            $t_izin_ang_lokal = $this->CI->model_penetapan->t_izin_ang($data_gateway['data']->no_polisi);
            $is_induk_exist = true;
            $is_lokal_exist = true;
            if (empty($t_izin_ang_induk->row())) {
                $is_induk_exist = false;
            }

            if (empty($t_izin_ang_lokal->row())) {
                $is_lokal_exist = false;
            }

            if ($is_induk_exist == false && $is_lokal_exist == false) {
                $this->CI->session->set_flashdata('gagal', 'Izin angkutan belum diisi!!!');
                redirect('penetapan');
            }
        }

        $progresif = 0;
        if ($data_gateway['data']->kd_plat == "1") {
            $t_progresif_induk = $this->CI->model_penetapan_samsat_induk->t_progresif($data_gateway['data']->no_polisi)->row();
            $t_progresif_lokal = $this->CI->model_penetapan->t_progresif($data_gateway['data']->no_polisi)->row();
            $is_induk_exist = true;
            $is_lokal_exist = true;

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

            if ($is_induk_exist == false && $is_lokal_exist == false && $data_gateway['data']->kd_fungsi == '01' && ($data_gateway['data']->kd_pemilik == '01' || $data_gateway['data']->kd_pemilik == '02')) {
                if ($t_jeniskb->kd_jenis_kb == 'R') {
                    // $this->CI->session->set_flashdata('gagal', 'Progresif Data Kendaraan Belum Diset, Mohon Lakukan Setting Kendaraan di RK');
                    // redirect('penetapan');
                } else {
                    $progresif = 1;
                }
            }
        } else {
            $progresif = 0;
        }

        $data = array(
            'no_polisi' => $no_polisi,
            'data_gateway' => $data_gateway['data'],
            't_mstkb_induk' => $t_mstkb_induk,
            't_mstkb_lokal' => $t_mstkb_lokal,
            't_wilayah' => $t_wilayah,
            't_kec' => $t_kec,
            't_trf_swd' => $t_trf_swd,
            't_plat' => $t_plat,
            't_bbm' => $t_bbm,
            't_fungsikb' => $t_fungsikb,
            // 't_wilayah_all' => $t_wilayah_all,
            // 't_plat_all' => $t_plat_all,
            // 't_fungsikb_all' => $t_fungsikb_all,
            // 't_jen_milik_all' => $t_jen_milik_all,
            't_jen_milik' => $t_jen_milik,
            't_jeniskb' => $t_jeniskb,
            't_jenis_kb_rk' => $t_jenis_kb_rk,
            'merekkb_bymerek_model' => $data_merekkb_by_merek_model,
            'progresif' => $progresif,
            'page' => 'detailpenetapan_wizzard',
            'kode_mohon' => $kd_mohon,
            'aksi' => 'cek',
            'jualbeli' => $jualbeli,
            'hibah' => $hibah,
            'warisan' => $warisan,
        );

        return $data;
    }

    public function gatewayDataPolisi($no_polisi)
    {

        $na = explode(" ", $no_polisi)[0];
        $nb = explode(" ", $no_polisi)[1];
        $nc = explode(" ", $no_polisi)[2];

        // $url = "http://192.168.0.2/monitoring/api_getway.php/data?na=" . $na . "&nb=" . $nb . "&nc=" . $nc;
        $url = "http://jambisamsat.net/monitoring/api_getway.php/data?na=" . $na . "&nb=" . $nb . "&nc=" . $nc;

        $response = file_get_contents($url);
        $data = json_decode($response);

        if (is_array($data)) {
            $t_trnkb = $this->CI->model_penetapan->get_data_trnkb(date('Y'), $no_polisi)->row();

            if ($t_trnkb) {
                $data_gateway = [
                    "data" => $t_trnkb,
                ];
                $data_gateway['data']->kd_pemilik = $t_trnkb->kd_jen_milik;
                $data_gateway['data']->tg_data = $t_trnkb->tg_daftar;
                $data_gateway['data']->no_rangka = $t_trnkb->no_chasis;

                $data_gateway['data']->kd_mohon = str_replace('.', ',', trim($t_trnkb->kd_mohon, '.'));

            } else {
                $data_gateway = [];
            }

        } else {

            $data_gateway = [
                "data" => $data,
            ];
            $data_gateway['data']->th_buatan = $data_gateway['data']->th_rakitan;
            $tgldaftar = $data_gateway['data']->tg_data;
            $data_gateway['data']->al_pemilik = substr($data_gateway['data']->al_pemilik, 0, 80);
        }

        return $data_gateway;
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
        $match = array(']', '\\', ';', "'", ',', '.', '/', '~', '`', '=', '(', ')', '-', ' ');
        $replace = array('', '', '', '', '', '', '', '', '', '', '', '', '', '');
        $data = str_replace($match, $replace, $data);

        return $data;
    }

    public function getNamaLevel($level)
    {
        $nama = "";
        switch ($level) {
            case '1':
                $nama = "Pendaftaran";
                break;
            case '2':
                $nama = "Penetapan";
                break;
            case '3':
                $nama = "Korektor";
                break;
            case '4':
                $nama = "Pembayaran";
                break;
            case '5':
                $nama = "Cetak Notice";
                break;
            case 'x':
                $nama = "Ruang Kontrol";
                break;
            case 'sk':
                $nama = "Samsat Tahunan";
                break;

            default:
                $nama = "Unknown";
                break;
        }

        return $nama;
    }
    public function getNamaLokasi($kd_lokasi)
    {
        $t_nm_lokasi = $this->CI->model_user->get_nm_lokasi($kd_lokasi)->row();

        return $t_nm_lokasi->lokasi_info;
    }

}
