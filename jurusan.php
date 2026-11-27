<?php
require_once __DIR__ . '/config/database.php';

$pdo = getDB();
$slug = trim($_GET['slug'] ?? '');
$allMajors = $pdo->query("SELECT * FROM majors ORDER BY id ASC")->fetchAll();

$selectedMajor = null;
if ($slug !== '') {
    $stmt = $pdo->prepare("SELECT * FROM majors WHERE slug = ? LIMIT 1");
    $stmt->execute([$slug]);
    $selectedMajor = $stmt->fetch();
}

$pageTitle = $selectedMajor
    ? $selectedMajor['name'] . ' (' . $selectedMajor['code'] . ') — ' . SITE_NAME
    : 'Program Keahlian (Akuntansi, TKJ, TKR) — ' . SITE_NAME;

require_once __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <div class="breadcrumb">
            <a href="<?= e(base_url('index.php')) ?>">Beranda</a>
            <span>/</span>
            <a href="<?= e(base_url('jurusan.php')) ?>">Program Keahlian</a>
            <?php if ($selectedMajor): ?>
                <span>/</span>
                <span><?= e($selectedMajor['code']) ?></span>
            <?php endif; ?>
        </div>
        <h1><?= $selectedMajor ? e($selectedMajor['name']) . ' (' . e($selectedMajor['code']) . ')' : 'Program Keahlian Unggulan' ?></h1>
        <p><?= $selectedMajor ? e($selectedMajor['tagline']) : 'Tiga kompetensi keahlian masa depan yang diselaraskan langsung dengan kebutuhan dunia usaha dan industri modern.' ?></p>
    </div>
</section>

<section class="section">
    <div class="container">
        <!-- Switcher Tabs -->
        <div style="display:flex;flex-wrap:wrap;gap:0.65rem;margin-bottom:2.5rem;">
            <a href="<?= e(base_url('jurusan.php')) ?>" class="btn btn-sm <?= !$selectedMajor ? 'btn-primary' : 'btn-outline' ?>">Semua Jurusan (3)</a>
            <?php foreach ($allMajors as $m): ?>
                <a href="<?= e(base_url('jurusan.php?slug=' . urlencode($m['slug']))) ?>"
                   class="btn btn-sm <?= ($selectedMajor && $selectedMajor['slug'] === $m['slug']) ? 'btn-primary' : 'btn-outline' ?>">
                    <?= e($m['code']) ?> — <?= e($m['name']) ?>
                </a>
            <?php endforeach; ?>
        </div>

        <?php if ($selectedMajor): ?>
            <?php
                $competencies = array_filter(explode('|', $selectedMajor['competencies']));
                $careers = array_filter(explode('|', $selectedMajor['career_prospects']));
                $facilities = array_filter(explode('|', $selectedMajor['facilities']));
                $badgeClass = strtolower($selectedMajor['code']) === 'akl' ? 'badge-akl' : (strtolower($selectedMajor['code']) === 'tkj' ? 'badge-tkj' : 'badge-tkr');
            ?>
            <div class="welcome-grid" style="align-items:start;margin-bottom:3rem;">
                <div>
                    <div class="hero-image-wrap" style="border:1px solid var(--slate-200);">
                        <img src="<?= e(base_url($selectedMajor['image'])) ?>" alt="<?= e($selectedMajor['name']) ?>">
                    </div>
                    <div class="admin-card" style="margin-top:1.5rem;">
                        <h4 style="color:var(--navy-900);margin-bottom:0.75rem;">Informasi Program Keahlian</h4>
                        <div style="display:flex;flex-direction:column;gap:0.55rem;font-size:0.92rem;">
                            <div style="display:flex;justify-content:space-between;">
                                <span style="color:var(--slate-500);">Kode Jurusan</span>
                                <span class="badge-code <?= e($badgeClass) ?>"><?= e($selectedMajor['code']) ?></span>
                            </div>
                            <div style="display:flex;justify-content:space-between;">
                                <span style="color:var(--slate-500);">Kepala Program</span>
                                <strong><?= e($selectedMajor['head_of_program']) ?></strong>
                            </div>
                            <div style="display:flex;justify-content:space-between;">
                                <span style="color:var(--slate-500);">Daya Tampung / Kuota</span>
                                <strong><?= (int)$selectedMajor['quota'] ?> Siswa / Tahun</strong>
                            </div>
                            <div style="display:flex;justify-content:space-between;">
                                <span style="color:var(--slate-500);">Durasi Pendidikan</span>
                                <strong>3 Tahun (Termasuk PKL 6 Bulan)</strong>
                            </div>
                        </div>
                        <a href="<?= e(base_url('kontak.php?jurusan=' . urlencode($selectedMajor['code']) . '#form-ppdb')) ?>" class="btn btn-gold" style="width:100%;justify-content:center;margin-top:1.25rem;">
                            Daftar Jurusan <?= e($selectedMajor['code']) ?> Sekarang
                        </a>
                    </div>
                </div>

                <div>
                    <span class="section-eyebrow">Deskripsi Kompetensi</span>
                    <h2 class="section-title" style="margin-bottom:1rem;">Mengenal Jurusan <?= e($selectedMajor['name']) ?></h2>
                    <p style="font-size:1.02rem;color:var(--slate-700);margin-bottom:1.75rem;">
                        <?= e($selectedMajor['description']) ?>
                    </p>

                    <div class="admin-card">
                        <h3 style="color:var(--navy-900);margin-bottom:0.85rem;">Materi &amp; Kompetensi Inti yang Dipelajari</h3>
                        <ul style="padding-left:1.25rem;display:flex;flex-direction:column;gap:0.5rem;">
                            <?php foreach ($competencies as $item): ?>
                                <li><strong><?= e($item) ?></strong></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>

                    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(250px,1fr));gap:1.25rem;">
                        <div class="admin-card">
                            <h3 style="color:var(--navy-900);margin-bottom:0.85rem;">Prospek Karier Lulusan</h3>
                            <ul style="padding-left:1.25rem;display:flex;flex-direction:column;gap:0.45rem;font-size:0.92rem;">
                                <?php foreach ($careers as $item): ?>
                                    <li><?= e($item) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                        <div class="admin-card">
                            <h3 style="color:var(--navy-900);margin-bottom:0.85rem;">Fasilitas Praktik Khusus</h3>
                            <ul style="padding-left:1.25rem;display:flex;flex-direction:column;gap:0.45rem;font-size:0.92rem;">
                                <?php foreach ($facilities as $item): ?>
                                    <li><?= e($item) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="majors-grid">
                <?php foreach ($allMajors as $m): ?>
                    <?php
                        $competencies = array_slice(explode('|', $m['competencies']), 0, 4);
                        $badgeClass = strtolower($m['code']) === 'akl' ? 'badge-akl' : (strtolower($m['code']) === 'tkj' ? 'badge-tkj' : 'badge-tkr');
                    ?>
                    <article class="major-card">
                        <div class="major-thumb">
                            <img src="<?= e(base_url($m['image'])) ?>" alt="<?= e($m['name']) ?>">
                            <span class="major-code-pill <?= e($badgeClass) ?>"><?= e($m['code']) ?></span>
                        </div>
                        <div class="major-body">
                            <h2 class="major-title"><?= e($m['name']) ?></h2>
                            <p class="major-desc"><?= e($m['description']) ?></p>
                            <div class="major-tags">
                                <?php foreach ($competencies as $comp): ?>
                                    <span class="major-tag"><?= e($comp) ?></span>
                                <?php endforeach; ?>
                            </div>
                            <div class="major-footer">
                                <span class="major-quota">Ka. Prodi: <?= e($m['head_of_program']) ?></span>
                                <a href="<?= e(base_url('jurusan.php?slug=' . urlencode($m['slug']))) ?>" class="article-readmore">
                                    Selengkapnya &rarr;
                                </a>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
