<?php

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id > 0) {

    $hasil = $db->del("datatanaman", [
        'id_tanaman' => $id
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