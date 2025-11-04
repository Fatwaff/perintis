<?= $this->extend('layouts/main'); ?>

<?= $this->section('content'); ?>


<div class="page-wrapper">
    <div class="page-content">
        <div class="row">
            <div class="col-12 col-md-12 d-flex">
                <div class="card radius-10 w-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <h5 class="mb-0">Deposit</h5>
                            <?php if ($feature['create_action'] == 1) : ?>
                                <button type="button" onclick="ViewData(0)" class="btn btn-primary"><i class="bx bx-plus mr-1"></i>Tambah</button>
                            <?php endif ?>

                        </div>
                        <br>

                        <!-- <div class="row">
                            <div class="col-sm-12 col-md-6">
                                <label class="form-label" for="status">Status</label>
                                <select class="form-select select2" name="active" id="active_filter">
                                    <option value="">--Status--</option>
                                    <option value="1">Active</option>
                                    <option value="0">Non Active</option>
                                </select>
                            </div>
                        </div> -->

                        <hr>
                        <div class="table-responsive">
                            <table id="depositTable" class="table table-striped table-bordered" style="width:100%">
                                <thead>
                                    <tr>
                                        <th width='5%'>Action</th>
                                        <th>#</th>
                                        <th>Agen</th>
                                        <th>Tanggal</th>
                                        <th>Saldo</th>
                                        <th>Keterangan</th>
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
                            <h5 class="modal-title" id="addModalLabel">Tambah Point</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <input type="hidden" name="id_deposit" id="id_deposit">
                            <div class="mb-3">
                                <label class="form-label">Tanggal</label>
                                <input type="text" class="form-control datepicker flatpickr-input" id="tanggal" readonly="readonly" placeholder="Select Date..">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Nominal Saldo <span id="label_harga" class="text-danger text-bold text-sm-start">0</span></label>
                                <input class="form-control" type="number" min="0" name="saldo" id="saldo" placeholder="PERUM DAMRI">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Uraian</label>
                                <input class="form-control" type="text" name="keterangan" id="keterangan" placeholder="DEPOSIT AGEN DAMRI">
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
    $(".datepicker").flatpickr({
        allowInput: true,
        disableMobile: "true",
        minDate: new Date()
    });

    $('#saldo').on('keyup', function() {
        formatCurrency($(this).val())
    });

    const formatCurrency = (value) => {
        const numberValue = parseFloat(value.replace(/,/g, ''));

        if (!isNaN(numberValue)) {
            const formattedCurrency = numberValue.toLocaleString('id-ID', {
                style: 'currency',
                currency: 'IDR'
            });

            $("#label_harga").html(formattedCurrency);
        }
    }

    var depositTable = $('#depositTable').DataTable({
        "ordering": false,
        "scrollX": true,
        "processing": true,
        "serverSide": true,
        oLanguage: {
            sProcessing: $('.loader').hide()
        },
        ajax: {
            url: "<?= base_url() ?>deposit/axDataDeposit",
            type: 'POST',
            data: function(d) {
                return $.extend({}, d, {
                    "active": $('#active_filter').val(),
                });
            }
        },
        columns: [{
                data: "id_deposit",
                render: function(data, type, full, meta) {
                    var str = '';
                    if (full.status == 1 || full.status == 2) {
                        str += '<div class="dropdown">'
                        str += '<button class="btn btn-sm btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">Action</button>'
                        str += '<ul class="dropdown-menu" style="">'
                        <?php if ($feature['update_action'] == 1) : ?>
                            if (full.status == 1) {
                                str += '<li><a class="dropdown-item" onclick="KirimApproval(' + data + ')"><i class="bx bx-send"></i> Kirim Permintaan</a></li>'
                                str += '<li><a class="dropdown-item" onclick="ViewData(' + data + ')"><i class="bx bx-edit-alt"></i> Edit</a></li>'
                            }
                            if (full.status == 2) {
                                str += '<li><a class="dropdown-item"><i></i> Menunggu Approval Admin</a></li>'
                            }
                        <?php endif ?>

                        <?php if ($feature['delete_action'] == 1) : ?>
                            // str += '<li><a class="dropdown-item" onclick="DeleteData(' + data + ')"><i class="bx bx-trash"></i> Delete</a></li>'
                        <?php endif ?>
                        str += '</ul>'
                        str += '</div>'

                        return str;
                    } else {
                        return '-';
                    }

                }
            },
            {
                data: "id_deposit"
            },
            {
                data: "nm_agen",
                class: "text-wrap"
            },
            {
                data: "tanggal",
                class: "text-wrap"
            },
            {
                data: "nominal_saldo",
                render: function(data, type, full, meta) {
                    return rupiah(data);
                }
            },
            {
                data: "uraian"
            },
            {
                data: "status",
                render: function(data, type, full, meta) {
                    var str;
                    if (data == 1) {
                        str = '<span class="badge bg-warning rounded-pill">Draft</span>'
                    } else if (data == 2) {
                        str = '<span class="badge bg-success rounded-pill">Permintaan Dikirim</span>'
                    } else if (data == 3) {
                        str = '<span class="badge bg-primary rounded-pill">Approved</span>'
                    } else {
                        str = '<span class="badge bg-danger rounded-pill">Rejected</span>'
                    }
                    return str;
                }
            },
        ]
    });

    function KirimApproval(id_deposit) {
        if (id_deposit == 0) {
            showAlert('Data Tidak Ditemukan', 'error');
        } else {
            Swal.fire({
                title: "Apakah Anda Yakin Ingin Mengirimkan Approval?",
                text: "Kamu tidak akan bisa membatalkan transaksi ini!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Kirim"
            }).then((result) => {
                if (result.isConfirmed) {
                    $('.loader').show()

                    var url = "<?= base_url() ?>deposit/axSendDepositById";
                    var data = {
                        id_deposit: id_deposit
                    };

                    $.ajax({
                        url: url,
                        method: 'POST',
                        data: data
                    }).done(function(data, textStatus, jqXHR) {
                        var data = JSON.parse(data);

                        const status = data['status'] == 'success' ? 'success' : 'error'
                        showAlert(data['message'], status);
                        depositTable.ajax.reload();
                        $('.loader').hide()
                    });
                }
            });
        }
    }

    function ViewData(id_deposit) {
        if (id_deposit == 0) {
            $('#id_deposit').val(0);
            $('#tanggal').val('');
            $('#saldo').val('');
            $('#keterangan').val('');
            $('#addModal').modal('show');
            $('#addModalLabel').html('Tambah Deposit');
        } else {
            var url = "<?= base_url() ?>deposit/axDataDepositById";
            var data = {
                id_deposit: id_deposit,
            };

            $.ajax({
                url: url,
                method: 'POST',
                data: data
            }).done(function(data, textStatus, jqXHR) {
                var data = JSON.parse(data);
                $('#id_deposit').val(data['id_deposit']);
                $('#tanggal').val(data['tanggal']);
                $('#saldo').val(data['nominal_saldo']);
                $('#keterangan').val(data['uraian']);
                $('#addModal').modal('show');
                $('#addModalLabel').html('Edit Deposit');
            });
        }

    }

    $('#btn_save').on('click', function() {
        $('.loader').show()
        if ($('#tanggal').val() == '') {
            showAlert('Tanggal Wajib Diisi', 'error');
            return;
        }
        if ($('#saldo').val() == '' || $('#saldo').val() == 0) {
            showAlert('Nominal Saldo Wajib Diisi / Tidak Boleh 0 ', 'error');
            return;
        } else {
            var url = "<?= base_url() ?>deposit/axSaveData";
            var data = {
                id_deposit: $('#id_deposit').val(),
                tanggal: $('#tanggal').val(),
                saldo: $('#saldo').val(),
                keterangan: $('#keterangan').val(),
            };

            $.ajax({
                url: url,
                method: 'POST',
                data: data
            }).done(function(data, textStatus, jqXHR) {
                var data = JSON.parse(data);
                showAlert(data['message'], data['status']);
                $('#addModal').modal('hide');
                depositTable.ajax.reload();
                $('.loader').hide()
            });
        }
    });

    function DeleteData(id_deposit) {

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

                var url = "<?= base_url() ?>deposit/axDeleteData";
                var data = {
                    id_deposit: id_deposit
                };

                $.ajax({
                    url: url,
                    method: 'POST',
                    data: data
                }).done(function(data, textStatus, jqXHR) {
                    var data = JSON.parse(data);

                    const status = data['status'] == 'success' ? 'success' : 'error'
                    showAlert(data['message'], status);
                    depositTable.ajax.reload();
                    $('.loader').hide()
                });
            }
        });

    }

    $('#id_bu').on('change', function() {
        depositTable.ajax.reload();
    })

    $('#active_filter').on('change', function() {
        depositTable.ajax.reload();
    })

    const comboboxCabang = () => {
        $.ajax({
            url: "<?= base_url() ?>deposit/comboboxCabang",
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