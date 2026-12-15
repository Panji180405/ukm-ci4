<?php

namespace App\Controllers;

use App\Models\PendaftaranModel;
use CodeIgniter\Controller;

class PendaftaranController extends Controller
{
    public function index()
    {
        $model = new PendaftaranModel();
        $data['pendaftaran'] = $model->findAll();
        return view('pendaftaran/index', $data);
    }
}
