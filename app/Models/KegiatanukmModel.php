<?php

namespace App\Models;

use CodeIgniter\Model;

class KegiatanukmModel extends Model
{
    protected $table = 'kegiatan_ukm';  // Sesuaikan dengan nama tabel Anda
    protected $primaryKey = 'id_kegiatan';  // Sesuaikan dengan primary key
    protected $allowedFields = ['id_ukm', 'nama_kegiatan', 'tanggal', 'lokasi', 'deskripsi'];  // Kolom yang bisa diisi



    // Validasi
    protected $validationRules = [
        'id_ukm'         => 'required|integer',
        'nama_kegiatan'  => 'required|min_length[3]',
        'tanggal'        => 'required|valid_date',
        'lokasi'         => 'required|min_length[3]',
        'deskripsi'      => 'permit_empty|max_length[255]',
    ];

    protected $validationMessages = [];
    protected $skipValidation = false;

    public function getKegiatanUkm()
    {
        return $this->db->table('kegiatan_ukm')
            ->select('kegiatan_ukm.id_kegiatan, ukm.nama_ukm, kegiatan_ukm.nama_kegiatan, kegiatan_ukm.tanggal, kegiatan_ukm.lokasi, kegiatan_ukm.deskripsi')
            ->join('ukm', 'ukm.id_ukm = kegiatan_ukm.id_ukm')
            ->get()
            ->getResult();
    }
    

}

