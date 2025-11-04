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
                        <hr>
                        <div class="table-responsive">
                            <table id="akses_lokasiTable" class="table table-striped table-bordered" style="width:100%">
                                <thead>
                                    <tr>
                                        <!-- <th width='5%'>Action</th> -->
                                        <th>#</th>
                                        <th>Cabang</th>
                                        <th>Type Lokasi</th>
                                        <th>Active</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>

                            </table>

                            <div class="modal fade" id="addModal" tabindex="-1" aria-labelledby="addModalLabel" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="addModalLabel">Tambah Cabang</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <input type="hidden" name="id_akses_lokasi" id="id_akses_lokasi">
                                            <div class="mb-3">
                                                <label class="form-label" for="id_bu">Cabang</label>
                                                <select class="form-select select2" name="id_bu" id="id_bu">
                                                    <option value="0">--Cabang--</option>
                                                    <?php foreach ($comboboxCabang as $bu) : ?>
                                                        <option value="<?= $bu['id_bu'] ?>"><?= $bu['nm_bu'] ?></option>
                                                    <?php endforeach ?>
                                                </select>
                                            </div>
                                            <div class="mb-3">
                                                <label>Type Lokasi</label>
                                                <select name="type_lokasi" id="type_lokasi" class="form-control">
                                                    <option value="1">Asal</option>
                                                    <option value="2">Tujuan</option>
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
    var akses_lokasiTable = $('#akses_lokasiTable').DataTable({
        "ordering": false,
        "scrollX": true,
        "processing": true,
        "serverSide": true,
        // oLanguage: {sProcessing: $('.loader').hide()},
        ajax: {
            url: "<?= base_url() ?>lokasi/axDataLokasiAccess",
            type: 'POST',
            data: function(d) {
                return $.extend({}, d, {
                    "id_lokasi": <?= $id_lokasi ?>,
                });
            }
        },
        columns: [{
                data: "id_akses_lokasi",
                render: function(data, type, full, meta) {
                    var str = '';
                    str += '<div class="dropdown">'
                    str += '<button class="btn btn-sm btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">Action</button>'
                    str += '<ul class="dropdown-menu" style="">'
                    str += '<li><a class="dropdown-item" onclick="ViewData(' + data + ')"><i class="bx bx-edit-alt"></i> Edit</a></li>'
                    str += '<li><a class="dropdown-item" onclick="DeleteData(' + data + ')"><i class="bx bx-trash"></i> Delete</a></li>'
                    str += '</ul>'
                    str += '</div>'

                    return str;
                }
            },
            {
                data: "nm_bu"
            },
            {
                data: "type_lokasi",
                render: function(data, type, full, meta) {
                    var str;
                    if (data == 1) {
                        str = '<span class="badge bg-success rounded-pill">Asal</span>'
                    } else {
                        str = '<span class="badge bg-primary rounded-pill">Tujuan</span>'
                    }
                    return str;
                }
            },
            {
                data: "active",
                render: function(data, type, full, meta) {
                    var str;
                    if (data == 1) {
                        str = '<span class="badge bg-success rounded-pill">Active</span>'
                    } else {
                        str = '<span class="badge bg-danger rounded-pill">Active</span>'
                    }
                    return str;
                }
            },
        ]
    });

    function ViewData(id_akses_lokasi) {

        if (id_akses_lokasi == 0) {
            $('#id_akses_lokasi').val(0);
            $('#id_bu').val('0').trigger('change');
            $('#type_lokasi').val(1);
            $('#active').val(1);
            $('#addModal').modal('show');
            $('#addModalLabel').html('Tambah lokasi');
        } else {
            var url = "<?= base_url() ?>lokasi/axDataLokasiAccessById";
            var data = {
                id_akses_lokasi: id_akses_lokasi,
            };

            $.ajax({
                url: url,
                method: 'POST',
                data: data
            }).done(function(data, textStatus, jqXHR) {
                var data = JSON.parse(data);
                $('#id_akses_lokasi').val(data['id_akses_lokasi']);
                $('#id_bu').val(data['id_bu']).trigger('change');
                $('#type_lokasi').val(data['type_lokasi']).trigger('change');
                $('#active').val(data['active']).trigger('change');
                $('#addModal').modal('show');
                $('#addModalLabel').html('Edit Perusahaan');
            });
        }
    }

    $('#btn_save').on('click', function() {
        if ($('#id_bu').val() == 0) {
            showAlert('Cabang Wajib Dipilih', 'error');
            return;
        } else if ($('#type_lokasi').val() == 0) {
            showAlert('Type lokasi wajib Dipilih', 'error');
            return;
        } else {
            var url = "<?= base_url() ?>lokasi/axSaveDataAccess";
            var data = {
                id_akses_lokasi: $('#id_akses_lokasi').val(),
                id_lokasi: <?= $id_lokasi ?>,
                id_bu: $('#id_bu').val(),
                type_lokasi: $('#type_lokasi').val(),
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
                akses_lokasiTable.ajax.reload();
            });
        }
    });

    function DeleteData(id_akses_lokasi) {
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

                var url = "<?= base_url() ?>lokasi/axDeleteDataAccess";
                var data = {
                    id_akses_lokasi: id_akses_lokasi
                };

                $.ajax({
                    url: url,
                    method: 'POST',
                    data: data
                }).done(function(data, textStatus, jqXHR) {
                    var data = JSON.parse(data);

                    const status = data['status'] == 'success' ? 'success' : 'error'
                    showAlert(data['message'], status);

                    akses_lokasiTable.ajax.reload();
                });
            }
        });
    }
</script>

<?= $this->endSection() ?>