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
<div class="row px-3" id="card_penetapan">
    <div class="col-lg-12">
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title">HASIL PERHITUNGAN PENETAPAN -                                                                     <?php echo $t_trnkb->no_polisi ?></h3>
            </div>
            <div class="card-body">
                <div>
                    <table class="table table-striped">
                        <tbody>
                            <tr>
                                <td class="kiri">No Polisi</td>
                                <td class="titik">:</td>
                                <td colspan="3"><?php echo $t_trnkb->no_polisi ?></td>
                                <td class="kanan">Tanggal Pendaftaran</td>
                                <td class=" titik ">:</td>
                                <td colspan=" 3 "><span id="tgl-daftar"><?php echo $t_trnkb->tg_daftar ?></span></td>
                            </tr>

                            <tr>
                                <td class="kiri">Nama Pemilik</td>
                                <td class=" titik ">:</td>
                                <td colspan=" 7 "><span id="nama-pemilik"><?php echo $t_trnkb->nm_pemilik ?></span></td>
                            </tr>

                            <tr>
                                <td class="kiri">Alamat Pemilik</td>
                                <td class=" titik ">:</td>
                                <td colspan=" 7 "><span id="alamat-pemilik"><?php echo $t_trnkb->al_pemilik ?></span>
                                </td>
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
                                <td colspan="3">
                                    <span id="nama-merk-kb"><?php echo $t_trnkb->nm_merek_kb ?></span> /
                                    <span id="nama-model-kb"><?php echo $t_trnkb->nm_model_kb ?></span>
                                </td>
                                <td class="kanan">Roda</td>
                                <td class=" titik ">:</td>
                                <td colspan=" 3 "><span id="jumlah-roda"><?php echo $t_trnkb->jumlah_roda ?></span></td>
                            </tr>
                            <tr>
                                <td class="kiri">Jenis</td>
                                <td class=" titik ">:</td>
                                <td colspan=" 3 "><span id="nama-jenis-kb"><?php echo $t_trnkb->nm_jenis_kb ?></span>
                                </td>
                                <td class="kanan">Seat</td>
                                <td class=" titik ">:</td>
                                <td colspan=" 3 "><span id="jumlah-seat"><?php echo $t_trnkb->jumlah_org ?></span></td>
                            </tr>
                        </tbody>
                        <tr>
                            <td class="kiri">Thn. Buat</td>
                            <td class=" titik ">:</td>
                            <td colspan=" 3 "><span id="tahun-buat"><?php echo $t_trnkb->th_buatan ?></span></td>
                            <td class="kanan">Thn. Rakitan</td>
                            <td class=" titik ">:</td>
                            <td colspan=" 3 "><span id="tahun-rakit"><?php echo $t_trnkb->th_rakitan ?></span></td>
                        </tr>
                        <tr>
                            <td class="kiri">Warna Kendaraan</td>
                            <td class=" titik ">:</td>
                            <td colspan=" 3 "><span id="warna-kb"><?php echo $t_trnkb->warna_kb ?></span>
                            </td>
                            <td class="kanan">CC</td>
                            <td class=" titik ">:</td>
                            <td colspan=" 3 "><span id="jumlah-cc"><?php echo $t_trnkb->jumlah_cc ?></span></td>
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
                                <span id="tanggal-faktur"><?php echo $t_trnkb->tg_faktur ?></span>
                            </td>
                            <td class="kanan">Tgl Akhir PKB yl.</td>
                            <td class=" titik ">:</td>
                            <td colspan=" 3 "> <span id='tg_akhir_pkb_yl'><?php echo $t_trnkb->tg_awal_pkb ?></span>
                            </td>
                        </tr>
                        <tr>
                            <td class="kiri">Tgl Akhir PKB</td>
                            <td class=" titik ">:</td>
                            <td colspan=" 3 ">
                                <span id="tg_akhir_pkb_baru"><?php echo $t_trnkb->tg_akhir_pkb ?></span>
                            </td>
                            <td class="kanan">Tgl Akhir SWDKLLJ</td>
                            <td class=" titik ">:</td>
                            <td colspan=" 3 "><span id="tg_akhir_swdkllj"><?php echo $t_trnkb->tg_akhir_jr ?></span>
                            </td>
                        </tr>
                        </tbody>
                    </table>
                </div>
                <div class="row">
                    <div class="row">
                        <div id="kutipan">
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
                                                <td class="text-right"><span
                                                        id="pokok_pkb"><?php echo $bea_pkb_pok ?></span>
                                                </td>
                                                <td class="text-right"><span
                                                        id="denda_pkb"><?php echo $bea_pkb_den ?></span>
                                                </td>
                                                <td class="text-right"><span
                                                        id="total_pkb"><?php echo $bea_pkb ?></span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th>SWDKLLJ</th>
                                                <td class="text-right"><span
                                                        id="pokok_swd"><?php echo $bea_swdkllj_pok ?></span>
                                                </td>
                                                <td class="text-right"><span
                                                        id="denda_swd"><?php echo $bea_swdkllj_den ?></span>
                                                </td>
                                                <td class="text-right"><span
                                                        id="total_swd"><?php echo $bea_swdkllj ?></span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th>Opsen PKB</th>
                                                <td class="text-right"><span
                                                        id="pokok_opsen_pkb"><?php echo $bea_opsen_pkb_pok ?></span>
                                                </td>
                                                <td class="text-right"><span
                                                        id="denda_opsen_pkb"><?php echo $bea_opsen_pkb_den ?></span>
                                                </td>
                                                <td class="text-right"><span
                                                        id="total_opsen_pkb"><?php echo $bea_opsen_pkb ?></span></td>
                                            </tr>

                                            <tr class="bg-dark text-white">
                                                <th class="text-white">JUMLAH</th>
                                                <td class="text-white text-right"><b><span
                                                            id="total_pokok"><?php echo $total_pokok ?></span></b>
                                                </td>
                                                <td class="text-white text-right"><b><span
                                                            id="total_denda"><?php echo $total_denda ?></span></b>
                                                </td>
                                                <td class="text-white text-right"><b><span
                                                            id="total_seluruh"><?php echo $total_penetapan ?></span></b>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="row d-flex mt-2 ">
                                <form action="<?php echo base_url() ?>CetakUlang/cetak" method="post" id='form-cetak'
                                    enctype="multipart/form-data">
                                    <label class="form-label"><b>Alasan Cetak Ulang <span
                                                class="text-danger">*</span></b></label>
                                    <textarea class="form-control" rows="2" name="keterangan" id="keterangan"
                                        style="height: 100px;" required></textarea>
                                    <label class="form-label"><b>Lampiran </b></label>
                                    <input type="file" class="form-file-input form-control " name="lampiran"
                                        id="lampiran" accept="image/*">
                                    <input type="hidden" id='nomor_notice' value=<?php echo $no_notice_baru ?>
                                        name="nomor_notice" />
                                    <input type="hidden" id='nopol' name="nopol"
                                        value="<?php echo $t_trnkb->no_polisi ?>" />
                                    <button class="btn btn-sm btn-success w-100 mb-2 mt-2 " type="submit"
                                        id='btn-bayar'>Cetak Ulang</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
