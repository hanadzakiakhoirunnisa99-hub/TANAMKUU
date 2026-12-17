<?php
session_start();
error_reporting(0);

$pesanError = '';
$tnama = '';
$tuser = '';

if (isset($_POST['cdaftar'])) {

  $tnama  = trim($_POST['tnama']);
  $tuser  = trim($_POST['tuser']);
  $tpass  = $_POST['tpass'];
  $tpass2 = $_POST['tpass2'];

  require_once 'config.php';
  $db = new Database();

  if ($tnama === '' || $tuser === '') {
    $pesanError = "Nama dan username wajib diisi.";

  } elseif (!preg_match('/^[a-zA-Z0-9_]{4,20}$/', $tuser)) {
    $pesanError = "Username 4-20 karakter, hanya huruf, angka, dan underscore (_).";

  } elseif (strlen($tpass) < 6) {
    $pesanError = "Password minimal 6 karakter.";

  } elseif ($tpass !== $tpass2) {
    $pesanError = "Konfirmasi password tidak sama.";

  } elseif ($db->countWhere("users", ['username' => $tuser]) > 0) {
    $pesanError = "Username sudah dipakai, silakan pilih yang lain.";

  } else {

    // Role selalu 'user', pendaftar tidak bisa memilih role sendiri
    $hasil = $db->insert("users", [
      'nama'     => $tnama,
      'username' => $tuser,
      'password' => md5($tpass),
      'role'     => 'user'
    ]);

    if ($hasil) {
      echo "<script>
        alert('Pendaftaran berhasil! Silakan login.');
        window.location.href = 'login.php';
      </script>";
      exit;
    } else {
      $pesanError = "Pendaftaran gagal, silakan coba lagi.";
    }
  }

}
?>
<!doctype html>
<html lang="id" data-bs-theme="light">
  <!--begin::Head-->
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>TANAMKU | Daftar</title>

    <!--begin::Accessibility Meta Tags-->
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
    <meta name="color-scheme" content="light" />
    <!--end::Accessibility Meta Tags-->

    <!--begin::Fonts-->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.3.0/index.css"
      integrity="sha256-5UwXtC6TaPHCAbVQ59waEAqOssHyhn/twyuLRRWszzo="
      crossorigin="anonymous"
      media="print"
      onload="this.media = 'all'"
    />
    <!--end::Fonts-->

    <!--begin::Third Party Plugin(OverlayScrollbars)-->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.16.0/styles/overlayscrollbars.min.css"
      crossorigin="anonymous"
    />
    <!--end::Third Party Plugin(OverlayScrollbars)-->

    <!--begin::Third Party Plugin(Bootstrap Icons)-->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"
      crossorigin="anonymous"
    />
    <!--end::Third Party Plugin(Bootstrap Icons)-->

    <!--begin::Required Plugin(AdminLTE)-->
    <link rel="stylesheet" href="./assets/css/adminlte.css" />
    <!--end::Required Plugin(AdminLTE)-->

    <!--begin::Warna Daftar TANAMKU-->
    <style>
      :root {
        --krem: #f7ecd9;
        --krem-muda: #fcf7ef;
        --krem-garis: #ead8bf;
        --terakota: #c8553d;
        --terakota-hover: #b24a34;
        --cokelat: #5a3a2a;
      }

      body.login-tanamku {
        min-height: 100vh;
        display: flex;
        flex-direction: column;
        background-color: var(--krem-muda);
        color: var(--cokelat);
      }

      .topbar-login {
        background-color: var(--krem-muda);
        border-bottom: 1px solid var(--krem-garis);
        padding: 0.85rem 1.5rem;
      }

      .topbar-login .brand-link {
        color: var(--cokelat);
        font-weight: 700;
        font-size: 1.1rem;
        letter-spacing: 0.04em;
        text-decoration: none;
      }

      .topbar-login .nav-kembali {
        color: var(--cokelat);
        font-size: 0.9rem;
        text-decoration: none;
      }

      .topbar-login .nav-kembali:hover {
        color: var(--terakota);
      }

      .login-area {
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 24px 16px;
      }

      .login-tanamku .login-box {
        width: 100%;
        max-width: 390px;
      }

      .login-card {
        background-color: #ffffff;
        border: 1px solid var(--krem-garis);
        border-radius: 0.65rem;
        overflow: hidden;
        box-shadow: 0 2px 12px rgba(90, 58, 42, 0.06);
      }

      .login-card .card-header {
        background-color: var(--krem);
        border-bottom: 1px solid var(--krem-garis);
        padding: 1.15rem 1.5rem;
      }

      .login-card .card-header h5 {
        margin: 0;
        font-weight: 700;
        color: var(--cokelat);
        font-size: 1.1rem;
      }

      .login-card .card-header small {
        color: #7c5c4a;
        font-size: 0.85rem;
      }

      .login-card .card-body {
        padding: 1.5rem;
      }

      .login-card .card-footer {
        background-color: var(--krem);
        border-top: 1px solid var(--krem-garis);
        padding: 0.9rem 1.5rem;
        font-size: 0.88rem;
        text-align: center;
      }

      .login-tanamku .form-control {
        border-color: var(--krem-garis);
        color: var(--cokelat);
      }

      .login-tanamku .form-control:focus {
        border-color: var(--terakota);
        box-shadow: 0 0 0 0.2rem rgba(200, 85, 61, 0.16);
      }

      .login-tanamku .form-floating > label {
        color: #8c6d5c;
      }

      .login-tanamku .input-group-text {
        background-color: var(--krem-muda);
        border-color: var(--krem-garis);
        color: var(--cokelat);
      }

      .btn-soft {
        background-color: var(--terakota);
        border-color: var(--terakota);
        color: #fff;
        font-weight: 500;
        padding: 0.55rem 1rem;
      }

      .btn-soft:hover {
        background-color: var(--terakota-hover);
        border-color: var(--terakota-hover);
        color: #fff;
      }

      .tautan-terakota {
        color: var(--terakota);
        text-decoration: none;
        font-weight: 600;
      }

      .tautan-terakota:hover {
        text-decoration: underline;
        color: var(--terakota-hover);
      }
    </style>
    <!--end::Warna Daftar TANAMKU-->
  </head>
  <!--end::Head-->
  <!--begin::Body-->
  <body class="login-tanamku">
    <!-- Topbar tipis -->
    <header class="topbar-login">
      <div class="container d-flex justify-content-between align-items-center">
        <a href="./" class="brand-link">TANAMKU</a>
        <a href="./" class="nav-kembali">
          <i class="bi bi-arrow-left me-1"></i> Beranda
        </a>
      </div>
    </header>

    <!-- Register Box AdminLTE v4 (login-v2) -->
    <main class="login-area">
      <div class="login-box">
        <div class="card login-card">
          <div class="card-header">
            <h5>Daftar Akun</h5>
            <small>Buat akun baru untuk mencatat jadwal tanamanmu</small>
          </div>

          <div class="card-body">
            <?php if ($pesanError !== '') { ?>
              <div class="alert alert-danger py-2">
                <?= htmlspecialchars($pesanError) ?>
              </div>
            <?php } ?>

            <form action="#" method="post">
              <div class="input-group mb-3">
                <div class="form-floating">
                  <input
                    id="daftarNama"
                    type="text"
                    class="form-control"
                    placeholder="Nama Lengkap"
                    name="tnama"
                    value="<?= htmlspecialchars($tnama) ?>"
                    required
                  />
                  <label for="daftarNama">Nama Lengkap</label>
                </div>
                <div class="input-group-text">
                  <span class="bi bi-person"></span>
                </div>
              </div>

              <div class="input-group mb-3">
                <div class="form-floating">
                  <input
                    id="daftarUser"
                    type="text"
                    class="form-control"
                    placeholder="Username"
                    name="tuser"
                    value="<?= htmlspecialchars($tuser) ?>"
                    required
                  />
                  <label for="daftarUser">Username</label>
                </div>
                <div class="input-group-text">
                  <span class="bi bi-people"></span>
                </div>
              </div>

              <div class="input-group mb-3">
                <div class="form-floating">
                  <input
                    id="daftarPass"
                    type="password"
                    class="form-control"
                    placeholder="Password (minimal 6 karakter)"
                    name="tpass"
                    required
                  />
                  <label for="daftarPass">Password (min. 6 karakter)</label>
                </div>
                <div class="input-group-text">
                  <span class="bi bi-lock-fill"></span>
                </div>
              </div>

              <div class="input-group mb-3">
                <div class="form-floating">
                  <input
                    id="daftarPass2"
                    type="password"
                    class="form-control"
                    placeholder="Ulangi Password"
                    name="tpass2"
                    required
                  />
                  <label for="daftarPass2">Ulangi Password</label>
                </div>
                <div class="input-group-text">
                  <span class="bi bi-lock"></span>
                </div>
              </div>

              <div class="d-grid">
                <input type="submit" class="btn btn-soft" name="cdaftar" value="Daftar" />
              </div>
            </form>
          </div>

          <div class="card-footer">
            Sudah punya akun? <a href="login.php" class="tautan-terakota">Masuk di sini</a>
          </div>
        </div>
      </div>
    </main>

    <!--begin::Third Party Plugin(OverlayScrollbars)-->
    <script
      src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.16.0/browser/overlayscrollbars.browser.es6.min.js"
      crossorigin="anonymous"
    ></script>
    <!--end::Third Party Plugin(OverlayScrollbars)--><!--begin::Required Plugin(popperjs for Bootstrap 5)-->
    <script
      src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
      crossorigin="anonymous"
    ></script>
    <!--end::Required Plugin(popperjs for Bootstrap 5)--><!--begin::Required Plugin(Bootstrap 5)-->
    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js"
      crossorigin="anonymous"
    ></script>
    <!--end::Required Plugin(Bootstrap 5)--><!--begin::Required Plugin(AdminLTE)-->
    <script src="./assets/js/adminlte.js"></script>
    <!--end::Required Plugin(AdminLTE)-->
  </body>
  <!--end::Body-->
</html>
s