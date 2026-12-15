<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<style>
    :root {
        --navy: #0f172a;
        --navy-soft: #1e293b;
        --gold: #f59e0b;
        --gold-soft: #fbbf24;
        --slate: #64748b;
    }

    .hero-section {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #334155 100%);
        border-radius: 24px;
        padding: 4rem 2rem;
        position: relative;
        overflow: hidden;
        box-shadow: 0 20px 50px rgba(15, 23, 42, 0.25);
    }

    .hero-section::before {
        content: "";
        position: absolute;
        top: -50%;
        right: -10%;
        width: 500px;
        height: 500px;
        background: radial-gradient(circle, rgba(245, 158, 11, 0.25), transparent 70%);
        border-radius: 50%;
    }

    .hero-section::after {
        content: "";
        position: absolute;
        bottom: -60%;
        left: -10%;
        width: 400px;
        height: 400px;
        background: radial-gradient(circle, rgba(251, 191, 36, 0.15), transparent 70%);
        border-radius: 50%;
    }

    .hero-content {
        position: relative;
        z-index: 2;
    }

    .hero-title {
        font-size: 2.5rem;
        font-weight: 800;
        letter-spacing: -0.5px;
        color: #ffffff;
        line-height: 1.2;
    }

    .hero-title .highlight {
        background: linear-gradient(90deg, var(--gold), var(--gold-soft));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .hero-subtitle {
        color: #cbd5e1;
        font-size: 1.1rem;
        max-width: 600px;
        margin: 1rem auto 0;
    }

    .btn-gold {
        background: linear-gradient(90deg, var(--gold), var(--gold-soft));
        color: #0f172a;
        font-weight: 700;
        border: none;
        padding: 0.75rem 2rem;
        border-radius: 50px;
        transition: all 0.3s ease;
        box-shadow: 0 8px 20px rgba(245, 158, 11, 0.35);
    }

    .btn-gold:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 28px rgba(245, 158, 11, 0.5);
        color: #0f172a;
    }

    .btn-outline-light-custom {
        border: 2px solid rgba(255, 255, 255, 0.35);
        color: #ffffff;
        font-weight: 600;
        padding: 0.75rem 2rem;
        border-radius: 50px;
        transition: all 0.3s ease;
    }

    .btn-outline-light-custom:hover {
        background: rgba(255, 255, 255, 0.1);
        border-color: #fff;
        color: #fff;
        transform: translateY(-3px);
    }

    .stat-card {
        background: #ffffff;
        border-radius: 20px;
        padding: 2rem 1rem;
        border: 1px solid #e2e8f0;
        transition: all 0.3s ease;
        height: 100%;
    }

    .stat-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 40px rgba(15, 23, 42, 0.12);
        border-color: var(--gold);
    }

    .stat-icon {
        width: 70px;
        height: 70px;
        margin: 0 auto 1rem;
        border-radius: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.75rem;
        color: #ffffff;
    }

    .stat-icon.navy { background: linear-gradient(135deg, #1e293b, #0f172a); }
    .stat-icon.gold { background: linear-gradient(135deg, var(--gold), #d97706); }
    .stat-icon.teal { background: linear-gradient(135deg, #0d9488, #0f766e); }

    .stat-number {
        font-size: 2rem;
        font-weight: 800;
        color: var(--navy);
        margin-bottom: 0.25rem;
    }

    .stat-label {
        color: var(--slate);
        font-weight: 500;
        font-size: 0.95rem;
    }

    .feature-card {
        background: #ffffff;
        border-radius: 20px;
        padding: 2rem;
        border: 1px solid #e2e8f0;
        height: 100%;
        transition: all 0.3s ease;
    }

    .feature-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 20px 40px rgba(15, 23, 42, 0.10);
    }

    .feature-icon {
        width: 60px;
        height: 60px;
        border-radius: 16px;
        background: linear-gradient(135deg, #fef3c7, #fde68a);
        color: #b45309;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        margin-bottom: 1.25rem;
    }

    .feature-title {
        font-weight: 700;
        color: var(--navy);
        margin-bottom: 0.5rem;
    }

    .feature-text {
        color: var(--slate);
        font-size: 0.95rem;
        line-height: 1.6;
    }

    .section-title {
        font-weight: 800;
        color: var(--navy);
        letter-spacing: -0.5px;
    }

    .section-subtitle {
        color: var(--slate);
    }
</style>

<div class="container py-5">

    <!-- HERO -->
    <div class="hero-section text-center">
        <div class="hero-content">
            <span class="badge px-3 py-2 mb-3" style="background: rgba(245, 158, 11, 0.15); color: var(--gold-soft); font-weight: 600; letter-spacing: 1px;">
                <i class="fas fa-star me-1"></i> SISTEM INFORMASI UKM
            </span>
            <h1 class="hero-title">
                Selamat Datang di <br>
                <span class="highlight">Sistem UKM Kampus</span>
            </h1>
            <p class="hero-subtitle">
                Jelajahi berbagai Unit Kegiatan Mahasiswa dan tingkatkan pengalaman
                organisasimu bersama kami.
            </p>
            <div class="d-flex justify-content-center gap-3 mt-4 flex-wrap">
                <a href="#" class="btn btn-gold">
                    <i class="fas fa-compass me-2"></i> Jelajahi UKM
                </a>
                <a href="#" class="btn btn-outline-light-custom">
                    <i class="fas fa-info-circle me-2"></i> Pelajari Lebih Lanjut
                </a>
            </div>
        </div>
    </div>

    <!-- STATS -->
    <div class="row g-4 mt-4">
        <div class="col-md-4">
            <div class="stat-card text-center">
                <div class="stat-icon navy">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-number">25+</div>
                <div class="stat-label">Unit Kegiatan Mahasiswa</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card text-center">
                <div class="stat-icon gold">
                    <i class="fas fa-user-graduate"></i>
                </div>
                <div class="stat-number">1.200+</div>
                <div class="stat-label">Mahasiswa Aktif</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card text-center">
                <div class="stat-icon teal">
                    <i class="fas fa-calendar-check"></i>
                </div>
                <div class="stat-number">150+</div>
                <div class="stat-label">Kegiatan Terlaksana</div>
            </div>
        </div>
    </div>

    <!-- FEATURES -->
    <div class="text-center mt-5 pt-4 mb-4">
        <h2 class="section-title">Fitur Unggulan</h2>
        <p class="section-subtitle">Nikmati kemudahan dalam mengelola dan mengikuti kegiatan UKM</p>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-search"></i>
                </div>
                <h5 class="feature-title">Cari UKM Mudah</h5>
                <p class="feature-text">
                    Temukan UKM sesuai minat dan bakatmu dengan fitur pencarian yang cepat dan akurat.
                </p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-clipboard-list"></i>
                </div>
                <h5 class="feature-title">Pendaftaran Online</h5>
                <p class="feature-text">
                    Daftar menjadi anggota UKM favoritmu langsung dari mana saja, kapan saja.
                </p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <h5 class="feature-title">Pantau Kegiatan</h5>
                <p class="feature-text">
                    Ikuti perkembangan dan jadwal kegiatan UKM dengan informasi yang selalu terbaru.
                </p>
            </div>
        </div>
    </div>

</div>

<?= $this->endSection() ?>