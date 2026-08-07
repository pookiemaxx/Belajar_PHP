<?php
// dashboard.php
require_once 'auth.php';
check_auth();
?>

<!DOCTYPE html>
<html>
<head><title>Dashboard</title></head>
<body>
    <h2>Selamat Datang, <?= htmlspecialchars($_SESSION['username']) ?>!</h2>
    <p>Ini adalah halaman dashboard internal.</p>
    <ul>
        <li><a href="profile.php">Pengaturan Profil</a></li>
        <li><a href="logout.php">Logout</a></li>
    </ul>
</body>
</html>