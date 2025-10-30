<?php if ($this->session->userdata('kd_user') == "x") {?>
<div class="col mx-2">
    <div class="card">
        <div class="card-header border-0 pb-0">
            <h4 class="mb-0 fs-20 text-black">Menu RK</h4>
        </div>
        <div class="card-body">
            <div class="bg-primary p-2 rounded mt-2 flex-wrap">
                <a href="<?=base_url()?>user">
                    <div class=" ">
                        <div class="d-flex align-items-center">
                            <div class="">
                                <h4 class=" font-w600 mb-0 text-white">A. User Management
                                </h4>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="bg-primary p-2 rounded mt-2 flex-wrap">
                <a href="<?=base_url()?>printer">
                    <div class=" ">
                        <div class="d-flex align-items-center">
                            <div class="">
                                <h4 class=" font-w600 mb-0 text-white">B. Printer Management
                                </h4>
                            </div>
                        </div>
                    </div>
                </a>
            </div>


        </div>
    </div>
</div>

<?php }?>
<?php if ($this->session->userdata('kd_user') == "sk") {?>
<div class="col mx-2">
    <div class="card">
        <div class="card-header border-0 pb-0">
            <h4 class="mb-0 fs-20 text-black">Menu Samsat Tahunan</h4>
        </div>
        <div class="card-body">

            <div class="bg-primary p-2 rounded flex-wrap mt-2 ">
                <a href="<?=base_url()?>samkelopsen">
                    <div class=" ">
                        <div class="d-flex align-items-center">
                            <div class="">
                                <h4 class=" font-w600 mb-0 text-white">A. Penetapan dan Pembayaran
                                </h4>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

            <div class="bg-primary p-2 rounded flex-wrap mt-2 ">
                <a href="<?=base_url()?>CetakUlang">
                    <div class=" ">
                        <div class="d-flex align-items-center">
                            <div class="">
                                <h4 class=" font-w600 mb-0 text-white">B. Cetak Ulang Notice
                                </h4>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            <!-- <div class="bg-primary p-2 rounded flex-wrap mt-2 ">
                <a href="<?=base_url()?>TutupTransaksiHarian">
                    <div class=" ">
                        <div class="d-flex align-items-center">
                            <div class="">
                                <h4 class=" font-w600 mb-0 text-white">C. Tutup Transaksi Harian
                                </h4>
                            </div>
                        </div>
                    </div>
                </a>
            </div> -->
            <div class="bg-primary p-2 rounded flex-wrap mt-2 ">
                <a href="<?=base_url()?>LaporanPenerimaanHarian">
                    <div class=" ">
                        <div class="d-flex align-items-center">
                            <div class="">
                                <h4 class=" font-w600 mb-0 text-white">C. Laporan Penerimaan Harian
                                </h4>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            <!-- <div class="bg-primary p-2 rounded flex-wrap mt-2 ">
                <a href="<?=base_url()?>RekapitulasiPenerimaanOpsenHarian">
                    <div class=" ">
                        <div class="d-flex align-items-center">
                            <div class="">
                                <h4 class="font-w600 mb-0 text-white">D. Rekapitulasi Penerimaan Opsen Harian
                                </h4>
                            </div>
                        </div>
                    </div>
                </a>
            </div> -->
            <div class="bg-primary p-2 rounded flex-wrap mt-2 ">
                <a href="<?=base_url()?>RekapitulasiPenerimaanHarian">
                    <div class=" ">
                        <div class="d-flex align-items-center">
                            <div class="">
                                <h4 class=" font-w600 mb-0 text-white">D. Rekapitulasi Penerimaan Harian
                                </h4>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </div>
</div>

<?php }?>