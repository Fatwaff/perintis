<?= $this->extend('layouts/main'); ?>

<?= $this->section('content'); ?>


<div class="page-wrapper">
    <div class="page-content">
        <div class="row">
            <div class="col-12 col-md-12 d-flex">
                <div class="card radius-10 w-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <h5 class="mb-0">Approval</h5>
                        </div>
                        <br>
                        <!-- <button type="button" class="btn btn-primary"><i class="bx bx-plus"></i>Tambah</button> -->

                        <hr>

                        <div class="table-responsive">
                            <table id="approvalTable" class="table table-striped table-bordered table-responsive" style="width:100%">
                                <thead>
                                    <tr>
                                        <th width='5%'>Action</th>
                                        <th>#</th>
                                        <th>Nama Agen</th>
                                        <th>Nominal</th>
                                        <th>Keterangan</th>
                                        <th>Tanggal</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>

                            </table>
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
        disableMobile: "true"
    });


    var approvalTable = $('#approvalTable').DataTable({
        "ordering": false,
        "scrollX": true,
        "processing": true,
        "serverSide": true,
        ajax: {
            url: "<?= base_url() ?>approval/axDataApproval",
            type: 'POST',
            data: function(d) {
                return $.extend({}, d, {
                    "id_akun": $('#id_akun').val(),
                });
            }
        },
        columns: [{
                data: "id_deposit",
                render: function(data, type, full, meta) {
                    var str = '';
                    str += '<div class="dropdown">'
                    str += '<button class="btn btn-sm btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">Action</button>'
                    str += '<ul class="dropdown-menu" style="">'

                    <?php if ($feature['update_action'] == 1) : ?>
                        str += '<li><a class="dropdown-item" onclick="KirimApproval(' + data + ')"><i class="bx bx-check"></i> Approve Permintaan</a></li>'
                        str += '<li><a class="dropdown-item" onclick="RejectApproval(' + data + ')"><i class="bx bx-x"></i> Reject Permintaan</a></li>'
                    <?php endif; ?>

                    str += '</ul>'
                    str += '</div>'

                    return str;
                }
            },
            {
                data: "id_deposit"
            },
            {
                data: "nm_agen"
            },
            {
                data: "nominal_saldo",
                render: function(data, type, full, meta) {
                    return rupiah(data);
                }
            },
            {
                data: "uraian",
                class: "text-wrap"
            },
            {
                data: "tanggal"
            },

            {
                data: "status",
                render: function(data, type, full, meta) {
                    var str;
                    if (data == 2) {
                        str = '<span class="badge bg-success rounded-pill">Menunggu Approval</span>'
                    } else if (data == 3) {
                        str = '<span class="badge bg-secondary rounded-pill">Approved</span>'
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
                title: "Apakah Anda Yakin Ingin Melakukan Approval?",
                text: "Kamu tidak akan bisa membatalkan transaksi ini!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Kirim"
            }).then((result) => {
                if (result.isConfirmed) {
                    $('.loader').show()

                    var url = "<?= base_url() ?>approval/axSendDepositById";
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
                        $('.loader').hide()
                        showAlert(data['message'], status);
                        approvalTable.ajax.reload();
                    });
                }
            });
        }
    }

    function RejectApproval(id_deposit) {
        if (id_deposit == 0) {
            showAlert('Data Tidak Ditemukan', 'error');
        } else {
            Swal.fire({
                title: "Apakah Anda Yakin Ingin Melakukan Approval?",
                text: "Kamu tidak akan bisa membatalkan transaksi ini!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Kirim"
            }).then((result) => {
                if (result.isConfirmed) {
                    $('.loader').show()

                    var url = "<?= base_url() ?>approval/axRejectDepositById";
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
                        $('.loader').hide()
                        showAlert(data['message'], status);
                        approvalTable.ajax.reload();
                    });
                }
            });
        }
    }

    const comboboxAkun = () => {

        $.ajax({
            url: "<?= base_url() ?>invoice/comboboxAkun",
            type: 'POST',
            data: {
                id_akun: $('#id_akun').val()
            },
            success: function(data, textStatus, jqXHR) {
                const {
                    akun
                } = JSON.parse(data);

                let html = ''

                html += `<option value="0">--Penandatangan--</option>`
                akun.forEach(item => {
                    html += `<option value="${item.id_pegawai}">${item.nm_pegawai} | ${item.nm_akun}</option>`
                });

                $('#id_pegawai_sign').html(html);
            }
        })
    }


    $('#id_akun').on('change', function() {
        comboboxAkun();
        approvalTable.ajax.reload();
    })

    $('#status').on('change', function() {
        approvalTable.ajax.reload();
    })
</script>

<?= $this->endSection() ?>