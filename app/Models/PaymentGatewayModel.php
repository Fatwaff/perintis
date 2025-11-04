<?php

namespace App\Models;

use CodeIgniter\Model;
// use CodeIgniter\Database\ConnectionInterface;


class PaymentGatewayModel extends Model
{
    protected $db;
    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    public function getAllPaymentGateway($length, $start, $search, $active = '')
    {
        $query = $this->db->table('ref_payment_gateway a')
            ->select('a.*');
        if ($active == '') {
            $query->whereIn('a.active', [1, 2]);
        } else {
            $query->where('a.active', $active);
        }
        $result = $query->groupStart()
            ->like('a.nm_payment_gateway', $search)
            ->groupEnd()
            ->orderBy('a.active')
            ->get($length, $start)
            ->getResultArray();

        return $result;
    }

    public function getCountAllPaymentGateway($length, $start, $search, $active = '')
    {
        $count = array();

        $query = $this->db->table('ref_payment_gateway a')
            ->select('count(a.id_payment_gateway) as recordsFiltered');
        if ($active == '') {
            $query->whereIn('a.active', [1, 2]);
        } else {
            $query->where('a.active', $active);
        }

        $count['recordsFiltered'] =  $query->groupStart()
            ->like('a.nm_payment_gateway', $search)
            ->groupEnd()
            ->orderBy('a.active')
            ->get()
            ->getRowArray()['recordsFiltered'];

        $query = $this->db->table('ref_payment_gateway a')
            ->select('count(a.id_payment_gateway) as recordsTotal')
            ->whereIn('a.active', [1, 2]);

        $count['recordsTotal'] = $query->get()
            ->getRowArray()['recordsTotal'];

        return $count;
    }

    public function getPaymentGatewayById($id_payment_gateway)
    {
        return $this->db->table('ref_payment_gateway')
            ->select('*')
            ->whereIn('active', [1, 2])
            ->where('id_payment_gateway', $id_payment_gateway)
            ->get()
            ->getRowArray();
    }

    public function insertPaymentGateway($data)
    {
        $this->db->table('ref_payment_gateway')
            ->insert($data);
        return $this->db->insertID();
    }

    public function updatePaymentGateway($data)
    {
        $this->db->table('ref_payment_gateway')
            ->where('id_payment_gateway', $data['id_payment_gateway'])
            ->update($data);
        return $data['id_payment_gateway'];
    }

    public function deletePaymentGateway($data)
    {
        $this->db->table('ref_payment_gateway')
            ->where('id_payment_gateway', $data['id_payment_gateway'])
            ->update($data);
        return $data['id_payment_gateway'];
    }
}
