<?= $this->extend('layouts/main'); ?>

<?= $this->section('content'); ?>


<div class="page-wrapper">
    <div class="page-content">
        <div class="row">
            <div class="col-12 col-md-12 d-flex">
                <div class="card radius-10 w-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <h5 class="mb-0">Master Point</h5>
                            <?php if ($feature['create_action'] == 1) : ?>
                                <button type="button" onclick="ViewData(0)" class="btn btn-primary"><i class="bx bx-plus mr-1"></i>Tambah</button>
                            <?php endif ?>

                        </div>
                        <br>

                        <div class="row">
                            <div class="col-sm-12 col-md-4">
                                <label class="form-label" for="id_bu">Cabang</label>
                                <select class="form-select select2" name="id_bu" id="id_bu">
                                    <option value="0">--Cabang--</option>
                                    <?php foreach ($comboboxCabang as $cabang) : ?>
                                        <option value="<?= $cabang['id_bu'] ?>"><?= $cabang['nm_bu'] ?></option>
                                    <?php endforeach ?>
                                </select>
                            </div>

                            <div class="col-sm-12 col-md-4">
                                <label class="form-label" for="id_bu">Kota</label>
                                <select class="form-select select2" name="id_kota" id="id_kota">
                                    <option value="0">--Kota--</option>
                                    <?php foreach ($comboboxKota as $kota) : ?>
                                        <option value="<?= $kota['id_kota'] ?>"><?= $kota['nm_kota'] ?></option>
                                    <?php endforeach ?>
                                </select>
                            </div>

                            <div class="col-sm-12 col-md-4">
                                <label class="form-label" for="status">Status</label>
                                <select class="form-select select2" name="active" id="active_filter">
                                    <option value="">--Status--</option>
                                    <option value="1">Active</option>
                                    <option value="0">Non Active</option>
                                </select>
                            </div>
                        </div>

                        <hr>
                        <div class="table-responsive">
                            <table id="lokasiTable" class="table table-striped table-bordered" style="width:100%">
                                <thead>
                                    <tr>
                                        <th width='5%'>Action</th>
                                        <th>#</th>
                                        <th>Nama Kota</th>
                                        <th>Nama Point</th>
                                        <th>Kode Point</th>
                                        <th>Alamat</th>
                                        <th>Longitude</th>
                                        <th>Latitude</th>
                                        <th>Cabang</th>
                                        <th>Active</th>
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
                            <h5 class="modal-title" id="addModalLabel">Tambah Point</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <input type="hidden" name="id_lokasi" id="id_lokasi">
                            <div class="mb-3">
                                <label class="form-label" for="id_kota_add">Kota</label>
                                <select class="form-select select2" name="id_kota_add" id="id_kota_add">
                                    <option value="0">--Kota--</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Kode Point</label>
                                <input class="form-control" type="text" name="kd_lokasi" id="kd_lokasi" placeholder="PRM DMR">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Nama Point</label>
                                <input class="form-control" type="text" name="nm_lokasi" id="nm_lokasi" placeholder="PERUM DAMRI">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Alamat</label>
                                <input class="form-control" type="text" name="alamat" id="alamat" placeholder="PERUM DAMRI">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Longitude</label>
                                <input class="form-control" type="text" name="longitude" id="longitude" placeholder="123456789">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Latitude</label>
                                <input class="form-control" type="text" name="latitude" id="latitude" placeholder="-123456789">
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="id_bu_add">Cabang</label>
                                <select class="form-select select2" name="id_bu_add" id="id_bu_add">
                                    <option value="0">--Cabang--</option>
                                </select>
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
        </div><!--End Row-->
    </div>
</div>


<?= $this->endSection(); ?>

<?= $this->section('script'); ?>

<script>
    var lokasiTable = $('#lokasiTable').DataTable({
        "ordering": false,
        "scrollX": true,
        "processing": true,
        "serverSide": true,
        // oLanguage: {sProcessing: $('.loader').hide()},
        ajax: {
            url: "<?= base_url() ?>lokasi/axDataLokasi",
            type: 'POST',
            data: function(d) {
                return $.extend({}, d, {
                    "id_bu": $('#id_bu').val(),
                    "id_kota": $('#id_kota').val(),
                    "active": $('#active_filter').val(),
                });
            }
        },
        columns: [{
                data: "id_lokasi",
                render: function(data, type, full, meta) {
                    var str = '';
                    str += '<div class="dropdown">'
                    str += '<button class="btn btn-sm btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">Action</button>'
                    str += '<ul class="dropdown-menu" style="">'
                    str += '<li><a class="dropdown-item" href="<?= base_url() ?>lokasi/access/' + data + '"><i class="bx bx-group"></i> Access</a></li>'
                    <?php if ($feature['update_action'] == 1) : ?>
                        str += '<li><a class="dropdown-item" onclick="ViewData(' + data + ')"><i class="bx bx-edit-alt"></i> Edit</a></li>'
                    <?php endif ?>

                    <?php if ($feature['delete_action'] == 1) : ?>
                        str += '<li><a class="dropdown-item" onclick="DeleteData(' + data + ')"><i class="bx bx-trash"></i> Delete</a></li>'
                    <?php endif ?>
                    str += '</ul>'
                    str += '</div>'

                    return str;
                }
            },
            {
                data: "id_lokasi"
            },
            {
                data: "nm_kota",
                class: "text-wrap"
            },
            {
                data: "nm_lokasi",
                class: "text-wrap"
            },
            {
                data: "kd_lokasi"
            },
            {
                data: "alamat"
            },
            {
                data: "longitude"
            },
            {
                data: "latitude"
            },
            {
                data: "nm_cabang"
            },
            {
                data: "active",
                render: function(data, type, full, meta) {
                    var str;
                    if (data == 1) {
                        str = '<span class="badge bg-success rounded-pill">Active</span>'
                    } else {
                        str = '<span class="badge bg-danger rounded-pill">Not Active</span>'
                    }
                    return str;
                }
            },
        ]
    });

    function ViewData(id_lokasi) {
        comboboxCabang();
        comboboxKota();

        if (id_lokasi == 0) {
            $('#id_lokasi').val(0);
            $('#kd_lokasi').val('');
            $('#nm_lokasi').val('');
            $('#alamat').val('');
            $('#longitude').val('');
            $('#latitude').val('');
            $('#id_bu_add').val('0');
            $('#id_kota_add').val('0');
            $('#active').val(1);
            $('#addModal').modal('show');
            $('#addModalLabel').html('Tambah lokasi');
        } else {
            var url = "<?= base_url() ?>lokasi/axDataLokasiById";
            var data = {
                id_lokasi: id_lokasi,
            };

            $.ajax({
                url: url,
                method: 'POST',
                data: data
            }).done(function(data, textStatus, jqXHR) {
                var data = JSON.parse(data);
                $('#id_lokasi').val(data['id_lokasi']);
                $('#nm_lokasi').val(data['nm_lokasi']);
                $('#kd_lokasi').val(data['kd_lokasi']);
                $('#longitude').val(data['longitude']);
                $('#latitude').val(data['latitude']);
                $('#alamat').val(data['alamat']);
                $('#id_bu_add').val(data['id_cabang']).trigger('change');
                $('#id_kota_add').val(data['id_kota']).trigger('change');
                $('#active').val(data['active']).trigger('change');
                $('#addModal').modal('show');
                $('#addModalLabel').html('Edit Perusahaan');
            });
        }
    }

    $('#btn_save').on('click', function() {
        if ($('#id_kota_add').val() == '' || $('#id_kota_add').val() == 0) {
            showAlert('Kota Wajib Diisi', 'error');
            return;
        }
        if ($('#kd_lokasi').val() == '') {
            showAlert('Kode lokasi Wajib Diisi', 'error');
            return;
        }
        if ($('#nm_lokasi').val() == '') {
            showAlert('Nama lokasi Wajib Diisi', 'error');
            return;
        }
        if ($('#alamat').val() == '') {
            showAlert('Alamat Wajib Diisi', 'error');
            return;
        }
        if ($('#id_bu_add').val() == 0) {
            showAlert('Cabang Wajib Dipilih', 'error');
            return;
        } else {
            var url = "<?= base_url() ?>lokasi/axSaveData";
            var data = {
                id_lokasi: $('#id_lokasi').val(),
                id_kota_add: $('#id_kota_add').val(),
                kd_lokasi: $('#kd_lokasi').val(),
                nm_lokasi: $('#nm_lokasi').val(),
                alamat: $('#alamat').val(),
                longitude: $('#longitude').val(),
                latitude: $('#latitude').val(),
                id_bu: $('#id_bu_add').val(),
                active: $('#active').val(),
            };
            $.ajax({
                url: url,
                method: 'POST',
                data: data
            }).done(function(data, textStatus, jqXHR) {
                var data = JSON.parse(data);
                showAlert(data['message'], data['status']);
                $('#addModal').modal('hide');
                lokasiTable.ajax.reload();
            });
        }
    });

    function DeleteData(id_lokasi) {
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

                var url = "<?= base_url() ?>lokasi/axDeleteData";
                var data = {
                    id_lokasi: id_lokasi
                };

                $.ajax({
                    url: url,
                    method: 'POST',
                    data: data
                }).done(function(data, textStatus, jqXHR) {
                    var data = JSON.parse(data);

                    const status = data['status'] == 'success' ? 'success' : 'error'
                    showAlert(data['message'], status);

                    lokasiTable.ajax.reload();
                });
            }
        });
    }

    $('#id_bu').on('change', function() {
        lokasiTable.ajax.reload();
    })
    $('#id_kota').on('change', function() {
        lokasiTable.ajax.reload();
    })

    $('#active_filter').on('change', function() {
        lokasiTable.ajax.reload();
    })

    const comboboxCabang = () => {
        $.ajax({
            url: "<?= base_url() ?>lokasi/comboboxCabang",
            type: 'POST',
            success: function(data, textStatus, jqXHR) {
                const {
                    cabang
                } = JSON.parse(data);

                let html = ''

                html += `<option value="0">--Cabang--</option>`
                cabang.forEach(item => {
                    html += `<option value="${item.id_bu}">${item.nm_bu}</option>`
                });

                $('#id_bu_add').html(html);
            }
        })
    }

    const comboboxKota = () => {
        $.ajax({
            url: "<?= base_url() ?>lokasi/comboboxKota",
            type: 'POST',
            success: function(data, textStatus, jqXHR) {
                const {
                    kota
                } = JSON.parse(data);

                let html = ''

                html += `<option value="0">--Kota--</option>`
                kota.forEach(item => {
                    html += `<option value="${item.id_kota}">${item.nm_kota}</option>`
                });

                $('#id_kota_add').html(html);
            }
        })
    }
</script>

<?= $this->endSection() ?>