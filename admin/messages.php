<?php
require_once __DIR__ . '/../config/database.php';
require_admin();

$pdo = getDB();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        set_flash('error', 'Token keamanan tidak valid.');
        header('Location: ' . base_url('admin/messages.php'));
        exit;
    }

    $id = (int)($_POST['id'] ?? 0);
    $action = $_POST['action'] ?? '';
    if ($id > 0 && $action === 'mark_read') {
        $pdo->prepare('UPDATE messages SET is_read = 1 WHERE id = ?')->execute([$id]);
        set_flash('success', 'Pesan ditandai sudah dibaca.');
    } elseif ($id > 0 && $action === 'delete') {
        $pdo->prepare('DELETE FROM messages WHERE id = ?')->execute([$id]);
        set_flash('success', 'Pesan berhasil dihapus.');
    }
    header('Location: ' . base_url('admin/messages.php'));
    exit;
}

$adminTitle = 'Pesan Kontak & Konsultasi PPDB';
require_once __DIR__ . '/includes/header.php';

$messages = $pdo->query('SELECT * FROM messages ORDER BY is_read ASC, created_at DESC')->fetchAll();
?>

<div class="admin-card">
    <h2 style="font-size:1.1rem;color:var(--navy-900);margin-bottom:1rem;">Daftar Pesan Masuk</h2>
    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Pengirim</th>
                    <th>Minat Jurusan</th>
                    <th>Subjek &amp; Isi Pesan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($messages)): ?>
                    <tr><td colspan="5" style="text-align:center;padding:2rem;">Belum ada pesan masuk.</td></tr>
                <?php else: ?>
                    <?php foreach ($messages as $msg): ?>
                        <tr>
                            <td>
                                <strong><?= e($msg['name']) ?></strong>
                                <div style="font-size:0.8rem;color:var(--slate-500);"><?= e($msg['email']) ?></div>
                                <?php if (!empty($msg['phone'])): ?>
                                    <div style="font-size:0.8rem;color:var(--slate-500);">WA: <?= e($msg['phone']) ?></div>
                                <?php endif; ?>
                            </td>
                            <td><?= e($msg['major_interest'] ?: '-') ?></td>
                            <td>
                                <strong style="display:block;color:var(--navy-900);"><?= e($msg['subject']) ?></strong>
                                <p style="font-size:0.86rem;color:var(--slate-600);margin-top:0.25rem;"><?= e($msg['message']) ?></p>
                                <small style="color:var(--slate-500);"><?= e(format_tanggal($msg['created_at'], true)) ?></small>
                            </td>
                            <td>
                                <span class="pill <?= $msg['is_read'] ? 'pill-published' : 'pill-draft' ?>">
                                    <?= $msg['is_read'] ? 'Dibaca' : 'Baru' ?>
                                </span>
                            </td>
                            <td>
                                <div style="display:flex;gap:0.4rem;flex-wrap:wrap;">
                                    <?php if (!$msg['is_read']): ?>
                                        <form method="POST">
                                            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                            <input type="hidden" name="action" value="mark_read">
                                            <input type="hidden" name="id" value="<?= (int)$msg['id'] ?>">
                                            <button type="submit" class="btn btn-primary btn-sm">Tandai Dibaca</button>
                                        </form>
                                    <?php endif; ?>
                                    <form method="POST" onsubmit="return confirm('Hapus pesan ini?');">
                                        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?= (int)$msg['id'] ?>">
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
