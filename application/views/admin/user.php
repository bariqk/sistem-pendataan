<div class="content-wrapper">
    <div class="row">
        <div class="col-md-12 grid-margin">
            <div class="row">
                <div class="col-12 col-xl-8 mb-4 mb-xl-0">
                    <h3 class="font-weight-bold">Data User</h3>
                </div>
            </div>
        </div>
    </div>
    <div class="row mb-4">
        <div class="col-1 mr-3 col-xl-0 mb-4 mb-xl-0">
            <a href="" class="btn btn-primary" data-toggle="modal" data-target="#newKeluarModalCenter">Tambah</a>
        </div>
    </div>
    <?php if ($this->session->userdata('message')) : ?>
        <div class="alert alert-primary alert-dismissible fade show" role="alert">
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            <?= $this->session->flashdata('message'); ?>
        </div>
    <?php endif; ?>
    <div class="row mt-4">
        <div class="col-lg-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive pt-3">
                        <table class="table table-striped" id="myTable">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama</th>
                                    <th>Username</th>
                                    <th>Nomor KK</th>
                                    <th>Telepon</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $i = 1; ?>
                                <?php foreach ($user as $u) : ?>
                                    <tr>
                                        <td scope="row"><?= $i; ?></td>
                                        <td><?= $u['nama_user'] ?></td>
                                        <td><?= $u['username'] ?></td>
                                        <td><?= $u['no_kk'] ?></td>
                                        <td><?= $u['no_hp'] ?></td>
                                        <td>
                                            <a href="" class="badge badge-warning" data-toggle="modal" data-target="#editKeluarModalCenter"><i class="ti-pencil"></i></a>
                                            <a href="" class="badge badge-danger" data-toggle="modal" data-target="#deleteKeluarModalCenter"><i class="ti-trash"></i></a>
                                        </td>
                                    </tr>
                                    <?php $i++; ?>
                                <?php endforeach; ?>
                            </tbody>
                        </table>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div id="editKeluarModalCenter" class="modal fade" role="dialog">
    <div class="modal-dialog">

        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Modal Header</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Some text in the modal.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
        </div>

    </div>
</div>
<script>
    $('#editKeluarModalCenter').on('shown.bs.modal', function() {
        $('#editKeluarModalCenter').trigger('focus')
    })
</script>