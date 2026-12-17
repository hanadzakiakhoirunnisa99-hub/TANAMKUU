<?php
$idUser  = (int) $_SESSION['id_user'];
$hariIni = date('Y-m-d');
$k = $_GET['k'] ?? 'penyiraman';

$sql = "SELECT * FROM datatanaman WHERE id_user = ?";
$params = [$idUser];

if ($k === 'pemupukan') {
    $judul = 'Pemupukan';
    $ikon  = 'bi-flower2';
    $sql  .= " AND jenis_perawatan = 'Pemupukan'";
} elseif ($k === 'jatuh-tempo') {
    $judul = 'Perlu Dirawat';
    $ikon  = 'bi-bell';
    $sql  .= " AND jadwal_berikutnya <= ?";
    $params[] = $hariIni;
} else {
    $k     = 'penyiraman';
    $judul = 'Penyiraman';
    $ikon  = 'bi-droplet';
    $sql  .= " AND jenis_perawatan = 'Penyiraman'";
}

$sql .= " ORDER BY jadwal_berikutnya ASC";
$data = $db->sql($sql, $params);
?>

<style>
  .card-perawatan {
    background-color: #fcf7ef;
    border: 1px solid #ead8bf;
    border-radius: 0.75rem;
    overflow: hidden;
  }
  .card-perawatan .card-img-top {
    height: 190px;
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
          <h1 class="mb-0 fs-3">
            <i class="bi <?= $ikon ?> me-2"></i><?= $judul ?>
          </h1>
        </div>
        <div class="col-sm-6">
          <nav aria-label="breadcrumb">
            <ol class="breadcrumb float-sm-end">
              <li class="breadcrumb-item"><a href="./">Home</a></li>
              <li class="breadcrumb-item">Perawatan Tanaman</li>
              <li class="breadcrumb-item active"><?= $judul ?></li>
            </ol>
          </nav>
        </div>
      </div>
    </div>
  </div>

  <!-- Content -->
  <div class="app-content">
    <div class="container-fluid">
      <div class="row g-3">
        <?php
        $n = 0;
        foreach ($data as $d):
          $n++;
          $id = (int) $d['id_tanaman'];
          $nama = htmlspecialchars($d['nama_tanaman'], ENT_QUOTES, 'UTF-8');
          $jenis = htmlspecialchars($d['jenis_perawatan'], ENT_QUOTES, 'UTF-8');
          $gambar = $d['gambar'] ?? '';
          $jatuhTempo = ($d['jadwal_berikutnya'] <= $hariIni);
          $labelTerakhir = ($d['jenis_perawatan'] === 'Pemupukan') ? 'Terakhir dipupuk' : 'Terakhir disiram';

          $selisih = (int) (new DateTime($d['tanggal_terakhir']))
            ->diff(new DateTime($hariIni))
            ->format('%r%a');
          $keterangan = ($selisih === 0) ? 'hari ini' : (($selisih > 0) ? $selisih . ' hari lalu' : '');
        ?>
          <div class="col-12 col-sm-6 col-lg-4">
            <div class="card card-perawatan h-100">
              <?php if (!empty($gambar)): ?>
                <img
                  src="../assets/img2/<?= rawurlencode($gambar) ?>"
                  class="card-img-top"
                  alt="<?= $nama ?>"
                />
              <?php else: ?>
                <div class="card-img-top d-flex align-items-center justify-content-center" style="color: #b09380;">
                  <i class="bi bi-flower1 fs-1"></i>
                </div>
              <?php endif; ?>

              <div class="card-body">
                <!-- Baris judul & badge status (tanpa class card-title agar tidak float) -->
                <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
                  <h5 class="fw-bold mb-0" style="color: #5a3a2a;"><?= $nama ?></h5>
                  <?php if ($jatuhTempo): ?>
                    <span class="badge rounded-pill badge-perlu text-nowrap">Perlu Disiram</span>
                  <?php else: ?>
                    <span class="badge rounded-pill badge-sudah text-nowrap">Sudah Dirawat</span>
                  <?php endif; ?>
                </div>

                <div class="small text-muted d-flex flex-column gap-1">
                  <div>
                    <i class="bi bi-droplet me-2"></i>Jenis: <strong class="text-body"><?= $jenis ?></strong>
                  </div>
                  <div>
                    <i class="bi bi-calendar-check me-2"></i><?= $labelTerakhir ?>:
                    <span class="text-nowrap"><?= date('d-m-Y', strtotime($d['tanggal_terakhir'])) ?></span>
                    <?= $keterangan !== '' ? '<small>(' . $keterangan . ')</small>' : '' ?>
                  </div>
                  <div>
                    <i class="bi bi-clock me-2"></i>Jadwal berikutnya:
                    <strong class="text-body text-nowrap"><?= date('d-m-Y', strtotime($d['jadwal_berikutnya'])) ?></strong>
                  </div>
                </div>
              </div>

              <div class="card-footer bg-transparent border-top-0 pt-0 pb-3">
                <a
                  href="./?page=tandai-tanaman&id=<?= $id ?>"
                  class="btn btn-sm w-100 <?= $jatuhTempo ? 'btn-success' : 'btn-outline-success' ?>"
                >
                  <i class="bi bi-check-circle me-1"></i>Selesai
                </a>
              </div>
            </div>
          </div>
        <?php endforeach; ?>

        <?php if ($n === 0): ?>
          <div class="col-12">
            <div class="card">
              <div class="card-body text-center text-muted py-5">
                <i class="bi bi-info-circle fs-3"></i>
                <p class="mt-2 mb-0">Belum ada tanaman pada menu ini.</p>
              </div>
            </div>
          </div>
        <?php endif; ?>
      </div>

      <?php if ($n > 0): ?>
        <div class="mt-3 small text-muted">
          Ditampilkan <?= $n ?> tanaman pada menu <?= $judul ?>.
        </div>
      <?php endif; ?>
    </div>
  </div>
</main>
