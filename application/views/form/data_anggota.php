<div class="container" <?= $card_status ?>>
      <div class="card">
        <div class="card-body">
          <h3 class="card-title">Status</h3>
          <div class="div_status">
            <h4 class="status">Saat ini data yang anda ajukan <?= $status = $keluarga['status']; ?></h4>
          </div>

        </div>
      </div>
      <form method="post" action="<?= base_url('Form/update_data'); ?>">
        <!-- <input id='hiddenValue' type='hidden' value='0'> -->
        <div class="fields">
          <div class="input-field">
            <label>Nomor Kartu Keluarga</label>
            <input id="no_kk" name="no_kk" type="number" placeholder="Masukan nomor KK anda" disabled value="<?= $user['no_kk'] ?>" style="background-color: #c7c9c9">
          </div>

          <div class="input-field">
            <label>Nama Kepala Keluarga</label>
            <input id="nama_kk" name="nama_kk" type="text" placeholder="Masukkan nama kepala keluarga anda" required value="<?= $keluarga['nama_kk'] ?>">
            <?= form_error('nama_kk', '<div class="validation">', '</div>'); ?>

          </div>

          <div class="input-field">
            <label>Alamat</label>
            <input id="alamat" name="alamat" type="text" placeholder="Masukkan alamat anda" required value="<?= $keluarga['alamat'] ?>">
            <?= form_error('alamat', '<div class="validation">', '</div>'); ?>

          </div>

          <div class="input-field">
            <label>RT</label>
            <input id="rt" name="rt" type="number" placeholder="Masukkan RT anda" required value="<?= $keluarga['rt'] ?>">
            <?= form_error('rt', '<div class="validation">', '</div>'); ?>

          </div>

          <div class="input-field">
            <label>RW</label>
            <input id="rw" name="rw" type="number" placeholder="Masukkan RW anda" required value="<?= $keluarga['rw'] ?>">
            <?= form_error('rw', '<div class="validation">', '</div>'); ?>

          </div>

          <div class="input-field">
            <label>Desa/Kelurahan</label>
            <input id="desa" name="desa" type="text" placeholder="Masukkan nama desa anda" required value="<?= $keluarga['desa'] ?>">
            <?= form_error('desa', '<div class="validation">', '</div>'); ?>

          </div>
          <div class="input-field">
            <label>Kecamatan</label>
            <input id="kec" name="kec" type="text" placeholder="Masukkan nama kecamatan anda" required value="<?= $keluarga['kecamatan'] ?>">
            <?= form_error('kec', '<div class="validation">', '</div>'); ?>

          </div>
          <div class="input-field">
            <label>Kabupaten/Kota</label>
            <input id="kab" name="kab" type="text" placeholder="Masukkan nama kabupaten/kota anda" required value="<?= $keluarga['kabupaten'] ?>">
            <?= form_error('kab', '<div class="validation">', '</div>'); ?>

          </div>
          <div class="input-field">
            <label>Kode Pos</label>
            <input id="kode_pos" name="kode_pos" type="number" placeholder="Masukkan nomer kode pos anda" required value="<?= $keluarga['kodepos'] ?>">
            <?= form_error('kode_pos', '<div class="validation">', '</div>'); ?>

          </div>
          <div class="input-field">
            <label>Provinsi</label>
            <input id="provinsi" name="provinsi" type="text" placeholder="Masukkan nama provinsi anda" required value="<?= $keluarga['provinsi'] ?>">
            <?= form_error('provinsi', '<div class="validation">', '</div>'); ?>

          </div>
          <div class="input-field">
            <label>File Foto KK</label>
            <input id="foto_kk" name="foto_kk" style="padding-top: 10px;" type="file" placeholder="Masukkan foto kk anda" value="<?= $keluarga['file_kk'] ?>">
            <?= form_error('foto_kk', '<div class="validation">', '</div>'); ?>

          </div>
          <div class="input-field">
            <label>Jumlah Anggota Keluarga</label>
            <div style="display: flex;">
              <input name="jml_keluarga" style="width: 60px;background-color: #c7c9c9;" id='jml_anggota' value="<?= $jml_anggota ?>" disabled>
            </div>

          </div>

        </div>
      </form>
    </div>
  