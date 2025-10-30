<div class="row page-titles">
    <ol class="breadcrumb ">
        <li class="breadcrumb-item active"><a href="<?php echo base_url() ?>">Home</a></li>
        <li class="breadcrumb-item"><a href="javascript:void(0)">Laporan</a></li>
    </ol>
</div>




<div class="col px-3">
    <div class="card">
        <div class="card-header">
            <h4 class="card-title">Daftar Penerimaan Harian PKB dan BBNKB Tanggal                                                                                  <?php echo $tanggal ?></h4>
            <form action="<?php echo base_url() ?>LaporanPenerimaanHarian/cetakLaporan" method="post" target="_blank">
                <input type="hidden" id="tanggal" name="tanggal" value="<?php echo $tanggal ?>">
                <input type="hidden" id="jenis" name="jenis" value="<?php echo $jenis ?>">
                <input type="hidden" id="kd_wilayah" name="kd_wilayah" value="<?php echo $kd_wilayah ?>">
                <button type="submit" class="btn btn-sm btn-primary">CETAK</button>
            </form>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-responsive-md table-striped">
                    <thead>
                        <tr>
                            <th style="width:50px;"><strong>No</strong></th>
                            <th><strong>NO. SKPD</strong></th>
                            <th><strong>NO. POLISI</strong></th>
                            <th><strong>Kd Wilayah</strong></th>
                            <th><strong>TGL. BAYAR</strong></th>
                            <th><strong>TGL. AWAL PKB</strong></th>
                            <th><strong>TGL. AKHIR PKB</strong></th>
                            <th><strong>Kode Mohon</strong></th>
                            <!-- <th><strong>BBNKB Pokok</strong></th>
                            <th><strong>BBNKB Denda</strong></th> -->
                            <th><strong>PKB Pokok</strong></th>
                            <th><strong>PKB Denda</strong></th>
                            <th><strong>SWDKLLJ Pokok</strong></th>
                            <th><strong>SWDKLLJ Denda</strong></th>
                            <!-- <th><strong>Opsen BBNKB Pokok</strong></th>
                            <th><strong>Opsen BBNKB Denda</strong></th> -->
                            <th><strong>Opsen PKB Pokok</strong></th>
                            <th><strong>Opsen PKB Denda</strong></th>
                            <th><strong>Metode Bayar</strong></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 0;foreach ($data_penerimaan as $row) {?>
<?php $i++?>
                        <tr>
                            <td><strong><?php echo $i ?></strong></td>
                            <td><?php echo $row->no_noticepp ?></td>
                            <td><?php echo $row->no_polisi ?></td>
                            <td><?php echo $row->kd_wilayah ?></td>
                            <td><?php echo $row->tg_bayar ?></td>
                            <td><?php echo $row->tg_awal_pkb ?></td>
                            <td><?php echo $row->tg_akhir_pkb ?></td>
                            <td><?php echo $row->kd_mohon ?></td>
                            <!-- <td><?php echo number_format($row->bbn_pokok, 0) ?></td>
                            <td><?php echo number_format($row->bbn_denda, 0) ?></td> -->
                            <td><?php echo number_format($row->pkb_pokok, 0) ?></td>
                            <td><?php echo number_format($row->pkb_denda, 0) ?></td>
                            <td><?php echo number_format($row->swd_pokok, 0) ?></td>
                            <td><?php echo number_format($row->swd_denda, 0) ?></td>

                            <!-- <td><?php echo number_format($row->opsen_bbn_pokok, 0) ?></td>
                            <td><?php echo number_format($row->opsen_bbn_denda, 0) ?></td> -->

                            <td><?php echo number_format($row->opsen_pkb_pokok, 0) ?></td>
                            <td><?php echo number_format($row->opsen_pkb_denda, 0) ?></td>
                            <td><?php echo $row->metode_bayar ?></td>
                        </tr>
                        <?php }?>
                        <tr>
                            <td colspan="8" rowspan='2' class="text-center"><strong>JUMLAH TOTAL</strong></td>
                            <td><strong><?php echo number_format($total_seluruh['pkb_pokok'], 0) ?> </strong></td>
                            <td><strong><?php echo number_format($total_seluruh['pkb_denda'], 0) ?> </strong></td>
                            <td><strong><?php echo number_format($total_seluruh['swd_pokok'], 0) ?> </strong></td>
                            <td><strong><?php echo number_format($total_seluruh['swd_denda'], 0) ?> </strong></td>
                            <td><strong><?php echo number_format($total_seluruh['opsen_pkb_pokok'], 0) ?> </strong></td>
                            <td><strong><?php echo number_format($total_seluruh['opsen_pkb_denda'], 0) ?> </strong></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td colspan="6" style="text-align:center;font-weight:bold">
                                <?php echo
                                    number_format($total_seluruh['pkb_pokok'] +
                                        $total_seluruh['pkb_denda'] +
                                        $total_seluruh['swd_pokok'] +
                                        $total_seluruh['swd_denda'] +
                                        $total_seluruh['opsen_pkb_pokok'] +
                                        $total_seluruh['opsen_pkb_denda'], 0);
                                ?>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
