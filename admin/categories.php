<?php
require_once __DIR__ . '/../config/database.php';
require_admin();

$pdo = getDB();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        set_flash('error', 'Token keamanan tidak valid.');
        header('Location: ' . base_url('admin/categories.php'));
        exit;
    }

    $action = $_POST['action'] ?? '';
    if ($action === 'create') {
        $name = trim($_POST['name'] ?? '');
        $desc = trim($_POST['description'] ?? '');
        if ($name === '') {
            set_flash('error', 'Nama kategori wajib diisi.');
        } else {
            $slug = slugify($name);
            try {
                $pdo->prepare('INSERT INTO categories (name, slug, description) VALUES (?, ?, ?)')->execute([$name, $slug, $desc]);
                set_flash('success', 'Kategori "' . $name . '" berhasil ditambahkan.');
            } catch (PDOException $e) {
                set_flash('error', 'Nama atau slug kategori sudah ada.');
            }
        }
    } elseif ($action === 'update') {
        $id = (int)($_POST['id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        $desc = trim($_POST['description'] ?? '');
        if ($id > 0 && $name !== '') {
            $slug = slugify($name);
            try {
                $pdo->prepare('UPDATE categories SET name = ?, slug = ?, description = ? WHERE id = ?')->execute([$name, $slug, $desc, $id]);
                set_flash('success', 'Kategori berhasil diperbarui.');
            } catch (PDOException $e) {
                set_flash('error', 'Gagal memperbarui kategori (duplikat).');
            }
        }
    } elseif ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0) {
            $check = $pdo->prepare('SELECT COUNT(*) FROM articles WHERE category_id = ?');
            $check->execute([$id]);
            if ((int)$check->fetchColumn() > 0) {
                set_flash('error', 'Kategori tidak dapat dihapus karena masih memiliki artikel terkait.');
            } else {
                $pdo->prepare('DELETE FROM categories WHERE id = ?')->execute([$id]);
                set_flash('success', 'Kategori berhasil dihapus.');
            }
        }
    }
    header('Location: ' . base_url('admin/categories.php'));
    exit;
}

$adminTitle = 'Kelola Kategori Artikel';
require_once __DIR__ . '/includes/header.php';

$categories = $pdo->query("
    SELECT c.*, COUNT(a.id) AS total_articles
    FROM categories c
    LEFT JOIN articles a ON a.category_id = c.id
    GROUP BY c.id
    ORDER BY c.id ASC
")->fetchAll();
?>

<div style="display:grid;grid-template-columns:1fr 1.6fr;gap:1.5rem;align-items:start;">
    <div class="admin-card">
        <h2 style="font-size:1.1rem;color:var(--navy-900);margin-bottom:1rem;">Tambah Kategori Baru</h2>
        <form method="POST">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="action" value="create">
            <div class="form-group">
                <label class="form-label">Nama Kategori *</label>
                <input type="text" name="name" class="form-control" required placeholder="Misal: Agenda Ekstrakurikuler">
            </div>
            <div class="form-group">
                <label class="form-label">Deskripsi Singkat</label>
                <textarea name="description" rows="3" class="form-textarea" placeholder="Penjelasan singkat kategori..."></textarea>
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;">Simpan Kategori</button>
        </form>
    </div>

    <div class="admin-card">
        <h2 style="font-size:1.1rem;color:var(--navy-900);margin-bottom:1rem;">Daftar Kategori</h2>
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Nama &amp; Deskripsi</th>
                        <th>Artikel</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($categories as $cat): ?>
                        <tr>
                            <td>
                                <form method="POST" style="display:flex;flex-direction:column;gap:0.4rem;">
                                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                    <input type="hidden" name="action" value="update">
                                    <input type="hidden" name="id" value="<?= (int)$cat['id'] ?>">
                                    <input type="text" name="name" class="form-control" value="<?= e($cat['name']) ?>" required style="padding:0.4rem 0.6rem;font-weight:700;">
                                    <input type="text" name="description" class="form-control" value="<?= e($cat['description']) ?>" placeholder="Deskripsi" style="padding:0.35rem 0.6rem;font-size:0.82rem;">
                                    <div>
                                        <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
                                    </div>
                                </form>
                            </td>
                            <td><strong><?= (int)$cat['total_articles'] ?></strong></td>
                            <td>
                                <form method="POST" onsubmit="return confirm('Hapus kategori ini?');">
                                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= (int)$cat['id'] ?>">
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
