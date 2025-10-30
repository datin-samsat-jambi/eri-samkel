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

    jQuery.validator.addMethod("validUsername", function(value, element) {
        return /^[a-zA-Z0-9_.-]+$/.test(value);
    }, "Username tidak boleh mengandung spasi");
    jQuery("#form-tambah-user").validate({
        rules: {
            nama_lengkap: {
                required: !0,
            },
            username: {
                required: !0,
                validUsername: true,
                maxlength: 15
            },
            password: {
                required: !0,
                minlength: 5
            },
            kd_wilayah: {
                required: true
            },
            kd_lokasi: {
                required: true
            },
            kd_user: {
                required: true
            },
            printer_term: {
                required: false
            },

        },
        messages: {
            nama_lengkap: {
                required: "Nama lengkap wajib diisi",
            },
            username: {
                required: "Username wajib diisi",
                maxlength: "Username maksimal 15 karakter"
            },
            password: {
                required: "Password wajib diisi",
                minlength: "Password minimal harus berjumlah 5 karakter"
            },
            kd_wilayah: "Harap pilih salah satu wilayah!",
            kd_lokasi: "Harap pilih salah satu lokasi!",
            kd_user: "Harap pilih salah satu role!",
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
    jQuery("#form-edit-user").validate({
        rules: {
            nama_lengkap: {
                required: !0,
            },
            username: {
                required: !0,
                validUsername: true,
                maxlength: 15
            },
            password: {
                minlength: 5,

            },
            kd_wilayah: {
                required: true
            },
            kd_lokasi: {
                required: true
            },
            kd_user: {
                required: true
            },
            printer_term: {
                required: false
            },

        },
        messages: {
            nama_lengkap: {
                required: "Nama lengkap wajib diisi",
            },
            username: {
                required: "Username wajib diisi",
                maxlength: "Username maksimal 15 karakter"
            },
            password: {
                required: "Password wajib diisi",
                minlength: "Password minimal harus berjumlah 5 karakter"
            },
            kd_wilayah: "Harap pilih salah satu wilayah!",
            kd_lokasi: "Harap pilih salah satu lokasi!",
            kd_user: "Harap pilih salah satu role!",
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





    $('#form-tambah-user [name="kd_wilayah"]').on('change ', function() {
        var selectedWilayah = $(this).val();

        // Clear previous options
        $('#form-tambah-user [name="kd_lokasi"]').empty();

        // Make an AJAX request to fetch options based on the selectedWilayah
        $.ajax({
            url: "<?php echo base_url() ?>user/get_kd_lokasi_options",
            method: 'POST',
            data: {
                kd_wilayah: selectedWilayah
            },
            dataType: 'json',
            success: function(data) {
                // Populate options based on the response
                var options = data.map(function(item) {
                    return '<option value="' + item.kd_lokasi + '">' + item.kd_lokasi +
                        " - " + item.nm_lokasi + '</option>';
                });

                // Append the options to the dropdown
                $('#form-tambah-user [name="kd_lokasi"]').html(options.join(''));
            },
            error: function(xhr, status, error) {
                console.error('Error fetching kd_lokasi options:', error);
            }
        });
    });

    $('#form-edit-user [name="kd_wilayah"]').on('change ', function() {
        var selectedWilayah = $(this).val();

        // Clear previous options
        $('#form-edit-user [name="kd_lokasi"]').empty();

        // Make an AJAX request to fetch options based on the selectedWilayah
        $.ajax({
            url: "<?php echo base_url() ?>user/get_kd_lokasi_options",
            method: 'POST',
            data: {
                kd_wilayah: selectedWilayah
            },
            dataType: 'json',
            success: function(data) {
                // Populate options based on the response
                var options = data.map(function(item) {
                    return '<option value="' + item.kd_lokasi + '">' + item.kd_lokasi +
                        " - " + item.nm_lokasi + '</option>';
                });

                // Append the options to the dropdown
                $('#form-edit-user [name="kd_lokasi"]').html(options.join(''));
            },
            error: function(xhr, status, error) {
                console.error('Error fetching kd_lokasi options:', error);
            }
        });
    });


    $(document).on('click', '.editButton', function() {
        var userId = $(this).data('id');

        $.ajax({
            url: '<?php echo base_url() ?>user/get_user_details/' + userId,
            method: 'GET',
            dataType: 'json',
            success: function(data) {
                if (data && data.userDetails) {
                    $.ajax({
                        url: "<?php echo base_url() ?>user/get_kd_lokasi_options",
                        method: 'POST',
                        data: {
                            kd_wilayah: data.userDetails.kd_wilayah
                        },
                        dataType: 'json',
                        success: function(data2) {
                            var options = data2.map(function(item) {
                                return '<option value="' + item.kd_lokasi +
                                    '">' +
                                    item.kd_lokasi + " - " + item
                                    .nm_lokasi + '</option>';
                            });
                            $('#form-edit-user [name="kd_lokasi"]').html(options
                                .join(''));
                            $('#form-edit-user [name="kd_lokasi"]').val(data
                                .userDetails.kd_lokasi);
                        },
                        error: function(xhr, status, error) {
                            console.error('Error fetching kd_lokasi options:',
                                error);
                        }
                    });

                    $('#form-edit-user [name="id"]').val(userId);
                    $('#form-edit-user [name="nama_lengkap"]').val(data.userDetails
                        .nama_lengkap);
                    $('#form-edit-user [name="username"]').val(data.userDetails.username);
                    $('#form-edit-user [name="password"]').val('');
                    $('#form-edit-user [name="kd_wilayah"]').val(data.userDetails.kd_wilayah);
                    $('#form-edit-user [name="kd_user"]').val(data.userDetails.kd_user);
                    $('#form-edit-user [name="printer_term"]').val(data.userDetails
                        .printer_term);

                    $('#modal-edit-user').modal('show');
                } else {
                    console.error('Invalid data received for user ID: ' + userId);
                }
            },
            error: function(xhr, status, error) {
                console.error('Error fetching user details:', error);
            }
        });
    });

    $(document).on('click', '.deleteButton', function() {
        var userId = $(this).data('id');
        Swal.fire({
            title: "Apakah anda yakin ingin menghapus data user?",
            text: "Data yang sudah dihapus tidak dapat dipulihkan kembali",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Ya",
            cancelButtonText: "Batalkan",
        }).then((result) => {
            console.log(result.value);

            if (result.value) {
                // disable the button
                $(this).prop('disabled', true);
                // change the button text to "Processing..."
                $(this).html('<i class="fa fa-spinner fa-spin"></i> Processing...');
                $.ajax({
                    type: 'POST',
                    url: '<?php echo base_url() ?>user/hapus_user',
                    data: {
                        id: userId
                    },
                    success: function(response) {
                        toastr.success('Data User Berhasil Di Hapus');

                        // reload page after success
                        location.reload();


                        // $('#ListDatatableView').DataTable().ajax
                        //     .reload(); // reload without page refresh
                    },
                    error: function(xhr, status, error) {
                        toastr.error('Gagal Menghapus User');
                    }
                });
            }
        });
    });


})(jQuery);
</script>
