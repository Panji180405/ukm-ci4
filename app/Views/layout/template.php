<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($title) ? $title : 'UKM DNBS' ?></title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- FontAwesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    <style>
        :root {
            --navy: #0f172a;
            --navy-soft: #1e293b;
            --gold: #f59e0b;
            --gold-soft: #fbbf24;
            --slate: #64748b;
            --bg: #f8fafc;
        }

        * {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        }

        body {
            background-color: var(--bg);
            color: var(--navy);
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* ============ NAVBAR ============ */
        .navbar-custom {
            background: linear-gradient(90deg, var(--navy) 0%, var(--navy-soft) 100%);
            padding: 0.8rem 0;
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.15);
            transition: all 0.3s ease;
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            color: #ffffff !important;
            font-weight: 800;
            font-size: 1.2rem;
            letter-spacing: -0.3px;
        }

        .navbar-logo-container {
            width: 40px;
            height: 48px;
            background: #ffffff;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 3px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
            flex-shrink: 0;
        }

        .navbar-logo-container img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .navbar-custom .nav-link {
            color: #cbd5e1 !important;
            font-weight: 600;
            font-size: 0.95rem;
            padding: 0.5rem 1rem !important;
            position: relative;
            transition: color 0.3s ease;
        }

        .navbar-custom .nav-link:hover,
        .navbar-custom .nav-link.active {
            color: var(--gold-soft) !important;
        }

        /* Garis bawah animasi pada link */
        .navbar-custom .nav-link::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: 0;
            left: 50%;
            background: var(--gold);
            transition: all 0.3s ease;
            transform: translateX(-50%);
        }

        .navbar-custom .nav-link:hover::after,
        .navbar-custom .nav-link.active::after {
            width: 60%;
        }

        .btn-nav-login {
            background: linear-gradient(90deg, var(--gold), var(--gold-soft));
            color: var(--navy) !important;
            font-weight: 700;
            border-radius: 50px;
            padding: 0.5rem 1.5rem !important;
            margin-left: 0.5rem;
            box-shadow: 0 4px 12px rgba(245, 158, 11, 0.3);
            transition: all 0.3s ease;
        }

        .btn-nav-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(245, 158, 11, 0.5);
        }

        .btn-nav-login::after {
            display: none;
        }

        /* Toggle Button Mobile */
        .navbar-toggler {
            border: none;
            color: #ffffff;
            font-size: 1.5rem;
            padding: 0.25rem 0.5rem;
        }
        .navbar-toggler:focus {
            box-shadow: none;
            outline: none;
        }

        /* ============ MAIN CONTENT ============ */
        .main-content {
            flex: 1;
            padding-top: 2rem;
            padding-bottom: 3rem;
            position: relative;
        }

        /* ============ FOOTER ============ */
        .footer-custom {
            background: var(--navy);
            color: #94a3b8;
            padding: 3rem 0 1.5rem;
            border-top: 4px solid var(--gold);
        }

        .footer-brand {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .footer-brand img {
            width: 50px;
            height: 60px;
            object-fit: contain;
            background: #fff;
            padding: 4px;
            border-radius: 8px;
        }

        .footer-brand h5 {
            color: #ffffff;
            font-weight: 800;
            margin: 0;
        }

        .footer-brand p {
            font-size: 0.75rem;
            margin: 0;
            color: var(--slate);
        }

        .footer-desc {
            font-size: 0.9rem;
            line-height: 1.7;
            max-width: 350px;
        }

        .footer-title {
            color: #ffffff;
            font-weight: 700;
            font-size: 1rem;
            margin-bottom: 1.2rem;
            position: relative;
            padding-bottom: 0.5rem;
        }

        .footer-title::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: 0;
            width: 30px;
            height: 2px;
            background: var(--gold);
        }

        .footer-links {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .footer-links li {
            margin-bottom: 0.6rem;
        }

        .footer-links a {
            color: #cbd5e1;
            text-decoration: none;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }

        .footer-links a:hover {
            color: var(--gold-soft);
            padding-left: 5px;
        }

        .footer-social a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            background: rgba(255, 255, 255, 0.08);
            color: #ffffff;
            border-radius: 50%;
            margin-right: 0.5rem;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .footer-social a:hover {
            background: var(--gold);
            color: var(--navy);
            transform: translateY(-3px);
        }

        .footer-bottom {
            margin-top: 2.5rem;
            padding-top: 1.5rem;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            text-align: center;
            font-size: 0.85rem;
        }

        @media (max-width: 991.98px) {
            .navbar-custom .nav-link::after { display: none; }
            .btn-nav-login { display: inline-block; margin-top: 1rem; margin-left: 0; text-align: center; }
        }
    </style>
</head>
<body>

    <!-- ============ NAVBAR ============ -->
    <nav class="navbar navbar-expand-lg navbar-custom sticky-top">
        <div class="container">
            <a class="navbar-brand" href="<?= base_url('/') ?>">
                <div class="navbar-logo-container">
                    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTqMByKaxMpgHU-9UQ7EV7tkPM5NGOWoxhIy9Gq7hv2xg&s=10" alt="Logo DNBS">
                </div>
                <div>
                    UKM DNBS
                </div>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <i class="fas fa-bars"></i>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item">
                        <a class="nav-link <?= (current_url() == base_url('/')) ? 'active' : '' ?>" href="<?= base_url('/') ?>">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= (current_url() == base_url('/ukm')) ? 'active' : '' ?>" href="<?= base_url('/ukm') ?>">Daftar UKM</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= (current_url() == base_url('/register')) ? 'active' : '' ?>" href="<?= base_url('/register') ?>">Pendaftaran</a>
                    </li>
                    <li class="nav-item ms-lg-3">
                        <a class="nav-link btn-nav-login" href="<?= base_url('/login') ?>">
                            <i class="fas fa-sign-in-alt me-1"></i> Login
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- ============ MAIN CONTENT ============ -->
    <main class="main-content">
        <div class="container">
            <?= $this->renderSection('content') ?>
        </div>
    </main>

    <!-- ============ FOOTER ============ -->
    <footer class="footer-custom">
        <div class="container">
            <div class="row gy-4">
                <!-- Kolom 1: Brand -->
                <div class="col-lg-5 col-md-12">
                    <div class="footer-brand">
                        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTqMByKaxMpgHU-9UQ7EV7tkPM5NGOWoxhIy9Gq7hv2xg&s=10" alt="Logo DNBS">
                        <div>
                            <h5>UKM DNBS</h5>
                            <p>Dharma Negara Business & Informatics School</p>
                        </div>
                    </div>
                    <p class="footer-desc">
                        Sistem Informasi Unit Kegiatan Mahasiswa. Wadah untuk mengembangkan bakat, minat, dan pengalaman berorganisasi mahasiswa.
                    </p>
                    <div class="footer-social mt-3">
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                    </div>
                </div>

                <!-- Kolom 2: Navigasi -->
                <div class="col-lg-3 col-md-6">
                    <h6 class="footer-title">Navigasi</h6>
                    <ul class="footer-links">
                        <li><a href="<?= base_url('/') ?>">Beranda</a></li>
                        <li><a href="<?= base_url('/ukm') ?>">Daftar UKM</a></li>
                        <li><a href="<?= base_url('/register') ?>">Pendaftaran Anggota</a></li>
                        <li><a href="<?= base_url('/login') ?>">Login Sistem</a></li>
                    </ul>
                </div>

                <!-- Kolom 3: Kontak -->
                <div class="col-lg-4 col-md-6">
                    <h6 class="footer-title">Hubungi Kami</h6>
                    <ul class="footer-links">
                        <li class="d-flex mb-2">
                            <i class="fas fa-map-marker-alt mt-1 me-3" style="color: var(--gold);"></i>
                            <span>Kampus Dharma Negara, Jl. Pendidikan No. 123, Indonesia</span>
                        </li>
                        <li class="d-flex mb-2">
                            <i class="fas fa-envelope mt-1 me-3" style="color: var(--gold);"></i>
                            <span>info@ukmdnbs.ac.id</span>
                        </li>
                        <li class="d-flex mb-2">
                            <i class="fas fa-phone mt-1 me-3" style="color: var(--gold);"></i>
                            <span>+62 812 3456 7890</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="footer-bottom">
                <p class="mb-0">&copy; <?= date('Y') ?> UKM DNBS. Semua Hak Cipta Dilindungi.</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Menambahkan efek shadow pada navbar saat di-scroll
        window.addEventListener('scroll', function() {
            var navbar = document.querySelector('.navbar-custom');
            if (window.scrollY > 50) {
                navbar.style.boxShadow = '0 4px 30px rgba(15, 23, 42, 0.3)';
            } else {
                navbar.style.boxShadow = '0 4px 20px rgba(15, 23, 42, 0.15)';
            }
        });
    </script>
</body>
</html>