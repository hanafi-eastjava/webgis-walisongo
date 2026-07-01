<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ModelTilas;
use App\Models\ModelLokasi;
use CodeIgniter\HTTP\ResponseInterface;

class DataLokasi extends BaseController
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
            'judul' => 'Data Lokasi Tilas',
            'menu' => 'datalokasitilas',
            'page' => 'admin/v_datalokasi_tilas',
            'tilas' => $this->ModelTilas->getAllData(),
        ];
        return view('template_backend', $data);
    }

    public function dataLokasilain()
    {
        $data = [
            'judul' => 'Data Lokasi',
            'menu' => 'datalokasilain',
            'page' => 'admin/v_datalokasi_lain',
            'lokasi' => $this->ModelLokasi->getAllData(),
        ];
        return view('template_backend', $data);
    }
}