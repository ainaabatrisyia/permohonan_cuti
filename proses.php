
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

// Simpan data dalam Cookies selama 30 hari
$cookieData = [
    'nama' => $nama,
    'no_pendaftaran' => $no_pendaftaran,
    'kelas' => $kelas,
    'tarikh_cuti' => $tarikh_cuti,
    'sebab' => $sebab
];

setcookie(
    'permohonan',
    json_encode($cookieData),
    time() + (86400 * 30),
    '/'
);
$conn = new mysqli("localhost", "root", "", "db_permohonan");

if ($conn->connect_error) {
    die("Sambungan MySQL gagal: " . $conn->connect_error);
}
$sql = "INSERT INTO permohonan 
(nama, no_pendaftaran, kelas, tarikh_cuti, sebab)
VALUES 
('$nama', '$no_pendaftaran', '$kelas', '$tarikh_cuti', '$sebab')";

if ($conn->query($sql) === TRUE) {
    echo "Data berjaya disimpan!";
} else {
    echo "Ralat: " . $conn->error;
}

$conn->close();

?>
