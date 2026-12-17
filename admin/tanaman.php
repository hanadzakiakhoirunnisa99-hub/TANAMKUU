<?php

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

// Mengambil kata kunci pencarian dan filter
$tcari   = trim($_POST['tcari'] ?? '');
$fjenis  = $_POST['fjenis'] ?? '';
$fstatus = $_POST['fstatus'] ?? '';

$pesan = $_GET['pesan'] ?? '';

// Mengambil seluruh data tanaman beserta nama pemilik
$sql = "
    SELECT d.*, u.nama AS pemilik
    FROM datatanaman d
    JOIN users u ON d.id_user = u.id_user
    WHERE 1=1
";

$params = [];

if ($tcari !== '') {
    $sql .= " AND d.nama_tanaman LIKE ?";
    $params[] = "%" . $tcari . "%";
}

if (in_array($fjenis, ['Penyiraman', 'Pemupukan'], true)) {
    $sql .= " AND d.jenis_perawatan = ?";
    $params[] = $fjenis;
} else {
    $fjenis = '';
}

if (in_array($fstatus, ['Perlu Disiram', 'Sudah Dirawat'], true)) {
    $sql .= " AND d.status = ?";
    $params[] = $fstatus;
} else {
    $fstatus = '';
}

$sql .= " ORDER BY d.id_tanaman DESC";

$data = $db->sql($sql, $params);

// Menghitung tanaman yang perlu dirawat (pengingat jatuh tempo)
$jumlahPerlu = $db->countWhere("datatanaman", ['status' => 'Perlu Disiram']);

?>

<script>
function konfirmasi(id) {

    if (confirm("Yakin data tanaman ini akan dihapus?")) {

        window.location.href =
            "./?page=hapus-tanaman&id=" + id;

    }

}
</script>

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
                                Data Seluruh Tanaman
                            </h3>

                        </div>

                        <div class="card-body">

                            <?php if ($pesan === 'sukses') { ?>

                                <div class="alert alert-success">
                                    Data tanaman berhasil disimpan.
                                </div>

                            <?php } ?>

                            <?php if ($pesan === 'hapus') { ?>

                                <div class="alert alert-success">
                                    Data tanaman berhasil dihapus.
                                </div>

                            <?php } ?>

                            <?php if ($jumlahPerlu > 0) { ?>

                                <div class="alert alert-danger">
                                    <i class="bi bi-bell-fill"></i>
                                    Ada <b><?= $jumlahPerlu; ?></b> tanaman yang sudah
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
                                        value="<?= htmlspecialchars($tcari, ENT_QUOTES, 'UTF-8'); ?>"
                                    >

                                    <select
                                        name="fjenis"
                                        class="form-select"
                                        style="width: 170px;"
                                    >
                                        <option value="">Semua Perawatan</option>

                                        <option value="Penyiraman"
                                            <?= $fjenis === 'Penyiraman' ? 'selected' : ''; ?>>
                                            Penyiraman
                                        </option>

                                        <option value="Pemupukan"
                                            <?= $fjenis === 'Pemupukan' ? 'selected' : ''; ?>>
                                            Pemupukan
                                        </option>
                                    </select>

                                    <select
                                        name="fstatus"
                                        class="form-select"
                                        style="width: 170px;"
                                    >
                                        <option value="">Semua Status</option>

                                        <option value="Perlu Disiram"
                                            <?= $fstatus === 'Perlu Disiram' ? 'selected' : ''; ?>>
                                            Perlu Disiram
                                        </option>

                                        <option value="Sudah Dirawat"
                                            <?= $fstatus === 'Sudah Dirawat' ? 'selected' : ''; ?>>
                                            Sudah Dirawat
                                        </option>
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
                                            <th>Pemilik</th>
                                            <th>Jenis Perawatan</th>
                                            <th>Terakhir Dirawat</th>
                                            <th>Jadwal Berikutnya</th>
                                            <th>Status</th>
                                            <th>Opsi</th>
                                        </tr>

                                    </thead>

                                    <tbody>

                                        <?php if (!empty($data)): ?>

                                            <?php $no = 1; ?>

                                            <?php foreach ($data as $d): ?>

                                                <?php
                                                $id = (int) $d['id_tanaman'];
                                                $gambar = $d['gambar'] ?? '';
                                                $jatuhTempo = ($d['jadwal_berikutnya'] <= $hariIni);
                                                ?>

                                                <tr>

                                                    <td>
                                                        <?= $no++; ?>
                                                    </td>

                                                    <td>
                                                        <?= htmlspecialchars($d['nama_tanaman']); ?>
                                                    </td>

                                                    <td class="text-center">

                                                        <?php if (!empty($gambar)): ?>

                                                            <img
                                                                src="../assets/img2/<?= rawurlencode($gambar); ?>"
                                                                alt="Gambar Tanaman"
                                                                style="width:100px;height:70px;object-fit:cover;border-radius:5px;"
                                                            >

                                                        <?php else: ?>

                                                            <span class="text-muted">
                                                                Tidak ada gambar
                                                            </span>

                                                        <?php endif; ?>

                                                    </td>

                                                    <td>
                                                        <?= htmlspecialchars($d['pemilik']); ?>
                                                    </td>

                                                    <td>
                                                        <?= htmlspecialchars($d['jenis_perawatan']); ?>
                                                    </td>

                                                    <td>
                                                        <?= date(
                                                            'd-m-Y',
                                                            strtotime($d['tanggal_terakhir'])
                                                        ); ?>
                                                    </td>

                                                    <td>
                                                        <?= date(
                                                            'd-m-Y',
                                                            strtotime($d['jadwal_berikutnya'])
                                                        ); ?>
                                                    </td>

                                                    <td>

                                                        <?php if ($jatuhTempo || $d['status'] === 'Perlu Disiram'): ?>

                                                            <span class="badge text-bg-danger">
                                                                Perlu Disiram
                                                            </span>

                                                        <?php else: ?>

                                                            <span class="badge text-bg-success">
                                                                Sudah Dirawat
                                                            </span>

                                                        <?php endif; ?>

                                                    </td>

                                                    <td>

                                                        <a
                                                            href="./?page=tambah-tanaman&id=<?= $id; ?>"
                                                            class="btn btn-warning btn-sm"
                                                        >
                                                            <i class="bi bi-pencil-square"></i>
                                                            Edit
                                                        </a>

                                                        <button
                                                            type="button"
                                                            onclick="konfirmasi(<?= $id; ?>)"
                                                            class="btn btn-danger btn-sm"
                                                        >
                                                            <i class="bi bi-trash"></i>
                                                            Hapus
                                                        </button>

                                                    </td>

                                                </tr>

                                            <?php endforeach; ?>

                                        <?php else: ?>

                                            <tr>
                                                <td colspan="9" class="text-center">
                                                    Tidak ada data tanaman.
                                                </td>
                                            </tr>

                                        <?php endif; ?>

                                    </tbody>

                                </table>

                            </div>

                            <div class="mt-2">
                                Ditampilkan <?= count($data); ?> data tanaman.
                            </div>

                        </div>

                        <div class="card-footer"></div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</main>