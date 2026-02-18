<div class="content-wrapper">
    <div class="row">
        <div class="col-md-12 grid-margin">
            <div class="row">
                <div class="col-12 col-xl-8 mb-4 mb-xl-0">
                    <h3 class="font-weight-bold">Detail Data Penduduk</h3>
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
    <div class="row">
        <div class="col-lg-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-borderless">
                            <tbody>
                                <tr>
                                    <td class="col-3">Nomor Kartu Keluarga (KK)</td>
                                    <td class="col-1 text-center">:</td>
                                    <td class="font-weight-bold "><?= $keluarga['no_kk'] ?></td>
                                </tr>
                                <tr>
                                    <td class="col-3">Nama Kepala Keluarga</td>
                                    <td class="col-1 text-center">:</td>
                                    <td class="font-weight-bold "><?= $keluarga['nama_kk'] ?></td>
                                </tr>
                                <tr>
                                    <td class="col-3">Alamat</td>
                                    <td class="col-1 text-center">:</td>
                                    <td class="font-weight-bold "><?= $keluarga['alamat'] ?></td>
                                </tr>
                                <tr>
                                    <td class="col-3">RT/RW</td>
                                    <td class="col-1 text-center">:</td>
                                    <td class="font-weight-bold "><?= $keluarga['rt'] ?>/<?= $keluarga['rw'] ?></td>
                                </tr>
                                <tr>
                                    <td class="col-3">Desa</td>
                                    <td class="col-1 text-center">:</td>
                                    <td class="font-weight-bold "><?= $keluarga['desa'] ?></td>
                                </tr>
                                <tr>
                                    <td class="col-3">Kecamatan</td>
                                    <td class="col-1 text-center">:</td>
                                    <td class="font-weight-bold "><?= $keluarga['kecamatan'] ?></td>
                                </tr>
                                <tr>
                                    <td class="col-3">Kabupaten</td>
                                    <td class="col-1 text-center">:</td>
                                    <td class="font-weight-bold "><?= $keluarga['kabupaten'] ?></td>
                                </tr>
                                <tr>
                                    <td class="col-3">Kode Pos</td>
                                    <td class="col-1 text-center">:</td>
                                    <td class="font-weight-bold "><?= $keluarga['kodepos'] ?></td>
                                </tr>
                                <tr>
                                    <td class="col-3">Provinsi</td>
                                    <td class="col-1 text-center">:</td>
                                    <td class="font-weight-bold "><?= $keluarga['provinsi'] ?></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php $i = 1; ?>
    <?php 
    $kk=$keluarga['no_kk'];
    $penduduk = $this->db->query("SELECT * FROM penduduk data_penduduk JOIN keluarga data_keluarga ON data_penduduk.no_kk=data_keluarga.no_kk WHERE data_penduduk.no_kk=$kk")->result_array();
    foreach ($penduduk as $k) : ?>
        <div class="row">
            <div class="col-lg-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Data Anggota Keluarga <?= $i; ?></h4>
                        <div class="table-responsive">
                            <table class="table table-striped table-borderless">
                                <tbody>
                                    <tr>
                                        <td class="col-3">Nomor Induk Keluarga (NIK)</td>
                                        <td class="col-1 text-center">:</td>
                                        <td class="font-weight-bold "><?= $k['nik'] ?></td>
                                    </tr>
                                    <tr>
                                        <td class="col-3">Nama Lengkap</td>
                                        <td class="col-1 text-center">:</td>
                                        <td class="font-weight-bold "><?= $k['nama_lengkap'] ?></td>
                                    </tr>
                                    <tr>
                                        <td class="col-3">Jenis Kelamin</td>
                                        <td class="col-1 text-center">:</td>
                                        <td class="font-weight-bold "><?= $k['jenis_kelamin'] ?></td>
                                    </tr>
                                    <tr>
                                        <td class="col-3">Tempat, Tanggal Lahir</td>
                                        <td class="col-1 text-center">:</td>
                                        <td class="font-weight-bold "><?= $k['tempat_lahir'] ?>, <?= $k['tanggal_lahir'] ?></td>
                                    </tr>
                                    <tr>
                                        <td class="col-3">Agama</td>
                                        <td class="col-1 text-center">:</td>
                                        <td class="font-weight-bold "><?= $k['agama'] ?></td>
                                    </tr>
                                    <tr>
                                        <td class="col-3">Pendidikan</td>
                                        <td class="col-1 text-center">:</td>
                                        <td class="font-weight-bold "><?= $k['pendidikan'] ?></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php $i++; ?>
    <?php endforeach; ?>
    <div class="row">
        <div class="col-lg-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <?php if ($keluarga['status'] == 'Menunggu Verifikasi') : ?>
                        <div class="text-center">
                            <a href="<?= base_url('datapenduduk/data_ditolak/') . $keluarga['id_keluarga'] ?>" type="button" class="btn btn-danger btn-sm mt-3 ">Ditolak</a>
                            <a href="<?= base_url('datapenduduk/data_disetujui/') . $keluarga['id_keluarga'] ?>" type="button" class="btn btn-success btn-sm mt-3">Disetujui</a>
                        </div>
                    <?php endif; ?>
                    <?php if ($keluarga['status'] == 'Disetujui') : ?>
                        <div class="text-center mt-4 bg-success">
                            <p class="text-white font-weight-bold">Data telah disetujui</p>
                        </div>
                    <?php endif; ?>
                    <?php if ($keluarga['status'] == 'Ditolak') : ?>
                        <div class="text-center mt-4 bg-danger">
                            <p class="text-white font-weight-bold">Data ditolak</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>