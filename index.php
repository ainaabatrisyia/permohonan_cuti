
<?php
session_start();

$ralat = $_SESSION['ralat'] ?? [];
$old = $_SESSION['old'] ?? [];

unset($_SESSION['ralat'], $_SESSION['old']);

function nilai($nama, $old) {
    return htmlspecialchars($old[$nama] ?? '');
}
?>

<!DOCTYPE html>
<html lang="ms">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Borang Permohonan Cuti</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow">
        <div class="card-body p-4">

            <h3 class="text-center mb-4">
                BORANG PERMOHONAN CUTI
            </h3>

            <form action="proses.php" method="POST">

                <!-- Nama Penuh -->
                <div class="mb-3">
                    <label class="form-label">
                        Nama Penuh <span class="text-danger">*</span>
                    </label>

                    <input type="text" name="nama"
                    class="form-control"
                    placeholder="Masukkan nama penuh"
                    value="<?= nilai('nama', $old) ?>">

                    <small class="text-danger">
                        <?= $ralat['nama'] ?? '' ?>
                    </small>
                </div>

                <!-- Nombor IC -->
                <div class="mb-3">
                    <label class="form-label">
                        Nombor Kad Pengenalan
                        <span class="text-danger">*</span>
                    </label>

                    <input type="text" name="ic"
                    class="form-control"
                    placeholder="Contoh: 060101080000"
                    maxlength="12"
                    value="<?= nilai('ic', $old) ?>">

                    <small class="text-danger">
                        <?= $ralat['ic'] ?? '' ?>
                    </small>
                </div>

                <!-- Kelas -->
                <div class="mb-3">
                    <label class="form-label">
                        Kelas <span class="text-danger">*</span>
                    </label>

                    <input type="text" name="kelas"
                    class="form-control"
                    placeholder="Contoh: DIT4C"
                    value="<?= nilai('kelas', $old) ?>">

                    <small class="text-danger">
                        <?= $ralat['kelas'] ?? '' ?>
                    </small>
                </div>

                <!-- Tarikh Mula -->
                <div class="mb-3">
                    <label class="form-label">
                        Tarikh Mula Cuti
                        <span class="text-danger">*</span>
                    </label>

                    <input type="date" name="tarikh_mula"
                    class="form-control"
                    value="<?= nilai('tarikh_mula', $old) ?>">

                    <small class="text-danger">
                        <?= $ralat['tarikh_mula'] ?? '' ?>
                    </small>
                </div>

                <!-- Tarikh Akhir -->
                <div class="mb-3">
                    <label class="form-label">
                        Tarikh Akhir Cuti
                        <span class="text-danger">*</span>
                    </label>

                    <input type="date" name="tarikh_akhir"
                    class="form-control"
                    value="<?= nilai('tarikh_akhir', $old) ?>">

                    <small class="text-danger">
                        <?= $ralat['tarikh_akhir'] ?? '' ?>
                    </small>
                </div>

                <!-- Sebab Permohonan -->
                <div class="mb-3">
                    <label class="form-label">
                        Sebab Permohonan
                        <span class="text-danger">*</span>
                    </label>

                    <textarea name="sebab"
                    class="form-control" rows="3"
                    placeholder="Nyatakan sebab permohonan cuti"><?= nilai('sebab', $old) ?></textarea>

                    <small class="text-danger">
                        <?= $ralat['sebab'] ?? '' ?>
                    </small>
                </div>

                <!-- Button -->
                <div class="text-center mt-4">

                    <button type="submit" name="kaedah"
                    value="session" class="btn btn-primary">
                        Session
                    </button>

                    <button type="submit" name="kaedah"
                    value="cookies" class="btn btn-success">
                        Cookies
                    </button>

                    <button type="submit" name="kaedah"
                    value="mysql" class="btn btn-warning">
                        MySQL
                    </button>

                    <br><br>

                    <button type="submit" name="kaedah"
                    value="session" class="btn btn-primary px-5">
                        SUBMIT
                    </button>

                </div>

            </form>

        </div>
    </div>

    <!-- Paparan Maklumat -->
    <?php if (isset($_SESSION['paparan'])): ?>

    <div class="card shadow mt-4 mb-5">
        <div class="card-body">

            <h4 class="text-center mb-3">
                MAKLUMAT PERMOHONAN CUTI
            </h4>

            <?php foreach ($_SESSION['paparan'] as $label => $value): ?>

                <p>
                    <strong><?= htmlspecialchars($label) ?>:</strong>
                    <?= htmlspecialchars($value) ?>
                </p>

            <?php endforeach; ?>

        </div>
    </div>

    <?php unset($_SESSION['paparan']); ?>
    <?php endif; ?>

</div>

</body>
</html>
