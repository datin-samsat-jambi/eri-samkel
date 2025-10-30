<?php
//tanggal & jam
$sekarang = date("Y-m-d H:i:s");

function br2nl($string)
{
    return preg_replace('/\<br(\s*)?\/?\>/i', "\n", $string);
}

function format_currency($amount)
{
    if ($amount < 0) {
        return "(" . substr(number_format($amount, 0, '', '.'), 1) . ")";
    } elseif ($amount == 0) {
        return "-";
    } else {
        return number_format($amount, 0, '', '.');
    }

}

//time different
function time_diff($dt1, $dt2)
{
    $y1 = substr($dt1, 0, 4);
    $m1 = substr($dt1, 5, 2);
    $d1 = substr($dt1, 8, 2);
    $h1 = substr($dt1, 11, 2);
    $i1 = substr($dt1, 14, 2);
    $s1 = substr($dt1, 17, 2);

    $y2 = substr($dt2, 0, 4);
    $m2 = substr($dt2, 5, 2);
    $d2 = substr($dt2, 8, 2);
    $h2 = substr($dt2, 11, 2);
    $i2 = substr($dt2, 14, 2);
    $s2 = substr($dt2, 17, 2);

    $r1 = date('U', mktime($h1, $i1, $s1, $m1, $d1, $y1));
    $r2 = date('U', mktime($h2, $i2, $s2, $m2, $d2, $y2));
    return ($r1 - $r2);

}

//tanggal bhs indonesia
function tglindo($tanggalnya)
{

    list($hari, $tanggal, $bulan, $tahun) = preg_split("[-]", $tanggalnya);

    switch ($bulan) {
        case January: $bulan = 'Januari';
            break;
        case February: $bulan = 'Februari';
            break;
        case March: $bulan = 'Maret';
            break;
        case April: $bulan = 'April';
            break;
        case May: $bulan = 'Mei';
            break;
        case June: $bulan = 'Juni';
            break;
        case July: $bulan = 'Juli';
            break;
        case August: $bulan = 'Agustus';
            break;
        case September: $bulan = 'September';
            break;
        case October: $bulan = 'Oktober';
            break;
        case November: $bulan = 'November';
            break;
        case December: $bulan = 'Desember';
            break;
    }

    switch ($hari) {
        case Sunday: $hari = 'Minggu';
            break;
        case Monday: $hari = 'Senin';
            break;
        case Tuesday: $hari = 'Selasa';
            break;
        case Wednesday: $hari = 'Rabu';
            break;
        case Thursday: $hari = 'Kamis';
            break;
        case Friday: $hari = 'Jumat';
            break;
        case Saturday: $hari = 'Sabtu';
            break;
    }
    return "$hari, $tanggal $bulan $tahun";

}

function Terbilang($satuan)
{
    $huruf = array("", "Satu", "Dua", "Tiga", "Empat", "Lima", "Enam", "Tujuh", "Delapan", "Sembilan", "Sepuluh", "Sebelas");
    if ($satuan < 12) {
        return " " . $huruf[$satuan];
    } elseif ($satuan < 20) {
        return Terbilang($satuan - 10) . "Belas";
    } elseif ($satuan < 100) {
        return Terbilang($satuan / 10) . " Puluh" . Terbilang($satuan % 10);
    } elseif ($satuan < 200) {
        return " Seratus" . Terbilang($satuan - 100);
    } elseif ($satuan < 1000) {
        return Terbilang($satuan / 100) . " Ratus" . Terbilang($satuan % 100);
    } elseif ($satuan < 2000) {
        return " Seribu" . Terbilang($satuan - 1000);
    } elseif ($satuan < 1000000) {
        return Terbilang($satuan / 1000) . " Ribu" . Terbilang($satuan % 1000);
    } elseif ($satuan < 1000000000) {
        return Terbilang($satuan / 1000000) . " Juta" . Terbilang($satuan % 1000000);
    } elseif ($satuan <= 1000000000) {
        echo "Maaf Tidak Dapat Diproses Karena Jumlah Uang Terlalu Besar ";
    }

}
//$rupiah="1200500";
//echo Terbilang($rupiah);

function addlog($usernya, $ipnya, $ip_stringnya, $textnya, $tglnya, $levelnya)
{
    $sqllog = mysql_query("INSERT INTO logs VALUES('', '$usernya', '$ipnya', '$ip_stringnya', '$textnya', '$tglnya', '$levelnya')");
}

function addpesan($tglp, $userp, $tujuanp, $statusp, $isip, $tautp)
{
    $sqllog = mysql_query("INSERT INTO pesan VALUES('', '$tglp', '$userp', '$tujuanp', '$statusp', '$isip', '$tautp')");
}

function totalrows($tabel)
{
    $sqltrows = mysql_query("SELECT COUNT(id) AS jumlah FROM " . $tabel);
    $datatrows = mysql_fetch_array($sqltrows);
    echo $datatrows['jumlah'];
}

function bulanindo($bulan)
{
    switch ($bulan) {
        case 1:$bulan = 'Januari';
            break;
        case 2:$bulan = 'Februari';
            break;
        case 3:$bulan = 'Maret';
            break;
        case 4:$bulan = 'April';
            break;
        case 5:$bulan = 'Mei';
            break;
        case 6:$bulan = 'Juni';
            break;
        case 7:$bulan = 'Juli';
            break;
        case 8:$bulan = 'Agustus';
            break;
        case 9:$bulan = 'September';
            break;
        case 10:$bulan = 'Oktober';
            break;
        case 11:$bulan = 'November';
            break;
        case 12:$bulan = 'Desember';
            break;
    }
    return "$bulan";
}

function hariindo($hari)
{
    switch ($hari) {
        case 0:$hari = 'Minggu';
            break;
        case 1:$hari = 'Senin';
            break;
        case 2:$hari = 'Selasa';
            break;
        case 3:$hari = 'Rabu';
            break;
        case 4:$hari = 'Kamis';
            break;
        case 5:$hari = 'Jumat';
            break;
        case 6:$hari = 'Sabtu';
            break;
    }
    return "$hari";
}

function get_correct_utf8_mysql_string($s)
{
    if (empty($s)) {
        return $s;
    }

    $s = preg_match_all("#[\x09\x0A\x0D\x20-\x7E]|
	[\xC2-\xDF][\x80-\xBF]|
	\xE0[\xA0-\xBF][\x80-\xBF]|
	[\xE1-\xEC\xEE\xEF][\x80-\xBF]{2}|
	\xED[\x80-\x9F][\x80-\xBF]#x", $s, $m);
    return implode("", $m[0]);
}
?>
<!--**********************************
    Header start
***********************************-->
<div class="header">
    <div class="header-content">
        <nav class="navbar navbar-expand">
            <div class="collapse navbar-collapse justify-content-between">
                <div class="header-left">
                    <!-- <div class="input-group search-area right d-lg-inline-flex d-none">
                        <input type="text" class="form-control" placeholder="Find something here...">
                        <div class="input-group-append">
                            <span class="input-group-text">
                                <a href="javascript:void(0)">
                                    <i class="flaticon-381-search-2"></i>
                                </a>
                            </span>
                        </div>
                    </div> -->
                </div>
                <ul class="navbar-nav header-right main-notification">
                    <!-- <li class="nav-item dropdown notification_dropdown">
                        <a class="nav-link bell dz-theme-mode" href="#">
                            <i id="icon-light" class="fas fa-sun"></i>
                            <i id="icon-dark" class="fas fa-moon"></i>
                        </a>
                    </li> -->
                    <li class="nav-item dropdown notification_dropdown">
                        <a class="nav-link bell dz-fullscreen" href="#">
                            <svg id="icon-full" viewBox="0 0 24 24" width="20" height="20" stroke="currentColor"
                                stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"
                                class="css-i6dzq1">
                                <path
                                    d="M8 3H5a2 2 0 0 0-2 2v3m18 0V5a2 2 0 0 0-2-2h-3m0 18h3a2 2 0 0 0 2-2v-3M3 16v3a2 2 0 0 0 2 2h3"
                                    style="stroke-dasharray: 37, 57; stroke-dashoffset: 0;"></path>
                            </svg>
                            <svg id="icon-minimize" width="20" height="20" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                class="feather feather-minimize">
                                <path
                                    d="M8 3v3a2 2 0 0 1-2 2H3m18 0h-3a2 2 0 0 1-2-2V3m0 18v-3a2 2 0 0 1 2-2h3M3 16h3a2 2 0 0 1 2 2v3"
                                    style="stroke-dasharray: 37, 57; stroke-dashoffset: 0;"></path>
                            </svg>
                        </a>
                    </li>

                    <li class="nav-item dropdown header-profile">
                        <a class="nav-link" href="#" role="button" data-bs-toggle="dropdown">
                            <img src="<?=base_url('images') . '/ic_admin.png'?>" width="20" alt="" />
                            <div class="header-info">
                                <span><?=$this->session->userdata('username');?></span>
                                <small>
                                    <?php
$kd = $this->session->userdata('kd_lokasi');
$CI = &get_instance();
$CI->load->library('func');
$nama = $CI->func->getNamaLokasi($kd);
echo $nama;

?>
                                </small>
                            </div>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end">
                            <!-- <a href="zenix/app-profile.html" class="dropdown-item ai-icon">
                                <svg id="icon-user1" xmlns="http://www.w3.org/2000/svg" class="text-primary" width="18"
                                    height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="12" cy="7" r="4"></circle>
                                </svg>
                                <span class="ms-2">Profile </span>
                            </a>
                            <a href="zenix/email-inbox.html" class="dropdown-item ai-icon">
                                <svg id="icon-inbox" xmlns="http://www.w3.org/2000/svg" class="text-success" width="18"
                                    height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path
                                        d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z">
                                    </path>
                                    <polyline points="22,6 12,13 2,6"></polyline>
                                </svg>
                                <span class="ms-2">Inbox </span>
                            </a> -->
                            <a href="<?=base_url()?>logout" class="dropdown-item ai-icon">
                                <svg id="icon-logout" xmlns="http://www.w3.org/2000/svg" class="text-danger" width="18"
                                    height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                                    <polyline points="16 17 21 12 16 7"></polyline>
                                    <line x1="21" y1="12" x2="9" y2="12"></line>
                                </svg>
                                <span class="ms-2">Logout </span>
                            </a>
                        </div>
                    </li>
                </ul>
            </div>
        </nav>
        <div class="sub-header">
            <div class="d-flex align-items-center flex-wrap me-auto">
                <h5 class="dashboard_bar">
                    <?=isset($page_title) ? $page_title : ''?>
                </h5>
            </div>
            <div style="color: black;font-weight:bold;">
                <?php echo hariindo(date("w"));
echo date(", d ");
echo bulanindo(date("m"));
echo date(" Y"); ?>
                &nbsp;&nbsp;|&nbsp;&nbsp;<span id="clock">ini jam</span>
            </div>
        </div>
    </div>
</div>
<!--**********************************
    Header end ti-comment-alt
***********************************-->
