<?php

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id > 0 && $id !== (int) $_SESSION['id_user']) {

    $u = $db->get("users", ['id_user' => $id]);

    // Hanya pengguna dengan role user yang boleh dihapus
    if ($u && $u['role'] === 'user') {

        // Hapus file gambar milik pengguna
        $folderGambar = __DIR__ . '/../assets/img2/';

        $tanaman = $db->getWhere("datatanaman", ['id_user' => $id]);

        foreach ($tanaman as $t) {

            if (!empty($t['gambar'])) {

                $file = $folderGambar . basename($t['gambar']);

                if (is_file($file)) {
                    unlink($file);
                }
            }
        }

        // Data tanaman ikut terhapus (ON DELETE CASCADE)
        $db->del("users", ['id_user' => $id]);

        echo "<script>
            window.location.href = './?page=pengguna&pesan=dihapus';
        </script>";

        exit;
    }
}

echo "<script>
    window.location.href = './?page=pengguna&pesan=gagal';
</script>";

exit;

?>