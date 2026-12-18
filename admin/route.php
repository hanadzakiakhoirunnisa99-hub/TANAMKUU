<?php

$p = $_GET['page'] ?? '';

switch ($p) {

    // data tanaman
    case 'tanaman':

        require_once 'tanaman.php';

        break;

       //tambah dan edit tanaman
    case 'tambah-tanaman':

        require_once 'form-tanaman.php';

        break;
        
    //hapus tanaman
    case 'hapus-tanaman':

        require_once 'del-tanaman.php';

        break;

    // perawatan tanaman
    case 'perawatan':
        
        require_once 'perawatan.php';

        break;

    //data pengguna
    case 'pengguna':

        require_once 'pengguna.php';

        break;

    //hapus pengguna
    case 'hapus-pengguna':

        require_once 'del-pengguna.php';

        break;


    //dashboard
    default:

        require_once 'dashboard.php';

        break;
}

?>