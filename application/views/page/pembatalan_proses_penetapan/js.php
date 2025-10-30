<script>
$("#form-batal-penetapan").submit(function(e) {
    e.preventDefault();
    var form = $(this);
    Swal.fire({
        title: "Konfirmasi Pembatalan Penetapan ?",
        text: "Apakah yakin ingin membatalkan penetapan ?",
        type: "warning",
        showCancelButton: true,
        confirmButtonColor: "#DD6B55",
        confirmButtonText: "Ya, Batalkan Penetapatan !!",
    }).then((result) => {
        if (result.value) {
            Swal.fire({
                title: "Berhasil!",
                text: "Transaksi Penetapan Dibatalkan.",
                type: "success",
                timer: 2000,
                showConfirmButton: false
            })
            setTimeout(function() {
                form.unbind('submit')
                    .submit();
            }, 2000);
        } else {
            // swal("Your imaginary file is safe!");
        }
    });


});
</script>