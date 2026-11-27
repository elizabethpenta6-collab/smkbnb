<?php
require_once __DIR__ . '/../config/database.php';
require_admin();

$pdo = getDB();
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
        $authorName = trim($_POST['author_name'] ?? '') ?: ($_SESSION['admin_user']['full_name'] ?? 'Tim Redaksi SMK BNB');
        $status = in_array($_POST['status'] ?? '', ['published', 'draft'], true) ? $_POST['status'] : 'published';
        $isFeatured = isset($_POST['is_featured']) ? 1 : 0;
        $defaultPreset = trim($_POST['preset_image'] ?? '');

        if ($title === '' || $categoryId <= 0 || $excerpt === '' || $content === '') {
            $errors[] = 'Judul, kategori, ringkasan, dan isi konten artikel wajib diisi.';
        }

        $uploadErr = null;
        $imagePath = upload_article_image($_FILES['image'] ?? [], $uploadErr);
        if ($uploadErr !== null) {
            $errors[] = $uploadErr;
        }
        if ($imagePath === null && $defaultPreset !== '') {
            $imagePath = $defaultPreset;
        }

        if (empty($errors)) {
            $slug = unique_article_slug($pdo, $customSlug !== '' ? $customSlug : $title);
            $publishedAt = $status === 'published' ? date('Y-m-d H:i:s') : null;

            $stmt = $pdo->prepare("
                INSERT INTO articles (category_id, user_id, title, slug, excerpt, content, image, author_name, status, is_featured, published_at)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                $categoryId,
                $_SESSION['admin_user']['id'],
                $title,
                $slug,
                $excerpt,
                clean_article_html($content),
                $imagePath,
                $authorName,
                $status,
                $isFeatured,
                $publishedAt
            ]);

            set_flash('success', 'Artikel baru "' . $title . '" berhasil disimpan!');
            header('Location: ' . base_url('admin/articles.php'));
            exit;
        }
    }
}

$adminTitle = 'Tambah Artikel Baru';
require_once __DIR__ . '/includes/header.php';
?>

<div class="admin-card">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1.5rem;">
        <h2 style="font-size:1.15rem;color:var(--navy-900);">Form Buat Artikel Baru</h2>
        <a href="<?= e(base_url('admin/articles.php')) ?>" class="btn btn-outline btn-sm">&larr; Kembali ke Daftar</a>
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
                    <input type="text" id="articleTitle" name="title" class="form-control" required placeholder="Masukkan judul berita atau artikel..." value="<?= e($_POST['title'] ?? '') ?>">
                </div>

                <div class="form-group">
                    <label class="form-label">Slug URL (Otomatis dari judul)</label>
                    <input type="text" id="articleSlug" name="slug" class="form-control" placeholder="contoh-judul-artikel" value="<?= e($_POST['slug'] ?? '') ?>">
                </div>

                <div class="form-group">
                    <label class="form-label">Ringkasan Singkat (Excerpt) *</label>
                    <textarea name="excerpt" rows="3" class="form-textarea" required placeholder="Ringkasan 1-2 kalimat yang muncul di kartu artikel..."><?= e($_POST['excerpt'] ?? '') ?></textarea>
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
                    <textarea id="articleContent" name="content" class="form-textarea editor-textarea" required placeholder="<p>Tuliskan isi artikel lengkap di sini...</p>"><?= e($_POST['content'] ?? '') ?></textarea>
                </div>
            </div>

            <div>
                <div class="admin-card" style="background:var(--slate-50);">
                    <div class="form-group">
                        <label class="form-label">Kategori Artikel *</label>
                        <select name="category_id" class="form-select" required>
                            <option value="">-- Pilih Kategori --</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= (int)$cat['id'] ?>" <?= ((int)($_POST['category_id'] ?? 0) === (int)$cat['id']) ? 'selected' : '' ?>>
                                    <?= e($cat['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Status Publikasi</label>
                        <select name="status" class="form-select">
                            <option value="published" <?= ($_POST['status'] ?? 'published') === 'published' ? 'selected' : '' ?>>Langsung Terbitkan (Published)</option>
                            <option value="draft" <?= ($_POST['status'] ?? '') === 'draft' ? 'selected' : '' ?>>Simpan sebagai Draft</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Nama Penulis</label>
                        <input type="text" name="author_name" class="form-control" value="<?= e($_POST['author_name'] ?? ($_SESSION['admin_user']['full_name'] ?? 'Tim Redaksi SMK BNB')) ?>">
                    </div>

                    <div class="form-group">
                        <label style="display:flex;align-items:center;gap:0.5rem;font-size:0.9rem;font-weight:600;cursor:pointer;">
                            <input type="checkbox" name="is_featured" value="1" <?= isset($_POST['is_featured']) ? 'checked' : '' ?>>
                            Tampilkan sebagai Artikel Unggulan
                        </label>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Unggah Gambar Sampul (JPG/PNG/WEBP, maks 3MB)</label>
                        <input type="file" id="articleImageInput" name="image" accept="image/jpeg,image/png,image/webp" class="form-control">
                        <img id="articleImagePreview" src="#" alt="Preview" style="display:none;margin-top:0.75rem;border-radius:8px;max-height:180px;width:100%;object-fit:cover;">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Atau Pilih Gambar Bawaan Sekolah</label>
                        <select name="preset_image" class="form-select">
                            <option value="">-- Otomatis / Kosongkan --</option>
                            <option value="assets/images/hero-school.jpg">Kampus SMK Bangun Nusa Bangsa</option>
                            <option value="assets/images/jurusan-akuntansi.svg">Ilustrasi Jurusan Akuntansi</option>
                            <option value="assets/images/jurusan-tkj.svg">Ilustrasi Jurusan TKJ</option>
                            <option value="assets/images/jurusan-tkr.svg">Ilustrasi Jurusan TKR</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;padding:0.85rem;">Simpan Artikel</button>
                </div>
            </div>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
