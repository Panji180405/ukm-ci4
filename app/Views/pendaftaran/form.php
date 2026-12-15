<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<div class="container">
    <h2>Form Pendaftaran UKM -
        <?= $ukm['nama_ukm'] ?></h2>
    <form action="<?= base_url('/pendaftaran/simpan') ?>" method="post">
        <input type="hidden" name="id_ukm" value="<?= $ukm['id_ukm'] ?>">

        <div class="mb-3">
            <label for="id_mahasiswa">Nama Mahasiswa</label>
            <select name="id_mahasiswa" class="form-control">
                <?php foreach ($mahasiswa as $m) : ?>
                <option value="<?= $m['id_mahasiswa'] ?>"><?= $m['nama'] ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Daftar</button>
    </form>
</div>
<?= $this->endSection() ?>