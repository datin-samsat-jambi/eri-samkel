<!DOCTYPE html>
<html lang="en" class="h-100">

<head>
    <meta charset="utf-8">
    <meta name="keywords" content="" />
    <meta name="author" content="" />
    <meta name="robots" content="" />
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="description" content="Zenix - Crypto Admin Dashboard" />
    <meta property="og:title" content="Zenix - Crypto Admin Dashboard" />
    <meta property="og:description" content="Zenix - Crypto Admin Dashboard" />
    <meta property="og:image" content="https://zenix.dexignzone.com/xhtml/social-image.png" />
    <meta name="format-detection" content="telephone=no">
    <title>Login-Samsat</title>
    <!-- Favicon icon -->
    <link rel="icon" type="image/png" sizes="16x16" href="zenix/images/favicon.png">
    <link href="zenix/vendor/bootstrap-select/dist/css/bootstrap-select.min.css" rel="stylesheet">
    <link href="zenix/vendor/toastr/css/toastr.min.css" rel="stylesheet">
    <link href="zenix/css/style.css" rel="stylesheet">
    <link href="zenix/css/custom.css" rel="stylesheet">
    <style>
    body {
        background: url('<?=base_url('images/bg-login-back.jpg')?> ');
        background-size: cover;
    }

    .side-login {
        background: orange;
    }
    </style>

</head>

<body class="vh-100">
    <div class="authincation h-100">
        <div class="container h-100 ">
            <div class="row justify-content-end h-100 align-items-center">

                <div class="col-md-12 ">

                    <div class="authincation-content">
                        <div class="row no-gutters">
                            <div class="col-md-4 side-login text-center ">
                                <img src="<?=base_url('images/gentala2.png')?>" class="img-fluid w-100">
                                <!-- <img src="<?=base_url('images/bg-login-1.png')?>" class="img-fluid"> -->
                                <div class="title-logo m-0 ">
                                    <h3>Aplikasi Samsat</h3>
                                    <h3 class="m-1">PROVINSI JAMBI</h3>
                                </div>


                            </div>
                            <div class="col-md-8">
                                <div class="auth-form">
                                    <div class="text-center mb-3">
                                        <img src="<?=base_url('images/polda-jambi.png')?>" width="80" alt="Polda Jambi">
                                        <img src="<?=base_url('images/pemprov-jambi.png')?>" width="100" class="mx-3"
                                            alt="PemProv Jambi">
                                        <img src="<?=base_url('images/jasa-raharja2.png')?>" width="100"
                                            alt="Jasa Raharja">

                                    </div>
                                    <h4 class="text-center mb-4">Form Login</h4>
                                    <div class="basic-form">
                                        <form action="<?=base_url()?>login/process_login" method="post"
                                            class="form-valide-with-icon needs-validation" novalidate>
                                            <label class="text-label form-label m-1" for="user_id">
                                                <strong>
                                                    Username
                                                </strong>
                                            </label>
                                            <div class="input-group mb-3">
                                                <span class="input-group-text"> <i class="fa fa-user"></i> </span>
                                                <input class="form-control" type="text" placeholder="Username"
                                                    name="username" id="username" autofocus required />
                                                <div class="invalid-feedback">
                                                    Harap masukkan user.
                                                </div>
                                            </div>
                                            <label class="text-label form-label m-1" for="password">
                                                <strong>
                                                    Password
                                                </strong>
                                            </label>
                                            <div class="input-group transparent-append mb-3">
                                                <span class="input-group-text"> <i class="fa fa-lock"></i> </span>
                                                <input class="form-control" type="password" placeholder="Password"
                                                    name="password" id="dz-password" required />
                                                <span class="input-group-text show-pass">
                                                    <i class="fa fa-eye-slash"></i>
                                                    <i class="fa fa-eye"></i>
                                                </span>
                                                <div class="invalid-feedback">
                                                    Harap masukkan password.
                                                </div>
                                            </div>
                                            <div class="text-center mt-3">
                                                <button type="submit"
                                                    class="btn btn-sm btn-primary btn-block">Masuk</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <!--**********************************
        Scripts
    ***********************************-->
    <!-- Required vendors -->
    <script src="zenix/vendor/global/global.min.js"></script>
    <script src="zenix/vendor/bootstrap-select/dist/js/bootstrap-select.min.js"></script>
    <script src="zenix/vendor/toastr/js/toastr.min.js"></script>
    <script src="zenix/js/plugins-init/toastr-init.js"></script>
    <!-- Jquery Validation -->
    <script src="zenix/vendor/jquery-validation/jquery.validate.min.js"></script>
    <!-- Form validate init -->
    <script src="zenix/js/plugins-init/jquery.validate-init.js"></script>
    <script src="zenix/js/custom.js"></script>
    <script src="zenix/js/deznav-init.js"></script>
    <script>
    (function() {
        'use strict'

        // Fetch all the forms we want to apply custom Bootstrap validation styles to
        var forms = document.querySelectorAll('.needs-validation')

        // Loop over them and prevent submission
        Array.prototype.slice.call(forms)
            .forEach(function(form) {
                form.addEventListener('submit', function(event) {
                    if (!form.checkValidity()) {
                        event.preventDefault()
                        event.stopPropagation()
                    }

                    form.classList.add('was-validated')
                }, false)
            })
    })()
    </script>
    <?php
if ($this->session->flashdata('info')) {
    ?>
    <script type="text/javascript">
    $(function() {
        toastr.success("<?=$this->session->flashdata('info')?>")
        toastr.options.progressBar = true;
        toastr.options.closeButton = true;
    });
    </script>
    <?php
}
if ($this->session->flashdata('gagal')) {
    ?>
    <script type="text/javascript">
    $(function() {
        toastr.error("<?=$this->session->flashdata('gagal')?>")
        toastr.options.progressBar = true;
        toastr.options.closeButton = true;
    });
    </script>
    <?php }?>

</body>

</html>
