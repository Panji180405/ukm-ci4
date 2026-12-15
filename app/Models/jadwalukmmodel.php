<?php

namespace App\Models;

use CodeIgniter\Model;

class JadwalUkmModel extends Model
{
    protected $table      = 'jadwal_ukm';
    protected $primaryKey = 'id_jadwal';
    protected $allowedFields = ['hari', 'jam_mulai', 'jam_selesai', 'lokasi'];  // Sesuaikan dengan kolom di tabel

    // Jika menggunakan timestamps
    protected $useTimestamps = true;
}
