<?php

namespace App\Models;

use CodeIgniter\Model;
// use CodeIgniter\Database\ConnectionInterface;


class LokasiModel extends Model
{
    protected $db;
    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    public function getAllLokasi($length, $start, $search, $id_bu, $active = '', $id_kota)
    {
        $query = $this->db->table('ref_lokasi a')
            ->select('a.*');
        if ($active == '') {
            $query->whereIn('a.active', [0, 1]);
        } else {
            $query->where('a.active', $active);
        }
        if ($id_bu != 0) {
            $query->where('a.id_cabang', $id_bu);
        }
        if ($id_kota != 0) {
            $query->where('a.id_kota', $id_kota);
        }
        $result = $query->groupStart()
            ->like('a.nm_lokasi', $search)
            ->like('a.kd_lokasi', $search)
            ->groupEnd()
            ->get($length, $start)
            ->getResultArray();

        return $result;
    }

    public function getCountAllLokasi($length, $start, $search, $id_bu, $active = '', $id_kota)
    {
        $count = array();

        $query = $this->db->table('ref_lokasi a')
            ->select('count(a.id_lokasi) as recordsFiltered');
        if ($active == '') {
            $query->whereIn('a.active', [0, 1]);
        } else {
            $query->where('a.active', $active);
        }

        if ($id_bu != 0) {
            $query->where('a.id_cabang', $id_bu);
        }
        if ($id_kota != 0) {
            $query->where('a.id_kota', $id_kota);
        }

        $count['recordsFiltered'] =  $query->groupStart()
            ->like('a.nm_lokasi', $search)
            ->like('a.kd_lokasi', $search)
            ->groupEnd()
            ->get()
            ->getRowArray()['recordsFiltered'];

        $query = $this->db->table('ref_lokasi a')
            ->select('count(a.id_lokasi) as recordsTotal')
            ->whereIn('a.active', [0, 1]);

        if ($id_bu != 0) {
            $query->where('a.id_cabang', $id_bu);
        }

        if ($id_kota != 0) {
            $query->where('a.id_kota', $id_kota);
        }

        $count['recordsTotal'] = $query->get()
            ->getRowArray()['recordsTotal'];

        return $count;
    }

    public function getLokasiById($id_lokasi)
    {
        return $this->db->table('ref_lokasi')
            ->select('*')
            ->whereIn('active', [1, 2])
            ->where('id_lokasi', $id_lokasi)
            ->get()
            ->getRowArray();
    }

    public function insertLokasi($data)
    {
        $this->db->table('ref_lokasi')
            ->insert($data);
        return $this->db->insertID();
    }

    public function updateLokasi($data)
    {
        $this->db->table('ref_lokasi')
            ->where('id_lokasi', $data['id_lokasi'])
            ->update($data);
        return $data['id_lokasi'];
    }

    public function deleteLokasi($data)
    {
        $this->db->table('ref_lokasi')
            ->where('id_lokasi', $data['id_lokasi'])
            ->update($data);
        return $data['id_lokasi'];
    }

    // ====================== ACCESS =================
    public function getAllLokasiAccess($length, $start, $search, $id_lokasi)
    {
        $query = $this->db->table('tr_akses_lokasi a')
            ->select('a.*, b.nm_bu')
            ->join('sso.ref_bu b', 'a.id_bu = b.id_bu', 'left')
            ->where('a.id_lokasi', $id_lokasi)
            ->whereIn('a.active', [1, 2])
            ->like('b.nm_bu', $search)
            ->get($length, $start)
            ->getResultArray();

        return $query;
    }

    public function getCountAllLokasiAccess($length, $start, $search, $id_lokasi)
    {
        $count = array();

        $count['recordsFiltered'] = $this->db->table('tr_akses_lokasi a')
            ->select('count(a.id_lokasi) as recordsFiltered')
            ->join('sso.ref_bu b', 'a.id_bu = b.id_bu', 'left')
            ->where('a.id_lokasi', $id_lokasi)
            ->whereIn('a.active', [1, 2])
            ->like('b.nm_bu', $search)
            ->get()
            ->getRowArray()['recordsFiltered'];

        $count['recordsTotal'] = $this->db->table('tr_akses_lokasi a')
            ->select('count(a.id_lokasi) as recordsTotal')
            ->join('sso.ref_bu b', 'a.id_bu = b.id_bu', 'left')
            ->where('a.id_lokasi', $id_lokasi)
            ->whereIn('a.active', [1, 2])
            ->get()
            ->getRowArray()['recordsTotal'];


        return $count;
    }

    public function getLokasiAccessById($id_akses_lokasi)
    {
        return $this->db->table('tr_akses_lokasi')
            ->select('*')
            ->whereIn('active', [1, 2])
            ->where('id_akses_lokasi', $id_akses_lokasi)
            ->get()
            ->getRowArray();
    }

    public function insertLokasiAccess($data)
    {
        $this->db->table('tr_akses_lokasi')
            ->insert($data);
        return $this->db->insertID();
    }

    public function updateLokasiAccess($data)
    {
        $this->db->table('tr_akses_lokasi')
            ->where('id_akses_lokasi', $data['id_akses_lokasi'])
            ->update($data);
        return $data['id_akses_lokasi'];
    }

    public function deleteLokasiAccess($data)
    {
        $this->db->table('tr_akses_lokasi')
            ->where('id_akses_lokasi', $data['id_akses_lokasi'])
            ->update($data);
        return $data['id_akses_lokasi'];
    }
    // ====================== ACCESS =================

    public function comboboxCabang()
    {
        return $this->db->table('ref_bu_access a')
            ->select('a.id_bu, b.nm_bu')
            ->join('sso.ref_bu b', 'a.id_bu = b.id_bu')
            ->where('a.id_user', session()->get('id_user'))
            ->where('a.active', 1)
            ->orderBy('b.id_bu', 'asc')
            ->get()
            ->getResultArray();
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
