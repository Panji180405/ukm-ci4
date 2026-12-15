<!-- register.php -->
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
        max-width: 1000px; /* Sedikit lebih lebar untuk form register */
        background: #ffffff;
        border-radius: 24px;
        overflow: hidden;
        box-shadow: 0 25px 60px rgba(15, 23, 42, 0.15);
        display: grid;
        grid-template-columns: 1fr 1.2fr; /* Form sedikit lebih lebar */
        border: 1px solid #e2e8f0;
    }

    /* ============ LEFT PANEL (BRAND) ============ */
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

    .logo-container-login {
        width: 75px;
        height: 85px;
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

    .dnbs-img { width: 100%; height: 100%; object-fit: contain; }

    .brand-logo h4 {
        margin: 0; font-weight: 800; font-size: 1.25rem;
        letter-spacing: -0.3px; color: #fff;
    }
    .brand-logo small {
        display: block; color: #94a3b8; font-size: 0.7rem;
        letter-spacing: 0.5px; text-transform: uppercase;
        font-weight: 600; margin-top: 4px; max-width: 180px; line-height: 1.3;
    }

    .brand-title {
        font-size: 1.9rem; font-weight: 800; line-height: 1.25;
        letter-spacing: -0.5px; margin-bottom: 1rem;
    }
    .brand-title .highlight {
        background: linear-gradient(90deg, var(--gold), var(--gold-soft));
        -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;
    }

    .brand-desc {
        color: #cbd5e1; font-size: 0.95rem; line-height: 1.7; margin-bottom: 2rem;
    }

    .brand-features {
        list-style: none; padding: 0; margin: 0;
        display: flex; flex-direction: column; gap: 0.85rem;
    }
    .brand-features li {
        display: flex; align-items: center; gap: 0.75rem; font-size: 0.9rem; color: #e2e8f0;
    }
    .brand-features i { color: var(--gold-soft); font-size: 0.95rem; }

    .brand-footer {
        position: relative; z-index: 2; font-size: 0.8rem; color: #94a3b8; margin-top: 2rem;
    }

    /* ============ RIGHT PANEL (FORM) ============ */
    .login-form-panel {
        padding: 3rem 2.5rem;
        display: flex;
        flex-direction: column;
        justify-content: center;
        background: #ffffff;
    }

    .login-form-panel h3 {
        font-weight: 800; color: var(--navy); letter-spacing: -0.5px; margin-bottom: 0.35rem;
    }
    .login-form-panel .subtitle {
        color: var(--slate); font-size: 0.9rem; margin-bottom: 2rem;
    }

    .form-label {
        font-weight: 600; font-size: 0.85rem; color: var(--navy); margin-bottom: 0.4rem;
    }

    .input-group-custom {
        position: relative; margin-bottom: 1rem;
    }
    .input-group-custom i {
        position: absolute; left: 1rem; top: 50%; transform: translateY(-50%);
        color: #94a3b8; font-size: 0.95rem; transition: color 0.25s ease; z-index: 2;
    }
    .input-group-custom .form-control,
    .input-group-custom .form-select {
        padding: 0.75rem 1rem 0.75rem 2.75rem;
        border-radius: 12px;
        border: 1.5px solid #e2e8f0;
        background: #f8fafc;
        font-size: 0.9rem;
        color: var(--navy);
        transition: all 0.25s ease;
    }
    .input-group-custom .form-control:focus,
    .input-group-custom .form-select:focus {
        border-color: var(--gold);
        background: #ffffff;
        box-shadow: 0 0 0 4px rgba(245, 158, 11, 0.15);
        outline: none;
    }
    .input-group-custom .form-control:focus ~ i,
    .input-group-custom .form-select:focus ~ i { color: var(--gold); }
    .input-group-custom .form-control::placeholder { color: #94a3b8; }

    /* Styling Select Dropdown */
    .input-group-custom .form-select {
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3E%3Cpath fill='none' stroke='%2364748b' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M2 5l6 6 6-6'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 1rem center;
        background-size: 16px 12px;
        cursor: pointer;
    }

    .btn-register {
        background: linear-gradient(90deg, #0f172a, #1e293b);
        color: #fff; font-weight: 700; border: none;
        padding: 0.8rem 1.5rem; border-radius: 12px; width: 100%;
        font-size: 0.95rem; transition: all 0.3s ease;
        display: flex; align-items: center; justify-content: center; gap: 0.5rem;
        position: relative; overflow: hidden; margin-top: 1rem;
    }
    .btn-register::before {
        content: ""; position: absolute; top: 0; left: -100%;
        width: 100%; height: 100%;
        background: linear-gradient(90deg, var(--gold), var(--gold-soft));
        transition: left 0.4s ease; z-index: 0;
    }
    .btn-register:hover::before { left: 0; }
    .btn-register span, .btn-register i { position: relative; z-index: 1; }
    .btn-register:hover {
        color: var(--navy); transform: translateY(-2px);
        box-shadow: 0 12px 28px rgba(245, 158, 11, 0.35);
    }

    .login-link {
        text-align: center; margin-top: 1.5rem; font-size: 0.9rem; color: var(--slate);
    }
    .login-link a {
        color: var(--navy); font-weight: 700; text-decoration: none; transition: color 0.25s ease;
    }
    .login-link a:hover { color: var(--gold); }

    /* ============ RESPONSIVE ============ */
    @media (max-width: 991.98px) {
        .login-card { grid-template-columns: 1fr; max-width: 600px; }
        .login-brand { padding: 2rem 1.5rem; text-align: center; }
        .brand-logo { justify-content: center; margin-bottom: 1.5rem; flex-direction: column; gap: 0.5rem; }
        .brand-title { font-size: 1.5rem; margin-top: 1rem; }
        .brand-desc, .brand-features, .brand-footer { display: none; }
        .login-form-panel { padding: 2.5rem 1.5rem; }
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
                    <div class="logo-container-login">
                        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTqMByKaxMpgHU-9UQ7EV7tkPM5NGOWoxhIy9Gq7hv2xg&s=10" alt="Logo DNBS" class="dnbs-img">
                    </div>
                    <div>
                        <h4>UKM DNBS</h4>
                        <small>Dharma Negara Business & Informatics School</small>
                    </div>
                </div>

                <h2 class="brand-title">
                    Bergabung <br>Bersama <span class="highlight">Sistem UKM</span>
                </h2>
                <p class="brand-desc">
                    Daftarkan diri Anda untuk menjadi bagian dari Unit Kegiatan Mahasiswa dan mulai kembangkan potensi Anda.
                </p>

                <ul class="brand-features">
                    <li><i class="fas fa-circle-check"></i> Akses ke semua UKM</li>
                    <li><i class="fas fa-circle-check"></i> Kelola profil mahasiswa</li>
                    <li><i class="fas fa-circle-check"></i> Ikuti berbagai kegiatan</li>
                </ul>
            </div>

            <div class="brand-footer">
                © <?= date('Y') ?> UKM DNBS. All rights reserved.
            </div>
        </div>

        <!-- RIGHT: FORM PANEL -->
        <div class="login-form-panel">
            <h3>Daftar Akun</h3>
            <p class="subtitle">Lengkapi data diri Anda dengan benar.</p>

            <form action="<?= base_url('/register') ?>" method="post">
                <?= csrf_field() ?>

                <!-- Nama -->
                <div class="mb-3">
                    <label class="form-label">Nama Lengkap</label>
                    <div class="input-group-custom">
                        <input type="text" name="nama" class="form-control" placeholder="Masukkan nama lengkap" required>
                        <i class="fas fa-user"></i>
                    </div>
                </div>

                <!-- Email -->
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <div class="input-group-custom">
                        <input type="email" name="email" class="form-control" placeholder="nama@email.com" required>
                        <i class="fas fa-envelope"></i>
                    </div>
                </div>

                <!-- Telepon -->
                <div class="mb-3">
                    <label class="form-label">Nomor Telepon</label>
                    <div class="input-group-custom">
                        <input type="text" name="telepon" class="form-control" placeholder="08xxxxxxxxxx" required>
                        <i class="fas fa-phone"></i>
                    </div>
                </div>

                <!-- Password -->
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <div class="input-group-custom">
                        <input type="password" name="password" class="form-control" placeholder="Buat password yang aman" required>
                        <i class="fas fa-lock"></i>
                    </div>
                </div>

                <!-- Role Select -->
                <div class="mb-3">
                    <label class="form-label">Pilih Role</label>
                    <div class="input-group-custom">
                        <select name="role" id="roleSelect" class="form-select" required>
                            <option value="" disabled selected>-- Pilih Role --</option>
                            <option value="user">User / Mahasiswa</option>
                            <option value="admin">Admin / Pengurus</option>
                        </select>
                        <i class="fas fa-user-shield"></i>
                    </div>
                </div>

                <!-- Admin Code (Hidden by default) -->
                <div id="admin-code" class="mb-3" style="display: none;">
                    <label class="form-label" style="color: #b91c1c;">Kode Rahasia Admin</label>
                    <div class="input-group-custom">
                        <input type="password" name="admin_code" class="form-control" placeholder="Masukkan kode rahasia">
                        <i class="fas fa-key" style="color: #b91c1c;"></i>
                    </div>
                </div>

                <button type="submit" class="btn-register">
                    <span>Daftar Sekarang</span>
                    <i class="fas fa-arrow-right"></i>
                </button>
            </form>

            <p class="login-link">
                Sudah punya akun?
                <a href="<?= base_url('/login') ?>">Login di sini</a>
            </p>
        </div>

    </div>
</div>

<script>
    document.getElementById('roleSelect').addEventListener('change', function () {
        var adminCodeField = document.getElementById('admin-code');
        var adminCodeInput = adminCodeField.querySelector('input');
        
        if (this.value === 'admin') {
            adminCodeField.style.display = 'block';
            adminCodeInput.setAttribute('required', 'required'); // Wajib diisi jika admin
        } else {
            adminCodeField.style.display = 'none';
            adminCodeInput.removeAttribute('required');
            adminCodeInput.value = ''; // Kosongkan jika batal pilih admin
        }
    });
</script>

<?= $this->endSection() ?>