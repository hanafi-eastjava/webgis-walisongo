<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ModelTilas;
use App\Models\ModelLokasi;
use CodeIgniter\HTTP\ResponseInterface;

class Dashboard extends BaseController
{
    protected $ModelTilas;
    protected $ModelLokasi;

    public function __construct()
    {
        $this->ModelTilas = model('ModelTilas');
        $this->ModelLokasi = model('ModelLokasi');
    }

    public function index()
    {
        $data = [
            'judul' => 'Pemetaan Lokasi',
            'menu' => 'dashboard',
            'page' => 'admin/v_dashboard',
            'tilas' => $this->ModelTilas->getAllData(),
            'lokasi' => $this->ModelLokasi->getAllData(),
        ];
        return view('template_backend', $data);
    }
}
