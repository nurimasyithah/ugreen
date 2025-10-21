<!DOCTYPE html>
<html lang="id">
<head>
<link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Nilam Aceh - PT UGREEN</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #2D4F2B;
            --secondary-color: #ffffff;
            --light-color: #f8f9fa;
        }

        body {
            font-family: 'Arial', sans-serif;
            background: linear-gradient(135deg, #6A8352 0%, #F1F1F1 100%);
            background-attachment: fixed;
            color: #333;
            padding-top: 56px;
            min-height: 100vh;
        }

        /* Navigation Bar - Sama seperti beranda */
        .navbar {
            background-color: var(--secondary-color);
            padding: 15px 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .navbar-brand {
            font-weight: 700;
            color: var(--primary-color) !important;
            font-size: 1.5rem;
        }

        .nav-link {
            color: var(--primary-color) !important;
            margin: 0 10px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .nav-link:hover {
            color: #ffffff !important;
            background-color: var(--primary-color);
            border-radius: 5px;
            padding: 5px 10px;
        }

        .btn-green {
            background-color: var(--primary-color);
            color: white;
            border: none;
            border-radius: 50px;
            padding: 10px 25px;
            transition: all 0.3s ease;
        }

        .btn-login:hover {
            background-color: #256a23;
            color: white;
            transform: translateY(-2px);
        }

        /* Content Styles */
        .main-content {
            background-color: rgba(255, 255, 255, 0.9);
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            padding: 2rem;
            margin: 2rem 0;
        }

        .hero-section {
            background: linear-gradient(135deg, #ecfdf5 0%, #d1fae5 100%);
            border: 1px solid var(--primary-color);
            border-radius: 1.5rem;
            padding: 3rem 2rem;
            margin-bottom: 2rem;
            overflow: hidden;
        }

        .hero-title {
            font-size: 2.5rem;
            font-weight: 800;
            color: var(--primary-color);
            line-height: 1.2;
            margin-bottom: 1rem;
        }

        .hero-description {
            color: #555;
            font-size: 1.1rem;
            margin-bottom: 1.5rem;
        }

        .btn-green {
            background-color: var(--primary-color);
            color: white;
            border: none;
            border-radius: 0.75rem;
            padding: 0.75rem 1.5rem;
            font-weight: 500;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
        }

        .btn-green:hover {
            background-color: #256a23;
            color: white;
            transform: translateY(-2px);
        }

        .btn-outline {
            border: 1px solid var(--primary-color);
            color: var(--primary-color);
            background: transparent;
            border-radius: 0.75rem;
            padding: 0.75rem 1.5rem;
            font-weight: 500;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
        }

        .btn-outline:hover {
            background-color: var(--primary-color);
            color: white;
        }

        /* Stats Cards */
        .stats-card {
            background: white;
            border-radius: 10px;
            border: 1px solid #eee;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            padding: 1.5rem;
            text-align: center;
            transition: all 0.3s ease;
            height: 100%;
        }

        .stats-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }

        .stat-number {
            font-size: 2rem;
            font-weight: bold;
            color: var(--primary-color);
        }

        .stat-unit {
            font-size: 1.1rem;
            font-weight: 600;
        }

        .stat-label {
            color: #555;
            margin-top: 0.5rem;
            font-size: 0.9rem;
        }

        /* Section Styles */
        .section-title {
            color: var(--primary-color);
            font-weight: bold;
            font-size: 2rem;
            margin-bottom: 25px;
            position: relative;
            padding-bottom: 10px;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 60px;
            height: 3px;
            background-color: var(--primary-color);
        }

        .content-card {
            background: white;
            border-radius: 10px;
            border: 1px solid #eee;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            padding: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .card-title {
            font-size: 1.2rem;
            font-weight: 600;
            color: var(--primary-color);
            margin-bottom: 0.75rem;
        }

        .highlight-box {
            background: #ecfdf5;
            border: 1px solid var(--primary-color);
            border-radius: 10px;
            padding: 2rem;
            text-align: center;
            margin-top: 2rem;
        }

        /* Footer Styles - Sama seperti beranda */
        .footer {
            background-color: var(--primary-color);
            color: white;
            padding: 40px 0 20px;
        }

        .footer-col {
            padding: 0 15px;
            margin-bottom: 20px;
        }

        .footer-heading {
            font-size: 1.2rem;
            margin-bottom: 15px;
            position: relative;
            padding-bottom: 8px;
            font-weight: 500;
        }

        .footer-heading::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 40px;
            height: 2px;
            background-color: white;
        }

        .footer-contact-list {
            list-style: none;
            padding-left: 0;
        }

        .footer-contact-list li {
            margin-bottom: 12px;
            display: flex;
            align-items: center;
        }

        .footer-contact-list i {
            width: 20px;
            margin-right: 10px;
            text-align: center;
        }

        .footer-bottom {
            opacity: 0.8;
            margin-top: 30px;
        }

        .social-icons a {
            color: white;
            margin-left: 15px;
            font-size: 1.2rem;
            transition: all 0.3s ease;
        }

        .social-icons a:hover {
            color: #d1e7dd;
            transform: translateY(-2px);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .hero-title {
                font-size: 2rem;
            }

            .hero-section {
                padding: 2rem 1rem;
                text-align: center;
            }

            .main-content {
                padding: 1.5rem;
                margin: 1rem 0;
            }
        }
    </style>
</head>
<body>

<!-- Navigation Bar -->
<nav class="navbar navbar-expand-lg navbar-light fixed-top">
    <div class="container">
        <a class="navbar-brand" href="#">
            <img src="/images/logo.png" height="60" alt="PT UGREEN Logo">
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="/">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/tentang">Tentang Kami</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/produk">Produk</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="/profil-nilam">Profil Nilam</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/berita">Berita</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/kontak">Kontak</a>
                </li>
                <li class="nav-item ms-lg-3">
                    <a class="nav-link btn-green" href="/login"><i class="fas fa-sign-in-alt me-2"></i>Masuk</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Main Content -->
<div class="container">
    <div class="main-content">

        <!-- Hero Section -->
        <section class="hero-section">
            <div class="text-center text-md-start">
                <h1 class="hero-title">Profil Nilam Aceh</h1>
                <p class="hero-description">
                    Nilam (<em>Pogostemon cablin</em> Benth) adalah tanaman penghasil minyak atsiri (Patchouli Oil)
                    yang sangat dibutuhkan dalam industri parfum, kosmetik, dan obat-obatan.
                </p>
                <div class="d-flex flex-wrap gap-3 justify-content-center justify-content-md-start">
                    <a href="#informasi-umum" class="btn-outline">
                        Lihat Informasi Umum
                    </a>
                    <a href="#keunggulan" class="btn-green">
                        Keunggulan Nilam Aceh
                    </a>
                </div>
            </div>
        </section>

        <!-- Stats Section -->
        <section class="mb-5">
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="stats-card">
                        <div class="stat-number">400–700 <span class="stat-unit">mdpl</span></div>
                        <p class="stat-label">Ketinggian ideal tumbuh</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stats-card">
                        <div class="stat-number">2.500–3.000 <span class="stat-unit">mm</span></div>
                        <p class="stat-label">Curah hujan tahunan</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stats-card">
                        <div class="stat-number">24–28<span class="stat-unit">°C</span></div>
                        <p class="stat-label">Suhu optimal</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Informasi Umum -->
        <section id="informasi-umum" class="mb-5">
            <h2 class="section-title">1.1 Informasi Umum</h2>
            <div class="content-card">
                <p>
                    Minyak atsiri (Essential Oil) adalah minyak hasil ekstraksi dari tumbuhan atau hewan yang bersifat
                    hidrofob dengan aroma khas (Aromatic Oil). Pada suhu tertentu, minyak ini mudah menguap sehingga
                    dikenal sebagai Minyak Terbang (Volatile Oil).
                </p>
                <p>
                    Nilam adalah tanaman daerah tropis yang dapat tumbuh baik pada dataran rendah maupun tinggi.
                    Ketinggian ideal untuk tempat tumbuh nilam adalah 400–700 mdpl dengan kebutuhan curah hujan 2.500–3.000 mm
                    per tahun (merata sepanjang tahun). Temperatur terbaik 24–28°C dengan kelembaban di atas 75%.
                </p>
                <p>
                    Aceh memiliki kesesuaian agroklimat yang sangat baik untuk budidaya tanaman nilam. Sebagian besar wilayah Aceh
                    merupakan daerah penghasil nilam, dan budidaya nilam telah dilakukan secara turun-temurun oleh masyarakat desa (meunilam).
                </p>
                <p>
                    Minyak nilam diperoleh dengan cara penyulingan daun tanaman nilam
                    <em>Pogostemon cablin</em> Benth (Badan Standardisasi Nasional, 2006). Minyak nilam bersifat
                    <strong>fixatif</strong> (mengikat minyak atsiri lainnya) yang hingga kini belum memiliki produk substitusi.
                    Dalam industri parfum, minyak nilam berfungsi mengikat bahan pewangi dan mencegah penguapan,
                    sekaligus membentuk aroma khas yang tahan lama.
                </p>
            </div>
        </section>

        <!-- Keunggulan -->
        <section id="keunggulan" class="mb-5">
            <h2 class="section-title">Keunggulan Nilam Aceh</h2>
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="content-card">
                        <h3 class="card-title">🌍 Kualitas Dunia</h3>
                        <p>
                            Nilam Aceh dikenal sebagai yang terbaik di dunia dan sangat diminati di perdagangan internasional.
                        </p>
                        <ul class="mt-3">
                            <li>Rendemen minyak mentah (Patchouli Oil) <strong>&gt; 3%</strong></li>
                            <li>Kandungan <strong>Patchouli Alcohol (PA) 32–34%</strong> secara alami</li>
                            <li>Sifat <em>fixatif</em> kuat: mengikat, mencegah penguapan, memperkuat aroma</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="content-card">
                        <h3 class="card-title">💎 Standar Industri Parfum</h3>
                        <p>
                            Banyak pelaku industri mensyaratkan minyak nilam Indonesia di-<em>blending</em> dengan minyak nilam Aceh
                            sebelum diekspor karena profil aromanya yang unggul.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Sertifikasi IG -->
        <section id="sertifikasi" class="mb-5">
            <h2 class="section-title">Sertifikasi Indikasi Geografis (IG)</h2>
            <div class="content-card">
                <p>
                    Keistimewaan minyak nilam Aceh telah diformalisasi melalui
                    <strong>Sertifikasi Indikasi Geografis (IG) Nilam Aceh</strong> oleh Kementerian Hukum dan HAM RI:
                </p>
                <ul class="mt-3">
                    <li>Nomor Registrasi: <strong>IG 00 2012 000004</strong></li>
                    <li>Tanggal: <strong>10 September 2013</strong></li>
                </ul>
            </div>
        </section>

        <!-- CTA -->
        <section>
            <div class="highlight-box">
                <h3 class="card-title">Butuh versi PDF atau bahasa Inggris?</h3>
                <p class="mb-4">
                    Konten ini siap diekspor ke PDF atau dibuatkan versi bilingual untuk kebutuhan promosi internasional.
                </p>
                <a href="#" class="btn-green">
                    📄 Minta Versi PDF
                </a>
            </div>
        </section>

    </div>
</div>

<!-- Footer -->
<footer class="footer">
    <div class="container">
        <div class="row">
            <!-- Column 1 - Contact -->
            <div class="col-md-4 footer-col">
                <h4 class="footer-heading">Kontak Kami</h4>
                <ul class="footer-contact-list">
                    <li>
                        <i class="fas fa-envelope"></i>
                        ugreenaromathic@gmail.com
                    </li>
                    <li>
                        <i class="fas fa-phone"></i>
                        0822-8679-2001
                    </li>
                </ul>
            </div>

            <!-- Column 2 - Address -->
            <div class="col-md-4 footer-col">
                <h4 class="footer-heading">Alamat</h4>
                <ul class="footer-contact-list">
                    <li>
                        Jl. Syiah Kuala, Nanggroe Aceh Darussalam, Indonesia
                    </li>
                </ul>
            </div>

            <!-- Column 3 - Google Maps -->
            <div class="col-md-4 footer-col">
                <h4 class="footer-heading">Lokasi Kami</h4>
                <a href="https://maps.app.goo.gl/wfonreQyrPJJCf5S8"
                   target="_blank"
                   class="btn btn-green mt-3">
                    <i class="fab fa-google"></i> Buka di Google Maps
                </a>
            </div>
        </div>

        <!-- Footer Bottom -->
        <div class="footer-bottom mt-4 pt-3 border-top border-light">
            <div class="row">
                <div class="col-md-6 text-center text-md-start">
                    <p class="mb-0">&copy; 2025 PT UGREEN. All Rights Reserved.</p>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <div class="social-icons">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
