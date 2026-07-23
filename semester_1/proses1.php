<?php

include 'koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $namaLengkap = $_POST['namaLengkap'];
    $Kelas = $_POST['Kelas'];
    $umur = (int)$_POST['umur'];
    $absensi = (int)$_POST['absensi'];
    $mataPelajaran = isset($_POST['mataPelajaran']) ? $_POST['mataPelajaran'] : [];
}

$sql = "INSERT INTO siswa (namaLengkap, Kelas, umur, absensi, mataPelajaran) VALUES ($namaLengkap, $Kelas, $umur, $absensi, $mataPelajaran)";
if (mysqli_query($conn, $sql)) {
    echo "Data berhasil disimpan";
} else {
    echo "Error: " . $sql . "<br>" . mysqli_error($conn);
}

//menampilkan hasil
echo "<h2>Data Siswa</h2>";
echo "Nama Lengkap: " . $namaLengkap . "<br>";
echo "Kelas: " . $Kelas . "<br>";
echo "Umur: " . $umur . "<br>";
echo "Absensi: " . $absensi . "<br>";

echo "<h4>Mata Pelajaran yang diambil:</h4>";
if (!empty($mataPelajaran)) {
    echo "<ul>";
    foreach ($mataPelajaran as $pelajaran) {
        echo "<li>" . $pelajaran . "</li>";
    }
    echo "</ul>";
} else {
    echo "Tidak ada mata pelajaran yang dipilih.";
}