<?= $this->extend('layouts/main'); ?>

<?= $this->section('content'); ?>


<div class="page-wrapper">
    <div class="page-content">
        <div class="row">
            <div class="col-12 col-md-12 d-flex">
                <div class="card radius-10 w-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <h5 class="mb-0">Manifest Pembelian</h5>
                            <?php if ($feature['create_action'] == 1) : ?>
                                <button type="button" onclick="ViewData(0)" class="btn btn-primary"><i class="bx bx-plus mr-1"></i>Tambah</button>
                            <?php endif ?>

                        </div>
                        <br>

                        <div class="row">
                            <div class="col-3">
                                <label class="form-label" for="status">Cabang</label>
                                <select class="form-select select2" name="cabang" id="cabang" style="width: 100%;">
                                    <option value="-">--Select Cabang--</option>
                                    <?php foreach ($combobox_cabang as $cabang) : ?>
                                        <option value="<?= $cabang['id_bu_newtiket'] ?>"><?= $cabang['nm_bu'] ?></option>
                                    <?php endforeach ?>
                                </select>
                            </div>
                            <div class="col-2">
                                <label class="form-label" for="status">Tanggal</label>
                                <div class="row">
                                    <input type="text" name="tanggal" id="tanggal" class="form-control">
                                </div>
                            </div>
                            <div class="col-3">
                                <label class="form-label" for="status">Trayek</label>
                                <select class="form-select select2" name="kd_trayek" id="kd_trayek" style="width: 100%;">
                                    <option value="-">--Select Trayek--</option>
                                </select>
                            </div>
                            <div class="col-3">
                                <label class="form-label" for="status">Bis</label>
                                <select class="form-select select2" name="bis" id="bis" style="width: 100%;">
                                    <option value="-">--Select Bis--</option>
                                </select>
                            </div>
                            <div class="col-1 d-flex align-items-end">
                                <button id="btn-cari" class="btn btn-primary flex-fill">Cari</button>
                            </div>
                        </div>

                        <hr>
                        <div class="table-responsive">
                            <table id="manifestTable" class="table table-striped table-bordered" style="width:100%">
                                <thead>
                                    <tr>
                                        <!-- <th width='5%'>Action</th>
                                        <th>#</th> -->
                                        <!-- <th>KD Booking</th> -->
                                        <th>KD Tiket</th>
                                        <th>Nama</th>
                                        <th>Telepone</th>
                                        <th>Kursi</th>
                                        <th>Harga</th>
                                        <th>Ket</th>
                                        <th>Asal</th>
                                        <th>Tujuan</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>

                            </table>
                        </div>
                    </div>

                </div>
            </div>

            <!-- <div class="modal fade" id="addModal" tabindex="-1" aria-labelledby="addModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="addModalLabel">Tambah Manifest</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <input type="hidden" name="id_manifest" id="id_manifest">
                            <div class="mb-3">
                                <label class="form-label">Nama Manifest / Kabupaten</label>
                                <input class="form-control" type="text" name="nm_manifest" id="nm_manifest" placeholder="KOTA AGEN DAMRI">
                            </div>
                            <div class="mb-3">
                                <label>Active</label>
                                <select name="active" id="active" class="form-control">
                                    <option value="1">Active</option>
                                    <option value="-">Not Active</option>
                                </select>
                            </div>

                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button id="btn_save" type="button" class="btn btn-primary">Save changes</button>
                        </div>
                    </div>
                </div>
            </div> -->

            <!-- <div class="modal fade" data-bs-backdrop="static" id="bayarModal" tabindex="-1" aria-labelledby="bayarModalLabel" aria-hidden="true">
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
                                            <option value="-">--Jenis Pembayaran--</option>
                                            <option value="1">Cash</option>
                                            <option value="2">QRIS</option>
                                        </select>
                                    </div>
                                </div>
                                <button id="btn_generate" type="button" class="btn btn-dark" hidden><i class="bx bx-customize mr-1"></i>Generate</button>
                                <button id="btn_loader_generate" class="btn btn-primary" type="button" disabled="" hidden> <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                    Loading...</button>
                                <button id="btn_bayar" type="button" class="btn btn-primary" hidden><i class="bx bx-wallet mx-1"></i><br>Bayar</button>
                                <div id="qris_image"></div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div> -->

            <!-- <div class="modal fade" data-bs-backdrop="static" id="tiketModal" tabindex="-1" aria-labelledby="tiketModalLabel" aria-hidden="true">
                <div id="modalDialog" class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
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
            </div> -->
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

    var manifestTable = $('#manifestTable').DataTable({
        "ordering": false,
        "scrollX": true,
        "processing": true,
        "serverSide": true,
        "paging": false,
        oLanguage: {
            sProcessing: $('.loader').hide()
        },
        dom: '<"mt-2 mx-2 d-flex justify-content-between align-items-center mb-2"<"toolbar"><"dt-filter"f>>rtip',
        ajax: {
            url: "<?= base_url() ?>manifest/ax_data_manifest",
            type: 'POST',
            data: function(d) {
                return $.extend({}, d, {
                    "tanggal": $('#tanggal').val(),
                    "kd_trayek": $('#kd_trayek').val(),
                    "bis": $('#bis').val(),
                });
            }
        },
        columns: [
            // {
            //     data: "id_reservasi",
            //     render: function(data, type, full, meta) {
            //         var str = '';
            //         var kd_booking = "'" + full.kd_booking + "'";
            //         if (full.status == 0) {
            //             str = '<a onClick="viewData(' + kd_booking + ', ' + full.status + ')" class="btn btn-secondary btn-sm"><i class="bx bx-money"></i> Bayar</a>'
            //         } else if (full.status == 1) {
            //             str = '<a onClick="viewData(' + kd_booking + ', ' + full.status + ')" class="btn btn-success btn-sm"><i class="bx bx-barcode-reader"></i> Tiket</a>'
            //         }

            //         return str;
            //     }
            // },
            // {
            //     data: "id_reservasi"
            // },
            // {
            //     data: "kd_booking",
            //     class: "text-wrap"
            // },
            {
                data: "kd_tiket",
                class: "text-wrap"
            },
            {
                data: "penumpang_nama",
                class: "text-wrap"
            },
            {
                data: "no_hp",
                class: "text-wrap"
            },
            {
                data: "seat",
                class: "text-wrap"
            },
            {
                data: "harga",
                class: "text-wrap"
            },
            {
                data: "channel",
                class: "text-wrap"
            },
            {
                data: "nm_asal",
                class: "text-wrap"
            },
            {
                data: "nm_tujuan",
                class: "text-wrap"
            }
        ]
    });


    $('div.toolbar').html(
        '<button id="btnCetak" class="btn btn-sm btn-warning"><i class="bx bx-printer"></i>Cetak</button>'
    );

    $('#btnCetak').on('click', function() {
        var tanggal = $('#tanggal').val();
        var kd_trayek = $('#kd_trayek').val();
        var bis = $('#bis').val();

        var url = "<?= base_url() ?>manifest/laporan_manifest";

        window.open(url + "?tanggal=" + tanggal + "&kd_trayek=" + kd_trayek + "&bis=" + bis, '_blank');

        window.focus();
    });


    $('#cabang').on('change', function() {
        showLoading();
        var url = "<?= base_url() ?>manifest/ax_data_trayek";
        var data = {
            cabang: $('#cabang').val()
        };

        $.ajax({
            url: url,
            method: 'POST',
            data: data
        }).done(function(data, textStatus, jqXHR) {
            var data = JSON.parse(data);
            var opt = '<option value="-">--Select Trayek--</option>'
            $.each(data['data'], function(index, value) {
                opt += '<option value="' + value['kd_trayek'] + '">' + value['nm_asal'] + '-' + value['nm_tujuan'] + ' [' + value['kd_trayek'] + ']</option>'
            })
            $('#kd_trayek').html(opt);
            $('#kd_trayek').val("-").trigger('change');
            hideLoading()
        });

    })

    $('#kd_trayek').on('change', function() {
        showLoading();
        var url = "<?= base_url() ?>manifest/ax_data_bis";
        var data = {
            kd_trayek: $('#kd_trayek').val(),
            tanggal: $('#tanggal').val()
        };

        $.ajax({
            url: url,
            method: 'POST',
            data: data
        }).done(function(data, textStatus, jqXHR) {
            var data = JSON.parse(data);
            var opt = '<option value="-">--Select Trayek--</option>'
            $.each(data['data'], function(index, value) {
                opt += '<option value="' + value['bis'] + '">' + value['bis'] + ' | ' + value['jam'] + '</option>'
            })
            $('#bis').html(opt);
            $('#bis').val("-").trigger('change');
            hideLoading()
        });
    })

    // $('#tanggal').on('change', function() {
    //     manifestTable.ajax.reload();
    // })

    $('#btn-cari').on('click', function() {
        if ($('#kd_trayek').val() == "-" || $('#bis').val() == "-" || $('#cabang').val() == "-") {
            showAlert('Lengkapi data filter', 'error');
        } else {
            $('.loader').show()
            showLoading();
            manifestTable.ajax.reload();
            hideLoading()
        }
    })

    // $('#btn_cetak').on('click', function() {
    //     var url = "<?= base_url() ?>manifest/cetak";
    //     var data = {
    //         kd_booking: $('#h_kd_booking').val()
    //     };

    //     $.ajax({
    //         url: url,
    //         method: 'POST',
    //         data: data
    //     }).done(function(data, textStatus, jqXHR) {
    //         var data = JSON.parse(data);
    //         if (data['status'] == 'success') {
    //             showAlert('Print selesai dilakukan', 'success');
    //         }
    //     });
    // })
</script>

<?= $this->endSection() ?>