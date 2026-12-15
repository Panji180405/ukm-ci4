<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="container mt-4">
    <h2>Daftar Anggota UKM</h2>

    <a href="<?= base_url('/anggota/create') ?>" class="btn btn-primary mb-3">Tambah Anggota</a>

    <?php if (session()->getFlashdata('success')) : ?>
        <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama UKM</th>
                <th>NIM</th>
                <th>Nama Mahasiswa</th>
                <th>Status</th>
                <th>Tanggal Daftar</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; foreach ($anggota as $row) : ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= esc($row['nama_ukm']) ?></td>
                <td><?= esc($row['nim']) ?></td>
                <td><?= esc($row['nama']) ?></td>
                <td><?= esc($row['status']) ?></td>
                <td><?= esc($row['tanggal_gabung']) ?></td>
                <td>
                    <a href="<?= base_url('/anggota/edit/' . $row['id_anggota']) ?>" class="btn btn-warning btn-sm">Edit</a>
                    <a href="<?= base_url('/anggota/delete/' . $row['id_anggota']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus anggota ini?')">Hapus</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?= $this->endSection() ?>
