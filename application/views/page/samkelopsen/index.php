<div class="row page-titles">
    <ol class="breadcrumb">
        <li class="breadcrumb-item active"><a href="<?=base_url()?>">Home</a></li>
        <li class="breadcrumb-item"><a href="javascript:void(0)">Samsat Tahunan</a></li>
    </ol>
</div>

<div class="col px-3">
    <div class="card">
        <div class="card-header">
            <h4 class="card-title">Nomor Notice</h4>
        </div>
        <div class="card-body">
            <div class="basic-form">
                <form action="<?=base_url()?>samkelopsen/get_nopol" method="post">
                    <div class="card-body mt-2">
                        <div class="form-input">
                            <br>
                            <div class="row justify-content-center">
                                <div class="col-lg-3">
                                    <input type="text" readonly="" class="form-control" style="text-align:center;"
                                        value="<?=$kd_lokasi?>">
                                </div>
                                <div class="col-lg-4">
                                    <input type="text" class="form-control no-polisi" name="no_notice"
                                        placeholder="Nomor Notice" autofocus="" required="" min="1" maxlength="10"
                                        autocomplete="off" style="text-align: center;" value="<?=$no_notice?>">
                                </div>

                            </div>
                        </div>

                    </div>
                    <div class="card-footer text-center">
                        <button type="submit" name="cetak_data" class="btn btn-primary"
                            id="btn-no-notice">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>