<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/functions.php';
require_admin();
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: 0;
$item = ['title' => '', 'excerpt' => '', 'category' => 'Kegiatan', 'is_published' => 1];
if ($id > 0) {
    $stmt = db()->prepare('SELECT id, title, excerpt, category, is_published FROM news WHERE id = ?');
    $stmt->execute([$id]);
    $found = $stmt->fetch();
    if (!$found) {
        flash('admin_notice', 'Berita tidak ditemukan.');
        redirect('news.php');
    }
    $item = $found;
}
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $title = trim((string) ($_POST['title'] ?? ''));
    $excerpt = trim((string) ($_POST['excerpt'] ?? ''));
    $category = trim((string) ($_POST['category'] ?? ''));
    $published = isset($_POST['is_published']) ? 1 : 0;
    $item = ['title' => $title, 'excerpt' => $excerpt, 'category' => $category, 'is_published' => $published];
    if ($title === '' || $excerpt === '' || !in_array($category, ['Kegiatan', 'Pengumuman', 'Prestasi', 'Informasi'], true)) {
        $error = 'Judul, ringkasan, dan kategori yang valid wajib diisi.';
    } else {
        if ($id > 0) {
            $stmt = db()->prepare('UPDATE news SET title = ?, excerpt = ?, category = ?, is_published = ? WHERE id = ?');
            $stmt->execute([$title, $excerpt, $category, $published, $id]);
        } else {
            $stmt = db()->prepare('INSERT INTO news (title, excerpt, category, is_published) VALUES (?, ?, ?, ?)');
            $stmt->execute([$title, $excerpt, $category, $published]);
        }
        flash('admin_notice', $id > 0 ? 'Berita berhasil diperbarui.' : 'Berita berhasil ditambahkan.');
        redirect('news.php');
    }
}
$adminTitle = $id > 0 ? 'Edit berita' : 'Tambah berita';
$adminActive = 'news';
require __DIR__ . '/../includes/admin-header.php';
?>
<?php if ($error !== ''): ?><div class="notice notice-error"><?= e($error) ?></div><?php endif; ?><section class="form-panel"><form class="admin-form" method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><div class="form-grid"><label class="full">Judul berita<input type="text" name="title" maxlength="180" value="<?= e($item['title']) ?>" placeholder="Contoh: Kegiatan praktik industri siswa" required></label><label>Kategori<select name="category" required><?php foreach (['Kegiatan', 'Pengumuman', 'Prestasi', 'Informasi'] as $category): ?><option value="<?= e($category) ?>" <?= $item['category'] === $category ? 'selected' : '' ?>><?= e($category) ?></option><?php endforeach; ?></select></label><label class="full">Ringkasan<textarea name="excerpt" rows="5" maxlength="500" placeholder="Tulis ringkasan singkat yang tampil di halaman depan..." required><?= e($item['excerpt']) ?></textarea></label><label class="check-row full"><input type="checkbox" name="is_published" value="1" <?= (int) $item['is_published'] === 1 ? 'checked' : '' ?>> Tampilkan berita di halaman depan</label></div><div class="form-buttons"><button type="submit" class="primary-button">Simpan berita</button><a href="news.php" class="secondary-button">Batal</a></div></form></section>
<?php require __DIR__ . '/../includes/admin-footer.php'; ?>
