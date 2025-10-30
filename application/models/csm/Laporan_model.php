<?php
/**
 *
 * @ CSM 3.3 extends
 * @ Framework      : CodeIgniter 3.1.13
 * @ JQuery         : EasyUI 1.10.2
 * @ CRUD           : CSM 2.0.0
 * @ CSS            : CSM 2.0.0
 * @ Auth/Session   : Ion-Auth 3
 * @ Rest Api       : RESTful 3.0.0
 * @ Author         : eriadiChaniago
 * @ Release on     : 09-05-2023
 * @ Website        : codesysmep.id
 * @ Email          : eriadiChaniago@gmail.com
 *
 **/
defined('BASEPATH') or exit('No direct script access allowed');

class Laporan_model extends CI_Model
{
    protected $db_conn;

    public function __construct()
    {
        parent::__construct();
        date_default_timezone_set('Asia/Jakarta');
        $this->set_database_connection();

        $this->db_conn->db_debug = false;
    }

    protected function set_database_connection()
    {
        $kd_wilayah = $this->session->userdata('kd_wilayah');

        switch ($kd_wilayah) {
            case '001':
                $this->db_conn = $this->load->database('KOTA', true);
                break;
            case '002':
                $this->db_conn = $this->load->database('BATANGHARI', true);
                break;
            case '003':
                $this->db_conn = $this->load->database('TANJABBARAT', true);
                break;
            case '004':
                $this->db_conn = $this->load->database('MERANGIN', true);
                break;
            case '005':
                $this->db_conn = $this->load->database('BUNGO', true);
                break;
            case '006':
                $this->db_conn = $this->load->database('KERINCI', true);
                break;
            case '007':
                $this->db_conn = $this->load->database('TANJABTIMUR', true);
                break;
            case '008':
                $this->db_conn = $this->load->database('MUARO', true);
                break;
            case '009':
                $this->db_conn = $this->load->database('SAROLANGUN', true);
                break;
            case '010':
                $this->db_conn = $this->load->database('TEBO', true);
                break;
            case '011':
                $this->db_conn = $this->load->database('SUNGAIPENUH', true);
                break;
            default:
                $this->db_conn = $this->load->database('default', true);
                break;
        }
    }

    public function get_db_conn()
    {
        return $this->db_conn;
    }

    public function lap_penerimaan_harian($tanggal)
    {
        $tanggal = $this->format_date($tanggal, 'd-m-Y');
        $sql = "
    		SELECT '' As no_urut, no_noticepp AS no_skpd, no_polisi,
			   (
			   		bea_pkb_pok + bea_pkb_den + bea_pkb_tgk1 + bea_pkb_den1 +
			    	bea_pkb_tgk2 + bea_pkb_den2 + bea_pkb_tgk3 + bea_pkb_den3 +
			    	bea_pkb_tgk4 + bea_pkb_den4 + bea_pkb_tgk5 + bea_pkb_den5 +
			    	bea_denkas_pkb + bea_bbn1_pok + bea_bbn1_den + bea_bbn_tgk1 + bea_bbn_den1 + bea_denkas_bbn1 +
			       	bea_bbn2_pok + bea_bbn2_den + bea_bbn_tgk2 + bea_bbn_den2 + bea_denkas_bbn2 +
			       	bea_swdkllj_pok + bea_swdkllj_den + bea_swdkllj_tgk1 + bea_swdkllj_den1 +
			        bea_swdkllj_tgk2 + bea_swdkllj_den2 + bea_swdkllj_tgk3 + bea_swdkllj_den3 +
			        bea_swdkllj_tgk4 + bea_swdkllj_den4 + bea_denkas_swd
			   	) AS jumlah,
			   	TO_CHAR(tg_awal_pkb::date, 'dd/mm/yyyy') As tg_awal_pkb,
			   	TO_CHAR(tg_akhir_pkb::date, 'dd/mm/yyyy') As tg_akhir_pkb,
			   	kd_mohon as keterangan
			FROM t_trnkb
			WHERE tg_bayar = '{$tanggal}'
				AND no_noticepp IS NOT null
			ORDER BY no_noticepp ASC
    	";
        $query = $this->db_conn->query($sql);
        if (!$query) {
            $this->query_error_exception();
        }
        $data = $query->result_array();
        foreach ($data as $i => $r) {
            $data[$i]['no_urut'] = $i + 1;
            $data[$i]['jumlah'] = number_format($data[$i]['jumlah'], 0, ',', '.');
        }
        return $data;
    }

    public function lap_rekap_harian($tanggal)
    {
        $tanggal = $this->format_date($tanggal, 'd-m-Y');

        $sql = "
    		SELECT '' As no_urut, kd_lokasi, kd_wilayah,
				SUM(
					bea_pkb_pok + bea_pkb_den +   bea_pkb_tgk1 + bea_pkb_den1 +   bea_pkb_tgk2 + bea_pkb_den2 +
				  	bea_pkb_tgk3 + bea_pkb_den3 +  bea_pkb_tgk4 + bea_pkb_den4 +  bea_pkb_tgk5 + bea_pkb_den5 +
				  	bea_denkas_pkb
				) AS pkb,
				SUM(
					bea_bbn1_pok + bea_bbn1_den +   bea_bbn_tgk1 + bea_bbn_den1 +   bea_denkas_bbn1
				) AS bbn1,
				SUM(
					bea_bbn2_pok + bea_bbn2_den +   bea_bbn_tgk2 + bea_bbn_den2 +  bea_denkas_bbn2
				) AS bbn2,
				SUM(
					bea_swdkllj_pok + bea_swdkllj_den +  bea_swdkllj_tgk1 + bea_swdkllj_den1 +
					bea_swdkllj_tgk2 + bea_swdkllj_den2 +bea_swdkllj_tgk3 + bea_swdkllj_den3 +
					bea_swdkllj_tgk4 + bea_swdkllj_den4 +bea_denkas_swd
				) AS jr
			FROM t_trnkb
			WHERE tg_bayar = '{$tanggal}'
			GROUP BY kd_lokasi, kd_wilayah
			ORDER BY kd_lokasi
    	";
        $query = $this->db_conn->query($sql);
        if (!$query) {
            $this->query_error_exception();
        }
        $data = $query->result_array();
        foreach ($data as $i => $r) {
            $data[$i]['no_urut'] = $i + 1;
            $data[$i]['pkb'] = number_format($data[$i]['pkb'], 0, ',', '.');
            $data[$i]['bbn1'] = number_format($data[$i]['bbn1'], 0, ',', '.');
            $data[$i]['bbn2'] = number_format($data[$i]['bbn2'], 0, ',', '.');
            $data[$i]['jr'] = number_format($data[$i]['jr'], 0, ',', '.');
        }
        return $data;

        /*
    simpan ke t_rkp_ma29

    columns to row

     */
    }

    public function lap_rekap_sps($tanggal)
    {
        $tanggal = $this->format_date($tanggal, 'd-m-Y');
        $tahun_anggaran = substr($tanggal, 0, 4);
        $sql = "
    		SELECT
    			'' As no_urut, t_rkp_ma29.kd_ma, t_ma29.nm_ma AS jenis,
    			SUM(t_rkp_ma29.jumlah) as jumlah, SUM(t_rkp_ma29.jumlah) as setoran
			FROM t_rkp_ma29
				LEFT JOIN t_ma29
					ON (
						t_rkp_ma29.kd_ma = t_ma29.kd_ma
			    		AND t_ma29.ta = '{$tahun_anggaran}'
			    	)
			WHERE tgl = '{$tanggal}'
				AND t_rkp_ma29.kd_wilayah = '001'
				AND t_rkp_ma29.kd_ma IN ('4.1.1.01.00', '4.1.1.03.00', '4.1.1.05.00','4.1.1.06.00', '4.1.2.02.00', '4.1.4.07.00','4.3.1.04.00')
			GROUP BY t_rkp_ma29.kd_ma, jenis
			ORDER BY t_rkp_ma29.kd_ma
    	";
        $query = $this->db_conn->query($sql);
        if (!$query) {
            $this->query_error_exception();
        }
        $data = $query->result_array();
        foreach ($data as $i => $r) {
            $data[$i]['no_urut'] = $i + 1;
            $data[$i]['jumlah'] = number_format($data[$i]['jumlah'], 0, ',', '.');
            $data[$i]['setoran'] = number_format($data[$i]['setoran'], 0, ',', '.');
        }
        return $data;
    }

    public function get_pejabat($jabatan)
    {
        $query = $this->db_conn->query("
        	SELECT
        		x.*
        	FROM t_pejabat As x
        	WHERE x.kd_jabatan = '{$jabatan}'
        ");
        $row = $query->row_array();
        return $row;
    }

    public function format_date($date, $from = 'd/m/Y', $to = 'Y-m-d')
    {
        $d = DateTime::createFromFormat($from, $date);
        return $d ? $d->format($to) : null;
    }
    public function query_error_exception()
    {
        $err = $this->db_conn->error()['message'];
        throw new Exception('Error: #' . $err);
    }
}
