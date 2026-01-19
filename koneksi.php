<?php
session_start();

$host = "localhost";
$username = "root";
$password = "";
$database = "toko_baju";

$koneksi = mysqli_connect($host, $username, $password, $database);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

function setPesan($pesan, $tipe = 'success') {
    $_SESSION['pesan'] = $pesan;
    $_SESSION['tipe_pesan'] = $tipe;
}

function tampilkanPesan() {
    if (isset($_SESSION['pesan'])) {
        $tipe = $_SESSION['tipe_pesan'] ?? 'info';
        $pesan = $_SESSION['pesan'];
        echo "<div class='pesan pesan-{$tipe}'>{$pesan}</div>";
        unset($_SESSION['pesan']);
        unset($_SESSION['tipe_pesan']);
    }
}
?>