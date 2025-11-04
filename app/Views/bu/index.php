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
                                <h5 class="mb-0">Cabang</h5>
                            </div>

                        </div>
                        <!-- <button type="button" class="btn btn-primary"><i class="bx bx-plus"></i>Tambah</button> -->
                        <hr>
                        <div class="table-responsive">
                            <table id="buTable" class="table table-striped table-bordered" style="width:100%">
                                <thead>
                                    <tr>
                                        <th width='5%'>Action</th>
                                        <th>#</th>
                                        <th>Nama Cabang</th>
                                        <th>Active</th>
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
    //CKEDITOR
    // $(function(){
    //     CKEDITOR.replace('area');
    // })

    var buTable = $('#buTable').DataTable({
        "ordering": false,
        "scrollX": true,
        "processing": true,
        "serverSide": true,
        // oLanguage: {sProcessing: $('.loader').hide()},
        ajax: {
            url: "<?= base_url() ?>bu/axDataBu",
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
                data: "id_bu",
                render: function(data, type, full, meta) {
                    var str = '';
                    str += '<div class="dropdown">'
                    str += '<button class="btn btn-sm btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">Action</button>'
                    str += '<ul class="dropdown-menu" style="">'
                    str += '<li><a class="dropdown-item" href="<?= base_url() ?>bu/access/' + data + '"><i class="bx bx-group"></i> Cabang Akses</a></li>'
                    str += '</ul>'
                    str += '</div>'

                    return str;
                }
            },
            {
                data: "id_bu"
            },
            {
                data: "nm_bu"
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

    function ViewData(id_bu) {
        if (id_bu == 0) {
            $('#id_bu').val(0);
            $('#nm_bu').val('');
            $('#active').val(1);
            $('#addModal').modal('show');
            $('#addModalLabel').html('Add Bu');
        } else {
            var url = "<?= base_url() ?>bu/axDataBuById";
            var data = {
                id_bu: id_bu,
            };

            $.ajax({
                url: url,
                method: 'POST',
                data: data
            }).done(function(data, textStatus, jqXHR) {
                var data = JSON.parse(data);
                $('#id_bu').val(data['id_bu']);
                $('#nm_bu').val(data['nm_bu']);
                $('#active').val(data['active']);
                $('#addModal').modal('show');
                $('#addModalLabel').html('Edit Bu');

            });
        }
    }

    $('#btn_save').on('click', function() {
        var url = "<?= base_url() ?>bu/ax_save_data";
        var data = {
            id_bu: $('#id_bu').val(),
            nm_bu: $('#nm_bu').val(),
            active: $('#active').val(),
        };

        $.ajax({
            url: url,
            method: 'POST',
            data: data
        }).done(function(data, textStatus, jqXHR) {
            var data = JSON.parse(data);
            console.log(data);
            $('#addModal').modal('hide');
            buTable.ajax.reload();
        });
    });

    function DeleteData(id_bu) {
        var url = "<?= base_url() ?>bu/ax_delete_data";
        var data = {
            id_bu: id_bu
        };

        $.ajax({
            url: url,
            method: 'POST',
            data: data
        }).done(function(data, textStatus, jqXHR) {
            var data = JSON.parse(data);
            console.log(data);
            buTable.ajax.reload();
        });
    }

    function tes() {
        //VALIDATION SWEET ALERT

        // Swal.fire({
        // title: "Are you sure?",
        // text: "You won't be able to revert this!",
        // icon: "warning",
        // showCancelButton: true,
        // confirmButtonColor: "#3085d6",
        // cancelButtonColor: "#d33",
        // confirmButtonText: "Hapus"
        // }).then((result) => {
        // if (result.isConfirmed) {
        //     Swal.fire({
        //     title: "Deleted!",
        //     text: "Your file has been deleted.",
        //     icon: "success"
        //     });
        // }
        // });

        //SUCCESS ALERT
        // Swal.fire({
        //     title: "Deleted!",
        //     text: "Your file has been deleted.",
        //     icon: "success"
        // });


        //LOADER
        // $('.loader').show();
    }


    function cetak(id) {
        var url = "<?= base_url() ?>bu/cetak";
        // var id_divre = $("#id_divre").val();
        // var id_bu = $("#id_bu").val();
        // var id_divisi = $("#id_divisi").val();
        // var tahun = $("#tahun").val();
        var jenis = id;
        if (id == 1) {
            window.open(url + "?jenis=" + id, '_blank');
        } else {
            window.open(url + "?jenis=" + id);
        }

        window.focus();
    }
</script>

<?= $this->endSection() ?>