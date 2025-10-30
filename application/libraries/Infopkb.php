<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Infopkb
{

    private $dbonl;
    private $samlib;
    private $nopol;
    private $tg_daftar;
    private $withOpsenPKB = false;
    private $tg_berlaku_opsen;
    private $error;
    private $errmsg;
    private $errno;

    public function __construct()
    {
        include_once APPPATH . 'third_party/pgdbtool.php';
        include_once APPPATH . 'third_party/samlib.php';
        date_default_timezone_set('Asia/Jakarta');
        // check if the value is null and assign false if it is
        // Instantiate the database tool class
        $this->dbonl = new PgDBTool();
        $this->dbonl->connect();

        // Instantiate the SamLib class
        $this->samlib = new SamLib($this->dbonl);
    }

    public function getInfoPKB($nopol, $tg_daftar)
    {
        $this->nopol     = $nopol;
        $this->tg_daftar = $tg_daftar;

        if (! $this->dbonl->connected) {
            return $this->ret_err("not connected!");
        }

        if (empty($tg_daftar)) {
            return $this->ret_err('Tanggal Daftar Wajib Diisi', 401);
        }

        if (empty($nopol)) {
            return $this->ret_err('Nomor Polisi Wajib Diisi', 401);
        }

        $no_polisi = $this->samlib->setnopol($nopol);

        $d_tg_daftar = $this->samlib->to_dbdate($tg_daftar);

        $query              = "SELECT nilai FROM t_param WHERE kd_param = 'SISTEM' AND kd_data = 'TGL-BERLAKU-OPSEN'";
        $tg_berlaku_opsen   = $this->dbonl->getvalue($query);
        $d_tg_berlaku_opsen = $this->to_date($tg_berlaku_opsen);

        if ($d_tg_daftar > $d_tg_berlaku_opsen) {
            $this->withOpsenPKB = true;

        }

        $query     = "SELECT nilai FROM t_param WHERE kd_param = 'SISTEM' AND kd_data = 'PEMUTIHAN-PAJAK'";
        $pemutihan = $this->dbonl->getvalue($query);

        $set_pp = [
            'pokok_pkb'     => 'X',
            'denda_pkb'     => 'X',
            'pokok_swdkllj' => 'X',
            'denda_swdkllj' => 'X',
        ];

        if ($pemutihan == "Y") {
            $tg_awal_pp  = $this->samlib->p_param("TGL-AWAL-PP");
            $tg_akhir_pp = $this->samlib->p_param("TGL-AKHIR-PP");

            $query  = "SELECT * FROM t_set_pp WHERE tg_awal = '" . $this->samlib->to_dbdate($tg_awal_pp) . "' AND tg_akhir = '" . $this->samlib->to_dbdate($tg_akhir_pp) . "'";
            $set_pp = $this->dbonl->getrow($query, "d/m/Y");

            if ($set_pp) {
                $d_tg_awal   = $this->to_date($set_pp['tg_awal']);
                $d_tg_akhir  = $this->to_date($set_pp['tg_akhir']);
                $d_tg_daftar = $this->to_date($tg_daftar);
                //print_r($d_tg_daftar);

                if ($d_tg_daftar < $d_tg_awal || $d_tg_daftar > $d_tg_akhir) {
                    $pemutihan = "T";
                }

            } else {
                $pemutihan = "T";
            }
        } else {
            $pemutihan = "T";
        }

        $result   = false;
        $tg_bayar = "1990-01-01";
        $found    = 0;

        $q                      = "SELECT nilai FROM t_param WHERE kd_param = 'SISTEM' AND kd_data = 'TGL-BERLAKU-OPSEN'";
        $tg_berlaku_opsen       = $this->dbonl->getvalue($q);
        $this->tg_berlaku_opsen = $tg_berlaku_opsen;

        $query = "SELECT no_polisi, nm_pemilik, al_pemilik, kd_jen_milik, kd_fungsi, kd_kel_kb, kd_jenis_kb, kd_merek_kb, nm_merek_kb, nm_model_kb, nm_jenis_kb, th_rakitan, th_buatan, jumlah_org, jumlah_cc, warna_kb, kd_plat, kd_bbm, tg_faktur, tg_awal_pkb, tg_akhir_pkb, tg_awal_jr, tg_akhir_jr, tg_akhir_stnk, tg_bayar, kd_mohon, kd_lokasi FROM t_trnkb WHERE no_polisi = '$no_polisi' AND tg_bayar > '$tg_bayar' ORDER BY tg_bayar DESC, no_urut_trn DESC";
        $row   = $this->dbonl->getrow($query, "d/m/Y");

        if ($row) {
            $result   = $row;
            $tg_bayar = $this->samlib->to_dbdate($row['tg_bayar']);
            $found    = 1;
        }

        $query = "SELECT no_polisi, nm_pemilik, al_pemilik, kd_jen_milik, kd_fungsi, kd_kel_kb, kd_jenis_kb, kd_merek_kb, nm_merek_kb, nm_model_kb, nm_jenis_kb, th_rakitan, th_buatan, jumlah_org, jumlah_cc, warna_kb, kd_plat, kd_bbm, tg_faktur, tg_awal_pkb, tg_akhir_pkb, tg_awal_jr, tg_akhir_jr, tg_akhir_stnk, tg_bayar, '-', '-' FROM t_mstkb WHERE no_polisi = '$no_polisi' AND tg_bayar > '$tg_bayar'";
        $row   = $this->dbonl->getrow($query, "d/m/Y");

        if ($row) {
            $result   = $this->p_mst2trn($row);
            $tg_bayar = $this->samlib->to_dbdate($row['tg_bayar']);
            $found    = 2;
        }

        if ($found != 1) {
            $query = "SELECT no_polisi, nm_pemilik, al_pemilik, kd_jen_milik, kd_fungsi, kd_kel_kb, kd_jenis_kb, kd_merek_kb, nm_merek_kb, nm_model_kb, nm_jenis_kb, th_rakitan, jumlah_cc, warna_kb, kd_plat, kd_bbm, tg_faktur,tg_akhir_pkb, tg_akhir_jr, tg_akhir_stnk, tg_bayar, kd_mohon, kd_lokasi FROM tt_trnkb WHERE no_polisi = '$no_polisi' AND tg_bayar > '$tg_bayar' ORDER BY tg_bayar DESC, no_urut_trn DESC";
            $row   = $this->dbonl->getrow($query, "d/m/Y");

            if ($row) {
                $result = $row;
                $found  = 3;
            }
        }

        $datakb       = false;
        $pkb          = 0;
        $swd          = 0;
        $tot          = 0;
        $tg_akhir_yad = "";

        if ($found) {
            $kd_mohon = $result['kd_mohon'];

            if (preg_match('.[36X]X.', $kd_mohon) == 1 or preg_match('.3[34].', $kd_mohon) == 1) {
                $found = false;
            }
        }
        if ($found) {
            $s     = $this->samlib->to_dbdate($result['tg_akhir_pkb']);
            $query = "SELECT tg_akhir_jr FROM t_datapnrjr WHERE no_polisi = '$no_polisi' AND tg_akhir_jr > '$s' ORDER BY tg_akhir_jr DESC";
            $s     = $this->dbonl->getvalue($query, "d/m/Y");
            if ($s) {
                $result['tg_akhir_pkb'] = $s;
                $result['tg_akhir_jr']  = $s;
            }

            $datakb = $result;

            $datakb['kd_mohon']         = ".2.";
            $datakb['tg_daftar']        = $tg_daftar;
            $datakb['tg_berlaku_opsen'] = $tg_berlaku_opsen;
            $datakb['kd_proses']        = "pkb";
            $datakb['jt_berubah']       = false;

            $datakb['ctk_stnk'] = "0";

            $datakb['byr_dimuka'] = false;
            $datakb['progresif']  = "";
            $datakb['no_urut']    = 1;
            $datakb['njkb']       = 0;
            if ($this->withOpsenPKB) {
                $datakb['pct_trf'] = 1;
            } else {
                $datakb['pct_trf'] = 1.5;
            }
            $datakb['pct_pkb']          = 100;
            $datakb['tg_akhir_pkb_yad'] = "";

            $result['nm_lokasi'] = "-";
            if ($datakb['kd_lokasi'] != '-') {
                $result['nm_lokasi'] = $this->dbonl->getvalue("SELECT nm_lokasi FROM t_nm_lokasi WHERE kd_lokasi = '" . $datakb['kd_lokasi'] . "'");
            }

            $datakb['pemutihan'] = $pemutihan;
            $datakb['set_pp']    = false;

            if ($pemutihan == "Y") {
                $datakb['set_pp'] = $set_pp;
            }

            $dataPkb = $this->hitpkb($datakb);

            if ($this->error) {
                return $this->ret_err($this->errmsg, 500);
            }

            $opsenPKB = $this->hitOpsenPKB($dataPkb['pkb_pok'], $dataPkb['pkb_den'], $tg_berlaku_opsen, $dataPkb['tg_akhir_pkb_yad']);

            $datakb['opsen_pkb_pok']       = $opsenPKB['pokok'];
            $datakb['opsen_pkb_den']       = $opsenPKB['denda'];
            $datakb['rumus_opsen_pkb_pok'] = $opsenPKB['rumus_pokok'];
            $datakb['rumus_opsen_pkb_den'] = $opsenPKB['rumus_denda'];
            $datakb['pok_opsen_pkb_akhir'] = $opsenPKB['total_pokok'];
            $datakb['den_opsen_pkb_akhir'] = $opsenPKB['total_denda'];
            $datakb['tot_opsen_pkb_akhir'] = $opsenPKB['total'];
            $datakb['jml_thn_opsen']       = $opsenPKB['jml_thn'];
            $datakb['jml_bln_opsen']       = $opsenPKB['jml_bln'];

            $swd       = $this->hitswd($datakb);
            $pajak_swd = $this->call_apiJr($datakb);
            //$swdd      = $pajak_swd['NILAI_KD_0'];
            $datakb['NILAI_KD_0']      = $pajak_swd[0]['NILAI_KD_0'];
            $datakb['NILAI_SW_0']      = $pajak_swd[0]['NILAI_SW_0'];
            $datakb['NILAI_DD_0']      = $pajak_swd[0]['NILAI_DD_0'];
            $datakb['NILAI_KD_1']      = $pajak_swd[0]['NILAI_KD_1'];
            $datakb['NILAI_SW_1']      = $pajak_swd[0]['NILAI_SW_1'];
            $datakb['NILAI_DD_1']      = $pajak_swd[0]['NILAI_DD_1'];
            $datakb['NILAI_KD_2']      = $pajak_swd[0]['NILAI_KD_2'];
            $datakb['NILAI_SW_2']      = $pajak_swd[0]['NILAI_SW_2'];
            $datakb['NILAI_DD_2']      = $pajak_swd[0]['NILAI_DD_2'];
            $datakb['NILAI_KD_3']      = $pajak_swd[0]['NILAI_KD_3'];
            $datakb['NILAI_SW_3']      = $pajak_swd[0]['NILAI_SW_3'];
            $datakb['NILAI_DD_3']      = $pajak_swd[0]['NILAI_DD_3'];
            $datakb['NILAI_KD_4']      = $pajak_swd[0]['NILAI_KD_4'];
            $datakb['NILAI_SW_4']      = $pajak_swd[0]['NILAI_SW_4'];
            $datakb['NILAI_DD_4']      = $pajak_swd[0]['NILAI_DD_4'];
            $datakb['NILAI_PRORATA']   = $pajak_swd[0]['NILAI_PRORATA'];
            $datakb['OTORISASI_IWKBU'] = $pajak_swd[0]['OTORISASI_IWKBU'];

            $datakb['swd_tot_pok'] = $pajak_swd[0]['NILAI_KD_0'] + $pajak_swd[0]['NILAI_SW_0'] + $pajak_swd[0]['NILAI_KD_1'] + $pajak_swd[0]['NILAI_SW_1'] + $pajak_swd[0]['NILAI_KD_2'] + $pajak_swd[0]['NILAI_SW_2'] + $pajak_swd[0]['NILAI_KD_3'] + $pajak_swd[0]['NILAI_SW_3'] + $pajak_swd[0]['NILAI_KD_4'] + $pajak_swd[0]['NILAI_SW_4'];
            $datakb['swd_tot_den'] = $pajak_swd[0]['NILAI_DD_0'] + $pajak_swd[0]['NILAI_DD_1'] + $pajak_swd[0]['NILAI_DD_2'] + $pajak_swd[0]['NILAI_DD_3'] + $pajak_swd[0]['NILAI_DD_4'];
            $datakb['swd_tot_sel'] = $datakb['swd_tot_pok'] + $datakb['swd_tot_den'];

        }

        if ($this->error) {
            return $this->ret_err($this->errmsg, 500);
        }

        if ($found) {
            if (! $this->error) {
                $tot                     = $opsenPKB['total'] + $dataPkb['total'] + $datakb['swd_tot_sel'];
                $datakb['total_seluruh'] = $tot;

                $tg_akhir_yad = $datakb['tg_akhir_pkb_yad'];
            }
        }

        $status  = 1;
        $message = 'Berhasil';
        if (! $datakb) {
            $status  = 0;
            $message = 'Data KB Tidak Ditemukan';
            $datakb  = null;
        }

        return [
            'status'  => $status,
            'data'    => $datakb,
            'message' => $message,
        ];
    }
    public function call_apiJr(&$datakb)
    {
        // Endpoint API
        $url = 'https://h2hs-penetapan.jasaraharja.co.id/penetapan/cektarif';

        // Data yang akan dikirim (bisa Anda sesuaikan/dynamic dari input user)
        $kd_merek_kb = substr($datakb['kd_merek_kb'], 0, 3);
        $tg_akhir_jr = $datakb['tg_akhir_jr'];
        $nopol       = preg_replace('/\s+/', '-', $datakb['no_polisi']);
        date_default_timezone_set('Asia/Jakarta');
        $tgl_hari_ini = date('d/m/Y');
        $listrik      = 'N';
        if ($datakb['kd_bbm'] == '5') {
            $listrik = 'Y';

        } else {
            $listrik = 'N';
        }
        if ($tg_akhir_jr == '') {
            $tg_akhir_jr     = $datakb['tg_tetap'];
            $tg_akhir_jr_yad = $datakb['tg_akhir_jr_yad'];

        }
        if ($datakb['kd_mohon'] == '.1.GTW.' or $datakb['kd_mohon'] == '.1.GTW.PP.') {
            $tg_akhir_jr = $tgl_hari_ini;
            $dt          = DateTime::createFromFormat('d/m/Y', $tgl_hari_ini);
            if ($dt === false) {throw new Exception('Format tanggal tidak valid');}

            $dt->modify('+1 year');
            $tg_akhir_jr_yad = $dt->format('d/m/Y');

        } else {
            $tg_akhir_jr     = $datakb['tg_akhir_jr'];
            $tg_akhir_jr_yad = $datakb['tg_akhir_jr_yad'];

        }

        $data = [
            "APIKey" => "Y6SpAZqD8o",
            "Cat"    => "SW_CHECK_TARIF",
            "Tipe"   => "getData",
            "Params" => [
                [
                    "SesID"                 => "JAMBI-002",
                    "KODE_CABANG"           => "21",
                    "NOMOR_POLISI"          => $nopol,
                    "GOL_KEND"              => $kd_merek_kb,
                    "KODE_PLAT"             => $datakb['kd_plat'],
                    "CC"                    => $datakb['jumlah_cc'],
                    "JML_BULAN_PRORATA"     => "0",
                    "TGL_TRANSAKSI"         => $tgl_hari_ini,
                    "MASA_LAKU_LALU"        => $tg_akhir_jr,
                    "MASA_LAKU_LALU_TB"     => $tg_akhir_jr,
                    "MASA_LAKU_LALU_TB_NBD" => $tg_akhir_jr,
                    "MASA_LAKU_YAD"         => $tg_akhir_jr_yad,
                    "KEND_LISTRIK"          => $listrik,
                ],
            ],
        ];

        // Encode ke JSON
        $payload = json_encode($data);

        // Inisialisasi cURL
        $ch = curl_init($url);

        // Set opsi cURL
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
        curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Content-Length: ' . strlen($payload),
        ]);

        // Eksekusi request
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

        $result = curl_exec($ch);

        // Jika error
        if (curl_errno($ch)) {
            $error_msg = curl_error($ch);
            curl_close($ch);
            return ['status' => false, 'error' => $error_msg];
        }

        curl_close($ch);

        // Decode hasil JSON menjadi array (opsional)
        return json_decode($result, true);
    }
    public function p_mst2trn($vt_mstkb)
    {

        // $row = $this->dbonl->initvars("t_trnkb");

        $row = [];

        $row['no_polisi']     = $vt_mstkb['no_polisi'];
        $row['nm_pemilik']    = $vt_mstkb['nm_pemilik'];
        $row['al_pemilik']    = $vt_mstkb['al_pemilik'];
        $row['kd_jen_milik']  = $vt_mstkb['kd_jen_milik'];
        $row['kd_fungsi']     = $vt_mstkb['kd_fungsi'];
        $row['kd_kel_kb']     = $vt_mstkb['kd_kel_kb'];
        $row['kd_jenis_kb']   = $vt_mstkb['kd_jenis_kb'];
        $row['kd_merek_kb']   = $vt_mstkb['kd_merek_kb'];
        $row['nm_merek_kb']   = $vt_mstkb['nm_merek_kb'];
        $row['nm_model_kb']   = $vt_mstkb['nm_model_kb'];
        $row['nm_jenis_kb']   = $vt_mstkb['nm_jenis_kb'];
        $row['th_rakitan']    = $vt_mstkb['th_rakitan'];
        $row['th_rakitan']    = $vt_mstkb['th_buatan'];
        $row['jumlah_cc']     = $vt_mstkb['jumlah_cc'];
        $row['jumlah_org']    = $vt_mstkb['jumlah_org'];
        $row['warna_kb']      = $vt_mstkb['warna_kb'];
        $row['kd_plat']       = $vt_mstkb['kd_plat'];
        $row['kd_bbm']        = $vt_mstkb['kd_bbm'];
        $row['tg_awal_pkb']   = $vt_mstkb['tg_awal_pkb'];
        $row['tg_akhir_pkb']  = $vt_mstkb['tg_akhir_pkb'];
        $row['tg_awal_jr']    = $vt_mstkb['tg_awal_jr'];
        $row['tg_akhir_jr']   = $vt_mstkb['tg_akhir_jr'];
        $row['tg_akhir_stnk'] = $vt_mstkb['tg_akhir_stnk'];
        $row['tg_faktur']     = $vt_mstkb['tg_faktur'];
        $row['tg_bayar']      = $vt_mstkb['tg_bayar'];
        $row['kd_mohon']      = "-";
        $row['kd_lokasi']     = "-";

        return $row;

    }

    public function hitpkb(&$datakb)
    {

        // dikecualikan dalam pengenaan pkb
        if ($datakb['kd_jen_milik'] == '06' or
            $datakb['kd_fungsi'] == '10') {
            return 0;
        }

        $no_polisi = $datakb['no_polisi'];

        $tg_daftar    = $this->tg_daftar;
        $tg_akhir_pkb = $datakb['tg_akhir_pkb']; //date format dd/mm/YYYY

        $ts_tg_akhir_pkb = $this->to_date($tg_akhir_pkb);
        if (date('w', $ts_tg_akhir_pkb) == 0) {                   // 'w' returns 0 for Sunday
            $ts_tg_akhir_pkb = strtotime('+1 day', $ts_tg_akhir_pkb); // Add 1 day to the timestamp
        }

        $ts_tg_berlaku_opsen = $this->to_date($this->tg_berlaku_opsen);

        if ($ts_tg_akhir_pkb > $ts_tg_berlaku_opsen) {
            $this->withOpsenPKB = true;
        }

        // untuk perhitungan pkb, cek masa berlaku
        if ($datakb['kd_proses'] == 'pkb') {
            $d_tg_daftar    = $this->to_date($tg_daftar);
            $d_tg_akhir_pkb = $this->to_date($tg_akhir_pkb);

            if ($d_tg_akhir_pkb > $d_tg_daftar) {
                $sel_tgl = $this->selisih_tgl($tg_daftar, $tg_akhir_pkb);
                if ($sel_tgl['n'] > 90) {

                    $this->set_error("MOHON MAAF, KENDARAAN ANDA BELUM SAATNYA DAFTAR ULANG!", -1);

                    return -1;
                }
            }
        }

        // untuk kendaraan dinas
        if ($datakb['kd_kel_kb'] == 'D') {
            // untuk permohonan daftar ulang
            if (strpos($datakb['kd_mohon'], '.2.') !== false) {
                list($d, $m, $y) = $this->split_date($datakb['tg_akhir_pkb']);
                if (mktime(0, 0, 0, $m, $d, $y) < mktime(0, 0, 0, 1, 1, 2012)) {
                    // di set ke tgl. 1/1/2012
                    $tg_akhir_pkb = date('d/m/Y', mktime(0, 0, 0, 1, 1, 2012));
                }
            }
        }

        // baca data merek kendaraan
        $found = $this->getmrk($datakb['kd_merek_kb'], $datakb['nm_merek_kb'], $datakb['nm_model_kb'],
            $datakb['nm_jenis_kb']);

        if (! $found) {
            return -1;
        }

        // baca tarif njkb
        $trfnj = $this->gettrfnj($datakb['kd_merek_kb'], $datakb['th_rakitan']);
        if (! $trfnj) {
            return -1;
        }

        $datakb['nilai_jual'] = intval($trfnj['nilai_jual']);

        $datakb['njkb'] = "Rp" . number_format($trfnj['nilai_jual'], 0, ',', '.') .
        ",- x " . str_replace(".", ",", $trfnj['bobot']);

        $datakb['bobot'] = $trfnj['bobot'];

        $datakb['byr_dimuka'] = false;

        // hitung selisih tgl akhir pkb dgn tgl. pendaftaran
        $sel_tgl = $this->selisih_tgl($tg_akhir_pkb, $tg_daftar);

        // echo json_encode($sel_tgl);die();

        switch ($datakb['kd_plat']) {
            case "2":
                $datakb['kd_kel_kb'] = "U";
                break;

            case "3":
                $datakb['kd_kel_kb'] = "D";
                break;

            default:
                $datakb['kd_kel_kb'] = "P";
                break;
        }

        // tarif dan pengenaan pkb
        switch ($datakb['kd_kel_kb']) {
            default:
                $pct_trf             = 1.5;
                $pct_trf_opsen       = 1;
                $pct_pengenaan_opsen = 90.4;
                $pct_pengenaan       = 100;
                if ($this->withOpsenPKB) {
                    $trfpkb = ($pct_trf_opsen / 100) * $trfnj['nilai_jual'] * $trfnj['bobot'] * ($pct_pengenaan_opsen / 100);
                } else {
                    $trfpkb = ($pct_trf / 100) * $trfnj['nilai_jual'] * $trfnj['bobot'] * ($pct_pengenaan / 100);
                }

                if ($datakb['kd_fungsi'] == "04" ||
                    $datakb['kd_fungsi'] == "06" ||
                    $datakb['kd_fungsi'] == "07" ||
                    $datakb['kd_fungsi'] == "08") {

                    $pct_trf             = 0.5;
                    $pct_trf_opsen       = 0.5;
                    $pct_pengenaan_opsen = 100;
                    $pct_pengenaan       = 100;

                    // kecuali sedan dan jeep
                    if ($datakb['kd_jenis_kb'] == "A" ||
                        $datakb['kd_jenis_kb'] == "B") {

                        $pct_trf             = 1.5;
                        $pct_trf_opsen       = 1;
                        $pct_pengenaan_opsen = 100;
                        $pct_pengenaan       = 100;
                    }
                }
                break;

            case 'U':
                $pct_trf             = 1;
                $pct_trf_opsen       = 1;
                $pct_pengenaan_opsen = 90.4;
                $pct_pengenaan       = 100;

                // punya izin angkutan umum
                if ($datakb['izin_ang'] == "1") {
                    $pct_pengenaan = 30;
                    if (preg_match('/[FG]/', $datakb['kd_jenis_kb'])) {
                        $pct_pengenaan = 50;
                    }

                }

                break;

            case 'D':
                $pct_trf             = 0.5;
                $pct_trf_opsen       = 0.5;
                $pct_pengenaan_opsen = 90.4;
                $pct_pengenaan       = 100;
                break;
        }

        if ($datakb['kd_bbm'] == '5') {
            $pct_trf             = 0;
            $pct_trf_opsen       = 0;
            $pct_pengenaan_opsen = 0;
            $pct_pengenaan       = 0;
        }

        $datakb['withopsenPKB'] = $this->withOpsenPKB;
        $datakb['pct_pkb']      = $pct_pengenaan;

        // tarif pkb
        $value_pkb = ($pct_trf / 100) * $trfnj['nilai_jual'] * $trfnj['bobot'] * ($pct_pengenaan / 100);
        $trfpkb    = $this->pembulatan($value_pkb);

        $value_pkb_opsen = ($pct_trf_opsen / 100) * $trfnj['nilai_jual'] * $trfnj['bobot'] * ($pct_pengenaan_opsen / 100);
        $trfpkb_opsen    = $this->pembulatan($value_pkb_opsen);

        if ($this->withOpsenPKB) {
            $datakb["perhitungan_pkb"] = "$pct_trf_opsen% * $trfnj[nilai_jual] * $trfnj[bobot] * $pct_pengenaan_opsen%";
            $datakb['trfpkb']          = $trfpkb_opsen;
        } else {
            $datakb["perhitungan_pkb"] = "$pct_trf% * $trfnj[nilai_jual] * $trfnj[bobot] * $pct_pengenaan%";
            $datakb['trfpkb']          = $trfpkb;
        }

        // die($pct_trf);

        // init tunggakan
        for ($i = 0; $i <= 5; $i++) {
            $rumus_pkb_pok[$i] = "";
            $rumus_pkb_den[$i] = "";
            $pkb_pok[$i]       = 0;
            $pkb_den[$i]       = 0;
        }

        // sudah terlambat
        if ($sel_tgl['n'] > 0) {

            list($day, $month, $year) = $this->split_date($tg_akhir_pkb);

            $tg_akhir_pkb_thn_berjalan = date('d/m/Y', mktime(0, 0, 0, $month, $day, $year + $sel_tgl['y']));
            $ts_tg_akhir_pkb           = $this->to_date($tg_akhir_pkb_thn_berjalan);
            // echo json_encode($ts_tg_akhir_pkb);die();
            $ts_tg_berlaku_opsen = $this->to_date($datakb['tg_berlaku_opsen']);

            $m = $sel_tgl['m'];
            $y = $sel_tgl['y'];

            if ($sel_tgl['d'] > 0) {
                $m++;
            }
            // pokok dan denda thn. berjalan
            if ($ts_tg_akhir_pkb >= $ts_tg_berlaku_opsen) {
                $rumus_pkb_pok[0] = "$pct_trf_opsen% * $trfnj[nilai_jual] * $trfnj[bobot] * $pct_pengenaan_opsen%";
                $pkb_pok[0]       = $trfpkb_opsen;

                $value_pkb_den    = ($m * 1) / 100 * $trfpkb_opsen;
                $rumus_pkb_den[0] = "($m * 1) / 100 * $trfpkb_opsen";
            } else {
                $rumus_pkb_pok[0] = "$pct_trf% * $trfnj[nilai_jual] * $trfnj[bobot] * $pct_pengenaan%";
                $pkb_pok[0]       = $trfpkb;

                $value_pkb_den    = ($m * 2) / 100 * $trfpkb;
                $rumus_pkb_den[0] = "($m * 2) / 100 * $trfpkb";
            }

            $pkb_den[0] = $this->pembulatan($value_pkb_den); //====================================================================================================Denda PKB

            $y = $sel_tgl['y'];
            if ($y > 5) {
                $y = 5;
            }

            $datakb['jml_thn_pkb'] = $y > 5 ? 5 : $y + 1;
            $datakb['jml_bln_pkb'] = $m;

            $tg_akhir_pkb_yad = date('d/m/Y', mktime(0, 0, 0, $month, $day, $year + $sel_tgl['y'] + 1));

            $sel_tgl_opsen   = $this->selisih_tgl($this->tg_berlaku_opsen, $tg_akhir_pkb_yad);
            $sel_tahun_opsen = $sel_tgl_opsen['y'];

            // tunggakan
            $m = $sel_tgl['m'];
            for ($i = 1; $i <= $y; $i++) {
                $m += ($i * 12);
                if ($m > 24) {
                    $m = 24;
                }

                if ($i <= $sel_tahun_opsen - 1) {
                    $pkb_pok[$i] = $trfpkb_opsen;
                    $pkb_den[$i] = $this->pembulatan(($m * 1) / 100 * $trfpkb_opsen); //====================================================================================================Denda PKB

                    $rumus_pkb_pok[$i] = "$pct_trf_opsen% * $trfnj[nilai_jual] * $trfnj[bobot] * $pct_pengenaan_opsen%";
                    $rumus_pkb_den[$i] = "($m * 1) / 100 * $trfpkb_opsen";
                } else {
                    $pkb_pok[$i] = $trfpkb;
                    $pkb_den[$i] = $this->pembulatan(($m * 2) / 100 * $trfpkb); //======================================================================================================Denda PKB

                    $rumus_pkb_pok[$i] = "$pct_trf% * $trfnj[nilai_jual] * $trfnj[bobot] * $pct_pengenaan%";
                    $rumus_pkb_den[$i] = "($m * 2) / 100 * $trfpkb";
                }

            }

            // jt berubah
            if ($datakb['jt_berubah']) {
                $m = $sel_tgl['m'];
                if ($sel_tgl['d'] > 1) {
                    $m++;
                }
                // die('masuk Berubah');
                if ($m > 0) {
                    if ($ts_tg_akhir_pkb >= $ts_tg_berlaku_opsen) {
                        $pkb_pok[1] = ($m / 12) * $trfpkb_opsen;
                        $pkb_den[1] = $this->pembulatan(($m * 1) / 100 * $trfpkb_opsen); //==================================================================================================Denda PKB
                    } else {
                        $pkb_pok[1] += ($m / 12) * $trfpkb;
                        $pkb_den[1] += $this->pembulatan(($m * 2) / 100 * $trfpkb); //==================================================================================================Denda PKB
                    }
                }
                $pkb_den[0] = 0;
            } else {
                // jt tidak berubah
                list($d, $m, $y)  = $this->split_date($tg_akhir_pkb);
                $tg_akhir_pkb_yad = date('d/m/Y', mktime(0, 0, 0, $m, $d, $y + $sel_tgl['y'] + 1));

                // harus cetak stnk
                if ($this->year($tg_akhir_pkb_yad) == $this->year($datakb['tg_akhir_stnk'])) {
                    $datakb['ctk_stnk'] = "1";
                }

                $sel_tgl2 = $this->selisih_tgl($tg_daftar, $tg_akhir_pkb_yad);

                // udah tinggal 90 hari lagi
                if ($sel_tgl2['n'] <= 90) {
                    // simpan data tahun berjalan
                    $pokok               = $pkb_pok[0];
                    $denda               = $pkb_den[0];
                    $ts_tg_akhir_pkb_yad = $this->to_date($tg_akhir_pkb_yad);
                    // echo json_encode($ts_tg_akhir_pkb);die();
                    $ts_tg_berlaku_opsen = $this->to_date($datakb['tg_berlaku_opsen']);

                    $rumus_pokok = $rumus_pkb_pok[0];
                    $rumus_denda = $rumus_pkb_den[0];
                    if ($ts_tg_akhir_pkb_yad >= $ts_tg_berlaku_opsen) {
                        $pkb_pok[0]       = $trfpkb_opsen;
                        $rumus_pkb_pok[0] = "$pct_trf_opsen% * $trfnj[nilai_jual] * $trfnj[bobot] * $pct_pengenaan_opsen%";
                    } else {
                        $pkb_pok[0]       = $trfpkb;
                        $rumus_pkb_pok[0] = "$pct_trfn% * $trfnj[nilai_jual] * $trfnj[bobot] * $pct_pengenaan%";
                    }

                    $pkb_den[0] = 0;

                    for ($i = 5; $i > 1; $i--) {
                        $pkb_pok[$i]       = $pkb_pok[$i - 1];
                        $rumus_pkb_pok[$i] = $rumus_pkb_pok[$i - 1];

                        $pkb_den[$i]       = $pkb_den[$i - 1];
                        $rumus_pkb_den[$i] = $rumus_pkb_den[$i - 1];
                    }

                    $pkb_pok[1]       = $pokok;
                    $pkb_den[1]       = $denda;
                    $rumus_pkb_pok[1] = $rumus_pokok;
                    $rumus_pkb_den[1] = $rumus_denda;

                    $datakb['byr_dimuka'] = true;
                }
            }

        } else {

            // belum terlambat
            $datakb['jml_thn_pkb'] = $sel_tgl['y'] > 5 ? 5 : $sel_tgl['y'] + 1;
            $datakb['jml_bln_pkb'] = $sel_tgl['m'];
            // kalo jatuh temponya berubah
            if ($datakb['jt_berubah']) {
                list($d, $m, $y)  = $this->split_date($tg_daftar);
                $tg_akhir_pkb_yad = date('d/m/Y', mktime(0, 0, 0, $m, $d, $y + 1));
                $sel_tgl          = $this->selisih_tgl($tg_akhir_pkb, $tg_akhir_pkb_yad);
                $m                = $sel_tgl['m'];
                if ($sel_tgl['d'] > 14) {
                    $m++;
                }

                if ($this->withOpsenPKB) {
                    $pkb_pok[0] = ($m / 12) * $trfpkb_opsen;
                    $pkb_den[0] = 0;

                    $rumus_pkb_pok[0] = "$pct_trf_opsen% * $trfnj[nilai_jual] * $trfnj[bobot] * $pct_pengenaan_opsen%";
                } else {
                    $pkb_pok[0] = ($m / 12) * $trfpkb;
                    $pkb_den[0] = 0;

                    $rumus_pkb_pok[0] = "$pct_trf% * $trfnj[nilai_jual] * $trfnj[bobot] * $pct_pengenaan%";
                }

            } else {
                // jatuh tempo tidak berubah

                if ($this->withOpsenPKB) {
                    $pkb_pok[0]       = $trfpkb_opsen;
                    $pkb_den[0]       = 0;
                    $rumus_pkb_pok[0] = "$pct_trf_opsen% * $trfnj[nilai_jual] * $trfnj[bobot] * $pct_pengenaan_opsen%";
                } else {
                    $pkb_pok[0] = $trfpkb;
                    $pkb_den[0] = 0;

                    $rumus_pkb_pok[0] = "$pct_trf% * $trfnj[nilai_jual] * $trfnj[bobot] * $pct_pengenaan%";
                }

            }
        }
        // kalo ada pemutihan
        if ($datakb['pemutihan'] == "Y") {

            $datakb['kd_mohon'] = '.2.PP.';
            // sebelum pemutihan
            $pok = 0;
            foreach ($pkb_pok as &$value) {
                $value = $this->pembulatan($value);
                $pok += $value;
            }

            $den = 0;
            foreach ($pkb_den as &$value) {
                $value = $this->pembulatan($value);
                $den += $value;
            }

            $tot = $pok + $den;

            $datakb['pok_pkb_awal'] = $pok;
            $datakb['den_pkb_awal'] = $den;
            $datakb['tot_pkb_awal'] = $tot;

            $set_pp = $datakb['set_pp'];

            // pemutihan pokok pkb
            switch ($set_pp['pokok_pkb']) {
                case "0":
                    $pkb_pok[0] = 0;
                    $pkb_pok[1] = 0;
                    $pkb_pok[2] = 0;
                    $pkb_pok[3] = 0;
                    $pkb_pok[4] = 0;
                    $pkb_pok[5] = 0;
                    break;

                case "1":
                    $pkb_pok[1] = 0;
                    $pkb_pok[2] = 0;
                    $pkb_pok[3] = 0;
                    $pkb_pok[4] = 0;
                    $pkb_pok[5] = 0;
                    break;

                case "2":
                    // if ($pkb_pok[1] > 0) {

                    //     $pkb_pok[0] = $trfpkb_opsen;
                    //     $pkb_pok[1] = $trfpkb;
                    // }
                    $pkb_pok[2] = 0;
                    $pkb_pok[3] = 0;
                    $pkb_pok[4] = 0;
                    $pkb_pok[5] = 0;
                    break;

                case "3":
                    $pkb_pok[3] = 0;
                    $pkb_pok[4] = 0;
                    $pkb_pok[5] = 0;
                    break;

                case "4":
                    $pkb_pok[4] = 0;
                    $pkb_pok[5] = 0;
                    break;

                case "5":
                    $pkb_pok[5] = 0;
                    break;
            }

            // pemutihan denda pkb
            switch ($set_pp['denda_pkb']) {
                case "0":
                    $pkb_den[0] = 0;
                    $pkb_den[1] = 0;
                    $pkb_den[2] = 0;
                    $pkb_den[3] = 0;
                    $pkb_den[4] = 0;
                    $pkb_den[5] = 0;
                    break;

                case "1":
                    $pkb_den[1] = 0;
                    $pkb_den[2] = 0;
                    $pkb_den[3] = 0;
                    $pkb_den[4] = 0;
                    $pkb_den[5] = 0;
                    break;

                case "2":
                    $pkb_den[2] = 0;
                    $pkb_den[3] = 0;
                    $pkb_den[4] = 0;
                    $pkb_den[5] = 0;
                    break;

                case "3":
                    $pkb_den[3] = 0;
                    $pkb_den[4] = 0;
                    $pkb_den[5] = 0;
                    break;

                case "4":
                    $pkb_den[4] = 0;
                    $pkb_den[5] = 0;
                    break;

                case "5":
                    $pkb_den[5] = 0;
                    break;
            }

        }

        if ($d_tg_akhir_pkb > $d_tg_daftar) {
            $sel_tgl = $this->selisih_tgl($tg_daftar, $tg_akhir_pkb);
            if ($sel_tgl['n'] <= 90 and $datakb['kd_jenis_kb'] == 'R') {
                $pkb_pok[0] = $this->pembulatan($pkb_pok[0] * 0.95);

            }
            if ($sel_tgl['n'] <= 90 and $datakb['kd_jenis_kb'] != 'R') {
                $pkb_pok[0] = $this->pembulatan($pkb_pok[0] * 0.975);

            }
        }
        $datakb['pkb_pok']       = $pkb_pok;
        $datakb['pkb_den']       = $pkb_den;
        $datakb['rumus_pkb_pok'] = $rumus_pkb_pok;
        $datakb['rumus_pkb_den'] = $rumus_pkb_den;

        $datakb['d_tg_akhir_pkb'] = $d_tg_akhir_pkb;
        $datakb['d_tg_daftar']    = $d_tg_daftar;
        $datakb['d_tgl']          = $sel_tgl['n'];

        $pok = $this->pembulatan(array_sum($pkb_pok));
        $den = $this->pembulatan(array_sum($pkb_den));

        $tot = $pok + $den;

        $datakb['pok_pkb_akhir'] = $pok;
        $datakb['den_pkb_akhir'] = $den;
        $datakb['tot_pkb_akhir'] = $tot;

        if ($datakb['pemutihan'] == 'Y') {
            $datakb['jml_pp_pkb'] = $datakb['tot_pkb_awal'] -
                $datakb['tot_pkb_akhir'];
        }

        // $datakb['pokok_pkb'] = number_format($pok, 0, ",", ".");
        // $datakb['denda_pkb'] = number_format($den, 0, ",", ".");
        // $datakb['total_pkb'] = number_format($tot, 0, ",", ".");

        if ($datakb['jt_berubah']) {
            list($d, $m, $y)            = $this->split_date($tg_daftar);
            $datakb['tg_akhir_pkb_yad'] = date('d/m/Y', mktime(0, 0, 0, $d, $m, $y + 1));
        } else {
            // jatuh tempo tidak berubah
            $n = ($datakb['byr_dimuka']) ? 2 : 1;

            list($d, $m, $y)            = $this->split_date($tg_akhir_pkb);
            $datakb['tg_akhir_pkb_yad'] = date('d/m/Y', mktime(0, 0, 0, $m, $d, $y + $sel_tgl['y'] + $n));
        }

        if ($datakb['kd_kel_kb'] == "D") {
            if (strpos($datakb['kd_mohon'], ".2.") !== false) {
                list($d, $m, $y) = $this->split_date($datakb['tg_akhir_pkb_yad']);

                // kalo tgl. akhir pkb yang akan datang sebelum 1/1/2013,
                // tidak dipungut
                if (mktime(0, 0, 0, $m, $d, $y) < mktime(0, 0, 0, 1, 1, 2013)) {
                    $tot = 0;
                }
            }
        }

        if ($datakb['kd_bbm'] == '5') {
            return [
                'pkb_pok'          => [0, 0, 0, 0, 0, 0],
                'pkb_den'          => [0, 0, 0, 0, 0, 0],
                'pokok'            => 0,
                'denda'            => 0,
                'total'            => 0,
                'tg_akhir_pkb_yad' => $datakb['tg_akhir_pkb_yad'],
            ];
        }

        return [
            'pkb_pok'          => $pkb_pok,
            'pkb_den'          => $pkb_den,
            'pokok'            => $pok,
            'denda'            => $den,
            'total'            => $tot,
            'tg_akhir_pkb_yad' => $datakb['tg_akhir_pkb_yad'],
        ];
    }

    public function hitOpsenPKB($pkb, $den_pkb, $tg_berlaku_opsen, $tg_akhir_pkb_yad): array
    {
        $rumus_pokok = array_fill(0, 6, '');
        $rumus_denda = array_fill(0, 6, '');

        $opsenPokok = array_fill(0, 6, 0);
        $opsenDenda = array_fill(0, 6, 0);

        // format dd/mm/yyyy
        // $tg_berlaku_opsen = '05/01/2024';

        $sel_tgl = $this->selisih_tgl($tg_berlaku_opsen, $tg_akhir_pkb_yad);

        // echo json_encode([
        //     'tgl_opsen' => $tg_berlaku_opsen,
        //     'tgl_pkb_yad' => $tg_akhir_pkb_yad,
        //     'sel_tgl' => $sel_tgl,
        // ]);die();

        $y = $sel_tgl['y'];
        $m = $sel_tgl['m'];

        // ts=time stamp
        $ts_tg_akhir_pkb_yad = $this->to_date($tg_akhir_pkb_yad);
        $ts_tg_berlaku_opsen = $this->to_date($tg_berlaku_opsen);

        if ($ts_tg_akhir_pkb_yad < $ts_tg_berlaku_opsen) {
            return [
                'pokok'       => [0, 0, 0, 0, 0, 0],
                'denda'       => [0, 0, 0, 0, 0, 0],
                'rumus_pokok' => $rumus_pokok,
                'rumus_denda' => $rumus_denda,
                'total_pokok' => 0,
                'total_denda' => 0,
                'total'       => 0,
                'jml_thn'     => 0,
                'jml_bln'     => 0,

            ];
        }

        for ($i = 0; $i < $y; $i++) {
            $opsenPokok[$i] = $this->pembulatan($pkb[$i] * (66 / 100));
            $opsenDenda[$i] = $this->pembulatan($den_pkb[$i] * (66 / 100));

            $rumus_pokok[$i] = "$pkb[$i] * 66%";
            $rumus_denda[$i] = "$den_pkb[$i] * 66%";
        }

        $sumOpsenPokok = array_sum($opsenPokok);
        $sumOpsenDenda = array_sum($opsenDenda);

        return [
            'pokok'       => $opsenPokok,
            'denda'       => $opsenDenda,
            'rumus_pokok' => $rumus_pokok,
            'rumus_denda' => $rumus_denda,
            'total_pokok' => $sumOpsenPokok,
            'total_denda' => $sumOpsenDenda,
            'total'       => $sumOpsenPokok + $sumOpsenDenda,
            'jml_thn'     => $y,
            'jml_bln'     => $m,
        ];
    }

    public function getmrk(&$kd_merek_kb, $nm_merek_kb, $nm_model_kb, $nm_jenis_kb)
    {

        $kode = substr($kd_merek_kb, 0, 3);
        switch ($kode) {
            case "101":
                $nm_jenis_kb = "SEDAN";
                break;

            case "102":
                $nm_jenis_kb = "JEEP";
                break;

            case "103":
                $nm_jenis_kb = "MINIBUS";
                break;

            case "351":
                if ($nm_jenis_kb == "LIGH TRUK") {
                    $nm_jenis_kb = "LIGHT TRUCK";
                }

                break;

            case "401":
                if ($nm_jenis_kb == "TRUK") {
                    $nm_jenis_kb = "TRUCK";
                }

                break;

            case "701":
                $nm_jenis_kb = "SPD. MOTOR R2";
                break;

            case "702":
                $nm_jenis_kb = "SPD. MOTOR R3";
                break;
        }

        $s = substr($nm_jenis_kb, -3);
        if (substr($s, 0, 1) == "/") {
            $nm_jenis_kb = substr($nm_jenis_kb, 0, -3);
        }

        $mrk1  = $this->setmodel($nm_merek_kb, $nm_model_kb, $nm_jenis_kb);
        $mrk1b = str_replace("0", "O", $mrk1);

        $sql = "SELECT nm_merek_kb, nm_model_kb, nm_jenis_kb
                FROM t_merekkb
                WHERE kd_merek_kb = '$kd_merek_kb'";
        $datamrk = $this->dbonl->getrow($sql);

        $found_mrk = false;

        if ($datamrk and is_array($datamrk)) {
            $mrk2  = $this->setmodel($datamrk['nm_merek_kb'], $datamrk['nm_model_kb'], $datamrk['nm_jenis_kb']);
            $mrk2b = str_replace("0", "O", $mrk2);

            if ($mrk1 == $mrk2 || $mrk1b == $mrk2b) {
                $found_mrk = true;
            }
        }

        if (! $found_mrk) {

            $sql = "SELECT kd_merek_kb, str_merekkb
                    FROM t_merekkb
                    WHERE nm_merek_kb = '$nm_merek_kb'
                    AND nm_jenis_kb = '$nm_jenis_kb'";

            $rs = $this->dbonl->query($sql);
            while ($row = $this->dbonl->fetch_assoc($rs)) {
                $mrk2  = trim($row['str_merekkb']);
                $mrk2b = str_replace("0", "O", $mrk2);

                if ($mrk1 == $mrk2 || $mrk1b == $mrk2b) {
                    $kd_merek_kb = $row['kd_merek_kb'];
                    $found_mrk   = true;
                    break;
                }
            }

            if (! $found_mrk) {
                $sql = "SELECT kd_merek_kb, nm_merek_kb, nm_model_kb, nm_jenis_kb
                        FROM t_merekkb
                        WHERE str_merekkb = '$mrk1'";
                $datamrk = $this->dbonl->getrow($sql);
                if (! $datamrk) {
                    $this->set_error("MOHON MAAF, DATA KODING $kd_merek_kb BELUM TERDATA DI SERVER INDUK!, HUBUNGI RK!", -3);
                    return false;
                }
                $mrk2  = $this->setmodel($datamrk['nm_merek_kb'], $datamrk['nm_model_kb'], $datamrk['nm_jenis_kb']);
                $mrk2b = str_replace("0", "O", $mrk2);

                if ($mrk1 == $mrk2 || $mrk1b == $mrk2b) {
                    $kd_merek_kb = $datamrk['kd_merek_kb'];
                    $found_mrk   = true;
                }
            }
        }

        if ($found_mrk) {
            /*
            if($mrk1 != $mrk2){
            set_error("MOHON MAAF, DATA KODING KENDARAAN ANDA BELUM TERDATA!", -3);
            return false;
            }
             */
            return true;
        } else {

            $this->set_error("MOHON MAAF, DATA KODING $kd_merek_kb BELUM TERDATA DI SERVER INDUK!, HUBUNGI RK!", -3);
            return false;

        }

        return true;
    }

    public function gettrfnj($kd_merek_kb, $thn)
    {

        $sql = "SELECT * FROM t_trf_nj
                WHERE kd_merek_kb = '$kd_merek_kb'
                AND thn = $thn";
        $trfnj = $this->dbonl->getrow($sql);
        if (! $trfnj) {
            $this->set_error("MOHON MAAF, TARIF NILAI JUAL KENDARAAN ANDA BELUM TERDATA!", -4);
            return false;
        }

        return $trfnj;
    }

    /*
    hitung swdkllj
     */
    public function hitswd(&$datakb)
    {

        switch ($datakb['kd_jenis_kb']) {
            case 'A':
                $kd_trf_swd = "DP";
                if ($datakb['kd_kel_kb'] == 'U') {
                    $kd_trf_swd = ($datakb['jumlah_cc'] <= 1600) ? "DU" : "EU";
                }
                break;

            case 'B':
                $kd_trf_swd = "DP";
                break;

            case 'C':
                $kd_trf_swd = "DP";
                if ($datakb['kd_kel_kb'] == 'U') {
                    $kd_trf_swd = ($datakb['jumlah_cc'] <= 1600) ? "DU" : "EU";
                }
                break;

            case 'D':
                if ($datakb['kd_kel_kb'] == "U") {
                    $kd_trf_swd = "EU";
                } else {
                    $kd_trf_swd = "EP";
                }

                break;

            case 'E':
                if ($datakb['kd_kel_kb'] == "U") {
                    $kd_trf_swd = "EU";
                } else {
                    $kd_trf_swd = "EP";
                }

                break;

            case 'F':
                $kd_trf_swd = ($datakb['jumlah_cc'] <= 2400) ? "DP" : "F";
                break;

            case 'G':
            case 'H':
                $kd_trf_swd = "F";
                break;

            case 'R':
                $kd_trf_swd = 'C1';
                if ($datakb['jumlah_cc'] < 50 && $datakb['kd_bbm'] != 5) {
                    $kd_trf_swd = 'A';
                } elseif ($datakb['jumlah_cc'] > 250) {
                    $kd_trf_swd = 'C2';
                }

                break;
        }

        if ($datakb['kd_jenis_kb'] != 'R' && in_array($datakb['kd_fungsi'], ['06', '07', '08'])) {
            $kd_trf_swd = 'A';
        }

        $datakb['kd_trf_swd'] = $kd_trf_swd;

        $tg_daftar = $this->tg_daftar;
        $this->tarif_swd($tg_daftar, $kd_trf_swd, 12);

        $tg_daftar   = $this->tg_daftar;
        $tg_akhir_jr = $datakb['tg_akhir_jr'];

        $d_tg_daftar   = $this->to_date($tg_daftar);
        $d_tg_akhir_jr = $this->to_date($tg_akhir_jr);

        if ($datakb['kd_kel_kb'] == 'D') {
            if ($d_tg_akhir_jr > $d_tg_daftar) {
                $sel_tgl = $this->selisih_tgl($tg_daftar, $tg_akhir_jr);
                if ($sel_tgl['n'] > 90) {
                    $this->set_error("MOHON MAAF, KENDARAAN ANDA BELUM SAATNYA DAFTAR ULANG!", -1);
                    return 0;
                }
            }
        }

        $swd_pok = [];
        $swd_den = [];

        // Initialize the arrays for four elements
        for ($i = 0; $i <= 4; $i++) {
            $swd_pok[$i] = 0;
            $swd_den[$i] = 0;
        }

        $terlambat = false;
        if ($d_tg_akhir_jr < $d_tg_daftar) {
            $terlambat = true;
        }

        $sel_tgl              = $this->selisih_tgl($tg_akhir_jr, $tg_daftar);
        $datakb['jml_thn_jr'] = $sel_tgl['y'] > 5 ? 5 : $sel_tgl['y'] + 1;
        $datakb['jml_bln_jr'] = $sel_tgl['m'];

        if ($datakb['kd_kel_kb'] == 'D') {
            if (! $datakb['jt_berubah']) {
                list($d, $m, $y) = $this->split_date($tg_akhir_jr);
                $tg_akhir_jr_yad = date('d/m/Y', mktime(0, 0, 0, $m, $d, $y + $sel_tgl['y'] + 1));
                $sel_tgl2        = $this->selisih_tgl($tg_daftar, $tg_akhir_jr_yad);
                if ($sel_tgl2['n'] <= 60) {
                    $datakb['byr_dimuka'] = true;
                }

            }
        }

        $daluarsa = false;

        // sudah terlambat
        if ($sel_tgl['n'] > 0) {
            // $d_tgl = mktime(0, 0, 0, 1, 1, $y+$sel_tgl['y']);
            $d_tg_daluarsa = mktime(0, 0, 0, 1, 1, date('Y') - 4);
            // sudah daluarsa
            if ($d_tg_akhir_jr < $d_tg_daluarsa) {
                $daluarsa        = true;
                list($d, $m, $y) = $this->split_date($tg_akhir_jr);
                if ($datakb['jt_berubah']) {
                    list($d, $m, $y) = $this->split_date($tg_daftar);
                }
                $y = date('Y', $d_tg_daluarsa);
                // hitung tunggakannya
                $k = -1;
                for ($i = 4; $i > 0; $i--) {
                    $k++;
                    $tgl         = date('d/m/Y', mktime(0, 0, 0, $m, $d, $y + $k));
                    $trfswd      = $this->tarif_swd($tgl, $kd_trf_swd, 12);
                    $swd_pok[$i] = $trfswd['prorata_12'];
                    $swd_den[$i] = $swd_pok[$i] - $trfswd['krt_swd'];

                    if ($datakb['kd_jenis_kb'] != 'R' && in_array($datakb['kd_fungsi'], ['06', '07', '08'])) {
                        $swd_den[$i] = 0;
                    }
                }

            } else {
                // belum daluarsa

                list($d, $m, $y) = $this->split_date($tg_akhir_jr);

                // jatuh tempo berubah
                if ($datakb['jt_berubah']) {

                    // tunggakannya
                    $k = -1;
                    for ($i = $sel_tgl['y']; $i > 0; $i--) {
                        $k++;
                        if ($i < 5) {
                            $tgl         = date('d/m/Y', mktime(0, 0, 0, $m, $d, $y + $k));
                            $trfswd      = $this->tarif_swd($tgl, $kd_trf_swd, 12);
                            $swd_pok[$i] = intval($trfswd['prorata_12']);
                            $swd_den[$i] = $swd_pok[$i] - $trfswd['krt_swd'];
                        }
                    }

                    // prorata s/d tgl. pendaftaran
                    list($d, $m, $y) = $this->split_date($tg_daftar);

                    // tarif prorata
                    $trfswd = $this->tarif_swd($tg_daftar, $kd_trf_swd, $m);
                    $s      = (strlen(m) == 1) ? "0$m" : $m;

                    // proratanya
                    $swd_pok[0] = $trfswd["prorata_$s"];
                    $swd_den[0] = 0;

                } else {
                    // jatuh tempo tidak berubah

                    // kalo bayar dimuka sekaligus, jumlah thn. tgk + 1
                    $n = ($datakb['byr_dimuka']) ? 1 : 0;

                    // tunggakannya
                    $k = -1;
                    for ($i = $sel_tgl['y'] + $n; $i > 0; $i--) {
                        $k++;
                        if ($i < 5) {
                            $tgl         = date('d/m/Y', mktime(0, 0, 0, $m, $d, $y + $k));
                            $trfswd      = $this->tarif_swd($tgl, $kd_trf_swd, 12);
                            $swd_pok[$i] = intval($trfswd['prorata_12']);

                            $swd_den[$i] = $swd_pok[$i] - $trfswd['krt_swd'];
                        }
                    }

                }
                // belum daluarsa
            }

            list($d, $m, $y) = $this->split_date($tg_akhir_jr);
            $tg_pre_jr       = date('d/m/Y', mktime(0, 0, 0, $m, $d,
                $y + $sel_tgl['y']));
            if ($datakb['jt_berubah']) {
                // dihitung dari tgl. pendaftaran
                $trfswd = $this->tarif_swd($tg_daftar, $kd_trf_swd, 12);
            } else {

                if ($datakb['byr_dimuka']) {
                    $trfswd    = $this->tarif_swd($tg_daftar, $kd_trf_swd, 12);
                    $tg_pre_jr = date('d/m/Y', mktime(0, 0, 0, $m, $d,
                        $y + $sel_tgl['y'] + 1));
                } else {
                    $trfswd = $this->tarif_swd($tg_pre_jr, $kd_trf_swd, 12);
                }
            }
            // pokok tahun berjalan (nilainya ditambah dengan proratanya)
            $swd_pok[0] += intval($trfswd['prorata_12']);

            // denda tahun berjalan
            // $swd_den[0] = $trfswd['prorata_12'] - $trfswd['krt_swd'];
            $swd_den[0] = $this->hit_den_swd($tg_daftar, $tg_pre_jr,
                intval($trfswd['prorata_12']) - intval($trfswd['krt_swd']));

            if ($datakb['kd_jenis_kb'] != 'R' && in_array($datakb['kd_fungsi'], ['06', '07', '08'])) {
                $swd_den[0] = 0;
                $swd_den[1] = 0;
                $swd_den[2] = 0;
                $swd_den[3] = 0;
                $swd_den[4] = 0;
            }

            if ($datakb['byr_dimuka']) {
                $swd_den[0] = 0;
            }

        } else {
            // belum terlambat

            // kalo jatuh temponya berubah?
            if ($datakb['jt_berubah']) {
                // set tgl. jt jr yad.
                list($d, $m, $y) = $this->split_date($tg_daftar);
                $tg_akhir_jr_yad = date('d/m/Y', mktime(0, 0, 0, $m, $d, $y + 1));

                // hitung selisihnya dgn. tgl. akhir jr yl.
                $sel_tgl = $this->selisih_tgl($tg_akhir_jr, $tg_akhir_jr_yad);

                // jumlah bulan pengenaan prorata
                $m = $sel_tgl['m'];
                if ($sel_tgl['d'] > 0) {
                    $m++;
                }

                // tarif swdkllj
                $trfswd = $this->tarif_swd($tg_daftar, $kd_trf_swd, $m);
                $s      = (strlen($m) == 1) ? "0$m" : $m;

                // swdkllj yang harus dibayar!
                $swd_pok[0] = $trfswd["prorata_$s"];
                $swd_den[0] = 0;
            } else {
                // jatuh tempo tidak berubah!

                // tarif swdkllj
                $trfswd = $this->tarif_swd($tg_daftar, $kd_trf_swd, 12);

                // swdkllj yang harus dibayar!
                $swd_pok[0] = intval($trfswd['prorata_12']);
                $swd_den[0] = 0;
            }
        }

        // kalo ada pemutihan
        if ($datakb['pemutihan'] == "Y") {

            // sebelum pemutihan
            $pok = 0;
            foreach ($swd_pok as &$value) {
                $value = $this->pembulatan($value);
                $pok += $value;
            }

            $den = 0;
            foreach ($swd_den as &$value) {
                $value = $this->pembulatan($value);
                if ($value > 100000) {
                    $value = 100000;
                }

                $den += $value;
            }

            $tot = $pok + $den;

            $datakb['pok_swd_awal'] = $pok;
            $datakb['den_swd_awal'] = $den;
            $datakb['tot_swd_awal'] = $tot;

            $set_pp = $datakb['set_pp'];

            // pemutihan pokok swdkllj
            switch ($set_pp['pokok_swdkllj']) {
                case "0":
                    $swd_pok[0] = 0;
                    $swd_pok[1] = 0;
                    $swd_pok[2] = 0;
                    $swd_pok[3] = 0;
                    $swd_pok[4] = 0;
                    break;

                case "1":
                    $swd_pok[1] = 0;
                    $swd_pok[2] = 0;
                    $swd_pok[3] = 0;
                    $swd_pok[4] = 0;
                    break;

                case "2":
                    $swd_pok[2] = 0;
                    $swd_pok[3] = 0;
                    $swd_pok[4] = 0;
                    break;

                case "3":
                    $swd_pok[3] = 0;
                    $swd_pok[4] = 0;
                    break;

                case "4":
                    $swd_pok[4] = 0;
                    break;
            }

            // pemutihan denda swdkllj
            switch ($set_pp['denda_swdkllj']) {
                case "0":
                    $swd_den[0] = 0;
                    $swd_den[1] = 0;
                    $swd_den[2] = 0;
                    $swd_den[3] = 0;
                    $swd_den[4] = 0;
                    $swd_den[5] = 0;
                    break;

                case "1":
                    $swd_den[1] = 0;
                    $swd_den[2] = 0;
                    $swd_den[3] = 0;
                    $swd_den[4] = 0;
                    break;

                case "2":
                    $swd_den[2] = 0;
                    $swd_den[3] = 0;
                    $swd_den[4] = 0;
                    break;

                case "3":
                    $swd_den[3] = 0;
                    $swd_den[4] = 0;
                    break;

                case "4":
                    $swd_den[4] = 0;
                    break;
            }
        }

        $pok = 0;
        foreach ($swd_pok as &$value) {
            $value = $this->pembulatan($value);
            $pok += $value;
        }

        $den = 0;
        foreach ($swd_den as &$value) {
            $value = $this->pembulatan($value);
            if ($value > 100000) {
                $value = 100000;
            }

            $den += $value;
        }

        $datakb['swd_pok'] = $swd_pok;
        $datakb['swd_den'] = $swd_den;
        $tot               = $pok + $den;

        $datakb['pok_swd_akhir'] = $pok;
        $datakb['den_swd_akhir'] = $den;
        $datakb['tot_swd_akhir'] = $tot;

        if ($datakb['pemutihan'] == 'Y') {
            $datakb['jml_pp_swd'] = $datakb['tot_swd_awal'] -
                $datakb['tot_swd_akhir'];
        }

        // $datakb['pokok_swd'] = number_format($pok, 0, ",", ".");
        // $datakb['denda_swd'] = number_format($den, 0, ",", ".");
        // $datakb['total_swd'] = number_format($tot, 0, ",", ".");

        if ($datakb['jt_berubah']) {
            list($d, $m, $y)           = $this->split_date($tg_daftar);
            $datakb['tg_akhir_jr_yad'] = date('d/m/Y', mktime(0, 0, 0, $d, $m, $y + 1));
        } else {
            $n                         = ($datakb['byr_dimuka']) ? 2 : 1;
            list($d, $m, $y)           = $this->split_date($tg_akhir_jr);
            $datakb['tg_akhir_jr_yad'] = date('d/m/Y', mktime(0, 0, 0, $m, $d, $y + $sel_tgl['y'] + $n));
        }

        return [
            "swd_pok" => $swd_pok,
            "swd_den" => $swd_den,
            "total"   => $tot,
            "pokok"   => $pok,
            "denda"   => $den,

        ];
    }

    public function tarif_swd($tgl, $kd_trf_swd, $bln)
    {

        $tgl = $this->samlib->to_dbdate($tgl);

        if (strlen($bln) == 1) {
            $bln = "0$bln";
        }

        $data = "prorata_" . $bln;
        $sql  = "SELECT $data, krt_swd FROM t_trf_swd
                WHERE tg_dari <= '$tgl' AND tg_sampai >= '$tgl'
                AND kd_trf_swd = '$kd_trf_swd'";

        $row = $this->dbonl->getrow($sql);
        if ($row !== false) {                               // Check if $row is not false
            if (isset($row[$data]) && isset($row['krt_swd'])) { // Ensure the keys exist
                if ($row[$data] == $row['krt_swd']) {
                    $row['krt_swd'] = 0;
                }
            }
        } else {
            return $row;
        }

        return $row;

    }

    public function hit_den_swd($tg_tetap, $tg_akhir, $trf_swd)
    {

        $d_tg_tetap = $this->to_date($tg_tetap);
        $d_tg_akhir = $this->to_date($tg_akhir);

        $sel_tgl = $this->selisih_tgl($tg_akhir, $tg_tetap);
        $n       = $sel_tgl['n'];

        $pct = 0;

        if ($n > 270) {
            $pct = 100;

        } elseif ($n > 180) {
            $pct = 75;

        } elseif ($n > 90) {
            $pct = 50;

        } else {
            if ($n > 0) {
                $pct = 25;
            }

        }

        $denda = ($pct / 100) * $trf_swd;
        if ($denda > 100000) {
            $denda = 100000;
        }

        return $denda;
    }

    /*
    hitung pnbp tnkb
     */
    public function hittnkb($datakb)
    {

        $tg_daftar     = $this->tg_daftar;
        $tg_akhir_stnk = $datakb['tg_akhir_stnk'];

        $d_tg_daftar     = $this->to_date($tg_daftar);
        $d_tg_akhir_stnk = $this->to_date($tg_akhir_stnk);

        $pnbp_tnkb = 0;

        # stnk sudah habis
        if ($d_tg_akhir_stnk <= $d_tg_daftar ||
            // atau akan habis pada thn. ybs
            $this->year($tg_akhir_stnk) == $this->year($tg_daftar)) {
            if ($datakb['kd_jenis_kb'] == "R") {
                $pnbp_tnkb = $this->samlib->p_param("BEA-PLAT-R2", 60000);
            } else {
                $pnbp_tnkb = $this->samlib->p_param("BEA-PLAT-R4", 100000);
            }
        }

        return $pnbp_tnkb;
    }

    /*
    hitung pnbp stnk
     */
    public function hitstnk($datakb)
    {

        $tg_daftar     = $this->tg_daftar;
        $tg_akhir_pkb  = $datakb['tg_akhir_pkb'];
        $tg_akhir_stnk = $datakb['tg_akhir_stnk'];

        $d_tg_daftar     = $this->to_date($tg_daftar);
        $d_tg_akhir_pkb  = $this->to_date($tg_akhir_pkb);
        $d_tg_akhir_stnk = $this->to_date($tg_akhir_stnk);

        $d_tg_kena_pnbp = mktime(0, 0, 0, 1, 6, 2016);
        $tg_kena_pnbp   = date('d/m/Y', $d_tg_kena_pnbp);

        if ($datakb['kd_jenis_kb'] == "R") {
            $pnbp_sah_stnk = $this->samlib->p_param("BEA-SAH-STNK-R2", 0);
            $pnbp_ctk_stnk = $this->samlib->p_param("BEA-STNK-R2", 100000);
        } else {
            $pnbp_sah_stnk = $this->samlib->p_param("BEA-SAH-STNK-R4", 0);
            $pnbp_ctk_stnk = $this->samlib->p_param("BEA-STNK-R4", 200000);
        }

        // Case 1: STNK belum mati
        if ($d_tg_akhir_stnk > $d_tg_daftar) {

            // belum terlambat
            if ($d_tg_akhir_pkb >= $d_tg_daftar) {

                $pnbp_stnk = $pnbp_sah_stnk;

                # harus cetak stnk
                $sel_tgl = $this->selisih_tgl($tg_daftar, $tg_akhir_stnk);
                if ($sel_tgl['n'] <= 90) {
                    $pnbp_stnk = $pnbp_ctk_stnk;
                }

            } else {

                // sudah terlambat
                while ($this->to_date($tg_akhir_pkb) < $d_tg_kena_pnbp) {
                    $tg_akhir_pkb = $this->addyear($tg_akhir_pkb, 1);
                }

                $sel_tgl = $this->selisih_tgl($tg_akhir_pkb, $tg_daftar);

                $y = $sel_tgl['y'];
                if ($sel_tgl['m'] > 0 || $sel_tgl['d'] > 0) {
                    $y++;
                }

                if ($datakb['byr_dimuka']) {
                    if ($datakb['ctk_stnk'] != "1") {
                        $y++;
                    }
                }

                $pnbp_stnk = $y * $pnbp_sah_stnk;

                // harus cetak stnk
                if ($datakb['ctk_stnk'] == '1') {
                    $pnbp_stnk += $pnbp_ctk_stnk;
                }
            }
        } else {

            // Case 2: STNK sudah mati

            while (true) {
                $tg_akhir_yad = $this->addyear($tg_akhir_stnk, 5);
                if ($this->to_date($tg_akhir_yad) > $d_tg_daftar) {
                    break;
                } else {
                    $tg_akhir_stnk = $tg_akhir_yad;
                }

            }

            // kena perpanjangan
            $pnbp_stnk = $pnbp_ctk_stnk;

            $tg_akhir_stnk = $this->addyear($tg_akhir_stnk, 1);

            $d = $this->day($tg_akhir_pkb);
            $m = $this->month($tg_akhir_pkb);
            $y = $this->year($tg_akhir_stnk);

            $n = $this->max_hari($m, $y);
            if ($d > $n) {
                $d = 1;
                $m++;
            }

            $tg_akhir_pkb = date('d/m/Y', mktime(0, 0, 0, $m, $d, $y));

            while ($this->to_date($tg_akhir_pkb) < $d_tg_kena_pnbp) {
                $tg_akhir_pkb = $this->addyear($tg_akhir_pkb, 1);
            }

            $sel_tgl = $this->selisih_tgl($tg_akhir_pkb, $tg_daftar);

            $y = $sel_tgl['y'];
            if ($sel_tgl['m'] > 0 || $sel_tgl['d'] > 0) {
                $y++;
            }

            if ($datakb['byr_dimuka']) {
                $y++;
            }

            $pnbp_stnk += $pnbp_sah_stnk * $y;
        }

        return $pnbp_stnk;
    }

    public function set_error($msg, $no)
    {
        $this->error  = true;
        $this->errmsg = $msg;
        $this->errno  = $no;
    }

    public function pembulatan($n)
    {
        $m = $n;
        if ($n > 0) {
            $m = round($n / 100) * 100;
            if ($m < $n) {
                $m += 100;
            }

        }
        return $m;
    }

    public function split_date($tgl)
    {
        list($d, $m, $y) = preg_split('/[-\/]/', $tgl);
        if (checkdate($m, $d, $y)) {
            return [$d, $m, $y];
        } else {
            return [0, 0, 0];
        }

    }
    private function is_hari_libur($tanggal)
    {
        $query = "SELECT * FROM t_hr_libur WHERE tgl = '$tanggal'";
        $s     = $this->dbonl->getrow($query, 'd/m/Y');

        return $s;
    }

    public function selisih_tgl($s1, $s2)
    {

        $tgl1 = $this->to_date($s1);
        $tgl2 = $this->to_date($s2);

        $tgl1_db_format = date('Y-m-d', $tgl1); // Pastikan format tanggal awal

        // not a date?
        if (! $tgl1 || ! $tgl2) {
            return ['d' => 0, 'm' => 0, 'y' => 0, 'n' => 0];
        }

        if ($tgl2 < $tgl1) {
            return ['d' => 0, 'm' => 0, 'y' => 0, 'n' => 0];
        }

        if (date('w') == 1) {               // 'w' returns 1 for Monday (current day)
            if (date('w', $tgl1) == 0) {        // 'w' returns 0 for Sunday (target date)
                $tgl1 = strtotime('+1 day', $tgl1); // Add 1 day to the timestamp
            }
        } else {
            while ($this->is_hari_libur($tgl1_db_format)) {
                $tgl1           = strtotime("+1 day", $tgl1); // Tambah 1 hari
                $tgl1_db_format = date('Y-m-d', $tgl1);       // Update format tanggal untuk dicek ulang
            }
        }

        $s1 = date('d/m/Y', $tgl1);

        $s1 = $this->samlib->to_dbdate($s1);
        $s2 = $this->samlib->to_dbdate($s2);

        $datetime1 = new DateTime($s1);
        $datetime2 = new DateTime($s2);

        $diff = $datetime2->diff($datetime1);

        return ['d' => $diff->d, 'm' => $diff->m, 'y' => $diff->y, 'n' => $diff->days];

    }

    public function to_date($s)
    {
        if (empty($s)) {
            return false;
        }

        $parts = preg_split('/[-\/]/', $s);

        if (count($parts) !== 3) {
            return false; // Handle the case where the input doesn't have exactly 3 parts
        }

        list($d, $m, $y) = $parts;
        if (checkdate($m, $d, $y)) {
            return mktime(0, 0, 0, $m, $d, $y);
        } else {
            return false;
        }
    }

    public function addyear($s, $n)
    {
        if (empty($s)) {
            return false;
        }

        $parts = preg_split('/[-\/]/', $s);

        if (count($parts) !== 3) {
            return false; // Handle the case where the input doesn't have exactly 3 parts
        }

        list($d, $m, $y) = $parts;
        if (checkdate($m, $d, $y)) {
            return date('d/m/Y', mktime(0, 0, 0, $m, $d, $y + $n));
        } else {
            return false;
        }

    }

    public function addmonth($s, $n)
    {
        if (empty($s)) {
            return false;
        }

        $parts = preg_split('/[-\/]/', $s);

        if (count($parts) !== 3) {
            return false; // Handle the case where the input doesn't have exactly 3 parts
        }

        list($d, $m, $y) = $parts;
        if (checkdate($m, $d, $y)) {
            return date('d/m/Y', mktime(0, 0, 0, $m + $n, $d, $y));
        } else {
            return false;
        }

    }

    public function year($s)
    {
        if (empty($s)) {
            return false;
        }

        $parts = preg_split('/[-\/]/', $s);

        if (count($parts) !== 3) {
            return false; // Handle the case where the input doesn't have exactly 3 parts
        }

        list($d, $m, $y) = $parts;
        if (checkdate($m, $d, $y)) {
            return $y;
        } else {
            return false;
        }

    }

    public function month($s)
    {
        if (empty($s)) {
            return false;
        }

        $parts = preg_split('/[-\/]/', $s);

        if (count($parts) !== 3) {
            return false; // Handle the case where the input doesn't have exactly 3 parts
        }

        list($d, $m, $y) = $parts;
        if (checkdate($m, $d, $y)) {
            return $m;
        } else {
            return false;
        }

    }

    public function day($s)
    {
        if (empty($s)) {
            return false;
        }

        $parts = preg_split('/[-\/]/', $s);

        if (count($parts) !== 3) {
            return false; // Handle the case where the input doesn't have exactly 3 parts
        }

        list($d, $m, $y) = $parts;
        if (checkdate($m, $d, $y)) {
            return $d;
        } else {
            return false;
        }

    }

    public function max_hari($m, $y)
    {
        if ($m == 12) {
            return 31;
        } else {
            return date('d', mktime(0, 0, 0, $m + 1, 1, $y) - 1);
        }

    }

    public function setmodel($nm_merek_kb, $nm_model_kb, $nm_jenis_kb)
    {
        $s = $this->strip_mrk($nm_merek_kb) . $this->strip_mrk($nm_model_kb) . $this->strip_mrk($nm_jenis_kb);
        return $s;
    }

    public function strip_mrk($s)
    {
        // Ensure $s is not null and is a string
        if ($s === null) {
            $s = '';
        }

        $s = strtoupper(trim($s));
        $s = str_replace(' ', '', $s);
        $s = preg_replace('/[[:punct:]]/', '', $s); // Corrected pattern with delimiters
        $s = str_replace('MANUAL', 'MT', $s);
        $s = str_replace('AUTOMATIC', 'AT', $s);
        $s = str_replace('CC', '', $s);

        return $s;
    }

    private function ret_err($message, $status = 500)
    {
        return [
            'status'  => $status,
            'message' => $message,
            'data'    => null,
        ];
    }

}
