<div class="content-wrapper">
    <div class="row">
        <div class="col-md-12 grid-margin">
            <div class="row">
                <div class="col-12 col-xl-8 mb-4 mb-xl-0">
                    <h3 class="font-weight-bold">Data Admin</h3>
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
                                    <th>Role</th>
                                    <th>Telepon</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $i = 1; ?>
                                <?php foreach ($admin as $u) : ?>
                                    <tr>
                                        <td scope="row"><?= $i; ?></td>
                                        <td><?= $u['nama_admin'] ?></td>
                                        <td><?= $u['username_admin'] ?></td>
                                        <td><?= $u['role'] ?></td>
                                        <td>
                                            <a href="" class="badge badge-warning" data-toggle="modal" data-target="#editKeluarModalCenter<?= $a['id_keluar'] ?>"><i class="ti-pencil"></i></a>
                                            <a href="" class="badge badge-danger" data-toggle="modal" data-target="#deleteKeluarModalCenter<?= $a['id_keluar'] ?>"><i class="ti-trash"></i></a>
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