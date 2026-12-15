<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use App\Models\PendaftaranModel;
use App\Models\MahasiswaModel;
use App\Models\UKMModel;
use App\Models\AnggotaUKMModel; // Tambahkan model AnggotaUKMModel

class PendaftaranUKMController extends Controller
{
    protected $pendaftaranModel;
    protected $mahasiswaModel;
    protected $ukmModel;
    protected $anggotaUKMModel;

    public function __construct()
    {
        $this->pendaftaranModel = new PendaftaranModel(); 
        $this->mahasiswaModel = new MahasiswaModel();
        $this->ukmModel = new UKMModel();
        $this->anggotaUKMModel = new AnggotaUKMModel(); // Inisialisasi model anggota UKM
    }

    public function daftar($id_ukm)
    {
        $ukm = $this->ukmModel->find($id_ukm);
        if (!$ukm) {
            return redirect()->to('/ukm')->with('error', 'UKM tidak ditemukan!');
        }

        $data = [
            'ukm' => $ukm,
            'mahasiswa' => $this->mahasiswaModel->findAll() // Mengambil data mahasiswa
        ];

        return view('pendaftaran/form', $data);
    }
    public function create()
    {
        if ($this->request->getMethod() === 'post') {
            $model = new Anggotaukmmodel();  // Pastikan model yang digunakan benar
            $data = [
                'nim'            => $this->request->getPost('nim'),  // Menambahkan NIM mahasiswa
                'id_ukm'         => $this->request->getPost('id_ukm'), // Menambahkan ID UKM
                'tanggal_gabung' => date('Y-m-d'), // Menambahkan tanggal gabung (otomatis tanggal saat ini)
                'status'         => 'Aktif', // Menentukan status default sebagai "Aktif"
            ];

            // Menyimpan data kegiatan
            $model->save($data);

            // Redirect ke halaman daftar kegiatan setelah berhasil menambah
            return redirect()->to('/anggota/create');  
        }
        $model = new UkmModel();  
        $data['ukm'] = $model->findAll();
        // Tampilkan form create jika bukan post request
        return view('anggota/create', $data);  
    }
    public function simpan()
    {
        $id_mahasiswa = $this->request->getPost('id_mahasiswa');
        $id_ukm = $this->request->getPost('id_ukm');

        if (!$id_mahasiswa || !$id_ukm) {
            return redirect()->to('/pendaftaran')->with('error', 'Data tidak lengkap!');
        }

        // Simpan data pendaftaran
        $this->pendaftaranModel->insert([
            'id_mahasiswa' => $id_mahasiswa,
            'id_ukm' => $id_ukm,
            'tanggal_daftar' => date('Y-m-d'),
            'status' => 'Diterima'
        ]);

        // Setelah pendaftaran, tambahkan mahasiswa ke tabel anggota_ukm
        $this->anggotaUKMModel->insert([
            'id_mahasiswa' => $id_mahasiswa,
            'id_ukm' => $id_ukm,
            'tanggal_gabung' => date('Y-m-d'),
        ]);

        return redirect()->to('/pendaftaran')->with('success', 'Pendaftaran berhasil dan mahasiswa telah menjadi anggota UKM!');
    }

    public function listPendaftar()
    {
        $data['pendaftaran'] = $this->pendaftaranModel->findAll();
        return view('pendaftaran/index', $data);
    }
}
