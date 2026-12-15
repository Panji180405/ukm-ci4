<?php

namespace App\Models;

use CodeIgniter\Model;

class UkmModel extends Model
{
    protected $table      = 'ukm';
    protected $primaryKey = 'id_ukm';
    
    protected $returnType     = 'array';
    protected $useSoftDeletes = false;
    
    protected $allowedFields = ['nama_ukm', 'ketua', 'kontak', 'created_at'];  // Sesuaikan dengan field yang valid
    
    // Jika Anda menggunakan timestamps otomatis
    protected $useTimestamps = true;  // Untuk otomatis menambahkan created_at dan updated_at
}
