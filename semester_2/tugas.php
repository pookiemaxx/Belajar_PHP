<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Formulir Komentar</title>
</head>
<body>

    <h2>Formulir Komentar</h2>
    <!-- 1. Struktur HTML Formulir -->
    <form action="" method="POST">
        <label for="nama">Nama:</label><br>
        <input type="text" id="nama" name="nama" required><br><br>

        <label for="email">Email:</label><br>
        <input type="email" id="email" name="email" required><br><br>

        <label for="komentar">Isi Komentar:</label><br>
        <textarea id="komentar" name="komentar" rows="4" cols="50" required></textarea><br><br>

        <button type="submit" name="submit">Kirim Komentar</button>
    </form>

    <hr>

    <?php
    // 2. Pemrosesan Kode PHP saat formulir dikirim
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit'])) {
        
        // Ambil data mentah dari POST
        $raw_nama = $_POST['nama'];
        $raw_email = $_POST['email'];
        $raw_komentar = $_POST['komentar'];

        // Penggunaan fungsi 1: trim() - Menghapus spasi di awal/akhir
        $clean_nama = trim($raw_nama);
        $clean_email = trim($raw_email);
        $clean_komentar = trim($raw_komentar);

        // Penggunaan fungsi 2: strip_tags() - Menghapus tag HTML/Script agar aman
        $clean_nama = strip_tags($clean_nama);
        $clean_email = strip_tags($clean_email);
        $clean_komentar = strip_tags($clean_komentar);

        // Penggunaan fungsi 3: date() - Menentukan tanggal & waktu pengiriman
        $tanggal_kirim = date("d F Y, H:i:s");

        // 3. Menghitung jumlah karakter sebelum dan sesudah di-trim() menggunakan strlen()
        $len_sebelum_trim = strlen($raw_komentar);
        $len_sesudah_trim = strlen(trim($raw_komentar)); // Menggunakan input sebelum di-strip_tags untuk melihat perbandingan murni trim

        echo "<h3>Hasil Pemrosesan:</h3>";
        echo "<p><strong>Nama:</strong> " . $clean_nama . "</p>";
        echo "<p><strong>Email:</strong> " . $clean_email . "</p>";
        echo "<p><strong>Komentar:</strong> " . nl2br($clean_komentar) . "</p>";
        echo "<p><strong>Waktu Kirim:</strong> " . $tanggal_kirim . "</p>";

        echo "<hr>";
        echo "<h4>Perbandingan Panjang Karakter Komentar (strlen):</h4>";
        echo "<ul>";
        echo "<li>Jumlah karakter <strong>sebelum</strong> <code>trim()</code>: " . $len_sebelum_trim . " karakter</li>";
        echo "<li>Jumlah karakter <strong>sesudah</strong> <code>trim()</code>: " . $len_sesudah_trim . " karakter</li>";
        echo "<li>Selisih spasi yang dibuang: " . ($len_sebelum_trim - $len_sesudah_trim) . " karakter</li>";
        echo "</ul>";
    }
    ?>

</body>
</html>