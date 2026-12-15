<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="container mt-4">
    <h2>Daftar UKM</h2>
    <a href="<?= base_url('/ukm/create') ?>" class="btn btn-primary mb-3">Tambah UKM</a>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama UKM</th>
                <th>Ketua</th>
                <th>Kontak</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; foreach ($ukm as $row) : ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= $row['nama_ukm'] ?></td>
                <td><?= $row['ketua'] ?></td>
                <td><?= $row['kontak'] ?></td>
                <td>
                    <a
                        href="<?= base_url('/ukm/edit/' . $row['id_ukm']) ?>"
                        class="btn btn-warning btn-sm">Edit</a>
                    <a
                        href="<?= base_url('/ukm/delete/' . $row['id_ukm']) ?>"
                        class="btn btn-danger btn-sm"
                        onclick="return confirm('Hapus UKM ini?')">Hapus</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?= $this->endSection() ?>