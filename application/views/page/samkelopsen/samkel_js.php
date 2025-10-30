<script>
function loadkutipan() {


    $("#kutipan").css('display', 'block');
    $("#loading").css('display', 'block');
    $('#loadingDiv').show();
    $('#btnTetapkan').prop('disabled', true);
    $.ajax({
        url: "<?php echo base_url() ?>samkelopsen/penetapan",
        data: {
            no_polisi: $("#no_polisi").val(),
            no_notice: $("#no_notice").val(),
            no_daftar: $("#no_daftar").val(),
            tg_daftar: $("#tg_daftar").val(),
            kd_kec: $("input[name='kd_kec']").val(),
            kd_wilayah: $("input[name='kd_wilayah']").val(),
            no_ktp: $("input[name='no_ktp']").val(),
            no_kk: $("input[name='no_kk']").val(),
            no_bpkb: $("input[name='no_bpkb']").val(),
            no_stnk: $("input[name='no_stnk']").val(),
            no_chasis: $("input[name='no_chasis']").val(),
            no_mesin: $('input[name=no_mesin]').val(),

            jml_roda: $('input[name=jml_roda]').val(),
            jumlah_org: $('input[name=jumlah_org]').val(),
            jumlah_cc: $('input[name=jumlah_cc]').val(),
            th_rakitan: $('input[name=th_rakitan]').val(),
            th_buatan: $('input[name=th_buatan]').val(),
            milik_ke: $('input[name=milik_ke]').val(),
            tg_awal_stnk: $('input[name=tg_awal_stnk]').val(),
            tg_akhir_stnk: $('input[name=tg_akhir_stnk]').val(),


            kd_jen_milik: $('input[name=kd_jen_milik]').val(),
            kd_trf_swd: $('input[name=kd_trf_swd]').val(),
            nm_jen_milik: $('input[name=nm_jen_milik]').val(),
            kd_fungsi: $('input[name=kd_fungsi]').val(),
            nm_fungsi: $('input[name=nm_fungsi]').val(),
            kd_plat: $('input[name=kd_plat]').val(),
            nm_pemilik: $('input[name=nm_pemilik]').val(),
            al_pemilik: $('input[name=al_pemilik]').val(),
            warna_kb: $('input[name=warna_kb]').val(),
            nm_merek_kb: $('input[name=nm_merek_kb]').val(),
            nm_model_kb: $('input[name=nm_model_kb]').val(),
            nm_jenis_kb: $('input[name=nm_jenis_kb]').val(),
            nm_plat: $('input[name=nm_plat]').val(),
            nm_bbm: $('input[name=nm_bbm]').val(),
        },
        type: 'post',
        success: function(response) {
            $('#loadingDiv').hide();
            $('#btnTetapkan').prop('disabled', false);
            response = JSON.parse(response);
            if (!response.success) {
                $('#loadingDiv').hide();
                $('#btnTetapkan').prop('disabled', false);
                toastr.error(
                    `Terjadi Kesalahan : ${response.error}`
                );
                return
            }
            const data = response.data;
            console.log(data);
            $('input[name=no_trn]').val(data.data_penetapan.no_trn)
            $('input[name=no_urut_trn]').val(data.data_penetapan.no_urut_trn)
            $('input[name=nopol]').val(data.data_penetapan.no_polisi)
            $('input[name=nomor_notice]').val(data.no_notice)
            $('input[name=tgl_daftar]').val(data.data_penetapan.tg_daftar)
            $('input[name=tg_daftar]').val(data.data_penetapan.tg_daftar)
            $('input[name=tg_awal_pkb_baru]').val(data.data_penetapan.tg_awal_pkb_baru)
            $('input[name=tg_akhir_pkb_baru]').val(data.data_penetapan.tg_akhir_pkb_baru)
            $('input[name=tg_awal_jr_baru]').val(data.data_penetapan.tg_awal_jr_baru)
            $('input[name=tg_akhir_jr_baru]').val(data.data_penetapan.tg_akhir_jr_baru)
            $('input[name=jml_total]').val(data.tot_pkb_akhir + data.tot_opsen_pkb_akhir + data
                .tot_swd_akhir)
            $('input[name=jml_tetap]').val(data.tot_pkb_akhir + data.tot_opsen_pkb_akhir + data
                .tot_swd_akhir)


            $("#tgl-daftar").text(data.tg_daftar)
            $("#nama-pemilik").text(data.nm_pemilik)
            $("#alamat-pemilik").text(data.al_pemilik)
            $("#nama-merk-kb").text(data.nm_merek_kb)
            $("#nama-model-kb").text(data.nm_model_kb)
            $("#nama-jenis-kb").text(data.nm_jenis_kb)
            $("#jumlah-roda").text(data.jml_roda)
            $("#jumlah-seat").text(data.jumlah_org)
            $("#tahun-buat").text(data.th_buatan)
            $("#tahun-rakit").text(data.th_rakitan)
            $("#warna-kb").text(data.warna_kb)
            $("#jumlah-cc").text(data.jumlah_cc)
            $("#tanggal-faktur").text(data.tg_faktur)
            $("#tg_akhir_pkb_baru").text(data.tg_akhir_pkb_yad)
            $("#tg_akhir_pkb_yl").text(data.tg_akhir_pkb)
            $("#tg_akhir_swdkllj").text(data.tg_akhir_jr_yad)
            $('#detail_penetapan').hide();
            $("#card_penetapan").toggleClass(
                "d-none");
            const pkb = {
                pokok: data.pok_pkb_akhir.toLocaleString(),
                denda: data.den_pkb_akhir.toLocaleString(),
                total: data.tot_pkb_akhir.toLocaleString()
            };
            const swd = {
                pokok: data.swd_tot_pok.toLocaleString(),
                denda: data.swd_tot_den.toLocaleString(),
                total: data.swd_tot_sel.toLocaleString()
            };
            const opsenPkb = {
                pokok: data.pok_opsen_pkb_akhir.toLocaleString(),
                denda: data.den_opsen_pkb_akhir.toLocaleString(),
                total: data.tot_opsen_pkb_akhir.toLocaleString()
            };

            const seluruh = {
                pokok: (data.pok_pkb_akhir + data.swd_tot_pok + data.pok_opsen_pkb_akhir)
                    .toLocaleString(),
                denda: (data.den_pkb_akhir + data.swd_tot_den + data.den_opsen_pkb_akhir)
                    .toLocaleString(),
                total: (data.tot_pkb_akhir + data.swd_tot_sel + data.tot_opsen_pkb_akhir)
                    .toLocaleString(),
            }

            $("#pokok_pkb").text(pkb.pokok);
            $("#denda_pkb").text(pkb.denda);
            $("#total_pkb").text(pkb.total);

            $("#pokok_swd").text(swd.pokok);
            $("#denda_swd").text(swd.denda);
            $("#total_swd").text(swd.total);

            $("#pokok_opsen_pkb").text(opsenPkb.pokok);
            $("#denda_opsen_pkb").text(opsenPkb.denda);
            $("#total_opsen_pkb").text(opsenPkb.total);

            $("#total_pokok").text(seluruh.pokok);
            $("#total_denda").text(seluruh.denda);
            $("#total_seluruh").text(seluruh.total);

            $('.no_trn').text(data.no_trn);
            $('.njkb').text(data.njkb);
            $('.is_pemutihan').text(data.pemutihan == 'T' ? 'Tidak' : 'Ya');
            const masa_pkb = `${data.jml_thn_pkb} Tahun ${data.jml_bln_pkb} Bulan`;
            $('.masa_pkb').text(masa_pkb);
            $('.jml_thn_opsen').text(`${data.jml_thn_opsen} Tahun`);


            const fillDetailsValue = (prefix, dataArray) => {
                dataArray.forEach((value, index) => {
                    $(`#${prefix}-${index}`).html(value.toLocaleString());
                });
            };

            const createPophover = (prefix, data, dataRumus) => {
                data.forEach((value, index) => {
                    $(`#${prefix}-${index}`).popover({
                        content: dataRumus[index],
                        title: 'Rumus',
                        trigger: 'hover',
                        placement: 'top'
                    });
                });
            };

            fillDetailsValue('pkb-pok', data.pkb_pok);
            fillDetailsValue('pkb-den', data.pkb_den);
            fillDetailsValue('opsen-pkb-pok', data.opsen_pkb_pok);
            fillDetailsValue('opsen-pkb-den', data.opsen_pkb_den);
            fillDetailsValue('swd-pok', data.swd_pok);
            fillDetailsValue('swd-den', data.swd_den);


            createPophover('pkb-pok', data.pkb_pok, data.rumus_pkb_pok);
            createPophover('pkb-den', data.pkb_den, data.rumus_pkb_den);
            createPophover('opsen-pkb-pok', data.opsen_pkb_pok, data.rumus_opsen_pkb_pok);
            createPophover('opsen-pkb-den', data.opsen_pkb_den, data.rumus_opsen_pkb_den);



            // const pophover =
            //     `
            // <button type="button" class="btn btn-primary btn-sm px-4 " data-bs-container="body" data-bs-toggle="popover" data-bs-placement="top" data-bs-content="${data.rumus_pkb_pok[]}" title="" data-bs-original-title="Perhitungan PKB" aria-describedby="popover238956">${data.pkb_pok[]}</button>`;






            toastr.success(
                "Berhasil Melakukan Penetapan"
            );
            $('#btn-bayar').focus();

        },
        error: function(response) {
            $('#loadingDiv').hide();
            $('#btnTetapkan').prop('disabled', false);
        }
    });

}

function cekStatus() {


    console.log('masuk');
    const payload = {
        no_polisi: $('#no_polisi').val(),
        no_trn: $('#no_trn').val(),
    };
    $.ajax({
        url: '<?php echo base_url() ?>samkelopsen/cekstatuspembayaran',
        type: 'POST',
        dataType: 'json',
        data: payload,
        success: function(response) {
            console.log(response);
            // Perform operation on the return value
            if (response.isPaid) {
                swal({
                    type: 'success',
                    title: 'Pembayaran Berhasil',
                    text: 'Pembayaran telah dikonfirmasi',
                }).then(function() {
                    $('#btn-bayar').prop('disabled', false);
                    $("#form-cetak").submit();
                });
            } else {
                console.log('masih belum dibayar');
                setTimeout(cekStatus, 2000); // Retry after 2 seconds
            }
        },
        error: function(response) {
            // Error occurred while sending the AJAX request
            console.log('error');
            setTimeout(cekStatus, 2000)
        }
    });
}

function set_kd_merek_kb(kd_merek_kb, nm_merek_kb, nm_jenis_kb, nm_model_kb) {
    if (nm_jenis_kb.includes("MOTOR") == true) {
        nm_jenis_kb = "SEPEDA MOTOR";
    }

    var dataset = {
        'nm_jenis_kb': nm_jenis_kb,
    }

    $.ajax({
        type: "POST",
        url: "<?php echo base_url(); ?>/samkelopsen/cariKodeJenisKB",
        data: dataset,
        success: function(response) {
            data = JSON.parse(response);
            // console.log(data);

            $('input[name=kd_merek_kb]').val(kd_merek_kb);
            $('input[name=nm_merek_kb]').val(nm_merek_kb);
            $('input[name=kd_jenis_kb]').val(data['kd_jenis_kb']);
            $('input[name=nm_jenis_kb]').val(nm_jenis_kb);
            $('input[name=nm_model_kb]').val(nm_model_kb)
            $('input[name=nm_jenis_kb_rb]').val(nm_jenis_kb);
            $('input[name=kd_merek_kb_rb]').val(kd_merek_kb);
            $("#kode-merek-required").css('display', 'none');
        },
        error: function() {
            alert("failure");
        }
    });
}

function formatRupiah(angka) {
    var reverse = angka.toString().split('').reverse().join('');
    var ribuan = reverse.match(/\d{1,3}/g);
    var formatted = ribuan.join('.').split('').reverse().join('');
    return 'Rp' + formatted;
}

$(document).ready(function() {

    let buttonClicked = false;
    $('#modalKodeMerek').on('hidden.bs.modal', function() {
        $(this).find('form').trigger('reset');
        $("#koding").html('');
    });
    $("input#cari").click(function() {
        const data = {
            'nm_merek_kb': $("#nm_merek_kb").val(),
            'nm_jenis_kb': $("#nm_jenis_kb").val(),
            'nm_model_kb': $("#nm_model_kb").val(),
        };
        console.log(data);
        if (data.nm_merek_kb == '' && data.nm_jenis_kb == '' && data.nm_model_kb == '') {
            toastr.error("Data harus diisi!!!");
            return;
        }
        $("#koding").html(`
        <div class="content" id="loading_modal" style="display: block;color: orange;padding-top: 10px;padding-bottom: 10px;">
            <h3>Processing...<h3>
        </div>`);

        $.ajax({
            type: "POST",
            url: "<?php echo base_url(); ?>samkelopsen/carikodemerk",
            data: data,
            success: function(msg) {
                $("#koding").html('');
                $("#koding").html(msg)
            },
            error: function() {
                alert("failure");
            }
        });
    });


    $('#form-cetak').submit(function(e) {
        e.preventDefault();
        $('#loadingDiv').show();
        $('#btn-bayar').prop('disabled', true);


        let metode_bayar = $('select[name="metode_bayar"]').val();

        if (metode_bayar == null || metode_bayar == '' || metode_bayar == 'null') {
            $('#loadingDiv').hide();
            $('#btn-bayar').prop('disabled', false);
            toastr.error("Pilih metode pembayaran terlebih dahulu");
            $('select[name="metode_bayar"]').focus();
            return;
        }

        // If form validation passes, submit the form
        this.submit();
    });

    $('#metode_bayar').change(function() {
        if ($(this).val() === 'qris') {
            $('#buttonColumn').show();
            $('#selectColumn').removeClass('col-md');
            $('#selectColumn').addClass('col-md-8');
            $('#btn-bayar').prop('disabled', true);
        } else {
            $("#card-qris").hide();
            $('#buttonColumn').hide();
            $('#selectColumn').removeClass('col-md-8');
            $('#selectColumn').addClass('col-md');
            $('#btn-bayar').prop('disabled', false);
        }
    });

    $("#generateQRISButton").click(() => {
        $('#loadingDiv').show();
        const data = {
            jml_total: parseInt($("#jml_total").val()),
            no_polisi: $('#no_polisi').val(),
            no_trn: $('#no_trn').val(),
            kd_lokasi: $('#kd_lokasi').val(),
            tg_awal_pkb: $('#tg_awal_pkb_baru').val(),
            tg_akhir_pkb: $('input[name=tg_akhir_pkb_baru]').val(),
            tg_awal_swdkllj: $('#tg_awal_jr_baru').val(),
            tg_akhir_swdkllj: $('#tg_akhir_jr_baru').val(),
            tg_daftar: $('#tgl_daftar').val(),
            tg_daftar: $('#tg_daftar').val(),
        }
        $('#btn-bayar').prop('disabled', true);
        console.log(data);

        $.ajax({
            type: "post",
            data: data,
            url: "<?php echo base_url() ?>samkelopsen/generateQris",
            success: function(response) {
                response = JSON.parse(response);
                $('#loadingDiv').hide();
                if (!response.success) {
                    $("#card-qris").hide();
                    toastr.error(
                        `Terjadi Kesalahan Saat Generate QRIS`
                    );
                    console.log(response);
                    return;
                }
                const data = response.data;
                const qrImageUrl = `<?php echo base_url() ?>qr/${data.crc}.png`;
                var date = new Date(data.tutup_transaksi);

                // Define an array for the days of the week in Indonesian
                var daysOfWeek = [
                    "Minggu", "Senin", "Selasa", "Rabu", "Kamis", "Jumat", "Sabtu"
                ];

                // Format the date in the desired format
                var formattedDate = daysOfWeek[date.getDay()] + ', ' + date
                    .toLocaleDateString('id-ID', {
                        day: 'numeric',
                        month: 'long',
                        year: 'numeric',
                        hour: 'numeric',
                        minute: 'numeric'
                    });

                $("#qrcode").attr("src", qrImageUrl);
                $("#jumlah_bayar").text(formatRupiah(data.nominal))
                $("#batas_bayar").text(formattedDate)
                $("#bts_bayar").val(formattedDate)
                $("#crc").val(data.crc)
                $("#card-qris").show();

                cekStatus();


            },
            error: function(response) {
                $("#card-qris").hide();
                toastr.error(
                    `Terjadi Kesalahan Saat Generate QRIS`
                );
                console.log(response);
            }
        });
    })

    $("#printQrButton").click(() => {
        const data = {
            crc: $("#crc").val(),
            no_polisi: $('#no_polisi').val(),
            no_polisi: $('#bts_bayar').val(),
            jml_total: formatRupiah($("#jml_total").val()),
        }

        $.ajax({
            type: "post",
            data: data,
            url: "<?php echo base_url() ?>samkelopsen/printQRCode",
            success: function(response) {
                response = JSON.parse(response);
                if (!response.success) {
                    toastr.error(
                        `Terjadi Kesalahan Saat Cetak QR`
                    );
                    console.log(response);
                    return;
                }
                const data = response.data;
                toastr.success(
                    `Berhasil Cetak QR`
                );
            },
            error: function(response) {
                $("#card-qris").hide();
                toastr.error(
                    `Terjadi Kesalahan Saat Cetak QR`
                );
                console.log(response);
            }
        });
    })

    hotkeys('ctrl+x', function(event, handler) {
        // Prevent the default refresh event under WINDOWS system
        event.preventDefault()
        window.open("<?php echo base_url() ?>", "_self")
    });

    hotkeys('ctrl+r', function(event, handler) {
        // Prevent the default refresh event under WINDOWS system
        event.preventDefault(); // Prevent the default browser refresh behavior

        // Use jQuery to open the modal
        $('#modal-rincian-pkb').modal('show');
    });
    hotkeys('x', function(event, handler) {
        // Prevent the default refresh event under WINDOWS system
        event.preventDefault()
        window.open("<?php echo base_url() ?>samkelopsen", "_self")
    });

    hotkeys('enter', function(event, handler) {
        console.log('msuk');
        if (event.target.tagName !== 'INPUT' || event.target.tagName !== 'BUTTON') {
            $("#btnTetapkan").focus();
        }
    });

});
</script>