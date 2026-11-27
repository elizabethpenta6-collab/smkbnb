<?php
require_once __DIR__ . '/../../config/database.php';
require_admin();

$adminPage = basename($_SERVER['PHP_SELF']);
$adminUser = $_SESSION['admin_user'];
$flash = get_flash();
$pdo = getDB();
$unreadMessages = (int)$pdo->query("SELECT COUNT(*) FROM messages WHERE is_read = 0")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($adminTitle ?? 'Dashboard Admin') ?> — <?= e(SITE_NAME) ?></title>
    <link rel="icon" type="image/svg+xml" href="<?= e(base_url('assets/images/logo.svg')) ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(base_url('assets/css/style.css')) ?>">
</head>
<body class="admin-body">
<div class="admin-layout">
    <aside class="admin-sidebar">
        <a href="<?= e(base_url('admin/index.php')) ?>" class="admin-brand">
            <img src="<?= e(base_url('assets/images/logo.svg')) ?>" alt="Logo" style="width:38px;height:38px;">
            <div>
                <strong style="display:block;font-size:0.95rem;line-height:1.2;">CMS SMK BNB</strong>
                <small style="font-size:0.72rem;color:#FBBF24;">Admin Panel</small>
            </div>
        </a>

        <nav class="admin-nav">
            <a href="<?= e(base_url('admin/index.php')) ?>" class="admin-nav-link <?= $adminPage === 'index.php' ? 'active' : '' ?>">
                &#128202; Dashboard
            </a>
            <a href="<?= e(base_url('admin/articles.php')) ?>" class="admin-nav-link <?= in_array($adminPage, ['articles.php', 'article-create.php', 'article-edit.php'], true) ? 'active' : '' ?>">
                &#128240; Kelola Artikel (CRUD)
            </a>
            <a href="<?= e(base_url('admin/categories.php')) ?>" class="admin-nav-link <?= $adminPage === 'categories.php' ? 'active' : '' ?>">
                &#127991; Kategori Artikel
            </a>
            <a href="<?= e(base_url('admin/majors.php')) ?>" class="admin-nav-link <?= $adminPage === 'majors.php' ? 'active' : '' ?>">
                &#127891; Data 3 Jurusan
            </a>
            <a href="<?= e(base_url('admin/messages.php')) ?>" class="admin-nav-link <?= $adminPage === 'messages.php' ? 'active' : '' ?>">
                &#128233; Pesan &amp; PPDB
                <?php if ($unreadMessages > 0): ?>
                    <span style="margin-left:auto;background:#F59E0B;color:#08152B;font-size:0.72rem;font-weight:800;padding:0.1rem 0.45rem;border-radius:999px;"><?= $unreadMessages ?></span>
                <?php endif; ?>
            </a>
            <div style="margin-top:auto;padding-top:1rem;border-top:1px solid rgba(255,255,255,0.12);display:flex;flex-direction:column;gap:0.35rem;">
                <a href="<?= e(base_url('index.php')) ?>" target="_blank" class="admin-nav-link">
                    &#127760; Lihat Website Publik
                </a>
                <a href="<?= e(base_url('admin/logout.php')) ?>" class="admin-nav-link" style="color:#FCA5A5;">
                    &#128682; Keluar (Logout)
                </a>
            </div>
        </nav>
    </aside>

    <div class="admin-main">
        <header class="admin-topbar">
            <div>
                <h1 style="font-size:1.15rem;font-weight:800;color:var(--navy-900);"><?= e($adminTitle ?? 'Dashboard') ?></h1>
            </div>
            <div style="display:flex;align-items:center;gap:0.85rem;">
                <a href="<?= e(base_url('admin/article-create.php')) ?>" class="btn btn-primary btn-sm">+ Tulis Artikel Baru</a>
                <div style="font-size:0.85rem;color:var(--slate-600);">
                    Halo, <strong><?= e($adminUser['full_name']) ?></strong>
                </div>
            </div>
        </header>

        <div class="admin-content">
            <?php if ($flash): ?>
                <div class="alert alert-<?= $flash['type'] === 'success' ? 'success' : 'error' ?>">
                    <?= e($flash['message']) ?>
                </div>
            <?php endif; ?>
