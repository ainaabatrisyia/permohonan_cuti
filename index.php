
<?php

session_start();

// Semak status permohonan
$berjaya = (
    isset($_GET['status']) &&
    $_GET['status'] === 'success' &&
    isset($_SESSION['permohonan'])
);

// Ambil data permohonan
$data = $_SESSION['permohonan'] ?? [];

// Paparkan data dengan selamat
function papar($maklumat) {
    return htmlspecialchars($maklumat, ENT_QUOTES, 'UTF-8');
}

// Panggil fail interface
require 'borang.view.php';

?>
