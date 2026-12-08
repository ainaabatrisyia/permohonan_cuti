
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
    $cookieData = $_SESSION['permohonan'];

    setcookie(
        'permohonan',
        json_encode($cookieData),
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

    $stmt->execute();
    $stmt->close();

    // Redirect untuk mengelakkan penghantaran semula apabila refresh
    header("Location: proses.php?status=success");
    exit;
}

// SELECT data daripada MySQL
$sql = "SELECT * FROM permohonan";
$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <title>Senarai Permohonan Cuti</title>
</head>
<body>

<?php
if (isset($_GET['status']) && $_GET['status'] === 'success') {
    echo "<p>Data berjaya disimpan!</p>";
}
?>

<h2>Senarai Permohonan Cuti</h2>

<table border="1" cellpadding="10">

<tr>
    <th>Nama</th>
    <th>No Pendaftaran</th>
    <th>Kelas</th>
    <th>Tarikh Cuti</th>
    <th>Sebab</th>
</tr>

<?php

if ($result->num_rows > 0) {

    while ($row = $result->fetch_assoc()) {

        echo "<tr>";

        echo "<td>" . htmlspecialchars($row['nama']) . "</td>";
        echo "<td>" . htmlspecialchars($row['no_pendaftaran']) . "</td>";
        echo "<td>" . htmlspecialchars($row['kelas']) . "</td>";
        echo "<td>" . htmlspecialchars($row['tarikh_cuti']) . "</td>";
        echo "<td>" . htmlspecialchars($row['sebab']) . "</td>";

        echo "</tr>";
    }

} else {

    echo "<tr><td colspan='5'>Tiada rekod permohonan.</td></tr>";

}

$conn->close();

?>

</table>

<br>

<a href="index.php">Kembali ke Borang Permohonan</a>

</body>
</html>
