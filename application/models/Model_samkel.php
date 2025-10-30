<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Model_samkel extends CI_Model
{

    protected $db_conn;
    public function __construct()
    {
        parent::__construct();
        date_default_timezone_set('Asia/Jakarta');
        $this->set_database_connection();

        $this->db_samsat = $this->load->database('samsatinduk', true);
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

    public function getNilaiPP()
    {
        return $this->db_conn->query("SELECT nilai FROM t_param
				WHERE kd_param = 'SISTEM' AND kd_data = 'PEMUTIHAN-PAJAK'");
    }

    public function getJamAwalSamkel()
    {
        // Use CodeIgniter's Query Builder
        $this->db_samsat->select('*');
        $this->db_samsat->from('t_param');
        $this->db_samsat->where('kd_data', 'JAM-AWAL-SAMKEL');
        $this->db_samsat->limit(1);

        $query = $this->db_samsat->get();

        return $query->row(); // Return a single row
    }

    public function getJamAkhirSamkel()
    {
        // Use CodeIgniter's Query Builder
        $this->db_samsat->select('*');
        $this->db_samsat->from('t_param');
        $this->db_samsat->where('kd_data', 'JAM-AKHIR-SAMKEL');
        $this->db_samsat->limit(1);

        $query = $this->db_samsat->get();

        return $query->row(); // Return a single row
    }

    public function getDataTransaksiTerakhir($no_polisi)
    {
        $this->db_samsat->select('*');
        $this->db_samsat->from('t_trnkb');
        $this->db_samsat->where('no_polisi', $no_polisi);
        $this->db_samsat->where('tg_bayar IS NOT NULL', null, false); // Prevent escaping for IS NOT NULL
        $this->db_samsat->order_by('tg_bayar', 'DESC');
        $this->db_samsat->order_by('no_urut_trn', 'DESC');
        $this->db_samsat->limit(1);

        $query = $this->db_samsat->get();
        return $query->row();
    }

    public function getDataTransaksiNoticeTerakhir($no_polisi)
    {
        $this->db_samsat->select('*');
        $this->db_samsat->from('t_notice');
        $this->db_samsat->where('no_polisi', $no_polisi);
        $this->db_samsat->order_by('tg_cetak', 'DESC');
        $this->db_samsat->limit(1);
        $query = $this->db_samsat->get();
        return $query->row();
    }

    public function getDataTransaksiByNoTrn($no_trn)
    {
        $this->db_conn->select('*');
        $this->db_conn->from('t_trnkb');
        $this->db_conn->where('no_trn', $no_trn);
        $this->db_conn->where('tg_bayar IS NOT NULL', null, false); // Prevent escaping for IS NOT NULL
        $this->db_conn->order_by('tg_bayar', 'DESC');
        $this->db_conn->limit(1);

        $query = $this->db_conn->get();
        return $query->row();
    }

    public function getDataOpsenByNoTrn($no_trn)
    {
        $query = "SELECT * FROM cweb_t_opsen
				WHERE no_trn = '$no_trn'
				LIMIT 1";

        return $this->db_conn->query($query)->row();
    }
    public function tambah_data_t_trnkb($data)
    {
        // Begin transaction
        $this->db_conn->trans_begin();

        try {
            $where = [
                'no_polisi' => $data['no_polisi'],
                'tg_daftar' => $data['tg_daftar'],
            ];

            // Check if data exists
            $query = $this->db_conn->get_where('t_trnkb', $where);

            if ($query->num_rows() > 0) {
                // Data exists, update
                $this->db_conn->where($where);
                $this->db_conn->update('t_trnkb', $data);
            } else {
                // Data doesn't exist, insert
                $this->db_conn->insert('t_trnkb', $data);
            }

            // Commit transaction if all operations are successful
            $this->db_conn->trans_commit();
        } catch (Exception $e) {
            // Rollback transaction if any operation fails
            $this->db_conn->trans_rollback();
            // Handle the error
            log_message('error', 'Error in tambah_data_t_trnkb: ' . $e->getMessage());
            throw new Exception('Error adding/updating data t_trnkb.');
        }
    }

    public function tambah_data_cweb_t_opsen($data_opsen)
    {
        $this->db_conn->where('no_trn', $data_opsen['no_trn']);
        $query = $this->db_conn->get('cweb_t_opsen');

        if ($query->num_rows() > 0) {
            // Update the record if exists
            $this->db_conn->where('no_trn', $data_opsen['no_trn']);
            return $this->db_conn->update('cweb_t_opsen', $data_opsen);
        } else {
            // Insert new record
            return $this->db_conn->insert('cweb_t_opsen', $data_opsen);
        }
    }
    public function tambah_data_pemutihan($data_pemutihan)
    {

        $this->db_samsat->where('no_trn', $data_pemutihan['no_trn']);
        $query = $this->db_samsat->get('t_pemutihan');

        if ($query->num_rows() > 0) {
            // Update the record if exists
            $this->db_samsat->where('no_trn', $data_pemutihan['no_trn']);
            return $this->db_samsat->update('t_pemutihan', $data_pemutihan);
        } else {
            // Insert new record
            return $this->db_samsat->insert('t_pemutihan', $data_pemutihan);
        }
    }
    public function tambah_data_t_log_trn($data)
    {
        // Begin transaction
        $this->db_conn->trans_begin();

        try {
            $where = [
                'tg_daftar' => $data['tg_daftar'],
                'no_polisi' => $data['no_polisi'],
                'kd_proses' => $data['kd_proses'],
            ];

            // Check if data exists
            $query = $this->db_conn->get_where('t_log_trn', $where);

            if ($query->num_rows() > 0) {
                // Data exists, update
                $this->db_conn->where($where);
                $this->db_conn->update('t_log_trn', $data);
            } else {
                // Data doesn't exist, insert
                $this->db_conn->insert('t_log_trn', $data);
            }

            // Commit transaction if all operations are successful
            $this->db_conn->trans_commit();
        } catch (Exception $e) {
            // Rollback transaction if any operation fails
            $this->db_conn->trans_rollback();
            // Handle the error
            log_message('error', 'Error in tambah_data_t_log_trn: ' . $e->getMessage());
            throw new Exception('Error adding/updating data t_log_trn');
        }
    }

    public function update_t_monitor($no_trn, $no_polisi, $data)
    {
        $where = [
            'no_trn'    => $no_trn,
            'no_polisi' => $no_polisi,
        ];

        // Check if data exists
        $query = $this->db_samsat->get_where('t_monitor', $where);

        if ($query->num_rows() > 0) {
            // Data exists, update
            $this->db_samsat->where($where);
            $this->db_samsat->update('t_monitor', $data);
        } else {
            // Data doesn't exist, insert
            return false;
        }

    }
    public function tambah_data_t_monitor($data)
    {
        $where = [
            'no_trn' => $data['no_trn'],
        ];

        // Check if data exists
        $query = $this->db_samsat->get_where('t_monitor', $where);

        if ($query->num_rows() > 0) {
            // Data exists, update
            $this->db_samsat->where($where);
            $this->db_samsat->update('t_monitor', $data);
        } else {
            // Data doesn't exist, insert
            $this->db_samsat->insert('t_monitor', $data);
        }

        // Commit transaction if all operations are successful

    }

    public function tambah_data_t_log_trnkb($data)
    {
        // Begin transaction
        $this->db_conn->trans_begin();

        try {
            $where = [
                'tg_daftar' => $data['tg_daftar'],
                'no_polisi' => $data['no_polisi'],
                'kd_proses' => $data['kd_proses'],
            ];

            // Check if data exists
            $query = $this->db_conn->get_where('t_log_trnkb', $where);

            if ($query->num_rows() > 0) {
                // Data exists, update
                $this->db_conn->where($where);
                $this->db_conn->update('t_log_trnkb', $data);
            } else {
                // Data doesn't exist, insert
                $this->db_conn->insert('t_log_trnkb', $data);
            }

            // Commit transaction if all operations are successful
            $this->db_conn->trans_commit();
        } catch (Exception $e) {
            // Rollback transaction if any operation fails
            $this->db_conn->trans_rollback();
            // Handle the error
            log_message('error', 'Error in tambah_data_t_log_trnkb: ' . $e->getMessage());
            throw new Exception('Error adding/updating data t_log_trnkb.');
        }
    }

    public function cek_data_trnkb($tg_daftar, $no_polisi)
    {
        return $this->db_conn->query("SELECT * FROM t_trnkb where tg_daftar = '$tg_daftar' and no_polisi = '$no_polisi'");
    }
    public function cek_data_trnkb_induk($no_daftar, $no_polisi)
    {
        return $this->db_samsat->query("SELECT * FROM t_trnkb where no_daftar = '$no_daftar' and no_polisi ='$no_polisi' limit 1");
    }

    public function cek_t_blokir($no_polisi)
    {
        return $this->db_samsat->query("SELECT * FROM t_blockir where no_polisi = '$no_polisi'");
    }

    public function tambahDataPembayaran($log_trnkb)
    {
        $max_tera = $this->max_no_tera();

        if (empty($max_tera['no_tera'])) {
            $tera = '1';
        } else {
            $tera = $max_tera['no_tera'] + 1;
        }

        $tahun_sekarang = date('Y');
        $no_polisi      = $this->input->post('nopol', true);
        $no_trn         = $this->input->post('no_trn', true);
        $metode         = $this->input->post('metode_bayar');
        $tglskrng       = date('Y-m-d');
        $tgl_jam        = date('Y-m-d H:i:s');
        $jum            = $this->input->post('jml_total', true);
        $kd_lokasix     = $this->input->post('kd_lokasi', true);
        $kd_lok         = preg_replace("/[^0-9]/", "", $kd_lokasix);
        $term           = "term" . "$kd_lok" . "201";
        $cap_tera       = "$no_polisi" . "*" . "$tglskrng" . "*" . "$jum";
        $kd_lokasi      = $this->input->post('kd_lokasi', true);
        // if ($metode == 'qris') {
        //     $kd_lokasi = substr($kd_lokasi, 0, -2) . '83';
        // }

        $data_trnkb = [
            "kd_lokasi"     => $kd_lokasi,
            "kd_status"     => '4 ',
            "tg_awal_pkb"   => $this->input->post('tg_awal_pkb_baru', true),
            "tg_akhir_pkb"  => $this->input->post('tg_akhir_pkb_baru', true),
            "tg_awal_jr"    => $this->input->post('tg_awal_jr_baru', true),
            "tg_akhir_jr"   => $this->input->post('tg_akhir_jr_baru', true),
            "tg_bayar"      => $tglskrng,
            "no_tera"       => $tera,
            "user_id_bayar" => $this->session->userdata('username'),
            "kd_kasir"      => 1,
            "kd_bayar"      => 1,
        ];

        $this->db_conn->where('no_polisi', $no_polisi);
        $this->db_conn->where('no_trn', $no_trn);
        $this->db_conn->update('t_trnkb', $data_trnkb);

        $data_log_trn = [

            "no_trn"     => $no_trn,
            "no_polisi"  => $no_polisi,
            "tg_daftar"  => $this->input->post('tg_daftar', true),
            "kd_lokasi"  => $kd_lokasi,
            "kd_proses"  => '4 ',
            "kd_status"  => 1,
            "jam_proses" => $tgl_jam,
            "term_id"    => $term,
            "user_id"    => $this->session->userdata('username'),

        ];
        $select_log_trn = $this->get_log_trn($no_polisi, $no_trn, '4 ');

        if ($select_log_trn->num_rows() == 0) {

            $this->db_conn->insert('t_log_trn', $data_log_trn);
        }

        $data_log_trnkb = [

            "no_trn"       => $no_trn,
            "no_polisi"    => $no_polisi,
            "nopol_lama"   => $log_trnkb['nopol_lama'],
            "tg_daftar"    => $this->input->post('tg_daftar', true),
            "kd_mohon"     => $log_trnkb['kd_mohon'],
            "kd_proses"    => '4 ',
            "jam_proses"   => $tgl_jam,
            "nm_merek_kb"  => $log_trnkb['nm_merek_kb'],
            "nm_model_kb"  => $log_trnkb['nm_model_kb'],
            "nm_jenis_kb"  => $log_trnkb['nm_jenis_kb'],
            "th_rakitan"   => $log_trnkb['th_rakitan'],
            "nilai_jual"   => $log_trnkb['nilai_jual'],
            "tg_akhir_pkb" => $this->input->post('tg_akhir_pkb_baru', true),
            "pkb_pok"      => $log_trnkb['pkb_pok'],
            "pkb_den"      => $log_trnkb['pkb_den'],
            "bbn1_pok"     => $log_trnkb['bbn1_pok'],
            "bbn1_den"     => $log_trnkb['bbn1_den'],
            "bbn2_pok"     => $log_trnkb['bbn2_pok'],
            "bbn2_den"     => $log_trnkb['bbn2_den'],
            "swd_pok"      => $log_trnkb['swd_pok'],
            "swd_den"      => $log_trnkb['swd_den'],
        ];

        $select_log_trnkb = $this->get_log_trnkb($no_polisi, $no_trn, '4 ');

        if ($select_log_trnkb->num_rows() == 0) {
            $this->db_conn->insert('t_log_trnkb', $data_log_trnkb);
        }

        $data_tera = [

            "no_trn"    => $no_trn,
            "no_polisi" => $no_polisi,
            "tg_daftar" => $this->input->post('tg_daftar', true),
            "kd_notice" => "PP",
            "user_id"   => $this->session->userdata('username'),
            "kd_kasir"  => '4 ',
            "jml_byr"   => $this->input->post('jml_total', true),
            "tg_tera"   => $tglskrng,
            "no_tera"   => $tera,
            "cap_tera"  => $cap_tera,
            "flag_tera" => 1,

        ];
        $t_tera = $this->get_t_tera($data_tera['no_trn'], $data_tera['kd_notice']);
        if ($t_tera->num_rows() == 0) {
            // Insert the data into the t_tera table
            $this->db_conn->insert('t_tera', $data_tera);
        }

    }
    public function tambahdata_qris($result)
    {
        $data = [
            'crc'             => $result['crc'],
            'noVA'            => $result['noVA'],
            'nama'            => $result['nama'],
            'nama_produk'     => $result['nama_produk'],
            'nominal'         => $result['nominal'],
            'denda'           => $result['denda'],
            'periode'         => $result['periode'],
            'buka_transaksi'  => $result['buka_transaksi'],
            'tutup_transaksi' => $result['tutup_transaksi'],
            'kd_lokasi'       => $result['kd_lokasi'],
            'status_bayar'    => 'B',
            'no_trn'          => $this->input->post('no_trn', true),
            'tg_awal_pkb'     => $this->input->post('tg_awal_pkb', true),
            'tg_akhir_pkb'    => $this->input->post('tg_akhir_pkb', true),
            'tg_awal_jr'      => $this->input->post('tg_awal_swdkllj', true),
            'tg_akhir_jr'     => $this->input->post('tg_akhir_swdkllj', true),
            'tg_daftar'       => $this->input->post('tg_daftar', true),
            'user_id'         => $this->session->userdata('username'),
        ];

        $this->db_conn->insert('t_post_qris', $data);
        $this->db_samsat->insert('t_post_qris', $data);
    }

    public function saveOrUpdateCetak($data_t_cetak)
    {
        $this->db_samsat->where('no_trn', $data_t_cetak['no_trn']);
        $this->db_samsat->where('no_notice', $data_t_cetak['no_notice']);
        $this->db_samsat->where('no_polisi', $data_t_cetak['no_polisi']);
        $query = $this->db_samsat->get('cweb_t_cetak'); // Replace with your actual table name

        if ($query->num_rows() > 0) {
            // Update existing record
            $this->db_samsat->where('no_trn', $data_t_cetak['no_trn']);
            $this->db_samsat->where('no_notice', $data_t_cetak['no_notice']);
            $this->db_samsat->where('no_polisi', $data_t_cetak['no_polisi']);
            return $this->db_samsat->update('cweb_t_cetak', $data_t_cetak);
        } else {
            // Insert new record
            return $this->db_samsat->insert('cweb_t_cetak', $data_t_cetak);
        }
    }

    public function tambahDataNotice($log_trnkb)
    {
        $no_polisi = $this->input->post('nopol');
        $no_trn    = $this->input->post('no_trn');
        $tgl_jam   = date('Y-m-d H:i:s');
        $kd_lokasi = $this->input->post('kd_lokasi', true);
        $kd_lok    = preg_replace("/[^0-9]/", "", $kd_lokasi);
        $term      = "term" . "$kd_lok" . "201";

        $no_notice = $kd_lokasi . " " . $this->input->post('nomor_notice');

        $year = date('Y');

        $data_trnkb = [
            'no_noticepp' => $no_notice,
            'kd_status'   => '5 ',
        ];

        $this->db_conn->where('no_polisi', $no_polisi);
        $this->db_conn->where('no_trn', $no_trn);
        $this->db_conn->update('t_trnkb', $data_trnkb);

        $this->db_conn->where('no_polisi', $no_polisi);
        $this->db_conn->where('no_trn', $no_trn);

        $updated_data = $this->db_conn->get('t_trnkb')->row_array();

        if ($updated_data) {
            $this->db_samsat->insert('t_trnkb', $updated_data);
        }

        // echo json_encode($updated_data);die();

        $data_log_trn = [
            "no_trn"     => $no_trn,
            "no_polisi"  => $no_polisi,
            "tg_daftar"  => $this->input->post('tg_daftar', true),
            "kd_lokasi"  => $kd_lokasi,
            "kd_proses"  => '5 ',
            "kd_status"  => 1,
            "jam_proses" => $tgl_jam,
            "term_id"    => $term,
            "user_id"    => $this->session->userdata('username'),
        ];
        $select_log_trn = $this->get_log_trn($no_polisi, $no_trn, '5 ');

        if ($select_log_trn->num_rows() == 0) {
            $this->db_conn->insert('t_log_trn', $data_log_trn);
        }

        $data_log_trnkb = [
            "no_trn"       => $no_trn,
            "no_polisi"    => $no_polisi,
            "nopol_lama"   => $log_trnkb['nopol_lama'],
            "tg_daftar"    => $this->input->post('tgl_daftar', true),
            "kd_mohon"     => $log_trnkb['kd_mohon'],
            "kd_proses"    => '5 ',
            "jam_proses"   => $tgl_jam,
            "nm_merek_kb"  => $log_trnkb['nm_merek_kb'],
            "nm_model_kb"  => $log_trnkb['nm_model_kb'],
            "nm_jenis_kb"  => $log_trnkb['nm_jenis_kb'],
            "th_rakitan"   => $log_trnkb['th_rakitan'],
            "nilai_jual"   => $log_trnkb['nilai_jual'],
            "tg_akhir_pkb" => $this->input->post('tg_akhir_pkb_baru', true),
            "pkb_pok"      => $log_trnkb['pkb_pok'],
            "pkb_den"      => $log_trnkb['pkb_den'],
            "bbn1_pok"     => $log_trnkb['bbn1_pok'],
            "bbn1_den"     => $log_trnkb['bbn1_den'],
            "bbn2_pok"     => $log_trnkb['bbn2_pok'],
            "bbn2_den"     => $log_trnkb['bbn2_den'],
            "swd_pok"      => $log_trnkb['swd_pok'],
            "swd_den"      => $log_trnkb['swd_den'],
        ];

        $select_log_trnkb = $this->get_log_trnkb($no_polisi, $no_trn, '5 ');

        if ($select_log_trnkb->num_rows() == 0) {
            $this->db_conn->insert('t_log_trnkb', $data_log_trnkb);
        }

        $data_t_notice = [
            'kd_lokasi'   => $this->session->userdata('kd_lokasi'),
            'no_notice'   => $no_notice,
            'no_polisi'   => $no_polisi,
            'no_trn'      => $no_trn,
            'tg_daftar'   => $this->input->post('tgl_daftar', true),
            'no_urut_trn' => $this->input->post('no_urut_trn'),
            'tg_cetak'    => date('Y-m-d'),
            'kd_notice'   => 'PP',
            'jml_tetap'   => $this->input->post('jml_tetap'),
            'user_id'     => $this->session->userdata('username'),
            'flag_notice' => 'B',
            'catatan'     => null,
        ];
        $select_t_notice = $this->get_t_notice($no_notice, $no_trn, $no_polisi);

        if ($select_t_notice->num_rows() == 0) {
            $this->db_conn->insert('t_notice', $data_t_notice);
            $this->db_samsat->insert('t_notice', $data_t_notice);
        }
    }

    public function tambahDataNoticeCetakUlang($log_trnkb, $data_notice_baru, $data_notice_sebelumnya)
    {
        $no_polisi = $log_trnkb['no_polisi'];
        $no_trn    = $log_trnkb['no_trn'];
        $tgl_jam   = date('Y-m-d H:i:s');
        $kd_lokasi = $this->session->userdata('kd_lokasi');
        $kd_lok    = preg_replace("/[^0-9]/", "", $kd_lokasi);
        $term      = "term" . "$kd_lok" . "201";

        $year = date('Y');

        $data_trnkb = [
            'no_noticepp' => $data_notice_baru['no_notice'],
            'kd_status'   => '5 ',
        ];

        $this->db_conn->where('no_polisi', $no_polisi);
        $this->db_conn->where('no_trn', $no_trn);
        $this->db_conn->update('t_trnkb', $data_trnkb);

        $data_log_trn = [
            "no_trn"     => $no_trn,
            "no_polisi"  => $no_polisi,
            "tg_daftar"  => $log_trnkb['tg_daftar'],
            "kd_lokasi"  => $kd_lokasi,
            "kd_proses"  => '5 ',
            "kd_status"  => 1,
            "jam_proses" => $tgl_jam,
            "term_id"    => $term,
            "user_id"    => $this->session->userdata('username'),
        ];
        $select_log_trn = $this->get_log_trn($no_polisi, $no_trn, '5 ');
        if ($select_log_trn->num_rows() == 0) {
            $this->db_conn->insert('t_log_trn', $data_log_trn);
        }
        $data_log_trnkb = [
            "no_trn"       => $no_trn,
            "no_polisi"    => $no_polisi,
            "nopol_lama"   => $log_trnkb['nopol_lama'],
            "tg_daftar"    => $log_trnkb['tg_daftar'],
            "kd_mohon"     => $log_trnkb['kd_mohon'],
            "kd_proses"    => '5 ',
            "jam_proses"   => $tgl_jam,
            "nm_merek_kb"  => $log_trnkb['nm_merek_kb'],
            "nm_model_kb"  => $log_trnkb['nm_model_kb'],
            "nm_jenis_kb"  => $log_trnkb['nm_jenis_kb'],
            "th_rakitan"   => $log_trnkb['th_rakitan'],
            "nilai_jual"   => $log_trnkb['nilai_jual'],
            "tg_akhir_pkb" => $log_trnkb['tg_akhir_pkb'],
            "pkb_pok"      => $log_trnkb['pkb_pok'],
            "pkb_den"      => $log_trnkb['pkb_den'],
            "bbn1_pok"     => $log_trnkb['bbn1_pok'],
            "bbn1_den"     => $log_trnkb['bbn1_den'],
            "bbn2_pok"     => $log_trnkb['bbn2_pok'],
            "bbn2_den"     => $log_trnkb['bbn2_den'],
            "swd_pok"      => $log_trnkb['swd_pok'],
            "swd_den"      => $log_trnkb['swd_den'],
        ];

        $select_log_trnkb = $this->get_log_trnkb($no_polisi, $no_trn, '5 ');

        if ($select_log_trnkb->num_rows() == 0) {
            $this->db_conn->insert('t_log_trnkb', $data_log_trnkb);
        }

        $data_t_notice = [
            'kd_lokasi'   => $this->session->userdata('kd_lokasi'),
            'no_notice'   => $data_notice_baru['no_notice'],
            'no_polisi'   => $no_polisi,
            'no_trn'      => $no_trn,
            'tg_daftar'   => $log_trnkb['tg_daftar'],
            'no_urut_trn' => $data_notice_sebelumnya->no_urut_trn,
            'tg_cetak'    => date('Y-m-d'),
            'kd_notice'   => 'PP',
            'jml_tetap'   => $data_notice_sebelumnya->jml_tetap,
            'user_id'     => $this->session->userdata('username'),
            'flag_notice' => 'U',
            'catatan'     => $data_notice_baru['catatan'],
        ];

        $select_t_notice = $this->get_t_notice_cetak_ulang($no_trn, $no_polisi);

        if ($select_t_notice->num_rows() == 0) {
            $this->db_conn->insert('t_notice', $data_t_notice);
            $this->db_samsat->insert('t_notice', $data_t_notice);

        } else {
            // If record exists, update it
            $this->db_conn->where('no_trn', $no_trn)->where('no_polisi', $no_polisi);
            $this->db_conn->update('t_notice', $data_t_notice);

            $this->db_samsat->where('no_trn', $no_trn)->where('no_polisi', $no_polisi);
            $this->db_samsat->update('t_notice', $data_t_notice);
        }
    }

    public function cek_status_pembayaran($no_polisi, $no_trn)
    {
        $this->db_conn->select('kd_status');
        $this->db_conn->from('t_trnkb');
        $this->db_conn->where('no_polisi', $no_polisi);
        $this->db_conn->where('no_trn', $no_trn);
        $this->db_conn->limit(1);
        return $this->db_conn->get()->row_array();
    }

    public function get_log_trnkb_lokal($no_polisi, $no_trn)
    {
        $this->db_conn->select('*');
        $this->db_conn->from('t_log_trnkb');
        $this->db_conn->where('no_polisi', $no_polisi);
        $this->db_conn->where('no_trn', $no_trn);
        $this->db_conn->order_by('jam_proses', 'DESC');
        $this->db_conn->limit(1);
        return $this->db_conn->get()->row_array();
    }

    public function get_log_trn_lokal($no_polisi, $no_trn)
    {
        $this->db_conn->select('*');
        $this->db_conn->from('t_log_trn');
        $this->db_conn->where('no_polisi', $no_polisi);
        $this->db_conn->where('no_trn', $no_trn);
        $this->db_conn->order_by('jam_proses', 'DESC');
        $this->db_conn->limit(1);
        return $this->db_conn->get()->row_array();
    }

    public function max_no_tera()
    {
        $tglskrng = date('Y-m-d');
        $this->db_conn->select_max('no_tera');
        $this->db_conn->where('tg_bayar', $tglskrng);
        return $this->db_conn->get('t_trnkb')->row_array();
    }

    public function get_t_tera($no_trn, $kd_notice)
    {
        $this->db_conn->where('no_trn', $no_trn);
        $this->db_conn->where('kd_notice', $kd_notice);
        $this->db_conn->limit(1);
        return $this->db_conn->get('t_tera');
    }

    public function get_t_pemutihan($no_trn)
    {
        $this->db_conn->where('no_trn', $no_trn);
        $this->db_conn->limit(1);
        return $this->db_conn->get('t_pemutihan');
    }

    public function get_log_trn($no_polisi, $no_trn, $kd_proses)
    {
        $this->db_conn->where('no_polisi', $no_polisi);
        $this->db_conn->where('no_trn', $no_trn);
        $this->db_conn->where('kd_proses', $kd_proses);
        $this->db_conn->limit(1);
        return $this->db_conn->get('t_log_trn');
    }
    public function get_t_notice($no_notice, $no_trn, $no_polisi)
    {
        $this->db_samsat->where('no_notice', $no_notice);
        $this->db_samsat->where('no_trn', $no_trn);
        $this->db_samsat->where('no_polisi', $no_polisi);
        $this->db_samsat->limit(1);
        return $this->db_samsat->get('t_notice');
    }
    public function get_t_notice_cetak_ulang($no_trn, $no_polisi)
    {
        $this->db_samsat->where('no_trn', $no_trn);
        $this->db_samsat->where('no_polisi', $no_polisi);
        $this->db_samsat->limit(1);
        return $this->db_samsat->get('t_notice');
    }

    public function get_log_trnkb($no_polisi, $no_trn, $kd_proses)
    {
        $this->db_conn->where('no_polisi', $no_polisi);
        $this->db_conn->where('no_trn', $no_trn);
        $this->db_conn->where('kd_proses', $kd_proses);
        $this->db_conn->limit(1);
        return $this->db_conn->get('t_log_trnkb');
    }

    public function max_crc()
    {
        $tglskrng = date('Y-m-d');
        $this->db_conn->select_max('crc');
        return $this->db_conn->get('t_post_qris')->row_array();
    }

    public function t_fungsikb()
    {
        $this->db_conn->select('*');
        $this->db_conn->from('t_fungsikb');
        $this->db_conn->order_by('kd_fungsi', 'ASC');
        return $this->db_conn->get()->result_array();
    }

    public function t_jeniskb()
    {
        $this->db_conn->select('*');
        $this->db_conn->from('t_jeniskb');
        $this->db_conn->order_by('kd_jenis_kb', 'ASC');
        return $this->db_conn->get()->result_array();
    }
    public function t_bbm()
    {
        $this->db_conn->select('*');
        $this->db_conn->from('t_bbm');
        $this->db_conn->order_by('kd_bbm', 'ASC');
        return $this->db_conn->get()->result_array();
    }
    public function t_plat()
    {
        $this->db_conn->select('*');
        $this->db_conn->from('t_plat');
        $this->db_conn->order_by('kd_plat', 'ASC');
        return $this->db_conn->get()->result_array();
    }

    public function getDataPenerimaanHarianByDate($tgl)
    {
        $kd_lokasi = $this->session->userdata('kd_lokasi');
        $q         = "SELECT
		t_trnkb.no_polisi,
		t_trnkb.no_noticepp,
		(
        bea_pkb_pok + bea_pkb_den + bea_pkb_tgk1 + bea_pkb_den1 +
        bea_pkb_tgk2 + bea_pkb_den2 + bea_pkb_tgk3 + bea_pkb_den3 +
        bea_pkb_tgk4 + bea_pkb_den4 + bea_pkb_tgk5 + bea_pkb_den5 +
        bea_denkas_pkb + bea_bbn1_pok + bea_bbn1_den + bea_bbn_tgk1 +
        bea_bbn_den1 + bea_denkas_bbn1 + bea_bbn2_pok + bea_bbn2_den +
        bea_bbn_tgk2 + bea_bbn_den2 + bea_denkas_bbn2 + bea_swdkllj_pok +
        bea_swdkllj_den + bea_swdkllj_tgk1 + bea_swdkllj_den1 +
        bea_swdkllj_tgk2 + bea_swdkllj_den2 + bea_swdkllj_tgk3 + bea_swdkllj_den3 +
        bea_swdkllj_tgk4 + bea_swdkllj_den4 + bea_denkas_swd
			) AS jumlah,
			t_trnkb.tg_awal_pkb,
			t_trnkb.tg_akhir_pkb,
			t_trnkb.kd_mohon,
			CASE
				WHEN t_post_qris.nama IS NOT NULL THEN 'Non Tunai (QRIS)'
				ELSE 'Tunai'
			END AS metode_bayar
		FROM
			t_trnkb
		LEFT JOIN
			t_post_qris ON t_trnkb.no_polisi = t_post_qris.nama AND t_post_qris.status_bayar = 'L'
		WHERE
			t_trnkb.tg_bayar = '$tgl'
			AND t_trnkb.kd_lokasi = '$kd_lokasi'
		ORDER BY
			t_trnkb.no_noticepp ASC;
		";

        return $this->db_conn->query($q)->result();
    }
    public function getDataPenerimaanHarianWithOpsen($tgl, $kd_wilayah = null)
    {
        $kd_lokasi = $this->session->userdata('kd_lokasi');
        $q         = "SELECT
	T.no_polisi,
	T.no_noticepp,
	T.tg_bayar,
	T.tg_awal_pkb,
	T.tg_akhir_pkb,
	T.kd_wilayah,
	T.kd_mohon,
	(T.bea_bbn1_pok + T.bea_bbn2_pok + T.bea_bbn_tgk1 + T.bea_bbn_tgk2) as bbn_pokok,
	(T.bea_bbn1_den + T.bea_bbn2_den + T.bea_bbn_den1 + T.bea_bbn_den2) as bbn_denda,
	(
		T.bea_pkb_pok  + T.bea_pkb_tgk1  + T.bea_pkb_tgk2  + T.bea_pkb_tgk3  + T.bea_pkb_tgk4  + T.bea_pkb_tgk5
	) AS pkb_pokok ,
	(
		T.bea_pkb_den +  T.bea_pkb_den1 + T.bea_pkb_den2 + T.bea_pkb_den3 + T.bea_pkb_den4  + T.bea_pkb_den5 + T.bea_denkas_pkb
	) AS pkb_denda ,

	(T.bea_swdkllj_pok + T.bea_swdkllj_tgk1 + T.bea_swdkllj_tgk2 + T.bea_swdkllj_tgk3 +  T.bea_swdkllj_tgk4
	) AS swd_pokok,
	(
		T.bea_swdkllj_den +  T.bea_swdkllj_den1 +  T.bea_swdkllj_den2 +  T.bea_swdkllj_den3 + T.bea_swdkllj_den4 + T.bea_denkas_swd
	) AS swd_denda,
	(
		C.opsen_bbn1_pok + C.opsen_bbn2_pok  + C.opsen_bbn_tgk1 + C.opsen_bbn_tgk2
	) AS opsen_bbn_pokok,
	(
		C.opsen_bbn1_den + C.opsen_bbn2_den +  C.opsen_bbn_den1 + C.opsen_bbn_den2
	) AS opsen_bbn_denda,
	(
		C.opsen_pkb_pok + C.opsen_pkb_tgk1 + C.opsen_pkb_tgk2 + C.opsen_pkb_tgk3 + C.opsen_pkb_tgk4 + C.opsen_pkb_tgk5
	) AS opsen_pkb_pokok,
	(
		C.opsen_pkb_den + C.opsen_pkb_den1 + C.opsen_pkb_den2 + C.opsen_pkb_den3 + C.opsen_pkb_den4 + C.opsen_pkb_den5
	) AS opsen_pkb_denda,
	CASE
		WHEN t_post_qris.nama IS NOT NULL THEN
		'Non Tunai (QRIS)' ELSE'Tunai'
	END AS metode_bayar
	FROM
		t_trnkb
		T JOIN cweb_t_opsen C ON T.no_trn = C.no_trn
		LEFT JOIN t_post_qris ON T.no_trn = t_post_qris.no_trn AND t_post_qris.status_bayar = 'L'
	WHERE
		T.tg_bayar = '$tgl'
		AND T.kd_lokasi = '$kd_lokasi'";
        if ($kd_wilayah != '0') {
            $q .= " AND T.kd_wilayah = '$kd_wilayah'";
        }

        // Complete the query
        $q .= " ORDER BY T.no_noticepp ASC;";

        return $this->db_conn->query($q)->result();
    }
    public function getDataPenerimaanHarianUsingQrisByDate($tgl, $kd_wilayah = null)
    {
        $kd_lokasi = $this->session->userdata('kd_lokasi');
        $q         = "SELECT
		T.no_polisi,
	T.no_noticepp,
	T.tg_bayar,
	T.tg_awal_pkb,
	T.tg_akhir_pkb,
	T.kd_wilayah,
	T.kd_mohon,
	(T.bea_bbn1_pok + T.bea_bbn2_pok + T.bea_bbn_tgk1 + T.bea_bbn_tgk2) as bbn_pokok,
	(T.bea_bbn1_den + T.bea_bbn2_den + T.bea_bbn_den1 + T.bea_bbn_den2) as bbn_denda,
	(
		T.bea_pkb_pok  + T.bea_pkb_tgk1  + T.bea_pkb_tgk2  + T.bea_pkb_tgk3  + T.bea_pkb_tgk4  + T.bea_pkb_tgk5
	) AS pkb_pokok ,
	(
		T.bea_pkb_den +  T.bea_pkb_den1 + T.bea_pkb_den2  + T.bea_pkb_den3 + T.bea_pkb_den4 +  T.bea_pkb_den5 + T.bea_denkas_pkb
	) AS pkb_denda ,

	(T.bea_swdkllj_pok + T.bea_swdkllj_tgk1 + T.bea_swdkllj_tgk2 + T.bea_swdkllj_tgk3 +  T.bea_swdkllj_tgk4
	) AS swd_pokok,
	(
		T.bea_swdkllj_den +  T.bea_swdkllj_den1 +  T.bea_swdkllj_den2 +  T.bea_swdkllj_den3 + T.bea_swdkllj_den4 + T.bea_denkas_swd
	) AS swd_denda,
	(
		C.opsen_bbn1_pok + C.opsen_bbn2_pok  + C.opsen_bbn_tgk1 + C.opsen_bbn_tgk2
	) AS opsen_bbn_pokok,
	(
		C.opsen_bbn1_den + C.opsen_bbn2_den +  C.opsen_bbn_den1 + C.opsen_bbn_den2
	) AS opsen_bbn_denda,
	(
		C.opsen_pkb_pok + C.opsen_pkb_tgk1 + C.opsen_pkb_tgk2 + C.opsen_pkb_tgk3 + C.opsen_pkb_tgk4 + C.opsen_pkb_tgk5
	) AS opsen_pkb_pokok,
	(
		C.opsen_pkb_den + C.opsen_pkb_den1 + C.opsen_pkb_den2 + C.opsen_pkb_den3 + C.opsen_pkb_den4 + C.opsen_pkb_den5
	) AS opsen_pkb_denda,
	CASE
		WHEN t_post_qris.nama IS NOT NULL THEN
		'Non Tunai (QRIS)' ELSE'Tunai'
	END AS metode_bayar
	FROM
	t_trnkb
	T JOIN cweb_t_opsen C ON T.no_trn = C.no_trn
	LEFT JOIN t_post_qris ON T.no_polisi = t_post_qris.nama AND t_post_qris.status_bayar = 'L'
	WHERE
		T.tg_bayar = '$tgl'
		AND T.kd_lokasi = '$kd_lokasi'
		AND t_post_qris.nama IS NOT NULL";

        if ($kd_wilayah != '0') {
            $q .= " AND T.kd_wilayah = '$kd_wilayah'";
        }

        // Complete the query
        $q .= " ORDER BY T.no_noticepp ASC;";
        return $this->db_conn->query($q)->result();
    }
    public function getDataPenerimaanHarianUsingTunaiByDate($tgl, $kd_wilayah = null)
    {
        $kd_lokasi = $this->session->userdata('kd_lokasi');
        $q         = "SELECT
		T.no_polisi,
	T.no_noticepp,
	T.tg_bayar,
	T.tg_awal_pkb,
	T.tg_akhir_pkb,
	T.kd_wilayah,
	T.kd_mohon,
	(T.bea_bbn1_pok + T.bea_bbn2_pok + T.bea_bbn_tgk1 + T.bea_bbn_tgk2) as bbn_pokok,
	(T.bea_bbn1_den + T.bea_bbn2_den + T.bea_bbn_den1 + T.bea_bbn_den2) as bbn_denda,
	(
		T.bea_pkb_pok  + T.bea_pkb_tgk1  + T.bea_pkb_tgk2  + T.bea_pkb_tgk3  + T.bea_pkb_tgk4  + T.bea_pkb_tgk5
	) AS pkb_pokok ,
	(
		T.bea_pkb_den +  T.bea_pkb_den1 + T.bea_pkb_den2 + T.bea_pkb_den3 + T.bea_pkb_den4  + T.bea_pkb_den5 + T.bea_denkas_pkb
	) AS pkb_denda ,

	(T.bea_swdkllj_pok + T.bea_swdkllj_tgk1 + T.bea_swdkllj_tgk2 + T.bea_swdkllj_tgk3 +  T.bea_swdkllj_tgk4
	) AS swd_pokok,
	(
		T.bea_swdkllj_den +  T.bea_swdkllj_den1 +  T.bea_swdkllj_den2 +  T.bea_swdkllj_den3 + T.bea_swdkllj_den4 + T.bea_denkas_swd
	) AS swd_denda,
	(
		C.opsen_bbn1_pok + C.opsen_bbn2_pok  + C.opsen_bbn_tgk1 + C.opsen_bbn_tgk2
	) AS opsen_bbn_pokok,
	(
		C.opsen_bbn1_den + C.opsen_bbn2_den +  C.opsen_bbn_den1 + C.opsen_bbn_den2
	) AS opsen_bbn_denda,
	(
		C.opsen_pkb_pok + C.opsen_pkb_tgk1 + C.opsen_pkb_tgk2 + C.opsen_pkb_tgk3 + C.opsen_pkb_tgk4 + C.opsen_pkb_tgk5
	) AS opsen_pkb_pokok,
	(
		C.opsen_pkb_den + C.opsen_pkb_den1 + C.opsen_pkb_den2 + C.opsen_pkb_den3 + C.opsen_pkb_den4 + C.opsen_pkb_den5
	) AS opsen_pkb_denda,
	CASE
		WHEN t_post_qris.nama IS NOT NULL THEN
		'Non Tunai (QRIS)' ELSE'Tunai'
	END AS metode_bayar
	FROM
		t_trnkb
		T JOIN cweb_t_opsen C ON T.no_trn = C.no_trn
		LEFT JOIN t_post_qris ON T.no_polisi = t_post_qris.nama AND t_post_qris.status_bayar = 'L'
		WHERE
			T.tg_bayar = '$tgl'
			AND T.kd_lokasi = '$kd_lokasi'
			AND t_post_qris.nama IS NULL";

        if ($kd_wilayah != '0') {
            $q .= " AND T.kd_wilayah = '$kd_wilayah'";
        }

        // Complete the query
        $q .= " ORDER BY T.no_noticepp ASC;";

        return $this->db_conn->query($q)->result();
    }

    public function getDataPenerimaanOpsenHarian($tgl)
    {
        $kd_lokasi = $this->session->userdata('kd_lokasi');

        $q = "SELECT
			t_wilayah.kd_wilayah,
			t_wilayah.nm_wilayah,
			COALESCE(SUM(
				C.opsen_bbn1_pok + C.opsen_bbn2_pok + C.opsen_bbn_tgk1 + C.opsen_bbn_tgk2
			), 0) AS opsen_bbn_pokok,
			COALESCE(SUM(
				C.opsen_bbn1_den + C.opsen_bbn2_den + C.opsen_bbn_den1 + C.opsen_bbn_den2
			), 0) AS opsen_bbn_denda,
			COALESCE(SUM(
				C.opsen_pkb_pok + C.opsen_pkb_tgk1 + C.opsen_pkb_tgk2 + C.opsen_pkb_tgk3 + C.opsen_pkb_tgk4 + C.opsen_pkb_tgk5
			), 0) AS opsen_pkb_pokok,
			COALESCE(SUM(
				C.opsen_pkb_den + C.opsen_pkb_den1 + C.opsen_pkb_den2 + C.opsen_pkb_den3 + C.opsen_pkb_den4 + C.opsen_pkb_den5
			), 0) AS opsen_pkb_denda
			FROM
			t_wilayah
			LEFT JOIN t_trnkb T ON T.kd_wilayah = t_wilayah.kd_wilayah
				AND T.tg_bayar = '$tgl'
				AND T.kd_lokasi = '$kd_lokasi'
			LEFT JOIN cweb_t_opsen C ON T.no_trn = C.no_trn
			GROUP BY
			t_wilayah.kd_wilayah, t_wilayah.nm_wilayah;";
        return $this->db_conn->query($q)->result();
    }

    public function getDataRekapitulasiHarian($tgl)
    {
        $kd_lokasi = $this->session->userdata('kd_lokasi');

        $q = "SELECT SUM( pkb_pok ) AS pkb_pok,
                SUM( wp_pkb_pok ) AS wp_pkb_pok,
                SUM( pkb_den ) AS pkb_den,
                SUM( wp_pkb_den ) AS wp_pkb_den,
                SUM( tgk_pkb_pok ) AS tgk_pkb_pok,
                SUM( wp_tgk_pkb_pok ) AS wp_tgk_pkb_pok,
                SUM( tgk_pkb_den ) AS tgk_pkb_den,
                SUM( bbn1_pok ) AS bbn1_pok,
                SUM( wp_bbn1_pok ) AS wp_bbn1_pok,
                SUM( bbn1_den ) AS bbn1_den,
                SUM( wp_bbn1_den ) AS wp_bbn1_den,
                SUM( tgk_bbn1_pok ) AS tgk_bbn1_pok,
                SUM( wp_tgk_bbn1_pok ) AS wp_tgk_bbn1_pok,
                SUM( tgk_bbn1_den ) AS tgk_bbn1_den,
                SUM( bbn2_pok ) AS bbn2_pok,
                SUM( wp_bbn2_pok ) AS wp_bbn2_pok,
                SUM( bbn2_den ) AS bbn2_den,
                SUM( wp_bbn2_den ) AS wp_bbn2_den,
                SUM( tgk_bbn2_pok ) AS tgk_bbn2_pok,
                SUM( wp_tgk_bbn2_pok ) AS wp_tgk_bbn2_pok,
                SUM( tgk_bbn2_den ) AS tgk_bbn2_den,
                SUM( swd_pok ) AS swd_pok,
                SUM( wp_swd_pok ) AS wp_swd_pok,
                SUM( swd_den ) AS swd_den,
                SUM( wp_swd_den ) AS wp_swd_den,
                SUM( tgk_swd_pok ) AS tgk_swd_pok,
                SUM( wp_tgk_swd_pok ) AS wp_tgk_swd_pok,
                SUM( tgk_swd_den ) AS tgk_swd_den,
                SUM( adm_stnk ) AS adm_stnk,
                SUM( wp_adm_stnk ) AS wp_adm_stnk,
                SUM( plat_nomor ) AS plat_nomor,
                SUM( wp_plat_nomor ) AS wp_plat_nomor,
                SUM( leges_pkb ) AS leges_pkb,
                SUM( wp_leges_pkb ) AS wp_leges_pkb,
                SUM( leges_bbn ) AS leges_bbn,
                SUM( wp_leges_bbn ) AS wp_leges_bbn,
                SUM( leges_frm ) AS leges_frm,
                SUM( wp_leges_frm ) AS wp_leges_frm,
                SUM( leges_fis ) AS leges_fis,
                SUM( wp_leges_fis ) AS wp_leges_fis,
                SUM( leges_fad ) AS leges_fad,
                SUM( wp_leges_fad ) AS wp_leges_fad,
                SUM( penning ) AS penning,
                SUM( wp_penning ) AS wp_penning,
	        SUM( jml_wp ) AS jml_wp FROM t_rkppnr WHERE kd_lokasi  = '$kd_lokasi' AND EXTRACT(YEAR FROM tg_bayar) = 2024";

        return $this->db_conn->query($q)->row_array();
    }
    public function getNamaLokasi($kd_lokasi)
    {
        $q = "
		SELECT
		*
		FROM
			t_nm_lokasi
		WHERE
			kd_lokasi = '$kd_lokasi'
		";

        return $this->db_samsat->query($q)->row();
    }

    public function getDataLokasi($kd_lokasi)
    {
        $q = "
		SELECT
		*
		FROM
			t_lokasi
		WHERE
			kd_lokasi = '$kd_lokasi'
		";

        return $this->db_conn->query($q)->row();
    }

    public function data_t_rkppnr($date, $kd_lokasi)
    {

        $q = "
			SELECT kd_jenis_kb, tg_bayar,kd_lokasi, sum(bea_pkb_pok) pkb_pok, count(bea_pkb_pok) as wp_pkb_pok,
				sum(bea_pkb_den + bea_denkas_pkb) pkb_den, count(CASE WHEN bea_pkb_den != '0' OR bea_denkas_pkb != '0' THEN 1 END) as wp_pkb_den,
				sum(bea_pkb_tgk1 + bea_pkb_tgk2 + bea_pkb_tgk3 + bea_pkb_tgk4 + bea_pkb_tgk5) as tgk_pkb_pok, count(CASE WHEN bea_pkb_tgk1 != '0' OR bea_pkb_tgk2 != '0' OR bea_pkb_tgk3 != '0' OR bea_pkb_tgk4 != '0' OR bea_pkb_tgk5 != '0' THEN 1 END) as wp_tgk_pkb_pok,
				sum(bea_pkb_den1 + bea_pkb_den2 + bea_pkb_den3 + bea_pkb_den4 + bea_pkb_den5) as tgk_pkb_den,
				sum(bea_bbn1_pok) as bbn1_pok, count(CASE WHEN bea_bbn1_pok != '0' THEN 1 END) as wp_bbn1_pok,
				sum(bea_bbn1_den + bea_denkas_bbn1) as bbn1_den, count(CASE WHEN bea_bbn1_den != '0' OR bea_denkas_bbn1 != '0' THEN 1 END) as wp_bbn1_den,
				sum(bea_bbn_tgk1) as tgk_bbn1_pok, count(CASE WHEN bea_bbn_tgk1 != '0' THEN 1 END) as wp_tgk_bbn1_pok,
				sum(bea_bbn_den1) as tgk_bbn1_den,
				sum(bea_bbn2_pok) bbn2_pok, count(CASE WHEN bea_bbn2_pok != '0' THEN 1 END) as wp_bbn2_pok,
				sum(bea_bbn2_den + bea_denkas_bbn2) as bbn2_den, count(CASE WHEN bea_bbn2_den != '0' OR bea_denkas_bbn2 != '0' THEN 1 END) as wp_bbn2_den,
				sum(bea_bbn_tgk2) as tgk_bbn2_pok, count(CASE WHEN bea_bbn_tgk2 != '0' THEN 1 END) as wp_tgk_bbn2_pok,
				sum(bea_bbn_den2) as tgk_bbn2_den ,
				sum(bea_swdkllj_pok) as swd_pok, count(CASE WHEN bea_swdkllj_pok != '0' THEN 1 END) as wp_swd_pok,
				sum(bea_swdkllj_den + bea_denkas_swd) as swd_den, count(CASE WHEN bea_swdkllj_den != '0' OR bea_denkas_swd != '0' THEN 1 END) as wp_swd_den,
				sum(bea_swdkllj_tgk1 + bea_swdkllj_tgk2 + bea_swdkllj_tgk3 + bea_swdkllj_tgk4) as tgk_swd_pok, count(CASE WHEN bea_swdkllj_tgk1 != '0' OR bea_swdkllj_tgk2 != '0' OR bea_swdkllj_tgk3 != '0' OR bea_swdkllj_tgk4 != '0' THEN 1 END) as wp_tgk_swd_pok,
				sum(bea_swdkllj_den1 + bea_swdkllj_den2 + bea_swdkllj_den3 + bea_swdkllj_den4) as tgk_swd_den,
				sum(bea_adm_stnk) as adm_stnk, count(CASE WHEN bea_adm_stnk != '0' THEN 1 END) as wp_adm_stnk,
				sum(bea_plat_nomor) as plat_nomor, count(CASE WHEN bea_plat_nomor != '0' THEN 1 END) as wp_plat_nomor,
				sum(bea_leges_pkb) as leges_pkb, count(CASE WHEN bea_leges_pkb != '0' THEN 1 END) as wp_leges_pkb,
				sum(bea_leges_bbn) as leges_bbn, count(CASE WHEN bea_leges_bbn != '0' THEN 1 END) as wp_leges_bbn,
				sum(bea_leges_frm) as leges_frm, count(CASE WHEN bea_leges_frm != '0' THEN 1 END) as wp_leges_frm,
				sum(bea_leges_fis) as leges_fis, count(CASE WHEN bea_leges_fis != '0' THEN 1 END) as wp_leges_fis,
				sum(bea_leges_fad) as leges_fad, count(CASE WHEN bea_leges_fad != '0' THEN 1 END) as wp_leges_fad,
				sum(bea_penning) as penning, count(CASE WHEN bea_penning != '0' THEN 1 END) as wp_penning,
				count(bea_pkb_pok) as jml_wp
			FROM t_trnkb WHERE tg_bayar='$date' AND kd_lokasi = '$kd_lokasi' and kd_status >= '4 ' and kd_kasir != 'X'
			GROUP BY kd_jenis_kb,tg_bayar,kd_lokasi ORDER BY kd_jenis_kb ASC;
			";
        return $this->db_conn->query($q)->result_array();
    }

    public function getDataRekapWithOpsen($date, $kd_lokasi)
    {
        $q = "SELECT
					SUM ( T.bea_pkb_pok + T.bea_pkb_tgk1 + T.bea_pkb_tgk2 + T.bea_pkb_tgk3 + T.bea_pkb_tgk4 + T.bea_pkb_tgk5 ) pkb_pok,
					COUNT ( CASE WHEN  T.bea_pkb_pok != '0' OR T.bea_pkb_tgk1 != '0' OR T.bea_pkb_tgk2 != '0' OR T.bea_pkb_tgk3 != '0' OR T.bea_pkb_tgk4 != '0' OR T.bea_pkb_tgk5 != '0' THEN 1 END  ) AS wp_pkb_pok,

					SUM ( T.bea_pkb_den + T.bea_denkas_pkb + T.bea_pkb_den1 + T.bea_pkb_den2 + T.bea_pkb_den3 + T.bea_pkb_den4 + T.bea_pkb_den5 ) pkb_den,
					COUNT ( CASE WHEN T.bea_pkb_den != '0' OR T.bea_denkas_pkb != '0' THEN 1 END ) AS wp_pkb_den,


					SUM ( T.bea_swdkllj_pok +  T.bea_swdkllj_tgk1 + T.bea_swdkllj_tgk2 + T.bea_swdkllj_tgk3 + T.bea_swdkllj_tgk4  ) AS swd_pok,
					COUNT ( CASE WHEN T.bea_swdkllj_pok != '0' THEN 1 END ) AS wp_swd_pok,

					SUM ( T.bea_swdkllj_den + T.bea_denkas_swd + T.bea_swdkllj_den1 + T.bea_swdkllj_den2 + T.bea_swdkllj_den3 + T.bea_swdkllj_den4  ) AS swd_den,
					COUNT ( CASE WHEN T.bea_swdkllj_den != '0' OR T.bea_denkas_swd != '0' THEN 1 END ) AS wp_swd_den,

					SUM ( bea_adm_stnk ) AS adm_stnk,
					COUNT ( CASE WHEN bea_adm_stnk != '0' THEN 1 END ) AS wp_adm_stnk,

					SUM ( T.bea_plat_nomor ) AS plat_nomor,
					COUNT ( CASE WHEN T.bea_plat_nomor != '0' THEN 1 END ) AS wp_plat_nomor,

					SUM ( T.bea_leges_pkb ) AS leges_pkb,
					COUNT ( CASE WHEN T.bea_leges_pkb != '0' THEN 1 END ) AS wp_leges_pkb,

					SUM ( T.bea_leges_bbn ) AS leges_bbn,
					COUNT ( CASE WHEN T.bea_leges_bbn != '0' THEN 1 END ) AS wp_leges_bbn,

					SUM ( T.bea_leges_frm ) AS leges_frm,
					COUNT ( CASE WHEN T.bea_leges_frm != '0' THEN 1 END ) AS wp_leges_frm,

					SUM ( T.bea_leges_fis ) AS leges_fis,
					COUNT ( CASE WHEN T.bea_leges_fis != '0' THEN 1 END ) AS wp_leges_fis,

					SUM ( T.bea_leges_fad ) AS leges_fad,
					COUNT ( CASE WHEN T.bea_leges_fad != '0' THEN 1 END ) AS wp_leges_fad,

					SUM ( T.bea_penning ) AS penning,
					COUNT ( CASE WHEN T.bea_penning != '0' THEN 1 END ) AS wp_penning,

					SUM ( C.opsen_pkb_pok ) opsen_pkb_pok,
					COUNT ( C.opsen_pkb_pok ) AS wp_opsen_pkb_pok,

					SUM ( C.opsen_pkb_den) opsen_pkb_den,
					COUNT ( CASE WHEN C.opsen_pkb_den != '0' THEN 1 END ) AS wp_opsen_pkb_den,

					SUM ( C.opsen_pkb_tgk1 + C.opsen_pkb_tgk2 + C.opsen_pkb_tgk3 + C.opsen_pkb_tgk4 + C.opsen_pkb_tgk5 ) AS tgk_opsen_pkb_pok,
					COUNT ( CASE WHEN C.opsen_pkb_tgk1 != '0' OR C.opsen_pkb_tgk2 != '0' OR C.opsen_pkb_tgk3 != '0' OR C.opsen_pkb_tgk4 != '0' OR C.opsen_pkb_tgk5 != '0' THEN 1 END ) AS wp_tgk_opsen_pkb_pok,

					SUM ( C.opsen_pkb_den1 + C.opsen_pkb_den2 + C.opsen_pkb_den3 + C.opsen_pkb_den4 + C.opsen_pkb_den5 ) AS tgk_opsen_pkb_den,
					COUNT ( CASE WHEN C.opsen_pkb_den1 != '0' OR C.opsen_pkb_den2 != '0' OR C.opsen_pkb_den3 != '0' OR C.opsen_pkb_den4 != '0' OR C.opsen_pkb_den5 != '0' THEN 1 END ) AS wp_tgk_opsen_pkb_den,

					SUM ( C.opsen_bbn1_pok + C.opsen_bbn2_pok ) opsen_bbn_pok,
					COUNT ( CASE WHEN C.opsen_bbn1_pok != '0' OR C.opsen_bbn2_pok != '0' THEN 1 END ) AS wp_opsen_bbn_pok,

					SUM ( C.opsen_bbn1_den + C.opsen_bbn2_den ) opsen_bbn_den,
					COUNT ( CASE WHEN C.opsen_bbn1_den != '0' OR C.opsen_bbn2_den != '0' THEN 1 END) AS wp_opsen_bbn_den,

					SUM ( C.opsen_bbn_tgk1 + C.opsen_bbn_tgk2) AS tgk_opsen_bbn_pok,
					COUNT ( CASE WHEN C.opsen_bbn_tgk1 != '0' OR C.opsen_bbn_tgk2 != '0' THEN 1 END ) AS wp_tgk_opsen_bbn_pok,

					SUM ( C.opsen_bbn_den1 + C.opsen_bbn_den2 ) AS tgk_opsen_bbn_den,
					COUNT ( CASE WHEN C.opsen_bbn_den1 != '0' OR C.opsen_bbn_den2 != '0'THEN 1 END ) AS wp_tgk_opsen_bbn_den,

					COUNT ( T.bea_pkb_pok ) AS jml_wp

					FROM
						t_trnkb
					T JOIN cweb_t_opsen C ON T.no_trn = C.no_trn
					WHERE
						T.tg_bayar = '$date'
						AND T.kd_lokasi = '$kd_lokasi'
						AND T.kd_status >= '4 '
						AND T.kd_kasir != 'X'
					";
        return $this->db_conn->query($q)->row_array();
    }

    public function update_and_select_data_t_trnkb($date, $kd_lokasi)
    {
        // Start a transaction
        $this->db_conn->trans_start();

        // Select data from t_trnkb
        $select_query = "
        SELECT * FROM t_trnkb
        WHERE tg_bayar = ? AND kd_lokasi = ? AND kd_status >= '4 ' AND kd_kasir != 'X'
    	";
        $select_result = $this->db_conn->query($select_query, [$date, $kd_lokasi])->result_array();

        // Update kd_status to '9'
        $update_query = "
        UPDATE t_trnkb
        SET kd_status = '9 '
        WHERE tg_bayar = ? AND kd_lokasi = ? AND kd_status >= '4 ' AND kd_kasir != 'X'
    	";
        $this->db_conn->query($update_query, [$date, $kd_lokasi]);

        // Complete the transaction
        $this->db_conn->trans_complete();

        // Check if the transaction was successful
        if ($this->db_conn->trans_status() === false) {
            // Transaction failed, rollback changes
            $this->db_conn->trans_rollback();
            return false; // Or handle the error accordingly
        } else {
            // Transaction successful, commit changes
            $this->db_conn->trans_commit();
            return $select_result; // Return the selected data
        }
    }

    public function select_data_t_trnkb($date, $kd_lokasi)
    {
        // Select data
        $select_query = "
        SELECT * FROM t_trnkb
        WHERE tg_bayar = ? AND kd_lokasi = ? AND kd_status >= '4 ' AND kd_kasir != 'X'
    	";
        $select_result = $this->db_conn->query($select_query, [$date, $kd_lokasi])->result_array();

        return $select_result;
    }

    public function insert_t_rkppnr($data)
    {
        $this->db_conn->trans_start();

        $this->db_conn->insert('t_rkppnr', $data);

        $this->db_conn->trans_complete();
        if ($this->db_conn->trans_status() === false) {
            // Transaction failed, rollback changes
            $this->db_conn->trans_rollback();
            return false; // Or handle the error accordingly
        } else {
            // Transaction successful, commit changes
            $this->db_conn->trans_commit();
            return true; // Return the selected data
        }

    }

    public function insert_t_trnkb_induk($data)
    {
        $this->db_samsat->trans_start();

        $this->db_samsat->insert('t_trnkb', $data);

        $this->db_samsat->trans_complete();

        if ($this->db_samsat->trans_status() === false) {
            // Transaction failed, rollback changes
            $this->db_samsat->trans_rollback();
            return false; // Or handle the error accordingly
        } else {
            // Transaction successful, commit changes
            $this->db_samsat->trans_commit();
            return true; // Return the selected data
        }

    }

    public function insert_t_opsen_induk($data)
    {
        $this->db_samsat->trans_start();

        $this->db_samsat->insert('cweb_t_opsen', $data);

        $this->db_samsat->trans_complete();

        if ($this->db_samsat->trans_status() === false) {
            // Transaction failed, rollback changes
            $this->db_samsat->trans_rollback();
            return false; // Or handle the error accordingly
        } else {
            // Transaction successful, commit changes
            $this->db_samsat->trans_commit();
            return true; // Return the selected data
        }

    }

    public function cek_t_rkppnr($date, $kd_lokasi)
    {
        $sql   = "SELECT * FROM t_rkppnr WHERE tg_bayar = ? AND kd_lokasi = ?";
        $query = $this->db_conn->query($sql, [$date, $kd_lokasi]);

        return $query->num_rows();
    }

    public function cek_t_trnkb_induk_today($date, $kd_lokasi)
    {
        $sql   = "SELECT * FROM t_trnkb WHERE tg_bayar = ? AND kd_lokasi = ? AND kd_status = '9 '";
        $query = $this->db_samsat->query($sql, [$date, $kd_lokasi]);

        return $query->num_rows();
    }

}
