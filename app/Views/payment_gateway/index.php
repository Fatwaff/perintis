<?= $this->extend('layouts/main'); ?>

<?= $this->section('content'); ?>


<div class="page-wrapper">
    <div class="page-content">
        <div class="row">
            <div class="col-12 col-md-12 d-flex">
                <div class="card radius-10 w-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <h5 class="mb-0">MASTER PAYMENT GATEWAY</h5>
                            <?php if ($feature['create_action'] == 1) : ?>
                                <button type="button" onclick="ViewData(0)" class="btn btn-primary"><i class="bx bx-plus mr-1"></i>Tambah</button>
                            <?php endif ?>
                        </div>

                        <hr>
                        <div class="table-responsive">
                            <table id="payment_gatewayTable" class="table table-striped table-bordered" style="width:100%">
                                <thead>
                                    <tr>
                                        <th width='5%'>Action</th>
                                        <th>#</th>
                                        <th>Nama Payment Gateway</th>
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
                            <h5 class="modal-title" id="addModalLabel">Tambah Payment Gateway</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <input type="hidden" name="id_payment_gateway" id="id_payment_gateway">
                            <div class="mb-3">
                                <label class="form-label">Nama Payment Gateway</label>
                                <input class="form-control" type="text" name="nm_payment_gateway" id="nm_payment_gateway">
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
    var payment_gatewayTable = $('#payment_gatewayTable').DataTable({
        "ordering": false,
        "scrollX": true,
        "processing": true,
        "serverSide": true,
        oLanguage: {
            sProcessing: $('.loader').hide()
        },
        ajax: {
            url: "<?= base_url() ?>payment_gateway/axDataPaymentGateway",
            type: 'POST',
            // data: function(d) {
            //     return $.extend({}, d, {
            //         "active": $('#active_filter').val(),
            //     });
            // }
        },
        columns: [{
                data: "id_payment_gateway",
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
                data: "id_payment_gateway"
            },
            {
                data: "nm_payment_gateway",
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

    function ViewData(id_payment_gateway) {
        if (id_payment_gateway == 0) {
            $('#id_payment_gateway').val(0);
            $('#nm_payment_gateway').val('');
            $('#addModal').modal('show');
            $('#addModalLabel').html('Tambah Payment Gateway');
        } else {
            var url = "<?= base_url() ?>payment_gateway/axDataPaymentGatewayById";
            var data = {
                id_payment_gateway: id_payment_gateway,
            };

            $.ajax({
                url: url,
                method: 'POST',
                data: data
            }).done(function(data, textStatus, jqXHR) {
                var data = JSON.parse(data);
                $('#id_payment_gateway').val(data['id_payment_gateway']);
                $('#nm_payment_gateway').val(data['nm_payment_gateway']);
                $('#saldo').val(data['nominal_saldo']);
                $('#active').val(data['active']).trigger('change');
                $('#addModal').modal('show');
                $('#addModalLabel').html('Edit payment_gateway');
            });
        }

    }

    $('#btn_save').on('click', function() {
        $('.loader').show()
        if ($('#nm_payment_gateway').val() == '') {
            showAlert('Nama Payment Gateway Wajib Diisi', 'error');
            return;
        } else {
            var url = "<?= base_url() ?>payment_gateway/axSaveData";
            var data = {
                id_payment_gateway: $('#id_payment_gateway').val(),
                nm_payment_gateway: $('#nm_payment_gateway').val(),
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
                payment_gatewayTable.ajax.reload();
            });
        }
    });

    function DeleteData(id_payment_gateway) {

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

                var url = "<?= base_url() ?>payment_gateway/axDeleteData";
                var data = {
                    id_payment_gateway: id_payment_gateway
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
                    payment_gatewayTable.ajax.reload();
                });
            }
        });

    }
</script>

<?= $this->endSection() ?>