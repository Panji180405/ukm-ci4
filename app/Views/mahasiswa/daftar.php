<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<h2>Pendaftaran Mahasiswa ke UKM</h2>
<form method="POST" action="/mahasiswa/daftar">
    <div class="form-group">
        <label for="nama">Nama:</label>
        <input
            type="text"
            class="form-control"
            id="nama"
            name="nama"
            required="required">
    </div>
    <div class="form-group">
        <label for="email">Email:</label>
        <input
            type="email"
            class="form-control"
            id="email"
            name="email"
            required="required">
    </div>
    <div class="form-group">
        <label for="ukm_id">Pilih UKM:</label>
        <select class="form-control" id="ukm_id" name="ukm_id" required="required">
            <option value="1">UKM A</option>
            <option value="2">UKM B</option>
            <!-- Tambahkan pilihan lainnya sesuai dengan data UKM -->
        </select>
    </div>
    <button type="submit" class="btn btn-primary">Daftar</button>
</form>
<?= $this->endSection() ?>