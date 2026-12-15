<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kegiatan</title>
    <!-- Tambahkan Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow-lg p-4">
        <h2 class="text-center text-primary mb-4">Edit Kegiatan UKM</h2>

        <form action="<?= base_url('kegiatan/update/') ?>" method="post">

            <?= csrf_field(); ?>

            <div class="mb-3">
                <label class="form-label fw-bold">Nama Kegiatan</label>
                <input type="text" name="nama_kegiatan" value="<?= old('nama_kegiatan', $kegiatan['nama_kegiatan']); ?>" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Tanggal</label>
                <input type="date" name="tanggal" value="<?= old('tanggal', $kegiatan['tanggal']); ?>" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Lokasi</label>
                <input type="text" name="lokasi" value="<?= old('lokasi', $kegiatan['lokasi']); ?>" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Deskripsi</label>
                <textarea name="deskripsi" class="form-control" rows="4" required><?= old('deskripsi', $kegiatan['deskripsi']); ?></textarea>
            </div>

            <div class="text-center">
                <button type="submit" class="btn btn-primary px-4">Simpan Perubahan</button>
                <a href="<?= base_url('kegiatan') ?>" class="btn btn-secondary px-4">Batal</a>
            </div>
        </form>
    </div>
</div>

<!-- Tambahkan Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
