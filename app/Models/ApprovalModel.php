<?php

namespace App\Models;

use CodeIgniter\Model;
// use CodeIgniter\Database\ConnectionInterface;


class ApprovalModel extends Model
{
    protected $db;
    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    public function getAllApproval($length, $start, $search, $id_akun)
    {
        $query = $this->db->table('tr_deposit a')
            ->select('a.*')
            ->where('a.status', 2);

        $result = $query->groupStart()
            ->like('a.uraian', $search)
            ->orLike('a.nominal_saldo', $search)
            ->orLike('a.tanggal', $search)
            ->groupEnd()
            ->orderBy('a.tanggal')
            ->orderBy('a.tanggal', 'desc')
            ->get($length, $start)
            ->getResultArray();

        return $result;
    }

    public function getCountAllApproval($length, $start, $search, $id_akun)
    {

        $count = array();

        $recordsFiltered = $this->db->table('tr_deposit a')
            ->select('count(a.id_deposit) as recordsFiltered')
            ->where('a.status', 2);

        $count['recordsFiltered'] = $recordsFiltered->groupStart()
            ->like('a.uraian', $search)
            ->orLike('a.nominal_saldo', $search)
            ->orLike('a.tanggal', $search)
            ->groupEnd()
            ->get()
            ->getRowArray()['recordsFiltered'];

        $recordsTotal = $this->db->table('tr_deposit a')
            ->select('count(a.id_deposit) as recordsTotal')
            ->where('a.status', 2);

        $count['recordsTotal'] = $recordsTotal->get()->getRowArray()['recordsTotal'];

        return $count;
    }

    public function comboboxAkun()
    {
        return $this->db->table('eofficenew.ref_akun_access a')
            ->select('a.id_akun, b.nm_akun')
            ->join('eofficenew.ref_akun b', 'a.id_akun = b.id_akun')
            ->where('a.id_user', session('id_user'))
            ->where('b.sign_invoice', 1)
            ->where('a.active', 1)
            ->where('b.active', 1)
            ->get()
            ->getResultArray();
    }

    public function getApproval($id_invoice)
    {
        return $this->db->table('tr_approval')
            ->select('id_approval')
            ->where('id_invoice', $id_invoice)
            ->orderBy('type_approval')
            ->orderBy('id_approval')
            ->get()
            ->getRowArray();
    }

    public function getApprovalById($id_approval)
    {
        return $this->db->table('tr_approval')
            ->select('*')
            ->where('id_approval', $id_approval)
            ->where('active', 1)
            ->orderBy('type_approval')
            ->orderBy('id_approval')
            ->get()
            ->getRowArray();
    }

    public function setApprove($data_approval)
    {
        $this->db->transBegin();

        // Update status invoice menjadi approved
        $data = [
            "status" => $data_approval['status'],
            "id_user_approval" => $data_approval['id_approval'],
        ];
        $this->db->table('tr_deposit')
            ->where('id_deposit', $data_approval['id_deposit'])
            ->update($data);
        $invoice = $this->db->affectedRows();


        if ($this->db->transStatus() === false) {
            $this->db->transRollback();
            return false;
        } else {
            $this->db->transCommit();
            return true;
        }
    }

    public function setReject($data_approval)
    {
        $this->db->transBegin();

        // Update status invoice menjadi approved
        $data = [
            "status" => $data_approval['status'],
            "id_user_approval" => $data_approval['id_approval'],
        ];
        $this->db->table('tr_deposit')
            ->where('id_deposit', $data_approval['id_deposit'])
            ->update($data);
        $invoice = $this->db->affectedRows();


        if ($this->db->transStatus() === false) {
            $this->db->transRollback();
            return false;
        } else {
            $this->db->transCommit();
            return true;
        }
    }
}
