
<?php

session_start();

// Ambil data daripada borang
$nama = $_POST['nama'] ?? '';
$no_pendaftaran = $_POST['no_pendaftaran'] ?? '';
$kelas = $_POST['kelas'] ?? '';
$tarikh_cuti = $_POST['tarikh_cuti'] ?? '';
$sebab = $_POST['sebab'] ?? '';

// Simpan data dalam Session
$_SESSION['permohonan'] = [
    'nama' => $nama,
    'no_pendaftaran' => $no_pendaftaran,
    'kelas' => $kelas,
    'tarikh_cuti' => $tarikh_cuti,
    'sebab' => $sebab
];



?>
