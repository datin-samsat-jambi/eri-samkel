<div class="row page-titles">
    <ol class="breadcrumb ">
        <li class="breadcrumb-item active"><a href="<?=base_url()?>">Home</a></li>
        <li class="breadcrumb-item"><a href="javascript:void(0)">Penetapan</a></li>
    </ol>
</div>


<div class="col px-3">
    <div class="card">
        <div class="card-header">
            <h4 class="card-title">Pembatalan Proses Penetapan</h4>
        </div>
        <div class="card-body">
            <div class="basic-form">
                <form action="<?=base_url()?>pembatalanprosespenetapan/cekdata" method="post">
                    <div class="row d-flex justify-content-center align-items-center">
                        <div class="col-2">
                            <input type="text" value="BH" disabled="" class="form-control" style="text-align:center;">
                        </div>
                        <div class="col-4">
                            <input type="text" class="form-control no-polisi" name="no_polisi" placeholder="No Polisi"
                                autofocus="" required="" min="1" maxlength="4" autocomplete="off"
                                style="text-align: center;">
                        </div>
                        <div class="col-2">
                            <input type="text" class="form-control code-polisi" style="text-align:center;" maxlength="3"
                                pattern="[A-Z]+" name="seri" placeholder="Seri" autocomplete="off">
                        </div>
                    </div>
                    <div class="card-footer text-center">
                        <button type="submit" class="btn btn-primary tombol-submit">Submit</button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>
