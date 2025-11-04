<?php

namespace App\Models;

use CodeIgniter\Model;
// use CodeIgniter\Database\ConnectionInterface;


class RiwayatModel extends Model
{
    protected $db;
    // protected $table      = 'ref_riwayat';
    // protected $primaryKey = 'id_riwayat';
    // protected $useAutoIncrement = true;
    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }
    public function getAllRiwayat($length, $start, $search, $tanggal)
    {
        return $this->db->table('tr_reservasi a')
            ->select('a.*, b.nm_lokasi as nm_asal, c.nm_lokasi as nm_tujuan, (select count(id_reservasi) from tr_reservasi_payment where id_reservasi = a.id_reservasi and kd_booking = a.kd_booking) as total_kursi')
            ->join('ref_lokasi b', 'a.asal = b.kd_lokasi and b.active = 1', 'left')
            ->join('ref_lokasi c', 'a.tujuan = c.kd_lokasi and c.active = 1', 'left')
            ->where('DATE(a.cdate)', $tanggal)
            ->where('(a.kd_booking like "%' . $search . '%" or a.nama like "%' . $search . '%")')
            ->orderBy('a.cdate', 'desc')
            // ->like('a.kd_booking', $search)
            ->get($start, $length)
            ->getResultArray();
    }

    public function getCountAllRiwayat($length, $start, $search, $tanggal)
    {

        $count = array();
        // $this->db->select('count(id_riwayat) as recordsFiltered');
        $count['recordsFiltered'] = $this->db->table('tr_reservasi')
            ->select('count(id_reservasi) as recordsFiltered')
            ->where('DATE(cdate)', $tanggal)
            ->where('(kd_booking like "%' . $search . '%" or nama like "%' . $search . '%")')
            ->get()
            ->getRowArray()['recordsFiltered'];

        $count['recordsTotal'] = $this->db->table('tr_reservasi')
            ->select('count(id_reservasi) as recordsTotal')
            ->where('DATE(cdate)', $tanggal)
            ->get()
            ->getRowArray()['recordsTotal'];

        return $count;
    }

    public function getRiwayatById($kd_booking)
    {
        return $this->db->table('tr_reservasi')
            ->select('*')
            ->where('kd_booking', $kd_booking)
            ->get()
            ->getRowArray();
    }

    public function getTiket($kd_booking)
    {
        return $this->db->table('tr_reservasi_payment')
            ->select('*')
            ->where('kd_booking', $kd_booking)
            ->get()
            ->getResultArray();
    }

    public function insert_riwayat($data)
    {
        $this->db->table('ref_riwayat')
            ->insert($data);
        return $this->db->insertID();
    }

    public function update_riwayat($data)
    {
        $this->db->table('ref_riwayat')
            ->where('id_riwayat', $data['id_riwayat'])
            ->update($data);
        return $data['id_riwayat'];
    }


    public function delete_riwayat($data)
    {
        $this->db->table('ref_riwayat')
            ->where('id_riwayat', $data['id_riwayat'])
            ->update($data);
        return $data['id_riwayat'];
    }


    //MENU GROUPS ACCESS PAGE

    public function getAllriwayat_groups_access($length, $start, $search, $id_riwayat)
    {
        return $this->db->table('ref_menu_groups a')
            ->select('a.id_menu_groups, a.nm_menu_groups, 
                            COALESCE (( SELECT active FROM ref_menu_groups_access WHERE id_menu_groups = a.id_menu_groups AND id_riwayat = ' . $id_riwayat . ' ),0 ) as active,
                            COALESCE (( SELECT id_menu_groups_access FROM ref_menu_groups_access WHERE id_menu_groups = a.id_menu_groups AND id_riwayat = ' . $id_riwayat . ' ),0 ) as id_menu_groups_access')
            ->where('a.active', 1)
            ->like('a.nm_menu_groups', $search)
            ->get($start, $length)
            ->getResultArray();
    }

    public function getCountAllriwayat_groups_access($length, $start, $search)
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

    public function getAllriwayat_details_access($length, $start, $search, $id_riwayat)
    {
        return $this->db->table('ref_menu_details a')
            ->select('a.id_menu_details, a.nm_menu_details, 
                            COALESCE (( SELECT active FROM ref_menu_details_access WHERE id_menu_details = a.id_menu_details AND id_riwayat = ' . $id_riwayat . ' ),0 ) as active,
                            COALESCE (( SELECT id_menu_details_access FROM ref_menu_details_access WHERE id_menu_details = a.id_menu_details AND id_riwayat = ' . $id_riwayat . ' ),0 ) as id_menu_details_access')
            ->where('a.active', 1)
            ->like('a.nm_menu_details', $search)
            ->get($start, $length)
            ->getResultArray();
    }

    public function getCountAllriwayat_details_access($length, $start, $search)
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

    public function getAccessMenuGroup($id_riwayat)
    {
        return $this->db
            ->table('ref_menu_groups_access a')
            ->select('b.*, a.id_menu_groups_access, a.active as access_group')
            ->join('ref_menu_groups b', 'a.id_menu_groups = b.id_menu_groups')
            ->where('a.id_riwayat', $id_riwayat)
            ->where('b.active', 1)
            ->orderBy('b.position')
            ->get()
            ->getResultArray();
    }

    public function getAccessMenuDetail($id_riwayat)
    {
        return $this->db
            ->table('ref_menu_details_access a')
            ->select('b.*, a.id_menu_details_access, a.active as access_detail, a.create_action, a.update_action, a.delete_action')
            ->join('ref_menu_details b', 'a.id_menu_details = b.id_menu_details')
            ->where('a.id_riwayat', $id_riwayat)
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

    public function updateAccessMenuGroup($data, $id_riwayat)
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
                ->where('b.id_riwayat', $id_riwayat)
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
                    ->where('id_riwayat', $id_riwayat)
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
