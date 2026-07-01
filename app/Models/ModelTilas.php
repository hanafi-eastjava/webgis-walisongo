<?php

namespace App\Models;

use CodeIgniter\Model;

class ModelTilas extends Model
{
    protected $table      = 'tbl_tilas';
    protected $primaryKey = 'id_tilas';
    protected $allowedFields = ['nama_tilas', 'foto_tilas', 'alamat_tilas', 'latitude', 'longitude', 'zona_radius'];

    /* fungsi menyimpan semua data */
    public function getTilas($data)
    {
        return $this->insert($data);
    }

    /* fungsi mengambil semua data */
    public function getAllData()
    {
        return $this->db->table('tbl_tilas')
        ->get()->getResultArray();
    }

    /* fungsi mengambil data berdasarkan ID */
    public function getDataById($id_tilas)
    {
        return $this->db->table('tbl_tilas')
        ->where('id_tilas', $id_tilas)
        ->get()->getRowArray();
    }

    /* fungsi mengupdate data */
    public function updateTilas($data)
    {
        $this->db->table('tbl_tilas')
        ->where('id_tilas', $data['id_tilas'])
        ->update($data);
    }

        /* fungsi menghapus data */
        public function deleteData($data)
        {
            $this->db->table('tbl_tilas')
            ->where('id_tilas', $data['id_tilas'])
            ->delete($data);
        }
}
