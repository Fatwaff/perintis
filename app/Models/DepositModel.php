<?php

namespace App\Models;

use CodeIgniter\Model;
// use CodeIgniter\Database\ConnectionInterface;


class DepositModel extends Model
{
    protected $db;
    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    public function getAllDeposit($length, $start, $search, $status = '', $id_user, $id_level = null)
    {
        $query = $this->db->table('tr_deposit a')
            ->select('a.*');
        if ($id_level != 1 && $id_level != 2) {
            $query->where('a.id_agen', $id_user);
        }
        //     $query->where('a.status', $status);
        // }
        $result = $query->groupStart()
            ->like('a.uraian', $search)
            ->like('a.nominal_saldo', $search)
            ->like('a.tanggal', $search)
            ->groupEnd()
            ->orderBy('a.status')
            ->orderBy('a.tanggal', 'desc')
            ->get($length, $start)
            ->getResultArray();

        return $result;
    }

    public function getCountAllDeposit($length, $start, $search, $status = '', $id_user, $id_level = null)
    {
        $count = array();

        $query = $this->db->table('tr_deposit a')
            ->select('count(a.id_deposit) as recordsFiltered');
        if ($id_level != 1 && $id_level != 2) {
            $query->where('a.id_agen', $id_user);
        }

        // if ($status == '') {
        //     $query->whereIn('a.status', [0, 1]);
        // } else {
        //     $query->where('a.status', $status);
        // }

        $count['recordsFiltered'] =  $query->groupStart()
            ->like('a.uraian', $search)
            ->like('a.nominal_saldo', $search)
            ->like('a.tanggal', $search)
            ->groupEnd()
            ->orderBy('a.status')
            ->orderBy('a.tanggal', 'desc')
            ->get()
            ->getRowArray()['recordsFiltered'];

        $query = $this->db->table('tr_deposit a')
            ->select('count(a.id_deposit) as recordsTotal')
            ->whereIn('a.status', [0, 1]);

        if ($id_level != 1 && $id_level != 2) {
            $query->where('a.id_agen', $id_user);
        }

        $count['recordsTotal'] = $query->get()
            ->getRowArray()['recordsTotal'];

        return $count;
    }

    public function getDepositById($id_deposit)
    {
        return $this->db->table('tr_deposit')
            ->select('*')
            ->whereIn('status', [1, 2])
            ->where('id_deposit', $id_deposit)
            ->get()
            ->getRowArray();
    }

    public function insertDeposit($data)
    {
        $this->db->table('tr_deposit')
            ->insert($data);
        return $this->db->insertID();
    }

    public function updateDeposit($data)
    {
        $this->db->table('tr_deposit')
            ->where('id_deposit', $data['id_deposit'])
            ->update($data);
        return $data['id_deposit'];
    }

    public function deleteDeposit($data)
    {
        $this->db->table('tr_deposit')
            ->where('id_deposit', $data['id_deposit'])
            ->update($data);
        return $data['id_deposit'];
    }

    public function UpdateDepositById($data)
    {
        $this->db->table('tr_deposit')
            ->where('id_deposit', $data['id_deposit'])
            ->update($data);
        return $data['id_deposit'];
    }
}
