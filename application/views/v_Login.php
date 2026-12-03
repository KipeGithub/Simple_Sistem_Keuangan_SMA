<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Masuk Sistem Informasi Keuangan | SMK DUMMY KIPE</title>
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  <link rel="stylesheet" href="<?= base_url('assets/') ?>bower_components/bootstrap/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="<?= base_url('assets/') ?>bower_components/font-awesome/css/font-awesome.min.css">
  <link rel="stylesheet" href="<?= base_url('assets/') ?>dist/css/AdminLTE.min.css">
  <link rel="shortcut icon" type="image/png" href="<?= base_url('assets/dist/img/tut_wuri_handayani.png') ?>">
  <style>
    body {
      background: linear-gradient(135deg, #0F294A 0%, #1e3a5f 50%, #0D6E52 100%);
      font-family: 'Source Sans Pro', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0;
      padding: 30px 15px;
    }
    .login-container { width: 100%; max-width: 460px; margin: auto; }
    .login-card {
      background: #ffffff;
      padding: 32px 28px;
      border-radius: 14px;
      box-shadow: 0 20px 40px rgba(0,0,0,0.3);
      border-top: 5px solid #0F294A;
    }
    .school-header { text-align: center; margin-bottom: 24px; }
    .school-header img { width: 68px; height: auto; margin-bottom: 12px; filter: drop-shadow(0 4px 6px rgba(0,0,0,0.15)); }
    .school-title { font-size: 19px; font-weight: 700; color: #0F294A; margin: 0 0 4px 0; letter-spacing: -0.3px; }
    .school-subtitle { font-size: 12.5px; color: #64748b; margin: 0; line-height: 1.4; }
    .form-control-custom { border-radius: 8px; height: 42px; border: 1px solid #cbd5e1; box-shadow: none; font-size: 13.5px; }
    .form-control-custom:focus { border-color: #0F294A; box-shadow: 0 0 0 2px rgba(15,41,74,0.15); }
    .btn-submit { background: #0F294A; color: #ffffff; border: none; padding: 11px; font-weight: 600; border-radius: 8px; font-size: 14px; transition: background 0.2s; }
    .btn-submit:hover { background: #1a3d68; color: #ffffff; }
    .demo-box { margin-top: 22px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 14px; font-size: 11.5px; color: #475569; }
    .demo-box strong { color: #0F294A; }
    .demo-btn { display: inline-block; padding: 4px 9px; margin: 3px 2px; background: #e2e8f0; border-radius: 5px; cursor: pointer; font-size: 11px; color: #1e293b; font-weight: 600; transition: all 0.15s; }
    .demo-btn:hover { background: #0F294A; color: #ffffff; }
  </style>
</head>
<body>
<div class="login-container">
  <div class="login-card">
    <div class="school-header">
      <img src="<?= base_url('assets/dist/img/tut_wuri_handayani.png') ?>" alt="Logo Tut Wuri Handayani">
      <h1 class="school-title">SMK DUMMY KIPE</h1>
      <p class="school-subtitle">Sistem Informasi Keuangan &amp; Pembukuan Akuntansi Sekolah</p>
    </div>

    <?= $this->session->flashdata('message'); ?>

    <form action="<?= base_url('Auth') ?>" method="post">
      <div class="form-group has-feedback">
        <label style="font-size: 12.5px; font-weight: 600; color: #334155;">Alamat Email</label>
        <input type="email" class="form-control form-control-custom" autocomplete="off" value="<?= set_value('email') ?>" name="email" id="email" placeholder="nama@sekolah.sch.id" required>
        <span class="glyphicon glyphicon-envelope form-control-feedback" style="top: 25px;"></span>
        <?= form_error('email', '<small class="text-danger">', '</small>'); ?>
      </div>
      <div class="form-group has-feedback">
        <div style="display: flex; justify-content: space-between; align-items: center;">
          <label style="font-size: 12.5px; font-weight: 600; color: #334155;">Kata Sandi</label>
          <a href="<?= base_url('Auth/lupa_password') ?>" style="font-size: 11.5px; color: #0D6E52; font-weight: 600;">Lupa Sandi?</a>
        </div>
        <input type="password" name="password" id="password" class="form-control form-control-custom" placeholder="Masukkan kata sandi" required>
        <span class="glyphicon glyphicon-lock form-control-feedback" style="top: 25px;"></span>
        <?= form_error('password', '<small class="text-danger">', '</small>'); ?>
      </div>

      <button type="submit" class="btn btn-submit btn-block">
        <i class="fa fa-sign-in"></i> Masuk ke Sistem
      </button>
    </form>

    <div style="margin-top: 16px; text-align: center; font-size: 13px; color: #64748b;">
      Belum memiliki akun Wali Murid? <br>
      <a href="<?= base_url('Auth/registrasi') ?>" style="color: #0F294A; font-weight: 700;">Daftar Akun Baru Siswa / Wali</a>
    </div>

    <div class="demo-box">
      <strong><i class="fa fa-key"></i> Akun Demo Cepat (Password: <code>password</code>):</strong><br>
      <div style="margin-top: 6px;">
        <span class="demo-btn" onclick="fillLogin('admin@smkn1akuntansi.sch.id', 'password')">Admin TU</span>
        <span class="demo-btn" onclick="fillLogin('bendahara@smkn1akuntansi.sch.id', 'password')">Bendahara</span>
        <span class="demo-btn" onclick="fillLogin('kepsek@smkn1akuntansi.sch.id', 'password')">Kepala Sekolah</span>
        <span class="demo-btn" onclick="fillLogin('wali.rizky@gmail.com', 'password')">Wali Murid A (Rizky)</span>
        <span class="demo-btn" onclick="fillLogin('wali.aulia@gmail.com', 'password')">Wali Murid B (Aulia)</span>
      </div>
    </div>
  </div>
</div>

<script src="<?= base_url('assets/') ?>bower_components/jquery/dist/jquery.min.js"></script>
<script src="<?= base_url('assets/') ?>bower_components/bootstrap/dist/js/bootstrap.min.js"></script>
<script>
  function fillLogin(email, pass) {
    $('#email').val(email);
    $('#password').val(pass);
  }
</script>
</body>
</html>
