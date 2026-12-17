<!doctype html>
<html lang="id" data-bs-theme="light">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>TANAMKU | Beranda</title>

  <!-- Font -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=Work+Sans:wght@400;500;600;700&display=swap">

  <!-- Ikon -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

  <!-- Bootstrap dari AdminLTE (WAJIB ADA) -->
  <link rel="stylesheet" href="./assets/css/adminlte.css">

  <style>
    /* ===== Warna ===== */
    :root {
      --krem: #f7ecd9;
      --krem-muda: #fcf7ef;
      --krem-garis: #ead8bf;
      --terakota: #c8553d;
      --terakota-hover: #b24a34;
      --cokelat: #5a3a2a;
      --cokelat-lembut: #6f5242;
    }

    /* ===== Dasar ===== */
    html { scroll-behavior: smooth; }

    body.beranda {
      background-color: var(--krem-muda);
      color: var(--cokelat);
      font-family: "Work Sans", system-ui, sans-serif;
    }

    .hero-title,
    .judul-bagian {
      color: var(--cokelat);
      font-family: "DM Serif Display", Georgia, serif;
      font-weight: 400;
    }

    section { scroll-margin-top: 62px; }

    /* ===== Navbar ===== */
    .navbar-tanamku {
      background-color: var(--krem-muda);
      border-bottom: 1px solid var(--krem-garis);
      padding: 0.7rem 0;
    }
    .brand-text {
      color: var(--cokelat);
      font-size: 1.1rem;
      font-weight: 700;
      letter-spacing: 0.06em;
      text-decoration: none;
    }
    .nav-link-soft {
      color: var(--cokelat-lembut);
      font-size: 0.92rem;
      font-weight: 500;
      text-decoration: none;
    }
    .nav-link-soft:hover { color: var(--terakota); }

    /* ===== Hero ===== */
    .hero {
      position: relative;
      display: flex;
      align-items: center;
      justify-content: center;
      min-height: calc(100vh - 62px);
      padding: 60px 16px;
      background: url("./assets/img/tanamku.d.jpg") center / cover no-repeat;
    }
    .hero::before {
      content: "";
      position: absolute;
      inset: 0;
      background: linear-gradient(
        to bottom,
        rgba(252, 247, 239, 0.22) 0%,
        rgba(252, 247, 239, 0.50) 50%,
        rgba(252, 247, 239, 0.88) 100%
      );
      backdrop-filter: blur(1.5px);
      -webkit-backdrop-filter: blur(1.5px);
    }
    .hero-konten {
      position: relative;
      max-width: 740px;
      text-align: center;
    }
    .hero-badge {
      display: inline-block;
      margin-bottom: 14px;
      padding: 5px 18px;
      background-color: rgba(252, 247, 239, 0.92);
      border: 1px solid #efc6bb;
      border-radius: 999px;
      color: var(--terakota);
      font-size: 0.85rem;
      font-weight: 700;
      letter-spacing: 0.06em;
    }
    .hero-title {
      margin-bottom: 12px;
      font-size: clamp(1.9rem, 4.2vw, 3rem);
      line-height: 1.2;
      text-shadow: 0 2px 12px var(--krem-muda);
    }
    .hero-sub {
      max-width: 580px;
      margin: 0 auto 24px;
      font-size: 1.05rem;
      font-weight: 600;
      line-height: 1.65;
      text-shadow: 0 1px 10px var(--krem-muda);
    }

    /* ===== Tentang & Fitur ===== */
    .bagian-tentang { padding: 72px 0 88px; }
    .bagian-fitur { padding: 84px 0; background-color: var(--krem); }
    .eyebrow {
      color: var(--terakota);
      font-size: 0.78rem;
      font-weight: 600;
      letter-spacing: 1.4px;
      text-transform: uppercase;
    }
    .teks-halus { color: var(--cokelat-lembut); line-height: 1.8; }
    .tile-minimal { padding-top: 16px; border-top: 2px solid var(--terakota); }
    .tile-minimal i { color: var(--terakota); font-size: 1.35rem; }

    /* ===== Tombol ===== */
    .btn-soft,
    .btn-soft-outline {
      border: 1px solid var(--terakota);
      font-weight: 600;
    }
    .btn-soft { background-color: var(--terakota); color: #fff; }
    .btn-soft:hover {
      background-color: var(--terakota-hover);
      border-color: var(--terakota-hover);
      color: #fff;
    }
    .btn-soft-outline { background-color: var(--krem-muda); color: var(--terakota); }
    .btn-soft-outline:hover {
      background-color: var(--terakota);
      border-color: var(--terakota);
      color: #fff;
    }

    /* ===== Footer ===== */
    .footer-soft {
      border-top: 1px solid var(--krem-garis);
      color: var(--cokelat-lembut);
    }
  </style>
</head>

<body class="beranda">

  <!-- ===== Navbar ===== -->
  <header class="navbar-tanamku sticky-top">
    <div class="container d-flex justify-content-between align-items-center" style="max-width: 1040px;">
      <a href="./" class="brand-text">TANAMKU</a>
      <nav class="d-flex align-items-center gap-3">
        <a href="#tentang" class="nav-link-soft d-none d-sm-inline">Tentang</a>
        <a href="#fitur" class="nav-link-soft d-none d-sm-inline">Fitur</a>
        <a href="login.php" class="btn btn-sm btn-soft px-3">Masuk</a>
        <a href="daftar.php" class="btn btn-sm btn-soft-outline px-3">Daftar Akun</a>
      </nav>
    </div>
  </header>

  <!-- ===== Hero ===== -->
  <section class="hero">
    <div class="hero-konten">
      <div class="hero-badge">TANAMKU</div>
      <h1 class="hero-title">Aplikasi Penjadwalan Penyiraman &amp; Perawatan Tanaman Hias</h1>
      <p class="hero-sub">
        Rawat tanamanmu tanpa terlewat. Catat jadwal penyiraman dan pemupukan dengan rapi dan mudah dipantau.
      </p>
      <a href="login.php" class="btn btn-soft btn-lg px-5">Masuk</a>
    </div>
  </section>

  <!-- ===== Tentang ===== -->
  <section id="tentang" class="bagian-tentang">
    <div class="container" style="max-width: 920px;">
      <div class="row g-4">
        <div class="col-md-5">
          <div class="eyebrow mb-2">Makna &amp; Tujuan</div>
          <h2 class="h3 judul-bagian">Kenapa TANAMKU dibuat?</h2>
        </div>
        <div class="col-md-7">
          <p class="teks-halus mb-3">
            Setiap tanaman hias memiliki jadwal perawatan yang berbeda beda. Ada yang perlu disiram dua hari sekali, ada pula yang hanya butuh pemupukan berkala. Saat kesibukan menumpuk, jadwal tersebut sering tercampur dan akhirnya terlewat.
          </p>
          <p class="teks-halus mb-0">
            <strong>TANAMKU</strong> hadir sebagai pengingat sederhana agar tanaman kesayanganmu tetap terawat tepat waktu, tercatat rapi, dan mudah dipantau kapan saja.
          </p>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== Fitur ===== -->
  <section id="fitur" class="bagian-fitur">
    <div class="container" style="max-width: 920px;">
      <div class="mb-5">
        <div class="eyebrow mb-2">Di Dalam Aplikasi</div>
        <h2 class="h3 judul-bagian mb-0">Sederhana untuk dipakai setiap hari</h2>
      </div>

      <div class="row g-4">
        <div class="col-sm-6 col-lg-3">
          <div class="tile-minimal">
            <i class="bi bi-flower1 d-block mb-2"></i>
            <h6 class="fw-bold mb-1">Catat Tanaman</h6>
            <p class="teks-halus small mb-0">Simpan nama, foto, jenis perawatan, dan tanggal jadwalnya.</p>
          </div>
        </div>

        <div class="col-sm-6 col-lg-3">
          <div class="tile-minimal">
            <i class="bi bi-bell d-block mb-2"></i>
            <h6 class="fw-bold mb-1">Perlu Dirawat</h6>
            <p class="teks-halus small mb-0">Status otomatis berubah menjadi Perlu Disiram saat waktunya tiba.</p>
          </div>
        </div>

        <div class="col-sm-6 col-lg-3">
          <div class="tile-minimal">
            <i class="bi bi-search d-block mb-2"></i>
            <h6 class="fw-bold mb-1">Cari &amp; Filter</h6>
            <p class="teks-halus small mb-0">Temukan tanaman berdasarkan jenis perawatan maupun status.</p>
          </div>
        </div>

        <div class="col-sm-6 col-lg-3">
          <div class="tile-minimal">
            <i class="bi bi-check2-circle d-block mb-2"></i>
            <h6 class="fw-bold mb-1">Satu Klik Selesai</h6>
            <p class="teks-halus small mb-0">Tandai sudah dirawat, jadwal berikutnya langsung terhitung otomatis.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== Footer ===== -->
  <footer class="py-4 text-center small footer-soft">
    <strong>Copyright © 2026 TANAMKU</strong> Aplikasi Penjadwalan Perawatan Tanaman Hias
  </footer>

</body>
</html>s