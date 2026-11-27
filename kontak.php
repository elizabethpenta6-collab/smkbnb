<?php
require_once __DIR__ . '/config/database.php';

$pdo = getDB();
$preselectedMajor = trim($_GET['jurusan'] ?? '');
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $errors[] = 'Token keamanan tidak valid. Silakan muat ulang halaman.';
    } else {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $subject = trim($_POST['subject'] ?? '');
        $majorInterest = trim($_POST['major_interest'] ?? '');
        $message = trim($_POST['message'] ?? '');

        if ($name === '' || $email === '' || $subject === '' || $message === '') {
            $errors[] = 'Nama lengkap, email, subjek, dan isi pesan wajib diisi.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Format alamat email tidak valid.';
        }

        if (empty($errors)) {
            $stmt = $pdo->prepare("
                INSERT INTO messages (name, email, phone, subject, major_interest, message)
                VALUES (?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([$name, $email, $phone, $subject, $majorInterest, $message]);
            set_flash('success', 'Terima kasih! Pesan / konsultasi PPDB Anda telah terkirim dan akan segera ditindaklanjuti oleh tim kami.');
            header('Location: ' . base_url('kontak.php#form-ppdb'));
            exit;
        }
    }
}

$flash = get_flash();
$pageTitle = 'PPDB & Kontak Sekolah — ' . SITE_NAME;
require_once __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <div class="breadcrumb">
            <a href="<?= e(base_url('index.php')) ?>">Beranda</a>
            <span>/</span>
            <span>PPDB &amp; Kontak</span>
        </div>
        <h1>Informasi PPDB &amp; Kontak Kampus</h1>
        <p>Hubungi panitia Penerimaan Peserta Didik Baru (PPDB), jadwalkan kunjungan kampus, atau ajukan kerja sama industri (DUDI).</p>
    </div>
</section>

<section class="section section-alt" id="form-ppdb">
    <div class="container">
        <div class="portal-layout">
            <div class="admin-card" style="padding:2rem;">
                <span class="section-eyebrow">Formulir Online</span>
                <h2 class="section-title" style="font-size:1.65rem;margin-bottom:0.5rem;">Kirim Pesan atau Konsultasi PPDB</h2>
                <p style="color:var(--slate-600);margin-bottom:1.5rem;">Isi data di bawah ini untuk pendaftaran awal, informasi beasiswa, atau pertanyaan seputar jurusan AKL, TKJ, dan TKR.</p>

                <?php if ($flash): ?>
                    <div class="alert alert-<?= $flash['type'] === 'success' ? 'success' : 'error' ?>">
                        <?= e($flash['message']) ?>
                    </div>
                <?php endif; ?>

                <?php if (!empty($errors)): ?>
                    <div class="alert alert-error">
                        <?= e(implode(' ', $errors)) ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="<?= e(base_url('kontak.php#form-ppdb')) ?>">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:1rem;">
                        <div class="form-group">
                            <label class="form-label">Nama Lengkap *</label>
                            <input type="text" name="name" class="form-control" required placeholder="Contoh: Budi Santoso" value="<?= e($_POST['name'] ?? '') ?>">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Alamat Email *</label>
                            <input type="email" name="email" class="form-control" required placeholder="nama@email.com" value="<?= e($_POST['email'] ?? '') ?>">
                        </div>
                    </div>

                    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:1rem;">
                        <div class="form-group">
                            <label class="form-label">Nomor WhatsApp / HP</label>
                            <input type="text" name="phone" class="form-control" placeholder="0812xxxxxxxx" value="<?= e($_POST['phone'] ?? '') ?>">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Minat Program Keahlian</label>
                            <?php $selJurusan = $_POST['major_interest'] ?? $preselectedMajor; ?>
                            <select name="major_interest" class="form-select">
                                <option value="">-- Pilih Jurusan (Opsional) --</option>
                                <option value="AKL" <?= $selJurusan === 'AKL' ? 'selected' : '' ?>>Akuntansi &amp; Keuangan Lembaga (AKL)</option>
                                <option value="TKJ" <?= $selJurusan === 'TKJ' ? 'selected' : '' ?>>Teknik Komputer &amp; Jaringan (TKJ)</option>
                                <option value="TKR" <?= $selJurusan === 'TKR' ? 'selected' : '' ?>>Teknik Kendaraan Ringan (TKR)</option>
                                <option value="Kemitraan DUDI" <?= $selJurusan === 'Kemitraan DUDI' ? 'selected' : '' ?>>Kemitraan Industri / BKK</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Subjek Pesan *</label>
                        <input type="text" name="subject" class="form-control" required placeholder="Contoh: Pendaftaran PPDB Gelombang 1" value="<?= e($_POST['subject'] ?? '') ?>">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Isi Pesan / Pertanyaan *</label>
                        <textarea name="message" rows="5" class="form-textarea" required placeholder="Tuliskan pertanyaan atau detail pendaftaran Anda di sini..."><?= e($_POST['message'] ?? '') ?></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg">Kirim Pesan Sekarang</button>
                </form>
            </div>

            <aside>
                <div class="sidebar-card">
                    <h3 class="sidebar-title">Alamat &amp; Kontak Resmi</h3>
                    <div style="display:flex;flex-direction:column;gap:0.9rem;font-size:0.92rem;">
                        <div>
                            <strong style="display:block;color:var(--navy-900);">Kampus Utama</strong>
                            <span>Jl. Pendidikan Raya No. 88, Kec. Bangun Jaya, Kota Harapan 17510</span>
                        </div>
                        <div>
                            <strong style="display:block;color:var(--navy-900);">Telepon &amp; WhatsApp PPDB</strong>
                            <span>(021) 8890-4521 / 0812-8000-2027</span>
                        </div>
                        <div>
                            <strong style="display:block;color:var(--navy-900);">Email Resmi</strong>
                            <span>info@smkbangunnusabangsa.sch.id</span>
                        </div>
                        <div>
                            <strong style="display:block;color:var(--navy-900);">Jam Operasional</strong>
                            <span>Senin – Jumat: 07.00 – 16.00 WIB<br>Sabtu: 08.00 – 13.00 WIB</span>
                        </div>
                    </div>
                </div>

                <div class="sidebar-card">
                    <h3 class="sidebar-title">Persyaratan Berkas PPDB</h3>
                    <ul style="padding-left:1.2rem;font-size:0.89rem;display:flex;flex-direction:column;gap:0.45rem;color:var(--slate-700);">
                        <li>Fotokopi Ijazah / SKL SMP/MTs (2 lembar)</li>
                        <li>Fotokopi Rapor Semester 1–5</li>
                        <li>Fotokopi Kartu Keluarga &amp; Akta Kelahiran</li>
                        <li>Pas Foto berwarna 3x4 (4 lembar)</li>
                        <li>Sertifikat prestasi (jika jalur prestasi)</li>
                    </ul>
                </div>
            </aside>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
