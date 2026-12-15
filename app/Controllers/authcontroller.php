<?php

namespace App\Controllers;

use App\Models\MahasiswaModel;
use CodeIgniter\Controller;

class AuthController extends Controller
{
    protected $mahasiswaModel;
    protected $session;

    public function __construct()
    {
        $this->mahasiswaModel = new MahasiswaModel();
        $this->session = session(); // Inisialisasi session
    }

    // 🔹 Menampilkan Halaman Login
    public function login()
    {
        return view('auth/login');
    }

    // 🔥 Proses Login
    public function attemptLogin()
{
    $email = $this->request->getPost('email');
    $password = $this->request->getPost('password');

    $mahasiswa = $this->mahasiswaModel->where('email', $email)->first();

    if (!$mahasiswa) {
        return redirect()->to('/login')->with('error', 'Email tidak ditemukan!');
    }

    if (!isset($mahasiswa['password']) || !password_verify($password, $mahasiswa['password'])) {
        return redirect()->to('/login')->with('error', 'Password salah!');
    }

    // Simpan data ke session
    session()->set([
        'logged_in' => true,
        'nim'       => $mahasiswa['nim'],
        'nama'      => $mahasiswa['nama'],
        'email'     => $mahasiswa['email'],
        'role'      => $mahasiswa['role'], // Simpan role
    ]);

    // 🔥 Debugging: Cek isi session setelah login
    dd(session()->get());

    return redirect()->to('/dashboard');
}



    // 🔹 Menampilkan Halaman Register
    public function register()
    {
        return view('auth/register'); 
    }

    // 🔥 Proses Registrasi
    public function attemptRegister()
{
    // Validasi input
    $validation = $this->validate([
        'nama'     => 'required|min_length[3]',
        'email'    => 'required|valid_email|is_unique[mahasiswa.email]',
        'telepon'  => 'required|numeric|min_length[10]',
        'password' => 'required|min_length[6]',
        'role'     => 'required|in_list[user,admin]', 
    ]);

    if (!$validation) {
        return redirect()->to('/register')->withInput()->with('errors', $this->validator->getErrors());
    }

    $role = $this->request->getPost('role');
    $adminCode = $this->request->getPost('admin_code');

    // Jika role admin, verifikasi kode rahasia
    if ($role === 'admin') {
        $storedSecret = getenv('ADMIN_SECRET'); // Ambil dari .env
        if ($adminCode !== $storedSecret) {
            return redirect()->to('/register')->withInput()->with('error', 'Kode rahasia salah! Tidak bisa daftar sebagai admin.');
        }
    }

    // Simpan data ke database
    $this->mahasiswaModel->save([
        'nama'     => $this->request->getPost('nama'),
        'email'    => $this->request->getPost('email'),
        'telepon'  => $this->request->getPost('telepon'),
        'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
        'role'     => $role,  
    ]);
    

    return redirect()->to('/')->with('success', 'Pendaftaran berhasil! Silakan login.');
}


    // 🔹 Logout
    public function logout()
    {
        $this->session->destroy();
        return redirect()->to('/login');
    }
}
