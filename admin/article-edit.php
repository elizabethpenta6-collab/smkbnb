<?php
require_once __DIR__ . '/../config/database.php';
require_admin();

$pdo = getDB();
$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare('SELECT * FROM articles WHERE id = ? LIMIT 1');
$stmt->execute([$id]);
$article = $stmt->fetch();

if (!$article) {
    set_flash('error', 'Artikel tidak ditemukan.');
    header('Location: ' . base_url('admin/articles.php'));
    exit;
}

$categories = $pdo->query('SELECT * FROM categories ORDER BY name ASC')->fetchAll();
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $errors[] = 'Token keamanan tidak valid.';
    } else {
        $title = trim($_POST['title'] ?? '');
        $customSlug = trim($_POST['slug'] ?? '');
        $categoryId = (int)($_POST['category_id'] ?? 0);
        $excerpt = trim($_POST['excerpt'] ?? '');
        $content = trim($_POST['content'] ?? '');
        $authorName = trim($_POST['author_name'] ?? '') ?: 'Tim Redaksi SMK BNB';
        $status = in_array($_POST['status'] ?? '', ['published', 'draft'], true) ? $_POST['status'] : 'published';
        $isFeatured = isset($_POST['is_featured']) ? 1 : 0;
        $presetImage = trim($_POST['preset_image'] ?? '');

        if ($title === '' || $categoryId <= 0 || $excerpt === '' || $content === '') {
            $errors[] = 'Judul, kategori, ringkasan, dan konten wajib diisi.';
        }

        $uploadErr = null;
        $newImage = upload_article_image($_FILES['image'] ?? [], $uploadErr);
        if ($uploadErr !== null) {
            $errors[] = $uploadErr;
        }

        if (empty($errors)) {
            $finalImage = $article['image'];
            if ($newImage !== null) {
                delete_uploaded_image($article['image']);
                $finalImage = $newImage;
            } elseif ($presetImage !== '') {
                delete_uploaded_image($article['image']);
                $finalImage = $presetImage;
            }

            $slug = unique_article_slug($pdo, $customSlug !== '' ? $customSlug : $title, $id);
            $publishedAt = $article['published_at'];
            if ($status === 'published' && empty($publishedAt)) {
                $publishedAt = date('Y-m-d H:i:s');
            }

            $upd = $pdo->prepare("
                UPDATE articles
                SET category_id = ?, title = ?, slug = ?, excerpt = ?, content = ?, image = ?, author_name = ?, status = ?, is_featured = ?, published_at = ?
                WHERE id = ?
            ");
            $upd->execute([
                $categoryId,
                $title,
                $slug,
                $excerpt,
                clean_article_html($content),
                $finalImage,
                $authorName,
                $status,
                $isFeatured,
                $publishedAt,
                $id
            ]);

            set_flash('success', 'Perubahan artikel "' . $title . '" berhasil diperbarui!');
            header('Location: ' . base_url('admin/articles.php'));
            exit;
        }
    }
}

$adminTitle = 'Edit Artikel';
require_once __DIR__ . '/includes/header.php';
$currentImg = !empty($article['image']) ? base_url($article['image']) : base_url('assets/images/hero-school.jpg');
?>

<div class="admin-card">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1.5rem;">
        <h2 style="font-size:1.15rem;color:var(--navy-900);">Edit Artikel #<?= (int)$article['id'] ?></h2>
        <div style="display:flex;gap:0.5rem;">
            <?php if ($article['status'] === 'published'): ?>
                <a href="<?= e(base_url('artikel-detail.php?slug=' . urlencode($article['slug']))) ?>" target="_blank" class="btn btn-outline btn-sm">Lihat Artikel</a>
            <?php endif; ?>
            <a href="<?= e(base_url('admin/articles.php')) ?>" class="btn btn-outline btn-sm">&larr; Kembali</a>
        </div>
    </div>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-error"><?= e(implode(' ', $errors)) ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">

        <div style="display:grid;grid-template-columns:2fr 1fr;gap:1.5rem;align-items:start;">
            <div>
                <div class="form-group">
                    <label class="form-label">Judul Artikel *</label>
                    <input type="text" id="articleTitle" name="title" class="form-control" required value="<?= e($_POST['title'] ?? $article['title']) ?>">
                </div>

                <div class="form-group">
                    <label class="form-label">Slug URL</label>
                    <input type="text" id="articleSlug" name="slug" data-locked="true" class="form-control" value="<?= e($_POST['slug'] ?? $article['slug']) ?>">
                </div>

                <div class="form-group">
                    <label class="form-label">Ringkasan Singkat (Excerpt) *</label>
                    <textarea name="excerpt" rows="3" class="form-textarea" required><?= e($_POST['excerpt'] ?? $article['excerpt']) ?></textarea>
                </div>

                <div class="form-group">
                    <label class="form-label">Konten Artikel Lengkap *</label>
                    <div class="editor-toolbar">
                        <button type="button" class="editor-btn" data-tag="p">Paragraf</button>
                        <button type="button" class="editor-btn" data-tag="h3">Subjudul H3</button>
                        <button type="button" class="editor-btn" data-tag="strong">Tebal</button>
                        <button type="button" class="editor-btn" data-tag="em">Miring</button>
                        <button type="button" class="editor-btn" data-tag="ul">Daftar Poin</button>
                        <button type="button" class="editor-btn" data-tag="ol">Daftar Nomor</button>
                        <button type="button" class="editor-btn" data-tag="blockquote">Kutipan</button>
                    </div>
                    <textarea id="articleContent" name="content" class="form-textarea editor-textarea" required><?= e($_POST['content'] ?? $article['content']) ?></textarea>
                </div>
            </div>

            <div>
                <div class="admin-card" style="background:var(--slate-50);">
                    <div class="form-group">
                        <label class="form-label">Kategori Artikel *</label>
                        <?php $selCat = (int)($_POST['category_id'] ?? $article['category_id']); ?>
                        <select name="category_id" class="form-select" required>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= (int)$cat['id'] ?>" <?= $selCat === (int)$cat['id'] ? 'selected' : '' ?>>
                                    <?= e($cat['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Status Publikasi</label>
                        <?php $selStatus = $_POST['status'] ?? $article['status']; ?>
                        <select name="status" class="form-select">
                            <option value="published" <?= $selStatus === 'published' ? 'selected' : '' ?>>Terbit (Published)</option>
                            <option value="draft" <?= $selStatus === 'draft' ? 'selected' : '' ?>>Draft</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Nama Penulis</label>
                        <input type="text" name="author_name" class="form-control" value="<?= e($_POST['author_name'] ?? $article['author_name']) ?>">
                    </div>

                    <div class="form-group">
                        <label style="display:flex;align-items:center;gap:0.5rem;font-size:0.9rem;font-weight:600;cursor:pointer;">
                            <?php $feat = $_SERVER['REQUEST_METHOD'] === 'POST' ? isset($_POST['is_featured']) : (bool)$article['is_featured']; ?>
                            <input type="checkbox" name="is_featured" value="1" <?= $feat ? 'checked' : '' ?>>
                            Tampilkan sebagai Artikel Unggulan
                        </label>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Gambar Sampul Saat Ini</label>
                        <img id="articleImagePreview" src="<?= e($currentImg) ?>" alt="Sampul" style="border-radius:8px;max-height:180px;width:100%;object-fit:cover;margin-bottom:0.75rem;">
                        <input type="file" id="articleImageInput" name="image" accept="image/jpeg,image/png,image/webp" class="form-control">
                        <small style="color:var(--slate-500);display:block;margin-top:0.3rem;">Biarkan kosong jika tidak ingin mengganti foto.</small>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Atau Ganti ke Gambar Bawaan</label>
                        <select name="preset_image" class="form-select">
                            <option value="">-- Pertahankan gambar saat ini --</option>
                            <option value="assets/images/hero-school.jpg">Kampus SMK Bangun Nusa Bangsa</option>
                            <option value="assets/images/jurusan-akuntansi.svg">Ilustrasi Jurusan Akuntansi</option>
                            <option value="assets/images/jurusan-tkj.svg">Ilustrasi Jurusan TKJ</option>
                            <option value="assets/images/jurusan-tkr.svg">Ilustrasi Jurusan TKR</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;padding:0.85rem;">Simpan Perubahan</button>
                </div>
            </div>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
