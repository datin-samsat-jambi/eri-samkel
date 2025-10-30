<script>
(function($) {
    "use strict"

    const condition = "<?=$is_today_already_close?>";
    console.log(condition);
    if (condition) {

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
    console.log('hello-world');

    $("#btn-proses").click(() => {
        Swal.fire({
            title: "Apakah anda yakin ingin tutup transaksi hari ini?",
            text: "Data hari ini akan dikirim ke server induk dan dinyatakan selesai, proses ini tidak dapat dibatalkan",
            type: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Ya",
            cancelButtonText: "Batalkan",
        }).then((isConfirmed) => {
            if (isConfirmed.value) {
                console.log('clicked lur');
                $('#loadingDiv').show();
                $('#btn-proses').prop('disabled', true);
                $.ajax({
                    type: 'GET',
                    url: '<?=base_url()?>TutupTransaksiHarian/proses', // Replace with the correct URL
                    success: function(response) {
                        console.log(response);
                        // console.log(!response.success);
                        // if (!response.success) {
                        //     toastr.error('Gagal Update DB');
                        //     console.log(response);
                        //     $('#loadingDiv').hide();
                        //     $('#btn-proses').prop('disabled', false);
                        //     return
                        // }
                        toastr.success(
                            `Berhasil Tutup Transaksi Harian`
                        );
                        setTimeout(() => {
                            Swal.close();

                            $('#loadingDiv').hide();
                            // $('#btn-proses').prop('disabled', true);
                            window.open("<?=base_url()?>", "_self")
                        }, 1000);

                    },
                    error: function(xhr, status, error) {
                        // Handle error response, if needed
                        toastr.error('Gagal, Terjadi Kesalahan');
                        $('#loadingDiv').hide();
                        $('#btn-proses').prop('disabled', false);
                    }
                });
            } else {
                Swal.close();
            }
        });



    });
})(jQuery);
</script>