<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use App\Models\PendaftaranModel;  // Pastikan mengimpor model dengan namespace yang benar
use App\Models\MahasiswaModel;

class MahasiswaController extends Controller

{
    public function index()
    {
        $model = new MahasiswaModel();
        $data['mahasiswa'] = $model->findAll();
        return view('mahasiswa/index', $data);
    }

    public function create()
    {
        return view('mahasiswa/create');
    }

    public function store()
{
    try {
        $model = new MahasiswaModel();

        $data = [
            'nama'    => $this->request->getPost('nama'),
            'nim'     => $this->request->getPost('nim'),
            'email'   => $this->request->getPost('email'),
            'telepon' => $this->request->getPost('telepon')
        ];

        if (!$model->insert($data)) {
            throw new \Exception('Gagal menyimpan data.');
        }

        return redirect()->to('/mahasiswa')->with('success', 'Mahasiswa berhasil ditambahkan.');
    } catch (\Exception $e) {
        return redirect()->back()->withInput()->with('error', $e->getMessage());
    }
}


            
public function edit($id)
{
    $mahasiswaModel = new MahasiswaModel();
    $mahasiswa = $mahasiswaModel->find($id); // Ambil data mahasiswa berdasarkan ID

    if (!$mahasiswa) {
        throw new \CodeIgniter\Exceptions\PageNotFoundException('Mahasiswa tidak ditemukan');
    }

    return view('mahasiswa/edit', ['mahasiswa' => $mahasiswa]);
}
public function statistik()
    {
        $model = new MahasiswaModel();
        $data['mahasiswa'] = $model->getStatistikMahasiswa();

        return view('dashboard', $data);
    }


                public function update($id)
                {
                    $model = new MahasiswaModel();
            
                    if ($this->validate([
                        'nama' => 'required',
                        'nim' => 'required',
                        'email' => 'required|valid_email',
                        'telepon' => 'required'
                    ])) {
                        $model->update($id, [
                            'nama' => $this->request->getPost('nama'),
                            'nim' => $this->request->getPost('nim'),
                            'email' => $this->request->getPost('email'),
                            'telepon' => $this->request->getPost('telepon')
                        ]);
                        return redirect()->to('/mahasiswa');
                    } else {
                        return redirect()->back()->withInput();  // Kembali jika ada kesalahan
                    }
                }
            
                public function delete($id)
                {
                    $model = new MahasiswaModel();
                    $model->delete($id);
                    return redirect()->to('/mahasiswa');
                }
                
                
                public function daftar()
                {
                    $model = new PendaftaranModel();
            
                    // Validasi input
                    if (!$this->validate([
                        'nama' => 'required',
                        'email' => 'required|valid_email',
                        'ukm_id' => 'required|integer'
                    ])) {
                        return redirect()->back()->withInput()->with('error', 'Data tidak valid.');
                    }
            
                    // Ambil data dari form
                    $data = [
                        'nama' => $this->request->getPost('nama'),
                        'email' => $this->request->getPost('email'),
                        'ukm_id' => $this->request->getPost('ukm_id'),
                        'created_at' => date('Y-m-d H:i:s') // Pastikan ada kolom ini di database
                    ];
            
                    // Simpan ke database
                    if ($model->insert($data)) {
                        return redirect()->to('/mahasiswa')->with('success', 'Pendaftaran berhasil!');
                    } else {
                        return redirect()->back()->withInput()->with('error', 'Pendaftaran gagal.');
                    }
                }
                
            }