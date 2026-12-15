<?php

namespace App\Controllers;

use App\Models\AnggotaModel;
use App\Models\Anggotaukmmodel;
use App\Models\MahasiswaModel;
use App\Models\UkmModel;

class AnggotaController extends BaseController
{
    protected $anggotaModel;
    
    public function __construct()
    {
        $this->anggotaModel = new Anggotaukmmodel();
    }

    public function index()
    {
        $data['anggota'] = $this->anggotaModel
            ->select('anggota_ukm.id_anggota, ukm.nama_ukm, mahasiswa.nim, mahasiswa.nama, anggota_ukm.status, anggota_ukm.tanggal_gabung')
            ->join('ukm', 'ukm.id_ukm = anggota_ukm.id_ukm')
            ->join('mahasiswa', 'mahasiswa.nim = anggota_ukm.nim')
            ->findAll();
        
        return view('anggota/index', $data);
    }

    public function create()
{
    $ukmModel = new UkmModel();
    $data['ukm'] = $ukmModel->findAll(); // Ambil semua data UKM

    return view('anggota/create', $data); // Kirim data UKM ke view
}

    public function store()
    {
        $this->anggotaModel->insert([
            'id_ukm' => $this->request->getPost('id_ukm'),
            'nim' => $this->request->getPost('nim'),
            'status' => $this->request->getPost('status'),
            'tanggal_gabung' => date('Y-m-d H:i:s')
        ]);

        return redirect()->to('/anggota')->with('success', 'Anggota berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $data['anggota'] = $this->anggotaModel->find($id);
        return view('anggota/edit', $data);
    }

    public function update($id)
    {
        $this->anggotaModel->update($id, [
            'id_ukm' => $this->request->getPost('id_ukm'),
            'nim' => $this->request->getPost('nim'),
            'status' => $this->request->getPost('status')
        ]);

        return redirect()->to('/anggota')->with('success', 'Data anggota berhasil diperbarui.');
    }

    public function delete($id)
    {
        $this->anggotaModel->delete($id);
        return redirect()->to('/anggota')->with('success', 'Anggota berhasil dihapus.');
    }
}
