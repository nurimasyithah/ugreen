<!DOCTYPE html>
<html lang="id">
<head>
<link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Privasi & Keamanan - PT UGREEN</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #2D4F2B;
            --secondary-color: #ffffff;
            --light-color: #f8f9fa;
            --gradient-start: #6A8352;
            --gradient-end: #F1F1F1;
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

        .nav-link:hover, .nav-link.active {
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

        /* Header dengan tombol back */
        .header-container {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
            padding: 0 15px;
        }

        .back-button {
            background: none;
            border: none;
            color: var(--primary-color);
            font-size: 1.5rem;
            margin-right: 15px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .back-button:hover {
            color: #1a3a17;
            transform: translateX(-3px);
        }

        .page-title {
            color: var(--primary-color);
            font-size: 1.4rem;
            font-weight: 600;
            margin: 0;
        }

        /* Container utama */
        .main-container {
            max-width: 600px;
            margin: 0 auto;
            padding: 0 15px;
        }

        /* Card styles */
        .privacy-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 20px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
        }

        .card-title {
            color: var(--primary-color);
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
        }

        .card-title i {
            margin-right: 10px;
            width: 20px;
            text-align: center;
        }

        .card-text {
            color: #555;
            font-size: 0.95rem;
            line-height: 1.6;
            margin-bottom: 0;
        }

        .security-item {
            display: flex;
            align-items: center;
            margin-bottom: 12px;
            color: #555;
            font-size: 0.95rem;
        }

        .security-item i {
            color: var(--primary-color);
            width: 20px;
            margin-right: 10px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .main-container {
                padding: 0 10px;
            }

            .privacy-card {
                padding: 20px;
                margin-bottom: 15px;
            }

            .page-title {
                font-size: 1.2rem;
            }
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
                    <a class="nav-link" href="/berita">Berita</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/akun">Akun</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Main Content -->
<div class="container mt-5 pt-4">
    <!-- Header dengan tombol back -->
    <div class="header-container">
        <button class="back-button" onclick="window.history.back()">
            <i class="fas fa-chevron-left"></i>
        </button>
        <h1 class="page-title">Privasi & Keamanan</h1>
    </div>

    <!-- Container utama -->
    <div class="main-container">
        <!-- Card Kebijakan Privasi -->
        <div class="privacy-card">
            <h2 class="card-title">
                <i class="fas fa-shield-alt"></i>
                Kebijakan Privasi
            </h2>
            <p class="card-text">
                Kami mengumpulkan data seperti nama, email, nomor telepon, dan riwayat donasi untuk memberikan layanan terbaik. Data Anda tidak dibagikan ke pihak ketiga tanpa izin Anda. Semua informasi disimpan secara aman dan dienkripsi.
            </p>
        </div>

        <!-- Card Keamanan Akun -->
        <div class="privacy-card">
            <h2 class="card-title">
                <i class="fas fa-lock"></i>
                Keamanan Akun
            </h2>
            <div class="security-item">
                <i class="fas fa-key"></i>
                Gunakan kata sandi yang kuat.
            </div>
            <div class="security-item">
                <i class="fas fa-mobile-alt"></i>
                Jangan membagikan kode OTP kepada siapa pun.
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
</body>
</html>
