
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Borang Permohonan Cuti</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

<?php if ($berjaya): ?>

    <div class="card shadow-sm mx-auto" style="max-width: 600px;">
        <div class="card-body text-center p-4">

            <h2 class="text-success fw-bold">
                Permohonan Berjaya!
            </h2>

            <p>Terima kasih kerana membuat permohonan.</p>

            <hr>

            <p><strong>Nama:</strong> <?= papar($data['nama']); ?></p>

            <p><strong>No. Pendaftaran:</strong> <?= papar($data['no_pendaftaran']); ?></p>

            <p><strong>Kelas:</strong> <?= papar($data['kelas']); ?></p>

            <p><strong>Tarikh Cuti:</strong> <?= papar($data['tarikh_cuti']); ?></p>

            <p><strong>Sebab Permohonan:</strong> <?= papar($data['sebab']); ?></p>

            <hr>

            <a href="index.php" class="btn btn-primary">
                Kembali ke Borang
            </a>

        </div>
    </div>

<?php else: ?>

    <div class="d-flex justify-content-end gap-2 mb-4">
        <button type="button" class="btn btn-primary">Session</button>
        <button type="button" class="btn btn-secondary">Cookies</button>
        <button type="button" class="btn btn-success">MySQL</button>
    </div>

    <form action="proses.php" method="POST">

        <h2 class="text-center mb-4">
            Borang Permohonan Cuti
        </h2>

        <div class="mb-3">
            <label class="form-label">Nama Pemohon</label>
            <input type="text" name="nama" class="form-control"
                   placeholder="Masukkan nama pemohon" required>
        </div>

        <div class="mb-3">
            <label class="form-label">No. Pendaftaran</label>
            <input type="text" name="no_pendaftaran" class="form-control"
                   placeholder="Masukkan nombor pendaftaran" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Kelas</label>
            <input type="text" name="kelas" class="form-control"
                   placeholder="Contoh: DIT4C" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Tarikh Cuti</label>
            <input type="date" name="tarikh_cuti" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Sebab Permohonan</label>
            <textarea name="sebab" class="form-control" rows="4"
                      placeholder="Nyatakan sebab permohonan cuti" required></textarea>
        </div>

        <div class="d-grid">
            <button type="submit" class="btn btn-primary">
                Submit
            </button>
        </div>

    </form>

<?php endif; ?>

</div>

</body>
</html>
