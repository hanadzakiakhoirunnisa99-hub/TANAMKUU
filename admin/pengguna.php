<?php

// Mengambil kata kunci pencarian
$tcari = trim($_POST['tcari'] ?? '');

// Mengambil pesan dari URL
$pesan = $_GET['pesan'] ?? '';

// Mengambil seluruh pengguna beserta jumlah tanamannya
$sql = "SELECT u.*,
        (SELECT COUNT(*) FROM datatanaman d WHERE d.id_user = u.id_user) AS jumlah
        FROM users u";
$params = [];

if ($tcari !== '') {
    $sql .= " WHERE u.nama LIKE ? OR u.username LIKE ?";
    $params[] = "%" . $tcari . "%";
    $params[] = "%" . $tcari . "%";
}

$sql .= " ORDER BY u.role ASC, u.nama ASC";

$data = $db->sql($sql, $params);

?>

<script>
function konfirmasi(id) {

    if (confirm("Menghapus pengguna juga akan menghapus semua data tanamannya. Yakin?")) {

        window.location.href =
            "./?page=hapus-pengguna&id=" + id;

    }

}
</script>

<main class="app-main">

    <!-- Header -->
    <div class="app-content-header">

        <div class="container-fluid">

            <div class="row">

                <div class="col-sm-6">
                    <h1 class="mb-0 fs-3">Data Pengguna</h1>
                </div>

                <div class="col-sm-6">

                    <nav aria-label="breadcrumb">

                        <ol class="breadcrumb float-sm-end">

                            <li class="breadcrumb-item">
                                <a href="./">Home</a>
                            </li>

                            <li class="breadcrumb-item active">
                                Data Pengguna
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
                                Daftar Pengguna TANAMKU
                            </h3>

                        </div>

                        <div class="card-body">

                            <?php if ($pesan === 'dihapus') { ?>

                                <div class="alert alert-success">
                                    Pengguna berhasil dihapus.
                                </div>

                            <?php } ?>

                            <?php if ($pesan === 'gagal') { ?>

                                <div class="alert alert-danger">
                                    Pengguna tidak dapat dihapus.
                                </div>

                            <?php } ?>

                            <form
                                method="post"
                                action="./?page=pengguna"
                                class="d-flex flex-wrap gap-2 mb-3"
                            >

                                <input
                                    type="text"
                                    name="tcari"
                                    class="form-control"
                                    style="width: 260px;"
                                    placeholder="Cari nama atau username"
                                    value="<?php echo htmlspecialchars($tcari, ENT_QUOTES, 'UTF-8'); ?>"
                                >

                                <button
                                    type="submit"
                                    name="ccari"
                                    class="btn btn-primary"
                                >
                                    <i class="bi bi-search"></i>
                                    Cari
                                </button>

                                <a
                                    href="./?page=pengguna"
                                    class="btn btn-secondary"
                                >
                                    Reset
                                </a>

                            </form>

                            <div class="table-responsive">

                                <table class="table table-striped table-hover table-bordered">

                                    <thead>

                                        <tr>
                                            <th>No</th>
                                            <th>Nama</th>
                                            <th>Username</th>
                                            <th>Role</th>
                                            <th>Jumlah Tanaman</th>
                                            <th>Opsi</th>
                                        </tr>

                                    </thead>

                                    <tbody>

                                        <?php

                                        $n = 0;

                                        foreach ($data as $d) {

                                            $n++;

                                            $id = (int) $d['id_user'];

                                        ?>

                                            <tr>

                                                <td>
                                                    <?php echo $n; ?>
                                                </td>

                                                <td>
                                                    <?php echo htmlspecialchars($d['nama'], ENT_QUOTES, 'UTF-8'); ?>
                                                </td>

                                                <td>
                                                    <?php echo htmlspecialchars($d['username'], ENT_QUOTES, 'UTF-8'); ?>
                                                </td>

                                                <td>

                                                    <?php if ($d['role'] === 'admin') { ?>

                                                        <span class="badge text-bg-danger">Admin</span>

                                                    <?php } else { ?>

                                                        <span class="badge text-bg-primary">User</span>

                                                    <?php } ?>

                                                </td>

                                                <td>
                                                    <?php echo (int) $d['jumlah']; ?>
                                                </td>

                                                <td>

                                                    <?php if ($d['role'] === 'user') { ?>

                                                        <button
                                                            type="button"
                                                            onclick="konfirmasi(<?php echo $id; ?>)"
                                                            class="btn btn-danger btn-sm"
                                                        >
                                                            <i class="bi bi-trash"></i>
                                                            Hapus
                                                        </button>

                                                    <?php } else { ?>

                                                        <span class="text-muted">-</span>

                                                    <?php } ?>

                                                </td>

                                            </tr>

                                        <?php

                                        }

                                        ?>

                                        <?php if ($n == 0) { ?>

                                            <tr>

                                                <td colspan="6" class="text-center">

                                                    Tidak ada data pengguna.

                                                </td>

                                            </tr>

                                        <?php } ?>

                                    </tbody>

                                </table>

                            </div>

                            <div class="mt-2">

                                <?php if ($n > 0) { ?>

                                    Ditampilkan <?php echo $n; ?>
                                    pengguna.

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