<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'SMK Bangun Nusa Bangsa | Belajar, Berkarya, Naik Level';
$activePage = 'home';
$notice = '';
$noticeType = 'success';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['form_action'] ?? '') === 'inquiry') {
    verify_csrf();
    $name = trim((string) ($_POST['name'] ?? ''));
    $phone = trim((string) ($_POST['phone'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));
    $major = trim((string) ($_POST['major'] ?? ''));
    $message = trim((string) ($_POST['message'] ?? ''));

    if ($name === '' || $phone === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || !in_array($major, ['TKJ', 'Akuntansi', 'TKR'], true)) {
        $notice = 'Mohon lengkapi nama, nomor WhatsApp, email yang valid, dan pilihan jurusan.';
        $noticeType = 'error';
    } else {
        try {
            $stmt = db()->prepare('INSERT INTO inquiries (name, phone, email, major, message) VALUES (?, ?, ?, ?, ?)');
            $stmt->execute([$name, $phone, $email, $major, $message]);
            $notice = 'Terima kasih! Tim kami akan menghubungi Anda untuk informasi PPDB.';
        } catch (PDOException $exception) {
            $notice = 'Formulir belum dapat dikirim. Pastikan database sudah diimpor, lalu coba kembali.';
            $noticeType = 'error';
        }
    }
}

try {
    $news = db()->query('SELECT id, title, excerpt, category, created_at FROM news WHERE is_published = 1 ORDER BY created_at DESC LIMIT 3')->fetchAll();
} catch (PDOException $exception) {
    $news = [];
}
require __DIR__ . '/includes/header.php';
?>
<main>
    <section class="hero">
        <div class="pixel-sky" aria-hidden="true"><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i></div>
        <div class="hero-glow hero-glow-one"></div><div class="hero-glow hero-glow-two"></div>
        <div class="container hero-layout">
            <div class="hero-copy">
                <div class="hero-kicker"><span class="status-dot"></span> LEVEL 01 <span class="kicker-divider">/</span> PETUALANGAN DIMULAI</div>
                <h1>Naik level hari ini.<br><em>Rancang masa depanmu.</em></h1>
                <p class="hero-description">Setiap hari adalah misi baru. Kenali hal yang kamu kuasai, asah kemampuan lewat praktik, dan siapkan langkahmu menuju dunia kerja.</p>
                <div class="hero-actions"><a class="button button-gold" href="#jurusan">PILIH MISIMU <span>▶</span></a><a class="text-link" href="#profil">INTIP PROFIL SEKOLAH <span>↓</span></a></div>
                <div class="hero-proof"><div class="proof-avatars"><span>BN</span><span>SMK</span><span>✓</span></div><p><strong>Kemampuan baru terbuka.</strong><br>Belajar, mencoba, berkembang.</p></div>
            </div>
            <div class="hero-visual" aria-label="Ilustrasi lambang sekolah dan siswa">
                <div class="hero-orbit orbit-one"></div><div class="hero-orbit orbit-two"></div>
                <div class="hero-campus-card"><div class="campus-card-top"><span class="mini-label">KARTU PEMAIN · BNB</span><span class="live-dot"></span></div><div class="campus-emblem"><img src="assets/img/logo-sekolah.svg" alt="Lambang SMK Bangun Nusa Bangsa"></div><div class="campus-card-bottom"><div><small>PERAN: PERINTIS MASA DEPAN</small><strong>Siap Berkarya</strong></div><span class="arrow-circle">↗</span></div></div>
                <div class="floating-tag tag-left"><span class="tag-icon">✦</span><span><small>Pilih jalurmu</small><strong>3 program keahlian</strong></span></div>
                <div class="floating-tag tag-right"><span class="tag-icon tag-icon-green">✓</span><span><small>Bekal utama</small><strong>Kompetensi nyata</strong></span></div>
                <div class="hero-hud"><span class="hud-label">MISI UTAMA</span><strong>Temukan potensimu</strong><span class="hud-progress"><i></i></span><small>LEVEL <b>01 / 03</b></small></div>
                <div class="hero-number">LEVEL <span>01</span><b> ▰ ▰ ▱</b></div>
            </div>
        </div>
        <div class="hero-bottom container"><span>JELAJAHI <i>·</i> PRAKTIK <i>·</i> NAIK LEVEL</span><span class="scroll-hint"><b>↓</b> GULIR UNTUK LANJUT</span></div>
    </section>

    <section class="intro section-pad" id="profil">
        <div class="container intro-grid"><div class="section-label"><span>01 / PROFIL</span><span class="label-line"></span></div>
            <div class="intro-content"><p class="eyebrow">TITIK SIMPAN / PROFIL SEKOLAH</p><h2>Bukan sekadar lulus.<br><span>Siap melangkah.</span></h2><p class="body-large">Di SMK Bangun Nusa Bangsa, kamu punya ruang untuk mengenali potensi, belajar lewat praktik, dan membangun bekal untuk perjalanan berikutnya.</p><a class="underlined-link" href="#jurusan">Pilih jalur keahlianmu <span>↗</span></a></div>
            <div class="intro-side"><div class="accent-mark">“</div><p>Setiap siswa punya potensi dan cara bertumbuh. Kami hadir untuk mendampingi langkahmu, satu pengalaman baru setiap hari.</p><span>— SMK Bangun Nusa Bangsa</span></div>
        </div>
    </section>

    <section class="programs section-pad" id="jurusan">
        <div class="container"><div class="section-heading"><div><p class="eyebrow">02 / PILIH KEAHLIANMU</p><h2>Kemampuan apa yang ingin<br><span>kamu kuasai?</span></h2></div><p class="heading-note">Pilih satu dari tiga jalur keahlian. Mulai dari rasa ingin tahu, lalu kembangkan jadi kemampuan.</p></div>
            <div class="program-grid">
                <article class="program-card program-tkj"><div class="program-card-head"><span class="program-index">01 / JURUSAN</span><img src="assets/img/logo-tkj.svg" alt="Logo TKJ"></div><div class="program-symbol symbol-tkj">⌘</div><div class="program-copy"><span class="program-tag">TEKNOLOGI</span><h3>Teknik Komputer<br>& Jaringan</h3><p>Jelajahi jaringan, perangkat komputer, dan teknologi informasi lewat pengalaman praktik yang relevan.</p><div class="program-skills"><span>JARINGAN</span><span>PERANGKAT</span><span>TEKNOLOGI</span></div><a href="#daftar" data-major-link="TKJ" aria-label="Tanya tentang TKJ">KENALI JURUSAN <span>↗</span></a></div></article>
                <article class="program-card program-akuntansi"><div class="program-card-head"><span class="program-index">02 / JURUSAN</span><img src="assets/img/logo-akuntansi.svg" alt="Logo Akuntansi"></div><div class="program-symbol symbol-akuntansi">₊</div><div class="program-copy"><span class="program-tag">BISNIS & KEUANGAN</span><h3>Akuntansi<br>& Keuangan</h3><p>Latih ketelitian dan pelajari cara mengelola informasi keuangan untuk beragam kebutuhan usaha.</p><div class="program-skills"><span>AKUNTANSI</span><span>KEUANGAN</span><span>TELITI</span></div><a href="#daftar" data-major-link="Akuntansi" aria-label="Tanya tentang Akuntansi">KENALI JURUSAN <span>↗</span></a></div></article>
                <article class="program-card program-tkr"><div class="program-card-head"><span class="program-index">03 / JURUSAN</span><img src="assets/img/logo-tkr.svg" alt="Logo TKR"></div><div class="program-symbol symbol-tkr">⚙</div><div class="program-copy"><span class="program-tag">TEKNIK OTOMOTIF</span><h3>Teknik Kendaraan<br>Ringan</h3><p>Kenali sistem kendaraan, perawatan, dan teknologi otomotif melalui praktik yang terarah.</p><div class="program-skills"><span>OTOMOTIF</span><span>PERAWATAN</span><span>SISTEM</span></div><a href="#daftar" data-major-link="TKR" aria-label="Tanya tentang TKR">KENALI JURUSAN <span>↗</span></a></div></article>
            </div>
        </div>
    </section>

    <section class="pathfinder section-pad" id="penunjuk-jurusan">
        <div class="container pathfinder-shell">
            <div class="pathfinder-copy">
                <p class="eyebrow">FITUR PILIH JURUSAN</p>
                <h2>Belum yakin memilih?<br><span>Mulai dari minatmu.</span></h2>
                <p class="body-large">Pilih hal yang paling membuatmu penasaran. Ini petunjuk awal untuk mengenal jurusan—bukan tes dan bukan penentu pilihanmu.</p>
            </div>
            <div class="pathfinder-panel">
                <p class="pathfinder-question">HAL APA YANG PALING KAMU SUKA?</p>
                <div class="pathfinder-choices" role="group" aria-label="Pilih bidang yang paling kamu minati">
                    <button class="pathfinder-choice" type="button" data-major-choice="TKJ" aria-pressed="false">
                        <span class="choice-icon">⌘</span><span><strong>Teknologi & komputer</strong><small>Komputer, perangkat, dan jaringan.</small></span><i>01</i>
                    </button>
                    <button class="pathfinder-choice" type="button" data-major-choice="Akuntansi" aria-pressed="false">
                        <span class="choice-icon">₊</span><span><strong>Angka & keuangan</strong><small>Ketelitian dan informasi keuangan.</small></span><i>02</i>
                    </button>
                    <button class="pathfinder-choice" type="button" data-major-choice="TKR" aria-pressed="false">
                        <span class="choice-icon">⚙</span><span><strong>Kendaraan & mesin</strong><small>Sistem kendaraan dan perawatannya.</small></span><i>03</i>
                    </button>
                </div>
                <div class="pathfinder-result" id="pathfinder-result" aria-live="polite" aria-atomic="true">
                    <span class="result-icon">?</span>
                    <p><strong>Pilih minatmu untuk melihat petunjuk.</strong><small>Kamu tetap bebas memilih jurusan yang paling sesuai.</small></p>
                </div>
                <a class="button button-dark pathfinder-cta" href="#daftar" hidden>LANJUT KE FORMULIR <span>↗</span></a>
            </div>
        </div>
    </section>

    <section class="promise section-pad"><div class="container promise-grid"><div class="promise-art"><div class="promise-ring ring-a"></div><div class="promise-ring ring-b"></div><div class="promise-center"><img src="assets/img/logo-sekolah.svg" alt="Logo sekolah"></div><span class="promise-chip chip-one">KOMPETEN</span><span class="promise-chip chip-two">BERKARAKTER</span><span class="promise-chip chip-three">SIAP BERKARYA</span></div><div class="promise-copy"><p class="eyebrow">BEKAL PETUALANGAN / CARA KAMI BELAJAR</p><h2>Berani mencoba.<br><span>Terus bertumbuh.</span></h2><p class="body-large">Belajar terasa lebih berarti saat kamu ikut mencoba. Di sini, rasa ingin tahu, kerja sama, dan latihan jadi bagian dari perjalananmu.</p><div class="promise-points"><div><span>01</span><p><strong>Belajar sambil praktik</strong><small>Hubungkan pelajaran dengan pengalaman nyata.</small></p></div><div><span>02</span><p><strong>Tumbuh bersama</strong><small>Dapatkan bimbingan dari guru dan komunitas sekolah.</small></p></div><div><span>03</span><p><strong>Siap untuk langkah berikutnya</strong><small>Bangun kebiasaan dan kemampuan yang berguna untuk masa depan.</small></p></div></div></div></div></section>

    <section class="news section-pad" id="berita"><div class="container"><div class="section-heading"><div><p class="eyebrow">03 / UPDATE DUNIA BNB</p><h2>Ada cerita baru<br><span>dari sekolah!</span></h2></div><p class="heading-note">Intip kabar, kegiatan, dan momen seru dari keluarga besar SMK Bangun Nusa Bangsa.</p></div>
        <?php if ($news): ?><div class="news-grid"><?php foreach ($news as $item): ?><article class="news-card"><div class="news-image"><span class="news-image-mark">BNB</span><span class="news-date"><?= e(format_date($item['created_at'])) ?></span></div><div class="news-card-content"><span class="news-category"><?= e($item['category']) ?></span><h3><?= e($item['title']) ?></h3><p><?= e($item['excerpt']) ?></p></div></article><?php endforeach; ?></div>
        <?php else: ?><div class="news-empty"><span class="empty-mark">✳</span><div><strong>Area cerita masih disiapkan</strong><p>Belum ada update terbaru. Cek kembali nanti untuk kabar dan momen dari SMK BNB.</p></div><span class="empty-arrow">↗</span></div><?php endif; ?>
    </div></section>

    <section class="admissions section-pad" id="daftar"><div class="container admission-shell"><div class="admission-copy"><p class="eyebrow">MISI BARU · KONSULTASI & PPDB</p><h2>Petualanganmu<br><em>mulai di sini.</em></h2><p>Penasaran dengan jurusan atau ingin tahu info pendaftaran? Kirim pesanmu—tim kami siap membantu menjawab dan menunjukkan langkah berikutnya.</p><div class="admission-note"><span>✦</span> Tinggalkan kontak, kami akan menghubungimu.</div></div><form class="inquiry-form" method="post" action="#daftar"><h3>MULAI MISIMU</h3><p class="form-subtitle">Isi data singkat, lalu tim kami akan menghubungimu.</p>
        <?php if ($notice !== ''): ?><div class="alert alert-<?= e($noticeType) ?>"><?= e($notice) ?></div><?php endif; ?>
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="form_action" value="inquiry">
        <label>Nama lengkap<input type="text" name="name" placeholder="Tulis nama lengkapmu" maxlength="120" required></label>
        <div class="form-row"><label>Nomor WhatsApp<input type="tel" name="phone" placeholder="Contoh: 08xx xxxx xxxx" maxlength="30" required></label><label>Email aktif<input type="email" name="email" placeholder="nama@email.com" maxlength="160" required></label></div>
        <label>Jurusan yang diminati<select name="major" required><option value="">Pilih jurusan</option><option>TKJ</option><option>Akuntansi</option><option>TKR</option></select></label>
        <label>Pesan (opsional)<textarea name="message" placeholder="Apa yang ingin kamu tanyakan?" rows="3" maxlength="1000"></textarea></label>
        <button class="button button-dark form-submit" type="submit">KIRIM PESAN <span>▶</span></button><small class="privacy-note">Kontakmu digunakan untuk menindaklanjuti pertanyaan ini.</small>
    </form></div></section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
