<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Model_penetapan extends CI_Model
{
    protected $db_conn;
    public function __construct()
    {
        parent::__construct();
        $this->db_samsat = $this->load->database('samsatinduk', true);
        $this->set_database_connection();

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
    public function check_t_user()
    {
        return $this->db_conn->where('user_id', 'samkel')
            ->get('t_user');
    }
    public function t_user($user_id, $password)
    {
        return $this->db_conn->where('user_id', $user_id)
            ->where('password', $password)
            ->get('t_user');
    }
    public function t_gtw_daftar($no_polisi)
    {
        return $this->db_conn->select('
						t1.no_polisi,
						t1.tg_data,
						t1.kd_mohon,
						t1.tg_daftar,
						t1.no_daftar,
						t1.nopol_lama,
						t2.no_polisi,
						t2.*,')
            ->from('t_gtw_daftar as t1')
            ->where('t1.no_polisi', $no_polisi)
            ->where('t1.kd_status', ' ')
            ->join('t_gtw_datakb as t2', 't1.no_polisi=t2.no_polisi AND t1.tg_data=t2.tg_data', 'left')
            ->order_by('t1.tg_data', 'DESC')
            ->limit(1)
            ->get();
    }
    public function t_param($kd_data)
    {
        return $this->db_conn->where('kd_data', $kd_data)
            ->get('t_param');
    }
    public function t_set_pp_by_date($tanggal)
    {
        return $this->db_conn->select('*')
            ->from('t_set_pp')
            ->where('tg_awal <= ', $tanggal)
            ->where('tg_akhir >= ', $tanggal)
            ->get();
    }
    public function get_no_urut_kohir($year, $kd_lokasi)
    {
        return $this->db_conn->query("SELECT LPAD(CAST(CAST(COALESCE(MAX(substr(no_kohir, 1, 7)), '0000000') AS INT) + 1 AS VARCHAR), 7, '0') AS no_urut_kohir_baru FROM t_trnkb where no_kohir like '%/$kd_lokasi/$year%'");
    }
    public function get_termid_by_termname($term_name)
    {
        return $this->db_conn->select('term_id')
            ->from('t_term')
            ->where('term_name', $term_name)
            ->get();
    }

    public function get_kodelokasi_by_nm_lokasi($nm_lokasi)
    {
        return $this->db_conn->select('kd_lokasi')
            ->from('t_nm_lokasi')
            ->where('nm_lokasi', $nm_lokasi)
            ->get();
    }
    public function get_nm_lokasi_by_kd_lokasi($kd_lokasi)
    {
        return $this->db_conn->select('nm_lokasi')
            ->from('t_nm_lokasi')
            ->where('kd_lokasi', $kd_lokasi)
            ->get();
    }
    public function get_cap_tera($no_trn, $no_polisi)
    {
        return $this->db_conn->select('cap_tera')
            ->from('t_tera')
            ->where('no_trn', $no_trn)
            ->where('no_polisi', $no_polisi)
            ->get();
    }
    public function get_ttd_notice($id_ttd)
    {
        return $this->db_conn->select('*')
            ->from('t_ttd_notice')
            ->where('id_ttd', $id_ttd)
            ->get();
    }

    public function get_no_urut_trnkb($date)
    {
        return $this->db_conn->query("SELECT LPAD(CAST(CAST(COALESCE(MAX(substr(no_trn, 1, 5)), '00000') AS INT) + 1 AS VARCHAR), 5, '0') AS no_urut_baru, CAST(COALESCE(MAX(substr(no_trn, 1, 5)), '00000') AS INT) + 1 AS no_urut_trn_baru FROM t_trnkb WHERE no_trn like '%" . $date . "%'");
    }

    public function get_no_urut_dft_daftar($date)
    {
        return $this->db_conn->query("SELECT LPAD(CAST(CAST(COALESCE(MAX(substr(no_daftar, 1, 4)), '0000') AS INT) + 1 AS VARCHAR), 4, '0') AS no_daftar_baru FROM t_daftar WHERE no_daftar like '%" . $date . "%'");
    }

    // public function get_no_daftar_trnkb($date)
    // {
    //     return $this->db_conn->query("SELECT LPAD(CAST(CAST(COALESCE(MAX(substr(no_daftar, 1, 4)), '0000') AS INT) + 1 AS VARCHAR), 4, '0') AS no_daftar_baru FROM t_trnkb WHERE no_daftar like '%" . $date . "%'");
    // }

    public function get_no_daftar_trnkb($date)
    {
        return $this->db_conn->query("SELECT LPAD(
    CAST(
        COALESCE(
            MAX(
                CAST(REGEXP_REPLACE(SUBSTR(no_daftar, 1, 4), '[^0-9]', '', 'g') AS INT)
            ),
            0
        ) + 1 AS VARCHAR
    ),
    4,
    '0'
) AS no_daftar_baru FROM t_trnkb WHERE no_daftar like '%" . $date . "%'");
    }

    public function get_data_trnkb($year, $no_polisi)
    {
        return $this->db_conn->query("SELECT * FROM t_trnkb where EXTRACT(YEAR FROM tg_daftar) = '$year' and no_polisi = '$no_polisi'");
    }

    public function get_data_trnkb_by_no_trn($no_trn)
    {
        return $this->db_conn->query("SELECT * FROM t_trnkb where no_trn = '$no_trn'");
    }
    public function get_latest_data_notice_by_no_polisi($no_polisi)
    {
        return $this->db_conn->query("SELECT * FROM t_notice where no_polisi = '$no_polisi' order by tg_cetak desc limit 1");
    }
    public function get_data_trnkb_by_nopol($no_trn)
    {
        return $this->db_conn->query("SELECT * FROM t_trnkb where no_trn = '$no_trn'");
    }
    public function get_data_opsen_by_no_trn($no_trn)
    {
        return $this->db_conn->query("SELECT * FROM cweb_t_opsen where no_trn = '$no_trn'");
    }
    public function update_data_trnkb($updated_data)
    {
        $kd_status = $updated_data['kd_status'];
        $kd_mohon = $updated_data['kd_mohon'];
        $user_id = $updated_data['user_id'];
        $jml_thn_pkb_rj = $updated_data['jml_thn_pkb_rj'];
        $jml_bln_pkb_rj = $updated_data['jml_bln_pkb_rj'];
        $tahun = $updated_data['tahun'];
        $no_polisi = $updated_data['no_polisi'];
        $nopol_lama = $updated_data['nopol_lama'];
        $tg_tetap = $updated_data['tg_tetap'];
        $nm_pemilik = $updated_data['nm_pemilik'];
        $no_ktp = $updated_data['no_ktp'];
        $warna_kb = $updated_data['warna_kb'];
        $kd_wilayah = $updated_data['kd_wilayah'];
        $kd_kec = $updated_data['kd_kec'];
        $al_pemilik = $updated_data['al_pemilik'];
        $kd_jen_milik = $updated_data['kd_jen_milik'];
        $kd_fungsi = $updated_data['kd_fungsi'];
        $kd_plat = $updated_data['kd_plat'];
        $no_mesin = $updated_data['no_mesin'];
        $jumlah_cc = $updated_data['jumlah_cc'];
        $jumlah_sumbu = $updated_data['jumlah_sumbu'];
        // $tg_awal_stnk = $updated_data['tg_awal_stnk'];
        // $tg_akhir_stnk = $updated_data['tg_akhir_stnk'];
        // $tg_awal_pkb = $updated_data['tg_awal_pkb'];
        // $tg_akhir_pkb = $updated_data['tg_akhir_pkb'];
        // $tg_awal_swdkllj = $updated_data['tg_awal_swdkllj'];
        // $tg_akhir_swdkllj = $updated_data['tg_akhir_swdkllj'];
        $no_kohir = $updated_data['no_kohir'];
        $bea_pkb_pok = $updated_data['bea_pkb_pok_db'];
        $bea_pkb_den = $updated_data['bea_pkb_den_db'];
        $bea_pkb_tgk1 = $updated_data['bea_pkb_tgk1'];
        $bea_pkb_den1 = $updated_data['bea_pkb_den1'];
        $bea_pkb_tgk2 = $updated_data['bea_pkb_tgk2'];
        $bea_pkb_den2 = $updated_data['bea_pkb_den2'];
        $bea_pkb_tgk3 = $updated_data['bea_pkb_tgk3'];
        $bea_pkb_den3 = $updated_data['bea_pkb_den3'];
        $bea_pkb_tgk4 = $updated_data['bea_pkb_tgk4'];
        $bea_pkb_den4 = $updated_data['bea_pkb_den4'];
        $bea_pkb_tgk5 = $updated_data['bea_pkb_tgk5'];
        $bea_pkb_den5 = $updated_data['bea_pkb_den5'];
        $bea_bbn1_pok = $updated_data['bea_bbn1_pok'];
        $bea_bbn1_den = $updated_data['bea_bbn1_den'];
        $bea_bbn2_pok = $updated_data['bea_bbn2_pok'];
        $bea_bbn2_den = $updated_data['bea_bbn2_den'];
        $bea_swdkllj_pok = $updated_data['bea_swdkllj_pok_db'];
        $bea_swdkllj_den = $updated_data['bea_swdkllj_den_db'];
        $bea_swdkllj_tgk1 = $updated_data['bea_swdkllj_tgk1'];
        $bea_swdkllj_den1 = $updated_data['bea_swdkllj_den1'];
        $bea_swdkllj_tgk2 = $updated_data['bea_swdkllj_tgk2'];
        $bea_swdkllj_den2 = $updated_data['bea_swdkllj_den2'];
        $bea_swdkllj_tgk3 = $updated_data['bea_swdkllj_tgk3'];
        $bea_swdkllj_den3 = $updated_data['bea_swdkllj_den3'];
        $bea_swdkllj_tgk4 = $updated_data['bea_swdkllj_tgk4'];
        $bea_swdkllj_den4 = $updated_data['bea_swdkllj_den4'];

        $sqlQuery = "UPDATE t_trnkb " .
            "SET kd_status = '$kd_status', " .
            "tg_tetap = '$tg_tetap', " .
            "no_kohir = '$no_kohir', " .
            "user_id_tetap = '$user_id', " .
            "jml_thn_pkb = $jml_thn_pkb_rj, " .
            "jml_bln_pkb = $jml_bln_pkb_rj, " .
            "jml_thn_jr = $jml_thn_pkb_rj, " .
            "jml_bln_jr = $jml_bln_pkb_rj, " .
            "bea_pkb_pok = $bea_pkb_pok, " .
            "bea_pkb_den = $bea_pkb_den, " .
            "bea_pkb_tgk1 = $bea_pkb_tgk1, " .
            "bea_pkb_den1 = $bea_pkb_den1, " .
            "bea_pkb_tgk2 = $bea_pkb_tgk2, " .
            "bea_pkb_den2 = $bea_pkb_den2, " .
            "bea_pkb_tgk3 = $bea_pkb_tgk3, " .
            "bea_pkb_den3 = $bea_pkb_den3, " .
            "bea_pkb_tgk4 = $bea_pkb_tgk4, " .
            "bea_pkb_den4 = $bea_pkb_den4, " .
            "bea_pkb_tgk5 = $bea_pkb_tgk5, " .
            "bea_pkb_den5 = $bea_pkb_den5, " .
            "bea_bbn1_pok = $bea_bbn1_pok, " .
            "bea_bbn1_den = $bea_bbn1_den, " .
            "bea_bbn2_pok = $bea_bbn2_pok, " .
            "bea_bbn2_den = $bea_bbn2_den, " .
            "bea_swdkllj_pok = $bea_swdkllj_pok, " .
            "bea_swdkllj_den = $bea_swdkllj_den, " .
            "bea_swdkllj_tgk1 = $bea_swdkllj_tgk1, " .
            "bea_swdkllj_den1 = $bea_swdkllj_den1, " .
            "bea_swdkllj_tgk2 = $bea_swdkllj_tgk2, " .
            "bea_swdkllj_den2 = $bea_swdkllj_den2, " .
            "bea_swdkllj_tgk3 = $bea_swdkllj_tgk3, " .
            "bea_swdkllj_den3 = $bea_swdkllj_den3, " .
            "bea_swdkllj_tgk4 = $bea_swdkllj_tgk4, " .
            "bea_swdkllj_den4 = $bea_swdkllj_den4";

        if ($no_polisi != null) {
            $sqlQuery = $sqlQuery . ", no_polisi = '$no_polisi'";
        }

        if ($nopol_lama != null) {
            $sqlQuery = $sqlQuery . ", nopol_lama = '$nopol_lama'";
        }

        if ($kd_mohon != '') {
            $sqlQuery = $sqlQuery . ", kd_mohon = '$kd_mohon'";
        }

        if ($kd_wilayah != null) {
            $sqlQuery = $sqlQuery . ", kd_wilayah = '$kd_wilayah'";
        }

        if ($kd_kec != null) {
            $sqlQuery = $sqlQuery . ", kd_kec = '$kd_kec'";
        }

        if ($al_pemilik != null) {
            $sqlQuery = $sqlQuery . ", al_pemilik = '$al_pemilik'";
        }

        if ($warna_kb != null) {
            $sqlQuery = $sqlQuery . ", warna_kb = '$warna_kb'";
        }

        if ($kd_jen_milik != null) {
            $sqlQuery = $sqlQuery . ", kd_jen_milik = '$kd_jen_milik'";
        }

        if ($kd_fungsi != null) {
            $sqlQuery = $sqlQuery . ", kd_fungsi = '$kd_fungsi'";
        }

        if ($kd_plat != null) {
            $sqlQuery = $sqlQuery . ", kd_plat = '$kd_plat'";
        }

        if ($nm_pemilik != null) {
            $sqlQuery = $sqlQuery . ", nm_pemilik = '$nm_pemilik'";
        }

        if ($no_ktp != null) {
            $sqlQuery = $sqlQuery . ", no_ktp = '$no_ktp'";
        }

        if ($no_mesin != null) {
            $sqlQuery = $sqlQuery . ", no_mesin = '$no_mesin'";
        }

        if ($jumlah_cc != null) {
            $sqlQuery = $sqlQuery . ", jumlah_cc = '$jumlah_cc'";
        }

        if ($jumlah_sumbu != null) {
            $sqlQuery = $sqlQuery . ", jumlah_sumbu = '$jumlah_sumbu'";
        }

        // if ($tg_awal_stnk != 'null') {
        //     $sqlQuery = $sqlQuery.", tg_awal_stnk = '$tg_awal_stnk', tg_akhir_stnk = '$tg_akhir_stnk'";
        // }

        // if ($tg_awal_pkb != 'null') {
        //     $sqlQuery = $sqlQuery.", tg_awal_pkb = '$tg_awal_pkb', tg_akhir_pkb = '$tg_akhir_pkb'";
        //     $sqlQuery = $sqlQuery.", tg_awal_jr = '$tg_awal_swdkllj', tg_akhir_jr = '$tg_akhir_swdkllj'";
        // }

        if ($nopol_lama != null) {
            $sqlQuery = $sqlQuery . " WHERE to_char(tg_daftar, 'YYYY-MM-DD') like '%$tahun%' and no_polisi = '$nopol_lama'";
        } else {
            $sqlQuery = $sqlQuery . " WHERE to_char(tg_daftar, 'YYYY-MM-DD') like '%$tahun%' and no_polisi = '$no_polisi'";
        }

        return $this->db_conn->query($sqlQuery);
    }

    public function tambah_data_transaksi_case_1($data)
    {

        $this->db_conn->insert('t_trnkb', $data);
    }

    public function get_field_data($table)
    {
        $fields = json_decode(json_encode($this->db_conn->field_data($table)), true);
        //echo json_encode($this->db_conn->field_data('t_trnkb')); die();
        //echo "<br><br>";
        foreach ($fields as $i => $r) {
            $fields[$r['name']] = $r;
        }
        return $fields;
    }
    public function post_check_date($table, $post)
    {
        $fields = $this->get_field_data($table);
        foreach ($post as $k => $v) {
            $field = isset($fields[$k]) ? $fields[$k] : [];
            if (count($field) > 0) {
                switch ($field['type']) {
                    case 'date':
                        if (empty($v)) {
                            $post[$k] = null;
                        }
                        break;
                }
            }
        }
        return $post;
    }

    public function tambah_data_transaksi($post)
    {
        //set fields mode
        $data = [];
        if (empty($post['no_kohir'])) {
            $fields_set = [
                'no_trn', 'kd_lokasi', 'tg_daftar', 'no_urut_trn', '
                no_daftar', 'kd_pengurus', 'no_urut_dft', 'kd_status', '
                kd_mohon', 'no_polisi', 'nopol_lama', 'kd_wilayah', '
                nm_pemilik', 'al_pemilik', 'kd_kec', 'no_ktp', '
                no_kk', 'kd_plat', 'kd_fungsi', 'kd_jen_milik', '
                kd_kel_kb', 'kd_obyek', 'no_bpkb', 'tg_faktur', '
                kd_jenis_kb', 'kd_merek_kb', 'nm_merek_kb', 'nm_model_kb', 'nm_jenis_kb', '
                warna_kb', 'kd_bbm', 'no_chasis', 'no_mesin', '
                jumlah_roda', 'jumlah_org', 'jumlah_cc', 'th_buatan', '
                th_rakitan', 'milik_ke', 'no_stnk', 'tg_tetap', '
                tg_awal_stnk', 'tg_akhir_stnk', 'tg_awal_pkb', 'tg_akhir_pkb', 'tg_awal_jr', 'tg_akhir_jr', '
                kd_trf_swdkllj', 'user_id_tetap', 'jml_thn_pkb', '
                jml_bln_pkb', 'jml_thn_jr', 'jml_bln_jr', 'bea_pkb_pok', '
                bea_pkb_den', 'bea_pkb_tgk1', 'bea_pkb_den1', 'bea_pkb_tgk2', '
                bea_pkb_den2', 'bea_pkb_tgk3', 'bea_pkb_den3', 'bea_pkb_tgk4', '
                bea_pkb_den4', 'bea_pkb_tgk5', 'bea_pkb_den5', 'bea_bbn1_pok', '
                bea_bbn1_den', 'bea_bbn2_pok', 'bea_bbn2_den', 'bea_bbn_tgk1', '
                bea_bbn_den1', 'bea_bbn_tgk2', 'bea_bbn_den2', 'bea_swdkllj_pok', '
                bea_swdkllj_den', 'bea_swdkllj_tgk1', 'bea_swdkllj_den1', 'bea_swdkllj_tgk2', '
                bea_swdkllj_den2', 'bea_swdkllj_tgk3', 'bea_swdkllj_den3', 'bea_swdkllj_tgk4', '
                bea_swdkllj_den4', 'bea_denkas_pkb', 'bea_denkas_bbn1', 'bea_denkas_bbn2', '
                bea_denkas_swd', 'bea_adm_stnk', 'bea_plat_nomor', 'bea_leges_pkb', '
                bea_leges_bbn', 'bea_leges_frm', 'bea_leges_fis', 'bea_leges_fad', 'bea_penning',
            ];
        } else {
            $fields_set = [
                'no_trn', 'kd_lokasi', 'tg_daftar', 'no_urut_trn', 'no_daftar', 'kd_pengurus', 'no_urut_dft', 'kd_status', 'kd_mohon', 'no_polisi', 'nopol_lama',
                'kd_wilayah', 'nm_pemilik', 'al_pemilik', 'kd_kec', 'no_ktp', 'no_kk', 'kd_plat', 'kd_fungsi', 'kd_jen_milik', 'kd_kel_kb', 'kd_obyek', 'no_bpkb',
                'tg_faktur', 'kd_jenis_kb', 'kd_merek_kb', 'nm_merek_kb', 'nm_model_kb', 'nm_jenis_kb', 'warna_kb', 'kd_bbm', 'no_chasis', 'no_mesin',
                'jumlah_roda', 'jumlah_org', 'jumlah_cc', 'th_buatan', 'th_rakitan', 'milik_ke', 'no_stnk', 'tg_awal_stnk', 'tg_akhir_stnk', 'tg_akhir_pkb', 'tg_akhir_jr',
                'tg_tetap', 'no_kohir', 'kd_trf_swdkllj', 'user_id_tetap', 'jml_thn_pkb', 'jml_bln_pkb', 'jml_thn_jr', 'jml_bln_jr', 'bea_pkb_pok',
                'bea_pkb_den', 'bea_pkb_tgk1', 'bea_pkb_den1', 'bea_pkb_tgk2', 'bea_pkb_den2', 'bea_pkb_tgk3', 'bea_pkb_den3', 'bea_pkb_tgk4',
                'bea_pkb_den4', 'bea_pkb_tgk5', 'bea_pkb_den5', 'bea_bbn1_pok', 'bea_bbn1_den', 'bea_bbn2_pok', 'bea_bbn2_den', 'bea_bbn_tgk1',
                'bea_bbn_den1', 'bea_bbn_tgk2', 'bea_bbn_den2', 'bea_swdkllj_pok', 'bea_swdkllj_den', 'bea_swdkllj_tgk1', 'bea_swdkllj_den1',
                'bea_swdkllj_tgk2', 'bea_swdkllj_den2', 'bea_swdkllj_tgk3', 'bea_swdkllj_den3', 'bea_swdkllj_tgk4', 'bea_swdkllj_den4',
                'bea_denkas_pkb', 'bea_denkas_bbn1', 'bea_denkas_bbn2', 'bea_denkas_swd', 'bea_adm_stnk', 'bea_plat_nomor', 'bea_leges_pkb',
                'bea_leges_bbn', 'bea_leges_frm', 'bea_leges_fis', 'bea_leges_fad', 'bea_penning',
            ];
        }
        //get fields format
        $fields = $this->get_field_data('t_trnkb');
        foreach ($post as $k => $v) {
            $field = isset($fields[$k]) ? $fields[$k] : [];
            if (count($field) > 0) {
                switch ($field['type']) {
                    case 'date':
                        if (empty($v)) {
                            $post[$k] = null;
                        }
                        break;
                }
                //set data insert
                if (in_array($k, $fields_set)) {
                    $data[$k] = $post[$k];
                }
            }
        }

        if (count($data) > 0) {
            //$sql = $this->db_conn->set($data)->get_compiled_insert('t_trnkb'); echo $sql; die();
            return $this->db_conn->insert('t_trnkb', $data);
        }

        return false;
        //echo json_encode($this->db_conn->field_data('t_trnkb'));
        //echo "<br><br>";
        if ($data['no_kohir'] == null) {

            $query = $this->db_conn->query("INSERT INTO t_trnkb (no_trn, kd_lokasi, tg_daftar, no_urut_trn,
														no_daftar, kd_pengurus, no_urut_dft, kd_status,
														kd_mohon, no_polisi, nopol_lama, kd_wilayah,
														nm_pemilik, al_pemilik, kd_kec, no_ktp,
														no_kk, kd_plat, kd_fungsi, kd_jen_milik,
														kd_kel_kb, kd_obyek, no_bpkb, tg_faktur,
														kd_jenis_kb, kd_merek_kb, nm_merek_kb, nm_model_kb, nm_jenis_kb,
														warna_kb, kd_bbm, no_chasis, no_mesin,
														jumlah_roda, jumlah_org, jumlah_cc, th_buatan,
														th_rakitan, milik_ke, no_stnk, tg_tetap,
														tg_awal_stnk, tg_akhir_stnk, tg_awal_pkb, tg_akhir_pkb, tg_awal_jr, tg_akhir_jr,
														kd_trf_swdkllj, user_id_tetap, jml_thn_pkb,
														jml_bln_pkb, jml_thn_jr, jml_bln_jr, bea_pkb_pok,
														bea_pkb_den, bea_pkb_tgk1, bea_pkb_den1, bea_pkb_tgk2,
														bea_pkb_den2, bea_pkb_tgk3, bea_pkb_den3, bea_pkb_tgk4,
														bea_pkb_den4, bea_pkb_tgk5, bea_pkb_den5, bea_bbn1_pok,
														bea_bbn1_den, bea_bbn2_pok, bea_bbn2_den, bea_bbn_tgk1,
														bea_bbn_den1, bea_bbn_tgk2, bea_bbn_den2, bea_swdkllj_pok,
														bea_swdkllj_den, bea_swdkllj_tgk1, bea_swdkllj_den1, bea_swdkllj_tgk2,
														bea_swdkllj_den2, bea_swdkllj_tgk3, bea_swdkllj_den3, bea_swdkllj_tgk4,
														bea_swdkllj_den4, bea_denkas_pkb, bea_denkas_bbn1, bea_denkas_bbn2,
														bea_denkas_swd, bea_adm_stnk, bea_plat_nomor, bea_leges_pkb,
														bea_leges_bbn, bea_leges_frm, bea_leges_fis, bea_leges_fad, bea_penning
														)
                                       VALUES('" . $data['no_trn'] . "', '" . $data['kd_lokasi'] . "', '" . $data['tg_daftar'] . "', '" . $data['no_urut_trn'] . "',
														'" . $data['no_daftar'] . "', '" . $data['kd_pengurus'] . "', '" . $data['no_urut_dft'] . "', " . $data['kd_status'] . ",
														'" . $data['kd_mohon'] . "', '" . $data['no_polisi'] . "', '" . $data['nopol_lama'] . "', '" . $data['kd_wilayah'] . "',
														'" . $data['nm_pemilik'] . "', '" . $data['al_pemilik'] . "', '" . $data['kd_kec'] . "', '" . $data['no_ktp'] . "',
														'" . $data['no_kk'] . "', " . $data['kd_plat'] . ", '" . $data['kd_fungsi'] . "', '" . $data['kd_jen_milik'] . "',
														'" . $data['kd_kel_kb'] . "', '" . $data['kd_obyek'] . "', '" . $data['no_bpkb'] . "', '" . $data['tg_faktur'] . "',
														'" . $data['kd_jenis_kb'] . "', '" . $data['kd_merek_kb'] . "', '" . $data['nm_merek_kb'] . "', '" . $data['nm_model_kb'] . "', '" . $data['nm_jenis_kb'] . "',
														'" . $data['warna_kb'] . "', '" . $data['kd_bbm'] . "', '" . $data['no_chasis'] . "', '" . $data['no_mesin'] . "',
														" . $data['jumlah_roda'] . ", " . $data['jumlah_org'] . ", " . $data['jumlah_cc'] . ", " . $data['th_buatan'] . ",
														" . $data['th_rakitan'] . ", " . $data['milik_ke'] . ", '" . $data['no_stnk'] . "', '" . $data['tg_tetap'] . "',
														'" . $data['tg_awal_stnk'] . "', '" . $data['tg_akhir_stnk'] . "', '" . $data['tg_awal_pkb'] . "', '" . $data['tg_akhir_pkb'] . "', '" . $data['tg_awal_jr'] . "', '" . $data['tg_akhir_jr'] . "',
														'" . $data['kd_trf_swdkllj'] . "', '" . $data['user_id_tetap'] . "', " . $data['jml_thn_pkb'] . ",
														" . $data['jml_bln_pkb'] . ", " . $data['jml_thn_jr'] . ", " . $data['jml_bln_jr'] . ", " . $data['bea_pkb_pok'] . ",
														" . $data['bea_pkb_den'] . ", " . $data['bea_pkb_tgk1'] . ", " . $data['bea_pkb_den1'] . ", " . $data['bea_pkb_tgk2'] . ",
														" . $data['bea_pkb_den2'] . ", " . $data['bea_pkb_tgk3'] . ", " . $data['bea_pkb_den3'] . ", " . $data['bea_pkb_tgk4'] . ",
														" . $data['bea_pkb_den4'] . ", " . $data['bea_pkb_tgk5'] . ", " . $data['bea_pkb_den5'] . ", " . $data['bea_bbn1_pok'] . ",
														" . $data['bea_bbn1_den'] . ", " . $data['bea_bbn2_pok'] . ", " . $data['bea_bbn2_den'] . ", " . $data['bea_bbn_tgk1'] . ",
														" . $data['bea_bbn_den1'] . ", " . $data['bea_bbn_tgk2'] . ", " . $data['bea_bbn_den2'] . ", " . $data['bea_swdkllj_pok'] . ",
														" . $data['bea_swdkllj_den'] . ", " . $data['bea_swdkllj_tgk1'] . ", " . $data['bea_swdkllj_den1'] . ", " . $data['bea_swdkllj_tgk2'] . ",
														" . $data['bea_swdkllj_den2'] . ", " . $data['bea_swdkllj_tgk3'] . ", " . $data['bea_swdkllj_den3'] . ", " . $data['bea_swdkllj_tgk4'] . ",
														" . $data['bea_swdkllj_den4'] . ", " . $data['bea_denkas_pkb'] . ", " . $data['bea_denkas_bbn1'] . ", " . $data['bea_denkas_bbn2'] . ",
														" . $data['bea_denkas_swd'] . ", " . $data['bea_adm_stnk'] . ", " . $data['bea_plat_nomor'] . ", " . $data['bea_leges_pkb'] . ",
														" . $data['bea_leges_bbn'] . ", " . $data['bea_leges_frm'] . ", " . $data['bea_leges_fis'] . ", " . $data['bea_leges_fad'] . ", " . $data['bea_penning'] . ");");
        } else {

            $sql = "INSERT INTO t_trnkb (no_trn, kd_lokasi, tg_daftar, no_urut_trn,
														no_daftar, kd_pengurus, no_urut_dft, kd_status,
														kd_mohon, no_polisi, nopol_lama, kd_wilayah,
														nm_pemilik, al_pemilik, kd_kec, no_ktp,
														no_kk, kd_plat, kd_fungsi, kd_jen_milik,
														kd_kel_kb, kd_obyek, no_bpkb, tg_faktur,
														kd_jenis_kb, kd_merek_kb, nm_merek_kb, nm_model_kb, nm_jenis_kb,
														warna_kb, kd_bbm, no_chasis, no_mesin,
														jumlah_roda, jumlah_org, jumlah_cc, th_buatan,
														th_rakitan, milik_ke, no_stnk, ";
            if (empty($data['tg_awal_stnk'])) {
                $sql .= "tg_awal_stnk,";
            }
            $sql .= "tg_akhir_stnk,";
            if (empty($data['tg_awal_pkb'])) {
                $sql .= "tg_awal_pkb,";
            }
            $sql .= " tg_akhir_pkb,";
            if (empty($data['tg_awal_jr'])) {
                $sql .= "tg_awal_jr,";
            }
            $sql .= "tg_akhir_jr, tg_tetap, no_kohir,
														kd_trf_swdkllj, user_id_tetap, jml_thn_pkb,
														jml_bln_pkb, jml_thn_jr, jml_bln_jr, bea_pkb_pok,
														bea_pkb_den, bea_pkb_tgk1, bea_pkb_den1, bea_pkb_tgk2,
														bea_pkb_den2, bea_pkb_tgk3, bea_pkb_den3, bea_pkb_tgk4,
														bea_pkb_den4, bea_pkb_tgk5, bea_pkb_den5, bea_bbn1_pok,
														bea_bbn1_den, bea_bbn2_pok, bea_bbn2_den, bea_bbn_tgk1,
														bea_bbn_den1, bea_bbn_tgk2, bea_bbn_den2, bea_swdkllj_pok,
														bea_swdkllj_den, bea_swdkllj_tgk1, bea_swdkllj_den1, bea_swdkllj_tgk2,
														bea_swdkllj_den2, bea_swdkllj_tgk3, bea_swdkllj_den3, bea_swdkllj_tgk4,
														bea_swdkllj_den4, bea_denkas_pkb, bea_denkas_bbn1, bea_denkas_bbn2,
														bea_denkas_swd, bea_adm_stnk, bea_plat_nomor, bea_leges_pkb,
														bea_leges_bbn, bea_leges_frm, bea_leges_fis, bea_leges_fad, bea_penning
														)
                                       VALUES('" . $data['no_trn'] . "', '" . $data['kd_lokasi'] . "', '" . $data['tg_daftar'] . "', '" . $data['no_urut_trn'] . "',
														'" . $data['no_daftar'] . "', '" . $data['kd_pengurus'] . "', '" . $data['no_urut_dft'] . "', " . $data['kd_status'] . ",
														'" . $data['kd_mohon'] . "', '" . $data['no_polisi'] . "', '" . $data['nopol_lama'] . "', '" . $data['kd_wilayah'] . "',
														'" . $data['nm_pemilik'] . "', '" . $data['al_pemilik'] . "', '" . $data['kd_kec'] . "', '" . $data['no_ktp'] . "',
														'" . $data['no_kk'] . "', " . $data['kd_plat'] . ", '" . $data['kd_fungsi'] . "', '" . $data['kd_jen_milik'] . "',
														'" . $data['kd_kel_kb'] . "', '" . $data['kd_obyek'] . "', '" . $data['no_bpkb'] . "', '" . $data['tg_faktur'] . "',
														'" . $data['kd_jenis_kb'] . "', '" . $data['kd_merek_kb'] . "', '" . $data['nm_merek_kb'] . "', '" . $data['nm_model_kb'] . "', '" . $data['nm_jenis_kb'] . "',
														'" . $data['warna_kb'] . "', '" . $data['kd_bbm'] . "', '" . $data['no_chasis'] . "', '" . $data['no_mesin'] . "',
														" . $data['jumlah_roda'] . ", " . $data['jumlah_org'] . ", " . $data['jumlah_cc'] . ", " . $data['th_buatan'] . ",
														" . $data['th_rakitan'] . ", " . $data['milik_ke'] . ", '" . $data['no_stnk'] . "', ";

            if (empty($data['tg_awal_stnk'])) {

                $sql .= "'" . $data['tg_awal_stnk'] . "',";
            }

            $sql .= "'" . $data['tg_akhir_stnk'] . "',";
            if (empty($data['tg_awal_pkb'])) {
                $sql .= "'" . $data['tg_awal_pkb'] . "',";
            }
            $sql .= "'" . $data['tg_akhir_pkb'] . "', ";
            if (empty($data['tg_awal_jr'])) {
                $sql .= "'" . $data['tg_awal_jr'] . "',";
            }
            $sql .= "'" . $data['tg_akhir_jr'] . "','" . $data['tg_tetap'] . "', '" . $data['no_kohir'] . "',
														'" . $data['kd_trf_swdkllj'] . "', '" . $data['user_id_tetap'] . "', " . $data['jml_thn_pkb'] . ",
														" . $data['jml_bln_pkb'] . ", " . $data['jml_thn_jr'] . ", " . $data['jml_bln_jr'] . ", " . $data['bea_pkb_pok'] . ",
														" . $data['bea_pkb_den'] . ", " . $data['bea_pkb_tgk1'] . ", " . $data['bea_pkb_den1'] . ", " . $data['bea_pkb_tgk2'] . ",
														" . $data['bea_pkb_den2'] . ", " . $data['bea_pkb_tgk3'] . ", " . $data['bea_pkb_den3'] . ", " . $data['bea_pkb_tgk4'] . ",
														" . $data['bea_pkb_den4'] . ", " . $data['bea_pkb_tgk5'] . ", " . $data['bea_pkb_den5'] . ", " . $data['bea_bbn1_pok'] . ",
														" . $data['bea_bbn1_den'] . ", " . $data['bea_bbn2_pok'] . ", " . $data['bea_bbn2_den'] . ", " . $data['bea_bbn_tgk1'] . ",
														" . $data['bea_bbn_den1'] . ", " . $data['bea_bbn_tgk2'] . ", " . $data['bea_bbn_den2'] . ", " . $data['bea_swdkllj_pok'] . ",
														" . $data['bea_swdkllj_den'] . ", " . $data['bea_swdkllj_tgk1'] . ", " . $data['bea_swdkllj_den1'] . ", " . $data['bea_swdkllj_tgk2'] . ",
														" . $data['bea_swdkllj_den2'] . ", " . $data['bea_swdkllj_tgk3'] . ", " . $data['bea_swdkllj_den3'] . ", " . $data['bea_swdkllj_tgk4'] . ",
														" . $data['bea_swdkllj_den4'] . ", " . $data['bea_denkas_pkb'] . ", " . $data['bea_denkas_bbn1'] . ", " . $data['bea_denkas_bbn2'] . ",
														" . $data['bea_denkas_swd'] . ", " . $data['bea_adm_stnk'] . ", " . $data['bea_plat_nomor'] . ", " . $data['bea_leges_pkb'] . ",
														" . $data['bea_leges_bbn'] . ", " . $data['bea_leges_frm'] . ", " . $data['bea_leges_fis'] . ", " . $data['bea_leges_fad'] . ", " . $data['bea_penning'] . ")";
            echo $sql;
            echo '<br><br>';
            echo json_encode($data);
            $query = $this->db_conn->query($sql);
        }
        return $query;
    }

    public function update_data_trnkb_penetapan($post)
    {
        //get fields format
        $data = [];
        $fields = $this->get_field_data('t_trnkb');
        foreach ($post as $k => $v) {
            $field = isset($fields[$k]) ? $fields[$k] : [];
            if (count($field) > 0) {
                switch ($field['type']) {
                    case 'date':
                        if (empty($v)) {
                            $post[$k] = null;
                        }
                        break;
                }
                //set data update
                $data[$k] = $post[$k];
            }
        }

        if (count($data) > 0) {
            $no_polisi = $data['no_polisi'];
            $no_trn = $data['no_trn'];
            unset($data['no_polisi']);
            unset($data['no_trn']);
            return $this->db_conn->update('t_trnkb', $data, ['no_polisi' => $no_polisi, 'no_trn' => $no_trn]);
        }

        return false;

        if ($data['no_kohir'] == null) {
            $query = $this->db_conn->query("UPDATE t_trnkb
            SET kd_lokasi = '" . $data['kd_lokasi'] . "',
                tg_daftar = '" . $data['tg_daftar'] . "',
                no_urut_trn = '" . $data['no_urut_trn'] . "',
                no_daftar = '" . $data['no_daftar'] . "',
                kd_pengurus = '" . $data['kd_pengurus'] . "',
                no_urut_dft = '" . $data['no_urut_dft'] . "',
                kd_status = " . $data['kd_status'] . ",
                kd_mohon = '" . $data['kd_mohon'] . "',
                nopol_lama = '" . $data['nopol_lama'] . "',
                kd_wilayah = '" . $data['kd_wilayah'] . "',
                nm_pemilik = '" . $data['nm_pemilik'] . "',
                al_pemilik = '" . $data['al_pemilik'] . "',
                kd_kec = '" . $data['kd_kec'] . "',
                no_ktp = '" . $data['no_ktp'] . "',
                no_kk = '" . $data['no_kk'] . "',
                kd_plat = " . $data['kd_plat'] . ",
                kd_fungsi = '" . $data['kd_fungsi'] . "',
                kd_jen_milik = '" . $data['kd_jen_milik'] . "',
                kd_kel_kb = '" . $data['kd_kel_kb'] . "',
                kd_obyek = '" . $data['kd_obyek'] . "',
                no_bpkb = '" . $data['no_bpkb'] . "',
                tg_faktur = '" . $data['tg_faktur'] . "',
                kd_jenis_kb = '" . $data['kd_jenis_kb'] . "',
                kd_merek_kb = '" . $data['kd_merek_kb'] . "',
                nm_merek_kb = '" . $data['nm_merek_kb'] . "',
                nm_model_kb = '" . $data['nm_model_kb'] . "',
                nm_jenis_kb = '" . $data['nm_jenis_kb'] . "',
                warna_kb = '" . $data['warna_kb'] . "',
                kd_bbm = '" . $data['kd_bbm'] . "',
                no_chasis = '" . $data['no_chasis'] . "',
                no_mesin = '" . $data['no_mesin'] . "',
                jumlah_roda = " . $data['jumlah_roda'] . ",
                jumlah_org = " . $data['jumlah_org'] . ",
                jumlah_cc = " . $data['jumlah_cc'] . ",
                th_buatan = " . $data['th_buatan'] . ",
                th_rakitan = " . $data['th_rakitan'] . ",
                milik_ke = " . $data['milik_ke'] . ",
                no_stnk = '" . $data['no_stnk'] . "',
                tg_tetap = '" . $data['tg_tetap'] . "',
                tg_awal_stnk = '" . $data['tg_awal_stnk'] . "',
                tg_akhir_stnk = '" . $data['tg_akhir_stnk'] . "',
                tg_awal_pkb = '" . $data['tg_awal_pkb'] . "',
                tg_akhir_pkb = '" . $data['tg_akhir_pkb'] . "',
                tg_awal_jr = '" . $data['tg_awal_jr'] . "',
                tg_akhir_jr = '" . $data['tg_akhir_jr'] . "',
                kd_trf_swdkllj = '" . $data['kd_trf_swdkllj'] . "',
                user_id_tetap = '" . $data['user_id_tetap'] . "',
                jml_thn_pkb = " . $data['jml_thn_pkb'] . ",
                jml_bln_pkb = " . $data['jml_bln_pkb'] . ",
                jml_thn_jr = " . $data['jml_thn_jr'] . ",
                jml_bln_jr = " . $data['jml_bln_jr'] . ",
                bea_pkb_pok = " . $data['bea_pkb_pok'] . ",
                bea_pkb_den = " . $data['bea_pkb_den'] . ",
                bea_pkb_tgk1 = " . $data['bea_pkb_tgk1'] . ",
                bea_pkb_den1 = " . $data['bea_pkb_den1'] . ",
                bea_pkb_tgk2 = " . $data['bea_pkb_tgk2'] . ",
                bea_pkb_den2 = " . $data['bea_pkb_den2'] . ",
                bea_pkb_tgk3 = " . $data['bea_pkb_tgk3'] . ",
                bea_pkb_den3 = " . $data['bea_pkb_den3'] . ",
                bea_pkb_tgk4 = " . $data['bea_pkb_tgk4'] . ",
                bea_pkb_den4 = " . $data['bea_pkb_den4'] . ",
                bea_pkb_tgk5 = " . $data['bea_pkb_tgk5'] . ",
                bea_pkb_den5 = " . $data['bea_pkb_den5'] . ",
                bea_bbn1_pok = " . $data['bea_bbn1_pok'] . ",
                bea_bbn1_den = " . $data['bea_bbn1_den'] . ",
                bea_bbn2_pok = " . $data['bea_bbn2_pok'] . ",
                bea_bbn2_den = " . $data['bea_bbn2_den'] . ",
                bea_bbn_tgk1 = " . $data['bea_bbn_tgk1'] . ",
                bea_bbn_den1 = " . $data['bea_bbn_den1'] . ",
                bea_bbn_tgk2 = " . $data['bea_bbn_tgk2'] . ",
                bea_bbn_den2 = " . $data['bea_bbn_den2'] . ",
                bea_swdkllj_pok = " . $data['bea_swdkllj_pok'] . ",
                bea_swdkllj_den = " . $data['bea_swdkllj_den'] . ",
                bea_swdkllj_tgk1 = " . $data['bea_swdkllj_tgk1'] . ",
                bea_swdkllj_den1 = " . $data['bea_swdkllj_den1'] . ",
                bea_swdkllj_tgk2 = " . $data['bea_swdkllj_tgk2'] . ",
                bea_swdkllj_den2 = " . $data['bea_swdkllj_den2'] . ",
                bea_swdkllj_tgk3 = " . $data['bea_swdkllj_tgk3'] . ",
                bea_swdkllj_den3 = " . $data['bea_swdkllj_den3'] . ",
                bea_swdkllj_tgk4 = " . $data['bea_swdkllj_tgk4'] . ",
                bea_swdkllj_den4 = " . $data['bea_swdkllj_den4'] . ",
                bea_denkas_pkb = " . $data['bea_denkas_pkb'] . ",
                bea_denkas_bbn1 = " . $data['bea_denkas_bbn1'] . ",
                bea_denkas_bbn2 = " . $data['bea_denkas_bbn2'] . ",
                bea_denkas_swd = " . $data['bea_denkas_swd'] . ",
                bea_adm_stnk = " . $data['bea_adm_stnk'] . ",
                bea_plat_nomor = " . $data['bea_plat_nomor'] . ",
                bea_leges_pkb = " . $data['bea_leges_pkb'] . ",
                bea_leges_bbn = " . $data['bea_leges_bbn'] . ",
                bea_leges_frm = " . $data['bea_leges_frm'] . ",
                bea_leges_fis = " . $data['bea_leges_fis'] . ",
                bea_leges_fad = " . $data['bea_leges_fad'] . ",
                bea_penning = " . $data['bea_penning'] . "
            WHERE no_polisi = '" . $data['no_polisi'] . "' AND no_trn = '" . $data['no_trn'] . "';");
        } else {

            $sql = "UPDATE t_trnkb SET kd_lokasi = '" . $data['kd_lokasi'] . "', tg_daftar = '" . $data['tg_daftar'] . "', no_urut_trn = '" . $data['no_urut_trn'] . "',
                    no_daftar = '" . $data['no_daftar'] . "', kd_pengurus = '" . $data['kd_pengurus'] . "', no_urut_dft = '" . $data['no_urut_dft'] . "', kd_status = " . $data['kd_status'] . ",
                    kd_mohon = '" . $data['kd_mohon'] . "', nopol_lama = '" . $data['nopol_lama'] . "', kd_wilayah = '" . $data['kd_wilayah'] . "',
                    nm_pemilik = '" . $data['nm_pemilik'] . "', al_pemilik = '" . $data['al_pemilik'] . "', kd_kec = '" . $data['kd_kec'] . "', no_ktp = '" . $data['no_ktp'] . "',
                    no_kk = '" . $data['no_kk'] . "', kd_plat = " . $data['kd_plat'] . ", kd_fungsi = '" . $data['kd_fungsi'] . "', kd_jen_milik = '" . $data['kd_jen_milik'] . "',
                    kd_kel_kb = '" . $data['kd_kel_kb'] . "', kd_obyek = '" . $data['kd_obyek'] . "', no_bpkb = '" . $data['no_bpkb'] . "', tg_faktur = '" . $data['tg_faktur'] . "',
                    kd_jenis_kb = '" . $data['kd_jenis_kb'] . "', kd_merek_kb = '" . $data['kd_merek_kb'] . "', nm_merek_kb = '" . $data['nm_merek_kb'] . "',
                    nm_model_kb = '" . $data['nm_model_kb'] . "', nm_jenis_kb = '" . $data['nm_jenis_kb'] . "', warna_kb = '" . $data['warna_kb'] . "',
                    kd_bbm = '" . $data['kd_bbm'] . "', no_chasis = '" . $data['no_chasis'] . "', no_mesin = '" . $data['no_mesin'] . "',
                    jumlah_roda = " . $data['jumlah_roda'] . ", jumlah_org = " . $data['jumlah_org'] . ", jumlah_cc = " . $data['jumlah_cc'] . ",
                    th_buatan = " . $data['th_buatan'] . ", th_rakitan = " . $data['th_rakitan'] . ", milik_ke = " . $data['milik_ke'] . ",
                    no_stnk = '" . $data['no_stnk'] . "', tg_awal_stnk = ";
            if ($data['tg_awal_stnk'] != '') {
                $sql .= "'" . $data['tg_awal_stnk'] . "',";
            } else {
                $sql .= "NULL,";
            }
            $sql .= " tg_akhir_stnk = '" . $data['tg_akhir_stnk'] . "', tg_awal_pkb = ";
            if ($data['tg_awal_pkb'] != '') {
                $sql .= "'" . $data['tg_awal_pkb'] . "',";
            } else {
                $sql .= "NULL,";
            }
            $sql .= " tg_akhir_pkb = '" . $data['tg_akhir_pkb'] . "', tg_awal_jr = ";
            if ($data['tg_awal_jr'] != '') {
                $sql .= "'" . $data['tg_awal_jr'] . "',";
            } else {
                $sql .= "NULL,";
            }
            $sql .= " tg_akhir_jr = '" . $data['tg_akhir_jr'] . "', tg_tetap = '" . $data['tg_tetap'] . "', no_kohir = '" . $data['no_kohir'] . "',
                    kd_trf_swdkllj = '" . $data['kd_trf_swdkllj'] . "', user_id_tetap = '" . $data['user_id_tetap'] . "',
                    jml_thn_pkb = " . $data['jml_thn_pkb'] . ", jml_bln_pkb = " . $data['jml_bln_pkb'] . ", jml_thn_jr = " . $data['jml_thn_jr'] . ",
                    jml_bln_jr = " . $data['jml_bln_jr'] . ", bea_pkb_pok = " . $data['bea_pkb_pok'] . ", bea_pkb_den = " . $data['bea_pkb_den'] . ",
                    bea_pkb_tgk1 = " . $data['bea_pkb_tgk1'] . ", bea_pkb_den1 = " . $data['bea_pkb_den1'] . ", bea_pkb_tgk2 = " . $data['bea_pkb_tgk2'] . ",
                    bea_pkb_den2 = " . $data['bea_pkb_den2'] . ", bea_pkb_tgk3 = " . $data['bea_pkb_tgk3'] . ", bea_pkb_den3 = " . $data['bea_pkb_den3'] . ",
                    bea_pkb_tgk4 = " . $data['bea_pkb_tgk4'] . ", bea_pkb_den4 = " . $data['bea_pkb_den4'] . ", bea_pkb_tgk5 = " . $data['bea_pkb_tgk5'] . ",
                    bea_pkb_den5 = " . $data['bea_pkb_den5'] . ", bea_bbn1_pok = " . $data['bea_bbn1_pok'] . ", bea_bbn1_den = " . $data['bea_bbn1_den'] . ",
                    bea_bbn2_pok = " . $data['bea_bbn2_pok'] . ", bea_bbn2_den = " . $data['bea_bbn2_den'] . ", bea_bbn_tgk1 = " . $data['bea_bbn_tgk1'] . ",
                    bea_bbn_den1 = " . $data['bea_bbn_den1'] . ", bea_bbn_tgk2 = " . $data['bea_bbn_tgk2'] . ", bea_bbn_den2 = " . $data['bea_bbn_den2'] . ",
                    bea_swdkllj_pok = " . $data['bea_swdkllj_pok'] . ", bea_swdkllj_den = " . $data['bea_swdkllj_den'] . ",
                    bea_swdkllj_tgk1 = " . $data['bea_swdkllj_tgk1'] . ", bea_swdkllj_den1 = " . $data['bea_swdkllj_den1'] . ",
                    bea_swdkllj_tgk2 = " . $data['bea_swdkllj_tgk2'] . ", bea_swdkllj_den2 = " . $data['bea_swdkllj_den2'] . ",
                    bea_swdkllj_tgk3 = " . $data['bea_swdkllj_tgk3'] . ", bea_swdkllj_den3 = " . $data['bea_swdkllj_den3'] . ",
                    bea_swdkllj_tgk4 = " . $data['bea_swdkllj_tgk4'] . ", bea_swdkllj_den4 = " . $data['bea_swdkllj_den4'] . ",
                    bea_denkas_pkb = " . $data['bea_denkas_pkb'] . ", bea_denkas_bbn1 = " . $data['bea_denkas_bbn1'] . ",
                    bea_denkas_bbn2 = " . $data['bea_denkas_bbn2'] . ", bea_denkas_swd = " . $data['bea_denkas_swd'] . ",
                    bea_adm_stnk = " . $data['bea_adm_stnk'] . ", bea_plat_nomor = " . $data['bea_plat_nomor'] . ",
                    bea_leges_pkb = " . $data['bea_leges_pkb'] . ", bea_leges_bbn = " . $data['bea_leges_bbn'] . ",
                    bea_leges_frm = " . $data['bea_leges_frm'] . ", bea_leges_fis = " . $data['bea_leges_fis'] . ",
                    bea_leges_fad = " . $data['bea_leges_fad'] . ", bea_penning = " . $data['bea_penning'] . "
                    WHERE no_polisi = '" . $data['no_polisi'] . "' AND no_trn = '" . $data['no_trn'] . "'";

            $query = $this->db_conn->query($sql);
        }

        return $query;
    }

    public function tambah_data_t_byr_dimuka($data)
    {
        $this->db_conn->where('no_trn', $data['no_trn']);
        $query = $this->db_conn->get('t_byr_dimuka');
        if ($query->num_rows() > 0) {
            $this->db_conn->where('no_trn', $data['no_trn']);
            $this->db_conn->update('t_byr_dimuka', $data);
        } else {
            $this->db_conn->insert('t_byr_dimuka', $data);
        }

    }

    public function tambah_data_t_daftar($data)
    {
        $no_polisi = $data['no_polisi'];
        $tg_daftar = $data['tg_daftar'];
        $tg_daftar_year = date('Y', strtotime($tg_daftar));

        $this->db_conn->where('no_polisi', $no_polisi);
        $this->db_conn->where('EXTRACT(YEAR FROM tg_daftar  )=', $tg_daftar_year);
        $query = $this->db_conn->get('t_daftar');
        if ($query->num_rows() > 0) {
            $this->db_conn->where('no_polisi', $no_polisi);
            $this->db_conn->where('EXTRACT(YEAR FROM tg_daftar )=', $tg_daftar_year);
            // echo 'masuk';die();
            $this->db_conn->update('t_daftar', $data);

        } else {
            $this->db_conn->insert('t_daftar', $data);
        }

    }

    public function tambah_data_t_log_trn($data)
    {
        $this->db_conn->where('no_trn', $data['no_trn']);
        $this->db_conn->where('kd_proses', $data['kd_proses']);
        $query = $this->db_conn->get('t_log_trn');
        // var_dump($query->num_rows());die();
        if ($query->num_rows() > 0) {

            $this->db_conn->where('no_trn', $data['no_trn']);
            $this->db_conn->where('kd_proses', $data['kd_proses']);
            $this->db_conn->update('t_log_trn', $data);

        } else {

            $this->db_conn->insert('t_log_trn', $data);
        }
    }

    public function tambah_data_t_log_trnkb($data)
    {
        $this->db_conn->insert('t_log_trnkb', $data);
    }
    public function tambah_data_t_pnbp($data)
    {
        $data = $this->post_check_date('t_pnbp', $data);

        $this->db_conn->where('no_trn', $data['no_trn']);
        $query = $this->db_conn->get('t_pnbp');
        if ($query->num_rows() > 0) {
            $this->db_conn->where('no_trn', $data['no_trn']);
            $this->db_conn->update('t_pnbp', $data);
        } else {
            $this->db_conn->insert('t_pnbp', $data);
        }

    }
    public function tambah_data_t_stat_nopol($data)
    {
        // buat kondisi jika no polisi sudah ada di tabel t_stat_nopol maka update data sisanya saja
        $this->db_conn->where('no_polisi', $data['no_polisi']);
        $query = $this->db_conn->get('t_stat_nopol');
        if ($query->num_rows() > 0) {
            $update_data = [
                'nopol_baru' => $data['nopol_baru'],
                'no_trn' => $data['no_trn'],
                'tg_daftar' => $data['tg_daftar'],
                'kd_status' => $data['kd_status'],
            ];
            $this->db_conn->where('no_polisi', $data['no_polisi']);
            $this->db_conn->update('t_stat_nopol', $update_data);
        } else {
            $this->db_conn->insert('t_stat_nopol', $data);
        }
    }

    public function tambah_data_t_tg_akhir($data)
    {
        // buat kondisi jika no polisi sudah ada di tabel t_stat_nopol maka update data sisanya saja
        $this->db_conn->where('no_urut_trn', $data['no_urut_trn']);
        $this->db_conn->where('no_polisi', $data['no_polisi']);
        $this->db_conn->where('tg_daftar', $data['tg_daftar']);
        $query = $this->db_conn->get('t_tg_akhir');
        // var_dump($query->row()->no_trn);
        // echo '<br>';
        // var_dump($data['no_trn']);die();
        if ($query->num_rows() > 0) {

            $this->db_conn->where('no_urut_trn', $data['no_urut_trn']);
            $this->db_conn->where('no_polisi', $data['no_polisi']);
            $this->db_conn->where('tg_daftar', $data['tg_daftar']);
            $this->db_conn->update('t_tg_akhir', $data);
        } else {
            $this->db_conn->insert('t_tg_akhir', $data);
        }
    }

    public function tambah_data_lelang($tahun, $no_polisi, $data)
    {
        $data_trnkb = $this->db_conn->query("SELECT * FROM t_trnkb WHERE to_char(tg_daftar, 'YYYY-MM-DD') like '%$tahun%' and no_polisi = '$no_polisi'")->row();
        $no_trn = $data_trnkb->no_trn;

        $data['no_trn'] = $no_trn;
        $query = $this->db_conn->query("INSERT INTO t_lelang (no_trn, no_polisi, tg_daftar, no_lelang, tg_lelang, asal_lelang, nopol_lelang, tg_byr_lelang)
                                       VALUES('" . $data['no_trn'] . "','" . $data['no_polisi'] . "','" . $data['tg_daftar'] . "','" . $data['no_lelang'] . "','" . $data['tg_lelang'] . "','" . $data['asal_lelang'] . "','" . $data['nopol_lelang'] . "','" . $data['tg_byr_lelang'] . "');");

        return $query;
    }

    public function update_data_trnkb_pembayaran($updated_data)
    {

        $no_trn = $updated_data['no_trn'];
        $no_polisi = $updated_data['no_polisi'];
        $kd_status = $updated_data['kd_status'];
        $tg_bayar = $updated_data['tg_bayar'];
        $tg_awal_stnk = $updated_data['tg_awal_stnk'];
        $tg_akhir_stnk = $updated_data['tg_akhir_stnk'];
        $tg_awal_pkb = $updated_data['tg_awal_pkb'];
        $tg_akhir_pkb = $updated_data['tg_akhir_pkb'];
        $tg_awal_swdkllj = $updated_data['tg_awal_jr'];
        $tg_akhir_swdkllj = $updated_data['tg_akhir_jr'];

        $sqlQuery = "UPDATE t_trnkb " .
            "SET kd_status = '$kd_status', " .
            "tg_bayar = '$tg_bayar', " .
            "tg_awal_stnk = '$tg_awal_stnk', " .
            "tg_akhir_stnk = '$tg_akhir_stnk', " .
            "tg_awal_pkb = '$tg_awal_pkb', " .
            "tg_akhir_pkb = '$tg_akhir_pkb', " .
            "tg_awal_jr = '$tg_awal_swdkllj', " .
            "tg_akhir_jr = '$tg_akhir_swdkllj'";

        $sqlQuery = $sqlQuery . " WHERE no_trn = '$no_trn' and no_polisi = '$no_polisi'";
        return $this->db_conn->query($sqlQuery);
    }

    public function get_nm_status($kd_status)
    {

        $res = $this->db_conn->where('kd_status1', trim($kd_status))
            ->get('t_status')->row();
        $nm_status = $res ? $res->nm_status : '';
        return $nm_status;
    }

    public function update_data_trnkb_korektor($updated_data)
    {

        $no_trn = $updated_data['no_trn'];
        $no_polisi = $updated_data['no_polisi'];
        $kd_status = $updated_data['kd_status'];
        $sqlQuery = "UPDATE t_trnkb " .
            "SET kd_status = '$kd_status' ";

        $sqlQuery = $sqlQuery . " WHERE no_trn = '$no_trn' and no_polisi = '$no_polisi'";
        return $this->db_conn->query($sqlQuery);
    }

    public function update_data_t_pnbp($data)
    {
        $this->db_conn->where('no_polisi', $data['no_polisi']);
        $this->db_conn->where('no_trn', $data['no_trn']);
        $this->db_conn->update('t_pnbp', $data);
    }

    public function update_trnkb_pembayaran($updated_data)
    {

        $no_trn = $updated_data['no_trn'];
        $no_polisi = $updated_data['no_polisi'];
        $sqlQuery = "UPDATE t_trnkb " .
            "SET kd_status = '4' ";

        $sqlQuery = $sqlQuery . " WHERE no_trn = '$no_trn' and no_polisi = '$no_polisi'";
        return $this->db_conn->query($sqlQuery);
    }
    public function t_mstkb($no_polisi)
    {
        return $this->db_conn->select('t_mstkb.*, t_kec.nm_kec')
            ->from('t_mstkb')
            ->join('t_kec', 't_mstkb.kd_wilayah = t_kec.kd_wilayah AND t_mstkb.kd_kec = t_kec.kd_kec')
            ->where('t_mstkb.no_polisi', $no_polisi)
            ->get();
    }
    public function t_progresif($no_polisi)
    {
        return $this->db_conn->where('no_polisi', $no_polisi)
            ->get('t_progresif');
    }
    public function t_gtw_datakb($no_polisi)
    {
        return $this->db_conn->where('no_polisi', $no_polisi)
            ->get('t_gtw_datakb');
    }
    public function t_kel($kd_kel)
    {
        return $this->db_conn->where('kd_kel', $kd_kel)
            ->get('t_kel');
    }
    public function t_kec($kd_kec, $kd_wilayah)
    {
        return $this->db_conn->where('kd_kec', $kd_kec)
            ->where('kd_wilayah', $kd_wilayah)
            ->get('t_kec');
    }
    public function t_wilayah($kd_wilayah = null)
    {
        if ($kd_wilayah) {
            return $this->db_conn->where('kd_wilayah', $kd_wilayah)
                ->get('t_wilayah');
        } else {
            return $this->db_conn->get('t_wilayah');
        }
    }
    public function t_merekkb($kd_merek_kb)
    {
        return $this->db_conn->where('kd_merek_kb', $kd_merek_kb)
            ->get('t_merekkb');
    }
    public function get_merekkb($nm_jenis_kb, $nm_merek_kb, $nm_model_kb)
    {
        return $this->db_conn->select('*')
            ->from('t_merekkb')
            ->where('nm_jenis_kb', $nm_jenis_kb)
            ->where('nm_merek_kb', $nm_merek_kb)
            ->where('nm_model_kb', $nm_model_kb)
            ->get();
    }
    public function get_data_merekkb($nm_merek_kb, $nm_model_kb)
    {
        return $this->db_conn->select('*')
            ->from('t_merekkb')
            ->like('nm_merek_kb', $nm_merek_kb)
            ->like('nm_model_kb', $nm_model_kb)
            ->get()->result_array();
    }

    public function get_data_merekkb_by_strmerekkb($strnmmerekmodel)
    {
        return $this->db_samsat->select('*')
            ->from('t_merekkb')
            ->like('str_merekkb', $strnmmerekmodel)
            ->get()->result_array();
    }
    public function t_trf_swd($kd_trf_swdkllj)
    {
        return $this->db_conn->where('kd_trf_swd', $kd_trf_swdkllj)
            ->get('t_trf_swd');
    }
    public function t_trf_swd_by_bulan_terlambat($kd_trf_swdkllj, $kolom_selected)
    {
        return $this->db_conn->select($kolom_selected)
            ->from('t_trf_swd')
            ->where('kd_trf_swd', $kd_trf_swdkllj)
            ->get();
    }
    public function t_plat($kd_plat = null)
    {
        if ($kd_plat) {
            return $this->db_conn->where('kd_plat', $kd_plat)
                ->get('t_plat');
        } else {
            return $this->db_conn->get('t_plat');
        }
    }
    public function t_bbm($kd_bbm = null)
    {
        if ($kd_bbm) {
            return $this->db_conn->where('kd_bbm', $kd_bbm)
                ->get('t_bbm');
        } else {
            return $this->db_conn->get('t_bbm');
        }
    }

    public function t_fungsikb($kd_fungsi = null)
    {
        if ($kd_fungsi) {
            return $this->db_conn->where('kd_fungsi', $kd_fungsi)
                ->get('t_fungsikb');
        } else {
            return $this->db_conn->get('t_fungsikb');
        }
    }
    public function t_jen_milik($kd_jen_milik = null)
    {
        if ($kd_jen_milik) {
            return $this->db_conn->where('kd_jen_milik', $kd_jen_milik)
                ->get('t_jen_milik');
        } else {
            return $this->db_conn->get('t_jen_milik');
        }
    }
    public function t_jeniskb($kd_jenis_kb = null)
    {
        if ($kd_jenis_kb) {
            return $this->db_conn->where('kd_jenis_kb', $kd_jenis_kb)
                ->get('t_jeniskb');
        } else {
            return $this->db_conn->get('t_jeniskb');
        }
    }
    public function getKodejeniskb($nm_jenis_kb)
    {
        return $this->db_conn->select('kd_jenis_kb')
            ->from('t_jeniskb')
            ->where('nm_jenis_kb', $nm_jenis_kb)
            ->get();
    }
    public function t_mohon($kd_mohon = null)
    {
        if ($kd_mohon) {
            return $this->db_conn->where('kd_mohon', $kd_mohon)
                ->get('t_mohon');
        } else {
            return $this->db_conn->get('t_mohon');
        }
    }
    public function t_blockir($no_polisi)
    {
        return $this->db_conn->where('no_polisi', $no_polisi)
            ->get('t_blockir');
    }
    public function simpanrk()
    {
        date_default_timezone_set('Asia/Jakarta');

        $checkboxes = $this->input->post('id_form[]', true);
        $no_polisi = $this->input->post('no_polisi', true);
        $kd_mohon = $this->input->post('kd_mohon', true);

        for ($i = 0; $i < count($checkboxes); $i++) {
            $idnya = substr($checkboxes[$i], 0, 3);
            $datanya = substr($checkboxes[$i], 3);
            $data = array(
                'no_polisi' => $no_polisi,
                'tg_update' => date('Y-m-d'),
                'jam' => date('H:i:s'),
                'user' => $this->session->userdata('user_id'),
                'id_formnya' => $idnya,
                'data_lama' => $datanya,
                'data_baru' => "",
                'status' => "3A",
                'kd_mohon' => $kd_mohon,
            );
            //$this->db_conn->insert('t_log_rk', $data);
        }
    }
    public function cek_jumlah_prog($nm_pemilik, $al_pemilik)
    {
        return $this->db_conn->query("SELECT no_polisi,no_ktp,nm_pemilik,al_pemilik,tg_faktur FROM t_mstkb WHERE nm_pemilik like '%$nm_pemilik%' AND al_pemilik like '%$al_pemilik%' ORDER BY nm_pemilik ASC, al_pemilik ASC, tg_faktur ASC");
    }

    public function t_rumus($kd_rumus = null)
    {
        if ($kd_rumus) {
            return $this->db_conn->where('kd_rumus', $kd_rumus)
                ->get('t_rumus');
        } else {
            return $this->db_conn->get('t_rumus');
        }
    }
    public function t_rumus_pkb($kd_rumus = null)
    {
        if ($kd_rumus) {
            return $this->db_conn->where('kd_rumus', $kd_rumus)
                ->get('t_rumus_pkb');
        } else {
            return $this->db_conn->get('t_rumus_pkb');
        }
    }
    public function simpanrumus($data)
    {
        return $this->db_conn->insert('t_rumus', $data);
    }
    public function simpanrumus_pkb($data)
    {
        return $this->db_conn->insert('t_rumus_pkb', $data);
    }
    public function get_kdrumusbaru()
    {
        return $this->db_conn->select_max('kd_rumus')
            ->from('t_rumus_pkb')
            ->get()->row();
    }
    public function editrumus_pkb($data, $kd_rumus)
    {
        return $this->db_conn->where('kd_rumus', $kd_rumus)
            ->update('t_rumus_pkb', $data);
    }
    public function editrumus_bbn($data, $kd_rumus)
    {
        return $this->db_conn->where('kd_rumus', $kd_rumus)
            ->update('t_rumus', $data);
    }
    public function t_izin_ang($no_polisi)
    {
        return $this->db_conn->where('no_polisi', $no_polisi)
            ->get('t_izin_ang');
    }
    public function hitungbbnkb($kd_fungsi, $busaha, $iusaha, $kd_jenis_kb, $kd_plat, $kd_mohon)
    {
        return $this->db_conn->select('*')
            ->from('t_rumus')
            ->where('kd_fungsi', $kd_fungsi)
            ->where('busaha', $busaha)
            ->where('iusaha', $iusaha)
            ->like('kd_jenis_kb', $kd_jenis_kb)
            ->where('kd_plat', $kd_plat)
            ->where('kd_mohon', $kd_mohon)
            ->get();
    }
    public function getrumuspkb($kd_fungsi, $busaha, $iusaha, $kd_jenis_kb, $kd_bbm, $kd_plat, $milik_ke)
    {
        return $this->db_conn->select('*')
            ->from('t_rumus_pkb')
            ->where('kd_fungsi', $kd_fungsi)
            ->where('busaha', $busaha)
            ->where('iusaha', $iusaha)
            ->where('progresif', $milik_ke)
            ->where('kd_plat', $kd_plat)
            ->like('kd_bbm', $kd_bbm)
            ->like('kd_jenis_kb', $kd_jenis_kb)
            ->get();
    }
    public function t_trf_nj($kd_merek_kb, $th_buatan)
    {
        return $this->db_conn->where('kd_merek_kb', $kd_merek_kb)
            ->where('thn', $th_buatan)
            ->get('t_trf_nj');
    }

    public function fetch_data($query)
    {
        $q = str_replace("%20", " ", $query);
        $qw = strtoupper($q);
        //$this->db_conn->distinct();
        //$this->db_conn->select('nm_pemilik');
        //$this->db_conn->from('t_mstkb');
        //$this->db_conn->like('nm_pemilik', $q);
        //$this->db_conn->where('kd_fungsi !=', '01');
        //$this->db_conn->where('kd_jen_milik', '1');
        //$this->db_conn->where('kd_jen_milik', '2');
        //return $this->db_conn->get()->result_array();
        $query = $this->db_conn->query("SELECT DISTINCT TRIM(nm_merek_kb) AS nm_merek_kb FROM t_merekkb WHERE nm_merek_kb like '%$qw%'");

        if ($query->num_rows() > 0) {
            foreach ($query->result_array() as $row) {
                $data[] = array(
                    'nama' => $row["nm_merek_kb"],
                );
            }
            echo json_encode($data);
        } else {
            $data[] = array(
                'nama' => 'Data Tidak Ditemukan',
            );
            echo json_encode($data);
        }
    }
    public function fetch_data_model($query, $search_box)
    {
        $q = str_replace("%20", " ", $query);
        $qw = strtoupper($q);
        $sb = str_replace("%20", " ", $search_box);
        $sbq = strtoupper($sb);
        //$this->db_conn->distinct();
        //$this->db_conn->select('nm_pemilik');
        //$this->db_conn->from('t_mstkb');
        //$this->db_conn->like('nm_pemilik', $q);
        //$this->db_conn->where('kd_fungsi !=', '01');
        //$this->db_conn->where('kd_jen_milik', '1');
        //$this->db_conn->where('kd_jen_milik', '2');
        //return $this->db_conn->get()->result_array();
        $query = $this->db_conn->query("SELECT nm_model_kb, nm_jenis_kb FROM t_merekkb WHERE nm_model_kb like '%$qw%' and nm_merek_kb LIKE '%$sbq%'");

        if ($query->num_rows() > 0) {
            foreach ($query->result_array() as $row) {
                $data[] = array(
                    'nama' => $row["nm_model_kb"] . ' / ' . $row["nm_jenis_kb"],
                );
            }
            echo json_encode($data);
        } else {
            $data[] = array(
                'nama' => 'Data Tidak Ditemukan',
            );
            echo json_encode($data);
        }
    }
    public function caridata()
    {

        $keyword = $this->input->post('search_box', true);

        $this->db_conn->like('nm_merek_kb', $keyword);
        return $this->db_conn->count_all_results('t_merekkb');

        //return $this->db_conn->query("SELECT count(*)
        //FROM t_mstkb WHERE nm_pemilik LIKE '%$keyword%'")->row_array();

    }
    public function cari_kode_merk()
    {
        $merek = trim(strtoupper($this->input->post('nm_merek_kb', true)));
        $model = trim(strtoupper($this->input->post('nm_model_kb', true)));
        $jenis = trim(strtoupper($this->input->post('nm_jenis_kb', true)));

        $query = $this->db_samsat->query("SELECT * FROM t_merekkb WHERE nm_model_kb like '%$model%' and nm_merek_kb LIKE '%$merek%' and nm_jenis_kb LIKE '%$jenis%'");
        $rec = 0;
        $html = "<table border=1 class=\"table table-responsive\">
                <tr>
                    <th style=\"text-align: center\">Kode Merek</th>
                    <th style=\"text-align: center\">Merek</th>
                    <th style=\"text-align: center\">Model</th>
                    <th style=\"text-align: center\">Jenis</th>
                </tr>";

        foreach ($query->result_array() as $row) {
            $rec++;
            $html .= "<tr>
                          <td class=\"pl-3 pr-3\"  font-weight: bold;\" >
                            <button type=\"button\" class=\"btn btn-info mt-1 mb-1\" onclick='set_kd_merek_kb(" . $row['kd_merek_kb'] . ",\"" . $row['nm_merek_kb'] . "\",\"" . $row['nm_jenis_kb'] . "\",\"" . $row['nm_model_kb'] . "\")' class='kodemerek' data-bs-dismiss=\"modal\">" . $row['kd_merek_kb'] . "
                            </button>
                        </td>
                          <td class=\"pl-3 pr-3\" font-weight: bold;\" >" . $row['nm_merek_kb'] . "</td>
                          <td class=\"pl-3 pr-3\" font-weight: bold;\" >" . $row['nm_model_kb'] . "</td>
                          <td class=\"pl-3 pr-3\" font-weight: bold;\" >" . $row['nm_jenis_kb'] . "</td>
                      </tr>";
        }
        $html .= "</table>";

        if ($rec == 0) {
            echo "TIDAK ADA DATA YANG MEMENUHI!<br>";
        } else {
            echo "<h4>Pilih Kode Merek yang sesuai</h4>";
            echo $html;
        }

    }
    public function hapus_data_trnkb($no_trn)
    {
        $this->db_conn->where('no_trn', $no_trn);
        $this->db_conn->delete('t_trnkb');
    }

    public function perbarui_data_trnkb($updatedData)
    {
        $this->db_conn->where('no_trn', $updatedData['no_trn']);
        $this->db_conn->update('t_trnkb', $updatedData);
    }

    public function perbarui_data_log_trn($updatedDataLog)
    {
        $this->db_conn->where('no_trn', $updatedDataLog['no_trn']);
        $this->db_conn->where('kd_proses', "2 ");
        $this->db_conn->update('t_log_trn', $updatedDataLog);
    }

    public function tambah_adm($user, $password, $token, $tglsk)
    {

        $data_adm = [

            "username" => $user,
            "password" => $password,
            "token" => $token,
            "jam_login" => $tglsk,

        ];
        $this->db_conn->insert('t_adm_qris', $data_adm);
        $this->db_samsat->insert('t_adm_qris', $data_adm);

    }

    public function tambah_data_t_uji_coba($data)
    {
        $this->db_conn->where('no_polisi', $data['no_polisi']);
        $query = $this->db_conn->get('t_uji_coba');
        if ($query->num_rows() > 0) {
            $this->db_conn->where('no_polisi', $data['no_polisi']);
            $this->db_conn->update('t_uji_coba', $data);
        } else {
            $this->db_conn->insert('t_uji_coba', $data);
        }
    }
}
