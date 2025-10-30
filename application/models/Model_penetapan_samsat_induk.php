<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Model_penetapan_samsat_induk extends CI_Model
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
    public function get_data_trnkb($year, $no_polisi)
    {
        return $this->db_samsat->query("SELECT * FROM t_trnkb where to_char(tg_daftar, 'YYYY-MM-DD') like '%$year%' and no_polisi = '$no_polisi'");
    }
    public function tambah_data_trnkb_pembayaran($create_trn)
    {
        $this->db_samsat->insert('t_trnkb', $create_trn);
    }

    public function tambah_data_t_log_trn($data)
    {
        $this->db_samsat->insert('t_log_trn', $data);
    }
    public function tambah_data_t_log_trnkb($data)
    {
        $this->db_samsat->insert('t_log_trnkb', $data);
    }

    public function tambah_data_t_pnbp($data)
    {
        $this->db_samsat->insert('t_pnbp', $data);
    }

    public function tambah_data_t_stat_nopol($data)
    {
        $this->db_samsat->where('no_polisi', $data['no_polisi']);
        $query = $this->db_samsat->get('t_stat_nopol');
        if ($query->num_rows() > 0) {
            $update_data = [
                'nopol_baru' => $data['nopol_baru'],
                'no_trn' => $data['no_trn'],
                'tg_daftar' => $data['tg_daftar'],
                'kd_status' => $data['kd_status'],
            ];
            $this->db_samsat->where('no_polisi', $data['no_polisi']);
            $this->db_samsat->update('t_stat_nopol', $update_data);
        } else {
            $this->db_samsat->insert('t_stat_nopol', $data);
        }

    }

    public function update_data_t_pnbp($data)
    {
        $this->db_samsat->where('no_polisi', $data['no_polisi']);
        $this->db_samsat->where('no_trn', $data['no_trn']);
        $this->db_samsat->insert('t_pnbp', $data);
    }

    public function t_user($user_id, $password)
    {
        return $this->db_samsat->where('user_id', $user_id)
            ->where('password', $password)
            ->get('t_user');
    }
    public function t_gtw_daftar($no_polisi)
    {
        return $this->db_samsat->select('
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
    public function t_mstkb($no_polisi)
    {
        return $this->db_samsat->select('t_mstkb.*, t_kec.nm_kec')
            ->from('t_mstkb')
            ->join('t_kec', 't_mstkb.kd_wilayah = t_kec.kd_wilayah AND t_mstkb.kd_kec = t_kec.kd_kec')
            ->where('t_mstkb.no_polisi', $no_polisi)
            ->get();
    }
    public function t_progresif($no_polisi)
    {
        return $this->db_samsat->where('no_polisi', $no_polisi)
            ->get('t_progresif');
    }
    public function t_no_hp($no_polisi)
    {
        return $this->db_samsat->where('no_polisi', $no_polisi)
            ->get('t_no_hp');
    }
    public function t_gtw_datakb($no_polisi)
    {
        return $this->db_samsat->where('no_polisi', $no_polisi)
            ->get('t_gtw_datakb');
    }
    public function t_kel($kd_kel)
    {
        return $this->db_samsat->where('kd_kel', $kd_kel)
            ->get('t_kel');
    }
    public function t_kec($kd_kec, $kd_wilayah)
    {
        return $this->db_samsat->where('kd_kec', $kd_kec)
            ->where('kd_wilayah', $kd_wilayah)
            ->get('t_kec');
    }
    public function t_kec_by_kd_wilayah($kd_wilayah)
    {
        return $this->db_samsat->where('kd_wilayah', $kd_wilayah)
            ->get('t_kec');
    }
    public function t_data_wilayah()
    {
        return $this->db_samsat->select('*')
            ->from('t_wilayah')
            ->order_by('kd_wilayah', 'ASC')
            ->get();
    }
    public function t_wilayah($kd_wilayah)
    {
        return $this->db_samsat->where('kd_wilayah', $kd_wilayah)
            ->get('t_wilayah');
    }
    public function t_merekkb($kd_merek_kb)
    {
        return $this->db_samsat->where('kd_merek_kb', $kd_merek_kb)
            ->get('t_merekkb');
    }
    public function get_merekkb($nm_jenis_kb, $nm_merek_kb, $nm_model_kb)
    {
        return $this->db_samsat->select('*')
            ->from('t_merekkb')
            ->where('nm_jenis_kb', $nm_jenis_kb)
            ->where('nm_merek_kb', $nm_merek_kb)
            ->where('nm_model_kb', $nm_model_kb)
            ->get();
    }
    public function get_data_merekkb($nm_merek_kb, $nm_model_kb)
    {
        return $this->db_samsat->select('*')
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
        return $this->db_samsat->where('kd_trf_swd', $kd_trf_swdkllj)
            ->get('t_trf_swd');
    }
    public function t_trf_swd_by_bulan_terlambat($kd_trf_swdkllj, $kolom_selected)
    {
        return $this->db_samsat->select($kolom_selected)
            ->from('t_trf_swd')
            ->where('kd_trf_swd', $kd_trf_swdkllj)
            ->get();
    }
    public function t_plat($kd_plat = null)
    {
        if ($kd_plat) {
            return $this->db_samsat->where('kd_plat', $kd_plat)
                ->get('t_plat');
        } else {
            return $this->db_samsat->get('t_plat');
        }
    }
    public function t_bbm($kd_bbm = null)
    {
        if ($kd_bbm) {
            return $this->db_samsat->where('kd_bbm', $kd_bbm)
                ->get('t_bbm');
        } else {
            return $this->db_samsat->get('t_bbm');
        }
    }

    public function t_fungsikb($kd_fungsi = null)
    {
        if ($kd_fungsi) {
            return $this->db_samsat->where('kd_fungsi', $kd_fungsi)
                ->get('t_fungsikb');
        } else {
            return $this->db_samsat->get('t_fungsikb');
        }
    }
    public function t_jen_milik($kd_jen_milik)
    {
        return $this->db_samsat->where('kd_jen_milik', $kd_jen_milik)
            ->get('t_jen_milik');
    }
    public function t_jeniskb($kd_jenis_kb = null)
    {
        if ($kd_jenis_kb) {
            return $this->db_samsat->where('kd_jenis_kb', $kd_jenis_kb)
                ->get('t_jeniskb');
        } else {
            return $this->db_samsat->get('t_jeniskb');
        }
    }
    public function t_mohon($kd_mohon = null)
    {
        if ($kd_mohon) {
            return $this->db_samsat->where('kd_mohon', $kd_mohon)
                ->get('t_mohon');
        } else {
            return $this->db_samsat->get('t_mohon');
        }
    }
    public function t_blockir($no_polisi)
    {
        return $this->db_samsat->where('no_polisi', $no_polisi)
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
            //$this->db_samsat->insert('t_log_rk', $data);
        }
    }
    public function cek_jumlah_prog($nm_pemilik, $al_pemilik)
    {
        return $this->db_samsat->query("SELECT no_polisi,no_ktp,nm_pemilik,al_pemilik,tg_faktur FROM t_mstkb WHERE nm_pemilik like '%$nm_pemilik%' AND al_pemilik like '%$al_pemilik%' ORDER BY nm_pemilik ASC, al_pemilik ASC, tg_faktur ASC");
    }

    public function t_rumus($kd_rumus = null)
    {
        if ($kd_rumus) {
            return $this->db_samsat->where('kd_rumus', $kd_rumus)
                ->get('t_rumus');
        } else {
            return $this->db_samsat->get('t_rumus');
        }
    }
    public function t_rumus_pkb($kd_rumus = null)
    {
        if ($kd_rumus) {
            return $this->db_samsat->where('kd_rumus', $kd_rumus)
                ->get('t_rumus_pkb');
        } else {
            return $this->db_samsat->get('t_rumus_pkb');
        }
    }
    public function simpanrumus($data)
    {
        return $this->db_samsat->insert('t_rumus', $data);
    }
    public function simpanrumus_pkb($data)
    {
        return $this->db_samsat->insert('t_rumus_pkb', $data);
    }
    public function editrumus_pkb($data, $kd_rumus)
    {
        return $this->db_samsat->where('kd_rumus', $kd_rumus)
            ->update('t_rumus_pkb', $data);
    }
    public function editrumus_bbn($data, $kd_rumus)
    {
        return $this->db_samsat->where('kd_rumus', $kd_rumus)
            ->update('t_rumus', $data);
    }
    public function t_izin_ang($no_polisi)
    {
        return $this->db_samsat->where('no_polisi', $no_polisi)
            ->get('t_izin_ang');
    }
    public function hitungbbnkb($kd_fungsi, $busaha, $iusaha, $kd_jenis_kb, $kd_plat, $kd_mohon)
    {
        // echo 'kd_fungsi : ';
        // echo $kd_fungsi;
        // echo '<br>';
        // echo 'busaha : ';
        // echo $busaha;
        // echo '<br>';
        // echo 'iusaha : ';
        // echo $iusaha;
        // echo '<br>';
        // echo 'kd_jenis_kb : ';
        // echo $kd_jenis_kb;
        // echo '<br>';
        // echo 'kd_plat : ';
        // echo $kd_plat;
        // echo '<br>';
        // echo 'kd_mohon : ';
        // echo $kd_mohon;
        // echo '<br>';
        // exit;

        return $this->db_samsat->select('*')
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
        return $this->db_samsat->select('*')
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
        return $this->db_samsat->where('kd_merek_kb', $kd_merek_kb)
            ->where('thn', $th_buatan)
            ->get('t_trf_nj');
    }

    public function fetch_data($query)
    {
        $q = str_replace("%20", " ", $query);
        $qw = strtoupper($q);
        //$this->db_samsat->distinct();
        //$this->db_samsat->select('nm_pemilik');
        //$this->db_samsat->from('t_mstkb');
        //$this->db_samsat->like('nm_pemilik', $q);
        //$this->db_samsat->where('kd_fungsi !=', '01');
        //$this->db_samsat->where('kd_jen_milik', '1');
        //$this->db_samsat->where('kd_jen_milik', '2');
        //return $this->db_samsat->get()->result_array();
        $query = $this->db_samsat->query("SELECT DISTINCT TRIM(nm_merek_kb) AS nm_merek_kb FROM t_merekkb WHERE nm_merek_kb like '%$qw%'");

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
        //$this->db_samsat->distinct();
        //$this->db_samsat->select('nm_pemilik');
        //$this->db_samsat->from('t_mstkb');
        //$this->db_samsat->like('nm_pemilik', $q);
        //$this->db_samsat->where('kd_fungsi !=', '01');
        //$this->db_samsat->where('kd_jen_milik', '1');
        //$this->db_samsat->where('kd_jen_milik', '2');
        //return $this->db_samsat->get()->result_array();
        $query = $this->db_samsat->query("SELECT nm_model_kb, nm_jenis_kb FROM t_merekkb WHERE nm_model_kb like '%$qw%' and nm_merek_kb LIKE '%$sbq%'");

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
    public function t_trnkb($no_trn)
    {
        return $this->db_samsat->where('no_trn', $no_trn)
            ->get('t_trnkb');
    }
    public function caridata()
    {

        $keyword = $this->input->post('search_box', true);

        $this->db_samsat->like('nm_merek_kb', $keyword);
        return $this->db_samsat->count_all_results('t_merekkb');

        //return $this->db_samsat->query("SELECT count(*)
        //FROM t_mstkb WHERE nm_pemilik LIKE '%$keyword%'")->row_array();

    }
    public function cari_kode()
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
}
