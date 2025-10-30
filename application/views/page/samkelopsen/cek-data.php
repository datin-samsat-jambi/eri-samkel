<?php
    $kd_mohon = explode(',', $data_gateway->kd_mohon);

    $daftar_ulang = false;

    $tg_awal_stnk  = date('Y-m-d', strtotime($data_gateway->tg_awal_stnk ?? $t_mstkb_induk->tg_awal_stnk));
    $tg_akhir_stnk = date('Y-m-d', strtotime($data_gateway->tg_akhir_stnk ?? $t_mstkb_induk->tg_akhir_stnk));
    $tg_awal_pkb   = date('Y-m-d', strtotime($t_trnkb_terakhir->tg_awal_pkb));
    $tg_akhir_pkb  = date('Y-m-d', strtotime($t_trnkb_terakhir->tg_akhir_pkb));
    $tg_awal_jr    = date('Y-m-d', strtotime($t_trnkb_terakhir->tg_awal_jr));
    $tg_akhir_jr   = date('Y-m-d', strtotime($t_trnkb_terakhir->tg_akhir_jr));
    $isDisabled    = true;

    $tg_akhir_pkb_yl = $tg_akhir_pkb;
    // echo json_encode($t_mstkb_induk);die();
?>





<style>
.titik {
    max-width: 3px;
    padding: 0 !important;
    text-align: center;
}

table tr td {
    padding: 0 10px !important;
    margin: 0 !important;
}

.table tr {
    padding: 0 10px !important;
    margin: 0 !important;
}

.table th,
.table td {
    border-color: #EEEEEE;
    padding: 0px 9px;
}


.kanan {
    text-align: right;
    width: 200px;
}

.kiri {
    width: 200px;
}

.text-right {
    text-align: right;
}

.text-center {
    text-align: center;
}

.logo-qris {
    width: 15%;
    height: auto;
}
</style>




<div class="row" id="detail_penetapan">
    <div class="col mx-2">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Penetapan -                                                   <?php echo $data_gateway->no_polisi ?></h3>
                <h4 class="card-title">No Notice :                                                   <?php echo $no_notice ?></h4>
            </div>

            <div class="card-body">
                <div id="smartwizard" class="form-wizard order-create">
                    <ul class="nav nav-wizard mb-1">
                        <li>
                            <a class="nav-link" href="#data_pendaftaran">
                                <span>
                                    <i class="flaticon-381-equal"></i>
                                </span>
                            </a>
                        </li>
                        <!-- <li>
                            <a class="nav-link" href="#data_pemilik">
                                <span>
                                    <i class="flaticon-381-id-card-1"></i>

                                </span>
                            </a>
                        </li> -->
                        <li>
                            <a class="nav-link" href="#data_kendaraan">
                                <span>
                                    <i class="flaticon-381-settings-7"></i>
                                </span>
                            </a>
                        </li>

                        <!-- <li>
                            <a class="nav-link" href="#data_tanggal">
                                <span>
                                    <i class="flaticon-381-calendar-1"></i>

                                </span>
                            </a>
                        </li> -->
                    </ul>
                    <div class="tab-content">

                        <div id="data_pendaftaran" class="tab-pane" role="tabpanel">
                            <div class="row">
                                <h5 class="text-center">DATA PENDAFTARAN</h5>
                            </div>
                            <div class="row">
                                <table class="table table-sm">
                                    <tbody>
                                        <tr>
                                            <td width="50%">
                                                <div class="form-input mb-1">
                                                    <label class="form-check-label">Nomor Pendaftaran</label>
                                                    <input type="text" class="form-control" name="no_daftar"
                                                        id='no_daftar' placeholder="Nomor Pendaftaran"
                                                        value="<?php echo $data_gateway->no_daftar ?>" disabled>
                                                </div>

                                            </td>
                                            <td width="50%">
                                                <div class="form-input mb-1">
                                                    <label class="form-check-label">Kode Permohonan</label>
                                                    <input type="hidden" name="no_polisi"
                                                        value="<?php echo $no_polisi ?>" id="no_polisi">
                                                    <input type="hidden" name="nopol_lama"
                                                        value="<?php echo $data_gateway->nopol_lama ?>" id="nopol_lama">
                                                    <input type="hidden" name="no_notice"
                                                        value="<?php echo $no_notice ?>" id="no_notice">
                                                    <input type="text" class="form-control" name="kd_mohon"
                                                        placeholder="Kode Mohon"
                                                        value="<?php echo $data_gateway->kd_mohon ?>" disabled>
                                                </div>

                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div class="form-input mb-1">
                                                    <label class="form-check-label">Tanggal Pendaftaran</label>
                                                    <input type="date" class="form-control" name="tg_data"
                                                        placeholder="Tanggal Daftar"
                                                        value="<?php echo date('Y-m-d', strtotime($data_gateway->tg_data)) ?>"
                                                        disabled>
                                                    <input type="hidden" class="form-control" name="tg_daftar"
                                                        id="tg_daftar"
                                                        value="<?php echo date('d-m-Y', strtotime($data_gateway->tg_data)) ?>">
                                                </div>
                                            </td>
                                            <td>
                                                <div class="form-input mb-1">
                                                    <label class="form-check-label">Tanggal Faktur / Kwitansi</label>
                                                    <input type="date" class="form-control" name="tg_faktur"
                                                        placeholder="Tanggal Faktur"
                                                        value="<?php echo $data_gateway->tg_faktur != null ? date('Y-m-d', strtotime($data_gateway->tg_faktur)) : date('Y-m-d', strtotime($t_mstkb_induk->tg_faktur)); ?>"
                                                        disabled>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div class="form-input mb-1">
                                                    <label class="form-check-label">No KTP</label>
                                                    <input type="number" class="form-control" pattern="/^-?\d+\.?\d*$/"
                                                        onKeyPress="if(this.value.length==16) return false;"
                                                        name="no_ktp" placeholder="No KTP"
                                                        value="<?php echo $data_gateway->no_ktp ?? $t_mstkb_induk->no_ktp ?? '-'; ?>"
                                                        disabled />
                                                </div>
                                            </td>
                                            <td>
                                                <div class="form-input mb-1">
                                                    <label class="form-check-label">No Kartu Keluarga</label>
                                                    <input type="number" class="form-control" pattern="/^-?\d+\.?\d*$/"
                                                        name="no_kk" placeholder="No Kartu Keluarga"
                                                        value="<?php echo $data_gateway->no_kk ?? $t_mstkb_induk->no_kk ?? '-'; ?>"
                                                        disabled />
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div class="form-input mb-1">
                                                    <label class="form-check-label">Nama</label>
                                                    <input type="text" class="form-control" name="nm_pemilik"
                                                        placeholder="Nama"
                                                        value="<?php echo $data_gateway->nm_pemilik ?? $t_mstkb_induk->nm_pemilik; ?>"
                                                        id="nm_pemilik" disabled />
                                                </div>
                                            </td>
                                            <td>
                                                <div class="form-input mb-1">
                                                    <label class="form-check-label">NO HP</label>
                                                    <input type="text" class="form-control" name="no_hp"
                                                        placeholder="NO HP"
                                                        value="<?php echo $data_gateway->no_hp ?? '-'; ?>" id="no_hp"
                                                        disabled>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div class="form-input mb-1">
                                                    <label class="form-check-label">Wilayah</label>
                                                    <input type="text" class="form-control" name="nm_wilayah"
                                                        placeholder="Wilayah"
                                                        value="<?php echo $data_gateway->nm_wilayah ?? $t_wilayah->nm_wilayah ?>"
                                                        disabled>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="form-input mb-1">
                                                    <label class="form-check-label">Alamat</label>
                                                    <input type="text" class="form-control" name="al_pemilik"
                                                        placeholder="Alamat"
                                                        value="<?php echo $data_gateway->al_pemilik ?? $t_mstkb_induk->al_pemilik; ?>"
                                                        id="al_pemilik" disabled>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>

                            </div>
                        </div>
                        <!-- <div id="data_pemilik" class="tab-pane" role="tabpanel">
                            <div class="row">
                                <h5 class="text-center">DATA PEMILIK</h5>






                            </div>
                        </div> -->

                        <!-- Tab Data Kendaraan -->
                        <div id="data_kendaraan" class="tab-pane" role="tabpanel">
                            <div class="row">
                                <h5 class="text-center">DATA KENDARAAN</h5>
                            </div>
                            <div class="row">
                                <table class="table table-sm">
                                    <tbody>
                                        <tr>
                                            <td colspan="2">
                                                <div class="form-input mb-1">
                                                    <label class="form-check-label">No BPKB</label>
                                                    <input type="text" class="form-control" name="no_bpkb" id="no_bpkb"
                                                        placeholder="No BPKB"
                                                        value="<?php echo $data_gateway->no_bpkb ?? $t_mstkb_induk->no_bpkb; ?>"
                                                        disabled />

                                                </div>
                                            </td>
                                            <td colspan="2">
                                                <div class="form-input mb-1">
                                                    <label class="form-check-label">No STNK</label>
                                                    <input type="text" class="form-control" name="no_stnk" id="no_stnk"
                                                        placeholder="No STNK"
                                                        value="<?php echo $data_gateway->no_stnk ?? $t_mstkb_induk->no_stnk; ?>"
                                                        disabled />
                                                </div>
                                            </td>
                                        <tr>
                                        <tr>
                                            <td>
                                                <div class="form-input mb-1">
                                                    <label class="form-check-label">Jenis Kendaraan</label>
                                                    <input type="text" class="form-control" name="nm_jenis_kb"
                                                        placeholder="Jenis Kendaraan"
                                                        value="<?php echo $data_gateway->nm_jenis_kb ?? $t_jeniskb->nm_jenis_kb; ?>"
                                                        disabled />
                                                    <input type="hidden" class="form-control" name="kd_jenis_kb"
                                                        value="<?php echo $t_jeniskb->kd_jenis_kb; ?>" disabled />
                                                </div>
                                            </td>
                                            <td>
                                                <div class="form-input mb-1">
                                                    <label class="form-check-label">Warna Kendaraan</label>
                                                    <input type="text" class="form-control" name="warna_kb"
                                                        id="warna_kb" placeholder="Warna"
                                                        value="<?php echo $data_gateway->warna_kb ?? $t_mstkb_induk->warna_kb; ?>"
                                                        disabled />
                                                </div>
                                            </td>
                                            <td>
                                                <div class="form-input mb-1">
                                                    <label class="form-check-label">Jumlah Roda</label>
                                                    <input type="text" class="form-control" name="jml_roda"
                                                        placeholder="jumlah roda"
                                                        value="<?php echo $data_gateway->jumlah_roda ?? $t_mstkb_induk->jumlah_roda; ?>"
                                                        disabled />
                                                </div>
                                            </td>
                                            <td>
                                                <div class="form-input mb-1">
                                                    <label class="form-check-label">Seat</label>
                                                    <input type="number" class="form-control" name="jumlah_org"
                                                        placeholder="Seat"
                                                        value="<?php echo $t_mstkb_induk->jumlah_org ?? 0 ?>"
                                                        disabled />
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div class="form-input mb-1">
                                                    <label class="form-check-label">Kode Merek Kendaraan</label>
                                                    <input type="text" class="form-control" name="kd_merek_kb"
                                                        placeholder="Kode Merek"
                                                        value="<?php echo $t_mstkb_induk->kd_merek_kb ?>" disabled>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="form-input mb-1">
                                                    <label class="form-check-label">Merek</label>
                                                    <input type="text" class="form-control" name="nm_merek_kb"
                                                        placeholder="Merek"
                                                        value="<?php echo $data_gateway->nm_merek_kb ?? $t_mstkb_induk->nm_merek_kb; ?>"
                                                        disabled />
                                                </div>
                                            </td>
                                            <td>
                                                <div class="form-input mb-1">
                                                    <label class="form-check-label">Type</label>
                                                    <input type="text" class="form-control" name="nm_model_kb"
                                                        placeholder="Type"
                                                        value="<?php echo $data_gateway->nm_model_kb ?? $t_mstkb_induk->nm_model_kb; ?>"
                                                        disabled />
                                                </div>
                                            </td>
                                            <td>
                                                <div class="form-input mb-1">
                                                    <label class="form-check-label">Jumlah CC</label>
                                                    <input type="text" class="form-control" name="jumlah_cc"
                                                        placeholder="Jumlah CC"
                                                        value="<?php echo $data_gateway->jumlah_cc ?? $t_mstkb_induk->jumlah_cc; ?>"
                                                        disabled />
                                                    <input type="hidden" class="form-control" name="jumlah_sumbu"
                                                        value="<?php echo $data_gateway->jumlah_sumbu ?? $t_mstkb_induk->jumlah_sumbu; ?>"
                                                        disabled />
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="2">
                                                <div class="form-input mb-1">
                                                    <label class="form-check-label">Warna Plat</label>
                                                    <input type="text" class="form-control" name="nm_plat"
                                                        placeholder="Warna Plat"
                                                        value="<?php echo $data_gateway->nm_plat ?? $t_plat->nm_plat ?>"
                                                        disabled>
                                                </div>
                                            </td>
                                            <td colspan="2">
                                                <div class="form-input mb-1">
                                                    <label class="form-check-label">Jenis BBM</label>
                                                    <input type="text" class="form-control" name="nm_bbm"
                                                        placeholder="Jenis BBM"
                                                        value="<?php echo $data_gateway->nm_bbm ?? $t_bbm->nm_bbm ?>"
                                                        disabled>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div class="form-input mb-1">
                                                    <label class="form-check-label">Tahun Buatan</label>
                                                    <input type="number" class="form-control" name="th_buatan"
                                                        placeholder="Thn Buat"
                                                        value="<?php echo $data_gateway->th_buatan ?? $t_mstkb_induk->th_buatan; ?>"
                                                        disabled />
                                                </div>
                                            </td>
                                            <td>
                                                <div class="form-input mb-1">
                                                    <label class="form-check-label">Tahun Rakit</label>
                                                    <input type="text" class="form-control" name="th_rakitan"
                                                        placeholder="Tahun Rakit"
                                                        value="<?php echo $data_gateway->th_rakitan ?? $t_mstkb_induk->th_rakitan; ?>"
                                                        disabled />
                                                </div>
                                            </td>
                                            <td>
                                                <div class="form-input mb-1">
                                                    <label class="form-check-label">No Rangka</label>
                                                    <input type="text" class="form-control" name="no_chasis"
                                                        placeholder="No Rangka"
                                                        value="<?php echo $data_gateway->no_rangka ?? $t_mstkb_induk->no_chasis; ?>"
                                                        disabled />
                                                </div>
                                            </td>
                                            <td>
                                                <div class="form-input mb-1">
                                                    <label class="form-check-label">No Mesin</label>
                                                    <input type="text" class="form-control" name="no_mesin"
                                                        placeholder="No Mesin"
                                                        value="<?php echo $data_gateway->no_mesin ?? $t_mstkb_induk->no_mesin; ?>"
                                                        disabled />
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div class="form-input mb-1">
                                                    <label class="form-check-label">Fungsi</label>
                                                    <input type="text" class="form-control" name="nm_fungsi"
                                                        placeholder="Fungsi"
                                                        value="<?php echo $data_gateway->nm_fungsi ?? $t_fungsikb->nm_fungsi ?>"
                                                        disabled>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="form-input mb-1">
                                                    <label class="form-check-label">Kepemilikan</label>
                                                    <input type="text" class="form-control" name="nm_jen_milik"
                                                        placeholder="Kepemilikan"
                                                        value="<?php echo $t_jen_milik->nm_jen_milik ?>" disabled />
                                                </div>
                                            </td>
                                            <td>
                                                <div class="form-input mb-1">
                                                    <label class="form-check-label">Milik Ke-</label>
                                                    <input type="text" class="form-control" name="milik_ke"
                                                        placeholder="Milik Ke-"
                                                        value="<?php echo $progresif ?? $t_mstkb_induk->milik_ke; ?>"
                                                        disabled>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="form-input mb-1">
                                                    <label class="form-check-label">Kode Tarif Swdkllj</label>
                                                    <input type="text" class="form-control" name="kd_trf_swd"
                                                        placeholder="Swdkllj"
                                                        value="<?php echo $t_trf_swd->kd_trf_swd ?>" disabled>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan='2'>
                                                <div class="form-input mb-1">
                                                    <label class="form-check-label">Masa Berlaku STNK</label>
                                                    <input type="date" class="form-control" name="tg_akhir_stnk"
                                                        placeholder="Sampai" value="<?php echo $tg_akhir_stnk ?>"
                                                        disabled />
                                                    <input type="hidden" class="form-control" name="tg_awal_stnk"
                                                        id="tg_awal_stnk" placeholder="Sampai"
                                                        value="<?php echo $tg_awal_stnk ?>" disabled />
                                                    <input type="hidden" class="form-control"
                                                        name="tg_akhir_stnk_default" id="tg_akhir_stnk_default"
                                                        placeholder="Sampai" value="<?php echo $tg_akhir_stnk ?>"
                                                        disabled />
                                                </div>
                                            </td>
                                            <td>
                                                <div class="form-input mb-1">
                                                    <label class="form-check-label">Masa Berlaku PKB</label>
                                                    <input type="date" class="form-control" name="tg_akhir_pkb"
                                                        placeholder="Sampai" value="<?php echo $tg_akhir_pkb ?>"
                                                        disabled />
                                                    <input type="hidden" class="form-control"
                                                        name="tg_akhir_pkb_default" id="tg_akhir_pkb_default"
                                                        placeholder="Sampai" value="<?php echo $tg_akhir_pkb ?>"
                                                        disabled />
                                                </div>
                                            </td>
                                            <td>
                                                <div class="form-input mb-1">
                                                    <label class="form-check-label">Masa Berlaku Jasa Raharja</label>
                                                    <input type="date" class="form-control" name="tg_akhir_swdkllj"
                                                        placeholder="Sampai"
                                                        onchange="mandatoryValidation('tg_akhir_swdkllj')"
                                                        value="<?php echo $tg_akhir_jr ?>" disabled />
                                                    <input type="hidden" class="form-control"
                                                        name="tg_akhir_swdkllj_default" id="tg_akhir_swdkllj_default"
                                                        placeholder="Sampai"
                                                        onchange="mandatoryValidation('tg_akhir_swdkllj')"
                                                        value="<?php echo $tg_akhir_jr ?>" disabled />
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>


                            </div>
                            <div class="row d-none">
                                <div class="col-3">
                                    <div class="form-input mb-1">
                                        <button type="button" class="btn btn-primary mb-1" data-bs-toggle="modal"
                                            data-bs-target="#modalKodeMerek">Cari Kode Merek</button>
                                    </div>
                                    <!--  Modal Kode merek -->
                                    <div class="modal fade bd-example-modal-lg" id="modalKodeMerek" tabindex="-1"
                                        role="dialog" aria-hidden="true">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Cari Kode Merek</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal">
                                                    </button>
                                                </div>
                                                <div class="modal-body">
                                                    <h4 class="text-center">
                                                        <?php echo $t_mstkb_induk->nm_merek_kb . ", " . $t_mstkb_induk->nm_model_kb . ", " . $t_jeniskb->nm_jenis_kb; ?>
                                                    </h4>
                                                    <div class="basic-form mb-3">
                                                        <form class="contact" name="contact" id="contact" method="post">
                                                            <label class="label" for="merek_kb">Merek</label>
                                                            <input type="text" name="merek_kb" class="form-control"
                                                                id="nm_merek_kb"
                                                                value="<?php echo $data_gateway->nm_merek_kb ?? $t_mstkb_induk->nm_merek_kb ?>">
                                                            <label class="label" for="model_kb">Model/Tipe</label>
                                                            <input type="text" name="model_kb" class="form-control"
                                                                id="nm_model_kb"
                                                                value="<?php echo $data_gateway->nm_model_kb ?? $t_mstkb_induk->nm_model_kb ?>">
                                                            <label class="label" for="enis_kb">Jenis</label>
                                                            <input type="text" name="jenis_kb" class="form-control"
                                                                id="nm_jenis_kb">
                                                        </form>
                                                    </div>
                                                    <div class="mt-3">
                                                        <input class="btn btn-sm btn-primary" type="button" value="Cari"
                                                            id="cari">
                                                        <button type="button" class="btn btn-sm btn-danger"
                                                            data-bs-dismiss="modal"> Batal
                                                        </button>
                                                    </div>
                                                    <div id="koding" class="pt-2"></div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-danger dark"
                                                        data-bs-dismiss="modal">Close</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- End Modal -->
                                </div>
                            </div>
                        </div>


                    </div>
                </div>
                <div class="row">
                    <div class="col d-flex justify-content-center align-items-center p-3">
                        <button class="btn btn-success btn-sm mx-3" type="button" onclick="loadkutipan()"
                            id="btnTetapkan">TETAPKAN</button>
                    </div>
                </div>
                <!-- batas card body -->

            </div>

        </div>
    </div>
</div>
<!-- Batas  -->

<input type="hidden" class="form-control" name="kd_jen_milik"
    value="<?php echo $t_jen_milik->kd_jen_milik ?? $t_mstkb_induk->kd_jen_milik; ?>">
<input type="hidden" class="form-control" name="kd_plat"
    value="<?php echo $t_plat->kd_plat ?? $t_mstkb_induk->kd_plat; ?>">
<input type="hidden" class="form-control" name="kd_fungsi"
    value="<?php echo $t_fungsikb->kd_fungsi ?? $t_mstkb_induk->kd_fungsi; ?>">
<input type="hidden" class="form-control" name="alamat"
    value="<?php echo $data_gateway->al_pemilik ?? $t_mstkb_induk->al_pemilik; ?>">
<input type="hidden" class="form-control" name="kd_wilayah"
    value="<?php echo $t_wilayah->kd_wilayah ?? $t_mstkb_induk->kd_wilayah ?>">
<input type="hidden" class="form-control" name="kd_kec" value="<?php echo $t_mstkb_induk->kd_kec ?? '-' ?>">
<input type="hidden" class="form-control" name="nm_pemilik"
    value="<?php echo $data_gateway->nm_pemilik ?? $t_mstkb_induk->nm_pemilik; ?>">

<input type="hidden" name="rb_bentuk" class="form-control" style="width:150%;" value="tidak" />
<input type="hidden" name="rb_mesin" class="form-control" style="width:150%;" value="tidak" />
<input type="hidden" name="rb_alamat" class="form-control" style="width:150%;" value="tidak" />
<input type="hidden" name="rb_warna" class="form-control" style="width:150%;" value="tidak" />
<input type="hidden" name="rb_sifat" class="form-control" style="width:150%;" value="tidak" />
<input type="hidden" name="jual_beli" class="form-control" style="width:150%;" value="tidak" />
<input type="hidden" name="lelang" class="form-control" style="width:150%;" value="tidak" />
<input type="hidden" name="ganti_nopol" class="form-control" style="width:150%;" value="tidak" />
<div class="row d-none  px-3" id="card_penetapan">
    <div class="col-lg-12">
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title">HASIL PERHITUNGAN PENETAPAN -                                                                     <?php echo $data_gateway->no_polisi ?></h3>
            </div>
            <div class="card-body">
                <div>
                    <table class="table table-striped">
                        <tbody>
                            <tr>
                                <td class="kiri">No Polisi</td>
                                <td class="titik">:</td>
                                <td colspan="3"><?php echo $data_gateway->no_polisi ?></td>
                                <td class="kanan">Tanggal Pendaftaran</td>
                                <td class=" titik ">:</td>
                                <td colspan=" 3 "><span id="tgl-daftar"></span></td>
                            </tr>

                            <tr>
                                <td class="kiri">Nama Pemilik</td>
                                <td class=" titik ">:</td>
                                <td colspan=" 7 "><span id="nama-pemilik"></span></td>
                            </tr>

                            <tr>
                                <td class="kiri">Alamat Pemilik</td>
                                <td class=" titik ">:</td>
                                <td colspan=" 7 "><span id="alamat-pemilik"></span></td>
                            </tr>

                            <tr>
                                <td class="kiri">Kode Pemilik</td>
                                <td class=" titik ">:</td>
                                <td colspan=" 3 "><?php echo $t_jen_milik->nm_jen_milik ?></td>
                                <td class="kanan">Kode Fungsi</td>
                                <td class=" titik ">:</td>
                                <td colspan=" 3 "><?php echo $t_fungsikb->nm_fungsi ?></td>
                            </tr>
                            <tr>
                                <td class="kiri">Merek/Tipe</td>
                                <td class=" titik ">:</td>
                                <td colspan=" 7 ">
                                    <span id="nama-merk-kb"></span> /
                                    <span id="nama-model-kb"></span>
                                </td>
                            </tr>
                            <tr>
                                <td class="kiri">Jenis</td>
                                <td class=" titik ">:</td>
                                <td colspan=" 3 "><span id="nama-jenis-kb"></span>
                                    R<span id="jumlah-roda"></span>
                                </td>
                                <td class="kanan">Seat</td>
                                <td class=" titik ">:</td>
                                <td colspan=" 3 "><span id="jumlah-seat"></span></td>
                            </tr>
                        </tbody>
                        <tr>
                            <td class="kiri">Thn. Buat</td>
                            <td class=" titik ">:</td>
                            <td colspan=" 3 "><span id="tahun-buat"></span></td>
                            <td class="kanan">Thn. Rakitan</td>
                            <td class=" titik ">:</td>
                            <td colspan=" 3 "><span id="tahun-rakit"></span></td>
                        </tr>
                        <tr>
                            <td class="kiri">Warna Kendaraan</td>
                            <td class=" titik ">:</td>
                            <td colspan=" 3 "><span id="warna-kb"></span>
                            </td>
                            <td class="kanan">CC</td>
                            <td class=" titik ">:</td>
                            <td colspan=" 3 "><span id="jumlah-cc"></span></td>
                        </tr>
                        <tr>
                            <td class="kiri">Kode Warna Plat</td>
                            <td class=" titik ">:</td>
                            <td colspan=" 3 "><?php echo $t_plat->nm_plat ?></td>
                            <td class="kanan">Kode BBM</td>
                            <td class=" titik ">:</td>
                            <td colspan=" 3 "><?php echo $t_bbm->nm_bbm ?></td>
                        </tr>
                        <tr>
                            <td class="kiri">Tgl Faktur/Kwit</td>
                            <td class=" titik ">:</td>
                            <td colspan=" 3 ">
                                <span id="tanggal-faktur"></span>
                            </td>
                            <td class="kanan">Tgl Akhir PKB yl.</td>
                            <td class=" titik ">:</td>
                            <td colspan=" 3 "> <span id='tg_akhir_pkb_yl'></span></td>
                        </tr>
                        <tr>
                            <td class="kiri">Tgl Akhir PKB</td>
                            <td class=" titik ">:</td>
                            <td colspan=" 3 ">
                                <span id="tg_akhir_pkb_baru"></span>
                            </td>
                            <td class="kanan">Tgl Akhir SWDKLLJ</td>
                            <td class=" titik ">:</td>
                            <td colspan=" 3 "><span id="tg_akhir_swdkllj"></span></td>
                        </tr>
                        </tbody>
                    </table>
                </div>
                <div class="row">
                    <div class="col">
                        <button type="button" class="btn btn-sm w-100 btn-primary mb-2" data-bs-toggle="modal"
                            data-bs-target="#modal-rincian-pkb">Rincian PKB</button>
                    </div>
                    <div id="modal-rincian-pkb" class="modal fade bd-example-modal-lg" tabindex="-1" aria-hidden="true"
                        style="display: none;">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Rincian PKB</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal">
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <div class="container mt-2">
                                        <div class="card">
                                            <div class="card-body">
                                                <h5 class="card-title">Details</h5>
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <p><strong>No. Transaksi:</strong> <span class='no_trn'></span>
                                                        </p>
                                                        <p><strong>Nilai Jual:</strong> <span class='njkb'></span></p>
                                                        <p><strong>Pemutihan:</strong> <span
                                                                class="is_pemutihan"></span></p>
                                                        <p><strong>Masa PKB:</strong> <span class="masa_pkb"></span></p>
                                                        <p><strong>Jumlah TGK. Kena Opsen:</strong> <span
                                                                class="jml_thn_opsen"></span></p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card mt-2">
                                            <div class="card-header">
                                                <h5 class="card-title">PKB</h5>
                                            </div>
                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="table-responsive">
                                                        <table class="table table-bordered table-striped">
                                                            <thead class="table-light">
                                                                <tr>
                                                                    <th>Tunggakan</th>
                                                                    <th>Pokok</th>
                                                                    <th>Denda</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td>Berjalan</td>
                                                                    <td id="pkb-pok-0"></td>
                                                                    <td id="pkb-den-0"></td>
                                                                </tr>
                                                                <?php for ($i = 1; $i <= 5; $i++) {?>
                                                                <tr>
                                                                    <td>Tgk. Ke-<?php echo $i ?></td>
                                                                    <td id="pkb-pok-<?php echo $i; ?>"></td>
                                                                    <td id="pkb-den-<?php echo $i; ?>"></td>
                                                                </tr>
                                                                <?php }?>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="card mt-2">
                                            <div class="card-header">
                                                <h5 class="card-title">Opsen PKB</h5>
                                            </div>
                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="table-responsive">
                                                        <table class="table table-bordered table-striped ">
                                                            <thead class="table-light">
                                                                <tr>
                                                                    <th>Tunggakan</th>
                                                                    <th>Pokok</th>
                                                                    <th>Denda</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td>Berjalan</td>
                                                                    <td id="opsen-pkb-pok-0"></td>
                                                                    <td id="opsen-pkb-den-0"></td>
                                                                </tr>
                                                                <?php for ($i = 1; $i <= 5; $i++) {?>
                                                                <tr>
                                                                    <td>Tgk. Ke-<?php echo $i ?></td>
                                                                    <td id="opsen-pkb-pok-<?php echo $i; ?>"></td>
                                                                    <td id="opsen-pkb-den-<?php echo $i; ?>"></td>
                                                                </tr>
                                                                <?php }?>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="card mt-2">
                                            <div class="card-header">
                                                <h5 class="card-title">SWDKLLJ</h5>
                                            </div>
                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="table-responsive">
                                                        <table class="table table-bordered table-striped">
                                                            <thead class="table-light">
                                                                <tr>
                                                                    <th>Tunggakan</th>
                                                                    <th>Pokok</th>
                                                                    <th>Denda</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td>Berjalan</td>
                                                                    <td id="swd-pok-0"></td>
                                                                    <td id="swd-den-0"></td>
                                                                </tr>
                                                                <?php for ($i = 1; $i <= 4; $i++) {?>
                                                                <tr>
                                                                    <td>Tgk. Ke-<?php echo $i ?></td>
                                                                    <td id="swd-pok-<?php echo $i; ?>"></td>
                                                                    <td id="swd-den-<?php echo $i; ?>"></td>
                                                                </tr>
                                                                <?php }?>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>



                                    </div>

                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-danger light"
                                            data-bs-dismiss="modal">Close</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div id="kutipan" style="display:none;">
                            <div class="row d-flex justify-content-center">
                                <div class="col">
                                    <table class="table m-0 p-0 table-striped" border="1">
                                        <thead class="thead-dark text-white">
                                            <tr class="bg-dark">
                                                <th>KETERANGAN</th>
                                                <th class="text-right">POKOK</th>
                                                <th class="text-right">DENDA</th>
                                                <th class="text-right">TOTAL</th>
                                            </tr>
                                        </thead>
                                        <tbody class="m-0 p-0">
                                            <tr>
                                                <th>BBNKB</th>
                                                <td class="text-right">0</td>
                                                <td class="text-right">0</td>
                                                <td class="text-right">0</td>
                                            </tr>
                                            <tr>
                                                <th>PKB</th>
                                                <td class="text-right"><span id="pokok_pkb"></span></td>
                                                <td class="text-right"><span id="denda_pkb"></span></td>
                                                <td class="text-right"><span id="total_pkb"></span></td>
                                            </tr>
                                            <tr>
                                                <th>SWDKLLJ</th>
                                                <td class="text-right"><span id="pokok_swd"></span></td>
                                                <td class="text-right"><span id="denda_swd"></span></td>
                                                <td class="text-right"><span id="total_swd"></span></td>
                                            </tr>
                                            <tr>
                                                <th>Opsen PKB</th>
                                                <td class="text-right"><span id="pokok_opsen_pkb"></span></td>
                                                <td class="text-right"><span id="denda_opsen_pkb"></span></td>
                                                <td class="text-right"><span id="total_opsen_pkb"></span></td>
                                            </tr>

                                            <tr class="bg-dark text-white">
                                                <th class="text-white">JUMLAH</th>
                                                <td class="text-white text-right"><b><span id="total_pokok"></span></b>
                                                </td>
                                                <td class="text-white text-right"><b><span id="total_denda"></span></b>
                                                </td>
                                                <td class="text-white text-right"><b><span
                                                            id="total_seluruh"></span></b>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="row d-flex mt-2 ">
                                <form action="<?php echo base_url() ?>samkelopsen/bayar" method="post" id='form-cetak'>
                                    <label class=" form-label py-0 m-0 small" for="metode_bayar">
                                        <b>Metode Pembayaran</b><span class="text-danger">*</span>
                                    </label>
                                    <div class="row">
                                        <div class="col-md" id="selectColumn">
                                            <select class="default-select form-control wide mb-3" name="metode_bayar"
                                                id="metode_bayar">
                                                <!-- <option selected value="null">Pilih Metode Pembayaran</option> -->
                                                <option value="tunai">Tunai</option>
                                                <option value="qris" disabled>Non Tunai (QRIS) (SEDANG TIDAK TERSEDIA)
                                                </option>
                                            </select>
                                        </div>
                                        <div class="col-md w-100" id="buttonColumn" style="display: none;">
                                            <button id="generateQRISButton" type="button"
                                                class="btn btn-primary w-100 mb-4">Generate
                                                QRIS</button>
                                        </div>
                                    </div>
                                    <div style="display:none;" id="card-qris" class="text-center mt-2">
                                        <div class="position-relative">
                                            <img src="<?php echo base_url('images') ?>/qris_logo.png"
                                                class="img-fluid mx-auto mb-1 logo-qris" alt="Logo QRIS">
                                            <!-- <button
                                            class="btn btn-sm btn-primary position-absolute top-50 end-0 translate-middle-y"
                                            type="button" id="printQrButton">Cetak QR</button> -->
                                        </div>

                                        <div class="d-flex justify-content-center">
                                            <img src="" class="img-fluid h-25 w-25" id="qrcode" alt="...">
                                        </div>

                                        <h1 class="mt-3">
                                            <small><span id="jumlah_bayar"></span></small>
                                        </h1>

                                        <div class="mt-2">
                                            <p class="my-0">Silahkan Scan QR Code di atas untuk melakukan pembayaran
                                            </p>
                                            <p class="my-0">QR Code berlaku hingga <b><span id="batas_bayar"></span></b>
                                            </p>
                                        </div>
                                    </div>
                                    <input type="hidden" id='no_trn' name="no_trn" />
                                    <input type="hidden" id="no_urut_trn" name="no_urut_trn" />
                                    <input type="hidden" id='nomor_notice' name="nomor_notice" />
                                    <input type="hidden" id='nopol' name="nopol" />
                                    <input type="hidden" name="tg_bayar" id="tg_bayar"
                                        value="<?php echo date('Y-m-d'); ?>">
                                    <input type="hidden" name="kd_lokasi" id="kd_lokasi"
                                        value="<?php echo $this->session->userdata('kd_lokasi') ?>">
                                    <input type="hidden" name="tg_awal_pkb_baru" id="tg_awal_pkb_baru">
                                    <input type="hidden" name="tg_akhir_pkb_baru" id="tg_akhir_pkb_baru">
                                    <input type="hidden" name="tg_awal_jr_baru" id="tg_awal_jr_baru">
                                    <input type="hidden" name="tg_akhir_jr_baru" id="tg_akhir_jr_baru">
                                    <input type="hidden" name="tgl_daftar" id="tgl_daftar">
                                    <input type="hidden" name="tg_daftar" id="tg_daftar">
                                    <input type="hidden" name="tg_tetap" id="tg_tetap">
                                    <input type="hidden" name="kd_wilayah" id="kd_wilayah">
                                    <input type="hidden" id="jml_total" name="jml_total" />
                                    <input type="hidden" id="jml_tetap" name="jml_tetap" />
                                    <input type="hidden" id="crc" name="crc" />
                                    <input type="hidden" id="bts_bayar" name="bts_bayar" />


                                    <button class="btn btn-sm btn-success w-100 mb-2 " type="submit"
                                        id='btn-bayar'>Bayar
                                        dan Cetak
                                        Notice</button>
                                </form>

                            </div>
                        </div>


                    </div>




                </div>
                </ div>

                </ div>
            </div>
