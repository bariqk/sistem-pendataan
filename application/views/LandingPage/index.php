<!DOCTYPE html>
<html lang="en">

<head>
  <!--====== Required meta tags ======-->
  <meta charset="utf-8" />
  <meta http-equiv="x-ua-compatible" content="ie=edge" />
  <meta name="description" content="" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />

  <!--====== Title ======-->
  <title>Sistem Pendataan Penduduk Desa Majasari</title>

  <!--====== Favicon Icon ======-->
  <link rel="shortcut icon" href="<?= base_url('assets/'); ?>landingPage/images/logo.png" type="image/svg" />

  <!--====== Bootstrap css ======-->
  <link rel="stylesheet" href="<?= base_url('assets/'); ?>landingPage/css/bootstrap.min.css" />

  <!--====== Line Icons css ======-->
  <link rel="stylesheet" href="<?= base_url('assets/'); ?>landingPage/css/lineicons.css" />

  <!--====== Tiny Slider css ======-->
  <link rel="stylesheet" href="<?= base_url('assets/'); ?>landingPage/css/tiny-slider.css" />

  <!--====== gLightBox css ======-->
  <link rel="stylesheet" href="<?= base_url('assets/'); ?>landingPage/css/glightbox.min.css" />

  <link rel="stylesheet" href="<?= base_url('assets/'); ?>landingPage/style.css" />

</head>
<style>
  .btn-login {
    font-weight: bold;
    font-size: 14px;
    color: white;
    border: 1px solid white;
  }

  .btn-login:hover {
    background-color: white;
    color: #1c396b;
  }

  .about-five-content .about-five-tab nav button.active {
    background-color: #1c396b;
    color: var(--white);
  }
</style>

<body>

  <!--====== NAVBAR NINE PART START ======-->

  <section class="navbar-area navbar-nine" style="background-color:#1c396b">
    <div class="container">
      <div class="row">
        <div class="col-lg-12">
          <nav class="navbar navbar-expand-lg">
            <a class="navbar-brand" href="<?= base_url(''); ?>">
              <img src="<?= base_url('assets/'); ?>landingPage/images/logo.png" alt="Logo" width="90px" />
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNine" aria-controls="navbarNine" aria-expanded="false" aria-label="Toggle navigation">
              <span class="toggler-icon"></span>
              <span class="toggler-icon"></span>
              <span class="toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse sub-menu-bar" id="navbarNine">
              <ul class="navbar-nav me-auto">
                <li class="nav-item">
                  <a class="page-scroll" href="#profil">Profil Desa</a>
                </li>

                <li class="nav-item">
                  <a class="page-scroll" href="#data">Data Penduduk</a>
                </li>
                <li class="nav-item">
                  <a class="page-scroll" href="#visimisi">Visi Misi</a>
                </li>
              </ul>
            </div>

          </nav>
          <!-- navbar -->
        </div>
      </div>
      <!-- row -->
    </div>
    <!-- container -->
  </section>

  <!--====== NAVBAR NINE PART ENDS ======-->

  <!--====== SIDEBAR PART START ======-->

  <div class="overlay-left"></div>

  <section id="hero-area" class="header-area header-eight" style="background-color:#1c396b">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-6 col-md-12 col-12">
          <div class="header-content">
            <h1 style="font-size: 60px;">Sistem Penduduk Desa Majasari</h1>
            <div class="button">
              <a href="<?= base_url('form'); ?>" class="btn primary-btn">Daftar Data Penduduk</a>
            </div>
          </div>
        </div>
        <div class="col-lg-6 col-md-12 col-12">
          <div class="header-image">
            <img src="<?= base_url('assets/'); ?>landingPage/images/header/hero-image.jpg" alt="#" />
          </div>
        </div>
      </div>
    </div>
  </section>
  <section id="data" class="pricing-area pricing-fourteen py-0" style="background: #1c396b;">
    <!--======  Start Section Title Five ======-->
    <div class="container px-5 mx-0" style="background:white;padding-top:80px;border-radius:100px 100px 0px 0px;max-width:inherit;">
      <div class="row" style="text-align: center;">
        <div class="col-12">
          <div class="content">
            <h2 class="fw-bold">Data Penduduk</h2>
            <p>
              Desa Majasari, Kecamatan Bukateja, Kabupaten Purbalingga, Jawa Tengah, Indonesia
            </p>
          </div>
        </div>
      </div>
    </div>

    <div class="container mx-0 pt-0 px-5" style="background:white;padding-top:100px;max-width:max-content;">
      <div class="row">
        <div class="col-lg-4 col-md-6 col-12">
          <div class="pricing-style-fourteen">
            <img src="<?= base_url('assets/'); ?>landingPage/images/documents.png" alt="Logo" width="90px" class="mb-5" />

            <div class="table-head">


              <h6 class="title" style="border:2px solid #FFC100; color:#FFC100">Sedang di Verifikasi</h4><br>
                <p>Jumlah data keluarga yang sedang di review.</p>

                <div class="price">
                  <h2 class="amount">
                    <?= $jml_keluarga_mv ?>
                  </h2>
                </div>
            </div>
          </div>
        </div>
        <div class="col-lg-4 col-md-6 col-12">
          <div class="pricing-style-fourteen">
            <img src="<?= base_url('assets/'); ?>landingPage/images/verified.png" alt="Logo" width="90px" class="mb-5" />

            <div class="table-head">
              <h6 class="title" style="border:2px solid #57B657;color:#57B657">Sudah Terverivikasi</h4><br>
                <p>Jumlah data keluarga yang sudah di review dan di verifikasi.</p>


                <div class="price">
                  <h2 class="amount">
                    <?= $jml_keluarga_disetujui ?>

                  </h2>
                </div>
            </div>
          </div>
        </div>
        <div class="col-lg-4 col-md-6 col-12">
          <div class="pricing-style-fourteen">
            <img src="<?= base_url('assets/'); ?>landingPage/images/total.png" alt="Logo" width="90px" class="mb-5" />

            <div class="table-head">
              <h6 class="title" style="border:2px solid #4B49AC;">Data Keseluruhan</h4>
                <p>Jumlah data penduduk keseluruhan yang belum di verifikasi dan sudah diverifikasi.</p>
                <div class="price">
                  <h2 class="amount">
                    <?= $jml_data_penduduk ?>
                  </h2>
                </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <section id="profil" class="about-area about-five">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-6 col-12" style="align-self: flex-start;">
          <div class="about-image-five">
            <img src="<?= base_url('assets/'); ?>landingPage/images/desamajasari.png" alt="about" />
          </div>
        </div>
        <div class="col-lg-6 col-12" style="align-self: flex-start;">
          <div class="about-five-content">
            <h2 class="main-title fw-bold mt-0">Profil Desa Majasari</h2>
            <div class="about-five-tab mt-3">
              <nav>
                <div class="nav nav-tabs" id="nav-tab" role="tablist">

                  <button class="nav-link active" id="nav-vision-tab" data-bs-toggle="tab" data-bs-target="#nav-vision" type="button" role="tab" aria-controls="nav-vision" aria-selected="true">Sejarah</button>

                  <button class="nav-link " id="nav-who-tab" data-bs-toggle="tab" data-bs-target="#nav-who" type="button" role="tab" aria-controls="nav-who" aria-selected="false">Wilayah</button>

                  <button class="nav-link" id="nav-history-tab" data-bs-toggle="tab" data-bs-target="#nav-history" type="button" role="tab" aria-controls="nav-history" aria-selected="false">Batas administratif</button>
                </div>
              </nav>
              <div class="tab-content" id="nav-tabContent">
                <div class="tab-pane fade show active" id="nav-vision" role="tabpanel" aria-labelledby="nav-vision-tab">
                  <p>Desa Majasari Berasal dari kata maja yang berarti buah dan sari atau inti
                    Menurut cerita pada zaman dahulu tentara kerajaan Majapahit singgah di suatu tempat,
                    dan di tempat tersebut terdapat banyak pohon maja yang sedang berbuah.<br><br>
                    Pada umumnya buah maja rasanya pahit namun entah karna apa pada saat tentara kerajaan mencicipi buah tersebut mengandung rasa enak,
                    maka sejak saat itu tempat tersebut diberi nama Majasari yang mengandung arti buah maja yang mempunyai rasa enak atau sari.</p>
                </div>

                <div class="tab-pane fade" id="nav-who" role="tabpanel" aria-labelledby="nav-who-tab">
                  <p>Desa Majasari Kecamatan Bukateja memiliki luas 206 Ha atau
                    sekitar 0.36 % dari luas wilayah Kabupaten Purbalingga,
                    yang secara administratif terbagi dalam 5 dusun, 5 RW dan 18 RT.
                    <br><br>
                    Dilihat dari pemanfaatan lahan, sebagian besar berupa tanah pemukiman seluas 56.57 Ha,
                    sawah 132 Ha, sedang sisanya terdiri dari perkebunan, kebun campur, tegalan, lahan usaha perikanan dan lain-lain seluas 14.43 Ha.
                  </p>
                </div>

                <div class="tab-pane fade" id="nav-history" role="tabpanel" aria-labelledby="nav-history-tab">
                  <p> Desa Majasari termasuk dalam wilayah Kecamatan Bukateja Kabupaten Purbalingga bagian barat,
                    yang memiliki batas-batas administratif sebagai berikut : <br>
                    Sebela utara : Desa Bukateja, Kec. Bukateja<br>
                    Sebela Timur : Desa Karang Jati, Kec. Bukateja<br>
                    Sebelah Selatan : Desa Kembangan, Kec. Bukateja<br>
                    Sebelah Barat : Desa Bajong, Kec. Bukateja</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- container -->
  </section>
  <section id="visimisi" class="call-action" style="background: #1c396b !important;">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-6 col-12">
          <div class="inner-content">
            <h2>Visi</h2>
            <p style="text-align: justify;">
              Untuk memberikan arah dan cita-cita kedepan yang akan dicapai dalam pelaksanaan pembangunan diperlukan
              visi yang jelas dan terukur sehingga cita-cita dan harapan yang diinginkan dapat tercapai.
              Adapun Visi Desa Satra adalah “Mewujudkan Kehidupan Masyarakat Desa Satra yang berbudaya, damai, sehat, sejahtera, adil, merata
              dengan mensinergikan pembangunan Desa Dinas dan Desa Adat berlandaskan Tri Hita Karana”.
            </p>

          </div>
        </div>
        <div class="col-lg-6 col-12">
          <div class="inner-content">
            <h2>Misi</h2>
            <ol style="text-align: justify;">
              <li>
                <p>1. Penyediaan Sarana Prasarana Pemerintahan Desa</p>
              </li>
              <li>
                <p>2. Mewujudkan Pengelolaan Administrasi Kependudukan, Pencatatan Sipil, Statistik dan Kearsipan </p>
              </li>
              <li>
                <p>3. Mewujudkan Penyelenggaraan Tata Praja Pemerintahan, Perencanaan, Keuangan dan Pelaporan </p>
              </li>
              <li>
                <p>4. Mewujudkan Pelayanan Kesehatan kepada Masyarakat dengan baik</p>
              </li>
              <li>
                <p>5. Mewujudkan Pemeliharaan Jalan Desa yang baik</p>
              </li>
              <li>
                <p>6. Mewujudkan Pemeliharaan Jalan Lingkungan Pemukiman/Gang </p>
              </li>
              <li>
                <p>7. Mewujudkan Pemeliharaan Jalan Usaha Tani</p>
              </li>
              <li>
                <p>8. Mewujudkan Pembangunan Gapura Desa yang baik</p>
              </li>
              <li>
                <p>9. Mewujudkan Pembangunan Rumah Tidak Layak Huni GAKIN</p>
              </li>

            </ol>
          </div>
        </div>
      </div>
    </div>
  </section>
  <a href="#" class="scroll-top btn-hover">
    <i class="lni lni-chevron-up"></i>
  </a>

  <script src="<?= base_url('assets/') ?>landingPage/js/bootstrap.bundle.min.js"></script>
  <script src="<?= base_url('assets/') ?>landingPage/js/glightbox.min.js"></script>
  <script src="<?= base_url('assets/') ?>landingPage/js/main.js"></script>
  <script src="<?= base_url('assets/') ?>landingPage/js/tiny-slider.js"></script>
  <script>
    //===== close navbar-collapse when a  clicked
    let navbarTogglerNine = document.querySelector(
      ".navbar-nine .navbar-toggler"
    );
    navbarTogglerNine.addEventListener("click", function() {
      navbarTogglerNine.classList.toggle("active");
    });

    // ==== left sidebar toggle
    let sidebarLeft = document.querySelector(".sidebar-left");
    let overlayLeft = document.querySelector(".overlay-left");
    let sidebarClose = document.querySelector(".sidebar-close .close");

    overlayLeft.addEventListener("click", function() {
      sidebarLeft.classList.toggle("open");
      overlayLeft.classList.toggle("open");
    });
    sidebarClose.addEventListener("click", function() {
      sidebarLeft.classList.remove("open");
      overlayLeft.classList.remove("open");
    });

    // ===== navbar nine sideMenu
    let sideMenuLeftNine = document.querySelector(".navbar-nine .menu-bar");

    sideMenuLeftNine.addEventListener("click", function() {
      sidebarLeft.classList.add("open");
      overlayLeft.classList.add("open");
    });
  </script>

</body>

</html>