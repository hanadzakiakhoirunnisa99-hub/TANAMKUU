<?php
// Tanggal hari ini (untuk penanda jatuh tempo)
$hariIni = date('Y-m-d');

// Pembaruan status otomatis: jadwal yang sudah jatuh tempo menjadi "Perlu Disiram"
$semuaTanaman = $db->show("datatanaman");
foreach ($semuaTanaman as $t) {
    if ($t['jadwal_berikutnya'] <= $hariIni && $t['status'] !== 'Perlu Disiram') {
        $db->save(
            "datatanaman",
            ['status' => 'Perlu Disiram'],
            ['id_tanaman' => $t['id_tanaman']]
        );
    }
}

// Mengambil seluruh data tanaman beserta nama pemiliknya
$dataTanaman = $db->sql("
    SELECT d.*, u.nama AS pemilik
    FROM datatanaman d
    JOIN users u ON d.id_user = u.id_user
    ORDER BY d.id_tanaman DESC
");

// Menghitung total tanaman
$totalTanaman = count($dataTanaman);

// Mengambil maksimal 6 tanaman terbaru (pas untuk grid 3 kolom)
$tanamanTerbaru = array_slice($dataTanaman, 0, 6);

// Menghitung tanaman yang sudah jatuh tempo dirawat
$totalJatuhTempo = 0;
foreach ($dataTanaman as $t) {
    if ($t['jadwal_berikutnya'] <= $hariIni) {
        $totalJatuhTempo++;
    }
}

// Menghitung total user
$totalUser = $db->countWhere("users", ['role' => 'user']);

// Mengambil nama pengguna dari session
$namaAdmin = $_SESSION['nama'] ?? 'Admin';
?>

<style>
  .card-tanaman {
    background-color: #fcf7ef;
    border: 1px solid #ead8bf;
    border-radius: 0.75rem;
    overflow: hidden;
  }
  .card-tanaman .card-img-top {
    height: 175px;
    object-fit: cover;
    background-color: #f7ecd9;
  }
  .badge-perlu {
    background-color: #fbe9e4;
    color: #c8553d;
    border: 1px solid #f0c9be;
    font-weight: 600;
  }
  .badge-sudah {
    background-color: #e8f3ea;
    color: #2f6b3d;
    border: 1px solid #c5e0ca;
    font-weight: 600;
  }
</style>

<main class="app-main">
  <!-- Header -->
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6">
          <h1 class="mb-0 fs-3">Dashboard Admin</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-end">
            <li class="breadcrumb-item active">Dashboard</li>
          </ol>
        </div>
      </div>
    </div>
  </div>

  <!-- Konten -->
  <div class="app-content">
    <div class="container-fluid">
      <!-- Sambutan -->
      <div class="card mb-4">
        <div class="card-body">
          <h4>Selamat Datang, <?= htmlspecialchars($namaAdmin); ?>!</h4>
          <p class="text-muted mb-0">
            Berikut informasi perawatan tanaman seluruh pengguna TANAMKU.
          </p>
        </div>
      </div>

      <!-- Informasi Total -->
      <div class="row">
        <div class="col-md-4">
          <div class="small-box bg-primary">
            <div class="inner">
              <h3><?= $totalTanaman; ?></h3>
              <p>Total Tanaman</p>
            </div>
            <i class="small-box-icon bi bi-flower1"></i>
          </div>
        </div>

        <div class="col-md-4">
          <div class="small-box bg-danger">
            <div class="inner">
              <h3><?= $totalJatuhTempo; ?></h3>
              <p>Perlu Dirawat</p>
            </div>
            <i class="small-box-icon bi bi-bell"></i>
          </div>
        </div>

        <div class="col-md-4">
          <div class="small-box bg-success">
            <div class="inner">
              <h3><?= $totalUser; ?></h3>
              <p>Total Pengguna</p>
            </div>
            <i class="small-box-icon bi bi-people"></i>
          </div>
        </div>
      </div>

      <!-- Daftar Tanaman Terbaru -->
      <div class="card">
        <div class="card-header">
          <h3 class="card-title">
            <i class="bi bi-flower1 me-2"></i>Informasi Tanaman Terbaru
          </h3>
          <div class="card-tools">
            <a href="./?page=tanaman" class="btn btn-sm btn-primary">Lihat Semua</a>
          </div>
        </div>

        <div class="card-body">
          <?php if (!empty($tanamanTerbaru)): ?>
            <div class="row g-3">
              <?php foreach ($tanamanTerbaru as $d): ?>
                <div class="col-12 col-sm-6 col-lg-4">
                  <div class="card card-tanaman h-100">
                    <?php if (!empty($d['gambar'])): ?>
                      <img
                        src="../assets/img2/<?= rawurlencode($d['gambar']); ?>"
                        alt="<?= htmlspecialchars($d['nama_tanaman']); ?>"
                        class="card-img-top"
                      />
                    <?php else: ?>
                      <div class="card-img-top d-flex align-items-center justify-content-center" style="color: #b09380;">
                        <i class="bi bi-image fs-1"></i>
                      </div>
                    <?php endif; ?>

                    <div class="card-body">
                      <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
                        <h6 class="card-title fw-bold mb-0"><?= htmlspecialchars($d['nama_tanaman']); ?></h6>
                        <?php if ($d['jadwal_berikutnya'] <= $hariIni): ?>
                          <span class="badge rounded-pill badge-perlu">Perlu Disiram</span>
                        <?php else: ?>
                          <span class="badge rounded-pill badge-sudah">Sudah Dirawat</span>
                        <?php endif; ?>
                      </div>

                      <p class="card-text small mb-1" style="color: #7c5c4a;">
                        <i class="bi bi-droplet me-1"></i><?= htmlspecialchars($d['jenis_perawatan']); ?>
                        · <strong><?= date('d-m-Y', strtotime($d['jadwal_berikutnya'])); ?></strong>
                      </p>
                      <p class="card-text small mb-0 text-muted">
                        <i class="bi bi-person me-1"></i>Pemilik: <?= htmlspecialchars($d['pemilik']); ?>
                      </p>
                    </div>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
          <?php else: ?>
            <div class="text-center text-muted py-4">
              <i class="bi bi-info-circle fs-3"></i>
              <p class="mt-2 mb-0">Belum ada data tanaman.</p>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</main>
