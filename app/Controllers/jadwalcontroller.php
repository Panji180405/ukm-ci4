<?php

namespace App\Controllers;

use App\Models\JadwalUkmModel;
use CodeIgniter\Controller;

class JadwalController extends BaseController
{
    public function index()
    {
        $model = new Jadwalukmmodel();
        $data['jadwal'] = $model->findAll(); 
        return view('jadwal/index', $data);
    }

    public function create()
    {
        return view('jadwal/create');
    }

    public function store()
    {
        $model = new JadwalUkmModel();

        // Validasi data yang masuk
        if ($this->validate([
            'hari' => 'required',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required',
            'lokasi' => 'required'
        ])) {
            $model->save([
                'hari' => $this->request->getPost('hari'),
                'jam_mulai' => $this->request->getPost('jam_mulai'),
                'jam_selesai' => $this->request->getPost('jam_selesai'),
                'lokasi' => $this->request->getPost('lokasi')
            ]);
            return redirect()->to('/jadwal')->with('success', 'Jadwal berhasil ditambahkan!');
        } else {
            return redirect()->back()->withInput()->with('error', 'Harap isi semua kolom!');
        }
    }

    public function edit($id)
    {
        $model = new JadwalUkmModel();
        $data['jadwal'] = $model->find($id);

        if (!$data['jadwal']) {
            return redirect()->to('/jadwal')->with('error', 'Jadwal tidak ditemukan!');
        }

        return view('jadwal/edit', $data);
    }

    public function update($id)
    {
        $model = new JadwalUkmModel();

        if ($this->validate([
            'hari' => 'required',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required',
            'lokasi' => 'required'
        ])) {
            $model->update($id, [
                'hari' => $this->request->getPost('hari'),
                'jam_mulai' => $this->request->getPost('jam_mulai'),
                'jam_selesai' => $this->request->getPost('jam_selesai'),
                'lokasi' => $this->request->getPost('lokasi')
            ]);
            return redirect()->to('/jadwal')->with('success', 'Jadwal berhasil diperbarui!');
        } else {
            return redirect()->back()->withInput()->with('error', 'Harap isi semua kolom!');
        }
    }

    public function delete($id)
    {
        $model = new JadwalUkmModel();
        $jadwal = $model->find($id);

        if (!$jadwal) {
            return redirect()->to('/jadwal')->with('error', 'Jadwal tidak ditemukan!');
        }

        $model->delete($id);
        return redirect()->to('/jadwal')->with('success', 'Jadwal berhasil dihapus!');
    }
}
