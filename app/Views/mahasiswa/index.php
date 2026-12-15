<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="container mt-4">
    <h2>Daftar Mahasiswa</h2>
    <a href="<?= base_url('/mahasiswa/create') ?>" class="btn btn-primary mb-3">Tambah Mahasiswa</a>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>NIM</th>
                <th>Email</th>
                <th>Telepon</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; foreach ($mahasiswa as $row) : ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= $row['nama'] ?></td>
                <td><?= $row['nim'] ?></td>
                <td><?= $row['email'] ?></td>
                <td><?= $row['telepon'] ?></td>
                <td>
                    <a
                        href="<?= base_url('/mahasiswa/edit/' . $row['nim']) ?>"
                        class="btn btn-warning btn-sm">Edit</a>
                    <a
                        href="<?= base_url('/mahasiswa/delete/' . $row['nim']) ?>"
                        class="btn btn-danger btn-sm"
                        onclick="return confirm('Hapus mahasiswa ini?')">Hapus</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?= $this->endSection() ?>