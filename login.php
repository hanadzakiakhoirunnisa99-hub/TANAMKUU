<?php
session_start();
error_reporting(0);

$pesanError = '';
$tuser = '';

if (isset($_POST['clogin'])) {
  $tuser = trim($_POST['tuser']);
  $tpass = md5($_POST['tpass']);

  require_once 'config.php';
  $db = new Database();

  $ada = $db->countWhere("users", ['username' => $tuser, 'password' => $tpass]);

  if ($ada > 0) {
    $d = $db->get("users", ['username' => $tuser]);
    $role = $d['role'];
    unset($_SESSION['admin'], $_SESSION['user']);
    $_SESSION[$role] = true;
    $_SESSION['id_user'] = $d['id_user'];
    $_SESSION['nama'] = $d['nama'];
    header("location: ./$role");
    exit;
  } else {
    $pesanError = "Username atau Password salah!";
  }
}
?>
<!doctype html>
<html lang="id" data-bs-theme="light">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>TANAMKU | Login</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.3.0/index.css" crossorigin="anonymous" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" crossorigin="anonymous" />
    <link rel="stylesheet" href="./assets/css/adminlte.css" />
    <style>
      :root { --krem: #f7ecd9; --krem-muda: #fcf7ef; --krem-garis: #ead8bf; --terakota: #c8553d; --terakota-hover: #b24a34; --cokelat: #5a3a2a; }
      body.login-tanamku { min-height: 100vh; display: flex; flex-direction: column; background-color: var(--krem-muda); color: var(--cokelat); }
      .topbar-login { background-color: var(--krem-muda); border-bottom: 1px solid var(--krem-garis); padding: 0.85rem 1.5rem; }
      .topbar-login .brand-link { color: var(--cokelat); font-weight: 700; font-size: 1.1rem; letter-spacing: 0.04em; text-decoration: none; }
      .topbar-login .nav-kembali { color: var(--cokelat); font-size: 0.9rem; text-decoration: none; }
      .topbar-login .nav-kembali:hover { color: var(--terakota); }
      .login-area { flex: 1; display: flex; align-items: center; justify-content: center; padding: 24px 16px; }
      .login-tanamku .login-box { width: 100%; max-width: 390px; }
      .login-card { background-color: #ffffff; border: 1px solid var(--krem-garis); border-radius: 0.65rem; overflow: hidden; box-shadow: 0 2px 12px rgba(90, 58, 42, 0.06); }
      .login-card .card-header { background-color: var(--krem); border-bottom: 1px solid var(--krem-garis); padding: 1.15rem 1.5rem; }
      .login-card .card-header h5 { margin: 0; font-weight: 700; color: var(--cokelat); font-size: 1.1rem; }
      .login-card .card-header small { color: #7c5c4a; font-size: 0.85rem; }
      .login-card .card-body { padding: 1.5rem; }
      .login-card .card-footer { background-color: var(--krem); border-top: 1px solid var(--krem-garis); padding: 0.9rem 1.5rem; font-size: 0.88rem; text-align: center; }
      .login-tanamku .form-control { border-color: var(--krem-garis); color: var(--cokelat); }
      .login-tanamku .form-control:focus { border-color: var(--terakota); box-shadow: 0 0 0 0.2rem rgba(200, 85, 61, 0.16); }
      .login-tanamku .form-floating > label { color: #8c6d5c; }
      .login-tanamku .input-group-text { background-color: var(--krem-muda); border-color: var(--krem-garis); color: var(--cokelat); }
      .login-tanamku .form-check-input:checked { background-color: var(--terakota); border-color: var(--terakota); }
      .btn-soft { background-color: var(--terakota); border-color: var(--terakota); color: #fff; font-weight: 500; padding: 0.55rem 1rem; }
      .btn-soft:hover { background-color: var(--terakota-hover); border-color: var(--terakota-hover); color: #fff; }
      .tautan-terakota { color: var(--terakota); text-decoration: none; font-weight: 600; }
      .tautan-terakota:hover { text-decoration: underline; color: var(--terakota-hover); }
    </style>
  </head>
  <body class="login-tanamku">
    <header class="topbar-login">
      <div class="container d-flex justify-content-between align-items-center">
        <a href="./" class="brand-link">TANAMKU</a>
        <a href="./" class="nav-kembali"><i class="bi bi-arrow-left me-1"></i> Beranda</a>
      </div>
    </header>

    <main class="login-area">
      <div class="login-box">
        <div class="card login-card">
          <div class="card-header">
            <h5>Masuk</h5>
            <small>Silakan masukkan username dan password akunmu</small>
          </div>

          <div class="card-body">
            <?php if ($pesanError !== ''): ?>
              <div class="alert alert-danger py-2"><?= htmlspecialchars($pesanError) ?></div>
            <?php endif; ?>

            <form action="#" method="post">
              <div class="input-group mb-3">
                <div class="form-floating">
                  <input id="loginUsername" type="text" class="form-control" placeholder="Username" name="tuser" value="<?= htmlspecialchars($tuser) ?>" required />
                  <label for="loginUsername">Username</label>
                </div>
                <div class="input-group-text"><span class="bi bi-people"></span></div>
              </div>

              <div class="input-group mb-3">
                <div class="form-floating">
                  <input id="loginPassword" type="password" class="form-control" placeholder="Password" name="tpass" required />
                  <label for="loginPassword">Password</label>
                </div>
                <div class="input-group-text"><span class="bi bi-lock-fill"></span></div>
              </div>

              <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" value="" id="ingatSaya" />
                  <label class="form-check-label small" for="ingatSaya">Ingat saya</label>
                </div>
              </div>

              <div class="d-grid">
                <input type="submit" class="btn btn-soft" name="clogin" value="Masuk" />
              </div>
            </form>
          </div>

          <div class="card-footer">
            Belum punya akun? <a href="daftar.php" class="tautan-terakota">Daftar di sini</a>
          </div>
        </div>
      </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js" crossorigin="anonymous"></script>
    <script src="./assets/js/adminlte.js"></script>
  </body>
</html>
