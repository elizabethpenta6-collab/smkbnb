    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-brand">
                    <div class="brand footer-brand-row">
                        <img src="<?= e(base_url('assets/images/logo.svg')) ?>" alt="Logo SMK BNB" class="brand-logo">
                        <div class="brand-text">
                            <span class="brand-name text-white">SMK Bangun Nusa Bangsa</span>
                            <span class="brand-sub text-gold">Terakreditasi A • Pusat Keunggulan</span>
                        </div>
                    </div>
                    <p class="footer-desc">
                        Mencetak generasi vokasi yang kompeten secara teknis, berakhlak mulia, bersertifikasi industri, serta siap bekerja dan berwirausaha di era transformasi digital.
                    </p>
                    <div class="footer-contact-mini">
                        <div><strong>Alamat:</strong> Jl. Pendidikan Raya No. 88, Kota Harapan 17510</div>
                        <div><strong>Telepon:</strong> (021) 8890-4521 &bull; <strong>WA PPDB:</strong> 0812-8000-2027</div>
                        <div><strong>Email:</strong> info@smkbangunnusabangsa.sch.id</div>
                    </div>
                </div>

                <div>
                    <h4 class="footer-title">Navigasi Utama</h4>
                    <ul class="footer-links">
                        <li><a href="<?= e(base_url('index.php')) ?>">Beranda</a></li>
                        <li><a href="<?= e(base_url('profil.php')) ?>">Profil &amp; Visi Misi</a></li>
                        <li><a href="<?= e(base_url('artikel.php')) ?>">Artikel &amp; Berita Sekolah</a></li>
                        <li><a href="<?= e(base_url('kontak.php')) ?>">Informasi PPDB &amp; Kontak</a></li>
                        <li><a href="<?= e(base_url('admin/login.php')) ?>">Login Administrator</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="footer-title">Program Keahlian</h4>
                    <ul class="footer-links">
                        <li><a href="<?= e(base_url('jurusan.php?slug=akuntansi')) ?>">Akuntansi &amp; Keuangan Lembaga (AKL)</a></li>
                        <li><a href="<?= e(base_url('jurusan.php?slug=tkj')) ?>">Teknik Komputer &amp; Jaringan (TKJ)</a></li>
                        <li><a href="<?= e(base_url('jurusan.php?slug=tkr')) ?>">Teknik Kendaraan Ringan (TKR)</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="footer-title">Jam Layanan Kampus</h4>
                    <ul class="footer-hours">
                        <li><span>Senin – Jumat</span><strong>07.00 – 16.00 WIB</strong></li>
                        <li><span>Sabtu (Ekstrakurikuler)</span><strong>08.00 – 13.00 WIB</strong></li>
                        <li><span>Layanan PPDB Online</span><strong>24 Jam</strong></li>
                    </ul>
                    <a href="<?= e(base_url('kontak.php#form-ppdb')) ?>" class="btn btn-gold btn-sm" style="margin-top: 1rem; width: 100%; justify-content: center;">Konsultasi PPDB Sekarang</a>
                </div>
            </div>

            <div class="footer-bottom">
                <p>&copy; <?= date('Y') ?> SMK Bangun Nusa Bangsa. Seluruh hak cipta dilindungi.</p>
                <p>Dibangun dengan PHP &amp; MySQL • Portal Akademik &amp; Informasi Vokasi</p>
            </div>
        </div>
    </footer>

    <script src="<?= e(base_url('assets/js/main.js')) ?>"></script>
</body>
</html>
