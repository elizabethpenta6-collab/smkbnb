<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

date_default_timezone_set('Asia/Jakarta');

define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'smk_bangun_nusa_bangsa');
define('DB_USER', 'root');
define('DB_PASS', '');
define('SITE_NAME', 'SMK Bangun Nusa Bangsa');
define('SITE_TAGLINE', 'Unggul dalam Vokasi, Berkarakter, Siap Kerja & Wirausaha');

function getDB(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            http_response_code(500);
            die('<div style="font-family:sans-serif;padding:2rem;max-width:600px;margin:2rem auto;border:1px solid #fecaca;background:#fef2f2;border-radius:12px;color:#991b1b;"><h2>Koneksi Database Gagal</h2><p>Pastikan MySQL di XAMPP aktif dan database <strong>' . htmlspecialchars(DB_NAME) . '</strong> telah diimpor dari <code>database.sql</code>.</p></div>');
        }
    }
    return $pdo;
}

function base_url(string $path = ''): string
{
    $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
    $baseDir = str_replace('\\', '/', dirname($scriptName));
    // Normalize if called inside /admin
    if (preg_match('#/admin$#', $baseDir)) {
        $baseDir = dirname($baseDir);
    }
    $baseDir = rtrim($baseDir, '/');
    if ($baseDir === '.' || $baseDir === '') {
        $baseDir = '';
    }
    $path = ltrim($path, '/');
    return $baseDir . ($path !== '' ? '/' . $path : '/');
}

function e(?string $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function slugify(string $text): string
{
    $text = strtolower(trim($text));
    $text = preg_replace('/[^a-z0-9\s-]/', '', $text) ?? '';
    $text = preg_replace('/[\s-]+/', '-', $text) ?? '';
    $text = trim($text, '-');
    return $text !== '' ? $text : 'artikel-' . time();
}

function unique_article_slug(PDO $pdo, string $title, ?int $excludeId = null): string
{
    $base = slugify($title);
    $slug = $base;
    $counter = 2;
    while (true) {
        if ($excludeId !== null) {
            $stmt = $pdo->prepare('SELECT id FROM articles WHERE slug = ? AND id != ? LIMIT 1');
            $stmt->execute([$slug, $excludeId]);
        } else {
            $stmt = $pdo->prepare('SELECT id FROM articles WHERE slug = ? LIMIT 1');
            $stmt->execute([$slug]);
        }
        if (!$stmt->fetch()) {
            return $slug;
        }
        $slug = $base . '-' . $counter;
        $counter++;
    }
}

function format_tanggal(?string $datetime, bool $withTime = false): string
{
    if (empty($datetime)) {
        return '-';
    }
    $timestamp = strtotime($datetime);
    if ($timestamp === false) {
        return $datetime;
    }
    $bulan = [
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];
    $d = date('j', $timestamp);
    $m = $bulan[(int)date('n', $timestamp)] ?? '';
    $y = date('Y', $timestamp);
    $result = $d . ' ' . $m . ' ' . $y;
    if ($withTime) {
        $result .= ' • ' . date('H:i', $timestamp) . ' WIB';
    }
    return $result;
}

function clean_article_html(string $html): string
{
    $allowed = '<p><br><strong><b><em><i><u><h2><h3><h4><ul><ol><li><blockquote><a>';
    return strip_tags($html, $allowed);
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf(): bool
{
    $token = $_POST['csrf_token'] ?? '';
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

function set_flash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function get_flash(): ?array
{
    if (!empty($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

function is_admin_logged_in(): bool
{
    return !empty($_SESSION['admin_user']) && is_array($_SESSION['admin_user']);
}

function require_admin(): void
{
    if (!is_admin_logged_in()) {
        set_flash('error', 'Silakan login terlebih dahulu untuk mengakses panel admin.');
        header('Location: ' . base_url('admin/login.php'));
        exit;
    }
}

function upload_article_image(array $file, ?string &$error = null): ?string
{
    if (empty($file['name']) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $error = 'Terjadi kesalahan saat mengunggah gambar.';
        return null;
    }
    if ($file['size'] > 3 * 1024 * 1024) {
        $error = 'Ukuran gambar maksimal 3 MB.';
        return null;
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);
    $allowedMimes = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];
    if (!isset($allowedMimes[$mime])) {
        $error = 'Format gambar harus JPG, PNG, atau WEBP.';
        return null;
    }

    $uploadDir = dirname(__DIR__) . '/uploads/articles';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0775, true);
    }

    $filename = 'art_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $allowedMimes[$mime];
    $dest = $uploadDir . '/' . $filename;
    if (!move_uploaded_file($file['tmp_name'], $dest)) {
        $error = 'Gagal menyimpan file gambar ke server.';
        return null;
    }
    return 'uploads/articles/' . $filename;
}

function delete_uploaded_image(?string $relativePath): void
{
    if (empty($relativePath)) {
        return;
    }
    if (strpos($relativePath, 'uploads/articles/') === 0) {
        $fullPath = dirname(__DIR__) . '/' . $relativePath;
        if (is_file($fullPath)) {
            @unlink($fullPath);
        }
    }
}

function reading_time(string $content): string
{
    $words = str_word_count(strip_tags($content));
    $minutes = max(1, (int)ceil($words / 200));
    return $minutes . ' menit baca';
}
