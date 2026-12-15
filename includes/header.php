<?php
$pageTitle = $pageTitle ?? 'SMK Bangun Nusa Bangsa';
$activePage = $activePage ?? '';
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#17132e">
    <meta name="description" content="SMK Bangun Nusa Bangsa — sekolah vokasi yang menyiapkan generasi terampil, berkarakter, dan siap berkarya.">
    <title><?= e($pageTitle) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&family=Pixelify+Sans:wght@400;500;600;700&family=Press+Start+2P&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css?v=2">
    <link rel="stylesheet" href="assets/css/pixel-theme.css?v=5">
</head>
<body>
<header class="site-header">
    <div class="container nav-wrap">
        <a class="brand" href="index.php" aria-label="SMK Bangun Nusa Bangsa beranda">
            <img src="assets/img/logo-sekolah.svg" alt="Logo SMK Bangun Nusa Bangsa">
            <span><strong>SMK BNB</strong><small>Bangun Nusa Bangsa</small></span>
        </a>
        <button class="menu-toggle" aria-label="Buka navigasi" aria-expanded="false"><span></span><span></span><span></span></button>
        <nav class="main-nav" aria-label="Navigasi utama">
            <a class="<?= $activePage === 'home' ? 'active' : '' ?>" href="index.php">Beranda</a>
            <a href="index.php#profil">Profil</a>
            <a href="index.php#jurusan">Program Keahlian</a>
            <a href="index.php#berita">Berita</a>
            <a href="index.php#kontak">Kontak</a>
            <a class="nav-cta" href="index.php#daftar">PPDB <span aria-hidden="true">↗</span></a>
        </nav>
    </div>
</header>
