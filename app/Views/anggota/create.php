<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<style>
    :root {
        --navy: #0f172a;
        --navy-soft: #1e293b;
        --gold: #f59e0b;
        --gold-soft: #fbbf24;
        --slate: #64748b;
        --bg: #f1f5f9;
    }

    /* Card Wrapper */
    .form-card {
        background: #ffffff;
        border-radius: 20px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.08);
        overflow: hidden;
        max-width: 800px;
        margin: 0 auto;
    }

    /* Card Header */
    .form-card-header {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        padding: 2rem 2.5rem;
        color: #ffffff;
        position: relative;
        overflow: hidden;
    }

    .form-card-header::before {
        content: "";
        position: absolute;
        top: -50%; right: -10%;
        width: 250px; height: 250px;
        background: radial-gradient(circle, rgba(245, 158, 11, 0.25), transparent 70%);
        border-radius: 50%;
    }

    .form-card-header h3 {
        font-weight: 800;
        margin: 0;
        letter-spacing: -0.5px;
        position: relative;
        z-index: 2;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .form-card-header p {
        color: #cbd5e1;
        margin: 0.5rem 0 0 0;
        font-size: 0.9rem;
        position: relative;
        z-index: 2;
    }

    /* Card Body */
    .form-card-body {
        padding: 2.5rem;
    }

    /* Form Controls */
    .form-label {
        font-weight: 600;
        font-size: 0.85rem;
        color: var(--navy);
        margin-bottom: 0.5rem;
    }

    .input-group-custom {
        position: relative;
        margin-bottom: 1.5rem;
    }

    .input-group-custom i {
        position: absolute;
        left: 1rem; top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        font-size: 1rem;
        transition: color 0.25s ease;
        z-index: 2;
    }

    .input-group-custom .form-control,
    .input-group-custom .form-select {
        padding: 0.75rem 1rem 0.75rem 2.75rem;
        border-radius: 12px;
        border: 1.5px solid #e2e8f0;
        background: #f8fafc;
        font-size: 0.95rem;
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
    .input-group-custom .form-select:focus ~ i {
        color: var(--gold);
    }

    .input-group-custom .form-control::placeholder {
        color: #94a3b8;
    }

    /* Custom Select Arrow */
    .input-group-custom .form-select {
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3E%3Cpath fill='none' stroke='%2364748b' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M2 5l6 6 6-6'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 1rem center;
        background-size: 16px 12px;
        cursor: pointer;
    }

    /* Buttons */
    .btn-action {
        font-weight: 700;
        border-radius: 12px;
        padding: 0.75rem 2rem;
        font-size: 0.95rem;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        transition: all 0.3s ease;
        text-decoration: none;
    }

    .btn-save {
        background: linear-gradient(90deg, var(--gold), var(--gold-soft));
        color: var(--navy);
        border: none;
        box-shadow: 0 4px 12px rgba(245, 158, 11, 0.3);
    }

    .btn-save:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(245, 158, 11, 0.45);
        color: var(--navy);
    }

    .btn-cancel {
        background: #ffffff;
        color: var(--slate);
        border: 1.5px solid #e2e8f0;
    }

    .btn-cancel:hover {
        background: #f8fafc;
        color: var(--navy);
        border-color: #cbd5e1;
    }

    @media (max-width: 767.98px) {
        .form-card-header { padding: 1.5rem; }
        .form-card-body { padding: 1.5rem; }
        .btn-action { width: 100%; justify-content: center; margin-bottom: 0.5rem; }
    }
</style>

<div class="container-fluid py-4">
    <div class="form-card">
        
        <!-- Header Form -->
        <div class="form-card-header">
            <h3><i class="fas fa-user-plus" style="color: var(--gold);"></i> Form Pendaftaran Anggota</h3>
            <p>Lengkapi data di bawah ini untuk mendaftarkan mahasiswa ke dalam Unit Kegiatan Mahasiswa.</p>
        </div>

        <!-- Body Form -->
        <div class="form-card-body">
            <form action="<?= base_url('anggota/store') ?>" method="post">
                <?= csrf_field() ?>

                <!-- Pilih UKM -->
                <div class="mb-3">
                    <label for="id_ukm" class="form-label">Pilih UKM <span class="text-danger">*</span></label>
                    <div class="input-group-custom">
                        <select class="form-select" name="id_ukm" id="id_ukm" required>
                            <option value="" disabled selected>-- Pilih Unit Kegiatan Mahasiswa --</option>
                            <?php foreach ($ukm as $u): ?>
                                <option value="<?= $u['id_ukm'] ?>"><?= $u['nama_ukm'] ?></option>
                            <?php endforeach; ?>
                        </select>
                        <i class="fas fa-building"></i>
                    </div>
                </div>

                <!-- NIM Mahasiswa -->
                <div class="mb-3">
                    <label for="nim" class="form-label">NIM Mahasiswa <span class="text-danger">*</span></label>
                    <div class="input-group-custom">
                        <input type="text" class="form-control" name="nim" id="nim" placeholder="Masukkan Nomor Induk Mahasiswa" required>
                        <i class="fas fa-id-card"></i>
                    </div>
                </div>

                <!-- Tanggal Gabung -->
                <div class="mb-3">
                    <label for="tanggal_gabung" class="form-label">Tanggal Gabung <span class="text-danger">*</span></label>
                    <div class="input-group-custom">
                        <input type="date" class="form-control" name="tanggal_gabung" id="tanggal_gabung" 
                               value="<?= date('Y-m-d') ?>" required>
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                </div>

                <!-- Status -->
                <div class="mb-4">
                    <label for="status" class="form-label">Status Keanggotaan</label>
                    <div class="input-group-custom">
                        <select class="form-select" name="status" id="status">
                            <option value="Aktif">Aktif</option>
                            <option value="Tidak Aktif">Tidak Aktif</option>
                        </select>
                        <i class="fas fa-toggle-on"></i>
                    </div>
                </div>

                <!-- Tombol Aksi -->
                <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top" style="border-color: #e2e8f0 !important;">
                    <a href="<?= base_url('/anggota') ?>" class="btn-action btn-cancel">
                        <i class="fas fa-times"></i> Batal
                    </a>
                    <button type="submit" class="btn-action btn-save">
                        <i class="fas fa-save"></i> Simpan Data
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>