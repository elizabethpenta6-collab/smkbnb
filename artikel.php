<?php
require_once __DIR__ . '/config/database.php';

$pdo = getDB();

$q = trim($_GET['q'] ?? '');
$catSlug = trim($_GET['kategori'] ?? '');
$page = max(1, (int)($_GET['halaman'] ?? 1));
$perPage = 6;
$offset = ($page - 1) * $perPage;

// Ambil semua kategori + jumlah artikel terbit
$categories = $pdo->query("
    SELECT c.*, COUNT(a.id) AS total_articles
    FROM categories c
    LEFT JOIN articles a ON a.category_id = c.id AND a.status = 'published'
    GROUP BY c.id
    ORDER BY c.name ASC
")->fetchAll();

// Build query filter dinamis
$where = ["a.status = 'published'"];
$params = [];

if ($q !== '') {
    $where[] = "(a.title LIKE ? OR a.excerpt LIKE ? OR a.content LIKE ?)";
    $like = '%' . $q . '%';
    $params[] = $like;
    $params[] = $like;
    $params[] = $like;
}

if ($catSlug !== '') {
    $where[] = "c.slug = ?";
    $params[] = $catSlug;
}

$whereSql = implode(' AND ', $where);

$countStmt = $pdo->prepare("
    SELECT COUNT(*)
    FROM articles a
    JOIN categories c ON a.category_id = c.id
    WHERE $whereSql
");
$countStmt->execute($params);
$totalArticles = (int)$countStmt->fetchColumn();
$totalPages = max(1, (int)ceil($totalArticles / $perPage));
if ($page > $totalPages) {
    $page = $totalPages;
    $offset = ($page - 1) * $perPage;
}

$listSql = "
    SELECT a.*, c.name AS category_name, c.slug AS category_slug
    FROM articles a
    JOIN categories c ON a.category_id = c.id
    WHERE $whereSql
    ORDER BY a.published_at DESC, a.id DESC
    LIMIT $perPage OFFSET $offset
";
$stmt = $pdo->prepare($listSql);
$stmt->execute($params);
$articles = $stmt->fetchAll();

// Sidebar artikel populer
$popularArticles = $pdo->query("
    SELECT id, title, slug, image, views, published_at, created_at
    FROM articles
    WHERE status = 'published'
    ORDER BY views DESC, id DESC
    LIMIT 4
")->fetchAll();

$pageTitle = 'Artikel & Berita Sekolah — ' . SITE_NAME;
require_once __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <div class="breadcrumb">
            <a href="<?= e(base_url('index.php')) ?>">Beranda</a>
            <span>/</span>
            <span>Artikel &amp; Berita</span>
        </div>
        <h1>Portal Artikel &amp; Berita Sekolah</h1>
        <p>Kumpulan liputan prestasi siswa, artikel edukasi kejuruan AKL/TKJ/TKR, berita kemitraan industri, dan pengumuman resmi PPDB.</p>
    </div>
</section>

<section class="section section-alt">
    <div class="container">
        <div class="portal-layout">
            <!-- Main Content -->
            <div>
                <div class="filter-bar">
                    <form action="<?= e(base_url('artikel.php')) ?>" method="GET" class="search-form">
                        <?php if ($catSlug !== ''): ?>
                            <input type="hidden" name="kategori" value="<?= e($catSlug) ?>">
                        <?php endif; ?>
                        <input type="text" name="q" value="<?= e($q) ?>" class="form-control" placeholder="Cari judul atau topik artikel...">
                        <button type="submit" class="btn btn-primary btn-sm">Cari</button>
                        <?php if ($q !== '' || $catSlug !== ''): ?>
                            <a href="<?= e(base_url('artikel.php')) ?>" class="btn btn-outline btn-sm">Reset</a>
                        <?php endif; ?>
                    </form>
                    <div style="font-size:0.86rem;color:var(--slate-600);font-weight:600;">
                        Menampilkan <?= count($articles) ?> dari <?= $totalArticles ?> artikel
                    </div>
                </div>

                <?php if (empty($articles)): ?>
                    <div class="admin-card" style="text-align:center;padding:3rem 1.5rem;">
                        <h3 style="color:var(--navy-900);margin-bottom:0.5rem;">Artikel Tidak Ditemukan</h3>
                        <p style="color:var(--slate-600);margin-bottom:1.25rem;">Coba ubah kata kunci pencarian atau pilih kategori lain.</p>
                        <a href="<?= e(base_url('artikel.php')) ?>" class="btn btn-primary btn-sm">Lihat Semua Artikel</a>
                    </div>
                <?php else: ?>
                    <div class="articles-grid" style="grid-template-columns: repeat(2, 1fr);">
                        <?php foreach ($articles as $art): ?>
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
                                        <span><?= (int)$art['views'] ?>x dibaca</span>
                                    </div>
                                    <h2 class="article-title">
                                        <a href="<?= e(base_url('artikel-detail.php?slug=' . urlencode($art['slug']))) ?>">
                                            <?= e($art['title']) ?>
                                        </a>
                                    </h2>
                                    <p class="article-excerpt"><?= e($art['excerpt']) ?></p>
                                    <a href="<?= e(base_url('artikel-detail.php?slug=' . urlencode($art['slug']))) ?>" class="article-readmore">
                                        Baca Selengkapnya &rarr;
                                    </a>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>

                    <?php if ($totalPages > 1): ?>
                        <div class="pagination">
                            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                                <?php
                                    $queryParams = array_filter([
                                        'q' => $q !== '' ? $q : null,
                                        'kategori' => $catSlug !== '' ? $catSlug : null,
                                        'halaman' => $i,
                                    ]);
                                    $url = base_url('artikel.php?' . http_build_query($queryParams));
                                ?>
                                <a href="<?= e($url) ?>" class="page-link <?= $i === $page ? 'active' : '' ?>"><?= $i ?></a>
                            <?php endfor; ?>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
            </div>

            <!-- Sidebar -->
            <aside>
                <div class="sidebar-card">
                    <h3 class="sidebar-title">Kategori Artikel</h3>
                    <ul class="cat-list">
                        <li>
                            <a href="<?= e(base_url('artikel.php')) ?>" class="<?= $catSlug === '' ? 'active' : '' ?>">
                                <span>Semua Kategori</span>
                                <span class="cat-count"><?= array_sum(array_column($categories, 'total_articles')) ?></span>
                            </a>
                        </li>
                        <?php foreach ($categories as $cat): ?>
                            <li>
                                <a href="<?= e(base_url('artikel.php?kategori=' . urlencode($cat['slug']))) ?>"
                                   class="<?= $catSlug === $cat['slug'] ? 'active' : '' ?>">
                                    <span><?= e($cat['name']) ?></span>
                                    <span class="cat-count"><?= (int)$cat['total_articles'] ?></span>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <div class="sidebar-card">
                    <h3 class="sidebar-title">Artikel Terpopuler</h3>
                    <?php foreach ($popularArticles as $pop): ?>
                        <?php $popImg = !empty($pop['image']) ? base_url($pop['image']) : base_url('assets/images/hero-school.jpg'); ?>
                        <a href="<?= e(base_url('artikel-detail.php?slug=' . urlencode($pop['slug']))) ?>" class="popular-item">
                            <img src="<?= e($popImg) ?>" alt="<?= e($pop['title']) ?>">
                            <div>
                                <h5><?= e($pop['title']) ?></h5>
                                <span><?= (int)$pop['views'] ?>x dibaca</span>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>

                <div class="sidebar-card" style="background:linear-gradient(145deg,var(--navy-900),var(--navy-800));color:#fff;border:none;">
                    <h3 style="font-size:1.05rem;margin-bottom:0.5rem;">Kelola Artikel di CMS Admin</h3>
                    <p style="font-size:0.86rem;color:rgba(255,255,255,0.8);margin-bottom:1rem;">
                        Tim admin &amp; humas sekolah dapat menambah, mengedit, mengunggah foto, dan menerbitkan artikel baru langsung dari Dashboard.
                    </p>
                    <a href="<?= e(base_url('admin/login.php')) ?>" class="btn btn-gold btn-sm" style="width:100%;justify-content:center;">Masuk Panel Admin</a>
                </div>
            </aside>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
