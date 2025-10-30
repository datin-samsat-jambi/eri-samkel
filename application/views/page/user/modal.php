<!-- Modal Tambah User -->
<div class="modal fade bd-example-modal-lg" tabindex="-1" role="dialog" aria-hidden="true" id="modal-tambah-user">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Data User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal">
                </button>
            </div>
            <div class="modal-body">
                <form method="post" action="<?=base_url()?>user/save" class="needs-validation" novalidate
                    id="form-tambah-user">
                    <div class="basic-form">
                        <div class="form-group">
                            <label class="mb-1"><strong>Nama Lengkap</strong><span class="text-danger">*</span></label>
                            <input type="text" name="nama_lengkap" class="form-control" placeholder="Nama Lengkap"
                                required>
                            <div class="feedback">

                            </div>
                        </div>
                        <div class="form-group">
                            <label class="mb-1"><strong>Username</strong><span class="text-danger">*</span></label>
                            <input type="text" name="username" class="form-control" placeholder="Username" required>
                            <div class="feedback">

                            </div>
                        </div>
                        <div class="form-group">
                            <label class="mb-1"><strong>Password</strong><span class="text-danger">*</span></label>
                            <input type="password" name="password" class="form-control" placeholder="Password" required>
                            <div class="feedback">

                            </div>
                        </div>

                        <div class="form-group">
                            <label class="mb-1"><strong>Wilayah</strong><span class="text-danger">*</span></label>
                            <select name="kd_wilayah" class="form-control wide">
                                <option value="" selected disabled>Pilih Wilayah</option>
                                <?php foreach ($list_wilayah as $wilayah): ?>
                                <option value="<?=$wilayah['id'];?>"><?=$wilayah['text'];?></option>
                                <?php endforeach;?>
                            </select>
                            <div class="feedback">

                            </div>
                        </div>
                        <div class="form-group">
                            <label class="mb-1"><strong>Lokasi</strong><span class="text-danger">*</span></label>
                            <!-- Add an ID to the "kd_lokasi" select for easier selection in jQuery -->
                            <select name="kd_lokasi" class="form-control wide">
                                <!-- Options will be dynamically populated using jQuery -->
                            </select>
                            <div class="feedback"></div>
                        </div>
                        <div class="form-group">
                            <label class="mb-1"><strong>Role</strong><span class="text-danger">*</span></label>
                            <select name="kd_user" class="form-control wide">
                                <option value="" selected disabled>Pilih Role</option>
                                <?php foreach ($list_role as $id => $role): ?>
                                <option value="<?=$id;?>"><?=$role;?></option>
                                <?php endforeach;?>
                            </select>
                            <div class="feedback">

                            </div>
                        </div>


                        <div class="text-center mt-4">
                            <button type="submit" class="btn btn-primary btn-block">Simpan</button>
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

<div class="modal fade bd-example-modal-lg" tabindex="-1" role="dialog" aria-hidden="true" id="modal-edit-user">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Data User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal">
                </button>
            </div>
            <div class="modal-body">
                <form method="post" action="<?=base_url()?>user/update" class="needs-validation" novalidate
                    id="form-edit-user">
                    <input type="hidden" name="id" class="form-control">
                    <div class="feedback">

                    </div>
                    <div class="basic-form">
                        <div class="form-group">
                            <label class="mb-1"><strong>Nama Lengkap</strong><span class="text-danger">*</span></label>
                            <input type="text" name="nama_lengkap" class="form-control" placeholder="Nama Lengkap"
                                required>
                            <div class="feedback">

                            </div>
                        </div>
                        <div class="form-group">
                            <label class="mb-1"><strong>Username</strong><span class="text-danger">*</span></label>
                            <input type="text" name="username" class="form-control" placeholder="Username" required>
                            <div class="feedback">

                            </div>
                        </div>

                        <div class="form-group">
                            <label class="mb-1"><strong>Password</strong></label>
                            <input type="password" name="password" class="form-control" placeholder="Password">
                            <div class="feedback">

                            </div>
                        </div>

                        <div class="form-group">
                            <label class="mb-1"><strong>Wilayah</strong><span class="text-danger">*</span></label>
                            <select name="kd_wilayah" class="form-control wide">
                                <option value="" selected disabled>Pilih Wilayah</option>
                                <?php foreach ($list_wilayah as $wilayah): ?>
                                <option value="<?=$wilayah['id'];?>"><?=$wilayah['text'];?></option>
                                <?php endforeach;?>
                            </select>
                            <div class="feedback">

                            </div>
                        </div>
                        <div class="form-group">
                            <label class="mb-1"><strong>Lokasi</strong><span class="text-danger">*</span></label>
                            <!-- Add an ID to the "kd_lokasi" select for easier selection in jQuery -->
                            <select name="kd_lokasi" class="form-control wide">
                                <!-- Options will be dynamically populated using jQuery -->
                            </select>
                            <div class="feedback"></div>
                        </div>
                        <div class="form-group">
                            <label class="mb-1"><strong>Role</strong><span class="text-danger">*</span></label>
                            <select name="kd_user" class="form-control wide">
                                <option value="" selected disabled>Pilih Role</option>
                                <?php foreach ($list_role as $id => $role): ?>
                                <option value="<?=$id;?>"><?=$role;?></option>
                                <?php endforeach;?>
                            </select>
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
