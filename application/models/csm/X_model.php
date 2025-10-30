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

class X_model extends CI_Model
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

    public function get_trn($no_trn)
    {
        $query = $this->db_conn->query("
        	SELECT
        		x.*,
        		TO_CHAR(x.tg_faktur::date, 'dd/mm/yyyy') As tg_faktur,
        		TO_CHAR(x.tg_akhir_stnk::date, 'dd/mm/yyyy') As tg_akhir_stnk,
        		TO_CHAR(x.tg_akhir_pkb::date, 'dd/mm/yyyy') As tg_akhir_pkb,
        		TO_CHAR(x.tg_akhir_jr::date, 'dd/mm/yyyy') As tg_akhir_jr,
        		TO_CHAR(x.tg_bayar::date, 'dd/mm/yyyy') As tg_bayar,

        		EXTRACT('Year' FROM x.tg_daftar) As thn_daftar

        	FROM t_trnkb As x
        	WHERE x.no_trn = '{$no_trn}'
        ");
        $row = $query->row_array();
        return $row;
    }
    public function get_trnkb($no_polisi, $thn_daftar = null)
    {
        $and_tahun_daftar = '';
        if (!is_null($thn_daftar)) {
            $and_tahun_daftar = " AND EXTRACT('Year' FROM x.tg_daftar) = {$thn_daftar} ";
        }
        $query = $this->db_conn->query("
        	SELECT
        		x.*,
        		TO_CHAR(x.tg_faktur::date, 'dd/mm/yyyy') As tg_faktur,
        		TO_CHAR(x.tg_akhir_stnk::date, 'dd/mm/yyyy') As tg_akhir_stnk,
        		TO_CHAR(x.tg_akhir_pkb::date, 'dd/mm/yyyy') As tg_akhir_pkb,
        		TO_CHAR(x.tg_akhir_jr::date, 'dd/mm/yyyy') As tg_akhir_jr,
        		TO_CHAR(x.tg_bayar::date, 'dd/mm/yyyy') As tg_bayar,

        		EXTRACT('Year' FROM x.tg_daftar) As thn_daftar

        	FROM t_trnkb As x
        	WHERE TRIM(x.no_polisi) = TRIM('{$no_polisi}')
        		AND TRIM(x.kd_status) <> '0'
        		{$and_tahun_daftar}
        	ORDER BY x.tg_daftar DESC
        	LIMIT 1
        ");
        $row = $query->row_array();
        return $row;
    }
    public function get_daftar($no_trn)
    {
        $query = $this->db_conn->query("
        	SELECT
        		x.*,
        		TO_CHAR(x.tg_daftar::date, 'dd/mm/yyyy') As tg_daftar,

        		EXTRACT('Year' FROM x.tg_daftar) As thn_daftar

        	FROM t_daftar As x
        	WHERE x.no_trn = '{$no_trn}'
        ");
        $row = $query->row_array();
        return $row;
    }
    public function get_no_daftar($date)
    {
        $query = $this->db_conn->query("
        	SELECT
        		LPAD(CAST(CAST(COALESCE(MAX(substr(no_daftar, 1, 4)), '0000') AS INT) + 1 AS VARCHAR), 4, '0') AS no_daftar_baru
        	FROM t_trnkb
        	WHERE no_daftar LIKE '%{$date}%'
        ");
        $row = $query->row_array();

        $no = "0001";
        if (!is_null($row)) {
            $no = $row['no_daftar_baru'];
        }
        return "{$no}/{$date}";
    }
    public function get_no_trn($date)
    {
        $kd_lokasi = '04.00';
        $kode_terminal = '101';
        $query = $this->db_conn->query("
        	SELECT
        		LPAD(CAST(CAST(COALESCE(MAX(substr(no_trn, 1, 5)), '00000') AS INT) + 1 AS VARCHAR), 5, '0') AS no_trn_baru,
        		CAST(COALESCE(MAX(substr(no_trn, 1, 5)), '0') AS INT) + 1 AS no_urut_trn_baru
        	FROM t_trnkb
        	WHERE no_trn LIKE '%{$date}%'
        ");
        $row = $query->row_array();

        $no = "00001";
        $no_urut = 1;
        if (!is_null($row)) {
            $no = $row['no_trn_baru'];
            $no_urut = $row['no_urut_trn_baru'];
        }
        return [
            'no_trn' => "{$no}/{$kd_lokasi}/{$kode_terminal}/{$date}",
            'no_urut_trn' => $no_urut,
            'kd_lokasi' => $kd_lokasi,
        ];
    }

    public function get_data_daftar()
    {
        $filters = "";
        $tg_daftar = $this->format_date($this->input->post('tg_daftar'), 'd-m-Y');
        if (!empty($tg_daftar)) {
            $filters .= " AND DATE(x.tg_daftar) = '" . $this->db_conn->escape_str($tg_daftar) . "' ";
        }
        $search = $this->input->post('search');
        if (!empty($search)) {
            $filters .= " AND x." . $search['field'] . " LIKE '%" . $this->db_conn->escape_str($search['value']) . "%' ";
        }

        $cek = [
            'filters' => $filters,
        ];

        $sql = "
    		SELECT
    			x.*,
    			TO_CHAR(x.tg_daftar::date, 'dd/mm/yyyy') As tg_daftar,

    			REPLACE(TRIM('.' FROM x.kd_mohon), '.', ',') As kd_mohon

    		FROM t_daftar As x
            WHERE TRIM(x.kd_status) = '1'
                {$filters}
            ORDER BY x.no_trn DESC
    	";
        $query = $this->db_conn->query($sql);
        $total = $query->num_rows();
        $page = $this->input->post('page');
        if (is_null($page)) {
            $page = 1;
        }
        $rows = $this->input->post('rows');
        if (is_null($rows)) {
            $rows = 10;
        }
        $offset = ($page - 1) * $rows;
        $sql .= " LIMIT {$rows} OFFSET {$offset} ";
        $query = $this->db_conn->query($sql);
        $result = ['total' => $total, 'rows' => $query->result_array(), 'cek' => $cek];
        return $result;
    }
    public function get_data_merekkb()
    {
        $filters = "";
        $find = $this->input->post('filters');
        foreach (['kd_merek_kb', 'nm_merek_kb', 'nm_model_kb', 'nm_jenis_kb'] as $f) {
            if (isset($find[$f . '_find'])) {
                $v = $find[$f . '_find'];
                if (!empty($v)) {
                    $filters .= " AND x.{$f} LIKE '%" . $this->db_conn->escape_str($v) . "%' ";
                }
            }
        }
        /*
        if(isset($input['kd_merek_kb_find'])){
        $kd_merek_kb = $input['kd_merek_kb_find'];
        if(!empty($kd_merek_kb)){
        $filters .= " AND x.kd_merek_kb LIKE '%".$this->db_conn->escape_str($kd_merek_kb)."%' ";
        }
        }
        if(isset($input['nm_merek_kb_find'])){
        $nm_merek_kb = $input['nm_merek_kb_find'];
        if(!empty($nm_merek_kb)){
        $filters .= " AND x.nm_merek_kb LIKE '%".$this->db_conn->escape_str($nm_merek_kb)."%' ";
        }
        }
        if(isset($input['nm_model_kb_find'])){
        $nm_model_kb = $input['nm_model_kb_find'];
        if(!empty($nm_model_kb)){
        $filters .= " AND x.nm_model_kb LIKE '%".$this->db_conn->escape_str($nm_model_kb)."%' ";
        }
        }
        if(isset($input['nm_jenis_kb_find'])){
        $nm_jenis_kb = $input['nm_jenis_kb_find'];
        if(!empty($nm_jenis_kb)){
        $filters .= " AND x.nm_jenis_kb LIKE '%".$this->db_conn->escape_str($nm_jenis_kb)."%' ";
        }
        }
         */
        $sql = "
    		SELECT *
    		FROM t_merekkb As x
            WHERE x.kd_merek_kb <> ''
                {$filters}
    	";
        $query = $this->db_conn->query($sql);
        $total = $query->num_rows();
        $page = $this->input->post('page');
        if (is_null($page)) {
            $page = 1;
        }
        $rows = $this->input->post('rows');
        if (is_null($rows)) {
            $rows = 10;
        }
        $offset = ($page - 1) * $rows;
        $sql .= " LIMIT {$rows} OFFSET {$offset} ";
        $query = $this->db_conn->query($sql);
        $result = ['total' => $total, 'rows' => $query->result_array()];
        return $result;
    }

    public function enum_t_pengurus()
    {
        $query = $this->db_conn->query("
        	SELECT
        		kd_pengurus As id, CONCAT(kd_pengurus, ' - ', nm_pengurus) As text
        	FROM t_pengurus
        ");
        $result = $query->result_array();
        return $result;
    }
    public function enum_t_jen_milik()
    {
        $query = $this->db_conn->query("
        	SELECT
        		kd_jen_milik As id, CONCAT(kd_jen_milik, ' - ', nm_jen_milik) As text
        	FROM t_jen_milik
        ");
        $result = $query->result_array();
        return $result;
    }
    public function enum_t_wilayah()
    {
        $query = $this->db_conn->query("
        	SELECT
        		kd_wilayah As id, CONCAT(kd_wilayah, ' - ', nm_wilayah) As text
        	FROM t_wilayah ORDER BY kd_wilayah ASC
        ");
        $result = $query->result_array();
        return $result;
    }
    public function enum_t_kec()
    {
        $query = $this->db_conn->query("
        	SELECT
        		kd_kec As id, CONCAT(kd_kec, ' - ', nm_kec) As text, kd_wilayah As grup
        	FROM t_kec
        ");
        $result = $query->result_array();
        return $result;
    }
    public function enum_t_fungsikb()
    {
        $query = $this->db_conn->query("
        	SELECT
        		kd_fungsi As id, CONCAT(kd_fungsi, ' - ', nm_fungsi) As text
        	FROM t_fungsikb
        ");
        $result = $query->result_array();
        return $result;
    }
    public function enum_t_jeniskb()
    {
        $query = $this->db_conn->query("
        	SELECT
        		kd_jenis_kb As id, CONCAT(kd_jenis_kb, ' - ', nm_jenis_kb) As text
        	FROM t_jeniskb
        ");
        $result = $query->result_array();
        return $result;
    }
    public function enum_t_plat()
    {
        $query = $this->db_conn->query("
        	SELECT
        		kd_plat As id, CONCAT(kd_plat, ' - ', nm_plat) As text
        	FROM t_plat
        ");
        $result = $query->result_array();
        return $result;
    }
    public function enum_t_bbm()
    {
        $query = $this->db_conn->query("
        	SELECT
        		kd_bbm As id, CONCAT(kd_bbm, ' - ', nm_bbm) As text
        	FROM t_bbm
        ");
        $result = $query->result_array();
        return $result;
    }
    public function enum_t_mohon()
    {
        $query = $this->db_conn->query("
        	SELECT
        		kd_mohon As id, CONCAT(kd_mohon, ' - ', nm_mohon) As text, kd_mb As grup
        	FROM t_mohon
        	ORDER BY kd_mohon ASC
        ");
        $result = $query->result_array();
        return $result;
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
    public function query_insert($table, $data, $auto_increment = false)
    {
        $inserted = $this->db_conn->insert($table, $data);
        if (!$inserted) {
            $this->query_error_exception();
        }
        if ($auto_increment) {
            return $this->db_conn->insert_id();
        }
    }

    public function pendaftaran_nopol($nopol)
    {
        $trnkb = $this->get_trnkb($nopol);

        $trn = $this->get_no_trn(date('Ymd'));
        $data = [
            'status' => 'DAFTAR_BARU',
            'daftar' => [
                'no_polisi' => $nopol,
                'tg_daftar' => date('d/m/Y'),
                'no_daftar' => $this->get_no_daftar(date('dmY')),
                'no_trn' => $trn['no_trn'],
                'no_urut_trn' => $trn['no_urut_trn'],
                'kd_mohon' => 1,
            ],
            'trnkb' => $trnkb,
        ];

        if (!is_null($trnkb)) {
            $thn_sekarang = date('Y');
            $thn_daftar = $trnkb['thn_daftar'];
            $kd_status = (int) $trnkb['kd_status'];
            if ($kd_status == 1) { //perbaikan data registrasi
                $data['status'] = 'PERBAIKAN';

                $data['daftar']['tg_daftar'] = $trnkb['tg_daftar'];
                $data['daftar']['no_daftar'] = $trnkb['no_daftar'];
                $data['daftar']['no_trn'] = $trnkb['no_trn'];
                $data['daftar']['no_urut_trn'] = $trnkb['no_urut_trn'];
                $data['daftar']['kd_mohon'] = str_replace('.', ',', trim($trnkb['kd_mohon'], '.'));

            } else {
                if ($thn_daftar == $thn_sekarang) { //telah daftar dalam tahun berjalan
                    return ['status' => false, 'message' => 'No. Polisi tidak ditemukan!', 'data' => $data];
                } else {
                    $data['status'] = 'DAFTAR_ULANG';

                    $data['daftar']['kd_mohon'] = 2;
                }
            }
        }

        return ['status' => true, 'message' => 'Pendaftaran No. Polisi', 'data' => $data];
    }
    public function pendaftaran_proses($status, $daftar, $trnkb)
    {
        //define
        $tg_daftar = date('Y-m-d');
        $no_daftar = $this->get_no_daftar(date('dmY'));
        $kd_mohon = '.' . str_replace(',', '.', $daftar['kd_mohon']) . '.';
        $trn = $this->get_no_trn(date('Ymd'));
        $no_trn = $trn['no_trn'];
        $no_urut_trn = $trn['no_urut_trn'];

        $this->db_conn->trans_strict(true);

        $this->db_conn->trans_start();

        //insert t_daftar
        $daftar['tg_daftar'] = $tg_daftar;
        $daftar['no_daftar'] = $no_daftar;
        $daftar['no_urut'] = 1;
        $daftar['no_trn'] = $no_trn;
        $daftar['kd_mohon'] = $kd_mohon;
        $daftar['kd_status'] = 1;
        $this->db_conn->insert('t_daftar', $daftar);
        //$this->query_insert('t_daftar', $daftar);

        //insert t_trnkb
        $trnkb['tg_daftar'] = $tg_daftar;
        $trnkb['kd_lokasi'] = $trn['kd_lokasi'];
        $trnkb['no_trn'] = $no_trn;
        $trnkb['no_urut_trn'] = $no_urut_trn;
        $trnkb['no_urut_dft'] = $daftar['no_urut_dft'];
        $trnkb['kd_mohon'] = $kd_mohon;
        $trnkb['kd_status'] = 1;
        $trnkb['kd_jenis_kb'] = $trnkb['kd_jenis_kb'];
        $trnkb['kd_kel_kb'] = $trnkb['kd_jenis_kb']; //tanya ridwam
        $trnkb['tg_faktur'] = $this->format_date($trnkb['tg_faktur']);
        $trnkb['tg_akhir_stnk'] = $this->format_date($trnkb['tg_akhir_stnk']);
        $trnkb['tg_bayar'] = $this->format_date($trnkb['tg_bayar']);
        $trnkb['tg_akhir_pkb'] = $this->format_date($trnkb['tg_akhir_pkb']);
        $trnkb['tg_akhir_jr'] = $this->format_date($trnkb['tg_akhir_jr']);

        $trnkb['jumlah_org'] = (int) $trnkb['jumlah_org'];
        $trnkb['jumlah_cc'] = (int) $trnkb['jumlah_cc'];
        $trnkb['th_buatan'] = (int) $trnkb['th_buatan'];
        $trnkb['th_rakitan'] = (int) $trnkb['th_rakitan'];
        $trnkb['th_rakitan'] = (int) $trnkb['th_rakitan'];
        $trnkb['milik_ke'] = (int) $trnkb['milik_ke'];

        $this->db_conn->insert('t_trnkb', $trnkb);
        //$this->query_insert('t_trnkb', $trnkb);

        $this->db_conn->trans_complete();

        if ($this->db_conn->trans_status() === false) {
            $this->query_error_exception();
        }
    }

    public function pendaftaran_batal($no_trn)
    {
        $this->db_conn->trans_strict(true);

        $this->db_conn->trans_start();

        $this->db_conn->where('no_trn', $no_trn);
        $this->db_conn->delete(['t_daftar', 't_trnkb']);

        $this->db_conn->trans_complete();

        if ($this->db_conn->trans_status() === false) {
            $this->query_error_exception();
        }
    }

    /*

switch($status){
case 'DAFTAR_BARU':

break;
default:
throw new Exception('No Rules!');
break;
}

Dialog Merek Kb
t_merekkb

Kode Lokasi

Insert daftar

t_daftar
t_trnkb

t_log_trn
t_log_trnkb
t_trnkb_log

 */
}
