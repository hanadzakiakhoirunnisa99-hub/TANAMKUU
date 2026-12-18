<?php

$p = $_GET['page'] ?? '';

switch ($p) {

    //data tanaman
    case 'tanaman':
        require_once 'tanaman.php';
        break;

    // tambah tanaman
    case 'tambah-tanaman':
        require_once 'form-tanaman.php';
        break;

    //tandai selesai dirawat
    case 'tandai-tanaman':
        require_once 'tandai-tanaman.php';
        break;

    //penyiraman, pemupukan, perlu dirawat
    case 'perawatan':
        require_once 'perawatan.php';
        break;

    // dashboard
    default:
        require_once 'dashboard.php';
        break;
}
?>
