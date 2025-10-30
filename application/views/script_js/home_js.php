<?php if ($this->session->userdata('kd_user') == "sk") {?>
<script type="text/javascript">
//script untuk shortcut
hotkeys('a,b,c,d,e,f,g', function(event, handler) {
    //event.srcElement: input
    //event.target: input
    switch (handler.key) {
        case 'a':
            window.open("<?=base_url()?>samkelopsen", "_self")
            // alert('you pressed a!');
            break;
        case 'b':
            window.open("<?=base_url()?>CetakUlang", "_self")
            // alert('you pressed a!');
            break;
        case 'c':
            window.open("<?=base_url()?>LaporanPenerimaanHarian", "_self")
            // alert('you pressed a!');
            break;
        case 'd':
            window.open("<?=base_url()?>RekapitulasiPenerimaanHarian", "_self")
            break;
            // case 'e':
            //     window.open("<?=base_url()?>RekapitulasiPenerimaanHarian", "_self")
            //     break;
        default:
            ;
    }
});
</script>
<?php }?>
