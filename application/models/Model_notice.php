<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Model_notice extends CI_Model
{

    protected $db_conn;

    public function __construct()
    {
        parent::__construct();
        date_default_timezone_set('Asia/Jakarta');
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

    public function get_no_notice_terakhir($user_id, $kd_lokasi)
    {
        $this->db_samsat->select('no_notice');
        $this->db_samsat->from('t_notice');
        $this->db_samsat->where('user_id', $user_id);
        $this->db_samsat->where('kd_lokasi', $kd_lokasi);
        $this->db_samsat->order_by('tg_cetak', 'DESC');
        $this->db_samsat->order_by('no_notice', 'DESC');
        $this->db_samsat->limit(1);
        $query = $this->db_samsat->get();
        $result = $query->row_array();
        return $result;
    }

    public function update_trnkb($no_polisi, $no_trn, $data)
    {
        $this->db_conn->where('no_polisi', $no_polisi);
        $this->db_conn->where('no_trn', $no_trn);
        $this->db_conn->update('t_trnkb', $data);
    }

    public function insert_t_notice($data)
    {
        $this->db_conn->insert('t_notice', $data);
    }

}
