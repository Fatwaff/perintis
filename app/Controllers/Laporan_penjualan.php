<?php

namespace App\Controllers;

use Exception;
use App\Models\MenuModel;
use App\Models\Laporan_penjualanModel;
// use \Mpdf\Mpdf;

class Laporan_penjualan extends BaseController
{
    protected $laporan_penjualan;
    protected $menu;
    protected $uri;
    public function __construct()
    {
        $this->laporan_penjualan = new Laporan_penjualanModel();
        $this->menu = new MenuModel();
        $this->uri = current_url(true);
        helper('curl');
        // helper('access_helper');
    }
    public function index()
    {

        if (session('id_user')) {

            $kd_menu_details = 'L01'; //CUSTOM CODE FROM DATABASE
            $access = $this->menu->selectaccess(session()->get('id_level'), $kd_menu_details);

            if (!empty($access)) {
                $data['id_user'] = session()->get('id_user');
                $data['nm_user'] = session()->get('nm_user');
                $data['id_level'] = session()->get('id_level');
                $data['comboboxCabang'] = $this->laporan_penjualan->comboboxCabang();
                $data['comboboxKota'] = $this->laporan_penjualan->comboboxKota();
                $data['feature'] = getAccessFeature(session()->get('id_level'), $kd_menu_details);
                return view('laporan_penjualan/index', $data);
            } else {
                return view('404_page');
            }
        } else {
            if ($this->uri->getSegment(1) != null || $this->uri->getSegment(1) != "") {
                $url = $this->uri->getSegment(1);
                if ($this->uri->getSegment(2) != null || $this->uri->getSegment(2) != "") {
                    $url = $url . ' ' . $this->uri->getSegment(2);
                }
                return redirect()->to('home/relogin?url=' . $url);
            } else {
                return redirect()->to('/');
            }
        }
    }

    public function laporan()
    {
        if (session('id_user')) {

            $kd_menu_details = 'L01'; //CUSTOM CODE FROM DATABASE
            $access = $this->menu->selectaccess(session()->get('id_level'), $kd_menu_details);

            if (!empty($access)) {
                $id_user = $this->request->getGet('id_user');
                $tanggal = $this->request->getGet('tanggal');
                $jenis = $this->request->getGet('jenis');

                $data['tanggal'] = $this->formatTanggalIndonesia($tanggal);
                $data['user'] = $this->laporan_penjualan->get_user($id_user);
                $data['penumpang'] = $this->laporan_penjualan->get_data_by_user($id_user, $tanggal);

                $res = apiRequest(
                    getenv('apiBaseUrl') . "loket/reservasi_payment",
                    "GET",
                    json_encode(array()),
                    session()->get('token')
                );

                if (in_array($res, [400, 404, 410, 500])) {
                    return view('error');
                } else {
                    $data['payment'] = $res['data'];
                }

                switch ($jenis) {
                    case 1:
                        return view('laporan_penjualan/laporan', $data);
                        break;
                    case 2:
                        $this->_mPDF("Laporan_Penjualan " . $data['user']['nm_user'] . "_" . $tanggal, view('laporan_penjualan/laporan', $data, ['debug' => false]));
                        break;
                    case 3:
                        $data['prev'] = view('laporan_penjualan/laporan', $data, ['debug' => false]);
                        header("Cache-Control: no-cache, no-store, must-revalidate");
                        header("Content-Type: application/vnd.ms-excel");
                        header("Content-Disposition: attachment; filename= Laporan_Penjualan " . $data['user']['nm_user'] . "_" . $tanggal . ".xls");
                        echo view('laporan_penjualan/excel', $data);
                        break;
                    default:
                        return view('404_page');
                }
            } else {
                return view('404_page');
            }
        } else {
            if ($this->uri->getSegment(1) != null || $this->uri->getSegment(1) != "") {
                $url = $this->uri->getSegment(1);
                if ($this->uri->getSegment(2) != null || $this->uri->getSegment(2) != "") {
                    $url = $url . ' ' . $this->uri->getSegment(2);
                }
                return redirect()->to('home/relogin?url=' . $url);
            } else {
                return redirect()->to('/');
            }
        }
    }

    public function ax_summary_all_user()
    {
        if (session('id_user')) {
            $kd_menu_details = 'L01'; //CUSTOM CODE FROM DATABASE
            $access = $this->menu->selectaccess(session()->get('id_level'), $kd_menu_details);
            if (!empty($access)) {
                $id_bu = $this->request->getvar('id_bu');
                $tanggal = $this->request->getvar('tanggal');

                $data = $this->laporan_penjualan->get_summary_all_user($id_bu, $tanggal);

                return json_encode($data);
            } else {
                return view('404_page');
            }
        } else {
            if ($this->uri->getSegment(1) != null || $this->uri->getSegment(1) != "") {
                $url = $this->uri->getSegment(1);
                if ($this->uri->getSegment(2) != null || $this->uri->getSegment(2) != "") {
                    $url = $url . ' ' . $this->uri->getSegment(2);
                }
                return redirect()->to('home/relogin?url=' . $url);
            } else {
                return redirect()->to('/');
            }
        }
    }


    public function comboboxCabang()
    {

        $data['cabang'] = $this->laporan_penjualan->comboboxCabang();

        return json_encode($data);
    }

    public function comboboxKota()
    {

        $data['kota'] = $this->laporan_penjualan->comboboxKota();

        return json_encode($data);
    }

    function formatTanggalIndonesia($tanggal)
    {
        // Ubah ke format tanggal jika belum
        $timestamp = strtotime($tanggal);

        // Daftar nama hari dan bulan dalam Bahasa Indonesia
        $namaHari = [
            'Sunday' => 'Minggu',
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu'
        ];

        $namaBulan = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember'
        ];

        $hari = $namaHari[date('l', $timestamp)];
        $tgl = date('j', $timestamp);
        $bulan = $namaBulan[date('n', $timestamp)];
        $tahun = date('Y', $timestamp);

        return "$hari, $tgl $bulan $tahun";
    }

    function _mPDF($judul, $isi)
    {
        $mpdf = new \Mpdf\Mpdf(
            [
                'format' => 'A4',
                'orientation' => 'L'
            ]
        );
        $mpdf->WriteHTML($isi);
        $this->response->setHeader('Content-Type', 'application/pdf');
        $mpdf->Output($judul . '.pdf', 'I');
    }
}
