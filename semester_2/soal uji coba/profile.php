<?php
// profile.php
require_once 'auth.php';
check_auth();

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['avatar'])) {
    $file = $_FILES['avatar'];

    // Layer 1: Validasi Error Code PHP
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $error = "Terjadi kesalahan saat mengunggah berkas.";
    } 
    // Layer 2: Validasi Ukuran File (Maksimal 2 MB)
    elseif ($file['size'] > 2 * 1024 * 1024) {
        $error = "Ukuran berkas melebihi batas maksimal 2 MB.";
    } 
    else {
        // Layer 3: Validasi MIME Type & Ekstensi Asli
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->file($file['tmp_name']);

        $allowedMimeTypes = ['image/jpeg', 'image/png', 'image/webp'];
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];
        $originalExtension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        if (!in_array($mimeType, $allowedMimeTypes) || !in_array($originalExtension, $allowedExtensions)) {
            $error = "Format berkas tidak diizinkan. Hanya JPG, PNG, dan WebP.";
        } 
        else {
            // Layer 4: Sanitasi & Randomisasi Nama File
            $uploadDir = __DIR__ . '/uploads/avatars/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            $newFileName = bin2hex(random_bytes(16)) . '.' . $originalExtension;
            $destination = $uploadDir . $newFileName;

            if (move_uploaded_file($file['tmp_name'], $destination)) {
                $users = &get_users_db();
                $users[$_SESSION['user_id']]['avatar'] = $newFileName;

                $message = "Foto profil berhasil diperbarui!";
            } else {
                $error = "Gagal memindahkan file yang diunggah.";
            }
        }
    }
}

$users = &get_users_db();
$currentUser = $users[$_SESSION['user_id']] ?? null;
?>

<!DOCTYPE html>
<html>
<head><title>Profil Saya</title></head>
<body>
    <h2>Profil Pengguna</h2>
    <p><a href="dashboard.php">Dashboard</a> | <a href="logout.php">Logout</a></p>

    <?php if ($message): ?><p style="color:green;"><?= htmlspecialchars($message) ?></p><?php endif; ?>
    <?php if ($error): ?><p style="color:red;"><?= htmlspecialchars($error) ?></p><?php endif; ?>

    <p><strong>Username:</strong> <?= htmlspecialchars($currentUser['username'] ?? '') ?></p>
    <p><strong>Email:</strong> <?= htmlspecialchars($currentUser['email'] ?? '') ?></p>

    <h3>Foto Profil</h3>
    <?php if (!empty($currentUser['avatar'])): ?>
        <img src="uploads/avatars/<?= htmlspecialchars($currentUser['avatar']) ?>" width="150" alt="Avatar"><br><br>
    <?php else: ?>
        <p>Belum ada foto profil.</p>
    <?php endif; ?>

    <form action="" method="POST" enctype="multipart/form-data">
        <label>Unggah Foto Profil Baru (Max 2MB, JPG/PNG/WebP):</label><br>
        <input type="file" name="avatar" required><br><br>
        <button type="submit">Simpan Foto Profil</button>
    </form>
</body>
</html>