<!-- login.php -->
<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

<style>
    :root {
        --navy: #0f172a;
        --navy-soft: #1e293b;
        --navy-light: #334155;
        --gold: #f59e0b;
        --gold-soft: #fbbf24;
        --slate: #64748b;
        --bg: #f1f5f9;
    }

    * { font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif; }
    body { background: var(--bg); min-height: 100vh; }

    .login-wrapper {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 2rem 1rem;
        background:
            radial-gradient(circle at 15% 20%, rgba(245, 158, 11, 0.08), transparent 40%),
            radial-gradient(circle at 85% 80%, rgba(15, 23, 42, 0.08), transparent 45%),
            var(--bg);
    }

    .login-card {
        width: 100%;
        max-width: 960px;
        background: #ffffff;
        border-radius: 24px;
        overflow: hidden;
        box-shadow: 0 25px 60px rgba(15, 23, 42, 0.15);
        display: grid;
        grid-template-columns: 1fr 1fr;
        border: 1px solid #e2e8f0;
    }

    /* ============ LEFT PANEL ============ */
    .login-brand {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 55%, #334155 100%);
        padding: 3rem 2.5rem;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        position: relative;
        overflow: hidden;
        color: #fff;
    }

    .login-brand::before {
        content: "";
        position: absolute;
        top: -20%; right: -25%;
        width: 340px; height: 340px;
        background: radial-gradient(circle, rgba(245, 158, 11, 0.35), transparent 70%);
        border-radius: 50%;
    }
    .login-brand::after {
        content: "";
        position: absolute;
        bottom: -30%; left: -20%;
        width: 280px; height: 280px;
        background: radial-gradient(circle, rgba(251, 191, 36, 0.18), transparent 70%);
        border-radius: 50%;
    }

    .brand-content { position: relative; z-index: 2; }

    .brand-logo {
        display: flex;
        align-items: center;
        gap: 1rem;
        margin-bottom: 2.5rem;
    }

    /* ⭐ Container Logo DNBS */
    .logo-container-login {
        width: 75px;
        height: 85px; /* Dibuat agak memanjang karena logonya vertikal */
        background: #ffffff;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 5px;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.25);
        flex-shrink: 0;
        transition: all 0.3s ease;
    }

    .brand-logo:hover .logo-container-login {
        transform: scale(1.05) rotate(-3deg);
        box-shadow: 0 12px 30px rgba(245, 158, 11, 0.4);
    }

    .dnbs-img {
        width: 100%;
        height: 100%;
        object-fit: contain;
    }

    .brand-logo h4 {
        margin: 0;
        font-weight: 800;
        font-size: 1.25rem;
        letter-spacing: -0.3px;
        color: #fff;
    }
    .brand-logo small {
        display: block;
        color: #94a3b8;
        font-size: 0.7rem;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        font-weight: 600;
        margin-top: 4px;
        max-width: 180px;
        line-height: 1.3;
    }

    .brand-title {
        font-size: 1.9rem;
        font-weight: 800;
        line-height: 1.25;
        letter-spacing: -0.5px;
        margin-bottom: 1rem;
    }
    .brand-title .highlight {
        background: linear-gradient(90deg, var(--gold), var(--gold-soft));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .brand-desc {
        color: #cbd5e1;
        font-size: 0.95rem;
        line-height: 1.7;
        margin-bottom: 2rem;
    }

    .brand-features {
        list-style: none;
        padding: 0; margin: 0;
        display: flex;
        flex-direction: column;
        gap: 0.85rem;
    }
    .brand-features li {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        font-size: 0.9rem;
        color: #e2e8f0;
    }
    .brand-features i { color: var(--gold-soft); font-size: 0.95rem; }

    .brand-footer {
        position: relative;
        z-index: 2;
        font-size: 0.8rem;
        color: #94a3b8;
        margin-top: 2rem;
    }

    /* ============ RIGHT PANEL (FORM) ============ */
    .login-form-panel {
        padding: 3rem 2.5rem;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .login-form-panel h3 {
        font-weight: 800;
        color: var(--navy);
        letter-spacing: -0.5px;
        margin-bottom: 0.35rem;
    }
    .login-form-panel .subtitle {
        color: var(--slate);
        font-size: 0.9rem;
        margin-bottom: 2rem;
    }

    .form-label {
        font-weight: 600;
        font-size: 0.85rem;
        color: var(--navy);
        margin-bottom: 0.4rem;
    }

    .input-group-custom {
        position: relative;
        margin-bottom: 1.15rem;
    }
    .input-group-custom i {
        position: absolute;
        left: 1rem; top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        font-size: 0.95rem;
        transition: color 0.25s ease;
        z-index: 2;
    }
    .input-group-custom .form-control {
        padding: 0.75rem 1rem 0.75rem 2.75rem;
        border-radius: 12px;
        border: 1.5px solid #e2e8f0;
        background: #f8fafc;
        font-size: 0.9rem;
        color: var(--navy);
        transition: all 0.25s ease;
    }
    .input-group-custom .form-control:focus {
        border-color: var(--gold);
        background: #ffffff;
        box-shadow: 0 0 0 4px rgba(245, 158, 11, 0.15);
        outline: none;
    }
    .input-group-custom .form-control:focus ~ i { color: var(--gold); }
    .input-group-custom .form-control::placeholder { color: #94a3b8; }

    .btn-login {
        background: linear-gradient(90deg, #0f172a, #1e293b);
        color: #fff;
        font-weight: 700;
        border: none;
        padding: 0.8rem 1.5rem;
        border-radius: 12px;
        width: 100%;
        font-size: 0.95rem;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        position: relative;
        overflow: hidden;
    }
    .btn-login::before {
        content: "";
        position: absolute;
        top: 0; left: -100%;
        width: 100%; height: 100%;
        background: linear-gradient(90deg, var(--gold), var(--gold-soft));
        transition: left 0.4s ease;
        z-index: 0;
    }
    .btn-login:hover::before { left: 0; }
    .btn-login span, .btn-login i { position: relative; z-index: 1; }
    .btn-login:hover {
        color: var(--navy);
        transform: translateY(-2px);
        box-shadow: 0 12px 28px rgba(245, 158, 11, 0.35);
    }

    .alert-custom {
        background: #fef2f2;
        border: 1.5px solid #fecaca;
        color: #b91c1c;
        border-radius: 12px;
        padding: 0.75rem 1rem;
        font-size: 0.85rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin-bottom: 1.25rem;
    }

    .register-link {
        text-align: center;
        margin-top: 1.5rem;
        font-size: 0.9rem;
        color: var(--slate);
    }
    .register-link a {
        color: var(--navy);
        font-weight: 700;
        text-decoration: none;
        transition: color 0.25s ease;
    }
    .register-link a:hover { color: var(--gold); }

    /* ============ RESPONSIVE ============ */
    @media (max-width: 767.98px) {
        .login-card { grid-template-columns: 1fr; }
        .login-brand { padding: 2rem 1.5rem; text-align: center; }
        .brand-logo { justify-content: center; margin-bottom: 1.5rem; flex-direction: column; gap: 0.5rem; }
        .brand-title { font-size: 1.5rem; margin-top: 1rem; }
        .brand-desc, .brand-features, .brand-footer { display: none; }
        .login-form-panel { padding: 2rem 1.5rem; }
        .logo-container-login { width: 85px; height: 95px; }
        .brand-logo small { max-width: 100%; }
    }
</style>

<div class="login-wrapper">
    <div class="login-card">

        <!-- LEFT: BRAND PANEL -->
        <div class="login-brand">
            <div class="brand-content">
                <div class="brand-logo">
                    <!-- ⭐ LOGO DNBS (Menggunakan Link) -->
                    <div class="logo-container-login">
                        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTqMByKaxMpgHU-9UQ7EV7tkPM5NGOWoxhIy9Gq7hv2xg&s=10" alt="Logo DNBS" class="dnbs-img">
                    </div>
                    <div>
                        <h4>UKM DNBS</h4>
                        <small>Dharma Negara Business & Informatics School</small>
                    </div>
                </div>

                <h2 class="brand-title">
                    Selamat Datang <br>Kembali di <span class="highlight">Sistem UKM</span>
                </h2>
                <p class="brand-desc">
                    Masuk untuk mengelola kegiatan, memantau anggota, dan menjelajahi seluruh Unit Kegiatan Mahasiswa.
                </p>

                <ul class="brand-features">
                    <li><i class="fas fa-circle-check"></i> Kelola UKM dengan mudah</li>
                    <li><i class="fas fa-circle-check"></i> Pantau jadwal & kegiatan</li>
                    <li><i class="fas fa-circle-check"></i> Data anggota terintegrasi</li>
                </ul>
            </div>

            <div class="brand-footer">
                © <?= date('Y') ?> UKM DNBS. All rights reserved.
            </div>
        </div>

        <!-- RIGHT: FORM PANEL -->
        <div class="login-form-panel">
            <h3>Login</h3>
            <p class="subtitle">Silakan masukkan kredensial akun Anda untuk melanjutkan.</p>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert-custom">
                    <i class="fas fa-circle-exclamation"></i>
                    <?= session()->getFlashdata('error') ?>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('/dashboard') ?>" method="post">
                <?= csrf_field() ?>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <div class="input-group-custom">
                        <input type="email" name="email" class="form-control" placeholder="nama@email.com" required>
                        <i class="fas fa-envelope"></i>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <div class="input-group-custom">
                        <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
                        <i class="fas fa-lock"></i>
                    </div>
                </div>

                <button type="submit" class="btn-login mt-2">
                    <span>Masuk Sekarang</span>
                    <i class="fas fa-arrow-right"></i>
                </button>
            </form>

            <p class="register-link">
                Belum punya akun?
                <a href="<?= base_url('/register') ?>">Daftar di sini</a>
            </p>
        </div>

    </div>
</div>

<?= $this->endSection() ?>