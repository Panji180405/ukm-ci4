<?php

namespace App\Controllers;
use App\Models\KegiatanukmModel;
use App\Models\UkmModel;
use CodeIgniter\Controller;

class KegiatanController extends Controller
{
    public function index()
    {
        $model = new KegiatanukmModel();
        // Mengambil semua data kegiatan
        $data['kegiatan'] = $model->getKegiatanUkm();

        // Menampilkan view dengan data kegiatan
        return view('kegiatan/index', $data);
    }
    

    public function store()
{
    $model = new KegiatanukmModel();

    // Ambil data dari form
    $data = [
        'id_ukm'        => $this->request->getPost('id_ukm'),
        'id_kegiatan' => $this->request->getPost('id_kegiatan'),
        'tanggal'       => $this->request->getPost('tanggal'),
        'lokasi'        => $this->request->getPost('lokasi'),
        'deskripsi'     => $this->request->getPost('deskripsi'),
    ];

    dd($data); // Cek apakah data terkirim dengan benar

    // Simpan ke database
    if ($model->insert($data)) {
        return redirect()->to('/kegiatan')->with('success', 'Kegiatan berhasil ditambahkan!');
    } else {
        return redirect()->back()->with('error', 'Gagal menyimpan data!');
    }
}



    
    public function create()
    {
        if ($this->request->getMethod() === 'post') {
            $model = new KegiatanukmModel();  // Pastikan model yang digunakan benar
            $data = [
                'id_ukm'         => $this->request->getPost('id_ukm'),  // Menambahkan id_ukm
                'id_kegiatan'  => $this->request->getPost('id_kegiatan'),
                'tanggal'        => $this->request->getPost('tanggal'),
                'lokasi'         => $this->request->getPost('lokasi'),
                'deskripsi'      => $this->request->getPost('deskripsi'),
            ];

            // Menyimpan data kegiatan
            $model->save($data);

            // Redirect ke halaman daftar kegiatan setelah berhasil menambah
            return redirect()->to('kegiatan/create');  
        }
        $model = new UkmModel();  
        $data['ukm'] = $model->findAll();
        // Tampilkan form create jika bukan post request
        return view('kegiatan/create', $data);  
    }

    
    
    public function edit($id)
    {
        $model = new KegiatanukmModel();  // Pastikan menggunakan model yang benar
        $data['kegiatan'] = $model->find($id);  // Ambil data berdasarkan id

        if (!$data['kegiatan']) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Kegiatan tidak ditemukan');
        }

        if ($this->request->getMethod() === 'post') {
            $dataUpdate = [
                'id_kegiatan'    => $id,
                'id_ukm'         => $this->request->getPost('id_ukm'),
                'nama_kegiatan'  => $this->request->getPost('nama_kegiatan'),
                'tanggal'        => $this->request->getPost('tanggal'),
                'lokasi'         => $this->request->getPost('lokasi'),
                'deskripsi'      => $this->request->getPost('deskripsi'),
            ];

            // Update data kegiatan
            $model->update($id, $dataUpdate);  

            // Redirect ke halaman kegiatan setelah update
            return redirect()->to('/kegiatan');  
        }

        // Menampilkan form edit dengan data yang ada
        return view('kegiatan/edit', $data);  // Pastikan path view sesuai
    }

    public function delete($id)
    {
        $model = new KegiatanukmModel();
        
        // Periksa apakah data ada sebelum dihapus
        if (!$model->find($id)) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Kegiatan tidak ditemukan');
        }

        // Menghapus data kegiatan
        $model->delete($id);

        // Redirect setelah menghapus data
        return redirect()->to('/kegiatan');
    }
}
