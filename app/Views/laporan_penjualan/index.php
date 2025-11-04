<?= $this->extend('layouts/main'); ?>

<?= $this->section('content'); ?>


<div class="page-wrapper">
    <div class="page-content">
        <div class="row">
            <div class="col-12 col-md-12 d-flex">
                <div class="card radius-10 w-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <h5 class="mb-0">Laporan Penjualan</h5>
                            <?php if ($feature['create_action'] == 1) : ?>
                                <button type="button" onclick="ViewData(0)" class="btn btn-primary"><i class="bx bx-plus mr-1"></i>Tambah</button>
                            <?php endif ?>

                        </div>
                        <br>

                        <div class="row">
                            <div class="col-sm-12 col-md-4">
                                <label class="form-label" for="status">Tanggal</label>
                                <div class="row">
                                    <input class="form-control" type="text" name="tanggal" id="tanggal">
                                </div>
                            </div>
                            <div class="col-sm-12 col-md-4">
                                <label class="form-label" for="id_bu">Cabang</label>
                                <select class="form-select select2" style="width: 100%;" name="id_bu" id="id_bu">
                                    <option value="0">--Cabang--</option>
                                    <?php foreach ($comboboxCabang as $cabang) : ?>
                                        <option value="<?= $cabang['id_bu'] ?>"><?= $cabang['nm_bu'] ?></option>
                                    <?php endforeach ?>
                                </select>
                            </div>

                            <div class="col-sm-12 col-md-4">
                                <label class="form-label" for="id_bu">Kota</label>
                                <select class="form-select select2" style="width: 100%;" name="id_kota" id="id_kota">
                                    <option value="0">--Kota--</option>
                                    <?php foreach ($comboboxKota as $kota) : ?>
                                        <option value="<?= $kota['id_kota'] ?>"><?= $kota['nm_kota'] ?></option>
                                    <?php endforeach ?>
                                </select>
                            </div>


                        </div>
                    </div>

                </div>
            </div>
        </div><!--End Row-->

        <div class="row row-cols-1 row-cols-md-1 row-cols-lg-2 row-cols-xl-3" id="content-card">
        </div>

        <div class="row" id="not-found">
            <div class="col-12">
                <div class="card">
                    <div class="card-body text-center">Data tidak ditemukan</div>
                </div>
            </div>
        </div>
    </div>
</div>


<?= $this->endSection(); ?>

<?= $this->section('script'); ?>

<script>
    var tanggal = flatpickr('#tanggal', {
        static: true,
    })
    tanggal.setDate(new Date())


    // LEVEL SUPER ADMIN
    function getAllUser() {
        var url = "<?= base_url() ?>laporan_penjualan/ax_summary_all_user";
        var data = {
            id_bu: $('#id_bu').val(),
            tanggal: $('#tanggal').val(),
        };
        $.ajax({
            url: url,
            method: 'POST',
            data: data
        }).done(function(data, textStatus, jqXHR) {
            var data = JSON.parse(data);
            if (data.length == 0) {
                $('.loader').hide()
                $('#not-found').show()
            } else {
                $('#not-found').hide()
            }
            summaryCard(data)
        });
    }

    $('#id_bu').on('change', function() {
        $('.loader').show()
        getAllUser()
    })
    $('#tanggal').on('change', function() {
        $('.loader').show()
        getAllUser()
    })

    // END LEVEL SUPER ADMIN


    function summaryCard(data) {
        var str = ""
        $.each(data, function(i, val) {
            str += '<div class="col">\
                <div class="card radius-10">\
                    <div class="card-header bg-gradient-voilet">\
                        <h5 class="text-white mt-2">' + val['nm_user'] + '</h5>\
                    </div>\
                    <div class="card-body">\
                        <div class="hstack flex-wrap align-items-center justify-content-between gap-2 gap-sm-3 mb-3 p-3 radius-10">\
                            <div class="">\
                                <h3 class="mb-0">' + val['total_tiket'] + '</h3>\
                                <p class="mb-0">Total Tiket</p>\
                            </div>\
                            <div class="vr"></div>\
                            <div class="text-primary">\
                                <h3 class="mb-0 text-primary">Rp ' + rupiah(val['pendapatan']) + '</h3>\
                                <p class="mb-0">Pendapatan</p>\
                            </div>\
                        </div>\
                        <div class="btn-group d-flex" role="group">\
                            <button type="button" onclick="actionReport(' + val['cuser'] + ',1)" class="btn btn-outline-primary flex-fill">\
                                <i class="bx bx-search me-1"></i>Detail\
                            </button>\
                            <button type="button" onclick="actionReport(' + val['cuser'] + ',2)" class="btn btn-outline-danger flex-fill">\
                                <i class="bx bxs-file-pdf me-1"></i>PDF\
                            </button>\
                            <button type="button" onclick="actionReport(' + val['cuser'] + ',3)" class="btn btn-outline-success flex-fill">\
                                <i class="bx bx-file me-1"></i>Excel\
                            </button>\
                        </div>\
                    </div>\
                </div>\
            </div>'
        })
        $('#content-card').html(str)
        $('.loader').hide()
    }

    function actionReport(id_user, jenis) {

        var tanggal = $('#tanggal').val();

        var url = "<?= base_url() ?>laporan_penjualan/laporan";

        window.open(url + "?id_user=" + id_user + "&tanggal=" + tanggal + "&jenis=" + jenis, '_blank');

        window.focus();
    }
</script>

<?= $this->endSection() ?>