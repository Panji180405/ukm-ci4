<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="container mt-4">
    <h2>Tambah Kehadiran</h2>
    <form action="<?= base_url('/kehadiran/store') ?>" method="post">
        <?= csrf_field() ?>

        <!-- ID Kegiatan -->
        <div class="mb-3">

            <label for="id_kegiatan" class="form-label">Nama UKM</label>
            <select name="id_kegiatan" class="form-select" required="required">
                <option value="" selected="selected" disabled="disabled">Pilih UKM</option>
                <?php foreach ($kegiatan as $u): ?>
                <option value="<?= $u['id_kegiatan'] ?>"><?= $u['nama_kegiatan'] ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <!-- NIM Mahasiswa -->
        <div class="mb-3">
            <label for="nim" class="form-label">Nama mahasiswa</label>
            <select name="nim" class="form-select" required="required">
                <option value="" selected="selected" disabled="disabled">NAMA</option>
                <?php foreach ($mahasiswa as $u): ?>
                <option value="<?= $u['nim'] ?>"><?= $u['nama'] ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <!-- Status Kehadiran -->
        <div class="mb-3">
            <label for="status" class="form-label">Status Kehadiran</label>
            <select name="status" class="form-control" required="required">
                <option value="hadir" <?= old('status') == 'hadir' ? 'selected' : '' ?>>Hadir</option>
                <option value="absen" <?= old('status') == 'absen' ? 'selected' : '' ?>>Absen</option>
            </select>
        </div>

        <!-- Waktu Check-in -->
        <div class="mb-3">
            <label for="waktu_checkin" class="form-label">Waktu Check-in</label>
            <input
                type="datetime-local"
                name="waktu_checkin"
                class="form-control"
                value="<?= old('waktu_checkin') ?>"
                required="required">
        </div>

        <!-- Submit Button -->
        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
</div>
<?= $this->endSection() ?>