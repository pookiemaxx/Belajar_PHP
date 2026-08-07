<?php
// login.php
require_once 'auth.php';

if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $remember = isset($_POST['remember']);

    $users = &get_users_db();
    $foundUserId = null;

    foreach ($users as $id => $u) {
        if (strtolower($u['email']) === strtolower($email)) {
            $foundUserId = $id;
            break;
        }
    }

    if ($foundUserId !== null && password_verify($password, $users[$foundUserId]['password'])) {
        session_regenerate_id(true);

        $_SESSION['user_id'] = $users[$foundUserId]['id'];
        $_SESSION['username'] = $users[$foundUserId]['username'];
        $_SESSION['email'] = $users[$foundUserId]['email'];

        // Fitur Remember Me
        if ($remember) {
            $selector = bin2hex(random_bytes(16));
            $validator = bin2hex(random_bytes(32));

            $users[$foundUserId]['selector'] = $selector;
            $users[$foundUserId]['remember_token'] = hash('sha256', $validator);

            setcookie('remember_me', $selector . ':' . $validator, [
                'expires'  => time() + (30 * 24 * 60 * 60), // 30 Hari
                'path'     => '/',
                'secure'   => false,
                'httponly' => true,
                'samesite' => 'Lax'
            ]);
        }

        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Email atau password salah.";
    }
}
?>

<!DOCTYPE html>
<html>
<head><title>Login (Tanpa SQL & JSON)</title></head>
<body>
    <h2>Form Login</h2>
    <?php if (isset($_GET['registered'])): ?>
        <p style="color:green;">Pendaftaran berhasil! Silakan login.</p>
    <?php endif; ?>
    <?php if ($error): ?>
        <p style="color:red;"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form action="" method="POST">
        <label>Email:</label><br>
        <input type="email" name="email" required><br><br>
        
        <label>Password:</label><br>
        <input type="password" name="password" required><br><br>
        
        <input type="checkbox" name="remember" id="remember">
        <label for="remember">Ingat Saya</label><br><br>
        
        <button type="submit">Login</button>
        <p>Ga punya akun bolo?</p>
        <a href="register.php">
            <button type="button">Register</button>
        </a>

    </form>
</body>
</html>