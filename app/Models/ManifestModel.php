<?php

namespace App\Models;

use CodeIgniter\Model;
// use CodeIgniter\Database\ConnectionInterface;


class ManifestModel extends Model
{
    protected $db;
    // protected $table      = 'ref_riwayat';
    // protected $primaryKey = 'id_riwayat';
    // protected $useAutoIncrement = true;
    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }
    public function getAllManifest($length, $start, $search, $tanggal)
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

    public function getCountAllManifest($length, $start, $search, $tanggal)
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

    public function getManifestById($kd_booking)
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

    public function combobox_cabang()
    {
        return $this->db->table('sso.ref_bu')
            ->select('*')
            ->where('active', 1)
            ->get()
            ->getResultArray();
    }
}
