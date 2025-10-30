<?php

class SamLib
{

    private $dbonl;

    public function __construct($dbonl)
    {
        $this->dbonl = $dbonl;

    }

    public function get_http_arg($arg, $default = null, $exit_if_notset = true, $exit_if_empty = true)
    {
        $val = "";
        if (isset($_POST[$arg])) {
            $val = $_POST[$arg];
        } elseif (isset($_GET[$arg])) {
            $val = $_GET[$arg];
        } else {
            if ($exit_if_notset) {
                $this->ret_err($arg . " not set!");
            }
        }

        $val = trim($val);
        if ($val == "") {
            if (!is_null($default)) {
                $val = $default;
            }

            $val = trim($val);
        }
        if ($val == "") {
            if ($exit_if_empty) {
                $this->ret_err($arg . " is empty!");
            }
        }
        return trim($val);
    }

    public function p_param($kd_data, $default = null)
    {
        return $this->get_param("SISTEM", $kd_data, "nilai", $default);
    }

    public function p_param2($kd_param, $kd_data, $default = null)
    {
        return $this->get_param($kd_param, $kd_data, "nilai", $default);
    }

    public function p_param_data($kd_param, $kd_data, $default = null)
    {
        return $this->get_param($kd_param, $kd_data, "param_data", $default);
    }

    public function get_param($kd_param, $kd_data, $field, $default = null)
    {
        $query = "SELECT $field FROM t_param
                  WHERE kd_param = '$kd_param'
                    AND kd_data  = '$kd_data'";

        $value = $this->dbonl->getvalue($query);

        if ((is_null($value) || $this->dbonl->status = NOTFOUND) && !is_null($default)) {
            $value = $default;
        }

        return $value;
    }

    public function nama_wilayah($kd_wilayah)
    {
        return $this->nama_kode($kd_wilayah, "t_wilayah", "kd_wilayah", "nm_wilayah");
    }

    public function nama_upt($kd_upt)
    {
        return $this->nama_kode($kd_upt, "t_nm_upt", "kd_upt", "nm_upt");
    }

    public function nama_lokasi($kd_lokasi)
    {
        return $this->nama_kode($kd_lokasi, "t_nm_lokasi", "kd_lokasi", "nm_lokasi");
    }

    public function nama_bbm($kd_bbm)
    {
        return $this->nama_kode($kd_bbm, "t_bbm", "kd_bbm", "nm_bbm");
    }

    private function nama_kode($kode, $tabel, $field_kode, $field_nama)
    {
        $query = "SELECT $field_nama FROM $tabel
                  WHERE $field_kode = '$kode'";

        $nama = $this->dbonl->getvalue($query);
        if (is_null($nama)) {
            $nama = "";
        }

        return $nama;
    }

    public function to_dbdate($tgl)
    {
        if ($tgl) {
            list($d, $m, $y) = explode("/", $tgl);
            $tgl = "$y-$m-$d";
        }
        return $tgl;
    }

    public function dttime($tgl, $dbfmt = true)
    {
        if ($tgl) {
            if ($dbfmt) {
                list($y, $m, $d) = explode("-", $tgl);
            } else {
                list($d, $m, $y) = explode("/", $tgl);
            }

            $tgl = mktime(0, 0, 0, $m, $d, $y);
        }
        return $tgl;
    }

    public function ret_err($str = "")
    {
        echo ":err>$str";
        exit;
    }

    public function ret_true($str = "")
    {
        echo ":200>$str";
        exit;
    }

    public function ret_false($str = "")
    {
        echo ":201>$str";
        exit;
    }

    public function setnopol($s)
    {
        $s = str_replace(' ', '', $s);
        $s = preg_replace('/[[:punct:]]/', '', $s);
        $s = trim(strtoupper($s));

        $str = '';
        $n = strlen($s);
        $t = '';
        for ($i = 0; $i < $n; $i++) {
            $c = substr($s, $i, 1);
            if (preg_match('/[A-Z]/', $c)) {
                if ($t == 'N') {
                    $str .= ' ';
                }

                $t = 'C';
            } else {
                if ($t == 'C') {
                    $str .= ' ';
                }

                $t = 'N';
            }
            $str .= $c;
        }
        if (substr($str, 0, 2) != 'BH') {
            $str = 'BH ' . trim($str);
        }

        return $str;
    }

    public function nama_bulan($m, $fmt = "upper")
    {
        $bln = (int) $m;

        $nama = array(1 => "Januari", "Februari", "Maret", "April",
            "Mei", "Juni", "Juli", "Agustus",
            "September", "Oktober", "November", "Desember");

        $nm_bln = "";

        if ($m > 0 && $m < 13) {
            $nm_bln = $nama[$bln];
            switch ($fmt) {
                case "upper":
                    $nm_bln = strtoupper($nm_bln);
                    break;

                case "lower":
                    $nm_bln = strtolower($nm_bln);
                    break;

                case "ucfirst":
                    $nm_bln = ucfirst(strtolower($nm_bln));
                    break;
            }
        }

        return $nm_bln;
    }

    public function set_tgl($tgl)
    {
        $n = strlen($tgl);

        $d = date('d');
        $m = date('m');
        $y = date('Y');

        switch ($n) {
            case 0:
                break;

            case 1:
            case 2:
                $d = $tgl;
                break;

            case 4:
                $d = substr($tgl, 0, 2);
                $m = substr($tgl, 2);
                break;

            case 6:
                $d = substr($tgl, 0, 2);
                $m = substr($tgl, 2, 2);
                $y = substr($y, 0, 2) . substr($tgl, 4);
                break;

            case 8:
                $d = substr($tgl, 0, 2);
                $m = substr($tgl, 2, 2);
                $y = substr($tgl, 4);
                break;

            default:
                list($d, $m, $y) = preg_split('/[-\/]/', $tgl);
        }

        if (checkdate($m, $d, $y)) {
            $tgl = date('d/m/Y', mktime(0, 0, 0, $m, $d, $y));
        } else {
            $tgl = "";
        }

        return $tgl;
    }

    public function numfmt($v, $dec = 0, $acctfmt = false)
    {
        $s = number_format($v, $dec, ",", ".");
        if ($v < 0 && $acctfmt) {
            $s = "(" . number_format(abs($v), $dec, ",", ".") . ")";
        }
        return $s;
    }
}
