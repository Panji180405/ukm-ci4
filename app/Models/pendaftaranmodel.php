<?php

namespace App\Models;

use CodeIgniter\Model;

class PendaftaranModel extends Model
{
    protected $table = 'pendaftaran_mahasiswa';  // Nama tabel di database
    protected $primaryKey = 'id_pendaftaran';  // Primary key tabel
    protected $allowedFields = ['id_mahasiswa', 'id_ukm', 'tanggal_daftar', 'status', 'updated_at'];  // Kolom yang boleh diisi
}
