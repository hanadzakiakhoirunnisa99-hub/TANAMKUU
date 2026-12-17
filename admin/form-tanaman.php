<?php
$hariIni = date('Y-m-d');
$id = $_GET['id'] ?? '';
$data = [];

if (!empty($id)) {
    // Admin boleh mengedit tanaman milik siapa saja
    $data = $db->get("datatanaman", ['id_tanaman' => $id]);

    if (!$data) {
        echo "<script>
            alert('Data tanaman tidak ditemukan');
            window.location.href = './?page=tanaman';
        </script>";
        exit;
    }
}

// Tambah baru otomatis milik Admin yang login; edit tetap pemilik aslinya
$idAdminLogin = (int) ($_SESSION['id_user'] ?? 0);
$idPemilik = empty($id) ? $idAdminLogin : (int) ($data['id_user'] ?? $idAdminLogin);
$infoPemilik = $db->get("users", ['id_user' => $idPemilik]);
$namaPemilik = $infoPemilik['nama'] ?? 'Admin';

// Daftar gambar dari folder assets/img2/ (tanpa upload)
$folderGambar = __DIR__ . '/../assets/img2/';
$daftarGambar = [];
if (is_dir($folderGambar)) {
    foreach (scandir($folderGambar) as $file) {
        $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
        if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
            $daftarGambar[] = $file;
        }
    }
}

$pesanError = '';

if (isset($_POST['csimpan'])) {
    $tnama     = trim($_POST['tnama'] ?? '');
    $tjenis    = $_POST['tjenis'] ?? '';
    $tterakhir = $_POST['tterakhir'] ?? '';
    $tjadwal   = $_POST['tjadwal'] ?? '';
    $tgambar   = basename(trim($_POST['tgambar'] ?? ''));

    // Status ditentukan otomatis dari jadwal berikutnya
    $status = ($tjadwal <= $hariIni) ? 'Perlu Disiram' : 'Sudah Dirawat';

    if ($tnama === '') {
        $pesanError = "Nama tanaman wajib diisi.";
    } elseif (!in_array($tjenis, ['Penyiraman', 'Pemupukan'], true)) {
        $pesanError = "Jenis perawatan tidak valid.";
    } elseif ($tjadwal < $tterakhir) {
        $pesanError = "Jadwal berikutnya tidak boleh sebelum tanggal terakhir dirawat.";
    }

    // Pastikan gambar yang dipilih ada di assets/img2/
    $namaGambar = '';
    if ($tgambar !== '' && in_array($tgambar, $daftarGambar, true)) {
        $namaGambar = $tgambar;
    } elseif (!empty($data['gambar']) && $tgambar === $data['gambar']) {
        $namaGambar = $data['gambar'];
    }

    if (empty($pesanError)) {
        $isiData = [
            'id_user'           => $idPemilik,
            'nama_tanaman'      => $tnama,
            'gambar'            => $namaGambar,
            'jenis_perawatan'   => $tjenis,
            'tanggal_terakhir'  => $tterakhir,
            'jadwal_berikutnya' => $tjadwal,
            'status'            => $status
        ];

        if (empty($id)) {
            $hasil = $db->insert("datatanaman", $isiData);
        } else {
            $hasil = $db->save("datatanaman", $isiData, ['id_tanaman' => $id]);
        }

        if ($hasil) {
            echo "<script>
                window.location.assign('./?page=tanaman&pesan=sukses');
            </script>";
            exit;
        } else {
            $pesanError = "Data tanaman gagal disimpan.";
        }
    }
}
?>

<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <h1 class="fs-3"><?= empty($id) ? 'Tambah Tanaman' : 'Edit Tanaman' ?></h1>
    </div>
  </div>

  <div class="app-content">
    <div class="container-fluid">
      <div class="card">
        <div class="card-header">
          <h3 class="card-title">Masukan Data Tanaman</h3>
          <?php if (!empty($id)): ?>
            <div class="card-tools">
              <span class="badge text-bg-secondary">Pemilik: <?= htmlspecialchars($namaPemilik) ?></span>
            </div>
          <?php endif; ?>
        </div>

        <div class="card-body">
          <?php if (!empty($pesanError)): ?>
            <div class="alert alert-danger py-2"><?= htmlspecialchars($pesanError) ?></div>
          <?php endif; ?>

          <form action="" method="post">
            <div class="mb-3">
              <label class="form-label">Nama Tanaman</label>
              <input
                type="text"
                name="tnama"
                class="form-control"
                value="<?= htmlspecialchars($_POST['tnama'] ?? $data['nama_tanaman'] ?? '') ?>"
                required
              />
            </div>

            <div class="mb-3">
              <label class="form-label">Jenis Perawatan</label>
              <?php $jenisNow = $_POST['tjenis'] ?? $data['jenis_perawatan'] ?? ''; ?>
              <select name="tjenis" class="form-select" required>
                <option value="">-- Pilih Jenis Perawatan --</option>
                <option value="Penyiraman" <?= $jenisNow === 'Penyiraman' ? 'selected' : '' ?>>Penyiraman</option>
                <option value="Pemupukan" <?= $jenisNow === 'Pemupukan' ? 'selected' : '' ?>>Pemupukan</option>
              </select>
            </div>

            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label">Tanggal Terakhir Dirawat</label>
                <input
                  type="date"
                  name="tterakhir"
                  class="form-control"
                  value="<?= htmlspecialchars($_POST['tterakhir'] ?? $data['tanggal_terakhir'] ?? $hariIni) ?>"
                  required
                />
              </div>

              <div class="col-md-6 mb-3">
                <label class="form-label">Jadwal Perawatan Berikutnya</label>
                <input
                  type="date"
                  name="tjadwal"
                  class="form-control"
                  value="<?= htmlspecialchars($_POST['tjadwal'] ?? $data['jadwal_berikutnya'] ?? '') ?>"
                  required
                />
              </div>
            </div>

            <div class="mb-3">
              <label class="form-label">Gambar Tanaman</label>
              <?php $gambarNow = $_POST['tgambar'] ?? $data['gambar'] ?? ''; ?>
              <select name="tgambar" id="pilihGambar" class="form-select" onchange="previewGambar(this.value)">
                <option value="">-- Pilih Gambar Tanaman --</option>
                <?php foreach ($daftarGambar as $g): ?>
                  <option value="<?= htmlspecialchars($g) ?>" <?= $gambarNow === $g ? 'selected' : '' ?>>
                    <?= htmlspecialchars($g) ?>
                  </option>
                <?php endforeach; ?>
              </select>
              <small class="text-muted">
                Gambar diambil otomatis dari koleksi yang tersedia 
              </small>
            </div>

            <div class="mb-3" id="wadahPreview" style="<?= !empty($gambarNow) ? '' : 'display:none;' ?>">
              <label class="form-label">Preview Gambar</label><br />
              <img
                id="imgPreview"
                src="<?= !empty($gambarNow) ? '../assets/img2/' . rawurlencode($gambarNow) : '' ?>"
                width="180"
                height="180"
                style="object-fit: cover;"
                class="rounded border"
                alt="Gambar tanaman"
              />
            </div>

            <button type="submit" name="csimpan" class="btn btn-success">Simpan</button>
            <a href="./?page=tanaman" class="btn btn-secondary">Kembali</a>
          </form>
        </div>
      </div>
    </div>
  </div>
</main>

<script>
function previewGambar(namaFile) {
  const wadah = document.getElementById('wadahPreview');
  const img = document.getElementById('imgPreview');
  if (namaFile) {
    img.src = '../assets/img2/' + encodeURIComponent(namaFile);
    wadah.style.display = 'block';
  } else {
    img.src = '';
    wadah.style.display = 'none';
  }
}
</script>
