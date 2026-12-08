
<?php

session_start();

// Ambil data borang
$nama = trim($_POST['nama'] ?? '');
$ic = trim($_POST['ic'] ?? '');
$kelas = trim($_POST['kelas'] ?? '');
$mula = $_POST['tarikh_mula'] ?? '';
$akhir = $_POST['tarikh_akhir'] ?? '';
$sebab = trim($_POST['sebab'] ?? '');
$kaedah = $_POST['kaedah'] ?? '';

// Simpan data
$data = [
    'Nama Penuh' => $nama,
    'Nombor Kad Pengenalan' => $ic,
    'Kelas' => $kelas,
    'Tarikh Mula Cuti' => $mula,
    'Tarikh Akhir Cuti' => $akhir,
    'Sebab Permohonan' => $sebab
];

// Validasi
$ralat = [];

if ($nama == '') {
    $ralat['nama'] = "Sila isi nama penuh";
}

if ($ic == '') {
    $ralat['ic'] = "Sila isi nombor IC";
} elseif (!preg_match('/^[0-9]{12}$/', $ic)) {
    $ralat['ic'] = "No. IC mestilah 12 digit";
}

if ($kelas == '') {
    $ralat['kelas'] = "Sila isi kelas";
}

if ($mula == '') {
    $ralat['tarikh_mula'] = "Sila pilih tarikh mula cuti";
}

if ($akhir == '') {
    $ralat['tarikh_akhir'] = "Sila pilih tarikh akhir cuti";
}

if ($mula != '' && $akhir != '' && $akhir < $mula) {
    $ralat['tarikh_akhir'] = "Tarikh akhir tidak boleh sebelum tarikh mula";
}

if ($sebab == '') {
    $ralat['sebab'] = "Sila isi sebab permohonan";
}

if (!in_array($kaedah, ['session', 'cookies', 'mysql'])) {
    $ralat['nama'] = "Sila pilih kaedah simpanan";
}

// Jika ada error
if (!empty($ralat)) {

    $_SESSION['ralat'] = $ralat;

    $_SESSION['old'] = [
        'nama' => $nama,
        'ic' => $ic,
        'kelas' => $kelas,
        'tarikh_mula' => $mula,
        'tarikh_akhir' => $akhir,
        'sebab' => $sebab
    ];

    header("Location: index.php");
    exit();
}

// SESSION
if ($kaedah == 'session') {

    $_SESSION['permohonan_cuti'] = $data;

}

// COOKIES
elseif ($kaedah == 'cookies') {

    foreach ($data as $key => $value) {

        setcookie(
            "cuti_" . $key,
            $value,
            time() + 3600,
            "/"
        );

    }

}

// MYSQL
elseif ($kaedah == 'mysql') {

    $conn = mysqli_connect(
        "localhost",
        "root",
        "",
        "permohonan_cuti"
    );

    if (!$conn) {
        die("Sambungan MySQL gagal: " . mysqli_connect_error());
    }

    $sql = "INSERT INTO cuti
    (nama, ic, kelas, mula, akhir, sebab)
    VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        die("Ralat SQL: " . mysqli_error($conn));
    }

    mysqli_stmt_bind_param(
        $stmt,
        "ssssss",
        $nama,
        $ic,
        $kelas,
        $mula,
        $akhir,
        $sebab
    );

    if (!mysqli_stmt_execute($stmt)) {
        die("Gagal menyimpan data: " . mysqli_stmt_error($stmt));
    }

    mysqli_stmt_close($stmt);

    mysqli_close($conn);

}

// Paparkan maklumat
$_SESSION['paparan'] = $data;

header("Location: index.php");
exit();

?>
