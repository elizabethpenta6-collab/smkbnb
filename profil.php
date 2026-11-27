<?php
require_once __DIR__ . '/config/database.php';

$pageTitle = 'Profil Sekolah — ' . SITE_NAME;
$pageDesc = 'Mengenal sejarah, visi misi, struktur kepemimpinan, fasilitas modern, dan mitra industri SMK Bangun Nusa Bangsa.';
require_once __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <div class="breadcrumb">
            <a href="<?= e(base_url('index.php')) ?>">Beranda</a>
            <span>/</span>
            <span>Profil Sekolah</span>
        </div>
        <h1>Profil SMK Bangun Nusa Bangsa</h1>
        <p>Sekolah Menengah Kejuruan Pusat Keunggulan yang berkomitmen melahirkan insan vokasi berdaya saing global, berkarakter mulia, dan siap berinovasi.</p>
    </div>
</section>

<section class="section">
    <div class="container welcome-grid">
        <div>
            <div class="hero-image-wrap" style="border: 1px solid var(--slate-200);">
                <img src="<?= e(base_url('assets/images/hero-school.jpg')) ?>" alt="Gedung Kampus SMK Bangun Nusa Bangsa">
            </div>
        </div>
        <div>
            <span class="section-eyebrow">Sejarah &amp; Identitas</span>
            <h2 class="section-title">Dedikasi Vokasi Sejak Tahun 2008</h2>
            <p style="margin-top:1rem;color:var(--slate-600);">
                SMK Bangun Nusa Bangsa didirikan pada tahun 2008 sebagai respon atas kebutuhan tenaga terampil tingkat menengah yang siap pakai di sektor keuangan, teknologi informasi, dan industri otomotif.
            </p>
            <p style="margin-top:0.85rem;color:var(--slate-600);">
                Dengan dukungan tenaga pendidik tersertifikasi asesor kompetensi BNSP serta kemitraan aktif bersama lebih dari 45 perusahaan nasional, kami secara konsisten meraih predikat <strong>Akreditasi A (Unggul)</strong> dan dipercaya sebagai SMK Pusat Keunggulan.
            </p>
            <div class="pillar-list" style="margin-top:1.5rem;">
                <div class="pillar-item">
                    <strong>NPSN Resmi</strong>
                    <span>20261890 • Akreditasi A</span>
                </div>
                <div class="pillar-item">
                    <strong>Kurikulum Terintegrasi</strong>
                    <span>Kurikulum Merdeka + Kelas Industri</span>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section section-alt">
    <div class="container">
        <div class="section-header centered">
            <span class="section-eyebrow">Arah &amp; Tujuan</span>
            <h2 class="section-title">Visi &amp; Misi Sekolah</h2>
        </div>
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:1.75rem;">
            <div class="admin-card" style="padding:2rem;">
                <span class="badge-code badge-tkj" style="display:inline-block;margin-bottom:0.9rem;">VISI SEKOLAH</span>
                <h3 style="font-size:1.35rem;color:var(--navy-900);margin-bottom:0.85rem;">
                    &ldquo;Menjadi SMK Unggulan Berstandar Industri yang Menghasilkan Lulusan Kompeten, Berkarakter Pancasila, dan Berdaya Saing Global.&rdquo;
                </h3>
                <p style="color:var(--slate-600);">
                    Visi ini menjadi kompas seluruh kegiatan pembelajaran, budaya sekolah, dan kolaborasi dunia industri demi menyiapkan lulusan yang adaptif terhadap perkembangan teknologi.
                </p>
            </div>
            <div class="admin-card" style="padding:2rem;">
                <span class="badge-code badge-akl" style="display:inline-block;margin-bottom:0.9rem;">MISI UTAMA</span>
                <ul style="padding-left:1.25rem;display:flex;flex-direction:column;gap:0.65rem;color:var(--slate-700);">
                    <li>Menyelenggarakan pembelajaran berbasis proyek dan Teaching Factory sesuai standar Dunia Usaha dan Dunia Industri (DUDI).</li>
                    <li>Memfasilitasi sertifikasi kompetensi keahlian melalui LSP P1 dan vendor sertifikasi internasional.</li>
                    <li>Membentuk karakter siswa yang disiplin, jujur, kolaboratif, dan berjiwa kewirausahaan (BMW: Bekerja, Melanjutkan, Wirausaha).</li>
                    <li>Mengembangkan layanan Bursa Kerja Khusus (BKK) untuk menjembatani penempatan karier alumni.</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-header centered">
            <span class="section-eyebrow">Sarana &amp; Prasarana</span>
            <h2 class="section-title">Fasilitas Kampus Berstandar Industri</h2>
        </div>
        <div class="features-grid">
            <div class="feature-box">
                <div class="feature-icon">&#128187;</div>
                <h3>Lab Komputer &amp; Akuntansi</h3>
                <p>Dilengkapi 80+ PC spesifikasi tinggi, jaringan gigabit, dan lisensi software Accurate serta MYOB.</p>
            </div>
            <div class="feature-box">
                <div class="feature-icon">&#127760;</div>
                <h3>Lab Fiber Optik &amp; Server</h3>
                <p>Perangkat router MikroTik, switch Cisco manageable, fusion splicer FTTH, dan rack server lokal.</p>
            </div>
            <div class="feature-box">
                <div class="feature-icon">&#128663;</div>
                <h3>Bengkel Otomotif ATPM</h3>
                <p>6 car lift hidrolik, unit mobil injeksi praktik, mesin spooring 3D, serta scanner OBD-II modern.</p>
            </div>
            <div class="feature-box">
                <div class="feature-icon">&#128218;</div>
                <h3>Perpustakaan &amp; Masjid</h3>
                <p>Perpustakaan digital ber-AC, aula serbaguna, lapangan olahraga, masjid kampus, dan hotspot area.</p>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
