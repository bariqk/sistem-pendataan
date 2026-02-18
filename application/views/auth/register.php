<!DOCTYPE html>
<html lang="en">

<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Daftar Akun</title>
  <!-- plugins:css -->
  <link rel="stylesheet" href="<?= base_url('assets/admin/admin/template/') ?>vendors/feather/feather.css">
  <link rel="stylesheet" href="<?= base_url('assets/admin/template/') ?>vendors/ti-icons/css/themify-icons.css">
  <link rel="stylesheet" href="<?= base_url('assets/admin/template/') ?>vendors/css/vendor.bundle.base.css">
  <link rel="stylesheet" href="<?= base_url('assets/admin/template/') ?>vendors/css/font-awesome/css/font-awesome.min.css">

  <!-- endinject -->
  <!-- Plugin css for this page -->
  <!-- End plugin css for this page -->
  <!-- inject:css -->
  <link rel="stylesheet" href="<?= base_url('assets/admin/template/') ?>css/vertical-layout-light/style.css">
  <!-- endinject -->
  <link rel="shortcut icon" href="<?= base_url('assets/landingPage/images/') ?>logo.png" />
</head>
<style>
  .form-group {
    width: -webkit-fill-available;
  }
  .validation {
    color: red;
    margin-bottom: 0px;
    font-size: 12px;
  }
</style>

<body>
  <div class="container-scroller">
    <div class="container-fluid page-body-wrapper full-page-wrapper">
      <div class="content-wrapper d-flex align-items-center auth px-0" style="background: #1c396b;">
        <div class="row w-100 mx-0">
          <div class="col-lg-6 mx-auto">
            <div class="auth-form-light text-left py-5 px-4 px-sm-5">
              <div class="brand-logo" style="text-align: center;">
                <a href="<?= base_url(''); ?>">
                  <img src="<?= base_url('assets/landingPage/images/') ?>logo.png" alt="logo" width="80px">
                </a>
              </div>
              <h3 style="text-align: center;">Daftar Akun</h3>
              <h6 style="text-align: center;" class="font-weight-light">Sistem Pendataan Penduduk Desa Majasari</h6>

              <form class="pt-3" method="POST" action="<?= base_url('auth/register_user') ?>">
                <div class="d-flex" style="justify-content: center">
                  <div class="form-group mx-2">
                    <label style="font-size: 12px;font-weight: 500;">Nama</label>
                    <input id="nama" name="nama" type="text" class="form-control form-control-lg"  placeholder="Nama" value="<?= set_value('nama') ?>" required>
                    
                  </div>
                  <div class="form-group mx-2">
                    <label style="font-size: 12px;font-weight: 500;">Username</label>

                    <input id="username" name="username" type="text" class="form-control form-control-lg" placeholder="username" value="<?= set_value('username') ?>" required>
                    <?= form_error('username', '<div class="validation">', '</div>'); ?>
                  </div>
                </div>
                <div class="d-flex" style="justify-content: center">
                  <div class="form-group mx-2">
                    <label style="font-size: 12px;font-weight: 500;">No Hp</label>

                    <input id="no_hp" name="no_hp" type="number" class="form-control form-control-lg"  placeholder="no hp" value="<?= set_value('no_hp') ?>" required>
                    <?= form_error('no_hp', '<div class="validation">', '</div>'); ?>
                  </div>

                  <div class="form-group mx-2">
                    <label style="font-size: 12px;font-weight: 500;">Nomor Kartu Keluarga</label>

                    <input id="no_kk" name="no_kk" type="number" class="form-control form-control-lg" placeholder="nomor kk" value="<?= set_value('no_kk') ?>" required>
                    <?= form_error('no_kk', '<div class="validation">', '</div>'); ?>

                  </div>
                </div>
                <div class="d-flex" style="justify-content: center">
                  <div class="form-group mx-2" style="justify-content: center">
                    <label style="font-size: 12px;font-weight: 500;">Password</label>
                    <input id="pass" name="pass" type="password" class="form-control form-control-lg" placeholder="Password" value="<?= set_value('pass') ?>" required>
                    <?= form_error('password', '<div class="validation">', '</div>'); ?>
                  </div>
                </div>

                <div class="mt-3">
                  <button class="btn btn-block btn-primary btn-lg font-weight-medium auth-form-btn" type="submit">Daftar</button>
                </div>
                <div class="text-center mt-4 font-weight-light">
                  Sudah Punya Akun? <a href="login_user" class="text-primary">Masuk</a>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
      <!-- content-wrapper ends -->
    </div>
    <!-- page-body-wrapper ends -->
  </div>
  <script type="application/javascript">
    /** After windod Load */
    $(window).bind("load", function() {
      window.setTimeout(function() {
        $(".alert").fadeTo(500, 0).slideUp(500, function() {
          $(this).remove();
        });
      }, 4000);
    });
  </script>
  <!-- plugins:js -->
  <script src="<?= base_url('assets/admin/template/') ?>vendors/js/vendor.bundle.base.js"></script>
  <!-- endinject -->
  <!-- Plugin js for this page -->
  <!-- End plugin js for this page -->
  <!-- inject:js -->
  <script src="<?= base_url('assets/admin/template/') ?>js/off-canvas.js"></script>
  <script src="<?= base_url('assets/admin/template/') ?>js/hoverable-collapse.js"></script>
  <script src="<?= base_url('assets/admin/template/') ?>js/template.js"></script>
  <script src="<?= base_url('assets/admin/template/') ?>js/settings.js"></script>
  <script src="<?= base_url('assets/admin/template/') ?>js/todolist.js"></script>


</body>

</html>