
<?php
session_start();

// Kenal pasti butang yang ditekan
$paparan = $_GET['paparan'] ?? '';

$berjaya = isset($_GET['status']) &&
           $_GET['status'] === 'success';

$data = [];
$mesej = '';

// Fungsi keselamatan
function papar($teks)
{
    return htmlspecialchars($teks ?? '', ENT_QUOTES, 'UTF-8');
}

// SESSION
if ($paparan === 'session') {

    $data = $_SESSION['permohonan'] ?? [];

    if (empty($data)) {
        $mesej = "Tiada data Session dijumpai.";
    }
}

// COOKIES
elseif ($paparan === 'cookies') {

    $data = json_decode($_COOKIE['permohonan'] ?? '', true) ?? [];

    if (empty($data)) {
        $mesej = "Tiada data Cookies dijumpai.";
    }
}

// MYSQL
elseif ($paparan === 'mysql') {

    $conn = new mysqli("localhost", "root", "", "db_permohonan");

    if ($conn->connect_error) {

        $mesej = "Sambungan MySQL gagal.";

    } else {

        $no = $_SESSION['permohonan']['no_pendaftaran']
              ?? '';

        if ($no !== '') {

            $stmt = $conn->prepare(
                "SELECT nama, no_pendaftaran, kelas,
                        tarikh_cuti, sebab
                 FROM permohonan
                 WHERE no_pendaftaran = ?
                 LIMIT 1"
            );

            $stmt->bind_param("s", $no);
            $stmt->execute();

            $result = $stmt->get_result();
            $data = $result->fetch_assoc() ?? [];

            $stmt->close();

            if (empty($data)) {
                $mesej = "Tiada rekod MySQL dijumpai.";
            }

        } else {

            $mesej = "Sila hantar borang terlebih dahulu.";

        }

        $conn->close();
    }
}

?>

<!DOCTYPE html>
<html lang="ms">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Borang Permohonan Cuti</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-4">

    <!-- BUTANG DI BAHAGIAN ATAS -->
    <div class="d-flex justify-content-end gap-2 mb-3">

        <a href="index.php?paparan=session"
           class="btn btn-primary">
            Session
        </a>

        <a href="index.php?paparan=cookies"
           class="btn btn-warning">
            Cookies
        </a>

        <a href="index.php?paparan=mysql"
           class="btn btn-success">
            MySQL
        </a>

    </div>

    <!-- MESEJ BERJAYA -->
    <?php if ($berjaya): ?>

        <div class="alert alert-success text-center">
            <strong>Permohonan Berjaya!</strong>
            Maklumat anda telah berjaya disimpan.
        </div>

    <?php endif; ?>


    <!-- KOTAK PAPARAN DATA -->
    <?php if ($paparan !== ''): ?>

        <div class="card shadow-sm mb-4">

            <div class="card-body">

                <h5 class="text-center fw-bold mb-3">
                    Maklumat <?= papar(ucfirst($paparan)); ?>
                </h5>

                <hr>

                <?php if (!empty($data)): ?>

                    <p>
                        <strong>Nama:</strong>
                        <?= papar($data['nama'] ?? ''); ?>
                    </p>

                    <p>
                        <strong>No. Pendaftaran:</strong>
                        <?= papar($data['no_pendaftaran'] ?? ''); ?>
                    </p>

                    <p>
                        <strong>Kelas:</strong>
                        <?= papar($data['kelas'] ?? ''); ?>
                    </p>

                    <p>
                        <strong>Tarikh Cuti:</strong>
                        <?= papar($data['tarikh_cuti'] ?? ''); ?>
                    </p>

                    <p>
                        <strong>Sebab Permohonan:</strong>
                        <?= papar($data['sebab'] ?? ''); ?>
                    </p>

                <?php else: ?>

                    <p class="text-danger text-center">
                        <?= papar($mesej); ?>
                    </p>

                <?php endif; ?>

            </div>

        </div>

    <?php endif; ?>


    <!-- TAJUK DAN BORANG -->
    <?php require 'borang.view.php'; ?>

</div>

</body>
</html>
