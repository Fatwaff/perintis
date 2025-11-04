<?php

namespace App\Models;

use CodeIgniter\Model;
// use CodeIgniter\Database\ConnectionInterface;


class BuModel extends Model
{
    protected $db;
    // protected $table      = 'sso.ref_bu';
    // protected $primaryKey = 'id_bu';
    // protected $useAutoIncrement = true;
    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    public function getAllBu($length, $start, $search)
    {
        return $this->db->table('sso.ref_bu')
            ->select('*')
            ->where('active', 1)
            ->like('nm_bu', $search)
            ->get($length, $start)
            ->getResultArray();
    }

    public function getCountAllBu($length, $start, $search)
    {

        $count = array();
        // $this->db->select('count(id_bu) as recordsFiltered');
        $count['recordsFiltered'] = $this->db->table('sso.ref_bu')
            ->select('count(id_bu) as recordsFiltered')
            ->where('active', 1)
            ->like('nm_bu', $search)
            ->get()
            ->getRowArray()['recordsFiltered'];

        $count['recordsTotal'] = $this->db->table('sso.ref_bu')
            ->select('count(id_bu) as recordsTotal')
            ->where('active', 1)
            ->like('nm_bu', $search)
            ->get()
            ->getRowArray()['recordsTotal'];

        return $count;
    }

    public function getBuById($id_bu)
    {
        return $this->db->table('sso.ref_bu')
            ->select('*')
            ->where('active', 1)
            ->where('id_bu', $id_bu)
            ->get()
            ->getRowArray();
    }

    //MENU GROUPS ACCESS PAGE

    public function getAllBuAccess($length, $start, $search, $id_bu)
    {
        return $this->db->table('ref_bu_access a')
            ->select('a.*, b.nm_user')
            ->join('sso.ref_user b', 'a.id_user = b.id_user', 'left')
            ->where('a.active', 1)
            ->where('a.id_bu', $id_bu)
            ->like('b.nm_user', $search)
            ->get($start, $length)
            ->getResultArray();
    }

    public function getCountAllBuAccess($length, $start, $search, $id_bu)
    {

        $count = array();

        $count['recordsFiltered'] = $this->db->table('ref_bu_access a')
            ->select('count(a.id_bu) as recordsFiltered')
            ->join('sso.ref_user b', 'a.id_user = b.id_user', 'left')
            ->where('a.active', 1)
            ->where('a.id_bu', $id_bu)
            ->like('b.nm_user', $search)
            ->get()
            ->getRowArray()['recordsFiltered'];

        $count['recordsTotal'] = $this->db->table('ref_bu_access')
            ->select('count(id_bu) as recordsTotal')
            ->where('active', 1)
            ->where('id_bu', $id_bu)
            ->get()
            ->getRowArray()['recordsTotal'];

        return $count;
    }

    public function getBuAccessById($id_bu_access)
    {
        return $this->db->table('ref_bu_access')
            ->select('*')
            ->where('active', 1)
            ->where('id_bu_access', $id_bu_access)
            ->get()
            ->getRowArray();
    }

    public function insertBuAccess($data)
    {
        $this->db->table('ref_bu_access')
            ->insert($data);
        return $this->db->insertID();
    }

    public function updateBuAccess($data)
    {
        $this->db->table('ref_bu_access')
            ->where('id_bu_access', $data['id_bu_access'])
            ->update($data);
        return $data['id_bu_access'];
    }


    public function deleteBuAccess($data)
    {
        $this->db->table('ref_bu_access')
            ->where('id_bu_access', $data['id_bu_access'])
            ->update($data);
        return $data['id_bu_access'];
    }

    public function comboboxUser()
    {
        return $this->db->table('sso.ref_user')
            ->select('id_user, nm_user, username')
            ->where('active', 1)
            ->get()
            ->getResultArray();
    }
}
