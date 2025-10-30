<div class="row page-titles">
    <ol class="breadcrumb ">
        <li class="breadcrumb-item active"><a href="<?php echo base_url() ?>">Home</a></li>
        <li class="breadcrumb-item"><a href="javascript:void(0)">Laporan</a></li>
    </ol>
</div>
<div class="col px-3">
    <div class="card">
        <div class="card-header">
            <h4 class="card-title">REKAPITULASI PENERIMAAN HARIAN                                                                  <?php echo $tanggal ?> PADA
                <?php echo $t_lokasi->nm_lokasi ?></h4>
            <form action="<?php echo base_url() ?>RekapitulasiPenerimaanHarian/cetakLaporan" method="post"
                target="_blank">
                <input type="hidden" id="tanggal" name="tanggal" value="<?php echo $tanggal ?>">
                <button type="submit" class="btn btn-sm btn-primary">CETAK</button>
            </form>
        </div>
        <div class="card-body">
            <table class="ml-5 pl-5 ">
                <tbody>
                    <tr>
                        <td colspan="6">
                            <strong>A. PKB</strong>
                        </td>
                    </tr>
                    <tr>
                        <td width="20px"></td>
                        <td width="20px">1.</td>
                        <td width="400px">POKOK PKB</td>
                        <td>Rp.</td>
                        <td style="text-align: right;padding-right:10px" ;">
                            <?php echo number_format($data_rekap['pkb_pok'], 0) ?></td>
                        <td width="100px">
                            (                              <?php echo number_format($data_rekap['wp_pkb_pok'], 0) ?> )
                        </td>
                    </tr>
                    <tr>
                        <td></td>
                        <td>2.</td>
                        <td>DENDA PKB</td>
                        <td>Rp.</td>
                        <td style="text-align: right;padding-right:10px""><?php echo number_format($data_rekap['pkb_den'], 0) ?></td>
	                            <td>(	                                 	                                 	                                  <?php echo number_format($data_rekap['wp_pkb_den'], 0) ?> )</td>
	                </tr>
	                <tr cellpadding=" 0" cellspacing="0" class="p-0 m-0" height="5px">
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td style="text-align: right;padding-right:10px"">------------------</td>
	                            <td></td>
	                        </tr>
	                        <tr>
	                            <td></td>
	                            <td></td>
	                            <td><strong>*** TOTAL PKB ***</strong></td>
	                            <td>Rp.</td>
	                            <td style=" text-align: right;padding-right:10px"">
                            <?php echo number_format($total_pkb, 0) ?></td>
                    </tr>
                    <tr height="15px">
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                    <tr>
                        <td colspan="6">
                            <strong>B. Opsen PKB</strong>
                        </td>
                    </tr>
                    <tr>
                        <td></td>
                        <td width="20px">1.</td>
                        <td>Opsen PKB Pokok</td>
                        <td>Rp.</td>
                        <td style="text-align: right;padding-right:10px">
                            <strong>
                                <?php echo number_format($data_rekap['opsen_pkb_pok'] + $data_rekap['tgk_opsen_pkb_pok'], 0) ?>
                            </strong>
                        </td>
                        <td width=" 50px"></td>
                    </tr>
                    <?php $i = 0;foreach ($data_penerimaan_opsen as $row) {?>
<?php $i++?>
                    <tr>
                        <td></td>
                        <td></td>
                        <td><?php echo $row->kd_wilayah ?> -<?php echo $row->nm_wilayah ?></td>
                        <td>Rp.</td>
                        <td style="text-align: right;padding-right:10px">
                            <?php echo number_format($row->opsen_pkb_pokok, 0) ?>
                        </td>
                    </tr>
                    <?php }?>

                    <tr height="10px">
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                    <tr>
                        <td></td>
                        <td>2.</td>
                        <td>Opsen PKB Denda</td>
                        <td>Rp.</td>
                        <td style="text-align: right;padding-right:10px;">
                            <strong><?php echo number_format($data_rekap['opsen_pkb_den'] + $data_rekap['tgk_opsen_pkb_den'], 0) ?>
                            </strong>
                        </td>
                        <td>
                        </td>
                    </tr>

                    <?php $i = 0;foreach ($data_penerimaan_opsen as $row) {?>
<?php $i++?>
                    <tr>
                        <td></td>
                        <td></td>
                        <td><?php echo $row->kd_wilayah ?> -<?php echo $row->nm_wilayah ?></td>
                        <td>Rp.</td>
                        <td style=" text-align: right;padding-right:10px">
                            <?php echo number_format($row->opsen_pkb_denda, 0) ?>
                        </td>
                    </tr>
                    <?php }?>

                    <tr cellpadding=" 0" cellspacing="0" class="p-0 m-0" height="5px">
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td style="text-align: right;padding-right:10px"">------------------</td>
	                            <td></td>
	                </tr>
	            	<tr>
	                    <td></td>
	                    <td></td>
	                    <td><strong>*** TOTAL Opsen PKB ***</strong></td>
	                    <td>Rp.</td>
	                    <td style=" text-align: right;padding-right:10px">
                            <strong><?php echo number_format($total_opsen_pkb, 0) ?></strong>
                        </td>
                    </tr>
                    <tr height="15px">
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                    <tr>
                        <td colspan="6">
                            <strong>C. SWDKLLJ</strong>
                        </td>
                    </tr>
                    <tr>
                        <td></td>
                        <td width="20px">1.</td>
                        <td>POKOK SWDKLJJ</td>
                        <td>Rp.</td>
                        <td style="text-align: right;padding-right:10px""><?php echo number_format($data_rekap['swd_pok'], 0) ?></td>
	                            <td width=" 50px">(
                            <?php echo number_format($data_rekap['wp_pkb_pok'], 0) ?>
                            )</td>
                    </tr>
                    <tr>
                        <td></td>
                        <td>2.</td>
                        <td>DENDA SWDKLLJ</td>
                        <td>Rp.</td>
                        <td style="text-align: right;padding-right:10px""><?php echo number_format($data_rekap['swd_den'], 0) ?></td>
	                            <td>(
	                                <?php echo number_format($data_rekap['wp_pkb_den'], 0) ?>
	                                )</td>
	                        </tr>
	                        <tr cellpadding=" 0" cellspacing="0" class="p-0 m-0" height="5px">
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td style="text-align: right;padding-right:10px"">------------------</td>
	                            <td></td>
	                        </tr>
	                        <tr>
	                            <td></td>
	                            <td></td>
	                            <td><strong>*** TOTAL SWDKLLJ ***</strong></td>
	                            <td>Rp.</td>
	                            <td style=" text-align: right;padding-right:10px"">
                            <?php echo number_format($data_rekap['swd_pok'] + $data_rekap['swd_den'], 0) ?></td>
                    </tr>
                    <tr height="30px">
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>

                    <tr class="">
                        <td></td>
                        <td></td>
                        <td><strong>TOTAL SELURUHNYA</strong></td>
                        <td><strong>Rp.</strong></td>
                        <td style="text-align: right;padding-right:10px""><strong><?php echo number_format($total_seluruh, 0) ?></strong>
	                            </td>
								<td><strong>
								(
	                                <?php echo number_format($data_rekap['jml_wp'], 0) ?>
	                                )
								</strong></td>
	                        </tr>


				</tbody>
			</table>
		</div>
	</div
>

</div>