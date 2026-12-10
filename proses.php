
<?php

session_start();

// Sambungan MySQL
$conn = new mysqli("localhost", "root", "", "db_permohonan");

if ($conn->connect_error) {
    die("Sambungan MySQL gagal: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

// Proses apabila borang dihantar
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Ambil data daripada borang
    $nama = trim($_POST['nama'] ?? '');
    $no_pendaftaran = trim($_POST['no_pendaftaran'] ?? '');
    $kelas = trim($_POST['kelas'] ?? '');
    $tarikh_cuti = $_POST['tarikh_cuti'] ?? '';
    $sebab = trim($_POST['sebab'] ?? '');

    // Semak input
    if (
        $nama === '' ||
        $no_pendaftaran === '' ||
        $kelas === '' ||
        $tarikh_cuti === '' ||
        $sebab === ''
    ) {
        die("Sila lengkapkan semua maklumat.");
    }

    // Simpan dalam Session
    $_SESSION['permohonan'] = [
        'nama' => $nama,
        'no_pendaftaran' => $no_pendaftaran,
        'kelas' => $kelas,
        'tarikh_cuti' => $tarikh_cuti,
        'sebab' => $sebab
    ];

    // Simpan dalam Cookies selama 30 hari
    setcookie(
        'permohonan',
        json_encode($_SESSION['permohonan']),
        time() + (86400 * 30),
        '/'
    );

    // INSERT data ke MySQL
    $stmt = $conn->prepare(
        "INSERT INTO permohonan
        (nama, no_pendaftaran, kelas, tarikh_cuti, sebab)
        VALUES (?, ?, ?, ?, ?)"
    );

    $stmt->bind_param(
        "sssss",
        $nama,
        $no_pendaftaran,
        $kelas,
        $tarikh_cuti,
        $sebab
    );

    if (!$stmt->execute()) {
        die("Gagal menyimpan data: " . $stmt->error);
    }

    $stmt->close();
    $conn->close();

    // Redirect ke index.php
    header("Location: index.php?status=success");
    exit;
}

$conn->close();

header("Location: index.php");
exit;

?>
