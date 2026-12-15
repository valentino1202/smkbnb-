<?php
$adminTitle = $adminTitle ?? 'Dashboard';
$adminActive = $adminActive ?? 'dashboard';
$adminName = $_SESSION['admin_name'] ?? 'Administrator';
?>
<!doctype html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title><?= e($adminTitle) ?> · Admin SMK BNB</title><link rel="stylesheet" href="../assets/css/admin.css"></head><body class="admin-body">
<aside class="sidebar"><a href="index.php" class="admin-brand"><span class="brand-badge">BNB</span><span><strong>SMK BNB</strong><small>CONTROL PANEL</small></span></a><div class="sidebar-label">MENU UTAMA</div><nav class="admin-nav"><a class="<?= $adminActive === 'dashboard' ? 'selected' : '' ?>" href="index.php"><span>▦</span> Dashboard</a><a class="<?= $adminActive === 'news' ? 'selected' : '' ?>" href="news.php"><span>▤</span> Berita sekolah</a><a class="<?= $adminActive === 'inquiries' ? 'selected' : '' ?>" href="inquiries.php"><span>✉</span> Pesan PPDB</a></nav><div class="sidebar-bottom"><a href="../index.php" target="_blank"><span>↗</span> Lihat website</a><a href="logout.php"><span>⇥</span> Keluar</a></div></aside>
<div class="admin-main"><header class="admin-topbar"><div><span class="crumb">PANEL ADMIN</span><span class="crumb-sep">/</span><span><?= e($adminTitle) ?></span></div><div class="admin-user"><span class="user-avatar"><?= e(strtoupper(substr($adminName, 0, 1))) ?></span><span><strong><?= e($adminName) ?></strong><small>Administrator</small></span></div></header><main class="admin-content"><div class="page-heading"><div><p class="admin-kicker">SMK BANGUN NUSA BANGSA</p><h1><?= e($adminTitle) ?></h1></div></div>
