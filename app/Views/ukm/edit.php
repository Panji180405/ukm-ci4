<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="container mt-4">
    <h2>Edit UKM</h2>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>

    <form action="<?= base_url('ukm/edit/' . $ukm['id_ukm']) ?>" method="post">
        <?= csrf_field() ?>

        <div class="mb-3">
            <label for="nama_ukm" class="form-label">Nama UKM</label>
            <input type="text" name="nama_ukm" id="nama_ukm" class="form-control" value="<?= esc($ukm['nama_ukm']) ?>" required>
        </div>

        <div class="mb-3">
            <label for="ketua" class="form-label">Ketua UKM</label>
            <input type="text" name="ketua" id="ketua" class="form-control" value="<?= esc($ukm['ketua']) ?>" required>
        </div>

        <div class="mb-3">
            <label for="kontak" class="form-label">Kontak UKM</label>
            <input type="text" name="kontak" id="kontak" class="form-control" value="<?= esc($ukm['kontak']) ?>" required>
        </div>

        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        <a href="<?= base_url('ukm') ?>" class="btn btn-secondary">Batal</a>
    </form>
</div>

<?= $this->endSection() ?>
