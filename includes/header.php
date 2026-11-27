<?php
if (!defined('SITE_NAME')) {
    require_once __DIR__ . '/../config/database.php';
}
$currentPage = basename($_SERVER['PHP_SELF']);
$pageTitle = $pageTitle ?? SITE_NAME . ' — Sekolah Pusat Keunggulan';
$pageDesc = $pageDesc ?? 'Website resmi SMK Bangun Nusa Bangsa dengan 3 kompetensi keahlian unggulan: Akuntansi (AKL), Teknik Komputer & Jaringan (TKJ), dan Teknik Kendaraan Ringan (TKR).';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>
    <meta name="description" content="<?= e($pageDesc) ?>">
    <link rel="icon" type="image/svg+xml" href="<?= e(base_url('assets/images/logo.svg')) ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(base_url('assets/css/style.css')) ?>">
</head>
<body>
    <!-- Top Info Bar -->
    <div class="topbar">
        <div class="container topbar-inner">
            <div class="topbar-left">
                <span>&#9733; Terakreditasi A (Unggul) &bull; NPSN: 20261890</span>
                <span class="hide-mobile">&bull; Jl. Pendidikan Raya No. 88, Kota Harapan</span>
            </div>
            <div class="topbar-right">
                <a href="<?= e(base_url('artikel.php?kategori=pengumuman-ppdb')) ?>">Info PPDB 2027/2028</a>
                <span class="divider">|</span>
                <a href="<?= e(base_url('admin/login.php')) ?>">Portal Admin</a>
            </div>
        </div>
    </div>

    <!-- Main Navbar -->
    <header class="navbar" id="navbar">
        <div class="container navbar-inner">
            <a href="<?= e(base_url('index.php')) ?>" class="brand">
                <img src="<?= e(base_url('assets/images/logo.svg')) ?>" alt="Logo SMK Bangun Nusa Bangsa" class="brand-logo">
                <div class="brand-text">
                    <span class="brand-name">SMK Bangun Nusa Bangsa</span>
                    <span class="brand-sub">Sekolah Menengah Kejuruan Pusat Keunggulan</span>
                </div>
            </a>

            <button class="nav-toggle" id="navToggle" aria-label="Buka Menu Navigasi" aria-expanded="false">
                <span></span>
                <span></span>
                <span></span>
            </button>

            <nav class="nav-menu" id="navMenu">
                <a href="<?= e(base_url('index.php')) ?>" class="nav-link <?= $currentPage === 'index.php' ? 'active' : '' ?>">Beranda</a>
                <a href="<?= e(base_url('profil.php')) ?>" class="nav-link <?= $currentPage === 'profil.php' ? 'active' : '' ?>">Profil Sekolah</a>
                <div class="nav-dropdown">
                    <a href="<?= e(base_url('jurusan.php')) ?>" class="nav-link dropdown-trigger <?= $currentPage === 'jurusan.php' ? 'active' : '' ?>">
                        Program Keahlian
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="6 9 12 15 18 9"></polyline></svg>
                    </a>
                    <div class="dropdown-menu">
                        <a href="<?= e(base_url('jurusan.php?slug=akuntansi')) ?>" class="dropdown-item">
                            <span class="badge-code badge-akl">AKL</span>
                            <div>
                                <strong>Akuntansi &amp; Keuangan Lembaga</strong>
                                <small>Pembukuan Digital, Pajak &amp; Perbankan</small>
                            </div>
                        </a>
                        <a href="<?= e(base_url('jurusan.php?slug=tkj')) ?>" class="dropdown-item">
                            <span class="badge-code badge-tkj">TKJ</span>
                            <div>
                                <strong>Teknik Komputer &amp; Jaringan</strong>
                                <small>Server, Fiber Optik &amp; Keamanan Siber</small>
                            </div>
                        </a>
                        <a href="<?= e(base_url('jurusan.php?slug=tkr')) ?>" class="dropdown-item">
                            <span class="badge-code badge-tkr">TKR</span>
                            <div>
                                <strong>Teknik Kendaraan Ringan</strong>
                                <small>Injeksi EFI, Scanner OBD-II &amp; EV Dasar</small>
                            </div>
                        </a>
                    </div>
                </div>
                <a href="<?= e(base_url('artikel.php')) ?>" class="nav-link <?= in_array($currentPage, ['artikel.php', 'artikel-detail.php'], true) ? 'active' : '' ?>">Artikel &amp; Berita</a>
                <a href="<?= e(base_url('kontak.php')) ?>" class="nav-link <?= $currentPage === 'kontak.php' ? 'active' : '' ?>">PPDB &amp; Kontak</a>
                <a href="<?= e(base_url('kontak.php#form-ppdb')) ?>" class="btn btn-primary btn-sm nav-cta">Daftar PPDB</a>
            </nav>
        </div>
    </header>
    <main>
