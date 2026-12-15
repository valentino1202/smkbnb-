<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/functions.php';
if (is_admin()) {
    redirect('index.php');
}
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $email = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    try {
        $stmt = db()->prepare('SELECT id, name, email, password_hash FROM admins WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        $admin = $stmt->fetch();
        if ($admin && password_verify($password, $admin['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['admin_id'] = (int) $admin['id'];
            $_SESSION['admin_name'] = $admin['name'];
            $_SESSION['admin_email'] = $admin['email'];
            redirect('index.php');
        }
        $error = 'Email atau kata sandi tidak sesuai.';
    } catch (PDOException $exception) {
        $error = 'Database belum siap. Import database/smkbnb.sql melalui phpMyAdmin terlebih dahulu.';
    }
}
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Masuk · Admin SMK BNB</title><link rel="stylesheet" href="../assets/css/admin.css"></head><body><main class="auth-page"><section class="auth-art"><a class="auth-logo" href="../index.php"><span>BNB</span> SMK BANGUN NUSA BANGSA</a><div class="auth-message"><p>CONTROL PANEL · SMK BNB</p><h1>Selamat datang<br>kembali ke <em>ruang kendali.</em></h1><div>Kelola informasi sekolah dan respons calon siswa dalam satu tempat.</div></div><div class="auth-bottom">© <?= date('Y') ?> SMK Bangun Nusa Bangsa</div></section><section class="auth-card-wrap"><div class="auth-card"><p class="admin-kicker">AREA ADMINISTRATOR</p><h2>Masuk ke panel</h2><p>Gunakan email dan kata sandi administrator Anda.</p><?php if ($error !== ''): ?><div class="notice notice-error"><?= e($error) ?></div><?php endif; ?><form class="admin-form" method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><label>Email administrator<input type="email" name="email" autocomplete="username" placeholder="admin@smkbnb.sch.id" required></label><label>Kata sandi<input type="password" name="password" autocomplete="current-password" placeholder="Masukkan kata sandi" required></label><button class="primary-button" type="submit">Masuk ke dashboard <span>↗</span></button></form><div class="auth-helper">Belum memiliki akun? <a href="create-admin.php">Buat admin pertama</a></div></div></section></main></body></html>
