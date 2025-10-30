<div class="row page-titles">
    <ol class="breadcrumb ">
        <li class="breadcrumb-item active"><a href="<?=base_url()?>">Home</a></li>
        <li class="breadcrumb-item"><a href="javascript:void(0)">Laporan</a></li>
    </ol>
</div>


<div class="col px-3">
    <div class="card">
        <div class="card-header">
            <h4 class="card-title">Rekapitulasi Penerimaan Opsen Harian </h4>
        </div>
        <div class="card-body">

            <div class="basic-form">
                <form action="<?=base_url()?>RekapitulasiPenerimaanOpsenHarian/cekdata" method="post">
                    <div class="row d-flex justify-content-center align-items-center">

                        <div class="col-12">
                            <!-- <input name="tanggal" type="text" class="form-control" placeholder="<?=date("Y-m-d")?>"
                                id="mdate"> -->
                            <input class="datepicker-default form-control" id="tanggal" name="tanggal"
                                placeholder="Pilih Tanggal" value="<?=date('j F, Y')?>">
                        </div>
                    </div>
                    <div class=" text-center mt-4">
                        <button type="submit" class="btn btn-primary tombol-submit">Submit</button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>