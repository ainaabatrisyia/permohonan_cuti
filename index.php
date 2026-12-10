
<?php

session_start();

// Sambungan database
$conn = new mysqli("localhost", "root", "", "db_permohonan");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

// Kenal pasti sumber data
$sumber = $_GET['sumber'] ?? '';

// Ambil error dan data lama
$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old'] ?? [];

unset($_SESSION['errors']);
unset($_SESSION['old']);

// Sediakan data kosong
$data = [];

// Jika terdapat error validation
if (!empty($errors)) {

    $data = $old;

// Panggil data Session
} elseif ($sumber == "session") {

    $data = $_SESSION['permohonan'] ?? [];

// Panggil data Cookies
} elseif ($sumber == "cookies") {

    if (isset($_COOKIE['permohonan'])) {

        $data = json_decode($_COOKIE['permohonan'], true) ?? [];

    }

// Panggil data MySQL
} elseif ($sumber == "mysql") {

    $result = $conn->query(
        "SELECT * FROM permohonan WHERE id = 1"
    );

    if ($result && $result->num_rows > 0) {

        $data = $result->fetch_assoc();

    }

}

// Masukkan data ke dalam kotak borang
$nama = $data['nama'] ?? "";
$no_kp = $data['no_kp'] ?? "";
$email = $data['email'] ?? "";
$tarikh = $data['tarikh'] ?? "";
$sebab = $data['sebab'] ?? "";

$conn->close();

// Paparkan borang
require 'borang.view.php';

?>
