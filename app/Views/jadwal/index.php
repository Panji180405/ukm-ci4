<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="container mt-4">
    <h2>Daftar Jadwal UKM</h2>

    <a href="<?= base_url('/jadwal/create') ?>" class="btn btn-primary mb-3">Tambah Jadwal</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Hari</th>
                <th>Jam Mulai</th>
                <th>Jam Selesai</th>
                <th>Lokasi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; foreach ($jadwal as $row) : ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= esc($row['hari']) ?></td>
                <td><?= esc($row['jam_mulai']) ?></td>
                <td><?= esc($row['jam_selesai']) ?></td>
                <td><?= esc($row['lokasi']) ?></td>
                <td>
                    <a href="<?= base_url('/jadwal/edit/' . $row['id_jadwal']) ?>" class="btn btn-warning btn-sm">Edit</a>
                    <a href="<?= base_url('/jadwal/delete/' . $row['id_jadwal']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus jadwal ini?')">Hapus</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?= $this->endSection() ?>
