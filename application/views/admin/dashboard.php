<div class="content-wrapper">
    <div class="row">
        <div class="col-md-12 grid-margin">
            <div class="row">
                <div class="col-12 col-xl-8 mb-4 mb-xl-0">
                    <h3 class="font-weight-bold">Selamat Datang!</h3>
                    <h6 class="font-weight-normal mb-0">Dashboard Admin <span class="text-primary">Sistem Pendataan Penduduk Desa Majasari</span></h6>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-5 grid-margin stretch-card">
            <div class="card tale-bg">
                <div class="card-people mt-auto" style="text-align: center; margin-top: 0 !important;">
                    <img src="<?= base_url('assets/landingPage/images/') ?>logo.png" alt="people" style="width: 80% !important;">
                    <!-- <div class="weather-info">
                        <div class="d-flex">
                            <div>
                                <h2 class="mb-0 font-weight-normal"><i class="icon-sun mr-2"></i>20</h2>
                            </div>
                            <div class="ml-2">
                                <h4 class="location font-weight-normal">Dec</h4>
                                <h6 class="font-weight-normal">2022</h6>
                            </div>
                        </div>
                    </div> -->
                </div>
            </div>
        </div>
        <div class="col-md-7 grid-margin transparent">
            <div class="row">
                <div class="col-md-6 mb-4 stretch-card transparent">
                    <div class="card card-tale" style="background-color: #1c396b;">
                        <div class="card-body my-2">
                            <h4 class="mb-4">Total Data</h4>
                            <p class="fs-30 mb-3 pt-3" style="font-size:60px ;"><?= $total_data ?></p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-4 stretch-card transparent">
                    <div class="card card-dark-blue" style="background-color: #41B0C1;">
                        <div class="card-body my-2">
                            <h4 class="mb-4">Menunggu Konfirmasi</h4>
                            <p class="fs-30 mb-2 pt-3" style="font-size:60px ;"><?= $total_verifikasi ?></p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-4 mb-lg-0 stretch-card transparent">
                    <div class="card card-light-blue" style="background-color: #00923F;">
                        <div class="card-body my-2">
                            <h4 class="mb-4">Data Disetujui</h4>
                            <p class="fs-30 mb-3 pt-3" style="font-size:60px ;"><?= $total_disetujui ?></p>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 stretch-card transparent">
                    <div class="card card-light-danger" style="background-color: #DB251A;">
                        <div class="card-body my-2">
                            <h4 class="mb-4">Data Ditolak</h4>
                            <p class="fs-30 mb-2 pt-3" style="font-size:60px ;"><?= $total_ditolak ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div><!-- content-wrapper ends -->