<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/functions.php';
require_admin();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    $status = (string) ($_POST['status'] ?? '');
    if ($id && in_array($status, ['baru', 'ditangani'], true)) {
        $stmt = db()->prepare('UPDATE inquiries SET status = ? WHERE id = ?');
        $stmt->execute([$status, $id]);
        flash('admin_notice', 'Status pesan berhasil diperbarui.');
    }
    redirect('inquiries.php');
}
$items = db()->query('SELECT id, name, phone, email, major, message, status, created_at FROM inquiries ORDER BY created_at DESC')->fetchAll();
$notice = flash('admin_notice');
$adminTitle = 'Pesan PPDB';
$adminActive = 'inquiries';
require __DIR__ . '/../includes/admin-header.php';
?>
<?php if ($notice): ?><div class="notice notice-success"><?= e($notice) ?></div><?php endif; ?><div class="toolbar"><p>Permintaan informasi yang dikirim melalui formulir website.</p><span class="badge"><?= count($items) ?> pesan</span></div><section class="panel"><div class="table-wrap"><table><thead><tr><th>Calon siswa</th><th>Kontak</th><th>Jurusan</th><th>Pesan</th><th>Tanggal</th><th>Status</th></tr></thead><tbody><?php if (!$items): ?><tr><td class="table-empty" colspan="6">Belum ada pesan PPDB yang masuk.</td></tr><?php else: foreach ($items as $item): ?><tr><td><strong><?= e($item['name']) ?></strong></td><td><a href="mailto:<?= e($item['email']) ?>"><?= e($item['email']) ?></a><br><span style="color:#929aa5"><?= e($item['phone']) ?></span></td><td><?= e($item['major']) ?></td><td><?= e($item['message'] !== '' ? $item['message'] : '—') ?></td><td><?= e(format_date($item['created_at'])) ?></td><td><form method="post" class="table-actions"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id" value="<?= (int) $item['id'] ?>"><select name="status" aria-label="Status pesan" onchange="this.form.submit()" style="border:1px solid #e6e8ec;border-radius:3px;padding:5px;font-size:9px"><option value="baru" <?= $item['status'] === 'baru' ? 'selected' : '' ?>>Baru</option><option value="ditangani" <?= $item['status'] === 'ditangani' ? 'selected' : '' ?>>Ditangani</option></select></form></td></tr><?php endforeach; endif; ?></tbody></table></div></section>
<?php require __DIR__ . '/../includes/admin-footer.php'; ?>
