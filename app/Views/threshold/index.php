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
                                <h5 class="mb-0">Threshold Setting Apps</h5>
                            </div>
                            <div class="dropdown options ms-auto">

                                <!-- <button type="button" onclick="ViewData(0)" class="btn btn-primary"><i class="bx bx-plus mr-1"></i>Tambah</button> -->
                            </div>
                        </div>
                        <hr>
                        <div class="table-responsive">
                            <table id="thresholdTable" class="table table-striped table-bordered" style="width:100%">
                                <thead>
                                    <tr>
                                        <th width='5%'>Action</th>
                                        <th>#</th>
                                        <th>Nama Setting</th>
                                        <th>Kode Setting</th>
                                        <th>Value</th>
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
                                    <input type="hidden" name="id_setting" id="id_setting">
                                    <div class="mb-3">
                                        <label class="form-label">Nama Setting</label>
                                        <input class="form-control" type="text" name="nm_setting" id="nm_setting">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Kode Setting</label>
                                        <input class="form-control" type="text" name="kd_setting" id="kd_setting">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Value</label>
                                        <input class="form-control" type="text" name="nilai" id="nilai">
                                    </div>
                                    <div class="mb-3">
                                        <label>Active</label>
                                        <select name="active" id="active" class="form-control">
                                            <option value="0">Not Active</option>
                                            <option value="1">Active</option>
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

    var thresholdTable = $('#thresholdTable').DataTable({
        "ordering": false,
        "scrollX": true,
        "processing": true,
        "serverSide": true,
        oLanguage: {
            sProcessing: $('.loader').hide()
        },
        ajax: {
            url: "<?= base_url() ?>threshold/ax_data_threshold",
            type: 'POST',
        },
        columns: [{
                data: "id_setting",
                render: function(data, type, full, meta) {
                    var str = '';
                    str += '<div class="dropdown">'
                    str += '<button class="btn btn-sm btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">Action</button>'
                    str += '<ul class="dropdown-menu" style="">'
                    str += '<li><a class="dropdown-item" onclick="ViewData(' + data + ')"><i class="bx bx-edit-alt"></i> Edit</a></li>'
                    // str += '<li><a class="dropdown-item" onclick="DeleteData(' + data + ')"><i class="bx bx-trash"></i> Delete</a></li>'
                    str += '</ul>'
                    str += '</div>'

                    return str;
                }
            },
            {
                data: "id_setting"
            },
            {
                data: "nm_setting"
            },
            {
                data: "kd_setting"
            },
            {
                data: "nilai"
            },
            {
                data: "active",
                render: function(data, type, full, meta) {
                    var str;
                    if (data == 1) {
                        str = '<span class="badge bg-primary rounded-pill">Aktif</span>'
                    } else if (data == 2) {
                        str = '<span class="badge bg-success rounded-pill">Not Active</span>'
                    } else {
                        str = '<span class="badge bg-danger rounded-pill">Uknown</span>'
                    }
                    return str;
                }
            },
        ]
    });

    function ViewData(id_threshold_setting) {
        if (id_threshold_setting == 0) {
            $('#id_setting').val(0);
            $('#nm_setting').val(0);
            $('#kd_setting').val(0);
            $('#nilai').val(0);
            $('#active').val('0');
            $('#addModal').modal('show');
            $('#addModalLabel').html('Add Threshold Apps');
        } else {
            var url = "<?= base_url() ?>threshold/ax_data_threshold_by_id";
            var data = {
                id_threshold_setting: id_threshold_setting
            };

            $.ajax({
                url: url,
                method: 'POST',
                data: data
            }).done(function(data, textStatus, jqXHR) {
                var data = JSON.parse(data);
                // console.log(data);
                $('#id_setting').val(data['id_setting']);
                $('#nm_setting').val(data['nm_setting']);
                $('#kd_setting').val(data['kd_setting']);
                $('#nilai').val(data['nilai']);
                $('#active').val(data['active']);
                $('#addModal').modal('show');
                $('#addModalLabel').html('Edit threshold');

            });
        }
    }

    $('#btn_save').on('click', function() {
        $('.loader').show()
        var url = "<?= base_url() ?>threshold/ax_save_data";
        var data = {
            id_threshold_setting: $('#id_setting').val(),
            nm_setting: $('#nm_setting').val(),
            kd_setting: $('#kd_setting').val(),
            nilai: $('#nilai').val(),
            active: $('#active').val(),
        };

        // console.log(data); 

        $.ajax({
            url: url,
            method: 'POST',
            data: data
        }).done(function(data, textStatus, jqXHR) {
            var data = JSON.parse(data);
            showAlert(data['message'], data['status']);
            $('#addModal').modal('hide');
            thresholdTable.ajax.reload();
            $('.loader').hide()
        });
    });

    function DeleteData(id_threshold_setting) {
        $('.loader').show()
        var url = "<?= base_url() ?>threshold/ax_delete_data";
        var data = {
            id_threshold_setting: id_threshold_setting
        };

        $.ajax({
            url: url,
            method: 'POST',
            data: data
        }).done(function(data, textStatus, jqXHR) {
            var data = JSON.parse(data);
            showAlert(data['message'], data['status']);
            thresholdTable.ajax.reload();
            $('.loader').hide()
        });
    }
</script>

<?= $this->endSection() ?>