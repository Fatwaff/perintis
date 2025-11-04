<?php

namespace App\Models;

use CodeIgniter\Model;
// use CodeIgniter\Database\ConnectionInterface;


class VersionModel extends Model
{
    protected $db;
    // protected $table      = 'agendamri_version';
    // protected $primaryKey = 'id_version_apps';
    // protected $useAutoIncrement = true;
    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }
    public function getAllVersion($length, $start, $search)
    {
        return $this->db->table('agendamri_version')
            ->select('*')
            // ->where('active', 1)
            ->like('keterangan', $search)
            ->get($start, $length)
            ->getResultArray();
    }

    public function getCountAllVersion($length, $start, $search)
    {

        $count = array();
        // $this->db->select('count(id_version_apps) as recordsFiltered');
        $count['recordsFiltered'] = $this->db->table('agendamri_version')
            ->select('count(id_version_apps) as recordsFiltered')
            // ->where('active', 1)
            ->like('keterangan', $search)
            ->get()
            ->getRowArray()['recordsFiltered'];

        $count['recordsTotal'] = $this->db->table('agendamri_version')
            ->select('count(id_version_apps) as recordsTotal')
            // ->where('active', 1)
            ->like('keterangan', $search)
            ->get()
            ->getRowArray()['recordsTotal'];

        return $count;
    }

    public function getVersionById($id_version_apps)
    {
        return $this->db->table('agendamri_version')
            ->select('*')
            // ->where('active', 1)
            ->where('id_version_apps', $id_version_apps)
            ->get()
            ->getRowArray();
    }

    public function insert_version($data)
    {
        $this->db->table('agendamri_version')
            ->insert($data);
        return $this->db->insertID();
    }

    public function update_version($data)
    {
        $this->db->table('agendamri_version')
            ->where('id_version_apps', $data['id_version_apps'])
            ->update($data);
        return $data['id_version_apps'];
    }


    public function delete_version($data)
    {
        $this->db->table('agendamri_version')
            ->where('id_version_apps', $data['id_version_apps'])
            ->update($data);
        return $data['id_version_apps'];
    }
}
