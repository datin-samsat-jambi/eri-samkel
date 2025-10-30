<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekapitulasi Penerimaan Tanggal                                           <?php echo $tanggal ?></title>
    <style>
    table,
    tr,
    th,
    td {
        /* border: 1px solid #000; */
        border-collapse: collapse;
        /* text-align: center; */
        padding-right: 5px;
    }

    td,
    tr {
        padding: 4px 8px;
    }
    </style>
</head>

<body>
    <center>
        <div style="text-align: center; margin-bottom:10px">
            <h3 style="text-align: center;">
                <?php echo $t_lokasi->rpthdr1 ?> <br>
                <?php echo $t_lokasi->rpthdr2 ?> <br>
                <?php echo $t_lokasi->rpthdr3 ?>
            </h3>
        </div>
    </center>

    <h3>REKAPITULASI PENERIMAAN TGL :                                      <?php echo $tanggal ?> <br>
        PADA             <?php echo $t_lokasi->rpthdr3 ?>
        <hr width="100%" size="2">
    </h3>

    <table>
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
                <td style="text-align: right;">
                    <?php echo number_format($data_rekap['pkb_pok'], 0) ?></td>
                <td width="100px">
                    (                      <?php echo number_format($data_rekap['wp_pkb_pok'], 0) ?> )
                </td>
            </tr>
            <tr>
                <td></td>
                <td>2.</td>
                <td>DENDA PKB</td>
                <td>Rp.</td>
                <td style="text-align: right"><?php echo number_format($data_rekap['pkb_den'], 0) ?></td>
                <td>(                      <?php echo number_format($data_rekap['wp_pkb_den'], 0) ?> )</td>
            </tr>

            <tr cellpadding="0" cellspacing="0" class="p-0 m-0" height="5px">
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td style="text-align: right">------------------</td>
                <td></td>
            </tr>
            <tr>
                <td></td>
                <td></td>
                <td><strong>*** TOTAL PKB ***</strong></td>
                <td>Rp.</td>
                <td style="text-align: right"><?php echo number_format($total_pkb, 0) ?></td>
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
                <td>1.</td>
                <td>Opsen PKB Pokok</td>
                <td>Rp.</td>
                <td style="text-align: right;">
                    <?php echo number_format($data_rekap['opsen_pkb_pok'] + $data_rekap['tgk_opsen_pkb_pok'], 0) ?></td>
                <td width=" 50px">
                </td>
            </tr>

            <?php $i = 0;foreach ($data_penerimaan_opsen as $row) {?>
<?php $i++?>
            <tr>
                <td></td>
                <td></td>
                <td><?php echo $row->kd_wilayah ?> -<?php echo $row->nm_wilayah ?></td>
                <td>Rp.</td>
                <td style="text-align: right;padding-right:10px"><?php echo number_format($row->opsen_pkb_pokok, 0) ?>
                </td>
            </tr>
            <?php }?>

            <tr height=" 15px">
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
                <td style="text-align: right">
                    <?php echo number_format($data_rekap['opsen_pkb_den'] + $data_rekap['tgk_opsen_pkb_den'], 0) ?></td>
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
                <td style=" text-align: right;padding-right:10px"><?php echo number_format($row->opsen_pkb_denda, 0) ?>
                </td>
            </tr>
            <?php }?>

            <tr cellpadding=" 0" cellspacing="0" class="p-0 m-0" height="5px">
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td style="text-align: right;">------------------</td>
                <td></td>
            </tr>
            <tr>
                <td></td>
                <td></td>
                <td><strong>*** TOTAL Opsen PKB ***</strong></td>
                <td>Rp.</td>
                <td style=" text-align: right;"><?php echo number_format($total_opsen_pkb, 0) ?></td>
            </tr>
            <tr height=" 15px">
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
                <td>1.</td>
                <td>POKOK SWDKLJJ</td>
                <td>Rp.</td>
                <td style="text-align: right"><?php echo number_format($data_rekap['swd_pok'], 0) ?>
                </td>
                <td width="50px">(                                   <?php echo number_format($data_rekap['wp_pkb_pok'], 0) ?> )
                </td>
            </tr>
            <tr>
                <td></td>
                <td>2.</td>
                <td>DENDA SWDKLLJ</td>
                <td>Rp.</td>
                <td style="text-align: right"><?php echo number_format($data_rekap['swd_den'], 0) ?>
                </td>
                <td>(
                    <?php echo number_format($data_rekap['wp_pkb_den'], 0) ?>
                    )</td>
            </tr>
            <tr cellpadding="0" cellspacing="0" height="5px">
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td style="text-align: right">------------------</td>
                <td></td>
            </tr>
            <tr>
                <td></td>
                <td></td>
                <td><strong>*** TOTAL SWDKLLJ ***</strong></td>
                <td>Rp.</td>
                <td style="text-align: right">
                    <?php echo number_format($data_rekap['swd_pok'] + $data_rekap['swd_den'], 0) ?>
                </td>
            </tr>

            <tr height="100px">
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr class="">
                <td colspan="3"><strong>TOTAL SELURUHNYA</strong></td>
                <td><strong>Rp.</strong></td>
                <td style="text-align: right"><strong><?php echo number_format($total_seluruh, 0) ?></strong>
                </td>
                <td><strong>
                        (
                        <?php echo number_format($data_rekap['jml_wp'], 0) ?>
                        )
                    </strong>
                </td>
            </tr>
        </tbody>
    </table>
    </div>
</body>



</html>