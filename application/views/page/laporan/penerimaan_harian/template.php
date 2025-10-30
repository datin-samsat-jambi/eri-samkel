<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Penerimaan Harian PKB dan BBNKB Pada Tanggal                                                               <?php echo $tanggal ?></title>
    <style>
    table,
    tr,
    th,
    td {
        border: 1px solid #000;
        border-collapse: collapse;
        text-align: left;
    }

    td,
    tr {
        padding: 4px 8px;
    }

    th {
        padding: 2px 4px;
    }
    </style>
</head>

<body>
    <center>
        <div style="text-align: center; margin-bottom:10px">
            <h3 style="text-align: center;">
                DAFTAR PENERIMAAN HARIAN PKB DAN BBNKB <br>
                PADA                     <?php echo $t_lokasi->rpthdr3 ?><br>
                TANGGAL :                          <?php echo $tanggal ?>
            </h3>
        </div>
    </center>
    <table>
        <tbody>
            <tr>
                <th style="width:30px;"><strong>No</strong></th>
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
                <td colspan="8" rowspan='2' style="text-align:center"><strong>JUMLAH TOTAL</strong></td>
                <!-- <td><strong><?php echo number_format($total_seluruh['bbn_pokok'], 0) ?> </strong></td>
                <td><strong><?php echo number_format($total_seluruh['bbn_denda'], 0) ?> </strong></td> -->
                <td><strong><?php echo number_format($total_seluruh['pkb_pokok'], 0) ?> </strong></td>
                <td><strong><?php echo number_format($total_seluruh['pkb_denda'], 0) ?> </strong></td>
                <td><strong><?php echo number_format($total_seluruh['swd_pokok'], 0) ?> </strong></td>
                <td><strong><?php echo number_format($total_seluruh['swd_denda'], 0) ?> </strong></td>
                <!-- <td><strong><?php echo number_format($total_seluruh['opsen_bbn_pokok'], 0) ?> </strong></td>
                <td><strong><?php echo number_format($total_seluruh['opsen_bbn_denda'], 0) ?> </strong></td> -->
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
</body>

</html>