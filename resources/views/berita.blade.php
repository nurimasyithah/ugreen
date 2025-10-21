<!DOCTYPE html>
<html lang="id">
<head>
<link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Berita - PT UGREEN</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #2D4F2B;
            --secondary-color: #ffffff;
            --light-color: #f8f9fa;
            --gradient-start: #6A8352;
            --gradient-end: #F1F1F1;
            --content-gradient-start: rgba(255,255,255,0.9);
            --content-gradient-end: rgba(248,249,250,0.9);
        }

        body {
            font-family: 'Arial', sans-serif;
            background: linear-gradient(135deg, var(--gradient-start) 0%, var(--gradient-end) 100%);
            background-attachment: fixed;
            color: #333;
            padding-top: 56px;
            min-height: 100vh;
        }

        /* Navigation Bar */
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
            padding: 8px 15px !important;
        }

        .nav-link:hover {
            color: #ffffff !important;
            background-color: var(--primary-color);
            border-radius: 5px;
        }

        .navbar-toggler {
            border-color: var(--primary-color);
        }

        .navbar-toggler-icon {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba%2845, 79, 43, 0.8%29' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
        }

        /* Hero Section */
        .hero-section {
            background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)),
                        url('/images/nilam-field.png') center/cover no-repeat;
            color: white;
            padding: 250px 0;
            text-align: center;
            border-radius: 0 0 20px 20px;
            overflow: hidden;
            margin-top: -56px;
        }

        .hero-title {
            font-size: 3.5rem;
            font-weight: bold;
            margin-bottom: 20px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        }

        @media (max-width: 768px) {
            .hero-section {
                padding: 150px 0;
            }
            .hero-title {
                font-size: 2.5rem;
            }
        }

        /* Content Sections */
        .content-section {
            background: linear-gradient(135deg, var(--content-gradient-start) 0%, var(--content-gradient-end) 100%);
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            padding: 40px;
            margin: 30px auto;
            max-width: 1200px;
            border: 1px solid rgba(255,255,255,0.2);
        }

        /* News Page Styles */
        .news-page {
            padding: 20px;
        }

        .featured-news {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            position: relative;
            margin-bottom: 40px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .featured-news:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.2);
        }

        .news-badge {
            position: absolute;
            top: 15px;
            left: 15px;
            background: #fbbf24;
            color: white;
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: bold;
            z-index: 2;
        }

        .featured-news img {
            width: 100%;
            height: 300px;
            object-fit: cover;
        }

        .featured-content {
            padding: 25px;
        }

        .news-date {
            color: #666;
            font-size: 14px;
            margin-bottom: 8px;
        }

        .news-title {
            color: var(--primary-color);
            font-size: 22px;
            font-weight: bold;
            margin-bottom: 12px;
            line-height: 1.3;
        }

        .news-excerpt {
            color: #555;
            font-size: 16px;
            line-height: 1.5;
            margin-bottom: 20px;
        }

        .read-more-btn {
            background: var(--primary-color);
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: bold;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
        }

        .read-more-btn:hover {
            background: #256a23;
            color: white;
            text-decoration: none;
            transform: translateY(-2px);
        }

        .subtitle-banner {
            background: linear-gradient(135deg, var(--content-gradient-start) 0%, var(--content-gradient-end) 100%);
            border-radius: 15px;
            color: var(--primary-color);
            text-align: center;
            padding: 20px 40px;
            margin: 40px auto;
            font-weight: bold;
            font-size: 16px;
            line-height: 1.4;
            max-width: 1200px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .news-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }

        .news-item {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .news-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }

        .news-item img {
            width: 100%;
            height: 180px;
            object-fit: cover;
        }

        .news-item-content {
            padding: 18px;
        }

        .news-item-date {
            color: #888;
            font-size: 13px;
            margin-bottom: 8px;
        }

        .news-item-title {
            color: var(--primary-color);
            font-size: 15px;
            font-weight: bold;
            line-height: 1.3;
            margin: 0;
        }

        .pagination-container {
            display: flex;
            justify-content: center;
            margin: 30px 0 50px 0;
        }

        .pagination-custom {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .page-btn {
            background: white;
            color: var(--primary-color);
            border: 1px solid var(--gradient-start);
            padding: 8px 12px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 500;
            min-width: 40px;
            text-align: center;
            transition: all 0.3s ease;
        }

        .page-btn:hover {
            background: var(--gradient-start);
            color: white;
            text-decoration: none;
        }

        .page-btn.active {
            background: var(--primary-color);
            color: white;
            border-color: var(--primary-color);
        }

        /* Footer Styles */
        .footer {
            background: linear-gradient(135deg, var(--primary-color) 0%, #1a3a17 100%);
            color: white;
            padding: 40px 0 20px;
            margin-top: 60px;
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

        .btn-green {
            background-color: var(--primary-color);
            color: white;
            border: none;
            border-radius: 50px;
            padding: 10px 25px;
            transition: all 0.3s ease;
        }

        .btn-green:hover {
            background-color: #256a23;
            color: white;
            transform: translateY(-2px);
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

        @media (max-width: 768px) {
            .news-grid {
                grid-template-columns: 1fr;
            }
            .news-page {
                padding: 15px;
            }
            .subtitle-banner {
                margin: 20px 15px;
                padding: 15px;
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
                    <a class="nav-link active" href="/berita">Berita</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/kontak">Kontak</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Hero Section -->
<div class="hero-section">
    <div class="container">
        <h1 class="hero-title">Berita & Informasi Terbaru</h1>
    </div>
</div>

<!-- News Page Content -->
<div class="news-page">
    <div class="content-section">
        <!-- Featured News -->
        <div class="featured-news" onclick="openNewsDetail('aceh-ekspor-nilam-prancis')">
            <div class="news-badge">TERBARU</div>
            <img src="https://images.unsplash.com/photo-1574263867128-a3d5c1b1deae?w=800&h=300&fit=crop" alt="Minyak Nilam Aceh">
            <div class="featured-content">
                <div class="news-date">13 April 2025</div>
                <h2 class="news-title">Aceh kembali Ekspor Minyak Nilam ke Prancis</h2>
                <p class="news-excerpt">Pusat Riset Nilam atau Atsiri Research Center (ARC) Universitas Syiah Kuala (USK) Banda Aceh, kembali mengekspor minyak nilam satu ton atau senilai Rp 1,5 miliar ke Prancis.</p>
                <a href="javascript:void(0)" onclick="event.stopPropagation(); openNewsDetail('aceh-ekspor-nilam-prancis')" class="read-more-btn">Baca Selengkapnya</a>
            </div>
        </div>
    </div>

    <!-- Subtitle Banner -->
    <div class="subtitle-banner">
        Ikuti terus perkembangan terbaru PT Ugreen dan jangan lewatkan informasi penting lainnya!
    </div>

    <!-- News Grid Section -->
    <div class="content-section">
        <div class="news-grid">
            <div class="news-item" onclick="openNewsDetail('aceh-ekspor-nilam-prancis')">
                <img src="https://images.unsplash.com/photo-1574263867128-a3d5c1b1deae?w=400&h=180&fit=crop" alt="Berita 1">
                <div class="news-item-content">
                    <div class="news-item-date">13 April 2025</div>
                    <h3 class="news-item-title">Aceh kembali Ekspor Minyak Nilam ke Prancis</h3>
                </div>
            </div>

            <div class="news-item" onclick="openNewsDetail('pengembangan-teknologi-penyulingan')">
                <img src="https://images.unsplash.com/photo-1574263867128-a3d5c1b1deae?w=400&h=180&fit=crop" alt="Berita 2">
                <div class="news-item-content">
                    <div class="news-item-date">13 April 2025</div>
                    <h3 class="news-item-title">Pengembangan Teknologi Penyulingan Nilam Terbaru</h3>
                </div>
            </div>

            <div class="news-item" onclick="openNewsDetail('kualitas-nilam-aceh-internasional')">
                <img src="https://images.unsplash.com/photo-1574263867128-a3d5c1b1deae?w=400&h=180&fit=crop" alt="Berita 3">
                <div class="news-item-content">
                    <div class="news-item-date">10 April 2025</div>
                    <h3 class="news-item-title">Kualitas Minyak Nilam Aceh Mendapat Pengakuan Internasional</h3>
                </div>
            </div>

            <div class="news-item" onclick="openNewsDetail('pemberdayaan-petani-nilam')">
                <img src="https://images.unsplash.com/photo-1574263867128-a3d5c1b1deae?w=400&h=180&fit=crop" alt="Berita 4">
                <div class="news-item-content">
                    <div class="news-item-date">08 April 2025</div>
                    <h3 class="news-item-title">Pemberdayaan Petani Nilam Melalui Program Kemitraan</h3>
                </div>
            </div>

            <div class="news-item" onclick="openNewsDetail('inovasi-produk-aromaterapi')">
                <img src="https://images.unsplash.com/photo-1574263867128-a3d5c1b1deae?w=400&h=180&fit=crop" alt="Berita 5">
                <div class="news-item-content">
                    <div class="news-item-date">05 April 2025</div>
                    <h3 class="news-item-title">Inovasi Produk Aromaterapi dari Minyak Esensial</h3>
                </div>
            </div>

            <div class="news-item" onclick="openNewsDetail('ekspansi-pasar-asia-tenggara')">
                <img src="https://images.unsplash.com/photo-1574263867128-a3d5c1b1deae?w=400&h=180&fit=crop" alt="Berita 6">
                <div class="news-item-content">
                    <div class="news-item-date">03 April 2025</div>
                    <h3 class="news-item-title">Ekspansi Pasar Minyak Nilam ke Asia Tenggara</h3>
                </div>
            </div>
        </div>

        <!-- Pagination -->
        <div class="pagination-container">
            <div class="pagination-custom">
                <a href="#" class="page-btn">&lt;</a>
                <a href="#" class="page-btn active">1</a>
                <a href="#" class="page-btn">2</a>
                <a href="#" class="page-btn">3</a>
                <a href="#" class="page-btn">...</a>
                <a href="#" class="page-btn">&gt;</a>
            </div>
        </div>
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
                        <i class="fas fa-map-marker-alt"></i>
                        Jl. Syiah Kuala, Nanggroe Aceh Darussalam, Indonesia
                    </li>
                </ul>
            </div>

            <!-- Column 3 - Google Maps -->
            <div class="col-md-4 footer-col">
                <h4 class="footer-heading">Lokasi Kami</h4>
                <div class="mt-3">
                     <a href="https://maps.app.goo.gl/wfonreQyrPJJCf5S8"
                           target="_blank"
                           class="btn btn-green mt-3">
                            <i class="fab fa-google"></i> Buka di Google Maps
                    </a>
                </div>
            </div>
        </div>

        <!-- Footer Bottom -->
        <div class="footer-bottom mt-4 pt-3 border-top border-light">
            <div class="row">
                <div class="col-md-6 text-center text-md-start">
                    <p class="mb-0">&copy; 2023 PT UGREEN. All Rights Reserved.</p>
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
<script>
function openNewsDetail(newsId) {
    // Navigasi menggunakan Laravel route baru dengan slug parameter
    window.location.href = `/berita/${newsId}`;
}
</script>
</script>
</body>
</html>
