<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ModelAuth;

class Auth extends BaseController
{
    public function __construct()
    {
        $this->ModelAuth = new ModelAuth();
    }

    public function index()
    {
        return view('v_login');
    }

    public function loginAdmin()
    {
        if ($this->validate([
            'username' => [
                'label' => 'Username',
                'rules' => 'required',
                'errors' => [
                    'required' => '{field} Tidak boleh kosong'
                ]
            ],
            'password' => [
                'label' => 'Password',
                'rules' => 'required',
                'errors' => [
                    'required' => '{field} Tidak boleh kosong'
                ]
            ],
        ])) {
            $username = $this->request->getPost('username');
            $password = $this->request->getPost('password');

            $cek = $this->ModelAuth->loginAdmin($username, $password);
            if ($cek) {
                session()->set('id', $cek['id']);
                session()->set('username', $cek['username']);

                return redirect()->to('Admin/Dashboard');
            } else {
                session()->setFlashdata('pesan', 'Username atau Password salah!');
                return redirect()->to('Auth');
            }
        } else {
            return view('v_login');
        }
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('Auth');
    }
}
