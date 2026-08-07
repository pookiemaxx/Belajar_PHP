<?php
// register.php
require_once 'auth.php';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $konfirmasi_password = $_POST['konfirmasi_password'] ?? '';

    $users = &get_users_db();

    // Validasi Email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Format email tidak valid.";
    } else {
        foreach ($users as $u) {
            if (strtolower($u['email']) === strtolower($email)) {
                $errors[] = "Email sudah terdaftar.";
                break;
            }
        }
    }

    // Validasi Password (min 8 karakter)
    if (strlen($password) < 8) {
        $errors[] = "Password minimal 8 karakter.";
    }

    if ($password !== $konfirmasi_password) {
        $errors[] = "Konfirmasi password tidak cocok.";
    }

    // Simpan ke array memori
    if (empty($errors)) {
        $userId = uniqid('user_');
        $users[$userId] = [
            'id' => $userId,
            'username' => $username,
            'email' => $email,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'avatar' => null,
            'selector' => null,
            'remember_token' => null
        ];

        header("Location: login.php?registered=1");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head><title>Register (Tanpa SQL & JSON)</title></head>
<body>
    <h2>Form Pendaftaran</h2>
    <?php if (!empty($errors)): ?>
        <ul style="color:red;">
            <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form action="" method="POST">
        <label>Username:</label><br>
        <input type="text" name="username" required><br><br>
        
        <label>Email:</label><br>
        <input type="email" name="email" required><br><br>
        
        <label>Password:</label><br>
        <input type="password" name="password" required><br><br>
        
        <label>Konfirmasi Password:</label><br>
        <input type="password" name="konfirmasi_password" required><br><br>
        
        <button type="submit">Daftar</button>
    </form>
</body>
</html>