<?php

$p = $_GET['page'] ?? '';

switch ($p) {

    // Halaman data tanaman
    case 'tanaman':
        require_once 'tanaman.php';
        break;

    // Form tambah tanaman
    case 'tambah-tanaman':
        require_once 'form-tanaman.php';
        break;

    // Proses tandai selesai dirawat
    case 'tandai-tanaman':
        require_once 'tandai-tanaman.php';
        break;

    // Halaman perawatan tanaman (penyiraman, pemupukan, perlu dirawat)
    case 'perawatan':
        require_once 'perawatan.php';
        break;

    // Halaman dashboard
    default:
        require_once 'dashboard.php';
        break;
}
?>
