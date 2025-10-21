<!DOCTYPE html>
<html lang="id">
<head>
<link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan - PT UGREEN</title>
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

        /* Header dengan tombol back - sama seperti halaman keamanan */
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

        /* Container utama - sama seperti halaman keamanan */
        .main-container {
            max-width: 600px;
            margin: 0 auto;
            padding: 0 15px;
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

        /* Settings Styles - disesuaikan dengan card style halaman keamanan */
        .settings-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 20px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
            transition: transform 0.3s ease;
        }

        .settings-card:hover {
            transform: translateY(-2px);
        }

        .section-title {
            color: var(--primary-color);
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            cursor: pointer;
        }

        .section-title i:first-child {
            margin-right: 10px;
            width: 20px;
            text-align: center;
        }

        .section-title .dropdown-arrow {
            transition: transform 0.3s ease;
        }

        .section-title.collapsed .dropdown-arrow {
            transform: rotate(-90deg);
        }

        .setting-item {
            margin-bottom: 20px;
        }

        .subsection-title {
            font-size: 0.95rem;
            color: #555;
            margin-bottom: 12px;
            font-weight: 500;
        }

        .dropdown-content {
            overflow: hidden;
            transition: max-height 0.3s ease;
            max-height: 500px;
        }

        .dropdown-content.collapsed {
            max-height: 0;
        }

        /* Custom Dropdown Styles */
        .custom-dropdown {
            position: relative;
            display: inline-block;
            width: 100%;
            margin-bottom: 15px;
        }

        .dropdown-toggle {
            width: 100%;
            text-align: left;
            padding: 10px 15px;
            background-color: white;
            border: 1px solid #ced4da;
            border-radius: 5px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .dropdown-toggle:after {
            margin-left: auto;
        }

        .dropdown-menu {
            width: 100%;
            border: 1px solid rgba(0,0,0,.15);
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }

        .dropdown-item {
            padding: 8px 15px;
            cursor: pointer;
        }

        .dropdown-item:hover {
            background-color: #f8f9fa;
            color: var(--primary-color);
        }

        .dropdown-item.active {
            background-color: var(--primary-color);
            color: white;
        }

        .text-muted {
            color: #555 !important;
            font-size: 0.9rem;
            line-height: 1.4;
        }

        /* Responsive - sama seperti halaman keamanan */
        @media (max-width: 768px) {
            .main-container {
                padding: 0 10px;
            }

            .settings-card {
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
    <!-- Header dengan tombol back - sama seperti halaman keamanan -->
    <div class="header-container">
        <button class="back-button" onclick="window.history.back()">
            <i class="fas fa-chevron-left"></i>
        </button>
        <h1 class="page-title">Pengaturan</h1>
    </div>

    <!-- Container utama - sama seperti halaman keamanan -->
    <div class="main-container">
        <!-- Card Bahasa Section -->
        <div class="settings-card">
            <h2 class="section-title" id="languageSection">
                <span><i class="fas fa-language"></i>Bahasa Interface</span>
                <i class="fas fa-chevron-down dropdown-arrow"></i>
            </h2>

            <div class="dropdown-content" id="languageContent">
                <div class="setting-item">
                    <h3 class="subsection-title">Pilih Bahasa Website</h3>
                    <div class="custom-dropdown">
                        <button class="btn dropdown-toggle" type="button" id="languageDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            Bahasa Indonesia
                        </button>
                        <ul class="dropdown-menu" aria-labelledby="languageDropdown">
                            <li><a class="dropdown-item active" href="#">Bahasa Indonesia</a></li>
                            <li><a class="dropdown-item" href="#">English</a></li>
                        </ul>
                    </div>
                    <small class="text-muted">
                        <i class="fas fa-info-circle me-1"></i>
                        Perubahan bahasa akan diterapkan pada seluruh halaman website
                    </small>
                </div>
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
    document.addEventListener('DOMContentLoaded', function() {
        // Fungsi untuk toggle dropdown
        function setupDropdownToggle(triggerId, contentId) {
            const trigger = document.getElementById(triggerId);
            const content = document.getElementById(contentId);

            trigger.addEventListener('click', function() {
                trigger.classList.toggle('collapsed');
                content.classList.toggle('collapsed');
            });
        }

        // Setup dropdown bahasa
        setupDropdownToggle('languageSection', 'languageContent');

        // Buka dropdown secara default
        document.querySelectorAll('.dropdown-content').forEach(content => {
            content.classList.remove('collapsed');
        });

        // Menangani pemilihan opsi dropdown
        document.querySelectorAll('.dropdown-item').forEach(item => {
            item.addEventListener('click', function(e) {
                e.preventDefault();

                // Hapus status aktif dari semua item dalam dropdown yang sama
                const dropdownMenu = this.closest('.dropdown-menu');
                dropdownMenu.querySelectorAll('.dropdown-item').forEach(i => {
                    i.classList.remove('active');
                });

                // Set status aktif pada item yang dipilih
                this.classList.add('active');

                // Perbarui teks tombol dropdown
                const dropdownToggle = dropdownMenu.previousElementSibling;
                dropdownToggle.textContent = this.textContent;

                // Tampilkan pesan konfirmasi
                showNotification('Bahasa berhasil diubah ke ' + this.textContent);
            });
        });

        // Fungsi untuk menampilkan Notifikasi
        function showNotification(message) {
            // Buat elemen Notifikasi
            const notification = document.createElement('div');
            notification.className = 'alert alert-success alert-dismissible fade show position-fixed';
            notification.style.cssText = 'top: 80px; right: 20px; z-index: 1050; min-width: 300px;';
            notification.innerHTML = `
                <i class="fas fa-check-circle me-2"></i>
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            `;

            // Tambahkan ke body
            document.body.appendChild(notification);

            // Hapus setelah 3 detik
            setTimeout(() => {
                if (notification && notification.parentNode) {
                    notification.remove();
                }
            }, 3000);
        }
    });
</script>
</body>
</html>
