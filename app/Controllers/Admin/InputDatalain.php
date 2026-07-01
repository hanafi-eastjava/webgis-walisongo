<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ModelLokasi;
use CodeIgniter\HTTP\ResponseInterface;

class InputDatalain extends BaseController
{

    public function __construct()
    {
        $this->ModelLokasi = new ModelLokasi();
    }

    public function index()
    {
        $data = [
            'judul' => 'Input Data Lokasi > Sunan Gresik',
            'menu' => 'sunangresik',
            'page' => 'admin/v_input_s_gresik',
        ];
        return view('template_backend', $data);
    }

    public function inputSunanampel()
    {
        $data = [
            'judul' => 'Input Data Lokasi > Sunan Ampel',
            'menu' => 'sunanampel',
            'page' => 'admin/v_input_s_ampel',
        ];
        return view('template_backend', $data);
    }

    public function inputSunanbonang()
    {
        $data = [
            'judul' => 'Input Data Lokasi > Sunan Bonang',
            'menu' => 'sunanbonang',
            'page' => 'admin/v_input_s_bonang',
        ];
        return view('template_backend', $data);
    }

    public function inputSunangiri()
    {
        $data = [
            'judul' => 'Input Data Lokasi > Sunan Giri',
            'menu' => 'sunangiri',
            'page' => 'admin/v_input_s_giri',
        ];
        return view('template_backend', $data);
    }

    public function inputSunandrajat()
    {
        $data = [
            'judul' => 'Input Data Lokasi > Sunan Drajat',
            'menu' => 'sunandrajat',
            'page' => 'admin/v_input_s_drajat',
        ];
        return view('template_backend', $data);
    }

    public function inputSunankalijaga()
    {
        $data = [
            'judul' => 'Input Data Lokasi > Sunan Kalijaga',
            'menu' => 'sunankalijaga',
            'page' => 'admin/v_input_s_kalijaga',
        ];
        return view('template_backend', $data);
    }

    public function inputSunankudus()
    {
        $data = [
            'judul' => 'Input Data Lokasi > Sunan Kudus',
            'menu' => 'sunankudus',
            'page' => 'admin/v_input_s_kudus',
        ];
        return view('template_backend', $data);
    }

    public function inputSunanmuria()
    {
        $data = [
            'judul' => 'Input Data Lokasi > Sunan Muria',
            'menu' => 'sunanmuria',
            'page' => 'admin/v_input_s_muria',
        ];
        return view('template_backend', $data);
    }

    public function inputSunangunungjati()
    {
        $data = [
            'judul' => 'Input Data Lokasi > Sunan Gunung Jati',
            'menu' => 'sunangunungjati',
            'page' => 'admin/v_input_s_gunungjati',
        ];
        return view('template_backend', $data);
    }

    public function insertLokasi()
    {
        if ($this->validate([
            'nama_lokasi' => [
                'label' => 'Nama Lokasi',
                'rules' => 'required',
                'errors' => [
                    'required' => '{field} tidak boleh kosong',
                ]
            ],
            'alamat_lokasi' => [
                'label' => 'Alamat Lokasi',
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
            'foto_lokasi' => [
                'label' => 'Foto Lokasi',
                'rules' => 'uploaded[foto_lokasi]|max_size[foto_lokasi,2048]|mime_in[foto_lokasi,image/jpg,image/jpeg,image/png]',
                'errors' => [
                    'uploaded' => '{field} tidak boleh kosong',
                    'max_size' => 'Ukuran{field} melebihi ukuran maksimum 2MB',
                    'mime_in' => 'Format {field} harus berupa (JPG, JPEG, PNG)',
                ]
            ],
            'wilayah_lokasi' => [
                'label' => 'Wilayah Lokasi',
                'rules' => 'required',
                'errors' => [
                    'required' => '{field} tidak boleh kosong',
                ]
            ],
        ])) {
            $foto_lokasi = $this->request->getFile('foto_lokasi');
            $nama_file_foto = $foto_lokasi->getRandomName();
            // jika lolos validasi
            $data = [
                'nama_lokasi' => $this->request->getPost('nama_lokasi'),
                'alamat_lokasi' => $this->request->getPost('alamat_lokasi'),
                'latitude' => $this->request->getPost('latitude'),
                'longitude' => $this->request->getPost('longitude'),
                'zona_radius' => $this->request->getPost('zona_radius'),
                'foto_lokasi' => $nama_file_foto,
                'wilayah_lokasi' => $this->request->getPost('wilayah_lokasi'),
            ];
            $foto_lokasi->move('db-fotolokasi', $nama_file_foto);
            //kirim data ke function insertLokasi di ModelLokasi
            $this->ModelLokasi->insertLokasi($data);
            //notifikasi data berhasil disimpan
            session()->setFlashdata('pesan', 'Data berhasil disimpan !');
            return redirect()->to('Admin/DataLokasi/dataLokasilain');
        } else {
            // jika gagal validasi, redirect ke form input dengan pesan error
            return redirect()->to('Admin/InputDatalain')->withInput();
        }
    }

    // Method generic untuk edit dengan routing dinamis berdasarkan wilayah
    public function editLokasi($id_lokasi)
    {
        $lokasi = $this->ModelLokasi->getDataById($id_lokasi);

        // Mapping wilayah ke slug untuk nama view
        $wilayahMapping = [
            'sunan gresik' => 'gresik',
            'sunan ampel' => 'ampel',
            'sunan bonang' => 'bonang',
            'sunan giri' => 'giri',
            'sunan drajat' => 'drajat',
            'sunan kalijaga' => 'kalijaga',
            'sunan kudus' => 'kudus',
            'sunan muria' => 'muria',
            'sunan gunung jati' => 'gunungjati',
        ];

        // Tentukan slug berdasarkan wilayah, default ke 'gresik'
        $wilayahSlug = $wilayahMapping[strtolower($lokasi['wilayah_lokasi'])] ?? 'gresik';

        $data = [
            'judul' => 'Edit Data Lokasi',
            'menu' => 'input',
            'page' => 'admin/v_edit_s_' . $wilayahSlug,
            'lokasi' => $lokasi,
            'wilayahSlug' => $wilayahSlug,
        ];
        return view('template_backend', $data);
    }

    public function updateLokasi($id_lokasi)
    {
        if ($this->validate([
            'nama_lokasi' => [
                'label' => 'Nama Lokasi',
                'rules' => 'required',
                'errors' => [
                    'required' => '{field} tidak boleh kosong',
                ]
            ],
            'alamat_lokasi' => [
                'label' => 'Alamat Lokasi',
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
            'foto_lokasi' => [
                'label' => 'Foto Lokasi',
                'rules' => 'max_size[foto_lokasi,2048]|mime_in[foto_lokasi,image/jpg,image/jpeg,image/png]',
                'errors' => [
                    'max_size' => 'Ukuran{field} melebihi ukuran maksimum 2MB',
                    'mime_in' => 'Format {field} harus berupa (JPG, JPEG, PNG)',
                ]
            ],
            'wilayah_lokasi' => [
                'label' => 'Wilayah Lokasi',
                'rules' => 'required',
                'errors' => [
                    'required' => 'Jangkauan {field} tidak boleh kosong',
                ]
            ],
        ])) {
            $foto_lokasi = $this->request->getFile('foto_lokasi');

            $lokasi = $this->ModelLokasi->getDataById($id_lokasi);
            if ($foto_lokasi->getError() == 4) {
                $nama_file_foto = $lokasi['foto_lokasi'];
            } else {
                $nama_file_foto = $foto_lokasi->getRandomName();
                $foto_lokasi->move('db-fotolokasi', $nama_file_foto);
            }
            // jika lolos validasi
            $data = [
                'id_lokasi' => $id_lokasi,
                'nama_lokasi' => $this->request->getPost('nama_lokasi'),
                'alamat_lokasi' => $this->request->getPost('alamat_lokasi'),
                'latitude' => $this->request->getPost('latitude'),
                'longitude' => $this->request->getPost('longitude'),
                'foto_lokasi' => $nama_file_foto,
                'zona_radius' => $this->request->getPost('zona_radius'),
                'wilayah_lokasi' => $this->request->getPost('wilayah_lokasi'),
            ];

            //kirim data ke function updateLokasi di ModelLokasi
            $this->ModelLokasi->updateLokasi($data);
            //notifikasi data berhasil disimpan
            session()->setFlashdata('pesan', 'Data berhasil diubah !');
            return redirect()->to('Admin/DataLokasi/dataLokasilain');
        } else {
            // jika gagal validasi, redirect ke form input dengan pesan error
            return redirect()->to('Admin/InputDatalain/editLokasi/' . $id_lokasi)->withInput();
        }
    }

    public function updateLokasiampel($id_lokasi)
    {
        if ($this->validate([
            'nama_lokasi' => [
                'label' => 'Nama Lokasi',
                'rules' => 'required',
                'errors' => [
                    'required' => '{field} tidak boleh kosong',
                ]
            ],
            'alamat_lokasi' => [
                'label' => 'Alamat Lokasi',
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
            'foto_lokasi' => [
                'label' => 'Foto Lokasi',
                'rules' => 'max_size[foto_lokasi,2048]|mime_in[foto_lokasi,image/jpg,image/jpeg,image/png]',
                'errors' => [
                    'max_size' => 'Ukuran{field} melebihi ukuran maksimum 2MB',
                    'mime_in' => 'Format {field} harus berupa (JPG, JPEG, PNG)',
                ]
            ],
            'wilayah_lokasi' => [
                'label' => 'Wilayah Lokasi',
                'rules' => 'required',
                'errors' => [
                    'required' => 'Jangkauan {field} tidak boleh kosong',
                ]
            ],
        ])) {
            $foto_lokasi = $this->request->getFile('foto_lokasi');

            $lokasi = $this->ModelLokasi->getDataById($id_lokasi);
            if ($foto_lokasi->getError() == 4) {
                $nama_file_foto = $lokasi['foto_lokasi'];
            } else {
                $nama_file_foto = $foto_lokasi->getRandomName();
                $foto_lokasi->move('db-fotolokasi', $nama_file_foto);
            }
            // jika lolos validasi
            $data = [
                'id_lokasi' => $id_lokasi,
                'nama_lokasi' => $this->request->getPost('nama_lokasi'),
                'alamat_lokasi' => $this->request->getPost('alamat_lokasi'),
                'latitude' => $this->request->getPost('latitude'),
                'longitude' => $this->request->getPost('longitude'),
                'foto_lokasi' => $nama_file_foto,
                'zona_radius' => $this->request->getPost('zona_radius'),
                'wilayah_lokasi' => $this->request->getPost('wilayah_lokasi'),
            ];

            //kirim data ke function updateLokasi di ModelLokasi
            $this->ModelLokasi->updateLokasisunanampel($data);
            //notifikasi data berhasil disimpan
            session()->setFlashdata('pesan', 'Data berhasil diubah !');
            return redirect()->to('Admin/DataLokasi/dataLokasilain');
        } else {
            // jika gagal validasi, redirect ke form input dengan pesan error
            return redirect()->to('Admin/InputDatalain/editLokasi/' . $id_lokasi)->withInput();
        }
    }

    public function updateLokasibonang($id_lokasi)
    {
        if ($this->validate([
            'nama_lokasi' => [
                'label' => 'Nama Lokasi',
                'rules' => 'required',
                'errors' => [
                    'required' => '{field} tidak boleh kosong',
                ]
            ],
            'alamat_lokasi' => [
                'label' => 'Alamat Lokasi',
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
            'foto_lokasi' => [
                'label' => 'Foto Lokasi',
                'rules' => 'max_size[foto_lokasi,2048]|mime_in[foto_lokasi,image/jpg,image/jpeg,image/png]',
                'errors' => [
                    'max_size' => 'Ukuran{field} melebihi ukuran maksimum 2MB',
                    'mime_in' => 'Format {field} harus berupa (JPG, JPEG, PNG)',
                ]
            ],
            'wilayah_lokasi' => [
                'label' => 'Wilayah Lokasi',
                'rules' => 'required',
                'errors' => [
                    'required' => 'Jangkauan {field} tidak boleh kosong',
                ]
            ],
        ])) {
            $foto_lokasi = $this->request->getFile('foto_lokasi');

            $lokasi = $this->ModelLokasi->getDataById($id_lokasi);
            if ($foto_lokasi->getError() == 4) {
                $nama_file_foto = $lokasi['foto_lokasi'];
            } else {
                $nama_file_foto = $foto_lokasi->getRandomName();
                $foto_lokasi->move('db-fotolokasi', $nama_file_foto);
            }
            // jika lolos validasi
            $data = [
                'id_lokasi' => $id_lokasi,
                'nama_lokasi' => $this->request->getPost('nama_lokasi'),
                'alamat_lokasi' => $this->request->getPost('alamat_lokasi'),
                'latitude' => $this->request->getPost('latitude'),
                'longitude' => $this->request->getPost('longitude'),
                'foto_lokasi' => $nama_file_foto,
                'zona_radius' => $this->request->getPost('zona_radius'),
                'wilayah_lokasi' => $this->request->getPost('wilayah_lokasi'),
            ];

            //kirim data ke function updateLokasi di ModelLokasi
            $this->ModelLokasi->updateLokasisunanbonang($data);
            //notifikasi data berhasil disimpan
            session()->setFlashdata('pesan', 'Data berhasil diubah !');
            return redirect()->to('Admin/DataLokasi/dataLokasilain');
        } else {
            // jika gagal validasi, redirect ke form input dengan pesan error
            return redirect()->to('Admin/InputDatalain/editLokasi/' . $id_lokasi)->withInput();
        }
    }

    public function updateLokasigiri($id_lokasi)
    {
        if ($this->validate([
            'nama_lokasi' => [
                'label' => 'Nama Lokasi',
                'rules' => 'required',
                'errors' => [
                    'required' => '{field} tidak boleh kosong',
                ]
            ],
            'alamat_lokasi' => [
                'label' => 'Alamat Lokasi',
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
            'foto_lokasi' => [
                'label' => 'Foto Lokasi',
                'rules' => 'max_size[foto_lokasi,2048]|mime_in[foto_lokasi,image/jpg,image/jpeg,image/png]',
                'errors' => [
                    'max_size' => 'Ukuran{field} melebihi ukuran maksimum 2MB',
                    'mime_in' => 'Format {field} harus berupa (JPG, JPEG, PNG)',
                ]
            ],
            'wilayah_lokasi' => [
                'label' => 'Wilayah Lokasi',
                'rules' => 'required',
                'errors' => [
                    'required' => 'Jangkauan {field} tidak boleh kosong',
                ]
            ],
        ])) {
            $foto_lokasi = $this->request->getFile('foto_lokasi');

            $lokasi = $this->ModelLokasi->getDataById($id_lokasi);
            if ($foto_lokasi->getError() == 4) {
                $nama_file_foto = $lokasi['foto_lokasi'];
            } else {
                $nama_file_foto = $foto_lokasi->getRandomName();
                $foto_lokasi->move('db-fotolokasi', $nama_file_foto);
            }
            // jika lolos validasi
            $data = [
                'id_lokasi' => $id_lokasi,
                'nama_lokasi' => $this->request->getPost('nama_lokasi'),
                'alamat_lokasi' => $this->request->getPost('alamat_lokasi'),
                'latitude' => $this->request->getPost('latitude'),
                'longitude' => $this->request->getPost('longitude'),
                'foto_lokasi' => $nama_file_foto,
                'zona_radius' => $this->request->getPost('zona_radius'),
                'wilayah_lokasi' => $this->request->getPost('wilayah_lokasi'),
            ];

            //kirim data ke function updateLokasi di ModelLokasi
            $this->ModelLokasi->updateLokasisunangiri($data);
            //notifikasi data berhasil disimpan
            session()->setFlashdata('pesan', 'Data berhasil diubah !');
            return redirect()->to('Admin/DataLokasi/dataLokasilain');
        } else {
            // jika gagal validasi, redirect ke form input dengan pesan error
            return redirect()->to('Admin/InputDatalain/editLokasi/' . $id_lokasi)->withInput();
        }
    }

    public function updateLokasidrajat($id_lokasi)
    {
        if ($this->validate([
            'nama_lokasi' => [
                'label' => 'Nama Lokasi',
                'rules' => 'required',
                'errors' => [
                    'required' => '{field} tidak boleh kosong',
                ]
            ],
            'alamat_lokasi' => [
                'label' => 'Alamat Lokasi',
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
            'foto_lokasi' => [
                'label' => 'Foto Lokasi',
                'rules' => 'max_size[foto_lokasi,2048]|mime_in[foto_lokasi,image/jpg,image/jpeg,image/png]',
                'errors' => [
                    'max_size' => 'Ukuran{field} melebihi ukuran maksimum 2MB',
                    'mime_in' => 'Format {field} harus berupa (JPG, JPEG, PNG)',
                ]
            ],
            'wilayah_lokasi' => [
                'label' => 'Wilayah Lokasi',
                'rules' => 'required',
                'errors' => [
                    'required' => 'Jangkauan {field} tidak boleh kosong',
                ]
            ],
        ])) {
            $foto_lokasi = $this->request->getFile('foto_lokasi');

            $lokasi = $this->ModelLokasi->getDataById($id_lokasi);
            if ($foto_lokasi->getError() == 4) {
                $nama_file_foto = $lokasi['foto_lokasi'];
            } else {
                $nama_file_foto = $foto_lokasi->getRandomName();
                $foto_lokasi->move('db-fotolokasi', $nama_file_foto);
            }
            // jika lolos validasi
            $data = [
                'id_lokasi' => $id_lokasi,
                'nama_lokasi' => $this->request->getPost('nama_lokasi'),
                'alamat_lokasi' => $this->request->getPost('alamat_lokasi'),
                'latitude' => $this->request->getPost('latitude'),
                'longitude' => $this->request->getPost('longitude'),
                'foto_lokasi' => $nama_file_foto,
                'zona_radius' => $this->request->getPost('zona_radius'),
                'wilayah_lokasi' => $this->request->getPost('wilayah_lokasi'),
            ];

            //kirim data ke function updateLokasi di ModelLokasi
            $this->ModelLokasi->updateLokasisunandrajat($data);
            //notifikasi data berhasil disimpan
            session()->setFlashdata('pesan', 'Data berhasil diubah !');
            return redirect()->to('Admin/DataLokasi/dataLokasilain');
        } else {
            // jika gagal validasi, redirect ke form input dengan pesan error
            return redirect()->to('Admin/InputDatalain/editLokasi/' . $id_lokasi)->withInput();
        }
    }

    public function updateLokasikalijaga($id_lokasi)
    {
        if ($this->validate([
            'nama_lokasi' => [
                'label' => 'Nama Lokasi',
                'rules' => 'required',
                'errors' => [
                    'required' => '{field} tidak boleh kosong',
                ]
            ],
            'alamat_lokasi' => [
                'label' => 'Alamat Lokasi',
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
            'foto_lokasi' => [
                'label' => 'Foto Lokasi',
                'rules' => 'max_size[foto_lokasi,2048]|mime_in[foto_lokasi,image/jpg,image/jpeg,image/png]',
                'errors' => [
                    'max_size' => 'Ukuran{field} melebihi ukuran maksimum 2MB',
                    'mime_in' => 'Format {field} harus berupa (JPG, JPEG, PNG)',
                ]
            ],
            'wilayah_lokasi' => [
                'label' => 'Wilayah Lokasi',
                'rules' => 'required',
                'errors' => [
                    'required' => 'Jangkauan {field} tidak boleh kosong',
                ]
            ],
        ])) {
            $foto_lokasi = $this->request->getFile('foto_lokasi');

            $lokasi = $this->ModelLokasi->getDataById($id_lokasi);
            if ($foto_lokasi->getError() == 4) {
                $nama_file_foto = $lokasi['foto_lokasi'];
            } else {
                $nama_file_foto = $foto_lokasi->getRandomName();
                $foto_lokasi->move('db-fotolokasi', $nama_file_foto);
            }
            // jika lolos validasi
            $data = [
                'id_lokasi' => $id_lokasi,
                'nama_lokasi' => $this->request->getPost('nama_lokasi'),
                'alamat_lokasi' => $this->request->getPost('alamat_lokasi'),
                'latitude' => $this->request->getPost('latitude'),
                'longitude' => $this->request->getPost('longitude'),
                'foto_lokasi' => $nama_file_foto,
                'zona_radius' => $this->request->getPost('zona_radius'),
                'wilayah_lokasi' => $this->request->getPost('wilayah_lokasi'),
            ];

            //kirim data ke function updateLokasi di ModelLokasi
            $this->ModelLokasi->updateLokasisunankalijaga($data);
            //notifikasi data berhasil disimpan
            session()->setFlashdata('pesan', 'Data berhasil diubah !');
            return redirect()->to('Admin/DataLokasi/dataLokasilain');
        } else {
            // jika gagal validasi, redirect ke form input dengan pesan error
            return redirect()->to('Admin/InputDatalain/editLokasi/' . $id_lokasi)->withInput();
        }
    }

    public function updateLokasikudus($id_lokasi)
    {
        if ($this->validate([
            'nama_lokasi' => [
                'label' => 'Nama Lokasi',
                'rules' => 'required',
                'errors' => [
                    'required' => '{field} tidak boleh kosong',
                ]
            ],
            'alamat_lokasi' => [
                'label' => 'Alamat Lokasi',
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
            'foto_lokasi' => [
                'label' => 'Foto Lokasi',
                'rules' => 'max_size[foto_lokasi,2048]|mime_in[foto_lokasi,image/jpg,image/jpeg,image/png]',
                'errors' => [
                    'max_size' => 'Ukuran{field} melebihi ukuran maksimum 2MB',
                    'mime_in' => 'Format {field} harus berupa (JPG, JPEG, PNG)',
                ]
            ],
            'wilayah_lokasi' => [
                'label' => 'Wilayah Lokasi',
                'rules' => 'required',
                'errors' => [
                    'required' => 'Jangkauan {field} tidak boleh kosong',
                ]
            ],
        ])) {
            $foto_lokasi = $this->request->getFile('foto_lokasi');

            $lokasi = $this->ModelLokasi->getDataById($id_lokasi);
            if ($foto_lokasi->getError() == 4) {
                $nama_file_foto = $lokasi['foto_lokasi'];
            } else {
                $nama_file_foto = $foto_lokasi->getRandomName();
                $foto_lokasi->move('db-fotolokasi', $nama_file_foto);
            }
            // jika lolos validasi
            $data = [
                'id_lokasi' => $id_lokasi,
                'nama_lokasi' => $this->request->getPost('nama_lokasi'),
                'alamat_lokasi' => $this->request->getPost('alamat_lokasi'),
                'latitude' => $this->request->getPost('latitude'),
                'longitude' => $this->request->getPost('longitude'),
                'foto_lokasi' => $nama_file_foto,
                'zona_radius' => $this->request->getPost('zona_radius'),
                'wilayah_lokasi' => $this->request->getPost('wilayah_lokasi'),
            ];

            //kirim data ke function updateLokasi di ModelLokasi
            $this->ModelLokasi->updateLokasisunankudus($data);
            //notifikasi data berhasil disimpan
            session()->setFlashdata('pesan', 'Data berhasil diubah !');
            return redirect()->to('Admin/DataLokasi/dataLokasilain');
        } else {
            // jika gagal validasi, redirect ke form input dengan pesan error
            return redirect()->to('Admin/InputDatalain/editLokasi/' . $id_lokasi)->withInput();
        }
    }

    public function updateLokasimuria($id_lokasi)
    {
        if ($this->validate([
            'nama_lokasi' => [
                'label' => 'Nama Lokasi',
                'rules' => 'required',
                'errors' => [
                    'required' => '{field} tidak boleh kosong',
                ]
            ],
            'alamat_lokasi' => [
                'label' => 'Alamat Lokasi',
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
            'foto_lokasi' => [
                'label' => 'Foto Lokasi',
                'rules' => 'max_size[foto_lokasi,2048]|mime_in[foto_lokasi,image/jpg,image/jpeg,image/png]',
                'errors' => [
                    'max_size' => 'Ukuran{field} melebihi ukuran maksimum 2MB',
                    'mime_in' => 'Format {field} harus berupa (JPG, JPEG, PNG)',
                ]
            ],
            'wilayah_lokasi' => [
                'label' => 'Wilayah Lokasi',
                'rules' => 'required',
                'errors' => [
                    'required' => 'Jangkauan {field} tidak boleh kosong',
                ]
            ],
        ])) {
            $foto_lokasi = $this->request->getFile('foto_lokasi');

            $lokasi = $this->ModelLokasi->getDataById($id_lokasi);
            if ($foto_lokasi->getError() == 4) {
                $nama_file_foto = $lokasi['foto_lokasi'];
            } else {
                $nama_file_foto = $foto_lokasi->getRandomName();
                $foto_lokasi->move('db-fotolokasi', $nama_file_foto);
            }
            // jika lolos validasi
            $data = [
                'id_lokasi' => $id_lokasi,
                'nama_lokasi' => $this->request->getPost('nama_lokasi'),
                'alamat_lokasi' => $this->request->getPost('alamat_lokasi'),
                'latitude' => $this->request->getPost('latitude'),
                'longitude' => $this->request->getPost('longitude'),
                'foto_lokasi' => $nama_file_foto,
                'zona_radius' => $this->request->getPost('zona_radius'),
                'wilayah_lokasi' => $this->request->getPost('wilayah_lokasi'),
            ];

            //kirim data ke function updateLokasi di ModelLokasi
            $this->ModelLokasi->updateLokasisunanmuria($data);
            //notifikasi data berhasil disimpan
            session()->setFlashdata('pesan', 'Data berhasil diubah !');
            return redirect()->to('Admin/DataLokasi/dataLokasilain');
        } else {
            // jika gagal validasi, redirect ke form input dengan pesan error
            return redirect()->to('Admin/InputDatalain/editLokasi/' . $id_lokasi)->withInput();
        }
    }

    public function updateLokasigunungjati($id_lokasi)
    {
        if ($this->validate([
            'nama_lokasi' => [
                'label' => 'Nama Lokasi',
                'rules' => 'required',
                'errors' => [
                    'required' => '{field} tidak boleh kosong',
                ]
            ],
            'alamat_lokasi' => [
                'label' => 'Alamat Lokasi',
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
            'foto_lokasi' => [
                'label' => 'Foto Lokasi',
                'rules' => 'max_size[foto_lokasi,2048]|mime_in[foto_lokasi,image/jpg,image/jpeg,image/png]',
                'errors' => [
                    'max_size' => 'Ukuran{field} melebihi ukuran maksimum 2MB',
                    'mime_in' => 'Format {field} harus berupa (JPG, JPEG, PNG)',
                ]
            ],
            'wilayah_lokasi' => [
                'label' => 'Wilayah Lokasi',
                'rules' => 'required',
                'errors' => [
                    'required' => 'Jangkauan {field} tidak boleh kosong',
                ]
            ],
        ])) {
            $foto_lokasi = $this->request->getFile('foto_lokasi');

            $lokasi = $this->ModelLokasi->getDataById($id_lokasi);
            if ($foto_lokasi->getError() == 4) {
                $nama_file_foto = $lokasi['foto_lokasi'];
            } else {
                $nama_file_foto = $foto_lokasi->getRandomName();
                $foto_lokasi->move('db-fotolokasi', $nama_file_foto);
            }
            // jika lolos validasi
            $data = [
                'id_lokasi' => $id_lokasi,
                'nama_lokasi' => $this->request->getPost('nama_lokasi'),
                'alamat_lokasi' => $this->request->getPost('alamat_lokasi'),
                'latitude' => $this->request->getPost('latitude'),
                'longitude' => $this->request->getPost('longitude'),
                'foto_lokasi' => $nama_file_foto,
                'zona_radius' => $this->request->getPost('zona_radius'),
                'wilayah_lokasi' => $this->request->getPost('wilayah_lokasi'),
            ];

            //kirim data ke function updateLokasi di ModelLokasi
            $this->ModelLokasi->updateLokasisunangunungjati($data);
            //notifikasi data berhasil disimpan
            session()->setFlashdata('pesan', 'Data berhasil diubah !');
            return redirect()->to('Admin/DataLokasi/dataLokasilain');
        } else {
            // jika gagal validasi, redirect ke form input dengan pesan error
            return redirect()->to('Admin/InputDatalain/editLokasi/' . $id_lokasi)->withInput();
        }
    }

    public function deleteLokasi($id_lokasi)
    {
        $data = [
            'id_lokasi' => $id_lokasi,
        ];

        //kirim data ke function deleteData di ModelLokasi
        $this->ModelLokasi->deleteData($data);
        //notifikasi data berhasil disimpan
        session()->setFlashdata('pesan', 'Data berhasil dihapus !');
        return redirect()->to('Admin/DataLokasi/dataLokasilain');
    }
}
