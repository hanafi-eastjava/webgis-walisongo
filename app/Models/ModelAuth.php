<?php

namespace App\Models;

use CodeIgniter\Model;

class ModelAuth extends Model
{
    public function loginAdmin($username, $password)
    {
        return $this->db->table('admin-login')
        ->where([
            'username' => $username,
            'password' => $password,
        ])->get()->getRowArray();
    }
}