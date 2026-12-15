<?php

namespace App\Controllers;

use App\Models\UKMModel;
use CodeIgniter\Controller;

class UKMController extends Controller
{
    protected $ukmModel;

    public function __construct()
    {
        $this->ukmModel = new UKMModel();
    }

    public function index()
    {
        $data['ukm'] = $this->ukmModel->select('id_ukm, nama_ukm, ketua, kontak')->findAll();
        return view('ukm/index', $data);
    }

    public function create()
    {
        return view('ukm/create');
    }

    public function store()
    {
        $this->ukmModel->insert([
            'nama_ukm'  => $this->request->getPost('nama_ukm'),
            'ketua'     => $this->request->getPost('ketua'),
            'kontak'    => $this->request->getPost('kontak'),
            'logo'      => $this->request->getPost('logo'),
        ]);

        return redirect()->to('/ukm');
    }

    public function edit($id)
{
    $model = new UkmModel();
    $data['ukm'] = $model->find($id);  // Mencari data UKM berdasarkan ID

    if (empty($data['ukm'])) {
        throw new \CodeIgniter\Exceptions\PageNotFoundException('UKM tidak ditemukan');
    }

    if ($this->request->getMethod() === 'post') {
        // Ambil data dari form
        $dataUpdate = [
            'nama_ukm'  => $this->request->getPost('nama_ukm'),
            'ketua_ukm' => $this->request->getPost('ketua_ukm'),
            'kontak_ukm' => $this->request->getPost('kontak_ukm'),
        ];

        // Update data UKM
        $model->update($id, $dataUpdate);

        // Redirect ke daftar UKM setelah berhasil update
        return redirect()->to('/ukm')->with('success', 'Data UKM berhasil diperbarui');
    }

    // Menampilkan form edit dengan data UKM yang sudah ada
    return view('ukm/edit', $data);
}
public function dashboard()
{
    $db = \Config\Database::connect();

    // Ambil statistik jumlah anggota per UKM
    $query1 = $db->query("
        SELECT ukm.nama_ukm, COUNT(anggota_ukm.id_mahasiswa) AS jumlah_anggota
        FROM ukm
        LEFT JOIN anggota_ukm ON ukm.id_ukm = anggota_ukm.id_ukm
        GROUP BY ukm.id_ukm
    ");
    $data['statistik_ukm'] = $query1->getResultArray(); // Pastikan ini dikirim ke view

    // Ambil statistik jumlah UKM yang diikuti per mahasiswa
    $query2 = $db->query("
        SELECT mahasiswa.nama, COUNT(anggota_ukm.id_ukm) AS jumlah_ukm
        FROM mahasiswa
        LEFT JOIN anggota_ukm ON mahasiswa.nim = anggota_ukm.id_mahasiswa
        GROUP BY mahasiswa.nim
    ");
    $data['mahasiswa'] = $query2->getResultArray(); // Pastikan ini dikirim ke view

    return view('dashboard', $data); // Pastikan variabel dikirim ke view
}


    public function delete($id)
    {
        $this->ukmModel->delete($id);  // Hapus data UKM berdasarkan ID
        return redirect()->to('/ukm');  // Redirect ke daftar UKM setelah berhasil dihapus
    }
}
    

