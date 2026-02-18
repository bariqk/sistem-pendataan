<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title><?= $title; ?></title>
    <!-- plugins:css -->
    <link rel="stylesheet" href="<?= base_url('assets/admin/admin/template/') ?>vendors/feather/feather.css">
    <link rel="stylesheet" href="<?= base_url('assets/admin/template/') ?>vendors/ti-icons/css/themify-icons.css">
    <link rel="stylesheet" href="<?= base_url('assets/admin/template/') ?>vendors/css/vendor.bundle.base.css">
    <!-- endinject -->
    <!-- Plugin css for this page -->
    <!-- End plugin css for this page -->
    <!-- inject:css -->
    <link rel="stylesheet" href="<?= base_url('assets/admin/template/') ?>css/vertical-layout-light/style.css">
    <!-- endinject -->
    <link rel="shortcut icon" href="<?= base_url('assets/landingPage/images/') ?>logo.png" />
</head>

<body>
    <div class="container-scroller">
        <div class="container-fluid page-body-wrapper full-page-wrapper">
            <div class="content-wrapper d-flex align-items-center auth px-0" style="background: #1c396b;">
                <div class="row w-100 mx-0">
                    <div class="col-lg-4 mx-auto">
                        <div class="auth-form-light text-left py-5 px-4 px-sm-5">
                            <div class="text-center mb-3">
                                <img src="<?= base_url('assets/landingPage/images/') ?>logo.png" alt="logo" width="80px">
                            </div>
                            <h4 class="text-center mb-3">Sistem Informasi Pendataaan Penduduk</h4>
                            <?php if ($this->session->userdata('pesan')) : ?>
                                <div class="alert alert-primary alert-dismissible fade show" role="alert">
                                    <!-- <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button> -->
                                    <?= $this->session->flashdata('pesan'); ?>
                                </div>
                            <?php endif; ?>
                            <form class="pt-3" method="POST" action="<?= base_url('auth/login') ?>">
                                <div class="form-group">
                                    <input type="text" class="form-control form-control-lg" name="username" id="username" placeholder="Username" required>
                                </div>
                                <div class="form-group">
                                    <input type="password" class="form-control form-control-lg" name="password" id="password" placeholder="Password" required>
                                </div>
                                <div class="mt-3">
                                    <button class="btn btn-block btn-primary btn-lg font-weight-medium auth-form-btn" type="submit">Masuk</button>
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
    <!-- container-scroller -->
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
    <!-- endinject -->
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
</body>

</html>