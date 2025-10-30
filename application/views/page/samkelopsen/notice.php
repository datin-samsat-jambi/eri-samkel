<!DOCTYPE html>
<html>

<?php
    $plusVertikal = 2;

    $plusVertikalTtd   = -2;
    $plusHorizontalTtd = 0;
?>

<head>
    <title></title>
    <style>
    @page {
        margin: 0mm 0mm 0mm 0mm;
    }

    html,
    body {
        /* border: 1px dotted red; */
        font-size: 11px;
        /* background-color: beige; */
        position: relative;
    }

    p {
        margin: 0;
        padding: 0;
    }

    td {
        padding: 0;
    }

    table,
    tr,
    td,
    div {
        /* border: 1px solid #000; */
        border-collapse: collapse;
    }

    .value-pemilik {
        position: absolute;
        font-size: 12px;

        height: 3.2mm;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: clip;
        width: 75mm;
    }

    .tnkb {
        top: <?php echo 8.5 + $plusVertikal?>mm;
        left: 29mm;
        font-weight: bold;
    }

    .nik {
        top: <?php echo 12.7 + $plusVertikal?>mm;
        left: 29mm;
        font-weight: bold;

    }

    .nama {
        top: <?php echo 17 + $plusVertikal?>mm;
        left: 29mm;
        font-weight: bold;
    }


    .alamat1 {
        top: <?php echo 21.5 + $plusVertikal?>mm;
        left: 29mm;
    }

    .alamat2 {
        top: <?php echo 25.3 + $plusVertikal?>mm;
        left: 29mm;
    }

    .value-kb {
        position: absolute;
        font-size: 11px;

        height: 3.2mm;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: clip;

    }

    .merk {
        top: <?php echo 29.5 + $plusVertikal?>mm;
        left: 30mm;
        width: 75mm;
    }

    .model {
        top: <?php echo 33.5 + $plusVertikal?>mm;
        left: 30mm;
        width: 32mm;
    }

    .warna-plat {
        top: <?php echo 33.5 + $plusVertikal?>mm;
        left: 81.5mm;
        width: 26mm;
    }

    .tahun-buat {
        top: <?php echo 37.5 + $plusVertikal?>mm;
        left: 30mm;
        width: 32mm;
    }

    .bahan-bakar {
        top: <?php echo 37.5 + $plusVertikal?>mm;
        left: 81.5mm;
        width: 26mm;
    }

    .tahun-rakit {
        top: <?php echo 41.9 + $plusVertikal?>mm;
        left: 30mm;
        width: 32mm;
    }

    .kode-lokasi {
        top: <?php echo 41.9 + $plusVertikal?>mm;
        left: 81.5mm;
        width: 26mm;
    }

    .isi-silinder {
        top: <?php echo 46 + $plusVertikal?>mm;
        left: 30mm;
        width: 32mm;
    }

    .jumlah-sumbu {
        top: <?php echo 46 + $plusVertikal?>mm;
        left: 81.5mm;
        width: 26mm;
    }

    .warna-kb {
        top: <?php echo 50 + $plusVertikal?>mm;
        left: 30mm;
        width: 32mm;
    }

    .no-chasis {
        top: <?php echo 54.3 + $plusVertikal?>mm;
        left: 30mm;
        width: 32mm;
    }

    .no-mesin {
        top: <?php echo 58.5 + $plusVertikal?>mm;
        left: 30mm;
        width: 32mm;
    }

    .no-bpkb {
        top: <?php echo 62 + $plusVertikal?>mm;
        left: 30mm;
        width: 32mm;
    }

    .tg-akhir-pkb {
        position: absolute;
        top: <?php echo 66 + $plusVertikal?>mm;
        left: 39.5mm;
        font-size: 14px;
        font-weight: bold;
        font-style: italic;
        height: 4mm;
        width: 33mm;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: clip;
    }

    .nama-lokasi {
        position: absolute;
        top: <?php echo 8 + $plusVertikal?>mm;
        left: 167mm;
        font-size: 10px;

    }

    .tg-akhir-jr {
        top: <?php echo 51 + $plusVertikal?>mm;
        left: 62mm;
        font-weight: normal;
        width: 40mm;

    }

    .time-stamp {
        top: <?php echo 56 + $plusVertikal?>mm;
        left: 87mm;
        font-weight: normal;
        width: 40mm;
    }

    .value-no {
        position: absolute;
        font-size: 12px;

        height: 3.2mm;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: clip;
        width: 33mm;
    }

    .no-skum {
        top: <?php echo 8.7 + $plusVertikal?>mm;
        left: 126mm;
    }

    .no-kohir {
        top: <?php echo 13 + $plusVertikal?>mm;
        left: 126mm;
    }

    .no-urut {
        top: <?php echo 17 + $plusVertikal?>mm;
        left: 126mm;
    }

    .value-pokok-denda {
        position: absolute;
        font-size: 10px;
        height: 3.2mm;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: clip;
        width: 22mm;
        text-align: right;
        /* border: 1px solid #000; */
    }

    .value-total {
        position: absolute;
        font-size: 10px;
        height: 3.2mm;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: clip;
        width: 30mm;
        text-align: right;
    }

    .bbn-pok {
        top: <?php echo 26 + $plusVertikal?>mm;
        left: 108mm;
    }

    .opsen-bbn-pok {
        top: <?php echo 29.5 + $plusVertikal?>mm;
        left: 108mm;
    }

    .pkb-pok {
        top: <?php echo 33 + $plusVertikal?>mm;
        left: 108mm;
    }

    .opsen-pkb-pok {
        top: <?php echo 36.5 + $plusVertikal?>mm;
        left: 108mm;
    }

    .swd-pok {
        top: <?php echo 40 + $plusVertikal?>mm;
        left: 108mm;
    }

    .stnk-pok {
        top: <?php echo 43.5 + $plusVertikal?>mm;
        left: 108mm;
    }

    .tnkb-pok {
        top: <?php echo 47 + $plusVertikal?>mm;
        left: 108mm;
    }

    .total-pok {
        top: <?php echo 50.3 + $plusVertikal?>mm;
        left: 108mm;
        font-weight: bold;
    }

    .bbn-denda {
        top: <?php echo 26 + $plusVertikal?>mm;
        left: 133mm;
    }

    .opsen-bbn-denda {
        top: <?php echo 29.5 + $plusVertikal?>mm;
        left: 133mm;
    }

    .pkb-denda {
        top: <?php echo 33 + $plusVertikal?>mm;
        left: 133mm;
    }

    .opsen-pkb-denda {
        top: <?php echo 36.5 + $plusVertikal?>mm;
        left: 133mm;
    }

    .swd-denda {
        top: <?php echo 40 + $plusVertikal?>mm;
        left: 133mm;
    }

    .stnk-denda {
        top: <?php echo 43.5 + $plusVertikal?>mm;
        left: 133mm;
    }

    .tnkb-denda {
        top: <?php echo 47 + $plusVertikal?>mm;
        left: 133mm;
    }

    .total-denda {
        top: <?php echo 50.3 + $plusVertikal?>mm;
        left: 133mm;
        font-weight: bold;
    }

    .bbn-total {
        top: <?php echo 26 + $plusVertikal?>mm;
        left: 158mm;
    }

    .opsen-bbn-total {
        top: <?php echo 29.5 + $plusVertikal?>mm;
        left: 158mm;
    }

    .pkb-total {
        top: <?php echo 33 + $plusVertikal?>mm;
        left: 158mm;
    }

    .opsen-pkb-total {
        top: <?php echo 36.5 + $plusVertikal?>mm;
        left: 158mm;
    }

    .swd-total {
        top: <?php echo 40 + $plusVertikal?>mm;
        left: 158mm;
    }

    .stnk-total {
        top: <?php echo 43.5 + $plusVertikal?>mm;
        left: 158mm;
    }

    .tnkb-total {
        top: <?php echo 47 + $plusVertikal?>mm;
        left: 158mm;
    }

    .total-penetapan {
        top: <?php echo 50.3 + $plusVertikal?>mm;
        left: 158mm;
        font-weight: bold;
    }

    .tg-penetapan {
        position: absolute;
        top: <?php echo 58.3 + $plusVertikal?>mm;
        left: 110mm;
        font-size: 12px;
        font-weight: bold;
        font-style: italic;
        height: 3.2mm;
        width: 25mm;
        white-space: nowrap;
        overflow: hidden;
        z-index: 2;
        text-overflow: clip;
    }

    .petugas-penetapan {
        position: absolute;
        top: <?php echo 58.5 + $plusVertikal?>mm;
        left: 135mm;
        font-size: 12px;
        z-index: 2;
        height: 3.2mm;
        width: 42mm;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: clip;
    }

    .petugas-korektor {
        position: absolute;
        top: <?php echo 57.8 + $plusVertikal?>mm;
        left: 179mm;
        font-size: 12px;

        height: 3.2mm;
        width: 30mm;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: clip;
    }

    .ttd {
        mix-blend-mode: luminosity;
        width: 55px;
    }

    .ttd-dirlantas {
        position: absolute;
        top: <?php echo 65 + $plusVertikalTtd?>mm;
        left: <?php echo 93 + $plusHorizontalTtd?>mm;
        height: 13mm;
        width: 21mm;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: clip;
    }

    .nama-dirlantas {
        position: absolute;
        top: <?php echo 67 + $plusVertikalTtd?>mm;
        left: <?php echo 100 + $plusHorizontalTtd?>mm;
        font-size: 8px;
        font-weight: light;
        height: 13mm;
        width: auto;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: clip;
        text-align: center;
    }

    .ttd-kaban-bpkpd {
        position: absolute;
        top: <?php echo 65 + $plusVertikalTtd?>mm;
        left: <?php echo 130 + $plusHorizontalTtd?>mm;
        height: 13mm;
        width: 21mm;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: clip;
    }

    .nama-kaban-bpkpd {
        position: absolute;
        top: <?php echo 66.5 + $plusVertikalTtd?>mm;
        left: <?php echo 136 + $plusHorizontalTtd?>mm;
        font-size: 8px;
        font-weight: light;
        height: auto;
        width: auto;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: clip;
        text-align: center;
    }

    .ttd-kacab-jr {
        position: absolute;
        top: <?php echo 65 + $plusVertikalTtd?>mm;
        left: <?php echo 170 + $plusHorizontalTtd?>mm;
        height: 13mm;
        width: 21mm;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: clip;
    }

    .nama-kacab-jr {
        position: absolute;
        top: <?php echo 67 + $plusVertikalTtd?>mm;
        left: <?php echo 175 + $plusHorizontalTtd?>mm;
        font-size: 8px;
        font-weight: light;
        height: auto;
        width: auto;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: clip;
        text-align: center;
    }

    .cap-tera {
        position: absolute;
        top: <?php echo 61?>mm;
        left: 66mm;
        font-size: 10px;
        font-weight: bold;
        font-style: italic;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: clip;
    }

    .bottom {
        position: absolute;
        bottom: 0.5mm;
        left: 30mm;
    }
    </style>
</head>

<body>

    <div class="bottom">
        _______________________________________________________
    </div>

    <div class="value-pemilik tnkb"><?php echo $no_polisi?></div>
    <div class="value-pemilik nik"><?php echo $nik_pemilik?></div>
    <div class="value-pemilik nama"><?php echo $nm_pemilik?></div>
    <div class="value-pemilik alamat1"><?php echo substr($al_pemilik, 0, 35)?></div>
    <div class="value-pemilik alamat2"><?php echo substr($al_pemilik, 35, 80)?></div>

    <div class="value-kb merk"> <?php echo $nm_merek_kb?> / <?php echo $nm_model_kb?></div>
    <div class="value-kb model"> <?php echo $nm_jenis_kb?></div>
    <div class="value-kb warna-plat"> <?php echo $nm_plat?></div>
    <div class="value-kb tahun-buat"> <?php echo $th_buatan?></div>
    <div class="value-kb bahan-bakar"> <?php echo $nm_bbm?></div>
    <div class="value-kb tahun-rakit"> <?php echo $th_rakitan?></div>
    <div class="value-kb kode-lokasi"> <?php echo $kd_lokasi?></div>
    <div class="value-kb isi-silinder"> <?php echo $jumlah_cc?></div>
    <div class="value-kb jumlah-sumbu"> <?php echo $jumlah_sumbu?></div>
    <div class="value-kb warna-kb"> <?php echo $warna_kb?></div>
    <div class="value-kb no-chasis"> <?php echo $no_chasis?></div>
    <div class="value-kb no-mesin"> <?php echo $no_mesin?></div>
    <div class="value-kb no-bpkb"> <?php echo $no_bpkb?></div>

    <div class="tg-akhir-pkb">
        <?php echo date("d-m-Y", strtotime($tg_akhir_pkb))?>
    </div>

    <div class="nama-lokasi">
        ( <?php echo $kd_lokasi?> ) <?php echo $nm_lokasi?>
    </div>

    <div class="value-kb tg-akhir-jr">
        SWDKLLJ S/D: <?php echo date("d-m-Y", strtotime($tg_akhir_jr))?>
    </div>
    <div class="value-kb time-stamp">
        <?php echo $jam_skrg?>
    </div>

    <div class="value-no no-skum"><?php echo $no_skum?></div>
    <div class="value-no no-kohir"><?php echo $no_kohir?></div>
    <div class="value-no no-urut"><?php echo $no_urut?></div>

    <div class="value-pokok-denda bbn-pok"> <?php echo number_format($bea_bbn_pok)?></div>
    <div class="value-pokok-denda opsen-bbn-pok"> <?php echo number_format($bea_opsen_bbn_pok)?></div>
    <div class="value-pokok-denda pkb-pok"> <?php echo number_format($bea_pkb_pok)?></div>
    <div class="value-pokok-denda opsen-pkb-pok"> <?php echo number_format($bea_opsen_pkb_pok)?></div>
    <div class="value-pokok-denda swd-pok"> <?php echo number_format($bea_swdkllj_pok)?></div>
    <div class="value-pokok-denda stnk-pok"> <?php echo number_format($bea_adm_stnk)?></div>
    <div class="value-pokok-denda tnkb-pok"> <?php echo number_format($bea_plat_nomor)?></div>
    <div class="value-pokok-denda total-pok"> <?php echo number_format($total_pokok)?></div>

    <div class="value-pokok-denda bbn-denda"> <?php echo number_format($bea_bbn_den)?></div>
    <div class="value-pokok-denda opsen-bbn-denda"> <?php echo number_format($bea_opsen_bbn_den)?></div>
    <div class="value-pokok-denda pkb-denda"> <?php echo number_format($bea_pkb_den)?></div>
    <div class="value-pokok-denda opsen-pkb-denda"> <?php echo number_format($bea_opsen_pkb_den)?></div>
    <div class="value-pokok-denda swd-denda"> <?php echo number_format($bea_swdkllj_den)?></div>
    <div class="value-pokok-denda stnk-denda"> </div>
    <div class="value-pokok-denda tnkb-denda"> </div>
    <div class="value-pokok-denda total-denda"> <?php echo number_format($total_denda)?></div>

    <div class="value-total bbn-total"> <?php echo number_format($bea_bbn)?></div>
    <div class="value-total opsen-bbn-total"> <?php echo number_format($bea_opsen_bbn)?></div>
    <div class="value-total pkb-total"> <?php echo number_format($bea_pkb)?></div>
    <div class="value-total opsen-pkb-total"> <?php echo number_format($bea_opsen_pkb)?></div>
    <div class="value-total swd-total"> <?php echo number_format($bea_swdkllj)?></div>
    <div class="value-total stnk-total"> <?php echo number_format($bea_adm_stnk)?></div>
    <div class="value-total tnkb-total"> <?php echo number_format($bea_plat_nomor)?></div>
    <div class="value-total total-penetapan"> <?php echo number_format($total_penetapan)?></div>

    <div class="tg-penetapan"><?php echo date("d-m-Y", strtotime($tg_tetap))?></div>
    <div class="petugas-penetapan"><?php echo $user_id?></div>
    <div class="petugas-korektor"><?php echo $user_id_korektor ?? "-"?></div>

    <div class="ttd-dirlantas">
        <img class="ttd" src="<?php echo base_url('images/TTD-DIRLANTAS.jpg')?>" />
    </div>

    <div class="nama-dirlantas">
        <p style="text-align:center;text-decoration:underline">
            <?php echo $ttd_dirlantas->text1?>
        </p>
        <p style="text-align:center ">
            <?php echo $ttd_dirlantas->text2?>
        </p>
        <p style="text-align:center ">
            <?php echo $ttd_dirlantas->text3?>
        </p>
    </div>

    <div class="ttd-kaban-bpkpd">
        <img class="ttd" src="<?php echo base_url('images/TTD-KADISPENDA.jpg')?>" />
    </div>
    <div class="nama-kaban-bpkpd">
        <p style="text-align:center;text-decoration:underline">
            <?php echo $ttd_kaban->text1?>
        </p>
        <p style="text-align:center ">
            <?php echo $ttd_kaban->text2?>
        </p>
        <p style="text-align:center ">
            <?php echo $ttd_kaban->text3?>
        </p>
    </div>

    <div class="ttd-kacab-jr">
        <img class="ttd" src="<?php echo base_url('images/TTD-KACABJR.jpg')?>" />
    </div>
    <div class="nama-kacab-jr">
        <p style="text-align:center;text-decoration:underline">
            <?php echo $ttd_kacabjr->text1?>
        </p>
        <p style="text-align:center ">
            <?php echo $ttd_kacabjr->text2?>
        </p>
        <p style="text-align:center ">
            <?php echo $ttd_kacabjr->text3?>
        </p>
    </div>

    <div class="cap-tera">
        <?php echo $cap_tera?>
    </div>







</body>
















</html>