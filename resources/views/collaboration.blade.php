<!DOCTYPE html>
<html lang="id">
<head>
<link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Collaboration</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            margin: 0;
            font-family: "Poppins", sans-serif;
            background: #f9fafb;
            color: #333;
        }

        /* ==== VIDEO ==== */
        .video-section {
            position: relative;
            height: 65vh;
            overflow: hidden;
            background: #dce8dc; /* Fallback if video fails */
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .video-placeholder {
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #708b5d 0%, #dce8dc 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.2rem;
            font-weight: 500;
        }

        .video-section video {
            width: 100%;
            height: 100%;
            object-fit: cover;
            filter: brightness(0.8);
        }

        .video-section::after {
            content: "";
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 150px;
            background: linear-gradient(to bottom, rgba(0,0,0,0) 0%, #dce8dc 100%);
        }

        /* ==== LOGO SECTION ==== */
        .logo-section {
            padding: 100px 20px 80px;
            text-align: center;
            background: linear-gradient(
                to bottom,
                #dce8dc 0%,
                #c3d5c3 100%
            );
        }

        .logo-section h2 {
            font-size: 2.2rem;
            font-weight: 700;
            margin-bottom: 50px;
            color: #111;
            position: relative;
            display: inline-block;
            animation: fadeUp 1.2s ease-out forwards;
        }

        .logo-section h2::after {
            content: "";
            display: block;
            width: 60px;
            height: 4px;
            background: #4c6b42;
            margin: 10px auto 0;
            border-radius: 2px;
            animation: growLine 1s ease-out forwards;
        }

        .logo-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 60px;
            justify-content: center;
            align-items: center;
        }

        .logo-item {
            opacity: 0;
            transform: translateY(40px);
            animation: fadeUp 1s forwards;
        }

        .logo-item:nth-child(1) { animation-delay: 0.3s; }
        .logo-item:nth-child(2) { animation-delay: 0.6s; }
        .logo-item:nth-child(3) { animation-delay: 0.9s; }
        .logo-item:nth-child(4) { animation-delay: 1.2s; }

        .logo-item img {
            height: 80px;
            max-width: 160px;
            object-fit: contain;
            filter: grayscale(40%);
            transition: all .3s ease;
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .logo-item img:hover {
            transform: scale(1.12);
            filter: grayscale(0%);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }

        /* Logo placeholders */
        .logo-placeholder {
            height: 80px;
            width: 160px;
            background: white;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            color: #4c6b42;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            transition: all .3s ease;
        }

        .logo-placeholder:hover {
            transform: scale(1.12);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }

        /* ==== FOOTER SIMPLE ==== */
        .simple-footer {
            background: linear-gradient(to bottom, #c3d5c3 0%, #708b5d 100%);
            color: #fff;
            padding: 50px 20px 30px;
        }

        .simple-footer .footer-grid {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-around;
            gap: 30px;
            text-align: left;
            max-width: 1200px;
            margin: 0 auto;
        }

        .simple-footer .footer-col {
            flex: 1;
            min-width: 250px;
        }

        .simple-footer h4 {
            font-size: 1rem;
            font-weight: 600;
            margin-bottom: 12px;
            color: #fff;
        }

        .simple-footer p,
        .simple-footer a {
            font-size: 0.9rem;
            color: #f5f5f5;
            margin: 4px 0;
            display: block;
            text-decoration: none;
            line-height: 1.5;
        }

        .simple-footer a:hover {
            color: #fff;
        }

        .simple-footer iframe {
            width: 100%;
            max-width: 280px;
            height: 150px;
            border: 0;
            border-radius: 10px;
        }

        /* Animations */
        @keyframes fadeUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes growLine {
            from { width: 0; }
            to { width: 60px; }
        }

        /* Responsive */
        @media (max-width: 768px) {
            .video-section {
                height: 45vh;
            }

            .logo-section h2 {
                font-size: 1.6rem;
            }

            .logo-item img,
            .logo-placeholder {
                height: 60px;
                max-width: 120px;
            }

            .logo-grid {
                gap: 40px;
            }

            .simple-footer .footer-grid {
                flex-direction: column;
                text-align: center;
            }

            .simple-footer .footer-col {
                min-width: auto;
            }
        }
    </style>
</head>
<body>
    <!-- Video Section -->
    <div class="video-section">
        <div class="video-placeholder">
            🎥 Video Collaboration Background
        </div>
    </div>

    <!-- Logo Section -->
    <div class="logo-section">
        <h2>Collaboration</h2>
        <div class="logo-grid">
            <div class="logo-item">
                <div class="logo-placeholder">USK</div>
            </div>
            <div class="logo-item">
                <div class="logo-placeholder">ARC</div>
            </div>
            <div class="logo-item">
                <div class="logo-placeholder">U-GREEN</div>
            </div>
            <div class="logo-item">
                <div class="logo-placeholder">ILO</div>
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
