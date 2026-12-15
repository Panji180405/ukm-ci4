<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

 //dashboard
$routes->get('/dashboard', 'DashboardController::index');
$routes->post('/dashboard', 'DashboardController::index');

//login
$routes->get('/', 'AuthController::login'); // Menampilkan halaman login
$routes->get('/login', 'AuthController::attemptLogin'); // Proses login
$routes->post('/login', 'AuthController::attemptLogin'); // Proses login
$routes->get('/logout', 'AuthController::logout'); // Logout pengguna
$routes->get('/register', 'AuthController::register'); // Menampilkan halaman register
$routes->post('/register', 'AuthController::attemptRegister'); // Proses register

//ukm
$routes->get('/ukm', 'UKMController::index');
$routes->get('/ukm/create', 'UKMController::create');
$routes->post('/ukm/store', 'UKMController::store');
$routes->get('/ukm/edit/(:num)', 'UKMController::edit/$1');  
$routes->post('/ukm/edit/(:num)', 'UKMController::edit/$1');  
$routes->post('/ukm/update/(:num)', 'UKMController::update/$1');
$routes->get('/ukm/delete/(:num)', 'UKMController::delete/$1');
$routes->get('/ukm/daftar/(:num)', 'PendaftaranUKMController::daftar/$1');

//pendaftaran
$routes->post('/pendaftaran/simpan', 'PendaftaranUKMController::simpan');
$routes->get('/pendaftaran/create', 'PendaftaranUKMController::create');
$routes->get('/pendaftaran', 'PendaftaranUKMController::listPendaftar');

//jadwal
$routes->get('/jadwal', 'JadwalController::index');
$routes->post('/jadwal', 'JadwalController::index');
$routes->get('/jadwal/create', 'JadwalController::create');
$routes->post('/jadwal/store', 'JadwalController::store');
$routes->get('/jadwal/edit/(:num)', 'JadwalController::edit/$1');
$routes->post('/jadwal/update/(:num)', 'JadwalController::update/$1');
$routes->get('/jadwal/delete/(:num)', 'JadwalController::delete/$1');

//kegiatan
$routes->get('/kegiatan', 'KegiatanController::index');
$routes->post('/kegiatan', 'KegiatanController::index');
$routes->get('/kegiatan/create', 'KegiatanController::create');
$routes->post('/kegiatan/edit/(:num)', 'KegiatanController::edit/$1');
$routes->get('/kegiatan/edit/(:num)', 'KegiatanController::edit/$1');
$routes->post('/kegiatan/store', 'KegiatanController::store');
$routes->post('/kegiatan/update/(:num)', 'KegiatanController::update/$1');
$routes->get('/kegiatan/delete/(:num)', 'KegiatanController::delete/$1');

//mahasiswa
$routes->get('/mahasiswa', 'MahasiswaController::index'); // Menampilkan daftar mahasiswa
$routes->get('/mahasiswa/create', 'MahasiswaController::create'); // Menampilkan form untuk menambah mahasiswa
$routes->post('/mahasiswa/store', 'MahasiswaController::store'); // Menyimpan data mahasiswa baru
$routes->get('/mahasiswa/edit/(:num)', 'MahasiswaController::edit/$1');
$routes->post('/mahasiswa/update/(:num)', 'MahasiswaController::update/$1'); // Memperbarui data mahasiswa berdasarkan ID
$routes->get('/mahasiswa/delete/(:num)', 'MahasiswaController::delete/$1'); // Menghapus data mahasiswa berdasarkan ID

//kehadiran
$routes->get('/kehadiran', 'KehadiranController::index');
$routes->get('/kehadiran/create', 'KehadiranController::create');
$routes->post('/kehadiran/store', 'KehadiranController::store');
$routes->get('kehadiran/edit/(:num)', 'KehadiranController::edit/$1'); // Form edit // Proses update
$routes->get('/kehadiran/delete/(:num)', 'KehadiranController::delete/$1');
$routes->post('kehadiran/update/(:num)', 'KehadiranController::update/$1');

//notifikasi
$routes->get('/notifikasi', 'NotifikasiController::index');
$routes->get('/notifikasi/create', 'NotifikasiController::create');
$routes->post('/notifikasi/store', 'NotifikasiController::store');
$routes->get('/notifikasi/delete/(:num)', 'NotifikasiController::delete/$1');

//anggota
$routes->get('/anggota', 'AnggotaController::index');
$routes->get('/anggota/create', 'AnggotaController::create');
$routes->post('/anggota/store', 'AnggotaController::store');
$routes->get('/anggota/edit/(:num)', 'AnggotaController::edit/$1');
$routes->post('/anggota/update/(:num)', 'AnggotaController::update/$1');
$routes->get('/anggota/delete/(:num)', 'AnggotaController::delete/$1');

$routes->get('/dashboard', 'DashboardController::index');
$routes->get('/dashboard', 'MahasiswaController::statistikMahasiswa');

