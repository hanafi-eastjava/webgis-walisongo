<?php

namespace App\Models;

use CodeIgniter\Model;

class ModelLokasi extends Model
{
    protected $table      = 'tbl_lokasi';
    protected $primaryKey = 'id_lokasi';
    protected $allowedFields = ['nama_lokasi', 'alamat_lokasi', 'latitude', 'longitude', 'zona_radius', 'foto_lokasi', 'wilayah_lokasi'];

    /* fungsi menyimpan semua data */
    public function insertLokasi($data)
    {
        return $this->insert($data);
    }

    /* fungsi mengambil semua data */
    public function getAllData()
    {
        return $this->db->table('tbl_lokasi')
        ->get()->getResultArray();
    }
    
    /* fungsi mengambil data berdasarkan ID */
    public function getDataById($id_lokasi)
    {
        return $this->db->table('tbl_lokasi')
        ->where('id_lokasi', $id_lokasi)
        ->get()->getRowArray();
    }

    /* fungsi mengupdate data */
    public function updateLokasi($data)
    {
        $this->db->table('tbl_lokasi')
        ->where('id_lokasi', $data['id_lokasi'])
        ->update($data);
    }

    /* fungsi mengupdate data */
     public function updateLokasisunanampel($data)
    {
        $this->db->table('tbl_lokasi')
        ->where('id_lokasi', $data['id_lokasi'])
        ->update($data);
    }

    /* fungsi mengupdate data */
     public function updateLokasisunanbonang($data)
    {
        $this->db->table('tbl_lokasi')
        ->where('id_lokasi', $data['id_lokasi'])
        ->update($data);
    }

    /* fungsi mengupdate data */
     public function updateLokasisunangiri($data)
    {
        $this->db->table('tbl_lokasi')
        ->where('id_lokasi', $data['id_lokasi'])
        ->update($data);
    }

    /* fungsi mengupdate data */
     public function updateLokasisunandrajat($data)
    {
        $this->db->table('tbl_lokasi')
        ->where('id_lokasi', $data['id_lokasi'])
        ->update($data);
    }

    /* fungsi mengupdate data */
     public function updateLokasisunankalijaga($data)
    {
        $this->db->table('tbl_lokasi')
        ->where('id_lokasi', $data['id_lokasi'])
        ->update($data);
    }

    /* fungsi mengupdate data */
     public function updateLokasisunankudus($data)
    {
        $this->db->table('tbl_lokasi')
        ->where('id_lokasi', $data['id_lokasi'])
        ->update($data);
    }

    /* fungsi mengupdate data */
     public function updateLokasisunanmuria($data)
    {
        $this->db->table('tbl_lokasi')
        ->where('id_lokasi', $data['id_lokasi'])
        ->update($data);
    }

    /* fungsi mengupdate data */
     public function updateLokasisunangunungjati($data)
    {
        $this->db->table('tbl_lokasi')
        ->where('id_lokasi', $data['id_lokasi'])
        ->update($data);
    }

    /* fungsi menghapus data */
    public function deleteData($data)
    {
        $this->db->table('tbl_lokasi')
            ->where('id_lokasi', $data['id_lokasi'])
            ->delete($data);
    }
}
