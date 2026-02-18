<div class="content-wrapper">
  <div class="row">
    <div class="col-md-12 grid-margin">
      <div class="row">
        <div class="col-12 col-xl-8 mb-4 mb-xl-0">
          <h3 class="font-weight-bold">Data Profil</h3>
        </div>
      </div>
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
                  <form class="form-sample" action="<?= base_url('admin/update_data'); ?>" method="POST">
                    <div class="row">
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Nama</label>
                          <div class="col-sm-9">
                            <input id="nama" name="nama" type="text" class="form-control" value="<?= $admin['nama_admin'] ?>">
                          </div>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Username</label>
                          <div class="col-sm-9">
                            <input id="username" name="username" type="text" class="form-control" value="<?= $admin['username_admin'] ?>">
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="row">
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Password</label>
                          <div class="col-sm-9">
                            <input id="pass" name="pass" type="text" class="form-control" value="<?= $admin['pass_admin'] ?>">
                          </div>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Role</label>
                          <div class="col-sm-9">
                            <input id="role" name="role" type="text" class="form-control" value="<?= $admin['role'] ?>"disabled>
                          </div>
                        </div>
                      </div>
                    </div>
                    <button type="submit" class="btn btn-primary mr-2">Simpan</button>
                  </form>
                </div>
      </div>
    </div>
  </div>
</div>