<?= $this->extend('layouts/main'); ?>

<?= $this->section('content'); ?>

<style>
    .btn-icon {
        --bs-btn-active-border-color: transparent;
        padding: 0;
        width: calc(2.309375rem + 2px);
        height: calc(2.309375rem + 2px);
        display: inline-flex;
        flex-shrink: 0;
        justify-content: center;
        align-items: center;
    }
</style>
<div class="page-wrapper">
    <div class="page-content">
        <div class="row">
            <div class="col-12 col-md-12 d-flex">
                <div class="card radius-10 w-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <h5 class="mb-0">Pesan Tiket</h5>
                            <?php if ($feature['create_action'] == 1) : ?>
                                <button type="button" onclick="ViewData(0)" class="btn btn-primary"><i class="bx bx-plus mr-1"></i>Tambah</button>
                            <?php endif ?>

                        </div>
                        <br>

                        <div class="row">
                            <div class="col-3">
                                <label class="form-label" for="tanggal">Tanggal</label>
                                <div class="row">
                                    <input type="text" name="tanggal" id="tanggal" class="form-control">
                                </div>
                            </div>

                            <div class="col-3">
                                <label class="form-label" for="kd_asal">Asal</label>
                                <select class="form-select select2" name="kd_asal" id="kd_asal" style="width: 100%;">
                                    <option value="0">--Asal--</option>
                                    <?php foreach ($combobox_lokasi['asal'] as $asal) : ?>
                                        <option value="<?= $asal['kd_lokasi'] ?>"><?= $asal['nm_lokasi'] ?></option>
                                    <?php endforeach ?>
                                </select>
                            </div>

                            <div class="col-3">
                                <label class="form-label" for="kd_tujuan">Tujuan</label>
                                <select class="form-select select2" name="kd_tujuan" id="kd_tujuan" style="width: 100%;">
                                    <option value="0">--Tujuan--</option>
                                    <?php foreach ($combobox_lokasi['tujuan'] as $tujuan) : ?>
                                        <option value="<?= $tujuan['kd_lokasi'] ?>"><?= $tujuan['nm_lokasi'] ?></option>
                                    <?php endforeach ?>
                                </select>
                            </div>
                            <div class="col-3 d-flex align-items-end">
                                <button id="btn_cari" class="btn btn-primary flex-fill"><i class="bx bx-search mr-1"></i>Cari</button>
                            </div>
                        </div>

                        <hr>
                        <div class="table-responsive">
                            <table id="reservasiTable" class="table table-striped table-bordered" style="width:100%">
                                <thead>
                                    <tr>
                                        <th width='5%'>Action</th>
                                        <th>Asal</th>
                                        <th>Tujuan</th>
                                        <th>Tanggal</th>
                                        <th>Jam</th>
                                        <th>Bis</th>
                                        <th>Harga</th>
                                        <th>Sisa Kursi</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>

                            </table>
                        </div>
                    </div>

                </div>
            </div>

            <div class="modal fade" data-bs-backdrop="static" id="addModal" tabindex="-1" aria-labelledby="addModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-xl">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="addModalLabel">Pesan Tiket</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-4 d-flex flex-column gap-3 align-items-center" id="layout_kursi">

                                </div>
                                <div class="col-md-8">
                                    <div>
                                        <h5>Pemesan</h5>
                                        <div class="row">
                                            <div class="col-md-3">
                                                <label class="form-label">Nama Pemesan</label>
                                                <input class="form-control" type="text" name="nm_pemesan" id="nm_pemesan">
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label">No Telephone</label>
                                                <input class="form-control" type="text" name="tlp_pemesan" id="tlp_pemesan" value="08">
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label">Email</label>
                                                <input class="form-control" type="email" name="email_pemesan" id="email_pemesan">
                                            </div>
                                            <div class="col-md-2">
                                                <label class="form-label">Gender</label>
                                                <select class="form-control" name="jk_pemesan" id="jk_pemesan">
                                                    <option value="L">Laki-laki</option>
                                                    <option value="P">Perempuan</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="mt-3" id="data_penumpang">

                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button id="btn_save" type="button" class="btn btn-primary">Pesan Tiket</button>
                            <button id="btn_loader" class="btn btn-primary" type="button" disabled="" hidden> <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                Loading...</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ================================ BAYAR MODAL ======================= -->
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
                                        <label class="form-label">KD Booking</label>
                                        <input type="text" class="form-control" name="kd_booking" id="kd_booking">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label flex-fill">Jenis Pembayaran</label>
                                        <select name="jenis_bayar" id="jenis_bayar" class="form-control select2" style="width: 100%;">
                                            <option value="0">--Jenis Pembayaran--</option>
                                            <!-- <option value="1">Cash</option>
                                            <option value="2">QRIS</option> -->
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

            <!-- ================================ TIKET MODAL ======================= -->
            <div class="modal fade" data-bs-backdrop="static" id="tiketModal" tabindex="-1" aria-labelledby="tiketModalLabel" aria-hidden="true">
                <div id="modalDialog" class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <!-- <h5 class="modal-title" id="tiketModalLabel">Tiket</h5> -->
                            <button class="btn btn-sm btn-primary" id="btn_cetak"><i class="bx bx-printer"></i>Cetak</button>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body" style="font-size: 9pt;">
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
        minDate: "today",
        static: true,
    })
    tanggal.setDate(new Date())

    var selected = [];
    var globalData = {};


    var reservasiTable = $('#reservasiTable').DataTable({
        "ordering": false,
        "scrollX": true,
        "processing": true,
        "serverSide": true,
        "paging": false,
        searching: false, // Menghilangkan kotak pencarian (search box)
        lengthChange: false,
        oLanguage: {
            sProcessing: $('.loader').hide()
        },
        ajax: {
            url: "<?= base_url() ?>reservasi/axDataReservasi",
            type: 'POST',
            data: function(d) {
                return $.extend({}, d, {
                    "tanggal": $('#tanggal').val(),
                    "kd_asal": $('#kd_asal').val(),
                    "kd_tujuan": $('#kd_tujuan').val(),
                });
            }
        },
        columns: [{
                data: "tripcode",
                render: function(data, type, full, meta) {
                    var str = '';
                    var arr = {
                        asal: full.asal,
                        tujuan: full.tujuan,
                        tanggal: full.tanggal,
                        bis: full.bis,
                        jam: full.jam,
                        estimasi: full.estimasi,
                        durasi: full.durasi,
                        kd_trayek: full.kd_trayek,
                        kd_segmen: full.kd_segmen,
                        jenis: full.jenis,
                        format: full.format,
                        kd_uang: full.kd_uang,
                        jumlah_kursi: full.jumlah_kursi,
                        id_cabang: full.id_cabang,
                        timezone: full.timezone,
                        tripcode: full.tripcode,
                        tipe_jadwal: full.tipe_jadwal
                    };
                    // var json = "'" + JSON.stringify(arr) + "'"
                    var json = JSON.stringify(arr).replace(/"/g, '&quot;')

                    return `<button class="btn btn-success btn-sm" onclick="ViewReservasi(${json})"><i class="bx bx-money"></i>Pesan</button>`;
                }
            },
            {
                data: "nm_asal",
            },
            {
                data: "nm_tujuan",
            },
            {
                data: "tanggal"
            },
            {
                data: "estimasi"
            },
            {
                data: "bis"
            },
            {
                data: "harga",
                render: function(data, type, full, meta) {
                    return rupiah(data);
                },
            },
            {
                data: "sisa_kursi"
            },
        ]
    });

    $('#btn_save').on('click', function() {
        $('#btn_save').prop('hidden', true);
        $('#btn_loader').prop('hidden', false);

        $('.loader').show()
        let isValid = true;
        if (selected == 0) {
            showAlert('Kursi wajib dipilih', 'error');
            $('#btn_save').prop('hidden', false);
            $('#btn_loader').prop('hidden', true);
            return;
        } else if ($('#nm_pemesan').val() == "" || $('#nm_pemesan').val() == 0) {
            showAlert('Nama Pemesan wajib diisi', 'error');
            $('#btn_save').prop('hidden', false);
            $('#btn_loader').prop('hidden', true);
            return;
        } else if ($('#tlp_pemesan').val() == "" || $('#tlp_pemesan').val() == 0 || $('#tlp_pemesan').val().length < 10) {
            showAlert('Telephone Pemesan wajib diisi dengan benar', 'error');
            $('#btn_save').prop('hidden', false);
            $('#btn_loader').prop('hidden', true);
            return;
        } else if ($('#email_pemesan').val() == "" || $('#email_pemesan').val() == 0) {
            showAlert('Email Pemesan wajib diisi dengan benar', 'error');
            $('#btn_save').prop('hidden', false);
            $('#btn_loader').prop('hidden', true);
            return;
        } else if (selected.length > 0) {

            $.each(selected, function(index, value) {
                if ($('#nm_penumpang_' + value).val() == "" || $('#nm_penumpang_' + value).val() == 0) {
                    showAlert('Nama penumpang wajib diisi', 'error');
                    isValid = false;
                    $('#btn_save').prop('hidden', false);
                    $('#btn_loader').prop('hidden', true);
                    return false;
                } else if ($('#tlp_penumpang_' + value).val() == "" || $('#tlp_penumpang_' + value).val() == 0 || $('#tlp_penumpang_' + value).val().length < 10) {
                    showAlert('Telephone penumpang wajib diisi', 'error');
                    isValid = false;
                    $('#btn_save').prop('hidden', false);
                    $('#btn_loader').prop('hidden', true);
                    return false;
                } else if ($('#nik_penumpang_' + value).val() == "" || $('#nik_penumpang_' + value).val() == 0 || $('#nik_penumpang_' + value).val().length < 16) {
                    showAlert('NIK penumpang wajib diisi dengan benar', 'error');
                    isValid = false;
                    $('#btn_save').prop('hidden', false);
                    $('#btn_loader').prop('hidden', true);
                    return false;
                }
            })
        }

        if (!isValid) {
            return;
            $('#btn_save').prop('hidden', false);
            $('#btn_loader').prop('hidden', true);
        }


        $('.loader').show()
        var penumpang = [];

        globalData.nama = $('#nm_pemesan').val();
        globalData.no_hp = $('#tlp_pemesan').val();
        globalData.email = $('#email_pemesan').val();
        globalData.gender = $('#jk_pemesan').val();
        globalData.trayek = globalData.kd_trayek;
        globalData.segmen = globalData.kd_segmen;
        globalData.jumlah_pesan = selected.length;

        $.each(selected, function(index, value) {
            penumpang.push({
                kursi: value,
                nama: $('#nm_penumpang_' + value).val(),
                no_tlp: $('#tlp_penumpang_' + value).val(),
                penumpang_id: $('#nik_penumpang_' + value).val(),
                jk: $('#jk_penumpang_' + value).val(),
            });
        })
        globalData.penumpang = penumpang
        var json = JSON.stringify(globalData)

        var url = "<?= base_url() ?>reservasi/axSaveData";
        // var data = {
        //     reservasi: json
        // };
        $.ajax({
            url: url,
            method: 'POST',
            data: json
        }).done(function(data, textStatus, jqXHR) {
            var data = JSON.parse(data);
            $('.loader').hide()
            $('#btn_save').prop('hidden', false);
            $('#btn_loader').prop('hidden', true);
            showAlert(data['message'], data['status']);
            $('#kd_booking').val(data['data']['kd_booking']);
            $('#kd_booking').attr('disabled', true);
            $('#addModal').modal('hide');
            bayar()
        });
    });

    function ViewReservasi(info) {
        // $('.loader').show();
        showLoading();
        selected = [];
        globalData = info;

        $('#layout_kursi').empty();
        $('#data_penumpang').empty();
        $('#nm_pemesan').val("");
        $('#tlp_pemesan').val("08");
        $('#email_pemesan').val("");
        $('#jk_pemesan').val("L");


        // var url = "<?= base_url() ?>assets/json/layout.json";

        // $.getJSON(url, function(data) {
        //     var str = "";
        //     $.each(data[info['format']], function(i, row) {
        //         str += '<div id="baris_' + i + 1 + '" class="d-flex gap-3">'

        //         $.each(row, function(j, value) {
        //             if (value == "D") {
        //                 str += '<div onclick="javascript:void(0)" class="btn btn-icon btn-dark"><span class="tf-icons bx bx-tachometer"></span></div>'
        //             } else if (value == "T") {
        //                 str += '<div onclick="javascript:void(0)" class="btn btn-icon btn-dark"><span class="tf-icons bx bx-bath"></span></div>'
        //             } else if (value == "P") {
        //                 str += '<div onclick="javascript:void(0)" class="btn btn-icon btn-dark"><span class="tf-icons bx bx-coffee-togo"></span></div>'
        //             } else if (value == undefined) {
        //                 str += '<button style="background-color:transparent; border-color:transparent" disabled type="button" onclick="javascript:void(0)" class="btn btn-icon "></button>'
        //             } else {
        //                 str += '<div id="kursi_' + value + '" onclick="select_kursi(' + value + ')" class="btn btn-icon btn-outline-primary">' + value + '</div>'
        //             }
        //         })
        //         str += '</div>'
        //     });
        //     $('#layout_kursi').append(str);
        // });

        var url = "<?= base_url() ?>reservasi/axGetKursi";
        var data = {
            trayek: info['kd_trayek'],
            bis: info['bis'],
            jam: info['jam'],
            tanggal: info['tanggal'],
            tipe_jadwal: info['tipe_jadwal'],
            id_vessel: info['format']
        };
        $.ajax({
            url: url,
            method: 'POST',
            data: data
        }).done(function(data, textStatus, jqXHR) {
            var data = JSON.parse(data);
            var str = "";
            $.each(data['vessel']['detail'], function(i, row) {
                str += '<div id="baris_' + i + 1 + '" class="d-flex gap-3">'

                $.each(row, function(j, value) {
                    if (value == "S") {
                        str += '<div onclick="javascript:void(0)" class="btn btn-icon btn-dark"><span class="tf-icons bx bx-tachometer"></span></div>'
                    } else if (value == "D") {
                        str += '<div onclick="javascript:void(0)" class="btn btn-icon"><span class="fs-4 tf-icons bx bx-door-open"></span></div>'
                    } else if (value == "L") {
                        str += '<div onclick="javascript:void(0)" class="btn btn-icon"><span class="fs-4 tf-icons bx bx-filter"></span></div>'
                    } else if (value == "T") {
                        str += '<div onclick="javascript:void(0)" class="btn btn-icon btn-dark"><span class="tf-icons bx bx-bath"></span></div>'
                    } else if (value == "P") {
                        str += '<div onclick="javascript:void(0)" class="btn btn-icon btn-dark"><span class="tf-icons bx bx-coffee-togo"></span></div>'
                    } else if (value == undefined || value == "") {
                        str += '<button style="background-color:transparent; border-color:transparent" disabled type="button" onclick="javascript:void(0)" class="btn btn-icon "></button>'
                    } else {
                        str += '<span id="booked_status_' + value + '" class="d-inline-block"><div id="kursi_' + value + '" onclick="select_kursi(' + value + ')" class="btn btn-icon btn-outline-primary">' + value + '</div></span>'
                    }
                })
                str += '</div>'
            });
            $('#layout_kursi').append(str);
            $.each(data['seat'], function(index, value) {
                $('#kursi_' + value['seat']).removeClass('btn-outline-primary')
                $('#kursi_' + value['seat']).addClass('btn-secondary disabled')
                $('#booked_status_' + value['seat']).attr({
                    "data-bs-toggle": "tooltip",
                    "data-bs-placement": "top",
                    "title": value['penumpang_nama']
                })
            })
            $('#addModal').modal('show');
            // $('.loader').hide()
            hideLoading()
        });
    }

    function select_kursi(no) {
        if (selected.includes(no)) {
            selected.splice(selected.indexOf(no), 1);
            $('#kursi_' + no).removeClass('btn-primary')
            $('#kursi_' + no).addClass('btn-outline-primary')
            remove_row_data(no);
        } else {
            if (selected.length < 4) {
                selected.push(no);
                $('#kursi_' + no).removeClass('btn-outline-primary')
                $('#kursi_' + no).addClass('btn-primary')
                create_row_data(no);
            } else {
                showAlert("Maksimal 4 kursi dalam sekali pesan", "warning");
            }
        }
    }

    function create_row_data(no) {
        var str = "";

        str += '<div class="row mt-3" id="row_' + no + '">\
                    <div class="col-md-3">\
                        <label class="form-label" >Nama Kursi ' + no + '</label>\
                        <input class="form-control" type="text" name="nm_penumpang_' + no + '" id="nm_penumpang_' + no + '">\
                    </div>\
                    <div class="col-md-3">\
                        <label class="form-label" >No Telephone</label>\
                        <input class="form-control tlp_pnp" type="text" name="tlp_penumpang_' + no + '" id="tlp_penumpang_' + no + '" value="08">\
                    </div>\
                    <div class="col-md-4">\
                        <label class="form-label" >NIK</label>\
                        <input class="form-control nik_pnp" type="text" name="nik_penumpang_' + no + '" id="nik_penumpang_' + no + '">\
                    </div>\
                    <div class="col-md-2">\
                        <label class="form-label" >Gender</label>\
                        <select class="form-control" name="jk_penumpang_' + no + '" id="jk_penumpang_' + no + '">\
                            <option value="L">Laki-laki</option>\
                            <option value="P">Perempuan</option>\
                        </select>\
                    </div>\
                </div>'
        $('#data_penumpang').append(str);
    }

    function remove_row_data(no) {
        $('#row_' + no).remove();
    }

    $('#btn_cari').on('click', function() {
        $('.loader').show()
        reservasiTable.ajax.reload();
        // $('#addModal').modal('show');
        // $('#bayarModal').modal('show');
    })



    // =========================== BAYAR =====================

    function bayar() {
        var url = "<?= base_url() ?>reservasi/ax_get_payment";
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
            $('#bayarModal').modal('show');
            $('#jenis_bayar').prop('disabled', false)
            $('#jenis_bayar').html(str);
            $('#jenis_bayar').val(0).trigger('change');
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
        var url = "<?= base_url() ?>reservasi/axGenerateQr";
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
            $('#qris_image').html(`<div class="text-center fs-4" id="countdown"></div><br><img src="${data['qr']}" alt="" /> <br> <button class="btn btn-primary" onclick="cekBayar('${$('#kd_booking').val()}')">Cek Pembayaran</button>`)
            startCountdown(data['data']['expire_time_payment'])
        });
    })


    $('#btn_bayar').on('click', function() {
        var url = "<?= base_url() ?>reservasi/axBayar";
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
            if (data['status'] == "success") {
                viewData($('#kd_booking').val())
            }
        });
    })

    function cekBayar(kd_booking) {
        var url = "<?= base_url() ?>reservasi/ax_cek_bayar";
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
                viewData($('#kd_booking').val())
            }
        });
    }
    // =========================== BAYAR =====================


    // ============================== TIKET ======================
    function viewData(kd_booking) {
        var url = "<?= base_url() ?>reservasi/ax_data_reservasi_by_id";
        var data = {
            kd_booking: kd_booking,
        };

        $.ajax({
            url: url,
            method: 'POST',
            data: data
        }).done(function(data, textStatus, jqXHR) {
            var data = JSON.parse(data);
            var str = "";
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
        });
    }

    $('#btn_cetak').on('click', function() {
        window.open('iwareprint://print?kd=' + $('#kd_booking').val())
    })

    // function cetak(kd_booking) {
    //     window.open('iwareprint://print?kd=' + kd_booking)
    // }
    // ============================== TIKET ======================

    // ======================== COUNTDOWN ===================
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


    $(document).on('input', '#tlp_pemesan', function() {
        let value = this.value.replace(/[^0-9]/g, ''); // hanya angka

        // Jika belum mulai dengan "08", paksa jadi "08"
        if (!value.startsWith('08')) {
            value = '08' + value.replace(/^0+|^8+/, ''); // hapus nol/angka 8 ekstra di depan
        }

        this.value = value.slice(0, 13); // batasi 13 digit
    });

    $(document).on('input', '.tlp_pnp', function() {
        let value = this.value.replace(/[^0-9]/g, ''); // hanya angka

        // Jika belum mulai dengan "08", paksa jadi "08"
        if (!value.startsWith('08')) {
            value = '08' + value.replace(/^0+|^8+/, ''); // hapus nol/angka 8 ekstra di depan
        }

        this.value = value.slice(0, 13); // batasi 13 digit
    });

    $(document).on('input', '.nik_pnp', function() {
        let value = $(this).val().replace(/[^0-9]/g, ''); // hanya angka
        $(this).val(value.slice(0, 16)); // maksimal 16 digit
    });
</script>

<?= $this->endSection() ?>