<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="container mt-4">
    <h2>Daftar Kehadiran</h2>

    <a href="<?= base_url('/kehadiran/create') ?>" class="btn btn-primary mb-3">Tambah Kehadiran</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Kegiatan</th>
                <th>NIM</th>
                <th>Nama</th>
                <th>Status</th>
                <th>Waktu Check-in</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($kehadiran as $item): ?>
            <tr>
                <td><?= $item->id_kehadiran ?></td>
                <td><?= $item->nama_kegiatan ?></td>
                <td><?= $item->nim ?></td>
                <td><?= $item->nama ?></td>
                <td><?= $item->status ?></td>
                <td><?= $item->waktu_checkin ?></td>
                <td>
                    <a
                        href="/kehadiran/edit/<?= $item->id_kehadiran ?>"
                        class="btn btn-warning btn-sm">Edit</a>
                    <a
                        href="/kehadiran/delete/<?= $item->id_kehadiran ?>"
                        class="btn btn-danger btn-sm"
                        onclick="return confirm('Hapus data ini?')">Hapus</a>
                </td>
            </tr>
            <?php endforeach; ?>

        </tbody>
    </table>
</div>
<?= $this->endSection() ?>