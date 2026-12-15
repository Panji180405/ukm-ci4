<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="container mt-4">
    <h2>Tambah Mahasiswa</h2>
    <form action="<?= base_url('/mahasiswa/store') ?>" method="post">
        <?= csrf_field() ?>
        <div class="mb-3">
            <label for="nama" class="form-label">Nama</label>
            <input
                type="text"
                name="nama"
                class="form-control"
                value="<?= old('nama') ?>"
                required="required">
        </div>
        <div class="mb-3">
            <label for="nim" class="form-label">NIM</label>
            <input
                type="text"
                name="nim"
                class="form-control"
                value="<?= old('nim') ?>"
                required="required">
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input
                type="email"
                name="email"
                class="form-control"
                value="<?= old('email') ?>"
                required="required">
        </div>
        <div class="mb-3">
            <label for="telepon" class="form-label">Telepon</label>
            <input
                type="text"
                name="telepon"
                class="form-control"
                value="<?= old('telepon') ?>"
                required="required">
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
</div>
<?= $this->endSection() ?>