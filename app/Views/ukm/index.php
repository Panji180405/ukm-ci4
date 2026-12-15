<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="container mt-4">
    <h2>Daftar UKM</h2>

    <a href="<?= base_url('/ukm/create') ?>" class="btn btn-primary mb-3">Tambah UKM</a>

    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Nama UKM</th>
                <th>Ketua</th>
                <th>Kontak</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($ukm)) : ?>
                <?php $no = 1; foreach ($ukm as $row) : ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= esc($row['nama_ukm']) ?></td>
                        <td><?= esc($row['ketua']) ?></td>
                        <td><?= esc($row['kontak']) ?></td>
                        <td>
                            <a href="<?= base_url('/ukm/edit/' . $row['id_ukm']) ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="<?= base_url('/ukm/delete/' . $row['id_ukm']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus UKM ini?')">Hapus</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else : ?>
                <tr>
                    <td colspan="5" class="text-center">Tidak ada UKM tersedia</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?= $this->endSection() ?>
