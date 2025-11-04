<?= $this->extend('layouts/main'); ?>

<?= $this->section('content'); ?>


<div class="page-wrapper">
    <div class="page-content">
        <div class="row">
            <div class="col-12 col-md-12 d-flex">
                <div class="card radius-10 w-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <span class="d-flex align-items-center gap-2 btn btn-warning btn-sm"><a href="<?= base_url("bu") ?>" class="text-white"><i class="bx bx-arrow-back"></i> Back</a></span>
                        </div>
                        <div class="mt-2 d-flex align-items-center justify-content-between">
                            <h5 class="mb-0">Akses Cabang <?= $cabang['nm_bu']; ?></h5>
                            <?php if ($feature['update_action'] == 1) : ?>
                                <button type="button" onclick="ViewData(0)" class="btn btn-primary"><i class="bx bx-plus mr-1"></i>Tambah</button>
                            <?php endif ?>
                        </div>

                        <hr>
                        <div class="table-responsive">
                            <table id="buTable" class="table table-striped table-bordered" style="width:100%">
                                <thead>
                                    <tr>
                                        <th width='5%'>Action</th>
                                        <th>#</th>
                                        <th>Nama User</th>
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
                                    <input type="hidden" name="id_bu_access" id="id_bu_access">
                                    <input type="hidden" name="id_bu" id="id_bu" value="<?= $id_bu ?>">
                                    <div class="mb-3">
                                        <label class="form-label">User</label>
                                        <select class="form-select select2" name="id_user" id="id_user">
                                            <option value="0">--User--</option>
                                            <?php foreach ($comboboxUser as $user) : ?>
                                                <option value="<?= $user['id_user'] ?>"><?= $user['nm_user'] . " | " . $user['username'] ?></option>
                                            <?php endforeach ?>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label>Active</label>
                                        <select name="active" id="active" class="form-control">
                                            <option value="1">Active</option>
                                            <option value="2">Not Active</option>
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
    var buTable = $('#buTable').DataTable({
        "ordering": false,
        "scrollX": true,
        "processing": true,
        "serverSide": true,
        // oLanguage: {sProcessing: $('.loader').hide()},
        ajax: {
            url: "<?= base_url() ?>bu/axDataBuAccess",
            type: 'POST',
            data: function(d) {
                return $.extend({}, d, {
                    "id_bu": <?= $id_bu ?>,

                });
            }
        },
        columns: [{
                data: "id_bu_access",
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
                data: "id_bu_access"
            },
            {
                data: "nm_user"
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

    function ViewData(id_bu_access) {
        if (id_bu_access == 0) {
            $('#id_bu_access').val(0);
            $('#id_user').val(0).trigger('change');
            $('#active').val(1);
            $('#addModal').modal('show');
            $('#addModalLabel').html('Add Akses Cabang');
        } else {
            var url = "<?= base_url() ?>bu/axDataBuAccessById";
            var data = {
                id_bu_access: id_bu_access,
            };

            $.ajax({
                url: url,
                method: 'POST',
                data: data
            }).done(function(data, textStatus, jqXHR) {
                var data = JSON.parse(data);
                $('#id_bu_access').val(data['id_bu_access']);
                $('#id_user').val(data['id_user']).trigger('change');
                $('#active').val(data['active']);
                $('#addModal').modal('show');
                $('#addModalLabel').html('Edit Akses Cabang');

            });
        }
    }

    $('#btn_save').on('click', function() {
        var url = "<?= base_url() ?>bu/axSaveDataAccess";
        var data = {
            id_bu_access: $('#id_bu_access').val(),
            id_bu: $('#id_bu').val(),
            id_user: $('#id_user').val(),
            active: $('#active').val(),
        };

        $.ajax({
            url: url,
            method: 'POST',
            data: data
        }).done(function(data, textStatus, jqXHR) {
            var data = JSON.parse(data);
            // console.log(data);
            $('#addModal').modal('hide');
            buTable.ajax.reload();
        });
    });

    function DeleteData(id_bu_access) {
        var url = "<?= base_url() ?>bu/axDeleteDataAccess";
        var data = {
            id_bu_access: id_bu_access
        };

        $('.loader').show();

        $.ajax({
            url: url,
            method: 'POST',
            data: data
        }).done(function(data, textStatus, jqXHR) {
            var data = JSON.parse(data);
            $('.loader').hide();
            buTable.ajax.reload();
        });
    }
</script>

<?= $this->endSection() ?>