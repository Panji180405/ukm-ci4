<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="container mt-4">
    <h2>Tambah UKM</h2>
    <form action="<?= base_url('/ukm/store') ?>" method="POST">
        <div class="mb-3">
            <label>Nama UKM</label>
            <input type="text" name="nama_ukm" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Ketua</label>
            <input type="text" name="ketua" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Kontak</label>
            <input type="text" name="kontak" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-success">Simpan</button>
    </form>
</div>
<?= $this->endSection() ?>
