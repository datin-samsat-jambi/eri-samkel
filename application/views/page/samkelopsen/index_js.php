<script>
(function($) {
    "use strict"

    const condition = "<?=$is_today_already_close?>";
    console.log(condition);
    if (condition) {
        $("#btn-no-notice").prop('disabled', true);
        $("#btn-no-polisi").prop('disabled', true);

        $('#btn-proses').prop('disabled', true);
        Swal.fire({
            title: "Transaksi Hari Ini sudah ditutup",
            text: "Proses Tutup Transaksi Hari ini sudah dilakukan, proses tidak dapat dilanjutkan.",
            type: "warning",

        }).then(() => {
            $('#loadingDiv').show();
            setTimeout(() => {
                window.open("<?=base_url()?>", "_self")
            }, 1000);
        })
    }

    if (<?=$isBukanJamOperasional?>) {
        $("#btn-no-notice").prop('disabled', true);
        $("#btn-no-polisi").prop('disabled', true);

        $('#btn-proses').prop('disabled', true);
        Swal.fire({
            title: "Sudah Diluar Jam Operasional",
            text: "Jam saat ini sudah diluar jam operasional, proses tidak dapat dilanjutkan.",
            type: "warning",

        }).then(() => {
            $('#loadingDiv').show();
            setTimeout(() => {
                window.open("<?=base_url()?>", "_self")
            }, 1000);
        })
    }


})(jQuery);
</script>