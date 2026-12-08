
<?php

session_start();

// Ambil data daripada borang
$nama = $_POST['nama'] ?? '';
$no_pendaftaran = $_POST['no_pendaftaran'] ?? '';
$kelas = $_POST['kelas'] ?? '';
$tarikh_cuti = $_POST['tarikh_cuti'] ?? '';
$sebab = $_POST['sebab'] ?? '';


?>
