-- Database: smk_bangun_nusa_bangsa
CREATE DATABASE IF NOT EXISTS `smk_bangun_nusa_bangsa` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `smk_bangun_nusa_bangsa`;

-- 1. Tabel Users (Admin / Editor)
CREATE TABLE IF NOT EXISTS `users` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `username` VARCHAR(50) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `full_name` VARCHAR(100) NOT NULL,
    `role` ENUM('admin', 'editor') NOT NULL DEFAULT 'admin',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Tabel Kategori Artikel
CREATE TABLE IF NOT EXISTS `categories` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `slug` VARCHAR(120) NOT NULL UNIQUE,
    `description` VARCHAR(255) NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Tabel Artikel & Berita
CREATE TABLE IF NOT EXISTS `articles` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `category_id` INT NOT NULL,
    `user_id` INT NULL,
    `title` VARCHAR(255) NOT NULL,
    `slug` VARCHAR(255) NOT NULL UNIQUE,
    `excerpt` TEXT NOT NULL,
    `content` LONGTEXT NOT NULL,
    `image` VARCHAR(255) NULL,
    `author_name` VARCHAR(100) NOT NULL DEFAULT 'Tim Redaksi SMK BNB',
    `status` ENUM('published', 'draft') NOT NULL DEFAULT 'published',
    `is_featured` TINYINT(1) NOT NULL DEFAULT 0,
    `views` INT NOT NULL DEFAULT 0,
    `published_at` DATETIME NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT `fk_articles_category` FOREIGN KEY (`category_id`) REFERENCES `categories`(`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `fk_articles_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Tabel Program Keahlian (Jurusan)
CREATE TABLE IF NOT EXISTS `majors` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `code` VARCHAR(20) NOT NULL UNIQUE,
    `name` VARCHAR(150) NOT NULL,
    `slug` VARCHAR(120) NOT NULL UNIQUE,
    `tagline` VARCHAR(255) NOT NULL,
    `head_of_program` VARCHAR(120) NOT NULL,
    `quota` INT NOT NULL DEFAULT 72,
    `description` TEXT NOT NULL,
    `competencies` TEXT NOT NULL,
    `career_prospects` TEXT NOT NULL,
    `facilities` TEXT NOT NULL,
    `image` VARCHAR(255) NULL,
    `accent_color` VARCHAR(20) NOT NULL DEFAULT '#1D4ED8',
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. Tabel Pesan Kontak / Informasi PPDB
CREATE TABLE IF NOT EXISTS `messages` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(120) NOT NULL,
    `email` VARCHAR(150) NOT NULL,
    `phone` VARCHAR(30) NULL,
    `subject` VARCHAR(200) NOT NULL,
    `major_interest` VARCHAR(100) NULL,
    `message` TEXT NOT NULL,
    `is_read` TINYINT(1) NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seed Users (Password default: admin123)
INSERT INTO `users` (`id`, `username`, `password`, `full_name`, `role`) VALUES
(1, 'admin', '$2y$10$HjyNjffBySXZCdoxJlevnOo70QA4TTWVZo5TJAVKbrp02IR3MZAj2', 'Administrator SMK BNB', 'admin'),
(2, 'humas', '$2y$10$HjyNjffBySXZCdoxJlevnOo70QA4TTWVZo5TJAVKbrp02IR3MZAj2', 'Tim Humas & Jurnalistik', 'editor')
ON DUPLICATE KEY UPDATE `username` = VALUES(`username`), `password` = VALUES(`password`);

-- Seed Kategori Artikel
INSERT INTO `categories` (`id`, `name`, `slug`, `description`) VALUES
(1, 'Berita Sekolah', 'berita-sekolah', 'Informasi terkini seputar kegiatan akademik dan agenda resmi SMK Bangun Nusa Bangsa.'),
(2, 'Prestasi Siswa', 'prestasi-siswa', 'Liputan kejuaraan LKS, olimpiade vokasi, dan pencapaian siswa-siswi berprestasi.'),
(3, 'Artikel Edukasi', 'artikel-edukasi', 'Wawasan teknologi, akuntansi modern, dan otomotif dari guru dan praktisi.'),
(4, 'Karir & Industri', 'karir-industri', 'Berita kerja sama DUDI, bursa kerja khusus (BKK), dan program magang PKL.'),
(5, 'Pengumuman PPDB', 'pengumuman-ppdb', 'Informasi penerimaan peserta didik baru dan jadwal seleksi.')
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`);

-- Seed 3 Jurusan Unggulan (Akuntansi, TKJ, TKR)
INSERT INTO `majors` (`id`, `code`, `name`, `slug`, `tagline`, `head_of_program`, `quota`, `description`, `competencies`, `career_prospects`, `facilities`, `image`, `accent_color`) VALUES
(1, 'AKL', 'Akuntansi dan Keuangan Lembaga', 'akuntansi', 'Mencetak Teknisi Akuntansi Muda yang Teliti, Berintegritas, dan Mahir Software Keuangan Digital', 'Dra. Ratna Kusuma, M.Ak.', 72,
'Program Keahlian Akuntansi dan Keuangan Lembaga (AKL) SMK Bangun Nusa Bangsa membekali siswa dengan penguasaan siklus akuntansi perusahaan jasa, dagang, dan manufaktur, perpajakan modern, serta pengoperasian aplikasi akuntansi industri seperti MYOB, Accurate, dan Zahir Accounting.',
'Siklus Akuntansi Perusahaan Jasa, Dagang & Manufaktur|Aplikasi Pengolah Angka (Spreadsheet Lanjut)|Komputer Akuntansi (MYOB, Accurate & e-Faktur)|Administrasi Perpajakan & Audit Dasar|Akuntansi Lembaga & Instansi Pemerintah',
'Staf Akuntansi & Keuangan Perusahaan|Junior Tax Consultant & Staf Perpajakan|Teller & Customer Service Perbankan|Staf Administrasi Audit & Payroll|Wirausaha Konsultan Pembukuan UMKM',
'Lab Akuntansi Komputer (40 Unit PC Terintegrasi Accurate & MYOB)|Bank Mini Sekolah (Simulasi Transaksi Perbankan)|Ruang Praktik Administrasi Perpajakan & e-SPT|Perpustakaan Bisnis & Keuangan Digital',
'assets/images/jurusan-akuntansi.svg', '#047857'),

(2, 'TKJ', 'Teknik Komputer dan Jaringan', 'tkj', 'Membangun Talenta Infrastruktur Jaringan, Cloud Computing, dan Keamanan Siber Masa Depan', 'Budi Santoso, S.Kom., M.T.', 108,
'Program Keahlian Teknik Komputer dan Jaringan (TKJ) mempersiapkan siswa menjadi tenaga profesional di bidang perancangan topologi jaringan, administrasi server Linux/Windows, routing & switching MikroTik serta Cisco, instalasi fiber optik, hingga dasar keamanan siber.',
'Perakitan, Diagnosa & Perawatan Perangkat Keras Komputer|Administrasi Infrastruktur Jaringan (MikroTik & Cisco CCNA)|Administrasi Sistem Server & Virtualisasi Cloud|Instalasi & Terminasi Jaringan Fiber Optik (FTTH)|Keamanan Jaringan & Dasar Cyber Security',
'Network Engineer & NOC Technician|System & Cloud Server Administrator|Fiber Optic Technician & ISP Specialist|IT Support & Infrastructure Specialist|Tech Entrepreneur di Bidang Layanan IT',
'Lab Jaringan Enterprise (Router MikroTik & Switch Manageable Cisco)|Lab Fiber Optic & Splicing Berstandar Telkom|Lab Perakitan Hardware & Server Rack Lokal|Smart Classroom dengan Akses Fiber Dedicated 1 Gbps',
'assets/images/jurusan-tkj.svg', '#1D4ED8'),

(3, 'TKR', 'Teknik Kendaraan Ringan', 'tkr', 'Menghasilkan Mekanik Profesional yang Menguasai Teknologi Mesin Modern, EFI, dan Kendaraan Listrik', 'Ir. Hendra Wijaya, S.T.', 108,
'Program Keahlian Teknik Kendaraan Ringan (TKR) mengombinasikan keterampilan mekanik presisi dengan penguasaan sistem injeksi elektronik (EFI), diagnosa scanner OBD-II, sistem kelistrikan bodi, chasis, AC mobil, hingga pengenalan teknologi kendaraan hybrid dan listrik.',
'Pemeliharaan Mesin Kendaraan Ringan & Sistem EFI|Sistem Pemindah Tenaga, Chasis & Spooring Balancing|Sistem Kelistrikan Otomotif & AC Kendaraan|Diagnosa Kerusakan Menggunakan Engine Scanner OBD-II|Pengenalan Sistem Kendaraan Hybrid & EV Dasar',
'Teknisi Mekanik Bengkel Resmi ATPM (Toyota, Honda, Daihatsu)|Service Advisor & Quality Control Otomotif|Teknisi Diagnosa Kelistrikan & Injeksi Modern|Operator Perakitan Industri Manufaktur Otomotif|Pemilik Bengkel & Usaha Sparepart Otomotif',
'Bengkel Praktik Standar Industri ATPM (6 Car Lift Hidrolik)|Unit Mobil Praktik Injeksi & Trainer Kelistrikan Lengkap|Alat Spooring 3D, Balancing & Engine Diagnostic Scanner|Ruang Teori Otomotif Berbasis Simulasi 3D',
'assets/images/jurusan-tkr.svg', '#B45309')
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`);

-- Seed Artikel Lengkap
INSERT INTO `articles` (`category_id`, `user_id`, `title`, `slug`, `excerpt`, `content`, `image`, `author_name`, `status`, `is_featured`, `views`, `published_at`) VALUES
(2, 1, 'Siswa TKJ SMK Bangun Nusa Bangsa Raih Juara 1 LKS Tingkat Provinsi Bidang IT Network System Administration', 'juara-1-lks-tkj-tingkat-provinsi',
'Tim kompetensi keahlian Teknik Komputer dan Jaringan berhasil menyisihkan 32 sekolah peserta dalam ajang Lomba Kompetensi Siswa (LKS) SMK tingkat provinsi.',
'<p>Prestasi membanggakan kembali ditorehkan oleh siswa SMK Bangun Nusa Bangsa. Pada ajang <strong>Lomba Kompetensi Siswa (LKS) SMK Tingkat Provinsi Tahun 2026</strong>, perwakilan dari jurusan Teknik Komputer dan Jaringan (TKJ), Muhammad Rizky Pratama, berhasil meraih predikat <strong>Juara 1</strong> pada mata lomba <em>IT Network System Administration</em>.</p>
<p>Dalam kompetisi yang berlangsung selama tiga hari berturut-turut tersebut, para peserta diuji kemampuan teknisnya secara menyeluruh mulai dari konfigurasi server berbasis Linux Debian, manajemen kontainer, routing dinamis antar-jaringan berskala enterprise, hingga mitigasi celah keamanan siber dalam waktu yang ketat.</p>
<h3>Pembinaan Intensif Bersama Mitra Industri</h3>
<p>Kepala Program Keahlian TKJ, Budi Santoso, S.Kom., M.T., menyampaikan bahwa keberhasilan ini merupakan buah dari kerja keras siswa serta program pembinaan intensif di laboratorium jaringan sekolah yang menggandeng praktisi dari perusahaan ISP nasional.</p>
<blockquote>"Kami tidak hanya melatih siswa untuk menghafal perintah konfigurasi, tetapi membangun logika troubleshooting yang matang sesuai standar industri jaringan modern," ungkapnya.</blockquote>
<p>Dengan raihan medali emas ini, Rizky akan mewakili provinsi menuju LKS Tingkat Nasional sekaligus mendapatkan tawaran beasiswa sertifikasi internasional dan jalur rekrutmen langsung dari beberapa mitra teknologi informasi.</p>',
'assets/images/jurusan-tkj.svg', 'Tim Humas SMK BNB', 'published', 1, 342, '2026-11-18 09:30:00'),

(4, 1, 'Penandatanganan MoU Kemitraan Strategis dengan 15 Perusahaan Nasional untuk Penyaluran Kerja & PKL Siswa', 'mou-kemitraan-15-perusahaan-nasional',
'SMK Bangun Nusa Bangsa memperluas jejaring Dunia Usaha dan Dunia Industri (DUDI) mencakup sektor perbankan, infrastruktur IT, dan bengkel resmi otomotif.',
'<p>Dalam upaya memastikan lulusan siap terserap di dunia kerja sejak sebelum kelulusan, SMK Bangun Nusa Bangsa resmi menandatangani Nota Kesepahaman (MoU) bersama <strong>15 perusahaan mitra industri</strong> dari tiga sektor utama sesuai jurusan di sekolah.</p>
<p>Kerja sama ini meliputi sinkronisasi kurikulum berbasis industri, program Guru Tamu dari praktisi profesional, pemagangan Praktik Kerja Lapangan (PKL) selama 6 bulan, serta rekrutmen langsung melalui Bursa Kerja Khusus (BKK) sekolah.</p>
<h3>Cakupan Kemitraan Tiga Jurusan</h3>
<ul>
<li><strong>Akuntansi (AKL):</strong> Kemitraan dengan Kantor Akuntan Publik, BPR, dan perusahaan ritel nasional untuk penempatan staf pembukuan dan administrasi pajak.</li>
<li><strong>Teknik Komputer & Jaringan (TKJ):</strong> Kolaborasi dengan penyedia layanan internet fiber optik, data center, dan konsultan infrastruktur IT.</li>
<li><strong>Teknik Kendaraan Ringan (TKR):</strong> Program kelas industri bersama jaringan bengkel resmi kendaraan roda empat dan manufaktur komponen otomotif.</li>
</ul>
<p>Kepala SMK Bangun Nusa Bangsa menegaskan bahwa target tingkat keterserapan lulusan di atas 94% akan terus dijaga melalui evaluasi kompetensi berkala dan uji sertifikasi LSP P1.</p>',
'assets/images/hero-school.jpg', 'Drs. H. Ahmad Fauzi, M.Pd.', 'published', 1, 289, '2026-11-12 14:00:00'),

(3, 2, 'Mengenal Transformasi Akuntansi Digital: Mengapa Lulusan AKL Wajib Menguasai Software Cloud & e-Faktur', 'transformasi-akuntansi-digital-era-industri',
'Di era digitalisasi keuangan, kemampuan pembukuan manual saja tidak lagi cukup. Siswa akuntansi dituntut mahir mengoperasikan software akuntansi modern.',
'<p>Dunia keuangan dan perpajakan saat ini mengalami percepatan transformasi digital yang sangat pesat. Hampir seluruh perusahaan skala menengah hingga korporasi besar telah beralih dari pencatatan buku besar manual ke sistem akuntansi terkomputerisasi berbasis <em>cloud</em>.</p>
<p>Oleh karena itu, kurikulum di jurusan <strong>Akuntansi dan Keuangan Lembaga (AKL)</strong> SMK Bangun Nusa Bangsa dirancang agar siswa tidak hanya memahami konsep dasar debit-kredit dan penyusunan laporan keuangan PSAK, tetapi juga terampil menggunakan perangkat lunak industri.</p>
<h3>Kompetensi Kunci Teknisi Akuntansi Modern</h3>
<p>Siswa dilatih secara intensif di Laboratorium Akuntansi Digital untuk mengerjakan studi kasus nyata menggunakan aplikasi Accurate, MYOB, pengolahan data Excel tingkat lanjut (Pivot Table & fungsi finansial), serta simulasi pelaporan pajak elektronik.</p>
<p>Dengan bekal keterampilan ganda antara pemahaman konsep akuntansi dan penguasaan teknologi finansial, lulusan SMK terbukti mampu beradaptasi cepat saat terjun ke perusahaan maupun saat mendirikan jasa pembukuan UMKM.</p>',
'assets/images/jurusan-akuntansi.svg', 'Dra. Ratna Kusuma, M.Ak.', 'published', 0, 198, '2026-11-05 10:15:00'),

(1, 2, 'Workshop Kendaraan Listrik dan Diagnosa Scanner EFI untuk Siswa Kelas XI & XII Jurusan TKR', 'workshop-kendaraan-listrik-dan-scanner-efi-tkr',
'Jurusan Teknik Kendaraan Ringan menggelar pelatihan intensif teknologi mesin injeksi terbaru dan pengenalan sistem baterai kendaraan listrik.',
'<p>Menjawab perkembangan pesat industri otomotif menuju elektrifikasi, Program Keahlian <strong>Teknik Kendaraan Ringan (TKR)</strong> SMK Bangun Nusa Bangsa sukses menyelenggarakan Workshop Teknologi Otomotif Modern selama dua hari di bengkel praktik utama sekolah.</p>
<p>Kegiatan ini menghadirkan instruktur teknis senior dari jaringan dealer resmi otomotif yang membimbing siswa secara langsung dalam membaca kode kerusakan (DTC) menggunakan alat scanner OBD-II, menganalisis aliran data sensor mesin EFI, serta memahami arsitektur keselamatan sistem tegangan tinggi pada kendaraan listrik (EV) dan hybrid.</p>
<h3>Praktik Langsung di Bengkel Standar Industri</h3>
<p>Para siswa tampak antusias melakukan kalibrasi dan pengujian komponen secara berkelompok. Selain meningkatkan keterampilan teknis, kegiatan ini juga menanamkan budaya kerja K3 (Keselamatan dan Kesehatan Kerja) serta ketelitian 5R yang menjadi standar wajib di bengkel resmi modern.</p>',
'assets/images/jurusan-tkr.svg', 'Ir. Hendra Wijaya, S.T.', 'published', 0, 215, '2026-10-28 08:45:00'),

(5, 1, 'Informasi Resmi Penerimaan Peserta Didik Baru (PPDB) SMK Bangun Nusa Bangsa Tahun Ajaran 2027/2028', 'informasi-ppdb-smk-bangun-nusa-bangsa-2027-2028',
'Pendaftaran Gelombang 1 dibuka mulai Januari dengan program beasiswa prestasi akademik, non-akademik, dan bebas biaya gedung untuk 50 pendaftar terbaik.',
'<p>SMK Bangun Nusa Bangsa secara resmi membuka informasi awal <strong>Penerimaan Peserta Didik Baru (PPDB) Tahun Ajaran 2027/2028</strong> untuk ketiga program keahlian unggulan: Akuntansi dan Keuangan Lembaga (AKL), Teknik Komputer dan Jaringan (TKJ), serta Teknik Kendaraan Ringan (TKR).</p>
<h3>Jalur Pendaftaran & Fasilitas Beasiswa</h3>
<ol>
<li><strong>Jalur Prestasi Akademik & Non-Akademik:</strong> Potongan biaya pendidikan hingga 100% bagi peraih juara lomba atau peringkat 5 besar rapor SMP/MTs.</li>
<li><strong>Jalur Reguler Gelombang 1:</strong> Bebas biaya formulir dan prioritas pemilihan kompetensi keahlian sesuai minat bakat.</li>
<li><strong>Jalur Afirmasi & Kemitraan:</strong> Dukungan beasiswa pendidikan bagi siswa berpotensi tinggi dari keluarga prasejahtera.</li>
</ol>
<p>Calon peserta didik dan orang tua dapat mengunjungi langsung kampus SMK Bangun Nusa Bangsa pada hari kerja atau mengisi formulir konsultasi pada halaman Kontak/PPDB di website ini.</p>',
'assets/images/hero-school.jpg', 'Panitia PPDB SMK BNB', 'published', 0, 412, '2026-10-20 11:00:00'),

(2, 2, 'Tim Bank Mini SMK BNB Juara Harapan 1 Kompetisi Cerdas Cermat Akuntansi & Perpajakan Se-Jabodetabek', 'tim-bank-mini-juara-cerdas-cermat-akuntansi',
'Delegasi siswa jurusan Akuntansi membuktikan ketangguhannya dalam olimpiade siklus akuntansi dan studi kasus perpajakan antar-SMK.',
'<p>Kabar gembira datang dari jurusan Akuntansi dan Keuangan Lembaga (AKL). Tim Bank Mini SMK Bangun Nusa Bangsa berhasil membawa pulang trofi penghargaan pada ajang Kompetisi Akuntansi dan Perpajakan tingkat SMK se-Jabodetabek yang diselenggarakan di salah satu universitas ekonomi terkemuka.</p>
<p>Dalam babak final studi kasus, ketiga siswi perwakilan sekolah mampu menyelesaikan penyusunan laporan arus kas, rekonsiliasi fiskal, hingga perhitungan PPh Pasal 21 dengan tingkat akurasi di atas 96%.</p>
<p>Semoga prestasi ini memacu semangat seluruh siswa untuk terus mengasah kompetensi profesional dan karakter unggul.</p>',
'assets/images/jurusan-akuntansi.svg', 'Tim Redaksi SMK BNB', 'published', 0, 154, '2026-10-10 13:20:00');

-- Seed Pesan Contoh
INSERT INTO `messages` (`name`, `email`, `phone`, `subject`, `major_interest`, `message`, `is_read`) VALUES
('Rina Marlina', 'rina.marlina@example.com', '081234567890', 'Pertanyaan Jadwal Daftar Ulang PPDB TKJ', 'TKJ', 'Selamat pagi Admin, saya ingin menanyakan persyaratan berkas dan jadwal tes minat bakat untuk jurusan TKJ gelombang 1.', 0),
('Dedi Kurniawan', 'dedi.k@example.com', '085698765432', 'Informasi Kerja Sama PKL Industri Otomotif', 'TKR', 'Kami dari bengkel mitra otomotif ingin berdiskusi mengenai program penerimaan siswa PKL jurusan TKR periode semester depan.', 1);
