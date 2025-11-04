<?php

namespace App\Models;

use CodeIgniter\Model;
// use CodeIgniter\Database\ConnectionInterface;


class Laporan_penjualanModel extends Model
{
    protected $db;
    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    public function get_summary_all_user($id_bu, $tanggal)
    {
        return $this->db->table('tr_reservasi_payment a')
            ->select('a.cuser, b.nm_user, COUNT( a.kd_tiket ) AS total_tiket, SUM(a.harga) as pendapatan')
            ->join('sso.ref_user b', 'a.cuser = b.id_user', 'left')
            ->where('a.status', 1)
            ->where('a.id_bu', $id_bu)
            ->where('date(a.cdate)', $tanggal)
            ->groupBy('a.cuser')
            ->get()
            ->getResultArray();
    }

    public function get_data_by_user($id_user, $tanggal)
    {
        return $this->db->table('tr_reservasi_payment a')
            ->select('a.*, b.payment_method')
            ->join('tr_reservasi b', 'a.id_reservasi = b.id_reservasi', 'left')
            ->where('a.status', 1)
            ->where('a.cuser', $id_user)
            ->where('date(a.cdate)', $tanggal)
            ->get()
            ->getResultArray();
    }

    public function get_user($id_user)
    {
        return $this->db->table('sso.ref_user a')
            ->select('a.nm_user')
            ->where('a.active', 1)
            ->where('a.id_user', $id_user)
            ->get()
            ->getRowArray();
    }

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
