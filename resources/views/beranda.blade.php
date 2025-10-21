<!DOCTYPE html>
<html lang="id">
<head>
<link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda - PT UGREEN</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #2D4F2B;
            --secondary-color: #ffffff; /* fix warna */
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

        /* Warna latar untuk section utama */
        .contact-section {
            background-color: rgba(255, 255, 255, 0.9);
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

    /* Navigation Bar */
    .navbar {
        background-color: var(--secondary-color);
        padding: 15px 0;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }

    .navbar-brand {
        font-weight: 700;
        color: var(--primary-color) !important; /* biar keliatan */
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
        border-radius: 50px; /* Biar bulat panjang */
        padding: 10px 25px;  /* Biar lebih proporsional */
        transition: all 0.3s ease;
    }

    .btn-login:hover {
        background-color: #256a23;
        color: white;
        transform: translateY(-2px);
    }

    /* Hero Section */
    .hero-section {
        background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)),
                    url('/images/nilam-field.png') center/cover no-repeat;
        color: white;
        padding: 200px 0;
        text-align: center;
        border-radius: 0 0 20px 20px; /* Atas kiri, atas kanan, bawah kanan, bawah kiri */
        overflow: hidden; /* Pastikan radius terlihat */
    }

    .hero-title {
        font-size: 3.5rem;
        font-weight: bold;
        margin-bottom: 20px;
        text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
    }

    /* Stats Section */
    .stats-section {
        background-color: var(--light-color);
        padding: 40px 0;
    }

    .stat-item {
        text-align: center;
        padding: 20px;
        transition: all 0.3s ease;
    }

    .stat-item:hover {
        transform: translateY(-5px);
    }

    .stat-number {
        font-size: 2rem;
        font-weight: bold;
        color: var(--primary-color);
    }

    .stat-label {
        color: #555;
    }

    /* Section Title */
    .section-title {
        color: var(--primary-color);
        font-weight: bold;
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

    .divider {
        border-top: 1px solid #dee2e6;
        margin: 40px 0;
    }

    /* About Section */
    .about-section {
        padding: 60px 0;
    }

    .about-img {
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        transition: all 0.3s ease;
    }

    .about-img:hover {
        transform: scale(1.02);
    }

    .btn-green {
        background-color: var(--primary-color);
        color: white;
        border: none;
    }

    .btn-green:hover {
        background-color: #256a23;
        color: white;
    }

    /* Products Section */
    .products-section {
        background: transparent; /* Hapus background sebelumnya */
        padding: 60px 0;
    }

    .product-card {
        background: white;
        border-radius: 10px;
        padding: 20px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        transition: all 0.3s ease;
        height: 100%;
        border: 1px solid #eee; /* Tambahkan border */
    }

    .product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    }

    .product-img {
        width: 100%;
        height: 200px;
        object-fit: cover;
        border-radius: 8px;
        margin-bottom: 15px;
    }

    .product-title {
        color: var(--primary-color);
        font-weight: bold;
        margin-bottom: 10px;
    }

    /* News Section */
    .news-section {
        padding: 60px 0;
    }

    .news-card {
        background: white;
        border-radius: 10px;
        padding: 20px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        transition: all 0.3s ease;
    }

    .news-card:hover {
        transform: translateY(-5px);
    }

    .news-date {
        color: var(--primary-color);
        font-weight: bold;
    }

    .news-title {
        font-weight: bold;
        margin-bottom: 10px;
        color: var(--primary-color); /* ganti supaya terlihat */
    }

    /* Contact Section */
    .contact-section {
        padding: 60px 0;
        background-color: var(--light-color);
    }

    .contact-info {
        margin-bottom: 20px;
    }

    .contact-icon {
        color: var(--primary-color);
        margin-right: 10px;
        font-size: 1.2rem;
    }

    /* Footer Styles */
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

/* Map Styles */
.map-container {
    border-radius: 8px;
    overflow: hidden;
}

.btn-map {
    background-color: #4285F4;
    color: white;
    border: none;
    padding: 5px 10px;
    font-size: 0.8rem;
    border-radius: 4px;
}

.btn-map:hover {
    background-color: #3367D6;
    color: white;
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
                    <a class="nav-link active" href="/produk">Produk</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/berita">Berita</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/kontak">Kontak</a>
                </li>
                <li class="nav-item ms-lg-3">
                    <a class="nav-link btn-login" href="/login"><i class="fas fa-sign-in-alt me-2"></i>Masuk</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Hero Section -->
<div class="hero-section">
    <div class="container">
        <h1 class="hero-title">Pembangunan Berkelanjutan Nilam Aceh</h1>
        <p class="lead">Mengembangkan industri nilam Aceh dengan teknologi ramah lingkungan</p>
    </div>
</div>

<!-- About Section -->
<div class="about-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h2 class="section-title">Tentang PT-UGREEN</h2>
                <p class="lead">
                    PT U-Green adalah perusahaan ekspor essential oil nilam terdepan di Aceh dengan komitmen tinggi terhadap kualitas dan keberlanjutan.
                </p>
                <p>
                    Kami telah melayani pasar internasional selama lebih dari 15 tahun. Dengan teknologi modern dan proses produksi yang terkontrol, kami menghasilkan essential oil nilam berkualitas premium yang memenuhi standar internasional.
                </p>
               <a href="/tentang" class="btn btn-green mt-3">Selengkapnya</a>
            </div>
            <div class="col-lg-6 mt-4 mt-lg-0">
                <img src="/images/about-nilam.png" alt="Tentang PT UGREEN" class="img-fluid about-img">
            </div>
        </div>
    </div>
</div>

<!-- Products Section -->
<div class="products-section py-5"> <!-- Tambahkan padding -->
    <div class="container">
        <div class="bg-white p-4 rounded shadow"> <!-- Tambahkan background putih dan rounded -->
            <h2 class="section-title text-center">Produk Kami</h2>
            <p class="text-center mb-5">Kami menyediakan berbagai produk nilam berkualitas tinggi untuk kebutuhan industri</p>

            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="product-card">
                        <img src="/images/product-premium.png" alt="Kantar Oil Nilam Premium" class="product-img">
                        <h4 class="product-title">Kantar Oil Nilam Premium</h4>
                        <p>Essential oil nilam kualitas terbaik untuk industri parfum kelas atas.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="product-card">
                        <img src="/images/product-organic.png" alt="Organic Certified" class="product-img">
                        <h4 class="product-title">Organic Certified</h4>
                        <p>Produk nilam organik bersertifikat untuk pasar internasional.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="product-card">
                        <img src="/images/product-export.png" alt="Export Ready" class="product-img">
                        <h4 class="product-title">Export Ready</h4>
                        <p>Produk siap ekspor dengan kemasan standar internasional.</p>
                    </div>
                </div>
            </div>

            <div class="text-center mt-4">
                <a href="/produk" class="btn btn-green">Lihat Semua Produk</a> <!-- Ganti tombol -->
            </div>
        </div>
    </div>
</div>

<!-- News Section -->
<div class="news-section">
    <div class="container">
        <h2 class="section-title">Berita & Publikasi</h2>

        <div class="row">
            <div class="col-md-6">
                <div class="news-card">
                    <div class="news-date">9 April 2025</div>
                    <h4 class="news-title">Ekspor Nilam Aceh Meningkat 20% di 2025</h4>
                    <p>PT U-Green berhasil meningkatkan volume ekspor essential oil nilam ke pasar Eropa dan Amerika dengan pertumbuhan signifikan di kuartal pertama tahun 2025.</p>
                    <a href="/produk" class="btn btn-green mt-3">Baca Selengkapnya</a>
                </div>
            </div>
            <div class="col-md-6">
                <div class="news-card">
                    <div class="news-date">8 April 2025</div>
                    <h4 class="news-title">Inovasi Teknologi Pengolahan Nilam</h4>
                    <p>PT U-Green memperkenalkan teknologi terbaru dalam pengolahan nilam yang lebih efisien dan ramah lingkungan.</p>
                    <a href="/produk" class="btn btn-green mt-3">Baca Selengkapnya</a>
                </div>
            </div>
        </div>

        <div class="text-center mt-4">
            <a href="/berita" class="btn btn-green mt-3">Lihat Semua Berita</a>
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
                        Jl. Syiah Kuala, Nanggroe Aceh Darussalam, Indonesia
                    </li>
                </ul>
            </div>

            <!-- Column 3 - Google Maps (Embedded) -->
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
