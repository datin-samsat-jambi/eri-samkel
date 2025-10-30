<!-- Modal Tambah User -->
<div class="modal fade bd-example-modal-lg" tabindex="-1" role="dialog" aria-hidden="true" id="modal-tambah-printer">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Data Printer</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal">
                </button>
            </div>
            <div class="modal-body">
                <form method="post" action="<?=base_url()?>printer/save" class="needs-validation" novalidate
                    id="form-tambah-printer">
                    <div class="basic-form">
                        <div class="form-group">
                            <label class="mb-1"><strong>Term ID</strong><span class="text-danger">*</span></label>
                            <input type="text" name="term_id" class="form-control" placeholder="ID" required>
                            <div class="feedback">

                            </div>
                        </div>
                        <div class="form-group">
                            <label class="mb-1"><strong>Printer Terminal</strong><span
                                    class="text-danger">*</span></label>
                            <input type="text" name="printer_terminal" class="form-control"
                                placeholder="Printer Terminal" required>
                            <div class="feedback">

                            </div>
                        </div>

                        <div class="text-center mt-4">
                            <button type="submit" class="btn btn-primary btn-block">Simpan</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade bd-example-modal-lg" tabindex="-1" role="dialog" aria-hidden="true" id="modal-edit-printer">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Data printer</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal">
                </button>
            </div>
            <div class="modal-body">
                <form method="post" action="<?=base_url()?>printer/update" class="needs-validation" novalidate
                    id="form-edit-printer">
                    <div class="feedback">

                    </div>
                    <div class="basic-form">
                        <div class="form-group">
                            <label class="mb-1"><strong>Term ID</strong><span class="text-danger">*</span></label>
                            <input type="hidden" name="id" class="form-control">
                            <input type="text" name="term_id" class="form-control" placeholder="ID" required>
                            <div class="feedback">

                            </div>
                        </div>
                        <div class="form-group">
                            <label class="mb-1"><strong>Printer Terminal</strong><span
                                    class="text-danger">*</span></label>
                            <input type="text" name="printer_terminal" class="form-control"
                                placeholder="Printer Terminal" required>
                            <div class="feedback">

                            </div>
                        </div>


                        <div class="text-center mt-4">
                            <button type="submit" class="btn btn-primary btn-block">Perbarui</button>
                        </div>
                    </div>
                </form>
            </div>
            <!-- <div class="modal-footer">
                <button type="button" class="btn btn-danger light" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary">Save changes</button>
            </div> -->
        </div>
    </div>
</div>