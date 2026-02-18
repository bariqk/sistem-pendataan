<div class="container-fluid page-body-wrapper">
    <!-- partial:partials/_sidebar.html -->
    <nav class="sidebar sidebar-offcanvas" id="sidebar">
        <ul class="nav">
            <li class="nav-item">
                <a class="nav-link" href="<?= base_url('dashboard') ?>">
                    <i class="icon-grid menu-icon"></i>
                    <span class="menu-title">Dashboard</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-toggle="collapse" href="#ui-basic" aria-expanded="false" aria-controls="ui-basic">
                    <i class="icon-paper menu-icon"></i>
                    <span class="menu-title">Data Penduduk</span>
                    <i class="menu-arrow"></i>
                </a>
                <div class="collapse" id="ui-basic">
                    <ul class="nav flex-column sub-menu">
                        <li class="nav-item"> <a class="nav-link" href="<?= base_url('datapenduduk/verifikasi') ?>">Verifikasi</a></li>
                        <li class="nav-item"> <a class="nav-link" href="<?= base_url('datapenduduk/disetujui') ?>">Disetujui</a></li>
                        <li class="nav-item"> <a class="nav-link" href="<?= base_url('datapenduduk/ditolak') ?>">Ditolak</a></li>
                    </ul>
                </div>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="<?= base_url('admin/user') ?>">
                    <i class="icon-head menu-icon"></i>
                    <span class="menu-title">Data User</span>
                </a>
            </li>
            <?php if ($admin['role'] == 1) : ?>
                <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('admin/admin') ?>">
                        <i class="ti-view-list-alt menu-icon"></i>
                        <span class="menu-title">Admin</span>
                    </a>
                </li>
            <?php endif; ?>
        </ul>
    </nav>
    <!-- partial -->
    <div class="main-panel">