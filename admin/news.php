<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/functions.php';
require_admin();
$news = db()->query('SELECT id, title, category, is_published, created_at FROM news ORDER BY created_at DESC')->fetchAll();
$notice = flash('admin_notice');
$adminTitle = 'Berita sekolah';
$adminActive = 'news';
require __DIR__ . '/../includes/admin-header.php';
?>
<?php if ($notice): ?><div class="notice notice-success"><?= e($notice) ?></div><?php endif; ?><div class="toolbar"><p>Kelola informasi dan kabar terbaru untuk pengunjung website.</p><a class="primary-button" href="news-form.php"><span>＋</span> Tambah berita</a></div><section class="panel"><div class="table-wrap"><table><thead><tr><th>Judul berita</th><th>Kategori</th><th>Tanggal dibuat</th><th>Status</th><th>Aksi</th></tr></thead><tbody><?php if (!$news): ?><tr><td class="table-empty" colspan="5">Belum ada berita. Klik “Tambah berita” untuk membuat artikel pertama.</td></tr><?php else: foreach ($news as $item): ?><tr><td><strong><?= e($item['title']) ?></strong></td><td><?= e($item['category']) ?></td><td><?= e(format_date($item['created_at'])) ?></td><td><span class="badge <?= (int) $item['is_published'] === 1 ? 'badge-done' : '' ?>"><?= (int) $item['is_published'] === 1 ? 'Tayang' : 'Draft' ?></span></td><td><div class="table-actions"><a href="news-form.php?id=<?= (int) $item['id'] ?>">Edit</a><form method="post" action="delete-news.php" onsubmit="return confirm('Hapus berita ini?')"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id" value="<?= (int) $item['id'] ?>"><button class="delete-link" type="submit">Hapus</button></form></div></td></tr><?php endforeach; endif; ?></tbody></table></div></section>
<?php require __DIR__ . '/../includes/admin-footer.php'; ?>
