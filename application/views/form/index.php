   <div class="container" <?= $form ?>>
      <div class="row d-flex">
        <header>Formulir Pendataan</header>
      </div>
      <form id="regForm" method="post" action="<?= base_url('Form/add_data'); ?>">
        <!-- <input id='hiddenValue' type='hidden' value='0'> -->
        <div id='MYDIV'>
          <div class="tab">
            <div class="fields">
              <div class="input-field">
                <label>Nomor Kartu Keluarga</label>
                <input id="no_kk" name="no_kk" type="number" placeholder="Masukan nomor KK anda" disabled value="<?= $user['no_kk'] ?>" style="background-color: #c7c9c9">
              </div>

              <div class="input-field">
                <label>Nama Kepala Keluarga</label>
                <input id="nama_kk" name="nama_kk" type="text" placeholder="Masukkan nama kepala keluarga anda" required value="<?= set_value('nama_kk') ?>">
                <?= form_error('nama_kk', '<div class="validation">', '</div>'); ?>

              </div>

              <div class="input-field">
                <label>Alamat</label>
                <input id="alamat" name="alamat" type="text" placeholder="Masukkan alamat anda" required value="<?= set_value('alamat') ?>">
                <?= form_error('alamat', '<div class="validation">', '</div>'); ?>

              </div>

              <div class="input-field">
                <label>RT</label>
                <input id="rt" name="rt" type="number" placeholder="Masukkan RT anda" required value="<?= set_value('rt') ?>">
                <?= form_error('rt', '<div class="validation">', '</div>'); ?>

              </div>

              <div class="input-field">
                <label>RW</label>
                <input id="rw" name="rw" type="number" placeholder="Masukkan RW anda" required value="<?= set_value('rw') ?>">
                <?= form_error('rw', '<div class="validation">', '</div>'); ?>

              </div>

              <div class="input-field">
                <label>Desa/Kelurahan</label>
                <input id="desa" name="desa" type="text" placeholder="Masukkan nama desa anda" required value="<?= set_value('desa') ?>">
                <?= form_error('desa', '<div class="validation">', '</div>'); ?>

              </div>
              <div class="input-field">
                <label>Kecamatan</label>
                <input id="kec" name="kec" type="text" placeholder="Masukkan nama kecamatan anda" required value="<?= set_value('kec') ?>">
                <?= form_error('kec', '<div class="validation">', '</div>'); ?>

              </div>
              <div class="input-field">
                <label>Kabupaten/Kota</label>
                <input id="kab" name="kab" type="text" placeholder="Masukkan nama kabupaten/kota anda" required value="<?= set_value('kab') ?>">
                <?= form_error('kab', '<div class="validation">', '</div>'); ?>

              </div>
              <div class="input-field">
                <label>Kode Pos</label>
                <input id="kode_pos" name="kode_pos" type="number" placeholder="Masukkan nomer kode pos anda" required value="<?= set_value('kode_pos') ?>">
                <?= form_error('kode_pos', '<div class="validation">', '</div>'); ?>

              </div>
              <div class="input-field">
                <label>Provinsi</label>
                <input id="provinsi" name="provinsi" type="text" placeholder="Masukkan nama provinsi anda" required value="<?= set_value('provinsi') ?>">
                <?= form_error('provinsi', '<div class="validation">', '</div>'); ?>

              </div>
              <div class="input-field">
                <label>File Foto KK</label>
                <input id="foto_kk" name="foto_kk" style="padding-top: 10px;" type="file" placeholder="Masukkan foto kk anda" value="<?= set_value('foto_kk') ?>">
                <?= form_error('foto_kk', '<div class="validation">', '</div>'); ?>

              </div>
              <div class="input-field">
                <label>Jumlah Anggota Keluarga</label>
                <div style="display: flex;">
                  <button style="width: 20px;margin-inline:10px" type="button" onclick='RemoveHtmlElement()'>-</button>
                  <input name="jml_keluarga" style="width: 60px;" id='hiddenValue' value='1' disabled>
                  <button style="width: 20px;margin-inline:10px" type="button" onclick='AddHtmlElement()'>+</button>


                </div>

              </div>

            </div>
          </div>

          <div class="tab">
            <div class="fields">
              <div class="input-field">
                <label>NIK</label>
                <input id="nik" name="nik[0]" type="number" placeholder="Masukkan NIK anda" required value="<?= set_value('nik[0]') ?>">
                <?= form_error('nik[]', '<div class="validation">', '</div>'); ?>
              </div>
              <div class="input-field">
                <label>Nama Lengkap</label>
                <input id="nama" name="nama[0]" type="text" placeholder="Masukkan nama lengkap anda" required value="<?= set_value('nik[0]') ?>">
              </div>

              <div class="input-field">
                <label>Jenis Kelamin</label>
                <select id="jk" name="jk[0]" required>
                  <option selected="">Pilih jenis kelamin</option>
                  <option value="laki-laki">Laki-laki</option>
                  <option value="perempuan">Perempuan</option>
                </select>
              </div>

              <div class="input-field">
                <label>Tempat Lahir</label>
                <input id="tmpt_lahir" name="tmpt_lahir[0]" type="text" placeholder="Masukkan tempat lahir anda" required value="<?= set_value('tmpt_lahir[0]') ?>">
              </div>

              <div class="input-field">
                <label>Tanggal Lahir</label>
                <input id="tgl_lahir" name="tgl_lahir[0]" type="date" required value="<?= set_value('tgl_lahir[0]') ?>">
              </div>

              <div class="input-field">
                <label>Agama</label>
                <input id="agama" name="agama[0]" type="text" placeholder="Masukkan agama anda" required value="<?= set_value('agama[0]') ?>">
              </div>
              <div class="input-field">
                <label>Pendidikan</label>
                <input id="pendidikan" name="pendidikan[0]" type="text" placeholder="Masukkan pendidikan anda" required value="<?= set_value('pendidikan[0]') ?>">
              </div>
              <div class="input-field">
                <label>Jenis Pekerjaan</label>
                <input id="pekerjaan" name="pekerjaan[0]" type="text" placeholder="Masukkan jenis pekerjaan anda" required value="<?= set_value('pekerjaan[0]') ?>">
              </div>
              <div class="input-field">
                <label>Status Perkawinan</label>
                <input id="sts_kawin" name="sts_kawin[0]" type="text" placeholder="Masukkan status perkawinan anda" required value="<?= set_value('sts_kawin[0]') ?>">
              </div>
              <div class="input-field">
                <label>Status Hubungan</label>
                <input id="sts_hub" name="sts_hub[0]" type="text" placeholder="Masukkan status hubungan anda" required value="<?= set_value('sts_hub[0]') ?>">
              </div>
              <div class="input-field">
                <label>Kewarganegaraan</label>
                <input id="kewarganegaraan" name="kewarganegaraan[0]" type="text" placeholder="Masukkan kewarganegaraan anda" required value="<?= set_value('kewarganegaraan[0]') ?>">
              </div>
              <div class="input-field">
                <label>Nama Ayah</label>
                <input id="nama_ayah" name="nama_ayah[0]" type="text" placeholder="Masukkan nama ayah anda" required value="<?= set_value('nama_ayah[0]') ?>">
              </div>
              <div class="input-field">
                <label>Nama Ibu</label>
                <input id="nama_ibu" name="nama_ibu[0]" type="text" placeholder="Masukkan nama ibu anda" required value="<?= set_value('nama_ibu[0]') ?>">
              </div>
            </div>
          </div>
        </div>
        <div style="overflow:auto;position:absolute;bottom:0;">
          <div style="float:right;width:300px;display:flex">
            <button style="margin-inline:2px" type="button" id="prevBtn" onclick="nextPrev(-1)">Previous</button>
            <button style="margin-inline:3px" type="button" id="nextBtn" onclick="nextPrev(1)">Next</button>
          </div>
        </div>
      </form>
    </div>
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