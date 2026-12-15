<?php

namespace App\Models;

use CodeIgniter\Model;

class KehadiranModel extends Model
{
    protected $table = 'kehadiran';
    protected $primaryKey = 'id_kehadiran';
    protected $allowedFields = ['id_kegiatan', 'nim', 'status', 'waktu_checkin'];
    public function getkehadiran()
    {
        return $this->db->table('kehadiran k')
            ->select('k.id_kehadiran,ku.nama_kegiatan,m.nim,m.nama,k.waktu_checkin,k.status')
            ->join('kegiatan_ukm ku', 'k.id_kegiatan = ku.id_kegiatan')
            ->join('mahasiswa m', 'k.nim = m.nim')
            ->get()
            ->getResult();
    }
}
