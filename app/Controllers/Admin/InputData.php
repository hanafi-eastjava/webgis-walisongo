<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ModelTilas;
use CodeIgniter\HTTP\ResponseInterface;

class InputData extends BaseController
{

    public function __construct()
    {
        $this->ModelTilas = new ModelTilas();
    }

    public function index()
    {
        $data = [
            'judul' => 'Input Data Tilas',
            'menu' => 'input',
            'page' => 'admin/v_input',
        ];
        return view('template_backend', $data);
    }

    public function insertTilas()
    {
        if ($this->validate([
            'nama_tilas' => [
                'label' => 'Nama Tilas',
                'rules' => 'required',
                'errors' => [
                    'required' => '{field} tidak boleh kosong',
                ]
            ],
            'foto_tilas' => [
                'label' => 'Foto Tilas',
                'rules' => 'uploaded[foto_tilas]|max_size[foto_tilas,2048]|mime_in[foto_tilas,image/jpg,image/jpeg,image/png]',
                'errors' => [
                    'uploaded' => '{field} tidak boleh kosong',
                    'max_size' => 'Ukuran{field} melebihi ukuran maksimum 2MB',
                    'mime_in' => 'Format {field} harus berupa (JPG, JPEG, PNG)',
                ]
            ],
            'alamat_tilas' => [
                'label' => 'Alamat Tilas',
                'rules' => 'required',
                'errors' => [
                    'required' => '{field} tidak boleh kosong',
                ]
            ],
            'latitude' => [
                'label' => 'Latitude',
                'rules' => 'required|numeric',
                'errors' => [
                    'required' => '{field} tidak boleh kosong',
                    'numeric' => '{field} harus berupa angka',
                ]
            ],
            'longitude' => [
                'label' => 'Longitude',
                'rules' => 'required|numeric',
                'errors' => [
                    'required' => '{field} tidak boleh kosong',
                    'numeric' => '{field} harus berupa angka',
                ]
            ],
            'zona_radius' => [
                'label' => 'Zona Radius',
                'rules' => 'required',
                'errors' => [
                    'required' => 'Jangkauan {field} tidak boleh kosong',
                ]
            ],
        ])) {
            $foto_tilas = $this->request->getFile('foto_tilas');
            $nama_file_foto = $foto_tilas->getRandomName();
            // jika lolos validasi
            $data = [
                'nama_tilas' => $this->request->getPost('nama_tilas'),
                'foto_tilas' => $nama_file_foto,
                'alamat_tilas' => $this->request->getPost('alamat_tilas'),
                'latitude' => $this->request->getPost('latitude'),
                'longitude' => $this->request->getPost('longitude'),
                'zona_radius' => $this->request->getPost('zona_radius'),
            ];
            $foto_tilas->move('db-foto', $nama_file_foto);
            //kirim data ke function insertTilas di ModelTilas
            $this->ModelTilas->getTilas($data);
            //notifikasi data berhasil disimpan
            session()->setFlashdata('pesan', 'Data berhasil disimpan !');
            return redirect()->to('Admin/InputData');
        } else {
            // jika gagal validasi, redirect ke form input dengan pesan error
            return redirect()->to('Admin/InputData')->withInput();
        }
    }

    public function editTilas($id_tilas)
    {
        $data = [
            'judul' => 'Edit Data Tilas',
            'menu' => 'input',
            'page' => 'admin/v_edit_lokasi',
            'tilas' => $this->ModelTilas->getDataById($id_tilas),
        ];
        return view('template_backend', $data);
    }

    public function updateTilas($id_tilas)
    {
        if ($this->validate([
            'nama_tilas' => [
                'label' => 'Nama Tilas',
                'rules' => 'required',
                'errors' => [
                    'required' => '{field} tidak boleh kosong',
                ]
            ],
            'foto_tilas' => [
                'label' => 'Foto Tilas',
                'rules' => 'max_size[foto_tilas,2048]|mime_in[foto_tilas,image/jpg,image/jpeg,image/png]',
                'errors' => [
                    'max_size' => 'Ukuran{field} melebihi ukuran maksimum 2MB',
                    'mime_in' => 'Format {field} harus berupa (JPG, JPEG, PNG)',
                ]
            ],
            'alamat_tilas' => [
                'label' => 'Alamat Tilas',
                'rules' => 'required',
                'errors' => [
                    'required' => '{field} tidak boleh kosong',
                ]
            ],
            'latitude' => [
                'label' => 'Latitude',
                'rules' => 'required|numeric',
                'errors' => [
                    'required' => '{field} tidak boleh kosong',
                    'numeric' => '{field} harus berupa angka',
                ]
            ],
            'longitude' => [
                'label' => 'Longitude',
                'rules' => 'required|numeric',
                'errors' => [
                    'required' => '{field} tidak boleh kosong',
                    'numeric' => '{field} harus berupa angka',
                ]
            ],
            'zona_radius' => [
                'label' => 'Zona Radius',
                'rules' => 'required',
                'errors' => [
                    'required' => 'Jangkauan {field} tidak boleh kosong',
                ]
            ],
        ])) {
            $foto_tilas = $this->request->getFile('foto_tilas');

            $tilas = $this->ModelTilas->getDataById($id_tilas);
            if ($foto_tilas->getError() == 4) {
                $nama_file_foto = $tilas['foto_tilas'];
            } else {
                $nama_file_foto = $foto_tilas->getRandomName();
                $foto_tilas->move('db-foto', $nama_file_foto);
            }
            // jika lolos validasi
            $data = [
                'id_tilas' => $id_tilas,
                'nama_tilas' => $this->request->getPost('nama_tilas'),
                'foto_tilas' => $nama_file_foto,
                'alamat_tilas' => $this->request->getPost('alamat_tilas'),
                'latitude' => $this->request->getPost('latitude'),
                'longitude' => $this->request->getPost('longitude'),
                'zona_radius' => $this->request->getPost('zona_radius'),
            ];

            //kirim data ke function insertTilas di ModelTilas
            $this->ModelTilas->updateTilas($data);
            //notifikasi data berhasil disimpan
            session()->setFlashdata('pesan', 'Data berhasil diubah !');
            return redirect()->to('Admin/DataLokasi');
        } else {
            // jika gagal validasi, redirect ke form input dengan pesan error
            return redirect()->to('Admin/InputData/editTilas/' . $id_tilas)->withInput();
        }
    }

    public function deleteTilas($id_tilas)
    {
        $data = [
            'id_tilas' => $id_tilas,
        ];

        //kirim data ke function insertTilas di ModelTilas
        $this->ModelTilas->deleteData($data);
        //notifikasi data berhasil disimpan
        session()->setFlashdata('pesan', 'Data berhasil dihapus !');
        return redirect()->to('Admin/DataLokasi');
    }
}
