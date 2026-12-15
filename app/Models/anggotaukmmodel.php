<?php

namespace App\Models;

use CodeIgniter\Model;

class Anggotaukmmodel extends Model
{
    protected $table = 'anggota_ukm';
    protected $primaryKey = 'id_anggota';
    protected $allowedFields = ['nim', 'id_ukm', 'tanggal_gabung', 'status'];
}
