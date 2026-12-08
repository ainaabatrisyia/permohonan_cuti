
<?php

session_start();

// Ambil data dari borang
$nama = $_POST['nama'];
$ic = $_POST['ic'];
$kelas = $_POST['kelas'];
$mula = $_POST['mula'];
$akhir = $_POST['akhir'];
$sebab = $_POST['sebab'];

// Simpan dalam Session
$_SESSION['nama'] = $nama;
$_SESSION['ic'] = $ic;
$_SESSION['kelas'] = $kelas;
$_SESSION['mula'] = $mula;
$_SESSION['akhir'] = $akhir;
$_SESSION['sebab'] = $sebab;

// Simpan dalam Cookies
setcookie("nama", $nama, time() + 60);
setcookie("ic", $ic, time() + 60);
setcookie("kelas", $kelas, time() + 60);
setcookie("mula", $mula, time() + 60);
setcookie("akhir", $akhir, time() + 60);
setcookie("sebab", $sebab, time() + 60);

// Kembali ke index.php
header("Location: index.php");
exit();

$conn = mysqli_connect("localhost", "root", "", "permohonan_cuti");

if (!$conn) {
    die("Sambungan gagal");
}

?>
