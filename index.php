
<?php

session_start();

// Semak status permohonan
$berjaya = isset($_GET['status']) && $_GET['status'] === 'success';

// Ambil data daripada Session
$data = $_SESSION['permohonan'] ?? [
    'nama' => '',
    'no_pendaftaran' => '',
    'kelas' => '',
    'tarikh_cuti' => '',
    'sebab' => ''
];

// Fungsi keselamatan paparan
function papar($teks)
{
    return htmlspecialchars($teks ?? '', ENT_QUOTES, 'UTF-8');
}

// Paparkan borang atau permohonan berjaya
require 'borang.view.php';

?>
