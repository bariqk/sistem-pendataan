    <div class="container" style="height: 350px;">

      <div class="row d-flex">
        <header>Profil User</header>

      </div>

      <form method="post" action="<?= base_url('Form/update_data'); ?>" style="min-height: 200px!important;">
        <div class="fields">
          <div class="input-field">
            <label>Nama</label>
            <input id="nama" name="nama" type="text" value="<?= $user['nama_user'] ?>" >
          </div>
          <div class="input-field">
            <label>Nomor Kartu Keluarga</label>
            <input id="no_kk" name="no_kk" type="text" value="<?= $user['no_kk'] ?>" >
          </div>
          <div class="input-field">
            <label>Nomor Hp</label>
            <input id="no_hp" name="no_hp" type="text" value="<?= $user['no_hp'] ?>" >
          </div>

        </div>
        <div class="fields">
          <div class="input-field">
            <label>Username</label>
            <input id="username" name="username" type="text" value="<?= $user['username'] ?>" >
          </div>
          <div class="input-field">
            <label>Password</label>
            <input id="pass" name="pass" type="text" value="<?= $user['pass_user'] ?>" >
          </div>
          <div class="input-field">
          <button id="btn-ubah" class="btn-ubah" type="submit">Ubah Data</button>
          </div>

        </div>
      </form>
    </div>
  </div>
  <script src="<?= base_url('assets/') ?>form/script.js"></script>

<script>

</script>
</body>

</html>