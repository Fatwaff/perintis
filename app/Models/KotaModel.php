<?php

namespace App\Models;

use CodeIgniter\Model;
// use CodeIgniter\Database\ConnectionInterface;


class KotaModel extends Model
{
    protected $db;
    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    public function getAllKota($length, $start, $search, $active = '')
    {
        $query = $this->db->table('ref_kota a')
            ->select('a.*');
        if ($active == '') {
            $query->whereIn('a.active', [1, 2]);
        } else {
            $query->where('a.active', $active);
        }
        $result = $query->groupStart()
            ->like('a.nm_kota', $search)
            ->groupEnd()
            ->orderBy('a.active')
            ->get($length, $start)
            ->getResultArray();

        return $result;
    }

    public function getCountAllKota($length, $start, $search, $active = '')
    {
        $count = array();

        $query = $this->db->table('ref_kota a')
            ->select('count(a.id_kota) as recordsFiltered');
        if ($active == '') {
            $query->whereIn('a.active', [1, 2]);
        } else {
            $query->where('a.active', $active);
        }

        $count['recordsFiltered'] =  $query->groupStart()
            ->like('a.nm_kota', $search)
            ->groupEnd()
            ->orderBy('a.active')
            ->get()
            ->getRowArray()['recordsFiltered'];

        $query = $this->db->table('ref_kota a')
            ->select('count(a.id_kota) as recordsTotal')
            ->whereIn('a.active', [1, 2]);

        $count['recordsTotal'] = $query->get()
            ->getRowArray()['recordsTotal'];

        return $count;
    }

    public function getKotaById($id_kota)
    {
        return $this->db->table('ref_kota')
            ->select('*')
            ->whereIn('active', [1, 2])
            ->where('id_kota', $id_kota)
            ->get()
            ->getRowArray();
    }

    public function insertKota($data)
    {
        $this->db->table('ref_kota')
            ->insert($data);
        return $this->db->insertID();
    }

    public function updateKota($data)
    {
        $this->db->table('ref_kota')
            ->where('id_kota', $data['id_kota'])
            ->update($data);
        return $data['id_kota'];
    }

    public function deleteKota($data)
    {
        $this->db->table('ref_kota')
            ->where('id_kota', $data['id_kota'])
            ->update($data);
        return $data['id_kota'];
    }
}
