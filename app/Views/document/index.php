<?= $this->extend('layouts/main'); ?>

<?= $this->section('content'); ?>


<div class="page-wrapper">
    <div class="page-content">
        <div class="row">
            <div class="col-12 col-md-12 d-flex">
                <div class="card radius-10 w-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <h5 class="mb-0">Document</h5>
                            <?php if ($feature['create_action'] == 1) : ?>
                                <button type="button" onclick="ViewData(0)" class="btn btn-primary"><i class="bx bx-plus mr-1"></i>Tambah</button>
                            <?php endif ?>

                        </div>
                        <!-- <documenttton type="documenttton" class="btn btn-primary"><i class="bx bx-plus"></i>Tambah</documenttton> -->
                        <hr>
                        <div class="table-responsive">
                            <table id="documentTable" class="table table-striped table-bordered" style="width:100%">
                                <thead>
                                    <tr>
                                        <th width='5%'>Action</th>
                                        <th>#</th>
                                        <th>Nama Document</th>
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
                            <h5 class="modal-title" id="addModalLabel">Tambah Document</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <input type="hidden" name="id_document" id="id_document">
                            <div class="mb-3">
                                <label class="form-label">Nama Document</label>
                                <input class="form-control" type="text" name="nm_document" id="nm_document">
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
    //CKEDITOR
    // $(function(){
    //     CKEDITOR.replace('area');
    // })

    var documentTable = $('#documentTable').DataTable({
        "ordering": false,
        "scrollX": true,
        "processing": true,
        "serverSide": true,
        // oLanguage: {sProcessing: $('.loader').hide()},
        ajax: {
            url: "<?= base_url() ?>document/axDataDocument",
            type: 'POST',
            // data: function(d) {
            //     return $.extend({}, d, {
            //         "id_permohonan": 1,
            //         "bidang": $('#bidang').val(),
            //         "kategori" : $('#kategori').val()

            //     });
            // }
        },
        columns: [{
                data: "id_document",
                render: function(data, type, full, meta) {
                    var str = '';
                    str += '<div class="dropdown">'
                    str += '<documenttton class="btn btn-sm btn-secondary dropdown-toggle" type="documenttton" data-bs-toggle="dropdown" aria-expanded="false">Action</documenttton>'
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
                data: "id_document"
            },
            {
                data: "nm_document"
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

    function ViewData(id_document) {
        if (id_document == 0) {
            $('#id_document').val(0);
            $('#nm_document').val('');
            $('#active').val(1);
            $('#addModal').modal('show');
            $('#addModalLabel').html('Tambah Document');
        } else {
            var url = "<?= base_url() ?>document/axDataDocumentById";
            var data = {
                id_document: id_document,
            };

            $.ajax({
                url: url,
                method: 'POST',
                data: data
            }).done(function(data, textStatus, jqXHR) {
                var data = JSON.parse(data);

                $('#id_document').val(data['id_document']);
                $('#nm_document').val(data['nm_document']);
                $('#active').val(data['active']);
                $('#addModal').modal('show');
                $('#addModalLabel').html('Edit Document');

            });
        }
    }

    $('#btn_save').on('click', function() {
        if ($('#nm_document').val() == '') {
            showAlert('Nama Document is required', 'error');
        } else {
            var url = "<?= base_url() ?>document/axSaveData";
            var data = {
                id_document: $('#id_document').val(),
                nm_document: $('#nm_document').val(),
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
                documentTable.ajax.reload();
            });
        }
    });

    function DeleteData(id_document) {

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

                var url = "<?= base_url() ?>document/axDeleteData";
                var data = {
                    id_document: id_document
                };

                $.ajax({
                    url: url,
                    method: 'POST',
                    data: data
                }).done(function(data, textStatus, jqXHR) {
                    var data = JSON.parse(data);

                    showAlert(data['message'], data['status']);

                    documentTable.ajax.reload();
                });
            }
        });

    }
</script>

<?= $this->endSection() ?>