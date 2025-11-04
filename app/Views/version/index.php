<?= $this->extend('layouts/main'); ?>

<?= $this->section('content'); ?>


<div class="page-wrapper">
    <div class="page-content">
        <div class="row">
            <div class="col-12 col-md-12 d-flex">
                <div class="card radius-10 w-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div>
                                <h5 class="mb-0">Version Apps</h5>
                            </div>
                            <div class="dropdown options ms-auto">

                                <button type="button" onclick="ViewData(0)" class="btn btn-primary"><i class="bx bx-plus mr-1"></i>Tambah</button>
                            </div>
                        </div>
                        <!-- <button type="button" class="btn btn-primary"><i class="bx bx-plus"></i>Tambah</button> -->
                        <hr>
                        <div class="table-responsive">
                            <table id="versionTable" class="table table-striped table-bordered" style="width:100%">
                                <thead>
                                    <tr>
                                        <th width='5%'>Action</th>
                                        <th>#</th>
                                        <th>Code Version</th>
                                        <th>Name Version</th>
                                        <th>Type Apps</th>
                                        <th>Keterangan</th>
                                        <th>Active</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>

                            </table>
                        </div>
                    </div>
                    <div class="modal fade" id="addModal" tabindex="-1" aria-labelledby="addModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="addModalLabel">Modal title</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <input type="hidden" name="id_version_apps" id="id_version_apps">
                                    <div class="mb-3">
                                        <label class="form-label">Version Code</label>
                                        <input class="form-control" type="text" name="code_version" id="code_version">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Version Name</label>
                                        <input class="form-control" type="text" name="name_version" id="name_version">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Type Apps</label>
                                        <input class="form-control" type="text" name="type_apps" id="type_apps">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Keterangan</label>
                                        <input class="form-control" type="text" name="keterangan" id="keterangan">
                                    </div>
                                    <div class="mb-3">
                                        <label>Active</label>
                                        <select name="active" id="active" class="form-control">
                                            <option value="0">Not Active</option>
                                            <option value="1">Wajib Update</option>
                                            <option value="2">Optional</option>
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
        </div><!--End Row-->
    </div>
</div>



<?= $this->endSection(); ?>

<?= $this->section('script'); ?>

<script>
    //CKEDITOR
    // $(function(){
    //     CKEDITOR.replace('area');
    // })

    var versionTable = $('#versionTable').DataTable({
        "ordering": false,
        "scrollX": true,
        "processing": true,
        "serverSide": true,
        oLanguage: {
            sProcessing: $('.loader').hide()
        },
        ajax: {
            url: "<?= base_url() ?>version/ax_data_version",
            type: 'POST',
        },
        columns: [{
                data: "id_version_apps",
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
                data: "id_version_apps"
            },
            {
                data: "version_code"
            },
            {
                data: "version_name"
            },
            {
                data: "type_apps"
            },
            {
                data: "keterangan"
            },
            {
                data: "active",
                render: function(data, type, full, meta) {
                    var str;
                    if (data == 1) {
                        str = '<span class="badge bg-primary rounded-pill">Wajib Update</span>'
                    } else if (data == 2) {
                        str = '<span class="badge bg-success rounded-pill">Optional</span>'
                    } else {
                        str = '<span class="badge bg-danger rounded-pill">Not Active</span>'
                    }
                    return str;
                }
            },
        ]
    });

    function ViewData(id_version_apps) {
        if (id_version_apps == 0) {
            $('#id_version_apps').val(0);
            $('#code_version').val('');
            $('#name_version').val('');
            $('#type_apps').val('');
            $('#keterangan').val('');
            $('#active').val('0');
            $('#addModal').modal('show');
            $('#addModalLabel').html('Add Version Apps');
        } else {
            var url = "<?= base_url() ?>version/ax_data_version_by_id";
            var data = {
                id_version_apps: id_version_apps
            };

            $.ajax({
                url: url,
                method: 'POST',
                data: data
            }).done(function(data, textStatus, jqXHR) {
                var data = JSON.parse(data);
                $('#id_version_apps').val(data['id_version_apps']);
                $('#code_version').val(data['version_code']);
                $('#name_version').val(data['version_name']);
                $('#type_apps').val(data['type_apps']);
                $('#keterangan').val(data['keterangan']);
                $('#active').val(data['active']);
                $('#addModal').modal('show');
                $('#addModalLabel').html('Edit version');

            });
        }
    }

    $('#btn_save').on('click', function() {
        $('.loader').show()
        var url = "<?= base_url() ?>version/ax_save_data";
        var data = {
            id_version_apps: $('#id_version_apps').val(),
            code_version: $('#code_version').val(),
            name_version: $('#name_version').val(),
            type_apps: $('#type_apps').val(),
            keterangan: $('#keterangan').val(),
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
            versionTable.ajax.reload();
            $('.loader').hide()
        });
    });

    function DeleteData(id_version_apps) {
        $('.loader').show()
        var url = "<?= base_url() ?>version/ax_delete_data";
        var data = {
            id_version_apps: id_version_apps
        };

        $.ajax({
            url: url,
            method: 'POST',
            data: data
        }).done(function(data, textStatus, jqXHR) {
            var data = JSON.parse(data);
            showAlert(data['message'], data['status']);
            versionTable.ajax.reload();
            $('.loader').hide()
        });
    }
</script>

<?= $this->endSection() ?>