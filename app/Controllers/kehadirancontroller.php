<?php

namespace App\Controllers;

use App\Models\KegiatanukmModel;
use App\Models\KehadiranModel;
use App\Models\MahasiswaModel;
use App\Models\UkmModel;

class KehadiranController extends BaseController
{
    public function index()
    {
        $model = new KehadiranModel();
        $data['kehadiran'] = $model->getkehadiran();  
        return view('kehadiran/index', $data);
    }

    public function create()
    {
        $mahasiswaModel = new MahasiswaModel();
        $kegiatanModel = new KegiatanukmModel();

        $data['mahasiswa'] = $mahasiswaModel->findAll();  
        $data['kegiatan'] = $kegiatanModel->findAll();  

        return view('kehadiran/create', $data);
    }

    public function store()
    {
        $model = new KehadiranModel();
        
        $data = [
            'id_kegiatan'   => $this->request->getPost('id_kegiatan'),
            'nim'           => $this->request->getPost('nim'),
            'status'        => $this->request->getPost('status'),
            'waktu_checkin' => $this->request->getPost('waktu_checkin'),
        ];

        $model->insert($data);
        return redirect()->to('/kehadiran')->with('success', 'Data kehadiran berhasil disimpan.');
    }

    public function edit($id)
    {
        $model = new KehadiranModel();
        $mahasiswaModel = new MahasiswaModel();
        $kegiatanModel = new KegiatanukmModel();

        $data['kehadiran'] = $model->find($id);
        $data['mahasiswa'] = $mahasiswaModel->findAll();
        $data['kegiatan'] = $kegiatanModel->findAll();

        if (!$data['kehadiran']) {
            return redirect()->to('/kehadiran')->with('error', 'Data tidak ditemukan.');
        }

        return view('kehadiran/edit', $data);
    }

    public function update($id)
{
    $model = new KehadiranModel();
    
    // Cek apakah data ada
    $kehadiran = $model->find($id);
    if (!$kehadiran) {
        return redirect()->back()->with('error', 'Data kehadiran tidak ditemukan.');
    }

    // Ambil data dari form
    $data = [
        'status' => $this->request->getPost('status'),
        'waktu_checkin' => date('Y-m-d H:i:s'),
    ];

    // Update ke database
    if ($model->update($id, $data)) {
        return redirect()->to('/kehadiran')->with('success', 'Data kehadiran berhasil diperbarui.');
    } else {
        return redirect()->back()->with('error', 'Gagal memperbarui data kehadiran.');
    }
}

    public function delete($id)
    {
        $model = new KehadiranModel();
        if ($model->delete($id)) {
            return redirect()->to('/kehadiran')->with('success', 'Data kehadiran berhasil dihapus.');
        }
        return redirect()->to('/kehadiran')->with('error', 'Gagal menghapus data.');
    }
}
