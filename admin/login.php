<?php
require_once __DIR__ . '/../config/database.php';

if (is_admin_logged_in()) {
    header('Location: ' . base_url('admin/index.php'));
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $error = 'Sesi formulir tidak valid. Silakan coba lagi.';
    } else {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($username === '' || $password === '') {
            $error = 'Username dan password wajib diisi.';
        } else {
            $pdo = getDB();
            $stmt = $pdo->prepare('SELECT * FROM users WHERE username = ? LIMIT 1');
            $stmt->execute([$username]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password'])) {
                session_regenerate_id(true);
                $_SESSION['admin_user'] = [
                    'id' => (int)$user['id'],
                    'username' => $user['username'],
                    'full_name' => $user['full_name'],
                    'role' => $user['role'],
                ];
                set_flash('success', 'Selamat datang kembali, ' . $user['full_name'] . '!');
                header('Location: ' . base_url('admin/index.php'));
                exit;
            }
            $error = 'Username atau password salah.';
        }
    }
}
$flash = get_flash();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin — <?= e(SITE_NAME) ?></title>
    <link rel="icon" type="image/svg+xml" href="<?= e(base_url('assets/images/logo.svg')) ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(base_url('assets/css/style.css')) ?>">
</head>
<body style="min-height:100vh;display:grid;place-items:center;background:linear-gradient(135deg,#08152B,#1E40AF);padding:1.5rem;">
    <div style="width:100%;max-width:430px;background:#fff;border-radius:20px;padding:2.25rem;box-shadow:0 24px 60px rgba(0,0,0,0.28);">
        <div style="text-align:center;margin-bottom:1.75rem;">
            <img src="<?= e(base_url('assets/images/logo.svg')) ?>" alt="Logo" style="width:56px;height:56px;margin:0 auto 0.75rem;">
            <h1 style="font-size:1.35rem;font-weight:800;color:var(--navy-900);">Portal Admin CMS</h1>
            <p style="font-size:0.86rem;color:var(--slate-500);">SMK Bangun Nusa Bangsa</p>
        </div>

        <?php if ($flash): ?>
            <div class="alert alert-<?= $flash['type'] === 'success' ? 'success' : 'error' ?>">
                <?= e($flash['message']) ?>
            </div>
        <?php endif; ?>

        <?php if ($error !== ''): ?>
            <div class="alert alert-error"><?= e($error) ?></div>
        <?php endif; ?>

        <form method="POST">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <div class="form-group">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control" required autofocus placeholder="Masukkan username" value="<?= e($_POST['username'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required placeholder="Masukkan password">
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;padding:0.85rem;">Masuk ke Dashboard</button>
        </form>

        <div style="margin-top:1.35rem;padding:0.85rem;background:var(--slate-50);border:1px solid var(--slate-200);border-radius:10px;font-size:0.82rem;color:var(--slate-600);">
            <strong>Akun Default:</strong> Username <code>admin</code> &bull; Password <code>admin123</code>
        </div>

        <div style="text-align:center;margin-top:1.25rem;">
            <a href="<?= e(base_url('index.php')) ?>" style="font-size:0.85rem;font-weight:600;color:var(--navy-700);">&larr; Kembali ke Website Sekolah</a>
        </div>
    </div>
</body>
</html>
