<?php

$idUser = (int) $_SESSION['id_user'];
$hariIni = date('Y-m-d');

// Pembaruan status otomatis: jadwal yang sudah jatuh tempo menjadi "Perlu Disiram"
$semuaTanaman = $db->getWhere("datatanaman", ['id_user' => $idUser]);

foreach ($semuaTanaman as $t) {
    if ($t['jadwal_berikutnya'] <= $hariIni && $t['status'] !== 'Perlu Disiram') {
        $db->save(
            "datatanaman",
            ['status' => 'Perlu Disiram'],
            ['id_tanaman' => $t['id_tanaman'], 'id_user' => $idUser]
        );
    }
}

// Mengambil kata kunci pencarian dan filter
$tcari   = trim($_POST['tcari'] ?? '');
$fjenis  = $_POST['fjenis'] ?? '';
$fstatus = $_POST['fstatus'] ?? '';

// Mengambil pesan dari URL
$pesan = $_GET['pesan'] ?? '';

// Mengambil data tanaman milik user yang login
$sql = "SELECT * FROM datatanaman WHERE id_user = ?";
$params = [$idUser];

if ($tcari !== '') {
    $sql .= " AND nama_tanaman LIKE ?";
    $params[] = "%" . $tcari . "%";
}

if (in_array($fjenis, ['Penyiraman', 'Pemupukan'], true)) {
    $sql .= " AND jenis_perawatan = ?";
    $params[] = $fjenis;
} else {
    $fjenis = '';
}

if (in_array($fstatus, ['Perlu Disiram', 'Sudah Dirawat'], true)) {
    $sql .= " AND status = ?";
    $params[] = $fstatus;
} else {
    $fstatus = '';
}

$sql .= " ORDER BY jadwal_berikutnya ASC";

$data = $db->sql($sql, $params);

// Menghitung tanaman yang perlu dirawat (untuk pengingat)
$jumlahPerlu = $db->countWhere("datatanaman", [
    'id_user' => $idUser,
    'status'  => 'Perlu Disiram'
]);

?>

<main class="app-main">

    <!-- Header -->
    <div class="app-content-header">

        <div class="container-fluid">

            <div class="row">

                <div class="col-sm-6">
                    <h1 class="mb-0 fs-3">Data Tanaman</h1>
                </div>

                <div class="col-sm-6">

                    <nav aria-label="breadcrumb">

                        <ol class="breadcrumb float-sm-end">

                            <li class="breadcrumb-item">
                                <a href="./">Home</a>
                            </li>

                            <li class="breadcrumb-item active">
                                Data Tanaman
                            </li>

                        </ol>

                    </nav>

                </div>

            </div>

        </div>

    </div>

    <!-- Content -->
    <div class="app-content">

        <div class="container-fluid">

            <div class="row">

                <div class="col-12">

                    <div class="card">

                        <div class="card-header">

                            <h3 class="card-title">
                                Jadwal Perawatan Tanaman
                            </h3>

                        </div>

                        <div class="card-body">

                            <?php if ($pesan === 'sukses') { ?>

                                <div class="alert alert-success">
                                    Data tanaman berhasil disimpan.
                                </div>

                            <?php } ?>

                            <?php if ($pesan === 'dirawat') { ?>

                                <div class="alert alert-success">
                                    Perawatan tanaman selesai. Jadwal berikutnya sudah diperbarui
                                </div>

                            <?php } ?>

                            <?php if ($jumlahPerlu > 0) { ?>

                                <div class="alert alert-danger">
                                    <i class="bi bi-bell-fill"></i>
                                    Ada <b><?php echo $jumlahPerlu; ?></b> tanaman yang sudah
                                    jatuh tempo dan perlu dirawat.
                                </div>

                            <?php } ?>

                            <div class="d-flex flex-wrap gap-2 mb-3">

                                <a
                                    href="./?page=tambah-tanaman"
                                    class="btn btn-primary"
                                >
                                    <i class="bi bi-plus-circle"></i>
                                    Tambah Tanaman
                                </a>

                                <form
                                    method="post"
                                    action="./?page=tanaman"
                                    class="d-flex flex-wrap gap-2"
                                >

                                    <input
                                        type="text"
                                        name="tcari"
                                        class="form-control"
                                        style="width: 200px;"
                                        placeholder="Cari nama tanaman"
                                        value="<?php echo htmlspecialchars($tcari, ENT_QUOTES, 'UTF-8'); ?>"
                                    >

                                    <select
                                        name="fjenis"
                                        class="form-select"
                                        style="width: 170px;"
                                    >
                                        <option value="">Semua Perawatan</option>
                                        <option value="Penyiraman" <?php echo $fjenis === 'Penyiraman' ? 'selected' : ''; ?>>Penyiraman</option>
                                        <option value="Pemupukan" <?php echo $fjenis === 'Pemupukan' ? 'selected' : ''; ?>>Pemupukan</option>
                                    </select>

                                    <select
                                        name="fstatus"
                                        class="form-select"
                                        style="width: 170px;"
                                    >
                                        <option value="">Semua Status</option>
                                        <option value="Perlu Disiram" <?php echo $fstatus === 'Perlu Disiram' ? 'selected' : ''; ?>>Perlu Disiram</option>
                                        <option value="Sudah Dirawat" <?php echo $fstatus === 'Sudah Dirawat' ? 'selected' : ''; ?>>Sudah Dirawat</option>
                                    </select>

                                    <button
                                        type="submit"
                                        name="ccari"
                                        class="btn btn-secondary"
                                    >
                                        <i class="bi bi-search"></i>
                                        Cari
                                    </button>

                                </form>

                            </div>

                            <div class="table-responsive">

                                <table class="table table-striped table-hover table-bordered">

                                    <thead>

                                        <tr>
                                            <th>No</th>
                                            <th>Nama Tanaman</th>
                                            <th>Gambar</th>
                                            <th>Jenis Perawatan</th>
                                            <th>Terakhir Dirawat</th>
                                            <th>Jadwal Berikutnya</th>
                                            <th>Status</th>
                                            <th>Opsi</th>
                                        </tr>

                                    </thead>

                                    <tbody>

                                        <?php

                                        $n = 0;

                                        foreach ($data as $d) {

                                            $n++;

                                            $id = (int) $d['id_tanaman'];

                                            $nama = htmlspecialchars(
                                                $d['nama_tanaman'],
                                                ENT_QUOTES,
                                                'UTF-8'
                                            );

                                            $jenis = htmlspecialchars(
                                                $d['jenis_perawatan'],
                                                ENT_QUOTES,
                                                'UTF-8'
                                            );

                                            $gambar = $d['gambar'] ?? '';

                                            $jatuhTempo = ($d['jadwal_berikutnya'] <= $hariIni);

                                        ?>

                                            <tr>

                                                <td>
                                                    <?php echo $n; ?>
                                                </td>

                                                <td>
                                                    <?php echo $nama; ?>
                                                </td>

                                                <!-- Kolom Gambar -->
                                                <td class="text-center">

                                                    <?php if (!empty($gambar)) { ?>

                                                        <img
                                                            src="../assets/img2/<?php echo rawurlencode($gambar); ?>"
                                                            alt="Gambar Tanaman"
                                                            style="
                                                                width: 100px;
                                                                height: 70px;
                                                                object-fit: cover;
                                                                border-radius: 5px;
                                                            "
                                                        >

                                                    <?php } else { ?>

                                                        <span class="text-muted">
                                                            Tidak ada gambar
                                                        </span>

                                                    <?php } ?>

                                                </td>

                                                <td>
                                                    <?php echo $jenis; ?>
                                                </td>

                                                <td>
                                                    <?php echo date('d-m-Y', strtotime($d['tanggal_terakhir'])); ?>
                                                </td>

                                                <td>
                                                    <?php echo date('d-m-Y', strtotime($d['jadwal_berikutnya'])); ?>
                                                </td>

                                                <!-- Penanda jatuh tempo otomatis -->
                                                <td>

                                                    <?php if ($jatuhTempo) { ?>

                                                        <span class="badge text-bg-danger">
                                                            Perlu Disiram
                                                        </span>

                                                    <?php } else { ?>

                                                        <span class="badge text-bg-success">
                                                            Sudah Dirawat
                                                        </span>

                                                    <?php } ?>

                                                </td>

                                                <td>

                                                    <a
                                                        href="./?page=tandai-tanaman&id=<?php echo $id; ?>"
                                                        class="btn btn-success btn-sm"
                                                    >
                                                        <i class="bi bi-check-circle"></i>
                                                        Selesai
                                                    </a>

                                                </td>

                                            </tr>

                                        <?php

                                        }

                                        ?>

                                        <?php if ($n == 0) { ?>

                                            <tr>

                                                <td colspan="8" class="text-center">

                                                    Tidak ada data tanaman.

                                                </td>

                                            </tr>

                                        <?php } ?>

                                    </tbody>

                                </table>

                            </div>

                            <div class="mt-2">

                                <?php if ($n > 0) { ?>

                                    <?php if ($tcari !== '' || $fjenis !== '' || $fstatus !== '') { ?>

                                        Ditampilkan <?php echo $n; ?>
                                        data sesuai pencarian.

                                    <?php } else { ?>

                                        Ditampilkan <?php echo $n; ?>
                                        data tanaman.

                                    <?php } ?>

                                <?php } ?>

                            </div>

                        </div>

                        <div class="card-footer"></div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</main>
