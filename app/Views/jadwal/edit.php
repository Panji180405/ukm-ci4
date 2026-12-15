<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="container mt-4">
    <h2>Edit Jadwal UKM</h2>
    <form
        action="<?= base_url('/jadwal/update/' . $jadwal['id_jadwal']) ?>"
        method="post">
        <?= csrf_field(); ?>
        <div class="mb-3">
            <label for="id_ukm_hari" class="form-label">Hari</label>
            <input
                type="text"
                name="hari"
                class="form-control"
                value="<?= $jadwal['hari'] ?>"
                required="required">
        </div>
        <div class="mb-3">
            <label for="jam_mulai" class="form-label">Jam Mulai</label>
            <input
                type="time"
                name="jam_mulai"
                class="form-control"
                value="<?= $jadwal['jam_mulai'] ?>"
                required="required">
        </div>
        <div class="mb-3">
            <label for="jam_selesai" class="form-label">Jam Selesai</label>
            <input
                type="time"
                name="jam_selesai"
                class="form-control"
                value="<?= $jadwal['jam_selesai'] ?>"
                required="required">
        </div>
        <div class="mb-3">
            <label for="lokasi" class="form-label">Lokasi</label>
            <input
                type="text"
                name="lokasi"
                class="form-control"
                value="<?= $jadwal['lokasi'] ?>"
                required="required">
        </div>
        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
    </form>
</div>
<?= $this->endSection() ?>