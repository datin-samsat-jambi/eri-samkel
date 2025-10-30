<style>
.table th,
.table td {
    border-color: #EEEEEE;
    padding: 0px 0px;
}

.text-right {
    text-align: right;
}

.text-center {
    text-align: center;
}
</style>

<!-- Awal -->
<div class="row px-3 mt-3" id="card_penetapan">
    <div class="col-lg-12">
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title">HASIL PENETAPAN - <?=$no_polisi?></h3>
            </div>
            <div class="card-body">
                <div>
                    <table class="table table-striped">
                        <tbody>
                            <tr>
                                <td class="kiri">No Polisi</td>
                                <td class="titik">:</td>
                                <td colspan="3"><?=$no_polisi?></td>
                                <td class="kanan">Tanggal Pendaftaran</td>
                                <td class=" titik ">:</td>
                                <td colspan=" 3 "><?=date('d/m/Y', strtotime($tg_daftar))?></td>
                            </tr>

                            <tr>
                                <td class="kiri">Nama Pemilik</td>
                                <td class=" titik ">:</td>
                                <td colspan=" 7 ">
                                    <?=$nm_pemilik?></td>
                            </tr>

                            <tr>
                                <td class="kiri">Alamat Pemilik</td>
                                <td class=" titik ">:</td>
                                <td colspan=" 7 ">
                                    <?=$al_pemilik?></td>
                            </tr>

                            <tr>
                                <td class="kiri">Kode Pemilik</td>
                                <td class=" titik ">:</td>
                                <td colspan=" 3 "><?=$nm_jen_milik?></td>
                                <td class="kanan">Kode Fungsi</td>
                                <td class=" titik ">:</td>
                                <td colspan=" 3 "><?=$nm_fungsi?></td>
                            </tr>
                            <tr>
                                <td class="kiri">Merek/Tipe</td>
                                <td class=" titik ">:</td>
                                <td colspan=" 7 ">
                                    <?=$nm_merek_kb?> /
                                    <?=$nm_model_kb?> </td>
                            </tr>
                            <tr>
                                <td class="kiri">Jenis</td>
                                <td class=" titik ">:</td>
                                <td colspan=" 3 "><?=$nm_jenis_kb?> R<?=$jumlah_roda?> </td>
                                <td class="kanan">Seat</td>
                                <td class=" titik ">:</td>
                                <td colspan=" 3 "><?=$jumlah_org?></td>
                            </tr>
                        </tbody>
                        <tbody>
                            <tr>
                                <td class="kiri">Thn. Buat</td>
                                <td class=" titik ">:</td>
                                <td colspan=" 3 "><?=$th_buatan?></td>
                                <td class="kanan">Thn. Rakitan</td>
                                <td class=" titik ">:</td>
                                <td colspan=" 3 ">
                                    <?=$th_rakitan?></td>
                            </tr>
                            <tr>
                                <td class="kiri">Warna Kendaraan</td>
                                <td class=" titik ">:</td>
                                <td colspan=" 3 "><?=$warna_kb?> </td>
                                <td class="kanan">CC</td>
                                <td class=" titik ">:</td>
                                <td colspan=" 3 ">
                                    <?=$jumlah_cc?></td>
                            </tr>
                            <tr>
                                <td class="kiri">Kode Warna Plat</td>
                                <td class=" titik ">:</td>
                                <td colspan=" 3 "><?=$nm_plat?></td>
                                <td class="kanan">Kode BBM</td>
                                <td class=" titik ">:</td>
                                <td colspan=" 3 "><?=$nm_bbm?></td>
                            </tr>
                            <tr>
                                <td class="kiri">Tgl Faktur/Kwit</td>
                                <td class=" titik ">:</td>
                                <td colspan=" 3 ">
                                    <?=date('d/m/Y', strtotime($tg_faktur))?> </td>
                                <td class="kanan">Tgl Akhir PKB yl.</td>
                                <td class=" titik ">:</td>
                                <td colspan=" 3 "> <?=date('d/m/Y', strtotime($tg_akhir_pkb_baru))?></td>
                            </tr>
                            <tr>
                                <td class="kiri">Tgl Akhir PKB</td>
                                <td class=" titik ">:</td>
                                <td colspan=" 3 ">
                                    <?=date('d/m/Y', strtotime($tg_akhir_pkb_baru))?> </td>
                                <td class="kanan">Tgl. Akhir SWDKLLJ</td>
                                <td class=" titik ">:</td>
                                <td colspan=" 3 "> <?=date('d/m/Y', strtotime($tg_akhir_swdkllj))?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="row">
                    <div id="kutipan" style="display: block;">
                        <div class="row d-flex justify-content-center">
                            <div class="col">

                                <table class="table m-0 p-0 table-striped" border="1">
                                    <thead class="thead-dark text-white">
                                        <tr class="bg-dark">
                                            <th width="100" class="text-center">KETERANGAN</th>
                                            <th class="text-right">POKOK</th>
                                            <th class="text-right">DENDA</th>
                                            <th class="text-right">TOTAL</th>
                                        </tr>
                                    </thead>
                                    <tbody class="m-0 p-0">
                                        <tr>
                                            <th>BBNKB</th>
                                            <td class="text-right"><?=number_format($pokok_bbnkb, 0, ',', '.')?> </td>
                                            <td class="text-right"><?=number_format($denda_bbnkb, 0, ',', '.')?></td>
                                            <td class="text-right">
                                                <?=number_format($pokok_bbnkb + $denda_bbnkb, 0, ',', '.')?></td>
                                        </tr>
                                        <tr>
                                            <th>PKB</th>
                                            <td class="text-right"><?=number_format($pokok_pkb, 0, ',', '.')?> </td>
                                            <td class="text-right"><?=number_format($denda_pkb, 0, ',', '.')?></td>
                                            <td class="text-right">
                                                <?=number_format($pokok_pkb + $denda_pkb, 0, ',', '.')?></td>
                                        </tr>
                                        <tr>
                                            <th>SWDKLLJ</th>
                                            <td class="text-right"><?=number_format($pokok_swd, 0, ',', '.')?></td>
                                            <td class="text-right"><?=number_format($denda_swd, 0, ',', '.')?></td>
                                            <td class="text-right">
                                                <?=number_format($pokok_swd + $denda_swd, 0, ',', '.')?></td>
                                        </tr>
                                        <tr>
                                            <th>ADM STNK</th>
                                            <td class="text-right"><?=number_format($adm_stnk, 0, ',', '.')?></td>
                                            <td class="text-right"></td>
                                            <td class="text-right"><?=number_format($adm_stnk, 0, ',', '.')?></td>
                                        </tr>
                                        <tr>
                                            <th>ADM TNKB</th>
                                            <td class="text-right"><?=number_format($adm_tnkb, 0, ',', '.')?></td>
                                            <td class="text-right"></td>
                                            <td class="text-right"><?=number_format($adm_tnkb, 0, ',', '.')?></td>
                                        </tr>
                                        <tr>
                                            <th>IWKBU</th>
                                            <td class="text-right"><?=number_format($pokok_iwkbu, 0, ',', '.')?></td>
                                            <td class="text-right"><?=number_format($denda_iwkbu, 0, ',', '.')?></td>
                                            <td class="text-right">
                                                <?=number_format($pokok_iwkbu + $denda_iwkbu, 0, ',', '.')?></td>
                                        </tr>
                                        <tr>
                                            <th>JUMLAH</th>
                                            <td class="text-right"><b><?=number_format($total_pokok, 0, ',', '.')?></b>
                                            </td>
                                            <td class="text-right"><b><?=number_format($total_denda, 0, ',', '.')?></b>
                                            </td>
                                            <td class="text-right">
                                                <b><?=number_format($total_seluruh, 0, ',', '.')?></b>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="row d-flex justify-content-center align-items-center mt-4">
                            <form id="form-batal-penetapan"
                                action="<?=base_url('pembatalanprosespenetapan/batalkanPenetapan')?>" method="post">
                                <input type="hidden" name="no_trn" value="<?=$no_trn?>">
                                <input type="hidden" name="no_polisi" value="<?=$no_polisi?>">
                                <div class="text-center">
                                    <!-- Center the button -->
                                    <button type="submit" class="btn btn-danger mb-2 w-full" id="btn-batal">BATALKAN
                                        PENETAPAN</button>
                                </div>
                            </form>

                        </div>
                    </div>
                </div>
            </div>


        </div>
    </div>
</div>