<?php

namespace App\Models;

use CodeIgniter\Model;
// use CodeIgniter\Database\ConnectionInterface;


class ReservasiModel extends Model
{
    protected $db;
    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    // public function getAllReservasi($length, $start, $search, $id_bu, $active = '', $id_kota)
    // {
    //     $query = $this->db->table('tr_reservasi a')
    //         ->select('a.*');
    //     if ($active == '') {
    //         $query->whereIn('a.active', [0, 1]);
    //     } else {
    //         $query->where('a.active', $active);
    //     }
    //     if ($id_bu != 0) {
    //         $query->where('a.id_cabang', $id_bu);
    //     }
    //     if ($id_kota != 0) {
    //         $query->where('a.id_kota', $id_kota);
    //     }
    //     $result = $query->groupStart()
    //         ->like('a.nm_reservasi', $search)
    //         ->like('a.kd_reservasi', $search)
    //         ->groupEnd()
    //         ->get($length, $start)
    //         ->getResultArray();

    //     return $result;
    // }

    // public function getCountAllReservasi($length, $start, $search, $id_bu, $active = '', $id_kota)
    // {
    //     $count = array();

    //     $query = $this->db->table('tr_reservasi a')
    //         ->select('count(a.id_reservasi) as recordsFiltered');
    //     if ($active == '') {
    //         $query->whereIn('a.active', [0, 1]);
    //     } else {
    //         $query->where('a.active', $active);
    //     }

    //     if ($id_bu != 0) {
    //         $query->where('a.id_cabang', $id_bu);
    //     }
    //     if ($id_kota != 0) {
    //         $query->where('a.id_kota', $id_kota);
    //     }

    //     $count['recordsFiltered'] =  $query->groupStart()
    //         ->like('a.nm_reservasi', $search)
    //         ->like('a.kd_reservasi', $search)
    //         ->groupEnd()
    //         ->get()
    //         ->getRowArray()['recordsFiltered'];

    //     $query = $this->db->table('tr_reservasi a')
    //         ->select('count(a.id_reservasi) as recordsTotal')
    //         ->whereIn('a.active', [0, 1]);

    //     if ($id_bu != 0) {
    //         $query->where('a.id_cabang', $id_bu);
    //     }

    //     if ($id_kota != 0) {
    //         $query->where('a.id_kota', $id_kota);
    //     }

    //     $count['recordsTotal'] = $query->get()
    //         ->getRowArray()['recordsTotal'];

    //     return $count;
    // }

    public function getReservasiById($id_reservasi)
    {
        return $this->db->table('tr_reservasi')
            ->select('*')
            ->whereIn('active', [1, 2])
            ->where('id_reservasi', $id_reservasi)
            ->get()
            ->getRowArray();
    }

    public function insertReservasi($data)
    {
        $this->db->table('tr_reservasi')
            ->insert($data);
        return $this->db->insertID();
    }

    public function updateReservasi($data)
    {
        $this->db->table('tr_reservasi')
            ->where('id_reservasi', $data['id_reservasi'])
            ->update($data);
        return $data['id_reservasi'];
    }

    public function deleteReservasi($data)
    {
        $this->db->table('tr_reservasi')
            ->where('id_reservasi', $data['id_reservasi'])
            ->update($data);
        return $data['id_reservasi'];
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

    // ====================== ACCESS =================
    public function getAllReservasiAccess($length, $start, $search, $id_reservasi)
    {
        $query = $this->db->table('tr_akses_reservasi a')
            ->select('a.*, b.nm_bu')
            ->join('sso.ref_bu b', 'a.id_bu = b.id_bu', 'left')
            ->where('a.id_reservasi', $id_reservasi)
            ->whereIn('a.active', [1, 2])
            ->like('b.nm_bu', $search)
            ->get($length, $start)
            ->getResultArray();

        return $query;
    }

    public function getCountAllReservasiAccess($length, $start, $search, $id_reservasi)
    {
        $count = array();

        $count['recordsFiltered'] = $this->db->table('tr_akses_reservasi a')
            ->select('count(a.id_reservasi) as recordsFiltered')
            ->join('sso.ref_bu b', 'a.id_bu = b.id_bu', 'left')
            ->where('a.id_reservasi', $id_reservasi)
            ->whereIn('a.active', [1, 2])
            ->like('b.nm_bu', $search)
            ->get()
            ->getRowArray()['recordsFiltered'];

        $count['recordsTotal'] = $this->db->table('tr_akses_reservasi a')
            ->select('count(a.id_reservasi) as recordsTotal')
            ->join('sso.ref_bu b', 'a.id_bu = b.id_bu', 'left')
            ->where('a.id_reservasi', $id_reservasi)
            ->whereIn('a.active', [1, 2])
            ->get()
            ->getRowArray()['recordsTotal'];


        return $count;
    }

    public function getReservasiAccessById($id_akses_reservasi)
    {
        return $this->db->table('tr_akses_reservasi')
            ->select('*')
            ->whereIn('active', [1, 2])
            ->where('id_akses_reservasi', $id_akses_reservasi)
            ->get()
            ->getRowArray();
    }

    public function insertReservasiAccess($data)
    {
        $this->db->table('tr_akses_reservasi')
            ->insert($data);
        return $this->db->insertID();
    }

    public function updateReservasiAccess($data)
    {
        $this->db->table('tr_akses_reservasi')
            ->where('id_akses_reservasi', $data['id_akses_reservasi'])
            ->update($data);
        return $data['id_akses_reservasi'];
    }

    public function deleteReservasiAccess($data)
    {
        $this->db->table('tr_akses_reservasi')
            ->where('id_akses_reservasi', $data['id_akses_reservasi'])
            ->update($data);
        return $data['id_akses_reservasi'];
    }
    // ====================== ACCESS =================

    public function combobox_lokasi($id_bu)
    {
        $arr = [];

        $arr['asal'] =  $this->db->table('tr_akses_lokasi a')
            ->select('a.id_lokasi, a.kd_lokasi, a.nm_lokasi')
            ->where('a.id_bu', $id_bu)
            ->where('a.active', 1)
            ->where('a.type_lokasi', 1)
            ->get()
            ->getResultArray();

        $arr['tujuan'] =  $this->db->table('tr_akses_lokasi a')
            ->select('a.id_lokasi, a.kd_lokasi, a.nm_lokasi')
            ->where('a.id_bu', $id_bu)
            ->where('a.active', 1)
            ->where('a.type_lokasi', 2)
            ->get()
            ->getResultArray();
        return $arr;
    }

    public function comboboxKota()
    {
        return $this->db->table('ref_kota a')
            ->select('a.id_kota, a.nm_kota')
            ->where('a.active', 1)
            ->get()
            ->getResultArray();
    }
}
