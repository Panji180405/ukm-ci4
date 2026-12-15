<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Tambah Kegiatan</title>
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
            rel="stylesheet">
    </head>
    <body>

        <div class="container mt-4">
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-primary text-white text-center">
                            <h5 class="mb-0">Tambah Kegiatan UKM</h5>
                        </div>
                        <div class="card-body">
                            <form action="<?= base_url('/kegiatan/store') ?>" method="post">
                                <?= csrf_field() ?>

                                <div class="mb-3">
                                    <label for="id_ukm" class="form-label">Nama UKM</label>
                                    <select name="id_ukm" class="form-select" required="required">
                                        <option value="" selected="selected" disabled="disabled">Pilih UKM</option>
                                        <?php foreach ($ukm as $u): ?>
                                        <option value="<?= $u['id_ukm'] ?>"><?= $u['nama_ukm'] ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label for="nama_kegiatan" class="form-label">Nama Kegiatan</label>
                                    <input
                                        type="text"
                                        name="nama_kegiatan"
                                        class="form-control"
                                        placeholder="Masukkan nama kegiatan"
                                        required="required">
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="tanggal" class="form-label">Tanggal</label>
                                        <input type="date" name="tanggal" class="form-control" required="required">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="lokasi" class="form-label">Lokasi</label>
                                        <input
                                            type="text"
                                            name="lokasi"
                                            class="form-control"
                                            placeholder="Masukkan lokasi kegiatan"
                                            required="required">
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="deskripsi" class="form-label">Deskripsi</label>
                                    <textarea
                                        name="deskripsi"
                                        class="form-control"
                                        rows="3"
                                        placeholder="Deskripsikan kegiatan..."
                                        required="required"></textarea>
                                </div>

                                <div class="d-grid">
                                    <button type="submit" class="btn btn-primary">Simpan</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    </body>
</html>