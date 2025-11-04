<?php

namespace App\Models;

use CodeIgniter\Model;
// use CodeIgniter\Database\ConnectionInterface;


class ThresholdModel extends Model
{
    protected $db;
    // protected $table      = 'ref_setting';
    // protected $primaryKey = 'id_setting';
    // protected $useAutoIncrement = true;
    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    public function getAllSettingThreshold($length, $start, $search)
    {
        return $this->db->table('ref_setting')
            ->select('*')
            ->where('active', 1)
            ->like('nm_setting', $search)
            ->orderBy('id_setting', 'desc')
            ->get($start, $length)
            ->getResultArray();
    }

    public function getCountAllSettingThreshold($length, $start, $search)
    {

        $count = array();
        $count['recordsFiltered'] = $this->db->table('ref_setting')
            ->select('count(id_setting) as recordsFiltered')
            ->where('active', 1)
            ->like('nm_setting', $search)
            ->get()
            ->getRowArray()['recordsFiltered'];

        $count['recordsTotal'] = $this->db->table('ref_setting')
            ->select('count(id_setting) as recordsTotal')
            ->where('active', 1)
            ->like('nm_setting', $search)
            ->get()
            ->getRowArray()['recordsTotal'];

        return $count;
    }

    public function getThresholdById($id_setting)
    {
        return $this->db->table('ref_setting')
            ->select('*')
            ->where('active', 1)
            ->where('id_setting', $id_setting)
            ->get()
            ->getRowArray();
    }

    public function insert_threshold($data)
    {
        $this->db->table('ref_setting')
            ->insert($data);
        return $this->db->insertID();
    }

    public function update_threshold($data)
    {
        $this->db->table('ref_setting')
            ->where('id_setting', $data['id_setting'])
            ->update($data);
        return $data['id_setting'];
    }


    public function delete_threshold($data)
    {
        $this->db->table('ref_setting')
            ->where('id_setting', $data['id_setting'])
            ->update($data);
        return $data['id_setting'];
    }
}
