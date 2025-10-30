<div class="row page-titles">
    <ol class="breadcrumb ">
        <li class="breadcrumb-item active"><a href="<?=base_url()?>">Home</a></li>
        <li class="breadcrumb-item"><a href="javascript:void(0)">Laporan</a></li>
    </ol>
</div>




<div class="col px-3">
    <div class="card">
        <div class="card-header">
            <h4 class="card-title">Rekapitulasi Penerimaan Opsen Harian <?=$tanggal?></h4>
            <form action="<?=base_url()?>RekapitulasiPenerimaanOpsenHarian/cetakLaporan" method="post" target="_blank">
                <input type="hidden" id="tanggal" name="tanggal" value="<?=$tanggal?>">
                <button type="submit" class="btn btn-sm btn-primary">CETAK</button>
            </form>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-responsive-md table-striped">
                    <thead>
                        <tr>
                            <th style="width:50px;"><strong>No</strong></th>
                            <th><strong>Nama Wilayah</strong></th>
                            <!-- <th><strong>Opsen BBNKB Pokok</strong></th>
                            <th><strong>Opsen BBNKB Denda</strong></th> -->
                            <th><strong>Opsen PKB Pokok</strong></th>
                            <th><strong>Opsen PKB Denda</strong></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 0;foreach ($data_penerimaan_opsen as $row) {?>
                        <?php $i++?>
                        <tr>
                            <td><strong><?=$i?></strong></td>
                            <td><?=$row->kd_wilayah?> - <?=$row->nm_wilayah?></td>
                            <!-- <td><?=number_format($row->opsen_bbn_pokok, 0)?></td>
                            <td><?=number_format($row->opsen_bbn_denda, 0)?></td> -->
                            <td><?=number_format($row->opsen_pkb_pokok, 0)?></td>
                            <td><?=number_format($row->opsen_pkb_denda, 0)?></td>
                        </tr>
                        <?php }?>
                        <tr>
                            <td colspan="2" class="text-center"><strong>JUMLAH TOTAL</strong></td>
                            <!-- <td><strong><?=number_format($total_seluruh['opsen_bbn_pokok'], 0)?> </strong></td>
                            <td><strong><?=number_format($total_seluruh['opsen_bbn_denda'], 0)?> </strong></td> -->
                            <td><strong><?=number_format($total_seluruh['opsen_pkb_pokok'], 0)?> </strong></td>
                            <td><strong><?=number_format($total_seluruh['opsen_pkb_denda'], 0)?> </strong></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
