<?php

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$idUser = (int) $_SESSION['id_user'];

if ($id > 0) {

    // Hanya boleh menghapus tanaman milik sendiri
    $db->del("datatanaman", [
        'id_tanaman' => $id,
        'id_user'    => $idUser
    ]);

    echo "<script>
        window.location.href = './?page=tanaman&pesan=hapus';
    </script>";

    exit;

} else {

    echo "<script>
        alert('ID tanaman tidak valid');
        window.location.href = './?page=tanaman';
    </script>";

    exit;

}

?>
