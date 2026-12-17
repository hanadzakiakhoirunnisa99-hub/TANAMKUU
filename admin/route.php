<?php

$p = $_GET['page'] ?? '';

switch ($p) {

    // Halaman data tanaman
    case 'tanaman':

        require_once 'tanaman.php';

        break;

       // Form tambah dan edit tanaman
    case 'tambah-tanaman':

        require_once 'form-tanaman.php';

        break;
        
    // Proses hapus tanaman
    case 'hapus-tanaman':

        require_once 'del-tanaman.php';

        break;

    // Halaman kategori tanaman
    case 'perawatan':
        
        require_once 'perawatan.php';

        break;

    // Halaman data pengguna
    case 'pengguna':

        require_once 'pengguna.php';

        break;

    // Proses hapus pengguna
    case 'hapus-pengguna':

        require_once 'del-pengguna.php';

        break;


    // Halaman dashboard
    default:

        require_once 'dashboard.php';

        break;
}

?>