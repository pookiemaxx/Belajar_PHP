<?php
$host = "localhost";
$user = "root";
$pass = ""; // Di XAMPP, default password biasanya kosong
$db   = "sekolah_db";

// Melakukan koneksi
$conn = mysqli_connect($host, $user, $pass, $db);

// Cek koneksi
if (!$conn) {
    // Jika koneksi gagal, script berhenti di sini
    die("Koneksi gagal: " . mysqli_connect_error());
} else {
    // Jika koneksi berhasil (blok else), baru cetak ini
    echo "Koneksi berhasil";
}
?>