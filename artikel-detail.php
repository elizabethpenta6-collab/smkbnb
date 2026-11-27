<?php
require_once __DIR__ . '/config/database.php';

$pdo = getDB();
$slug = trim($_GET['slug'] ?? '');

$stmt = $pdo->prepare("
    SELECT a.*, c.name AS category_name, c.slug AS category_slug
    FROM articles a
    JOIN categories c ON a.category_id = c.id
    WHERE a.slug = ? AND a.status = 'published'
    LIMIT 1
");
$stmt->execute([$slug]);
$article = $stmt->fetch();

if (!$article) {
    http_response_code(404);
    $pageTitle = 'Artikel Tidak Ditemukan — ' . SITE_NAME;
    require_once __DIR__ . '/includes/header.php';
    echo '<section class="section"><div class="container"><div class="admin-card" style="text-align:center;padding:3rem;">';
    echo '<h2 style="color:var(--navy-900);margin-bottom:0.75rem;">Artikel Tidak Ditemukan</h2>';
    echo '<p style="margin-bottom:1.5rem;">Maaf, artikel yang Anda cari tidak tersedia atau belum diterbitkan.</p>';
    echo '<a href="' . e(base_url('artikel.php')) . '" class="btn btn-primary">Kembali ke Portal Artikel</a>';
    echo '</div></div></section>';
    require_once __DIR__ . '/includes/footer.php';
    exit;
}

// Tambah jumlah views
$pdo->prepare("UPDATE articles SET views = views + 1 WHERE id = ?")->execute([$article['id']]);
$article['views']++;

// Artikel terkait di kategori sama / terbaru
$relStmt = $pdo->prepare("
    SELECT a.*, c.name AS category_name
    FROM articles a
    JOIN categories c ON a.category_id = c.id
    WHERE a.status = 'published' AND a.id != ?
    ORDER BY (a.category_id = ?) DESC, a.published_at DESC
    LIMIT 3
");
$relStmt->execute([$article['id'], $article['category_id']]);
$relatedArticles = $relStmt->fetchAll();

$categories = $pdo->query("
    SELECT c.*, COUNT(a.id) AS total_articles
    FROM categories c
    LEFT JOIN articles a ON a.category_id = c.id AND a.status = 'published'
    GROUP BY c.id
    ORDER BY c.name ASC
")->fetchAll();

$pageTitle = $article['title'] . ' — ' . SITE_NAME;
$pageDesc = $article['excerpt'];
require_once __DIR__ . '/includes/header.php';
$coverImg = !empty($article['image']) ? base_url($article['image']) : base_url('assets/images/hero-school.jpg');
?>

<section class="page-hero">
    <div class="container">
        <div class="breadcrumb">
            <a href="<?= e(base_url('index.php')) ?>">Beranda</a>
            <span>/</span>
            <a href="<?= e(base_url('artikel.php')) ?>">Artikel</a>
            <span>/</span>
            <a href="<?= e(base_url('artikel.php?kategori=' . urlencode($article['category_slug']))) ?>"><?= e($article['category_name']) ?></a>
        </div>
        <h1><?= e($article['title']) ?></h1>
        <p>
            Oleh <strong><?= e($article['author_name']) ?></strong>
            &bull; <?= e(format_tanggal($article['published_at'] ?? $article['created_at'], true)) ?>
            &bull; <?= e(reading_time($article['content'])) ?>
            &bull; <?= (int)$article['views'] ?>x dibaca
        </p>
    </div>
</section>

<section class="section section-alt">
    <div class="container">
        <div class="portal-layout">
            <article class="article-detail-card">
                <img src="<?= e($coverImg) ?>" alt="<?= e($article['title']) ?>" class="article-cover-lg">

                <div style="background:var(--slate-50);border-left:4px solid var(--navy-700);padding:1rem 1.25rem;border-radius:0 8px 8px 0;margin-bottom:1.5rem;font-weight:600;color:var(--navy-900);">
                    <?= e($article['excerpt']) ?>
                </div>

                <div class="article-prose">
                    <?= clean_article_html($article['content']) ?>
                </div>

                <div style="margin-top:2.5rem;padding-top:1.5rem;border-top:1px solid var(--slate-200);display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:1rem;">
                    <a href="<?= e(base_url('artikel.php')) ?>" class="btn btn-outline btn-sm">&larr; Kembali ke Semua Artikel</a>
                    <span class="pill pill-published">Kategori: <?= e($article['category_name']) ?></span>
                </div>
            </article>

            <aside>
                <div class="sidebar-card">
                    <h3 class="sidebar-title">Kategori Artikel</h3>
                    <ul class="cat-list">
                        <?php foreach ($categories as $cat): ?>
                            <li>
                                <a href="<?= e(base_url('artikel.php?kategori=' . urlencode($cat['slug']))) ?>"
                                   class="<?= $cat['id'] === $article['category_id'] ? 'active' : '' ?>">
                                    <span><?= e($cat['name']) ?></span>
                                    <span class="cat-count"><?= (int)$cat['total_articles'] ?></span>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <div class="sidebar-card">
                    <h3 class="sidebar-title">Artikel Terkait</h3>
                    <?php foreach ($relatedArticles as $rel): ?>
                        <?php $relImg = !empty($rel['image']) ? base_url($rel['image']) : base_url('assets/images/hero-school.jpg'); ?>
                        <a href="<?= e(base_url('artikel-detail.php?slug=' . urlencode($rel['slug']))) ?>" class="popular-item">
                            <img src="<?= e($relImg) ?>" alt="<?= e($rel['title']) ?>">
                            <div>
                                <h5><?= e($rel['title']) ?></h5>
                                <span><?= e($rel['category_name']) ?></span>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            </aside>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
