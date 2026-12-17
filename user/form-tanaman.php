<?php
$idUser = (int) $_SESSION['id_user'];
$hariIni = date('Y-m-d');

// User hanya boleh menambah tanaman (edit hanya oleh Admin)
if (!empty($_GET['id'])) {
    echo "<script>
        window.location.href = './?page=tanaman';
    </script>";
    exit;
}

// Daftar gambar yang tersedia di folder assets/img2/ (tanpa upload)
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

    $tnama   = trim($_POST['tnama'] ?? '');
    $tjenis  = $_POST['tjenis'] ?? '';
    $ttgl    = $_POST['ttgl'] ?? '';
    $tjadwal = $_POST['tjadwal'] ?? '';
    $tgambar = basename(trim($_POST['tgambar'] ?? ''));

    // Validasi isian
    if (!in_array($tjenis, ['Penyiraman', 'Pemupukan'], true)) {
        $pesanError = "Jenis perawatan tidak valid.";
    } elseif ($tjadwal < $ttgl) {
        $pesanError = "Jadwal berikutnya tidak boleh sebelum tanggal terakhir dirawat.";
    }

    // Pastikan gambar berasal dari folder assets/img2/
    $namaGambar = '';
    if ($tgambar !== '' && in_array($tgambar, $daftarGambar, true)) {
        $namaGambar = $tgambar;
    }

    // Simpan data jika tidak ada kesalahan
    if (empty($pesanError)) {

        // Status ditentukan otomatis dari jadwal
        $status = ($tjadwal <= $hariIni) ? 'Perlu Disiram' : 'Sudah Dirawat';

        $isiData = [
            'id_user'           => $idUser,
            'nama_tanaman'      => $tnama,
            'gambar'            => $namaGambar,
            'jenis_perawatan'   => $tjenis,
            'tanggal_terakhir'  => $ttgl,
            'jadwal_berikutnya' => $tjadwal,
            'status'            => $status
        ];

        $hasil = $db->insert("datatanaman", $isiData);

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
            <h1 class="fs-3">Tambah Tanaman</h1>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">

            <div class="card">

                <div class="card-header">
                    <h3 class="card-title">Masukan Data Tanaman</h3>
                </div>

                <div class="card-body">

                    <?php if (!empty($pesanError)) { ?>
                        <div class="alert alert-danger">
                            <?= htmlspecialchars($pesanError) ?>
                        </div>
                    <?php } ?>

                    <form action="" method="post">

                        <div class="mb-3">
                            <label class="form-label">
                                Nama Tanaman
                            </label>

                            <input type="text"
                                   name="tnama"
                                   class="form-control"
                                   value="<?= htmlspecialchars($_POST['tnama'] ?? '') ?>"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">
                                Jenis Perawatan
                            </label>

                            <?php $jenisNow = $_POST['tjenis'] ?? ''; ?>

                            <select name="tjenis" class="form-select" required>
                                <option value="">-- Pilih Jenis Perawatan --</option>
                                <option value="Penyiraman" <?= $jenisNow === 'Penyiraman' ? 'selected' : '' ?>>Penyiraman</option>
                                <option value="Pemupukan" <?= $jenisNow === 'Pemupukan' ? 'selected' : '' ?>>Pemupukan</option>
                            </select>
                        </div>

                        <div class="row">

                            <div class="col-md-6 mb-3">
                                <label class="form-label">
                                    Tanggal Terakhir Dirawat
                                </label>

                                <input type="date"
                                       name="ttgl"
                                       class="form-control"
                                       value="<?= htmlspecialchars($_POST['ttgl'] ?? $hariIni) ?>"
                                       required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">
                                    Jadwal Perawatan Berikutnya
                                </label>

                                <input type="date"
                                       name="tjadwal"
                                       class="form-control"
                                       value="<?= htmlspecialchars($_POST['tjadwal'] ?? '') ?>"
                                       required>
                            </div>

                        </div>

                        <div class="mb-3">
                            <label class="form-label">
                                Gambar Tanaman
                            </label>

                            <?php $gambarNow = $_POST['tgambar'] ?? ''; ?>

                            <select name="tgambar" id="pilihGambar" class="form-select" onchange="previewGambar(this.value)">
                                <option value="">-- Pilih Gambar Tanaman --</option>
                                <?php foreach ($daftarGambar as $g) { ?>
                                    <option value="<?= htmlspecialchars($g) ?>" <?= $gambarNow === $g ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($g) ?>
                                    </option>
                                <?php } ?>
                            </select>

                            <small class="text-muted">
                                Gambar diambil otomatis dari koleksi yang tersedia
                            </small>
                        </div>

                        <div class="mb-3" id="wadahPreview" style="<?= !empty($gambarNow) ? '' : 'display:none;' ?>">
                            <label class="form-label">Preview Gambar</label><br>
                            <img
                                id="imgPreview"
                                src="<?= !empty($gambarNow) ? '../assets/img2/' . rawurlencode($gambarNow) : '' ?>"
                                style="width:200px; max-height:150px; object-fit:cover;"
                                class="rounded border"
                                alt="Gambar tanaman">
                        </div>

                        <button type="submit"
                                name="csimpan"
                                class="btn btn-success">
                            Simpan
                        </button>

                        <a href="./?page=tanaman"
                           class="btn btn-secondary">
                            Kembali
                        </a>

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
