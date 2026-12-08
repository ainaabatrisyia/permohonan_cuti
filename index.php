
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

    <div class="d-flex justify-content-end gap-2 mb-4">
        <button type="button" class="btn btn-primary">Session</button>
        <button type="button" class="btn btn-success">Cookies</button>
        <button type="button" class="btn btn-warning">MySQL</button>
    </div>

    <div class="card shadow">
        <div class="card-body p-4">

            <h3 class="text-center mb-4">
                BORANG PERMOHONAN CUTI
            </h3>

            <form action="proses.php" method="POST">

                <div class="mb-3">
                    <label class="form-label">
                        Nama Penuh <span class="text-danger">*</span>
                    </label>
                    <input type="text" name="nama" class="form-control"
                           placeholder="Masukkan nama penuh">
                </div>

                <div class="mb-3">
                    <label class="form-label">
                        Nombor Kad Pengenalan <span class="text-danger">*</span>
                    </label>
                    <input type="text" name="ic" class="form-control"
                           placeholder="Contoh: 060101080000">
                </div>

                <div class="mb-3">
                    <label class="form-label">
                        Kelas <span class="text-danger">*</span>
                    </label>
                    <input type="text" name="kelas" class="form-control"
                           placeholder="Contoh: DIT4C">
                </div>

                <div class="mb-3">
                    <label class="form-label">
                        Tarikh Mula Cuti <span class="text-danger">*</span>
                    </label>
                    <input type="date" name="tarikh_mula" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">
                        Tarikh Akhir Cuti <span class="text-danger">*</span>
                    </label>
                    <input type="date" name="tarikh_akhir" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">
                        Sebab Permohonan <span class="text-danger">*</span>
                    </label>
                    <textarea name="sebab" class="form-control" rows="3"
                              placeholder="Nyatakan sebab permohonan cuti"></textarea>
                </div>

                <div class="text-center">
                    <button type="submit" name="submit" class="btn btn-primary">
                        Submit
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>

</body>
</html>
