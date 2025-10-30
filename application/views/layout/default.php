<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="keywords" content="" />
    <meta name="author" content="" />
    <meta name="robots" content="" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta property="og:title" content="Zenix - Crypto Laravel Admin Dashboard" />
    <meta property="og:image" content="https://zenix.dexignzone.com/laravel/social-image.png" />
    <meta name="format-detection" content="telephone=no">
    <title><?=$page_title?> </title>
    <?php

if (!empty($config['public']['global']['css'])):
    foreach ($config['public']['global']['css'] as $style):
        echo '<link href="' . base_url('zenix/' . $style) . '" rel="stylesheet" type="text/css"/>';
    endforeach;
endif;

if (!empty($config['public']['pagelevel']['css'][$pagelevel])):
    foreach ($config['public']['pagelevel']['css'][$pagelevel] as $style):
        echo '<link href="' . base_url('zenix/' . $style) . '" rel="stylesheet" type="text/css"/>';
    endforeach;
endif;

?>

    <script type='text/javascript' src='<?php echo site_url(""); ?>/../scripts/respond.min.js'></script>
    <!-- <script type="text/javascript" src="<?php echo site_url(""); ?>/../scripts/js/lc-jam.js"></script> -->
    <script type="text/javascript">
    function displayTime() {
        //buat object date berdasarkan waktu saat ini
        var time = new Date();
        //ambil nilai jam,
        //tambahan script + "" supaya variable sh bertipe string sehingga bisa dihitung panjangnya : sh.length
        var sh = time.getHours() + "";
        //ambil nilai menit
        var sm = time.getMinutes() + "";
        //ambil nilai detik
        var ss = time.getSeconds() + "";
        //tampilkan jam:menit:detik dengan menambahkan angka 0 jika angkanya cuma satu digit (0-9)
        document.getElementById("clock").innerHTML = (sh.length == 1 ? "0" + sh : sh) + ":" + (sm.length == 1 ? "0" +
            sm : sm) + ":" + (ss.length == 1 ? "0" + ss : ss);
    }

    var currenttime = 'September 05, 2013 18:33:04';
    </script>

</head>

<body onLoad="displayTime();
                    setInterval('displayTime()', 1000)">

    <div id="loadingDiv" style="display:none">
        <img src="<?=base_url("images/loading.gif")?>" alt="Loading..." />
    </div>

    <div id="preloader">
        <div class="sk-three-bounce">
            <div class="sk-child sk-bounce1"></div>
            <div class="sk-child sk-bounce2"></div>
            <div class="sk-child sk-bounce3"></div>
        </div>
    </div>
    <div id="main-wrapper">
        <div class="nav-header">
            <a href="<?=site_url();?>" class="brand-logo">
                <img src="<?=base_url('images/logo_samsat_ok.png')?>" width="50">
                <svg class="brand-title" fill="none" width="166.144" height="21.922" viewBox="0 0 166.144 21.922"
                    xmlns="http://www.w3.org/2000/svg">
                    <text
                        style="fill: rgb(51, 51, 51); font-family: Arial, sans-serif; font-size: 22px; font-weight: 900; white-space: pre;"
                        x="0.453" y="20.585">SAMSAT WEB</text>
                </svg>
            </a>

            <div class="nav-control">
                <div class="hamburger">
                    <span class="line"></span><span class="line"></span><span class="line"></span>
                </div>
            </div>
        </div>
        <?=$header;?>


        <?=$sidebar;?>

        <div class="content-body">
            <div class="container-fluid p-1">
                <?=$content;?>
            </div>
        </div>
        <?=$footer;?>

    </div>

    <?php

if (!empty($config['public']['global']['js']['top'])):
    foreach ($config['public']['global']['js']['top'] as $script):
        echo '<script src="' . base_url('zenix/' . $script) . '" type="text/javascript"></script>';
    endforeach;
endif;

if (!empty($config['public']['pagelevel']['js'][$pagelevel])):
    foreach ($config['public']['pagelevel']['js'][$pagelevel] as $script):
        echo '<script src="' . base_url('zenix/' . $script) . '" type="text/javascript"></script>';
    endforeach;
endif;

if (!empty($config['public']['global']['js']['bottom'])):
    foreach ($config['public']['global']['js']['bottom'] as $script):
        echo '<script src="' . base_url('zenix/' . $script) . '" type="text/javascript"></script>';
    endforeach;
endif;

?>



    <?=isset($scriptjs) ? $scriptjs : '';?>



    <?php if ($this->session->flashdata('info')) {?>
    <script type="text/javascript">
    $(function() {
        toastr.success("<?=$this->session->flashdata('info')?>")
        toastr.options.progressBar = true;
        toastr.options.closeButton = true;
    });
    </script>
    <?php }if ($this->session->flashdata('gagal')) {?>
    <script type="text/javascript">
    $(function() {
        toastr.error("<?=$this->session->flashdata('gagal')?>")
        toastr.options.progressBar = true;
        toastr.options.closeButton = true;
    });
    </script>
    <?php }?>
    <script>
    $('.no-polisi').keypress(function() {
        if (event.which != 8 && isNaN(String.fromCharCode(event.which))) {
            event.preventDefault();
        } else {
            $(this).val($(this).val().toUpperCase());
            if (event.keyCode == 32 || event.keyCode == 13) {
                $('.no-polisi').val($('.no-polisi').val().replace(/\s/g, ''));
                $(".code-polisi").focus();
            }
        }
    });
    $('.no-polisi').on('input', function() {
        var maxLength = parseInt($(this).attr('maxlength'));
        var currentLength = $(this).val().length;

        if (currentLength >= maxLength) {
            $('.code-polisi').focus();
        }
    });
    $('.code-polisi').on('input', function() {
        var currentLength = $(this).val().length;
        $(this).val($(this).val().toUpperCase());

        if (currentLength == 0) {
            $('.no-polisi').focus();
        } else if (currentLength == 2) {
            $('.tombol-submit').focus();
        }

    });

    $('.warna-kb-baru').keyup(function() {
        $(this).val($(this).val().toUpperCase());
    });
    </script>
</body>

</html>