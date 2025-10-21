<!DOCTYPE html>
<html lang="id">
<head>
<link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produk - PT UGREEN</title>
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

        /* Product Page Styles */
        .product-page {
            padding: 20px;
        }

        .product-categories {
            display: flex;
            gap: 15px;
            margin: 30px 0;
            flex-wrap: wrap;
            justify-content: center;
        }

        .category-btn {
            padding: 10px 20px;
            background-color: #f8f9fa;
            border: 1px solid #ddd;
            border-radius: 5px;
            cursor: pointer;
            transition: all 0.3s;
            font-weight: 500;
        }

        .category-btn:hover,
        .category-btn.active {
            background-color: var(--primary-color);
            color: white;
            border-color: var(--primary-color);
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 30px;
            margin-bottom: 40px;
        }

        .product-card {
            border: 1px solid #eee;
            border-radius: 8px;
            padding: 20px;
            transition: transform 0.3s, box-shadow 0.3s;
            background-color: white;
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }

        .product-title {
            font-size: 1.2rem;
            margin-bottom: 10px;
            color: var(--primary-color);
            font-weight: 600;
        }

        .product-price {
            font-weight: bold;
            color: #e74c3c;
            margin: 15px 0;
            font-size: 1.1rem;
        }

        .product-description {
            margin-bottom: 15px;
            color: #666;
            flex-grow: 1;
        }

        .product-features {
            margin: 15px 0;
            padding-left: 20px;
            flex-grow: 1;
        }

        .product-features li {
            margin-bottom: 8px;
            color: #555;
        }

        .buy-btn {
            display: inline-block;
            padding: 10px 20px;
            background-color: var(--primary-color);
            color: white;
            text-decoration: none;
            border-radius: 5px;
            transition: background-color 0.3s;
            text-align: center;
            margin-top: auto;
        }

        .buy-btn:hover {
            background-color: #256a23;
            color: white;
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

        /* Map Styles */
        .map-container {
            border-radius: 8px;
            overflow: hidden;
        }

        .btn-map {
            background-color: #4285F4;
            color: white;
            border: none;
            padding: 8px 15px;
            font-size: 0.9rem;
            border-radius: 4px;
            transition: all 0.3s;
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
            </ul>
        </div>
    </div>
</nav>

<!-- Hero Section -->
<div class="hero-section">
    <div class="container">
        <h1 class="hero-title">Koleksi Produk Kami</h1>
    </div>
</div>

<!-- Product Page Content -->

    <div class="product-page">
        <p class="mb-4 text-center">Temukan berbagai produk aromaterapi berkualitas tinggi yang terbuat dari bahan-bahan alami terbaik untuk kesehatan dan kesejahteraan Anda.</p>

        <div class="product-categories">
            <button class="category-btn active" data-category="all">Semua Produk</button>
            <button class="category-btn" data-category="heavy">Fraksi Berat</button>
            <button class="category-btn" data-category="light">Fraksi Ringan</button>
            <button class="category-btn" data-category="crude">Crud Oil</button>
        </div>

        <div class="product-grid">
            <!-- Produk Fraksi Berat -->
            <div class="product-card" data-category="heavy">
                <div class="product-title">Essential Oil - Fraksi Berat</div>
                <div class="product-description">
                    Minyak esensial dengan fraksi berat yang memberikan aroma bertahan lama dan efek terapeutik mendalam.
                </div>
                <div class="product-price">Rp 150.000</div>
                <ul class="product-features">
                    <li>Aroma bertahan lebih lama</li>
                    <li>Efek relaksasi mendalam</li>
                    <li>100% alami tanpa campuran</li>
                </ul>
                <a href="#" class="buy-btn">Beli Sekarang</a>
            </div>

            <!-- Produk Fraksi Ringan -->
            <div class="product-card" data-category="light">
                <div class="product-title">Essential Oil - Fraksi Ringan</div>
                <div class="product-description">
                    Minyak esensial dengan fraksi ringan yang mudah menguap, memberikan aroma segar dan efek cepat.
                </div>
                <div class="product-price">Rp 130.000</div>
                <ul class="product-features">
                    <li>Aroma segar dan ringan</li>
                    <li>Efek cepat untuk mood booster</li>
                    <li>100% alami tanpa campuran</li>
                </ul>
                <a href="#" class="buy-btn">Beli Sekarang</a>
            </div>

            <!-- Produk Crud Oil -->
            <div class="product-card" data-category="crude">
                <div class="product-title">Crud Oil - Minyak Mentah</div>
                <div class="product-description">
                    Minyak mentah berkualitas tinggi yang belum melalui proses penyulingan lanjutan, kaya akan komponen alami.
                </div>
                <div class="product-price">Rp 100.000</div>
                <ul class="product-features">
                    <li>Kandungan alami lengkap</li>
                    <li>Harga lebih ekonomis</li>
                    <li>Cocok untuk formulasi khusus</li>
                </ul>
                <a href="#" class="buy-btn">Beli Sekarang</a>
            </div>

            <!-- Produk tambahan Fraksi Berat -->
            <div class="product-card" data-category="heavy">
                <div class="product-title">Lavender Fraksi Berat</div>
                <div class="product-description">
                    Minyak lavender fraksi berat untuk relaksasi mendalam dan membantu mengatasi insomnia.
                </div>
                <div class="product-price">Rp 175.000</div>
                <ul class="product-features">
                    <li>Membantu tidur lebih nyenyak</li>
                    <li>Mengurangi stress dan anxiety</li>
                    <li>Ekstrak bunga lavender pilihan</li>
                </ul>
                <a href="#" class="buy-btn">Beli Sekarang</a>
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

            <!-- Column 3 - Google Maps (Embedded) -->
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
    // Fungsi untuk filter produk
    document.addEventListener('DOMContentLoaded', function() {
        const categoryButtons = document.querySelectorAll('.category-btn');
        const productCards = document.querySelectorAll('.product-card');

        categoryButtons.forEach(button => {
            button.addEventListener('click', function() {
                // Hapus class active dari semua tombol
                categoryButtons.forEach(btn => btn.classList.remove('active'));
                // Tambahkan class active ke tombol yang diklik
                this.classList.add('active');

                const category = this.getAttribute('data-category');

                // Filter produk
                productCards.forEach(card => {
                    if (category === 'all' || card.getAttribute('data-category') === category) {
                        card.style.display = 'flex';
                    } else {
                        card.style.display = 'none';
                    }
                });
            });
        });
    });
</script>
</body>
</html>
