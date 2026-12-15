<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/functions.php';
if (is_admin()) {
    redirect('index.php');
}
$message = '';
$messageType = 'error';
$adminExists = false;
$databaseReady = true;
try {
    $adminExists = (int) db()->query('SELECT COUNT(*) FROM admins')->fetchColumn() > 0;
} catch (PDOException $exception) {
    $databaseReady = false;
    $message = 'Database belum tersedia. Import database/smkbnb.sql terlebih dahulu.';
}
if (!$adminExists && $databaseReady && $_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name = trim((string) ($_POST['name'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = 'Nama dan alamat email yang valid wajib diisi.';
    } elseif (strlen($password) < 12) {
        $message = 'Kata sandi harus memiliki minimal 12 karakter.';
    } else {
        try {
            $stmt = db()->prepare('INSERT INTO admins (name, email, password_hash) VALUES (?, ?, ?)');
            $stmt->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT)]);
            $adminExists = true;
            $message = 'Akun administrator berhasil dibuat. Silakan masuk.';
            $messageType = 'success';
        } catch (PDOException $exception) {
            $message = $exception->getCode() === '23000' ? 'Email tersebut sudah terdaftar.' : 'Akun tidak dapat dibuat. Periksa koneksi database.';
        }
    }
}
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Buat Admin · SMK BNB</title><link rel="stylesheet" href="../assets/css/admin.css"></head><body><main class="auth-page"><section class="auth-art"><a class="auth-logo" href="../index.php"><span>BNB</span> SMK BANGUN NUSA BANGSA</a><div class="auth-message"><p>PENYIAPAN SEKALI SAJA</p><h1>Amankan akses<br>ke <em>website sekolah.</em></h1><div>Halaman ini hanya dapat digunakan untuk membuat administrator pertama.</div></div><div class="auth-bottom">© <?= date('Y') ?> SMK Bangun Nusa Bangsa</div></section><section class="auth-card-wrap"><div class="auth-card"><p class="admin-kicker">PENYIAPAN ADMIN</p><h2><?= $adminExists ? 'Admin sudah dibuat' : 'Buat akun admin' ?></h2><p><?= $adminExists ? 'Administrator pertama telah terdaftar. Silakan lanjutkan ke halaman masuk.' : 'Buat kredensial administrator pertama website.' ?></p><?php if ($message !== ''): ?><div class="notice notice-<?= e($messageType) ?>"><?= e($message) ?></div><?php endif; ?><?php if (!$adminExists): ?><div class="setup-note">Gunakan kata sandi yang kuat dengan minimal 12 karakter. Halaman pembuatan akun akan terkunci otomatis setelah akun pertama terdaftar.</div><form class="admin-form" method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><label>Nama administrator<input type="text" name="name" maxlength="100" required></label><label>Email administrator<input type="email" name="email" maxlength="160" required></label><label>Kata sandi (minimal 12 karakter)<input type="password" name="password" minlength="12" autocomplete="new-password" required></label><button class="primary-button" type="submit">Buat akun admin <span>↗</span></button></form><?php else: ?><a class="primary-button" style="width:100%;padding:13px" href="login.php">Ke halaman masuk <span>↗</span></a><?php endif; ?><div class="auth-helper"><a href="../index.php">← Kembali ke website</a></div></div></section></main></body></html>
