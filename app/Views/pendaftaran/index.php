<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="container mt-4">
<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="container d-flex flex-column justify-content-center align-items-center mt-5">
    <div class="text-center">
        <h2 class="mb-4 text-primary">UKM yang Diikuti</h2>
        <a href="<?= base_url('/pendaftaran/create') ?>" class="btn btn-lg btn-primary shadow-lg px-5 py-2">
            Daftar UKM
        </a>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->endSection() ?>
