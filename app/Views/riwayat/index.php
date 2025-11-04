<?= $this->extend('layouts/main'); ?>

<?= $this->section('content'); ?>


<div class="page-wrapper">
    <div class="page-content">
        <div class="row">
            <div class="col-12 col-md-12 d-flex">
                <div class="card radius-10 w-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <h5 class="mb-0">Riwayat Pembelian</h5>
                            <?php if ($feature['create_action'] == 1) : ?>
                                <button type="button" onclick="ViewData(0)" class="btn btn-primary"><i class="bx bx-plus mr-1"></i>Tambah</button>
                            <?php endif ?>

                        </div>
                        <br>

                        <div class="row">
                            <div class="col-3">
                                <label class="form-label" for="status">Tanggal</label>
                                <div class="row">
                                    <input type="text" name="tanggal" id="tanggal" class="form-control">
                                </div>
                            </div>
                        </div>

                        <hr>
                        <div class="table-responsive">
                            <table id="riwayatTable" class="table table-striped table-bordered" style="width:100%">
                                <thead>
                                    <tr>
                                        <th width='5%'>Action</th>
                                        <th>#</th>
                                        <th>KD Booking</th>
                                        <th>Bis</th>
                                        <th>Nama</th>
                                        <th>Asal</th>
                                        <th>Tujuan</th>
                                        <th>Total Kursi</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>

                            </table>
                        </div>
                    </div>

                </div>
            </div>

            <div class="modal fade" id="addModal" tabindex="-1" aria-labelledby="addModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="addModalLabel">Tambah Riwayat</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <input type="hidden" name="id_riwayat" id="id_riwayat">
                            <div class="mb-3">
                                <label class="form-label">Nama Riwayat / Kabupaten</label>
                                <input class="form-control" type="text" name="nm_riwayat" id="nm_riwayat" placeholder="KOTA AGEN DAMRI">
                            </div>
                            <div class="mb-3">
                                <label>Active</label>
                                <select name="active" id="active" class="form-control">
                                    <option value="1">Active</option>
                                    <option value="0">Not Active</option>
                                </select>
                            </div>

                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button id="btn_save" type="button" class="btn btn-primary">Save changes</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" data-bs-backdrop="static" id="bayarModal" tabindex="-1" aria-labelledby="bayarModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="bayarModalLabel">Bayar Tiket</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="d-flex flex-column align-items-center gap-3">
                                <div class="col-md-8">
                                    <div class="mb-3">
                                        <label for="" class="form-label">KD Booking</label>
                                        <input type="text" class="form-control" name="kd_booking" id="kd_booking">
                                    </div>
                                    <div class="mb-3">
                                        <label for="" class="form-label flex-fill">Jenis Pembayaran</label>
                                        <select name="jenis_bayar" id="jenis_bayar" class="form-control select2" style="width: 100%;">

                                        </select>
                                    </div>
                                </div>
                                <button id="btn_generate" type="button" class="btn btn-dark" hidden><i class="bx bx-customize mr-1"></i>Generate</button>
                                <button id="btn_loader_generate" class="btn btn-primary" type="button" disabled="" hidden> <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                    Loading...</button>
                                <button id="btn_bayar" type="button" class="btn btn-primary" hidden><i class="bx bx-wallet mx-1"></i><br>Bayar</button>
                                <div class="d-flex flex-column justify-content-center" id="qris_image"></div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" data-bs-backdrop="static" id="tiketModal" tabindex="-1" aria-labelledby="tiketModalLabel" aria-hidden="true">
                <div id="modalDialog" class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <!-- <h5 class="modal-title" id="tiketModalLabel">Tiket</h5> -->
                            <button class="btn btn-sm btn-primary" id="btn_cetak"><i class="bx bx-printer"></i>Cetak</button>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body" style="font-size: 9pt;">
                            <input type="hidden" name="h_kd_booking" id="h_kd_booking">
                            <div class="d-flex overflow-auto flex-nowrap gap-3" id="previewTiket">

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div><!--End Row-->
    </div>
</div>


<?= $this->endSection(); ?>

<?= $this->section('script'); ?>

<script>
    var tanggal = flatpickr('#tanggal', {
        // minDate: "today",
        static: true,
    })
    tanggal.setDate(new Date())

    var riwayatTable = $('#riwayatTable').DataTable({
        "ordering": false,
        "scrollX": true,
        "processing": true,
        "serverSide": true,
        oLanguage: {
            sProcessing: $('.loader').hide()
        },
        ajax: {
            url: "<?= base_url() ?>riwayat/ax_data_riwayat",
            type: 'POST',
            data: function(d) {
                return $.extend({}, d, {
                    "tanggal": $('#tanggal').val(),
                });
            }
        },
        columns: [{
                data: "id_reservasi",
                render: function(data, type, full, meta) {
                    var str = '';
                    var kd_booking = "'" + full.kd_booking + "'";
                    if (full.status == 0) {
                        str = '<a onClick="viewData(' + kd_booking + ', ' + full.status + ')" class="btn btn-secondary btn-sm"><i class="bx bx-money"></i> Bayar</a>'
                    } else if (full.status == 1) {
                        str = '<a onClick="viewData(' + kd_booking + ', ' + full.status + ')" class="btn btn-success btn-sm"><i class="bx bx-barcode-reader"></i> Tiket</a>'
                    }

                    return str;
                }
            },
            {
                data: "id_reservasi"
            },
            {
                data: "kd_booking",
                class: "text-wrap"
            },
            {
                data: "bis",
                class: "text-wrap"
            },
            {
                data: "nama",
                class: "text-wrap"
            },
            {
                data: "nm_asal",
                class: "text-wrap"
            },
            {
                data: "nm_tujuan",
                class: "text-wrap"
            },
            {
                data: "total_kursi",
                class: "text-wrap"
            },
            {
                data: "status",
                render: function(data, type, full, meta) {
                    var str = "";
                    if (data == 0) {
                        str = '<span class="badge bg-secondary">Belum Bayar</span>'
                    } else if (data == 1) {
                        str = '<span class="badge bg-success">Lunas</span>'
                    } else if (data == 2) {
                        str = '<span class="badge bg-danger">Expired</span>'
                    }
                    return str;
                }
            },
        ]
    });

    function viewData(kd_booking, status) {
        var url = "<?= base_url() ?>riwayat/ax_data_riwayat_by_id";
        var data = {
            kd_booking: kd_booking,
            status: status,
        };

        $.ajax({
            url: url,
            method: 'POST',
            data: data
        }).done(function(data, textStatus, jqXHR) {
            var data = JSON.parse(data);
            var str = "";
            if (status == 0) {
                get_method()
                if (data['reservasi']['payment_method'] != undefined) {
                    $('#jenis_bayar').val(data['reservasi']['payment_method']).trigger('change')
                    $('#jenis_bayar').attr('disabled', true)
                    if (data['reservasi']['payment_method'] == 31) {
                        $('#btn_bayar').prop('hidden', true)
                        $('#btn_generate').prop('hidden', true)
                        $('#qris_image').html(`<div class="text-center fs-4" id="countdown"></div><img src="<?= base_url() ?>/riwayat/cetak_qr/ ${data['reservasi']['qr_string']}" alt="" /> <br> <button class="btn btn-primary" onclick="cekBayar('${data['reservasi']['kd_booking']}')">Cek Pembayaran</button>`)
                        startCountdown(data['reservasi']['expire_time_payment'])
                    }
                } else {
                    $('#jenis_bayar').val(0).trigger('change')
                    $('#jenis_bayar').prop('disabled', false)
                    $('#btn_bayar').prop('hidden', true)
                    $('#btn_generate').prop('hidden', true)
                }
                $('#kd_booking').val(data['reservasi']['kd_booking'])
                $('#kd_booking').attr('disabled', true)
                $('#bayarModal').modal('show');
            } else {
                $('#h_kd_booking').val(kd_booking)
                $.each(data['tiket'], function(index, value) {
                    str += '<div id="dataTiket">\
                                    <div class="d-flex flex-column align-items-center">\
                                        <h5><strong>D A M R I</strong></h5>\
                                        <img src="<?= base_url() ?>riwayat/QrImage/' + value['kd_tiket'] + '" alt="QR Code" width="100">\
                                        <div class="d-flex flex-column align-items-center">' + value['kd_tiket'] + '\
                                            <p class="text-center">\
                                                <span><b>' + data['reservasi']['trayek'] + '</b></span><br>\
                                                <span class="h6"><b>' + data['reservasi']['bis'] + ' | ' + data['reservasi']['jenis'] + '</b></span><br>\
                                                <span>' + data['reservasi']['tanggal'] + '</span>\
                                            </p>\
                                        </div>\
                                    </div>\
                                    <table class="ms-3 mb-2">\
                                        <tr>\
                                            <td>Nama</td>\
                                            <td>&ensp;: ' + value['penumpang_nama'] + '</td>\
                                        </tr>\
                                        <tr>\
                                            <td>Asal</td>\
                                            <td>&ensp;: ' + value['nm_asal'] + '</td>\
                                        </tr>\
                                        <tr>\
                                            <td>Tujuan</td>\
                                            <td>&ensp;: ' + value['nm_tujuan'] + '</td>\
                                        </tr>\
                                        <tr>\
                                            <td>Kursi</td>\
                                            <td>&ensp;: ' + value['kursi'] + '</td>\
                                        </tr>\
                                        <tr>\
                                            <td>Jam</td>\
                                            <td>&ensp;: ' + value['estimasi'] + '</td>\
                                        </tr>\
                                        <tr>\
                                            <td>Harga</td>\
                                            <td>&ensp;: ' + data['reservasi']['kd_uang'] + ' ' + rupiah(value['harga']) + '</td>\
                                        </tr>\
                                        <tr>\
                                            <td>Petugas</td>\
                                            <td>&ensp;: ' + data['reservasi']['idUser'] + '</td>\
                                        </tr>\
                                    </table>\
                                    <div class="">\
                                        <div class="d-flex justify-content-end"><i>Untuk Petugas</i></div>\
                                        <div class="text-center">------------ potong di sini ------------</div>\
                                        <div class="d-flex justify-content-end"><i>Untuk Penumpang</i></div>\
                                    </div>\
                                    <div class="d-flex flex-column align-items-center gap-1 mt-1">\
                                        <h5><strong>D A M R I</strong></h5>\
                                        <div class="d-flex flex-column align-items-center">' + value['kd_tiket'] + '\
                                        </div>\
                                    </div>\
                                    <table class="mt-2 ms-3">\
                                        <tr>\
                                            <td>Nama</td>\
                                            <td>&ensp;: ' + value['penumpang_nama'] + '</td>\
                                        </tr>\
                                        <tr>\
                                            <td>Asal</td>\
                                            <td>&ensp;: ' + value['nm_asal'] + '</td>\
                                        </tr>\
                                        <tr>\
                                            <td>Tujuan</td>\
                                            <td>&ensp;: ' + value['nm_tujuan'] + '</td>\
                                        </tr>\
                                        <tr>\
                                            <td>Kursi</td>\
                                            <td>&ensp;: ' + value['kursi'] + '</td>\
                                        </tr>\
                                        <tr>\
                                            <td>Jam</td>\
                                            <td>&ensp;: ' + value['estimasi'] + '</td>\
                                        </tr>\
                                        <tr>\
                                            <td>Harga</td>\
                                            <td>&ensp;: ' + data['reservasi']['kd_uang'] + ' ' + rupiah(value['harga']) + '</td>\
                                        </tr>\
                                    </table>\
                                    <div class="mt-3">\
                                        <span style="font-size: 7pt;">\
                                            <b>Ketentuan :</b><br>\
                                            - Harga tiket termasuk asuransi Jasa Raharja. <br>\
                                            - Tiket ini berlaku untuk satu orang dan satu kali perjalanan. <br>\
                                            - Reschedule dapat dilakukan 6 jam sebelum keberangkatan dengan\
                                            denda 10% dari harga tiket. <br>\
                                            - Pembatalan dapat dilakukan 6 jam sebelum keberangkatan dengan\
                                            denda 25% dari harga tiket, dan dicairkan maksimal tiga minggu. <br>\
                                            - Barang di atas 20 kg akan dikenakan biaya. <br>\
                                            - Dilarang membawa hewan peliharaan. <br>\
                                            - Penumpang bertanggung jawab atas barang bawaan sendiri. <br>\
                                            - Pemilik tiket menyetujui semua syarat ini. <br>\
                                            <b>Siap di tempat satu jam sebelum keberangkatan</b>\
                                        </span>\
                                    </div>\
                                </div>';
                })

                switch (data['tiket'].length) {
                    case 2:
                        $('#modalDialog').addClass('modal-lg');
                        break;
                    case 3:
                        $('#modalDialog').addClass('modal-xl');
                        break;
                    case 4:
                        $('#modalDialog').addClass('modal-fullscreen');
                        break;
                    default:
                        $('#modalDialog').addClass('');
                        break;

                }
                $('#previewTiket').html(str);
                $('#tiketModal').modal('show');
            }
        });
    }

    function get_method() {
        var url = "<?= base_url() ?>riwayat/ax_get_payment";
        $.ajax({
            url: url,
            method: 'POST',
        }).done(function(data, textStatus, jqXHR) {
            var data = JSON.parse(data);
            var str = "";
            str = '<option value="0">--Jenis Pembayaran--</option>';
            $.each(data['data'], function(index, value) {
                str += '<option value="' + value['id'] + '">' + value['nm_metode'] + '</option>'
            })
            $('#jenis_bayar').html(str);
        });
    }

    $('#jenis_bayar').on('change', function() {
        if ($('#jenis_bayar').val() != 31 && $('#jenis_bayar').val() != 0) {
            $('#btn_bayar').prop('hidden', false)
            $('#btn_generate').prop('hidden', true)
        } else if ($('#jenis_bayar').val() == 31) {
            $('#btn_bayar').prop('hidden', true)
            $('#btn_generate').prop('hidden', false)
        } else {
            $('#btn_bayar').prop('hidden', true)
            $('#btn_generate').prop('hidden', true)
            $('#qris_image').empty()
        }
    })

    $('#btn_generate').on('click', function() {
        $('#btn_generate').prop('hidden', true);
        $('#btn_loader_generate').prop('hidden', false);
        $('#jenis_bayar').attr('disabled', true);
        var url = "<?= base_url() ?>riwayat/axGenerateQr";
        var data = {
            kd_booking: $('#kd_booking').val(),
            jenis: $('#jenis_bayar').val()
        };
        $.ajax({
            url: url,
            method: 'POST',
            data: data
        }).done(function(data, textStatus, jqXHR) {
            var data = JSON.parse(data);
            $('#btn_generate').prop('hidden', true)
            $('#btn_loader_generate').prop('hidden', true);
            $('#qris_image').html(`<div class="text-center fs-4" id="countdown"></div><br><img src="<?= base_url() ?>/riwayat/cetak_qr/${data['qr']}" alt="" /> <br> <button class="btn btn-primary" onclick="cekBayar('${$('#kd_booking').val()}')">Cek Pembayaran</button>`)
            startCountdown(data['data']['expire_time_payment'])
        });
    })


    $('#btn_bayar').on('click', function() {
        var url = "<?= base_url() ?>riwayat/axBayar";
        var data = {
            kd_booking: $('#kd_booking').val(),
            jenis: $('#jenis_bayar').val()
        };
        $.ajax({
            url: url,
            method: 'POST',
            data: data
        }).done(function(data, textStatus, jqXHR) {
            var data = JSON.parse(data);
            showAlert(data['message'], data['status']);
            $('#bayarModal').modal('hide');
            riwayatTable.ajax.reload();
        });
    })

    $('#btn_save').on('click', function() {
        $('.loader').show()
        if ($('#nm_riwayat').val() == '') {
            showAlert('Nama Riwayat / Kabupaten Wajib Diisi', 'error');
            return;
        } else {
            var url = "<?= base_url() ?>riwayat/axSaveData";
            var data = {
                id_riwayat: $('#id_riwayat').val(),
                nm_riwayat: $('#nm_riwayat').val(),
                active: $('#active').val(),
            };

            $.ajax({
                url: url,
                method: 'POST',
                data: data
            }).done(function(data, textStatus, jqXHR) {
                var data = JSON.parse(data);
                $('.loader').hide()
                showAlert(data['message'], data['status']);
                $('#addModal').modal('hide');
                riwayatTable.ajax.reload();
            });
        }
    });

    function DeleteData(id_riwayat) {

        Swal.fire({
            title: "Are you sure?",
            text: "You won't be able to revert this!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Hapus"
        }).then((result) => {
            if (result.isConfirmed) {
                $('.loader').show()

                var url = "<?= base_url() ?>riwayat/axDeleteData";
                var data = {
                    id_riwayat: id_riwayat
                };

                $.ajax({
                    url: url,
                    method: 'POST',
                    data: data
                }).done(function(data, textStatus, jqXHR) {
                    var data = JSON.parse(data);

                    const status = data['status'] == 'success' ? 'success' : 'error'
                    $('.loader').hide()
                    showAlert(data['message'], status);
                    riwayatTable.ajax.reload();
                });
            }
        });

    }

    $('#tanggal').on('change', function() {
        riwayatTable.ajax.reload();
    })

    $('#btn_cetak').on('click', function() {
        // var url = "<?= base_url() ?>riwayat/cetak";
        // var data = {
        //     kd_booking: $('#h_kd_booking').val()
        // };

        // $.ajax({
        //     url: url,
        //     method: 'POST',
        //     data: data
        // }).done(function(data, textStatus, jqXHR) {
        //     var data = JSON.parse(data);
        //     if (data['status'] == 'success') {
        //         showAlert('Print selesai dilakukan', 'success');
        //     } else {
        //         showAlert(data['message'], 'error');
        //     }
        // });

        window.open('iwareprint://print?kd=' + $('#h_kd_booking').val())
    })

    function cekBayar(kd_booking) {
        var url = "<?= base_url() ?>riwayat/ax_cek_bayar";
        var data = {
            kd_booking: kd_booking
        };

        $.ajax({
            url: url,
            method: 'POST',
            data: data
        }).done(function(data, textStatus, jqXHR) {
            var data = JSON.parse(data);
            showAlert(data['message'], data['status']);
            if (data['status'] == 'success') {
                $('#bayarModal').modal('hide');
            }
        });
    }

    function startCountdown(targetTime) {
        // Tangani kasus di mana waktu target tidak valid
        if (!targetTime) {
            $("#countdown").html("Waktu tenggat tidak valid.");
            return;
        }

        var endTime = new Date(targetTime).getTime();

        // Perbarui hitung mundur setiap 1 detik
        var x = setInterval(function() {
            var now = new Date().getTime();
            var distance = endTime - now;

            // Hitung menit dan detik
            var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            var seconds = Math.floor((distance % (1000 * 60)) / 1000);
            if (minutes < 10) {
                minutes = "0" + minutes
            };

            if (seconds < 10) {
                seconds = "0" + seconds
            };

            // Tampilkan hasilnya
            $("#countdown").html(minutes + ":" + seconds);

            // Jika hitung mundur selesai
            if (distance < 0) {
                clearInterval(x);
                $("#countdown").html("WAKTU HABIS");
            }
        }, 1000);
    }

    // Tampilkan pesan "Memuat..." sebelum data diterima
    $("#countdown").html("Memuat...");

    // Panggil fungsi $.ajax() untuk mengambil waktu dari server
</script>

<?= $this->endSection() ?>