<?php
error_reporting(0);
session_start();
if(!isset($_SESSION['admin'])){
  header("location: ../");
  exit;
}
date_default_timezone_set("asia/jakarta");

require_once '../config.php';
$db=new Database();
$namaAdmin = $_SESSION['nama'] ?? 'Admin';
?>
<!doctype html>
<html lang="en" data-bs-theme="light">
  <!--begin::Head-->
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>TANAMKU | Admin</title>

    <!--begin::Accessibility Meta Tags-->
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
    <meta name="color-scheme" content="light" />
    <!--end::Accessibility Meta Tags-->

    <!--begin::Accessibility Features-->
    <link rel="preload" href="../assets/css/adminlte.css" as="style" />
    <!--end::Accessibility Features-->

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
    <link rel="stylesheet" href="../assets/css/adminlte.css" />
    <!--end::Required Plugin(AdminLTE)-->

    <style>
      :root {
        --krem: #f7ecd9;
        --krem-muda: #fcf7ef;
        --krem-garis: #ead8bf;
        --terakota: #c8553d;
        --terakota-hover: #b24a34;
        --cokelat: #5a3a2a;
      }

      body.tanamku-panel {
        font-family: "Source Sans 3", system-ui, -apple-system, sans-serif !important;
        background-color: var(--krem);
        color: var(--cokelat);
      }

      .tanamku-panel .app-content-header h1 {
        font-family: Georgia, serif;
        font-weight: 700;
        color: var(--cokelat);
      }

      /* Header / Navbar */
      .tanamku-panel .app-header {
        background-color: var(--krem-muda) !important;
        border-bottom: 1px solid var(--krem-garis);
      }

      .tanamku-panel .app-header .nav-link {
        color: var(--cokelat);
      }

      .tanamku-panel .app-header .nav-link:hover {
        color: var(--terakota);
      }

      /* Sidebar */
      .tanamku-panel .app-sidebar {
        background-color: var(--cokelat) !important;
        color: var(--krem);
      }

      .tanamku-panel .app-sidebar .sidebar-brand {
        border-bottom: 1px solid rgba(247, 236, 217, 0.18);
      }

      .tanamku-panel .app-sidebar .brand-link,
      .tanamku-panel .app-sidebar .brand-link .brand-text {
        color: var(--krem-muda) !important;
      }

      .tanamku-panel .app-sidebar .nav-header {
        color: rgba(247, 236, 217, 0.65);
      }

      .tanamku-panel .app-sidebar .nav-link,
      .tanamku-panel .app-sidebar .nav-link p,
      .tanamku-panel .app-sidebar .nav-link .nav-icon,
      .tanamku-panel .app-sidebar .nav-link .nav-arrow {
        color: var(--krem) !important;
      }

      .tanamku-panel .app-sidebar .nav-link p {
        padding-right: 1.5rem;
      }

      .tanamku-panel .app-sidebar .nav-link:hover {
        background-color: rgba(247, 236, 217, 0.12);
        color: #fff !important;
      }

      .tanamku-panel .app-sidebar .nav-link.active,
      .tanamku-panel .app-sidebar .nav-link.active p,
      .tanamku-panel .app-sidebar .nav-link.active .nav-icon,
      .tanamku-panel .app-sidebar .nav-link.active .nav-arrow {
        background-color: var(--terakota) !important;
        color: #fff !important;
      }

      /* Main Content */
      .tanamku-panel .app-main {
        background-color: var(--krem);
      }

      .tanamku-panel .breadcrumb-item a {
        color: var(--terakota);
        text-decoration: none;
      }

      /* Card */
      .tanamku-panel .card {
        background-color: var(--krem-muda);
        border: 1px solid var(--krem-garis);
        border-radius: 10px;
      }

      .tanamku-panel .card-header {
        background-color: rgba(247, 236, 217, 0.55);
        border-bottom: 1px solid var(--krem-garis);
      }

      .tanamku-panel .card-title {
        color: var(--cokelat);
        font-weight: 600;
      }

      .tanamku-panel .card-footer {
        background-color: transparent;
        border-top: 1px solid var(--krem-garis);
      }

      /* Table */
      .tanamku-panel .table thead th {
        background-color: var(--krem);
        color: var(--cokelat);
        border-color: var(--krem-garis);
      }

      .tanamku-panel .table td,
      .tanamku-panel .table th {
        border-color: var(--krem-garis);
        vertical-align: middle;
      }

      /* Buttons */
      .tanamku-panel .btn-primary {
        background-color: var(--terakota);
        border-color: var(--terakota);
        color: #fff;
      }

      .tanamku-panel .btn-primary:hover,
      .tanamku-panel .btn-primary:focus {
        background-color: var(--terakota-hover);
        border-color: var(--terakota-hover);
        color: #fff;
      }

      .tanamku-panel .btn-outline-primary {
        color: var(--terakota);
        border-color: var(--terakota);
      }

      .tanamku-panel .btn-outline-primary:hover {
        background-color: var(--terakota);
        border-color: var(--terakota);
        color: #fff;
      }

      /* Form Controls */
      .tanamku-panel .form-control:focus,
      .tanamku-panel .form-select:focus {
        border-color: var(--terakota);
        box-shadow: 0 0 0 0.2rem rgba(200, 85, 61, 0.2);
      }

      /* Small Box */
      .tanamku-panel .small-box.bg-primary {
        background-color: var(--terakota) !important;
        color: #fff;
      }

      .tanamku-panel .small-box.bg-danger,
      .tanamku-panel .small-box.bg-success {
        color: #fff;
      }

      /* User Menu Header */
      .tanamku-panel .user-menu .user-header {
        background-color: var(--cokelat) !important;
        color: var(--krem-muda) !important;
      }

      /* Footer */
      .tanamku-panel .app-footer {
        background-color: var(--krem-muda);
        border-top: 1px solid var(--krem-garis);
        color: var(--cokelat);
      }

      .tanamku-panel .app-footer a {
        color: var(--terakota);
      }
    </style>
  </head>
  <!--end::Head-->
  <!--begin::Body-->
  <body class="layout-fixed sidebar-expand-lg tanamku-panel">
    <!--begin::App Wrapper-->
    <div class="app-wrapper">
      <!--begin::Header-->
      <nav class="app-header navbar navbar-expand">
        <!--begin::Container-->
        <div class="container-fluid">
          <!--begin::Start Navbar Links-->
          <ul class="navbar-nav">
            <li class="nav-item">
              <a
                class="nav-link"
                data-lte-toggle="sidebar"
                href="#"
                role="button"
                aria-label="Toggle sidebar"
              >
                <i class="bi bi-list"></i>
              </a>
            </li>
          </ul>
          <!--end::Start Navbar Links-->

          <!--begin::End Navbar Links-->
          <ul class="navbar-nav ms-auto">
            <!--begin::Fullscreen Toggle-->
            <li class="nav-item">
              <a
                class="nav-link"
                href="#"
                data-lte-toggle="fullscreen"
                aria-label="Toggle fullscreen"
              >
                <i data-lte-icon="maximize" class="bi bi-arrows-fullscreen"></i>
                <i data-lte-icon="minimize" class="bi bi-fullscreen-exit d-none"></i>
              </a>
            </li>
            <!--end::Fullscreen Toggle-->

            <!--begin::User Menu Dropdown-->
            <li class="nav-item dropdown user-menu">
              <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                <img
                  src="../assets/img/admin.jpg"
                  class="user-image rounded-circle shadow"
                  alt="Admin"
                />
                <span class="d-none d-xl-inline"><?= htmlspecialchars($namaAdmin) ?></span>
              </a>
              <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
                <!--begin::User Image-->
                <li class="user-header">
                  <img
                    src="../assets/img/admin.jpg"
                    class="rounded-circle shadow"
                    alt="Admin"
                  />
                  <p>
                    <?= htmlspecialchars($namaAdmin) ?> - Admin TANAMKU
                    <small>Administrator</small>
                  </p>
                </li>
                <!--end::User Image-->
                <!--begin::Menu Footer-->
                <li class="user-footer">
                  <a href="./?page=dashboard" class="btn btn-outline-secondary">Dashboard</a>
                  <a href="../logout.php" class="btn btn-outline-danger float-end">Keluar</a>
                </li>
                <!--end::Menu Footer-->
              </ul>
            </li>
            <!--end::User Menu Dropdown-->
          </ul>
          <!--end::End Navbar Links-->
        </div>
        <!--end::Container-->
      </nav>
      <!--end::Header-->
      <!--begin::Sidebar-->
      <aside class="app-sidebar shadow">
        <!--begin::Sidebar Brand-->
        <div class="sidebar-brand">
          <!--begin::Brand Link-->
          <a href="./" class="brand-link">
            <!--begin::Brand Image-->
            <img
              src="../assets/img/logotanamku.png"
              alt="TANAMKU Logo"
              class="brand-image shadow"
            />
            <!--end::Brand Image-->
            <!--begin::Brand Text-->
            <span class="brand-text fw-semibold">TANAMKU</span>
            <!--end::Brand Text-->
          </a>
          <!--end::Brand Link-->
        </div>
        <!--end::Sidebar Brand-->

        <!--begin::Sidebar Wrapper-->
        <div class="sidebar-wrapper">
          <nav class="mt-2" aria-label="Main navigation">
            <!--begin::Sidebar Menu-->
            <ul
              class="nav sidebar-menu flex-column"
              data-lte-toggle="treeview"
              data-accordion="false"
              id="navigation"
            >
             <?php
$hal = $_GET['page'] ?? 'dashboard';
$sub = $_GET['k'] ?? '';

// Jumlah tanaman seluruh user yang sudah jatuh tempo (lencana menu)
$lencana = $db->sql(
    "SELECT COUNT(*) AS n FROM datatanaman WHERE jadwal_berikutnya <= ?",
    [date('Y-m-d')]
)[0]['n'];
?>

<li class="nav-header">MENU UTAMA</li>

<li class="nav-item">
    <a href="./?page=dashboard" class="nav-link <?= $hal === 'dashboard' ? 'active' : '' ?>">
        <i class="nav-icon bi bi-speedometer2"></i>
        <p>Dashboard</p>
    </a>
</li>

<li class="nav-item">
    <a href="./?page=tanaman" class="nav-link <?= ($hal === 'tanaman' || $hal === 'tambah-tanaman') ? 'active' : '' ?>">
        <i class="nav-icon bi bi-flower1"></i>
        <p>Data Tanaman</p>
    </a>
</li>

<li class="nav-item <?= $hal === 'perawatan' ? 'menu-open' : '' ?>">
    <a href="#" class="nav-link <?= $hal === 'perawatan' ? 'active' : '' ?>">
        <i class="nav-icon bi bi-grid"></i>
        <p>
            Perawatan Tanaman
            <i class="nav-arrow bi bi-chevron-right"></i>
        </p>
    </a>

    <ul class="nav nav-treeview">

        <li class="nav-item">
            <a href="./?page=perawatan&k=penyiraman" class="nav-link <?= ($hal === 'perawatan' && ($sub === 'penyiraman' || $sub === '')) ? 'active' : '' ?>">
                <i class="nav-icon bi bi-droplet"></i>
                <p>Penyiraman</p>
            </a>
        </li>

        <li class="nav-item">
            <a href="./?page=perawatan&k=pemupukan" class="nav-link <?= ($hal === 'perawatan' && $sub === 'pemupukan') ? 'active' : '' ?>">
                <i class="nav-icon bi bi-flower2"></i>
                <p>Pemupukan</p>
            </a>
        </li>

        <li class="nav-item">
            <a href="./?page=perawatan&k=jatuh-tempo" class="nav-link <?= ($hal === 'perawatan' && $sub === 'jatuh-tempo') ? 'active' : '' ?>">
                <i class="nav-icon bi bi-bell"></i>
                <p>
                    Perlu Dirawat
                    <?php if ($lencana > 0) { ?>
                        <span class="nav-badge badge text-bg-danger me-3"><?= $lencana ?></span>
                    <?php } ?>
                </p>
            </a>
        </li>

    </ul>
</li>

<li class="nav-item">
    <a href="./?page=pengguna" class="nav-link <?= $hal === 'pengguna' ? 'active' : '' ?>">
        <i class="nav-icon bi bi-people"></i>
        <p>Data Pengguna</p>
    </a>
</li>

            </ul>
            <!--end::Sidebar Menu-->

            <!-- Docs CTA (bottom of sidebar) -->
            <div class="p-3 mt-3 border-top border-light border-opacity-25">
              <label style="color: #f7ecd9">Ver 1.0</label>
            </div>
          </nav>
        </div>
        <!--end::Sidebar Wrapper-->
      </aside>
      <!--end::Sidebar-->
      <!--begin::App Main-->
      <?php
      require_once 'route.php';
      ?>
      <!--end::App Main-->
      <!--begin::Footer-->
      <footer class="app-footer">
        <!--begin::To the end-->
        <div class="float-end d-none d-sm-inline">Aplikasi Penjadwalan Perawatan Tanaman Hias</div>
        <!--end::To the end-->
        <!--begin::Copyright-->
        <strong>
          Copyright © 2026 TANAMKU
        </strong>
        <!--end::Copyright-->
      </footer>
      <!--end::Footer-->
    </div>
    <!--end::App Wrapper-->
    <!--begin::Script-->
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
    <script src="../assets/js/adminlte.js"></script>
    <!--end::Required Plugin(AdminLTE)-->
    <!--begin::OverlayScrollbars Configure-->
    <script>
      const SELECTOR_SIDEBAR_WRAPPER = '.sidebar-wrapper';
      const Default = {
        scrollbarTheme: 'os-theme-light',
        scrollbarAutoHide: 'leave',
        scrollbarClickScroll: true,
      };
      document.addEventListener('DOMContentLoaded', function () {
        const sidebarWrapper = document.querySelector(SELECTOR_SIDEBAR_WRAPPER);

        // Disable OverlayScrollbars on mobile devices to prevent touch interference
        const isMobile = window.innerWidth <= 992;

        if (
          sidebarWrapper &&
          globalThis.OverlayScrollbarsGlobal?.OverlayScrollbars !== undefined &&
          !isMobile
        ) {
          OverlayScrollbarsGlobal.OverlayScrollbars(sidebarWrapper, {
            scrollbars: {
              theme: Default.scrollbarTheme,
              autoHide: Default.scrollbarAutoHide,
              clickScroll: Default.scrollbarClickScroll,
            },
          });
        }
      });
    </script>
    <!--end::OverlayScrollbars Configure-->
    <!--end::Script-->
  </body>
  <!--end::Body-->
</html>
