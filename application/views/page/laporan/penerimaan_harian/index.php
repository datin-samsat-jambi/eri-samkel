<div class="row page-titles">
    <ol class="breadcrumb ">
        <li class="breadcrumb-item active"><a href="<?=base_url()?>">Home</a></li>
        <li class="breadcrumb-item"><a href="javascript:void(0)">Laporan</a></li>
    </ol>
</div>


<div class="col px-3">
    <div class="card">
        <div class="card-header">
            <h4 class="card-title">Laporan Penerimaan Harian PKB dan BBNKB</h4>
        </div>
        <div class="card-body">

            <div class="basic-form">
                <form action="<?=base_url()?>LaporanPenerimaanHarian/cekdata" method="post">
                    <div class="row d-flex justify-content-center align-items-center">

                        <div class="col-12">
                            <!-- TODO -->
                            <!-- TODO -->
                            <!-- <input name="tanggal" type="text" class="form-control" placeholder="<?=date("Y-m-d")?>"
                                id="mdate"> -->
                            <label class="mb-1" for="tanggal"><strong>Tanggal Transaksi</strong></label>
                            <input class="datepicker-default form-control mb-4" id="tanggal" name="tanggal"
                                placeholder="Pilih Tanggal" value="<?=date('j F, Y')?>">
                            <label class="mb-1" for="kd_wilayah"><strong>Wilayah</strong></label>
                            <select name="kd_wilayah" class="form-control wide mb-4" placeholder="Pilih Wilayah">
                                <option value="0">Seluruh</option>
                                <?php foreach ($data_t_wilayah as $item): ?>
                                <option value="<?=$item->kd_wilayah?>"><?=$item->kd_wilayah?> - <?=$item->nm_wilayah?>
                                </option>
                                <?php endforeach;?>
                            </select>

                            <label class="mb-1"><strong>Jenis Pembayaran</strong></label>
                            <select name="jenis" class="form-control wide" placeholder="Pilih Jenis Pembayaran">
                                <option value="global">Seluruh</option>
                                <option value="tunai">Tunai</option>
                                <option value="nontunai">Non Tunai (QRIS)</option>
                            </select>
                        </div>
                    </div>
                    <div class="text-center mt-4">
                        <button type="submit" class="btn btn-primary tombol-submit">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>