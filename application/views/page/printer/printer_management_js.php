<script>
(function($) {
    "use strict"


    //ListDatatableView
    var table = $('#ListDatatableView').DataTable({
        searching: false,
        paging: true,
        select: false,
        //info: false,
        lengthChange: false,
        language: {
            paginate: {
                next: '<i class="fa fa-angle-double-right" aria-hidden="true"></i>',
                previous: '<i class="fa fa-angle-double-left" aria-hidden="true"></i>'
            }
        }

    });


    jQuery('.dataTables_wrapper select').selectpicker();

    jQuery("#form-tambah-printer").validate({
        rules: {
            term_id: {
                required: !0,
            },
            printer_terminal: {
                required: !0,
            },

        },
        messages: {
            term_id: {
                required: "Term ID Wajib Diisi",
            },
            printer_terminal: {
                required: "Printer Terminal Wajib Diisi",
            },
        },

        ignore: [],
        errorClass: "invalid-feedback animated fadeInUp",
        errorElement: "div",
        errorPlacement: function(error, element) {
            error.appendTo(element.parents('.form-group').find('.feedback'));
        },

        highlight: function(e) {
            jQuery(e).closest(".form-group").removeClass("is-invalid").addClass("is-invalid")
        },
        success: function(e) {
            jQuery(e).closest(".form-group").removeClass("is-invalid"), jQuery(e).remove()
        },
        submitHandler: function(form) {
            form.submit();
        }
    });
    jQuery("#form-edit-printer").validate({
        rules: {
            term_id: {
                required: !0,
            },
            printer_terminal: {
                required: !0,
            },

        },
        messages: {
            term_id: {
                required: "Term ID Wajib Diisi",
            },
            printer_terminal: {
                required: "Printer Terminal Wajib Diisi",
            },
        },

        ignore: [],
        errorClass: "invalid-feedback animated fadeInUp",
        errorElement: "div",
        errorPlacement: function(error, element) {
            error.appendTo(element.parents('.form-group').find('.feedback'));
        },

        highlight: function(e) {
            jQuery(e).closest(".form-group").removeClass("is-invalid").addClass("is-invalid")
        },
        success: function(e) {
            jQuery(e).closest(".form-group").removeClass("is-invalid"), jQuery(e).remove()
        },
        submitHandler: function(form) {
            form.submit();
        }
    });








    $('.editButton').on('click', function() {
        // Retrieve the user ID from the data-id attribute
        var term_id = $(this).data('term_id');

        // Make an AJAX request to fetch user details based on the user ID
        $.ajax({
            url: '<?=base_url()?>printer/get_printer_detail/' +
                term_id, // Replace with your actual URL
            method: 'GET',
            dataType: 'json',
            success: function(data) {

                // Check if data is not empty and has the expected structure
                if (data && data.printerDetail) {
                    $('#form-edit-printer [name="id"]').val(term_id);
                    $('#form-edit-printer [name="term_id"]').val(data
                        .printerDetail
                        .term_id);
                    $('#form-edit-printer [name="printer_terminal"]').val(data
                        .printerDetail.printer_terminal);

                    // Show the modal
                    $('#modal-edit-printer').modal('show');

                } else {
                    // Handle empty or unexpected data
                    console.error('Invalid data received for Printer ID: ' + term_id);
                }
            },
            error: function(xhr, status, error) {
                console.error('Error fetching user details:', error);
            }
        });
    });

    $('.deleteButton').on('click', function() {
        var termId = $(this).data('term_id');
        Swal.fire({
            title: "Apakah anda yakin ingin menghapus data Printer?",
            text: "Data yang sudah dihapus tidak dapat dipulihkan kembali",
            type: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Ya",
            cancelButtonText: "Batalkan",
        }).then((isConfirmed) => {
            if (isConfirmed.value) {
                $.ajax({
                    type: 'POST',
                    url: '<?=base_url()?>printer/hapus_printer', // Replace with the correct URL
                    data: {
                        term_id: termId
                    },
                    success: function(response) {
                        toastr.success('Data Printer Berhasil Di Hapus');;
                        window.location.reload();
                    },
                    error: function(xhr, status, error) {
                        // Handle error response, if needed
                        toastr.error('Gagal Menghapus User');
                    }
                });
            } else {
                Swal.close();
            }
        });
    });

})(jQuery);
</script>