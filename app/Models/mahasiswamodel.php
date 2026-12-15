<?php

namespace App\Models;

use CodeIgniter\Model;

class MahasiswaModel extends Model
{
    protected $table = 'mahasiswa';
    protected $primaryKey = 'nim';
    protected $allowedFields = ['nim', 'nama', 'email', 'telepon'];

    public function getStatistikMahasiswa()
    {
        $db = \Config\Database::connect();
        $query = $db->query("
            SELECT m.nama, COUNT(p.id_ukm) AS jumlah_ukm
            FROM mahasiswa m
            JOIN pendaftaran_mahasiswa p ON m.nim = p.nim
            GROUP BY m.nim
        ");
        return $query->getResultArray();
    }
}

