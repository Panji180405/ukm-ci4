<?php

namespace App\Models;

use CodeIgniter\Model;

class KategoriUKMModel extends Model
{
    protected $table = 'kategori_ukm';
    protected $primaryKey = 'id_kategori';
    protected $allowedFields = ['nama_kategori'];
}
