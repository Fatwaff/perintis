<?= $this->extend('layouts/main'); ?>

<?= $this->section('content'); ?>


<div class="page-wrapper">
    <div class="page-content">
        <div class="row">
            <div class="col-12 col-md-12 d-flex">
                <div class="card radius-10 w-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <h5 class="mb-0">MASTER KOTA</h5>
                            <?php if ($feature['create_action'] == 1) : ?>
                                <button type="button" onclick="ViewData(0)" class="btn btn-primary"><i class="bx bx-plus mr-1"></i>Tambah</button>
                            <?php endif ?>

                        </div>
                        <br>

                        <div class="row">
                            <div class="col-sm-12 col-md-6">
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
                            <table id="kotaTable" class="table table-striped table-bordered" style="width:100%">
                                <thead>
                                    <tr>
                                        <th width='5%'>Action</th>
                                        <th>#</th>
                                        <th>Nama Kota</th>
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
                            <h5 class="modal-title" id="addModalLabel">Tambah Kota</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <input type="hidden" name="id_kota" id="id_kota">
                            <div class="mb-3">
                                <label class="form-label">Nama Kota / Kabupaten</label>
                                <input class="form-control" type="text" name="nm_kota" id="nm_kota" placeholder="KOTA AGEN DAMRI">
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
    var kotaTable = $('#kotaTable').DataTable({
        "ordering": false,
        "scrollX": true,
        "processing": true,
        "serverSide": true,
        oLanguage: {
            sProcessing: $('.loader').hide()
        },
        ajax: {
            url: "<?= base_url() ?>kota/axDataKota",
            type: 'POST',
            data: function(d) {
                return $.extend({}, d, {
                    "active": $('#active_filter').val(),
                });
            }
        },
        columns: [{
                data: "id_kota",
                render: function(data, type, full, meta) {
                    var str = '';
                    str += '<div class="dropdown">'
                    str += '<button class="btn btn-sm btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">Action</button>'
                    str += '<ul class="dropdown-menu" style="">'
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
                data: "id_kota"
            },
            {
                data: "nm_kota",
                class: "text-wrap"
            },
            {
                data: "active",
                render: function(data, type, full, meta) {
                    var str;
                    if (data == 1) {
                        str = '<span class="badge bg-success rounded-pill">Active</span>'
                    } else {
                        str = '<span class="badge bg-warning rounded-pill">Not Active</span>'
                    }
                    return str;
                }
            },
        ]
    });

    function ViewData(id_kota) {
        if (id_kota == 0) {
            $('#id_kota').val(0);
            $('#nm_kota').val('');
            $('#addModal').modal('show');
            $('#addModalLabel').html('Tambah Kota');
        } else {
            var url = "<?= base_url() ?>kota/axDataKotaById";
            var data = {
                id_kota: id_kota,
            };

            $.ajax({
                url: url,
                method: 'POST',
                data: data
            }).done(function(data, textStatus, jqXHR) {
                var data = JSON.parse(data);
                $('#id_kota').val(data['id_kota']);
                $('#nm_kota').val(data['nm_kota']);
                $('#saldo').val(data['nominal_saldo']);
                $('#active').val(data['active']).trigger('change');
                $('#addModal').modal('show');
                $('#addModalLabel').html('Edit kota');
            });
        }

    }

    $('#btn_save').on('click', function() {
        $('.loader').show()
        if ($('#nm_kota').val() == '') {
            showAlert('Nama Kota / Kabupaten Wajib Diisi', 'error');
            return;
        } else {
            var url = "<?= base_url() ?>kota/axSaveData";
            var data = {
                id_kota: $('#id_kota').val(),
                nm_kota: $('#nm_kota').val(),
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
                kotaTable.ajax.reload();
            });
        }
    });

    function DeleteData(id_kota) {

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

                var url = "<?= base_url() ?>kota/axDeleteData";
                var data = {
                    id_kota: id_kota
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
                    kotaTable.ajax.reload();
                });
            }
        });

    }

    $('#id_bu').on('change', function() {
        kotaTable.ajax.reload();
    })

    $('#active_filter').on('change', function() {
        kotaTable.ajax.reload();
    })

    const comboboxCabang = () => {
        $.ajax({
            url: "<?= base_url() ?>kota/comboboxCabang",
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
</script>

<?= $this->endSection() ?>