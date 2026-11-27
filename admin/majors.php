<?php
require_once __DIR__ . '/../config/database.php';
require_admin();

$pdo = getDB();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        set_flash('error', 'Token keamanan tidak valid.');
        header('Location: ' . base_url('admin/majors.php'));
        exit;
    }

    $id = (int)($_POST['id'] ?? 0);
    $tagline = trim($_POST['tagline'] ?? '');
    $head = trim($_POST['head_of_program'] ?? '');
    $quota = max(1, (int)($_POST['quota'] ?? 72));
    $description = trim($_POST['description'] ?? '');
    $competencies = trim($_POST['competencies'] ?? '');
    $career = trim($_POST['career_prospects'] ?? '');
    $facilities = trim($_POST['facilities'] ?? '');

    if ($id > 0 && $tagline !== '' && $description !== '') {
        $stmt = $pdo->prepare("
            UPDATE majors
            SET tagline = ?, head_of_program = ?, quota = ?, description = ?, competencies = ?, career_prospects = ?, facilities = ?
            WHERE id = ?
        ");
        $stmt->execute([$tagline, $head, $quota, $description, $competencies, $career, $facilities, $id]);
        set_flash('success', 'Data program keahlian berhasil diperbarui.');
    } else {
        set_flash('error', 'Mohon lengkapi data jurusan yang diperlukan.');
    }
    header('Location: ' . base_url('admin/majors.php'));
    exit;
}

$adminTitle = 'Kelola Data 3 Jurusan';
require_once __DIR__ . '/includes/header.php';

$majors = $pdo->query('SELECT * FROM majors ORDER BY id ASC')->fetchAll();
?>

<p style="margin-bottom:1.25rem;color:var(--slate-600);">Perbarui informasi kepala program, kuota PPDB, deskripsi, kompetensi, prospek karier, dan fasilitas untuk ketiga jurusan (gunakan tanda <code>|</code> untuk memisahkan setiap poin).</p>

<?php foreach ($majors as $m): ?>
<div class="admin-card">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1.15rem;">
        <h2 style="font-size:1.15rem;color:var(--navy-900);"><?= e($m['code']) ?> — <?= e($m['name']) ?></h2>
        <a href="<?= e(base_url('jurusan.php?slug=' . urlencode($m['slug']))) ?>" target="_blank" class="btn btn-outline btn-sm">Lihat Halaman Jurusan</a>
    </div>
    <form method="POST">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <input type="hidden" name="id" value="<?= (int)$m['id'] ?>">

        <div style="display:grid;grid-template-columns:2fr 1.2fr 0.6fr;gap:1rem;">
            <div class="form-group">
                <label class="form-label">Tagline Jurusan</label>
                <input type="text" name="tagline" class="form-control" value="<?= e($m['tagline']) ?>" required>
            </div>
            <div class="form-group">
                <label class="form-label">Kepala Program Keahlian</label>
                <input type="text" name="head_of_program" class="form-control" value="<?= e($m['head_of_program']) ?>" required>
            </div>
            <div class="form-group">
                <label class="form-label">Kuota / Tahun</label>
                <input type="number" name="quota" class="form-control" value="<?= (int)$m['quota'] ?>" required>
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Deskripsi Lengkap</label>
            <textarea name="description" rows="3" class="form-textarea" required><?= e($m['description']) ?></textarea>
        </div>

        <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:1rem;">
            <div class="form-group">
                <label class="form-label">Kompetensi Inti (pisahkan dengan |)</label>
                <textarea name="competencies" rows="3" class="form-textarea"><?= e($m['competencies']) ?></textarea>
            </div>
            <div class="form-group">
                <label class="form-label">Prospek Karier (pisahkan dengan |)</label>
                <textarea name="career_prospects" rows="3" class="form-textarea"><?= e($m['career_prospects']) ?></textarea>
            </div>
            <div class="form-group">
                <label class="form-label">Fasilitas Praktik (pisahkan dengan |)</label>
                <textarea name="facilities" rows="3" class="form-textarea"><?= e($m['facilities']) ?></textarea>
            </div>
        </div>

        <button type="submit" class="btn btn-primary btn-sm">Simpan Perubahan <?= e($m['code']) ?></button>
    </form>
</div>
<?php endforeach; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
