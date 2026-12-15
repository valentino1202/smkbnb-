<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/functions.php';
require_admin();
$pdo = db();
$newsCount = (int) $pdo->query('SELECT COUNT(*) FROM news')->fetchColumn();
$publishedCount = (int) $pdo->query('SELECT COUNT(*) FROM news WHERE is_published = 1')->fetchColumn();
$inquiryCount = (int) $pdo->query('SELECT COUNT(*) FROM inquiries')->fetchColumn();
$newInquiryCount = (int) $pdo->query("SELECT COUNT(*) FROM inquiries WHERE status = 'baru'")->fetchColumn();
$recentInquiries = $pdo->query('SELECT name, major, status, created_at FROM inquiries ORDER BY created_at DESC LIMIT 5')->fetchAll();
$adminTitle = 'Dashboard';
$adminActive = 'dashboard';
require __DIR__ . '/../includes/admin-header.php';
?>
<div class="stats-grid"><article class="stat-card"><div class="stat-top">Total berita <span class="stat-icon">▤</span></div><div class="stat-number"><?= $newsCount ?></div><div class="stat-caption"><?= $publishedCount ?> berita ditayangkan</div></article><article class="stat-card"><div class="stat-top">Pesan PPDB <span class="stat-icon">✉</span></div><div class="stat-number"><?= $inquiryCount ?></div><div class="stat-caption"><?= $newInquiryCount ?> pesan perlu ditindaklanjuti</div></article><article class="stat-card"><div class="stat-top">Program keahlian <span class="stat-icon">✳</span></div><div class="stat-number">03</div><div class="stat-caption">TKJ · Akuntansi · TKR</div></article><article class="stat-card"><div class="stat-top">Status website <span class="stat-icon">●</span></div><div class="stat-number" style="font-size:19px;margin-top:18px">Aktif</div><div class="stat-caption">Website sekolah siap diakses</div></article></div>
<div class="dashboard-grid"><section class="panel"><div class="panel-head"><h2>Pesan PPDB terbaru</h2><a href="inquiries.php">Lihat semua ↗</a></div><div class="table-wrap"><table><thead><tr><th>Nama calon siswa</th><th>Jurusan</th><th>Status</th><th>Tanggal</th></tr></thead><tbody><?php if (!$recentInquiries): ?><tr><td class="table-empty" colspan="4">Belum ada pesan masuk.</td></tr><?php else: foreach ($recentInquiries as $inquiry): ?><tr><td><strong><?= e($inquiry['name']) ?></strong></td><td><?= e($inquiry['major']) ?></td><td><span class="badge <?= $inquiry['status'] === 'baru' ? 'badge-new' : 'badge-done' ?>"><?= e(ucfirst($inquiry['status'])) ?></span></td><td><?= e(format_date($inquiry['created_at'])) ?></td></tr><?php endforeach; endif; ?></tbody></table></div></section><section class="panel"><div class="panel-head"><h2>Akses cepat</h2></div><div class="panel-body quick-links"><a class="quick-link" href="news-form.php"><span class="quick-link-icon">＋</span><div><strong>Tambah berita baru</strong><small>Bagikan kabar sekolah</small></div><span>↗</span></a><a class="quick-link" href="news.php"><span class="quick-link-icon">▤</span><div><strong>Kelola berita</strong><small><?= $newsCount ?> berita tersimpan</small></div><span>↗</span></a><a class="quick-link" href="inquiries.php"><span class="quick-link-icon">✉</span><div><strong>Tinjau pesan PPDB</strong><small><?= $newInquiryCount ?> pesan baru</small></div><span>↗</span></a></div></section></div>
<?php require __DIR__ . '/../includes/admin-footer.php'; ?>
