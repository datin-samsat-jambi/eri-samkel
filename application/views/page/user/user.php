<?php if (!$this->session->userdata('role') == 'x') {?>
<!-- Google Font: Source Sans Pro -->
<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
<!-- Font Awesome -->
<link rel="stylesheet" href="<?php echo base_url(); ?>plugins/fontawesome-free/css/all.min.css">
<!-- DataTables -->
<link rel="stylesheet" href="<?php echo base_url(); ?>plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
<link rel="stylesheet" href="<?php echo base_url(); ?>plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
<link rel="stylesheet" href="<?php echo base_url(); ?>plugins/datatables-buttons/css/buttons.bootstrap4.min.css">
<style type="text/css">
.tabel1 {
    padding: 2px;
    width: 600px;
    /*text-align: right;*/
}

.tdkanan {
    text-align: right;
}

.tdkanantebal {
    text-align: right;
    font-weight: bold;
}

.tdtengah {
    text-align: center;
}
</style>


<!-- START MODAL -->
<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form role="form" method="POST" action="<?=base_url();?>user/simpan_user">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Data User</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="modal-body">

                    <?php $str = '1234567890';
    $shuffled = str_shuffle($str);
    ?><div class="form-group">
                        <label>User ID</label>
                        <td> <input type="text" class="form-control" name="user_id" id="user_id" placeholder="User ID"
                                required="" value="<?php echo $shuffled; ?>" autocomplete="off"></td>
                    </div>

                    <div class="form-group">
                        <label>Username</label>
                        <td> <input type="text" class="form-control" placeholder="Username" autocomplete="off"></td>
                    </div>
                    <div class="form-group">
                        <label>Nama User</label>
                        <td> <input type="text" class="form-control" name="nm_user" placeholder="Nama User" required=""
                                autocomplete="off" onblur="validate()"></td>
                    </div>
                    <div class="form-group">
                        <label>Password</label>
                        <td> <input type="password" class="form-control" name="password" placeholder="Password Baru"
                                required="" autocomplete="off" id="password" onblur="validate()"></td>
                    </div>
                    <div class="form-group">
                        <label>Re-Password</label>
                        <td> <input type="password" class="form-control" name="re_password" placeholder="Password Baru"
                                required="" autocomplete="off" id="password" onblur="validate()"></td>
                    </div>
                    <div class="form-group">
                        <label>Role</label>
                        <td>
                            <select name="kd_user" class="form-control" data-live-search="true">

                                <?php foreach ($list_user->result() as $row): ?>
                                <option value="<?php echo $row->kd_user; ?>"><?php echo $row->kd_user; ?></option>

                                <?php endforeach;?>
                            </select>
                        </td>
                    </div>

                    <div class="card-footer text-center">
                        <button type="submit" name="btn-tmbhuser" id="btn-tmbhuser" class="btn btn-primary"
                            disabled="disabled">Tambah</button>
                    </div>

                </div>

            </div>
        </form>
    </div>
</div>


<!-- jQuery -->
<script src="<?php echo base_url(); ?>plugins/jquery/jquery.min.js"></script>
<!-- Bootstrap 4 -->
<script src="<?php echo base_url(); ?>plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- DataTables  & Plugins -->
<script src="<?php echo base_url(); ?>plugins/datatables/jquery.dataTables.min.js"></script>
<script src="<?php echo base_url(); ?>plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="<?php echo base_url(); ?>plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
<script src="<?php echo base_url(); ?>plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
<script src="<?php echo base_url(); ?>plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
<script src="<?php echo base_url(); ?>plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
<script src="<?php echo base_url(); ?>plugins/jszip/jszip.min.js"></script>
<script src="<?php echo base_url(); ?>plugins/pdfmake/pdfmake.min.js"></script>
<script src="<?php echo base_url(); ?>plugins/pdfmake/vfs_fonts.js"></script>
<script src="<?php echo base_url(); ?>plugins/datatables-buttons/js/buttons.html5.min.js"></script>
<script src="<?php echo base_url(); ?>plugins/datatables-buttons/js/buttons.print.min.js"></script>
<script src="<?php echo base_url(); ?>plugins/datatables-buttons/js/buttons.colVis.min.js"></script>
<!-- AdminLTE App -->
<script src="<?php echo base_url(); ?>dist/js/adminlte.min.js"></script>
<!-- AdminLTE for demo purposes -->
<script src="<?php echo base_url(); ?>dist/js/demo.js"></script>
<!-- Page specific script -->
<script type="text/javascript">
function validate() {

    var valid = true;
    valid = checkEmpty($("#user_id"));
    valid = checkEmpty($("#nm_user"));
    valid = checkEmpty($("#password"));
    $("#btn-tmbhuser").attr("disabled", true);
    if (valid) {
        $("#btn-tmbhuser").attr("disabled", false);
    }
}

function checkEmpty(obj) {
    var name = $(obj).attr("user_id");
    $("." + name + "-validation").html("");
    $(obj).css("border", "");
    if ($(obj).val() == "") {
        $(obj).css("border", "#FF0000 1px solid");
        $("." + name + "-validation").html("Required");
        return false;
    }

    return true;
}
</script>
<!-- END MODAL -->
<!-- START MODAL -->
<?php foreach ($list_user->result() as $row): ?>

<div class="modal fade" id="modal-edit<?=$row->user_id;?>" tabindex="-1" role="dialog"
    aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form role="form" method="POST" action="<?=base_url();?>user/edit_user">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Data User</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="modal-body">

                    <div class="form-group">
                        <td> <input type="hidden" class="form-control" name="user_id" placeholder="Nama User"
                                required="" autocomplete="off" value="<?php echo $row->user_id; ?>"
                                onkeyup="this.value = this.value.toUpperCase()"></td>
                    </div>
                    <div class="form-group">
                        <label>Nama User</label>
                        <td> <input type="text" class="form-control" name="nm_user" placeholder="Nama User" required=""
                                autocomplete="off" value="<?php echo $row->nm_user; ?>"></td>
                    </div>
                    <div class="form-group">
                        <label>Password</label>
                        <td> <input type="password" class="form-control" name="password" placeholder="Password"
                                required="" value="<?php echo $row->password; ?>" autocomplete="off"></td>
                    </div>
                    <div class="form-group">
                        <label>Re-Password</label>
                        <td> <input type="password" class="form-control" name="re_password" placeholder="Password"
                                required="" autocomplete="off"></td>
                    </div>
                    <div class="form-group">
                        <label>Role</label>
                        <td>
                            <select name="kd_user" class="form-control" data-live-search="true">
                                <option value="" required="">
                                    Pilih Role</option>

                                <option value="<?php echo $row->kd_user; ?>" selected=""><?php echo $row->kd_user; ?>

                                </option selected>
                                <?php foreach ($list_user->result() as $row): {?>
	                                <option value="<?php echo $row->kd_user; ?>"><?php echo $row->kd_user; ?> </option>
	                                <?php }endforeach;?>

                            </select>
                        </td>
                    </div>

                    <div class="card-footer text-center">
                        <button type="submit" class="btn btn-primary">Edit</button>
                    </div>

                </div>

            </div>
        </form>
    </div>
</div>
<?php endforeach;?>
<!-- END MODAL -->

<!-- START MODAL -->
<?php foreach ($list_user->result() as $row): ?>

<div class="modal fade" id="modal-hapus<?=$row->user_id;?>" tabindex="-1" role="dialog"
    aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form role="form" method="POST" action="<?=base_url();?>user/hapus_user">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Delete Data User</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="modal-body">

                    <div class="form-group">
                        <label>Apakah Anda Yakin Menghapus User "<?php echo $row->nm_user; ?>"</label>
                        <input type="hidden" class="form-control" name="user_id" required="" autocomplete="off"
                            value="<?php echo $row->user_id; ?>">
                    </div>
                    <div class="form-group">
                        <td> <input type="hidden" class="form-control" name="nm_user" placeholder="Nama User"
                                required="" autocomplete="off" value="<?php echo $row->nm_user; ?>"></td>
                    </div>

                    <div class="card-footer text-center">
                        <button type="submit" class="btn btn-danger">Delete</button>
                    </div>

                </div>

            </div>
        </form>
    </div>
</div>
<?php endforeach;?>
<!-- END MODAL -->
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>User Management
                    <?php $this->session->userdata('user_id');?><?php $this->session->userdata('role');?></h1>

                <br>
                <input type="button" data-toggle="modal" data-target="#myModal" class="btn btn-primary"
                    placeholder="Nama Pelepas Blokir" value="Tambah">
            </div>

            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                    <li class="breadcrumb-item active">User</li>
                </ol>
            </div>
        </div>
    </div><!-- /.container-fluid -->
</section>

<!-- Main content -->
<section class="content">
    <div class="container-fluid">
        <div class="row">
            <!-- left column -->
            <div class="col-md-12">

                <!-- general form elements -->
                <form role="form" method="POST" action="<?=base_url();?>blokir/simpan_blokir">
                    <div class="card card-primary">
                        <div class="card-header">
                            <h3 class="card-title">Data User</h3>
                        </div>
                        <!-- /.card-header -->
                        <!-- form start -->


                        <div class="card-body">

                            <table id="example1" class="table table-striped table-bordered" cellspacing="0"
                                width="100%">
                                <thead>
                                    <tr>
                                        <th scope="col">No</th>
                                        <th scope="col">Username</th>
                                        <th scope="col">Nama</th>
                                        <th scope="col">Role</th>
                                        <th scope="col">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
$no = 0;foreach ($list_user->result() as $row): ?>
                                    <tr>
                                        <th scope="row"><?php $no++;
    echo $no;?></th>
                                        <td><?php echo $row->user_id; ?></td>
                                        <td><?php echo $row->nm_user; ?></td>
                                        <?php if ($row->kd_user == '2') {
        echo "<td>R.Kontrol</td>";
    } elseif ($row->kd_user == '3b') {
        echo "<td>Korektor</td>";
    } else {echo "<td>" . $row->kd_user . "</td>";}?>

                                        <td><button type="button" data-toggle="modal"
                                                data-target="#modal-edit<?=$row->user_id;?>"
                                                class="btn btn-success">Edit</button>
                                            <button type="button" data-toggle="modal"
                                                data-target="#modal-hapus<?=$row->user_id;?>"
                                                class="btn btn-danger">Delete</button>
                                        </td>
                                    </tr> <?php endforeach;?>

                                </tbody>
                            </table>






                        </div>
                    </div>

                    <!-- /.card -->


            </div>
        </div>

    </div>
    <!-- /.card-body -->






    <div class="card-footer">
        <div class="row">
            <div class="col-lg-5"></div>
            <!--                     <div class="col-lg-4"><button type="submit" class="btn btn-primary">Submit</button></div>
 -->
            <div class="col-lg-3"></div>
        </div>
    </div>
    </div>
    </div>
    </div>
    </div>
    </form>
    <!-- /.row -->
    </div><!-- /.container-fluid -->
</section>

<script>
$(function() {
    $("#example1").DataTable().buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
});
</script>

<?php } else {redirect('penetapan');}?>