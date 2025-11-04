<?php

namespace App\Models;

use CodeIgniter\Model;
// use CodeIgniter\Database\ConnectionInterface;


class LevelModel extends Model
{
    protected $db;
    // protected $table      = 'ref_level';
    // protected $primaryKey = 'id_level';
    // protected $useAutoIncrement = true;
    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }
    public function getAllLevel($length, $start, $search)
    {
        return $this->db->table('ref_level')
            ->select('*')
            ->where('active', 1)
            ->like('nm_level', $search)
            ->get($start, $length)
            ->getResultArray();
    }

    public function getCountAllLevel($length, $start, $search)
    {

        $count = array();
        // $this->db->select('count(id_level) as recordsFiltered');
        $count['recordsFiltered'] = $this->db->table('ref_level')
            ->select('count(id_level) as recordsFiltered')
            ->where('active', 1)
            ->like('nm_level', $search)
            ->get()
            ->getRowArray()['recordsFiltered'];

        $count['recordsTotal'] = $this->db->table('ref_level')
            ->select('count(id_level) as recordsTotal')
            ->where('active', 1)
            ->like('nm_level', $search)
            ->get()
            ->getRowArray()['recordsTotal'];

        return $count;
    }

    public function getLevelById($id_level)
    {
        return $this->db->table('ref_level')
            ->select('*')
            ->where('active', 1)
            ->where('id_level', $id_level)
            ->get()
            ->getRowArray();
    }

    public function insert_level($data)
    {
        $this->db->table('ref_level')
            ->insert($data);
        return $this->db->insertID();
    }

    public function update_level($data)
    {
        $this->db->table('ref_level')
            ->where('id_level', $data['id_level'])
            ->update($data);
        return $data['id_level'];
    }


    public function delete_level($data)
    {
        $this->db->table('ref_level')
            ->where('id_level', $data['id_level'])
            ->update($data);
        return $data['id_level'];
    }


    //MENU GROUPS ACCESS PAGE

    public function getAlllevel_groups_access($length, $start, $search, $id_level)
    {
        return $this->db->table('ref_menu_groups a')
            ->select('a.id_menu_groups, a.nm_menu_groups, 
                            COALESCE (( SELECT active FROM ref_menu_groups_access WHERE id_menu_groups = a.id_menu_groups AND id_level = ' . $id_level . ' ),0 ) as active,
                            COALESCE (( SELECT id_menu_groups_access FROM ref_menu_groups_access WHERE id_menu_groups = a.id_menu_groups AND id_level = ' . $id_level . ' ),0 ) as id_menu_groups_access')
            ->where('a.active', 1)
            ->like('a.nm_menu_groups', $search)
            ->get($start, $length)
            ->getResultArray();
    }

    public function getCountAlllevel_groups_access($length, $start, $search)
    {

        $count = array();
        // $this->db->select('count(id_menu_details) as recordsFiltered');
        $count['recordsFiltered'] = $this->db->table('ref_menu_groups')
            ->select('count(id_menu_groups) as recordsFiltered')
            ->where('active', 1)
            ->like('nm_menu_groups', $search)
            ->get()
            ->getRowArray()['recordsFiltered'];

        $count['recordsTotal'] = $this->db->table('ref_menu_groups')
            ->select('count(id_menu_groups) as recordsTotal')
            ->where('active', 1)
            ->like('nm_menu_groups', $search)
            ->get()
            ->getRowArray()['recordsTotal'];

        return $count;
    }


    public function save_groups_access_data($data)
    {
        $this->db->table('ref_menu_groups_access')
            ->insert($data);
        return $this->db->insertID();
    }

    public function update_groups_access_data($data)
    {
        $this->db->table('ref_menu_groups_access')
            ->where('id_menu_groups_access', $data['id_menu_groups_access'])
            ->update($data);
        return $data['id_menu_groups_access'];
    }



    //MENU DETAILS ACCESS PAGE

    public function getAlllevel_details_access($length, $start, $search, $id_level)
    {
        return $this->db->table('ref_menu_details a')
            ->select('a.id_menu_details, a.nm_menu_details, 
                            COALESCE (( SELECT active FROM ref_menu_details_access WHERE id_menu_details = a.id_menu_details AND id_level = ' . $id_level . ' ),0 ) as active,
                            COALESCE (( SELECT id_menu_details_access FROM ref_menu_details_access WHERE id_menu_details = a.id_menu_details AND id_level = ' . $id_level . ' ),0 ) as id_menu_details_access')
            ->where('a.active', 1)
            ->like('a.nm_menu_details', $search)
            ->get($start, $length)
            ->getResultArray();
    }

    public function getCountAlllevel_details_access($length, $start, $search)
    {

        $count = array();
        // $this->db->select('count(id_menu_details) as recordsFiltered');
        $count['recordsFiltered'] = $this->db->table('ref_menu_details')
            ->select('count(id_menu_details) as recordsFiltered')
            ->where('active', 1)
            ->like('nm_menu_details', $search)
            ->get()
            ->getRowArray()['recordsFiltered'];

        $count['recordsTotal'] = $this->db->table('ref_menu_details')
            ->select('count(id_menu_details) as recordsTotal')
            ->where('active', 1)
            ->like('nm_menu_details', $search)
            ->get()
            ->getRowArray()['recordsTotal'];

        return $count;
    }


    public function save_details_access_data($data)
    {
        $this->db->table('ref_menu_details_access')
            ->insert($data);
        return $this->db->insertID();
    }

    public function update_details_access_data($data)
    {
        $this->db->table('ref_menu_details_access')
            ->where('id_menu_details_access', $data['id_menu_details_access'])
            ->update($data);
        return $data['id_menu_details_access'];
    }

    public function getAccessMenuGroup($id_level)
    {
        return $this->db
            ->table('ref_menu_groups_access a')
            ->select('b.*, a.id_menu_groups_access, a.active as access_group')
            ->join('ref_menu_groups b', 'a.id_menu_groups = b.id_menu_groups')
            ->where('a.id_level', $id_level)
            ->where('b.active', 1)
            ->orderBy('b.position')
            ->get()
            ->getResultArray();
    }

    public function getAccessMenuDetail($id_level)
    {
        return $this->db
            ->table('ref_menu_details_access a')
            ->select('b.*, a.id_menu_details_access, a.active as access_detail, a.create_action, a.update_action, a.delete_action')
            ->join('ref_menu_details b', 'a.id_menu_details = b.id_menu_details')
            ->where('a.id_level', $id_level)
            ->where('b.active', 1)
            ->orderBy('b.position')
            ->get()
            ->getResultArray();
    }

    public function updateAccessMenuDetail($data)
    {

        $this->db->transBegin();

        $this->db->table('ref_menu_details_access')
            ->where('id_menu_details_access', $data['id_menu_details_access'])
            ->update($data);
        $update_menu_details_access =  $this->db->affectedRows();

        if ($this->db->transStatus() === FALSE || $update_menu_details_access < 1) {
            $this->db->transRollback();
            return FALSE;
        } else {
            $this->db->transCommit();
            return TRUE;
        }
    }

    public function updateAccessMenuGroup($data, $id_level)
    {
        $this->db->transBegin();

        // Inisialisasi variabel $update_details_access
        $update_details_access = 0;

        $this->db->table('ref_menu_groups_access')
            ->where('id_menu_groups_access', $data['id_menu_groups_access'])
            ->update($data);
        $update_groups_access =  $this->db->affectedRows();

        if ($data['active'] == 0) {
            $menu_groups = $this->db->table('ref_menu_groups_access')
                ->select('id_menu_groups')
                ->where('id_menu_groups_access', $data['id_menu_groups_access'])
                ->get()->getRowArray();

            $menu_details = $this->db->table('ref_menu_details a')
                ->select('b.id_menu_details')
                ->join('ref_menu_details_access b', 'a.id_menu_details = b.id_menu_details')
                ->where('a.id_menu_groups', $menu_groups['id_menu_groups'])
                ->where('b.active', 1)
                ->where('b.id_level', $id_level)
                ->get()->getResultArray();

            if (!empty($menu_details)) {
                $id_menu_details = array_unique(array_column($menu_details, 'id_menu_details'));

                $data_detail = [
                    'active' => 0,
                    'create_action' => 0,
                    'update_action' => 0,
                    'delete_action' => 0
                ];

                $this->db->table('ref_menu_details_access')
                    ->where('id_level', $id_level)
                    ->whereIn('id_menu_details', $id_menu_details)
                    ->update($data_detail);
                $update_details_access = $this->db->affectedRows();
            } else {
                $update_details_access = 1;
            }
        } else {
            $update_details_access = 1;
        }

        if ($this->db->transStatus() === FALSE || $update_groups_access < 1 || $update_details_access < 1) {
            $this->db->transRollback();
            return FALSE;
        } else {
            $this->db->transCommit();
            return TRUE;
        }
    }
}
