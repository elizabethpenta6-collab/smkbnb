<?php
require_once __DIR__ . '/../config/database.php';
require_admin();

$pdo = getDB();

// Handle Delete or Quick Status Toggle via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        set_flash('error', 'Token keamanan tidak valid.');
        header('Location: ' . base_url('admin/articles.php'));
        exit;
    }

    $action = $_POST['action'] ?? '';
    $id = (int)($_POST['id'] ?? 0);

    if ($id > 0 && $action === 'delete') {
        $stmt = $pdo->prepare('SELECT image FROM articles WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        if ($row) {
            $pdo->prepare('DELETE FROM articles WHERE id = ?')->execute([$id]);
            delete_uploaded_image($row['image']);
            set_flash('success', 'Artikel berhasil dihapus permanen.');
        }
    } elseif ($id > 0 && $action === 'toggle_status') {
        $stmt = $pdo->prepare('SELECT status FROM articles WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        if ($row) {
            $newStatus = $row['status'] === 'published' ? 'draft' : 'published';
            $publishedAt = $newStatus === 'published' ? date('Y-m-d H:i:s') : null;
            $pdo->prepare('UPDATE articles SET status = ?, published_at = COALESCE(published_at, ?) WHERE id = ?')
                ->execute([$newStatus, $publishedAt, $id]);
            set_flash('success', 'Status artikel diubah menjadi ' . ($newStatus === 'published' ? 'Terbit' : 'Draft') . '.');
        }
    }

    header('Location: ' . base_url('admin/articles.php'));
    exit;
}

$adminTitle = 'Kelola Artikel (CRUD)';
require_once __DIR__ . '/includes/header.php';

$q = trim($_GET['q'] ?? '');
$catId = (int)($_GET['category_id'] ?? 0);
$statusFilter = trim($_GET['status'] ?? '');

$where = ['1=1'];
$params = [];

if ($q !== '') {
    $where[] = '(a.title LIKE ? OR a.author_name LIKE ?)';
    $params[] = '%' . $q . '%';
    $params[] = '%' . $q . '%';
}
if ($catId > 0) {
    $where[] = 'a.category_id = ?';
    $params[] = $catId;
}
if (in_array($statusFilter, ['published', 'draft'], true)) {
    $where[] = 'a.status = ?';
    $params[] = $statusFilter;
}

$sql = "
    SELECT a.*, c.name AS category_name
    FROM articles a
    JOIN categories c ON a.category_id = c.id
    WHERE " . implode(' AND ', $where) . "
    ORDER BY a.created_at DESC, a.id DESC
";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$articles = $stmt->fetchAll();

$categories = $pdo->query('SELECT * FROM categories ORDER BY name ASC')->fetchAll();
?>

<div class="admin-card">
    <form method="GET" style="display:flex;flex-wrap:wrap;gap:0.75rem;align-items:center;">
        <input type="text" name="q" value="<?= e($q) ?>" class="form-control" style="max-width:280px;" placeholder="Cari judul atau penulis...">
        <select name="category_id" class="form-select" style="max-width:210px;">
            <option value="0">Semua Kategori</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?= (int)$cat['id'] ?>" <?= $catId === (int)$cat['id'] ? 'selected' : '' ?>><?= e($cat['name']) ?></option>
            <?php endforeach; ?>
        </select>
        <select name="status" class="form-select" style="max-width:160px;">
            <option value="">Semua Status</option>
            <option value="published" <?= $statusFilter === 'published' ? 'selected' : '' ?>>Terbit (Published)</option>
            <option value="draft" <?= $statusFilter === 'draft' ? 'selected' : '' ?>>Draft</option>
        </select>
        <button type="submit" class="btn btn-primary btn-sm">Filter</button>
        <?php if ($q !== '' || $catId > 0 || $statusFilter !== ''): ?>
            <a href="<?= e(base_url('admin/articles.php')) ?>" class="btn btn-outline btn-sm">Reset</a>
        <?php endif; ?>
        <a href="<?= e(base_url('admin/article-create.php')) ?>" class="btn btn-gold btn-sm" style="margin-left:auto;">+ Tambah Artikel</a>
    </form>
</div>

<div class="admin-card">
    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th style="width:70px;">Foto</th>
                    <th>Judul &amp; Penulis</th>
                    <th>Kategori</th>
                    <th>Status</th>
                    <th>Views</th>
                    <th>Tanggal</th>
                    <th style="width:230px;">Aksi CRUD</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($articles)): ?>
                    <tr>
                        <td colspan="7" style="text-align:center;padding:2rem;color:var(--slate-500);">Belum ada artikel yang cocok dengan filter.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($articles as $art): ?>
                        <?php $thumb = !empty($art['image']) ? base_url($art['image']) : base_url('assets/images/hero-school.jpg'); ?>
                        <tr>
                            <td>
                                <img src="<?= e($thumb) ?>" alt="Thumb" style="width:60px;height:44px;object-fit:cover;border-radius:6px;">
                            </td>
                            <td>
                                <strong style="color:var(--navy-900);display:block;line-height:1.35;">
                                    <?= e($art['title']) ?>
                                    <?php if ($art['is_featured']): ?>
                                        <span style="font-size:0.7rem;background:#FEF3C7;color:#92400E;padding:0.1rem 0.4rem;border-radius:4px;margin-left:4px;">Unggulan</span>
                                    <?php endif; ?>
                                </strong>
                                <small style="color:var(--slate-500);">Oleh <?= e($art['author_name']) ?></small>
                            </td>
                            <td><?= e($art['category_name']) ?></td>
                            <td>
                                <form method="POST" style="display:inline;">
                                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                    <input type="hidden" name="action" value="toggle_status">
                                    <input type="hidden" name="id" value="<?= (int)$art['id'] ?>">
                                    <button type="submit" class="pill <?= $art['status'] === 'published' ? 'pill-published' : 'pill-draft' ?>" style="border:none;cursor:pointer;" title="Klik untuk ubah status">
                                        <?= $art['status'] === 'published' ? 'Terbit' : 'Draft' ?>
                                    </button>
                                </form>
                            </td>
                            <td><?= (int)$art['views'] ?></td>
                            <td style="font-size:0.82rem;"><?= e(format_tanggal($art['published_at'] ?? $art['created_at'])) ?></td>
                            <td>
                                <div style="display:flex;gap:0.4rem;flex-wrap:wrap;">
                                    <?php if ($art['status'] === 'published'): ?>
                                        <a href="<?= e(base_url('artikel-detail.php?slug=' . urlencode($art['slug']))) ?>" target="_blank" class="btn btn-outline btn-sm">Lihat</a>
                                    <?php endif; ?>
                                    <a href="<?= e(base_url('admin/article-edit.php?id=' . (int)$art['id'])) ?>" class="btn btn-primary btn-sm">Edit</a>
                                    <form method="POST" onsubmit="return confirm('Yakin ingin menghapus artikel ini secara permanen?');" style="display:inline;">
                                        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?= (int)$art['id'] ?>">
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
