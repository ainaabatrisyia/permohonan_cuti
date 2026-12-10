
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

    // Simpan data dalam MySQL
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

    // Paparkan halaman berjaya
    header("Location: proses.php?status=success");
    exit;
}

$conn->close();

// Semak status permohonan
if (
    !isset($_GET['status']) ||
    $_GET['status'] !== 'success' ||
    !isset($_SESSION['permohonan'])
) {
    header("Location: index.php");
    exit;
}

// Ambil data Session
$data = $_SESSION['permohonan'];

function papar($maklumat) {
    return htmlspecialchars($maklumat, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="ms">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Permohonan Berjaya</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow-sm mx-auto"
         style="max-width: 600px;">

        <div class="card-body text-center p-4">

            <h2 class="text-success fw-bold">
                Permohonan Berjaya!
            </h2>

            <p>
                Terima kasih kerana membuat permohonan.
            </p>

            <hr>

            <div class="text-center">

                <p>
                    <strong>Nama:</strong>
                    <?= papar($data['nama']); ?>
                </p>

                <p>
                    <strong>No. Pendaftaran:</strong>
                    <?= papar($data['no_pendaftaran']); ?>
                </p>

                <p>
                    <strong>Kelas:</strong>
                    <?= papar($data['kelas']); ?>
                </p>

                <p>
                    <strong>Tarikh Cuti:</strong>
                    <?= papar($data['tarikh_cuti']); ?>
                </p>

                <p>
                    <strong>Sebab Permohonan:</strong>
                    <?= papar($data['sebab']); ?>
                </p>

            </div>

            <hr>

            <a href="index.php" class="btn btn-primary">
                Kembali ke Borang
            </a>

        </div>

    </div>

</div>

</body>
</html>
