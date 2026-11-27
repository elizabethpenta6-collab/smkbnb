<?php
$adminTitle = 'Dashboard Utama';
require_once __DIR__ . '/includes/header.php';

$totalArticles = (int)$pdo->query("SELECT COUNT(*) FROM articles")->fetchColumn();
$publishedArticles = (int)$pdo->query("SELECT COUNT(*) FROM articles WHERE status = 'published'")->fetchColumn();
$totalViews = (int)$pdo->query("SELECT COALESCE(SUM(views), 0) FROM articles")->fetchColumn();
$totalMessages = (int)$pdo->query("SELECT COUNT(*) FROM messages")->fetchColumn();

$recentArticles = $pdo->query("
    SELECT a.*, c.name AS category_name
    FROM articles a
    JOIN categories c ON a.category_id = c.id
    ORDER BY a.created_at DESC, a.id DESC
    LIMIT 6
")->fetchAll();
?>

<div class="kpi-grid">
    <div class="kpi-card">
        <span>Total Artikel</span>
        <strong><?= $totalArticles ?></strong>
    </div>
    <div class="kpi-card">
        <span>Artikel Terbit (Published)</span>
        <strong style="color:var(--emerald-600);"><?= $publishedArticles ?></strong>
    </div>
    <div class="kpi-card">
        <span>Total Pembaca Artikel</span>
        <strong style="color:var(--navy-700);"><?= number_format($totalViews, 0, ',', '.') ?></strong>
    </div>
    <div class="kpi-card">
        <span>Pesan &amp; Tanya PPDB</span>
        <strong style="color:var(--gold-600);"><?= $totalMessages ?></strong>
    </div>
</div>

<div class="admin-card">
    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:1rem;margin-bottom:1.15rem;">
        <div>
            <h2 style="font-size:1.1rem;color:var(--navy-900);">Artikel Terbaru di Database</h2>
            <p style="font-size:0.86rem;color:var(--slate-500);">Kelola berita sekolah, prestasi siswa, dan pengumuman PPDB.</p>
        </div>
        <a href="<?= e(base_url('admin/articles.php')) ?>" class="btn btn-outline btn-sm">Semua Artikel &rarr;</a>
    </div>

    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Judul Artikel</th>
                    <th>Kategori</th>
                    <th>Status</th>
                    <th>Dibaca</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($recentArticles as $art): ?>
                    <tr>
                        <td>
                            <strong style="color:var(--navy-900);"><?= e($art['title']) ?></strong>
                            <div style="font-size:0.78rem;color:var(--slate-500);">Oleh <?= e($art['author_name']) ?></div>
                        </td>
                        <td><?= e($art['category_name']) ?></td>
                        <td>
                            <span class="pill <?= $art['status'] === 'published' ? 'pill-published' : 'pill-draft' ?>">
                                <?= $art['status'] === 'published' ? 'Terbit' : 'Draft' ?>
                            </span>
                        </td>
                        <td><?= (int)$art['views'] ?>x</td>
                        <td style="font-size:0.84rem;"><?= e(format_tanggal($art['published_at'] ?? $art['created_at'])) ?></td>
                        <td>
                            <a href="<?= e(base_url('admin/article-edit.php?id=' . (int)$art['id'])) ?>" class="btn btn-outline btn-sm">Edit</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
