<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="container mt-5">
    <h2>Nama UKM</h2>

    <!-- Tautan untuk menambahkan kegiatan baru -->
    <a href="/kegiatan/create" class="btn btn-primary mb-3">Tambah Kegiatan</a>

    <!-- Tabel daftar kegiatan -->
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Kegiatan</th>
                <th>Nama UKM</th>
                <th>Tanggal</th>
                <th>Lokasi</th>
                <th>Deskripsi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($kegiatan as $kegiatanItem): ?>
            <tr>
                <td><?= $kegiatanItem->id_kegiatan; ?></td>
                <td><?= $kegiatanItem->nama_kegiatan; ?></td>
                <td><?= $kegiatanItem->nama_ukm; ?></td>
                <td><?= $kegiatanItem->tanggal; ?></td>
                <td><?= $kegiatanItem->lokasi; ?></td>
                <td><?= $kegiatanItem->deskripsi; ?></td>
                <td>
                    <a href="/kegiatan/edit/<?= $kegiatanItem->id_kegiatan ?>" class="btn btn-warning btn-sm">Edit</a>
                    <a href="/kegiatan/delete/<?= $kegiatanItem->id_kegiatan ?>" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus kegiatan ini?')">Hapus</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?= $this->endSection() ?>
