<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Penerimaan Harian Opsen PKB Pada Tanggal <?=$tanggal?></title>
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
                DAFTAR PENERIMAAN HARIAN OPSEN OPSEN PKB <br>
                PADA <?=$t_lokasi->nm_lokasi?><br>
                TANGGAL : <?=$tanggal?>
            </h3>
        </div>
    </center>
    <table>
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
</body>

</html>