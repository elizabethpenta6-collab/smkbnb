<?php
require_once __DIR__ . '/config/database.php';

$pdo = getDB();

// Ambil 3 Jurusan Unggulan
$majors = $pdo->query("SELECT * FROM majors ORDER BY id ASC")->fetchAll();

// Ambil 6 Artikel Terbaru yang Published
$stmtArticles = $pdo->query("
    SELECT a.*, c.name AS category_name, c.slug AS category_slug
    FROM articles a
    JOIN categories c ON a.category_id = c.id
    WHERE a.status = 'published'
    ORDER BY a.is_featured DESC, a.published_at DESC, a.id DESC
    LIMIT 6
");
$latestArticles = $stmtArticles->fetchAll();

$pageTitle = 'SMK Bangun Nusa Bangsa — Sekolah Vokasi Pusat Keunggulan (AKL, TKJ, TKR)';
require_once __DIR__ . '/includes/header.php';
?>

<!-- Hero Section -->
<section class="hero">
    <div class="container hero-grid">
        <div>
            <div class="hero-badge">
                &#9733; Terakreditasi A (Unggul) &bull; Sekolah Pusat Keunggulan
            </div>
            <h1 class="hero-title">
                Membangun Generasi <span>Terampil, Cerdas,</span> dan Siap Kerja Industri
            </h1>
            <p class="hero-desc">
                SMK Bangun Nusa Bangsa memadukan kurikulum berbasis industri (Link &amp; Match DUDI), sertifikasi kompetensi LSP P1, dan pembelajaran praktik modern untuk 3 jurusan unggulan: <strong>Akuntansi</strong>, <strong>TKJ</strong>, dan <strong>TKR</strong>.
            </p>
            <div class="hero-actions">
                <a href="<?= e(base_url('kontak.php#form-ppdb')) ?>" class="btn btn-gold btn-lg">Daftar PPDB 2027/2028</a>
                <a href="#jurusan-unggulan" class="btn btn-outline-light btn-lg">Jelajahi 3 Jurusan</a>
            </div>
            <div class="hero-highlights">
                <div class="hero-hl-item">
                    <strong>94%</strong>
                    <span>Terserap Kerja &amp; Kuliah</span>
                </div>
                <div class="hero-hl-item">
                    <strong>45+</strong>
                    <span>Mitra Industri (DUDI)</span>
                </div>
                <div class="hero-hl-item">
                    <strong>LSP P1</strong>
                    <span>Uji Sertifikasi Resmi BNSP</span>
                </div>
            </div>
        </div>

        <div class="hero-visual">
            <div class="hero-image-wrap">
                <img src="<?= e(base_url('assets/images/hero-school.jpg')) ?>" alt="Kampus SMK Bangun Nusa Bangsa">
            </div>
            <div class="hero-float-card">
                <div class="hero-float-icon">&#10003;</div>
                <div>
                    <strong>Penerimaan Siswa Baru</strong>
                    <span>Gelombang 1 dibuka untuk AKL, TKJ &amp; TKR</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Quick Stats Bar -->
<section class="stats-strip">
    <div class="container">
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number" data-count="1250" data-suffix="+">1.250+</div>
                <div class="stat-label">Peserta Didik Aktif</div>
            </div>
            <div class="stat-card">
                <div class="stat-number" data-count="3">3</div>
                <div class="stat-label">Program Keahlian Unggulan</div>
            </div>
            <div class="stat-card">
                <div class="stat-number" data-count="45" data-suffix="+">45+</div>
                <div class="stat-label">Perusahaan Mitra Industri</div>
            </div>
            <div class="stat-card">
                <div class="stat-number" data-count="94" data-suffix="%">94%</div>
                <div class="stat-label">Tingkat Keterserapan Lulusan</div>
            </div>
        </div>
    </div>
</section>

<!-- Sambutan Kepala Sekolah & Profil Singkat -->
<section class="section">
    <div class="container welcome-grid">
        <div class="welcome-card">
            <span class="section-eyebrow" style="background: rgba(245,158,11,0.18); color: #FCD34D;">Sambutan Kepala Sekolah</span>
            <p class="welcome-quote">
                &ldquo;Di SMK Bangun Nusa Bangsa, setiap siswa tidak hanya dibekali pengetahuan teori di kelas, tetapi ditempa langsung di laboratorium dan bengkel berstandar industri agar lulus dengan sertifikat kompetensi yang diakui dunia usaha.&rdquo;
            </p>
            <div class="principal-info">
                <div class="principal-avatar">AF</div>
                <div>
                    <strong style="display:block;font-size:1rem;">Drs. H. Ahmad Fauzi, M.Pd.</strong>
                    <span style="font-size:0.84rem;color:rgba(255,255,255,0.75);">Kepala SMK Bangun Nusa Bangsa</span>
                </div>
            </div>
        </div>

        <div>
            <span class="section-eyebrow">Tentang Sekolah Kami</span>
            <h2 class="section-title">Pendidikan Vokasi Modern Berstandar Nasional &amp; Industri</h2>
            <p class="section-subtitle" style="max-width:100%;">
                Berdiri dengan komitmen mencetak talenta unggul yang siap menghadapi era ekonomi digital dan otomasi industri, kami menerapkan porsi pembelajaran <strong>70% praktik kejuruan</strong> dan <strong>30% teori adaptif</strong>.
            </p>

            <div class="pillar-list">
                <div class="pillar-item">
                    <strong>Kurikulum Merdeka &amp; DUDI</strong>
                    <span>Disinkronkan langsung bersama praktisi perusahaan mitra.</span>
                </div>
                <div class="pillar-item">
                    <strong>Lab &amp; Bengkel Lengkap</strong>
                    <span>Fasilitas praktik 1 siswa 1 perangkat dengan peralatan mutakhir.</span>
                </div>
                <div class="pillar-item">
                    <strong>Bursa Kerja Khusus (BKK)</strong>
                    <span>Penyaluran kerja resmi ke perusahaan nasional &amp; multinasional.</span>
                </div>
                <div class="pillar-item">
                    <strong>Karakter &amp; Kedisiplinan</strong>
                    <span>Pembiasaan budaya kerja industri 5R, etos kerja, dan kepemimpinan.</span>
                </div>
            </div>

            <a href="<?= e(base_url('profil.php')) ?>" class="btn btn-outline">Pelajari Profil Lengkap Sekolah &rarr;</a>
        </div>
    </div>
</section>

<!-- 3 Program Keahlian Unggulan -->
<section class="section section-alt" id="jurusan-unggulan">
    <div class="container">
        <div class="section-header centered">
            <span class="section-eyebrow">Kompetensi Keahlian</span>
            <h2 class="section-title">3 Program Keahlian Unggulan</h2>
            <p class="section-subtitle">
                Pilih jalur keahlian masa depan yang paling sesuai dengan minat, bakat, dan prospek karier impianmu.
            </p>
        </div>

        <div class="majors-grid">
            <?php foreach ($majors as $m): ?>
                <?php
                    $competencies = array_slice(explode('|', $m['competencies']), 0, 3);
                    $badgeClass = strtolower($m['code']) === 'akl' ? 'badge-akl' : (strtolower($m['code']) === 'tkj' ? 'badge-tkj' : 'badge-tkr');
                ?>
                <article class="major-card">
                    <div class="major-thumb">
                        <img src="<?= e(base_url($m['image'])) ?>" alt="<?= e($m['name']) ?>">
                        <span class="major-code-pill <?= e($badgeClass) ?>"><?= e($m['code']) ?></span>
                    </div>
                    <div class="major-body">
                        <h3 class="major-title"><?= e($m['name']) ?></h3>
                        <p class="major-desc"><?= e($m['tagline']) ?></p>
                        <div class="major-tags">
                            <?php foreach ($competencies as $comp): ?>
                                <span class="major-tag"><?= e($comp) ?></span>
                            <?php endforeach; ?>
                        </div>
                        <div class="major-footer">
                            <span class="major-quota">Kuota: <?= (int)$m['quota'] ?> Siswa/Tahun</span>
                            <a href="<?= e(base_url('jurusan.php?slug=' . urlencode($m['slug']))) ?>" class="article-readmore">
                                Detail Jurusan &rarr;
                            </a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Keunggulan & Mitra Industri -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <div>
                <span class="section-eyebrow">Keunggulan Kami</span>
                <h2 class="section-title">Mengapa Memilih SMK Bangun Nusa Bangsa?</h2>
            </div>
            <a href="<?= e(base_url('kontak.php')) ?>" class="btn btn-outline">Jadwalkan Kunjungan Kampus</a>
        </div>

        <div class="features-grid">
            <div class="feature-box">
                <div class="feature-icon">&#127891;</div>
                <h3>Sertifikat BNSP &amp; Vendor</h3>
                <p>Lulusan dibekali sertifikat kompetensi LSP P1 serta sertifikasi Cisco, MikroTik, Accurate, dan standar ATPM.</p>
            </div>
            <div class="feature-box">
                <div class="feature-icon">&#128188;</div>
                <h3>Magang PKL Terjamin</h3>
                <p>Penempatan Praktik Kerja Lapangan selama 6 bulan di jaringan perusahaan mitra sesuai bidang keahlian.</p>
            </div>
            <div class="feature-box">
                <div class="feature-icon">&#128640;</div>
                <h3>Program Teaching Factory</h3>
                <p>Siswa mengerjakan proyek riil seperti Bank Mini Sekolah, Jasa Jaringan Kampus, dan Bengkel Umum Sekolah.</p>
            </div>
            <div class="feature-box">
                <div class="feature-icon">&#127942;</div>
                <h3>Prestasi LKS &amp; Beasiswa</h3>
                <p>Pembinaan intensif Lomba Kompetensi Siswa tingkat provinsi &amp; nasional serta beasiswa prestasi tiap semester.</p>
            </div>
        </div>

        <div class="partners-bar">
            <div class="partners-label">Mitra Industri &amp; Dunia Usaha (DUDI) Terpercaya</div>
            <div class="partners-list">
                <span class="partner-chip">Telkom Indonesia Regional</span>
                <span class="partner-chip">MikroTik Academy</span>
                <span class="partner-chip">Accurate Accounting Partner</span>
                <span class="partner-chip">Auto2000 &amp; Astra Group</span>
                <span class="partner-chip">Bank BRI &amp; BPR Mitra</span>
                <span class="partner-chip">Biznet Fiber Infrastructure</span>
            </div>
        </div>
    </div>
</section>

<!-- Artikel & Berita Terbaru -->
<section class="section section-alt">
    <div class="container">
        <div class="section-header">
            <div>
                <span class="section-eyebrow">Berita &amp; Wawasan</span>
                <h2 class="section-title">Artikel &amp; Informasi Sekolah Terbaru</h2>
            </div>
            <a href="<?= e(base_url('artikel.php')) ?>" class="btn btn-primary">Lihat Semua Artikel &rarr;</a>
        </div>

        <?php if (empty($latestArticles)): ?>
            <div class="admin-card" style="text-align:center;">
                <p>Belum ada artikel yang diterbitkan saat ini.</p>
            </div>
        <?php else: ?>
            <div class="articles-grid">
                <?php foreach ($latestArticles as $art): ?>
                    <?php $imgSrc = !empty($art['image']) ? base_url($art['image']) : base_url('assets/images/hero-school.jpg'); ?>
                    <article class="article-card">
                        <div class="article-thumb">
                            <a href="<?= e(base_url('artikel-detail.php?slug=' . urlencode($art['slug']))) ?>">
                                <img src="<?= e($imgSrc) ?>" alt="<?= e($art['title']) ?>">
                            </a>
                            <span class="article-cat-badge"><?= e($art['category_name']) ?></span>
                        </div>
                        <div class="article-body">
                            <div class="article-meta">
                                <span><?= e(format_tanggal($art['published_at'] ?? $art['created_at'])) ?></span>
                                <span>&bull;</span>
                                <span><?= (int)$art['views'] ?> dibaca</span>
                            </div>
                            <h3 class="article-title">
                                <a href="<?= e(base_url('artikel-detail.php?slug=' . urlencode($art['slug']))) ?>">
                                    <?= e($art['title']) ?>
                                </a>
                            </h3>
                            <p class="article-excerpt"><?= e($art['excerpt']) ?></p>
                            <a href="<?= e(base_url('artikel-detail.php?slug=' . urlencode($art['slug']))) ?>" class="article-readmore">
                                Baca Selengkapnya &rarr;
                            </a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- CTA PPDB Banner -->
<section class="section">
    <div class="container">
        <div class="cta-banner">
            <div>
                <h2>Siap Bergabung Bersama SMK Bangun Nusa Bangsa?</h2>
                <p>Raih masa depan gemilang melalui program keahlian Akuntansi, TKJ, dan TKR. Konsultasikan pilihan jurusan atau ajukan pendaftaran PPDB sekarang juga.</p>
            </div>
            <div style="display:flex;gap:0.85rem;flex-wrap:wrap;">
                <a href="<?= e(base_url('kontak.php#form-ppdb')) ?>" class="btn btn-gold btn-lg">Daftar / Tanya PPDB</a>
                <a href="<?= e(base_url('jurusan.php')) ?>" class="btn btn-outline-light btn-lg">Bandingkan Jurusan</a>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
