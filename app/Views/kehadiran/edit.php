<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kehadiran UKM</title>
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
        rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow-lg p-4">
        <h2 class="text-center text-primary">Edit Kehadiran UKM</h2>
        <hr>

        <form action="/kehadiran/update/<?= $kehadiran['id_kehadiran']; ?>" method="post">

            <?= csrf_field(); ?>

            <div class="mb-3">
                <label class="form-label fw-bold">Status Kehadiran</label>
                <select name="status" class="form-select" required>
                    <option value="Hadir" <?= ($kehadiran['status'] == 'Hadir') ? 'selected' : ''; ?>>Hadir</option>
                    <option value="Izin" <?= ($kehadiran['status'] == 'Izin') ? 'selected' : ''; ?>>Izin</option>
                    <option value="Alpa" <?= ($kehadiran['status'] == 'Alpa') ? 'selected' : ''; ?>>Alpa</option>
                </select>
            </div>

            <div class="text-center">
                <button type="submit" class="btn btn-primary px-4">Simpan Perubahan</button>
                <a href="/kehadiran" class="btn btn-secondary px-4">Batal</a>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
