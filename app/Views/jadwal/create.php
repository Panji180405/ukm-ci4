<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="container mt-4">
    <h2>Tambah Jadwal UKM</h2>
    <form action="<?= base_url('/jadwal/store') ?>" method="post">
        <?= csrf_field() ?>
        <div class="mb-3">
            <label for="hari" class="form-label">Hari</label>
            <input
                type="text"
                name="hari"
                class="form-control"
                value="<?= old('hari') ?>"
                required="required">
        </div>
        <div class="mb-3">
            <label for="jam_mulai" class="form-label">Jam Mulai</label>
            <input
                type="time"
                name="jam_mulai"
                class="form-control"
                value="<?= old('jam_mulai') ?>"
                required="required">
        </div>
        <div class="mb-3">
            <label for="jam_selesai" class="form-label">Jam Selesai</label>
            <input
                type="time"
                name="jam_selesai"
                class="form-control"
                value="<?= old('jam_selesai') ?>"
                required="required">
        </div>
        <div class="mb-3">
            <label for="lokasi" class="form-label">Lokasi</label>
            <input
                type="text"
                name="lokasi"
                class="form-control"
                value="<?= old('lokasi') ?>"
                required="required">
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
</div>
<?= $this->endSection() ?>