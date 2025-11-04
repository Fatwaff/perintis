<?php

namespace App\Controllers;

use App\Models\ManifestModel;
use App\Models\MenuModel;
use Endroid\QrCode\Color\Color;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Label\Label;
use Endroid\QrCode\Logo\Logo;
use Endroid\QrCode\RoundBlockSizeMode;
use Endroid\QrCode\Writer\PngWriter;
use Endroid\QrCode\Writer\ValidationException;
use Mike42\Escpos\PrintConnectors\WindowsPrintConnector;
use Mike42\Escpos\EscposException;
use Mike42\Escpos\EscposImage;
use Mike42\Escpos\Printer;

// use \Mpdf\Mpdf;

class Manifest extends BaseController
{
    protected $ManifestModel;
    protected $MenuModel;
    protected $uri;
    public function __construct()
    {
        $this->ManifestModel = new ManifestModel();
        $this->MenuModel = new MenuModel();
        $this->uri = current_url(true);

        helper('curl');
        // helper('access_helper');
    }
    public function index()
    {
        if (session('id_user')) {
            $kd_menu_details = 'T02'; //CUSTOM CODE FROM DATABASE
            $access = $this->MenuModel->selectaccess(session()->get('id_level'), $kd_menu_details);
            if (!empty($access)) {
                $data['id_user'] = session()->get('id_user');
                $data['nm_user'] = session()->get('nm_user');
                $data['id_level'] = session()->get('id_level');
                $data['feature'] = getAccessFeature(session()->get('id_level'), $kd_menu_details);
                $data['combobox_cabang'] = $this->ManifestModel->combobox_cabang();
                // $data['qr'] = $this->qrCode("Tesing");
                return view('manifest/index', $data);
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

    public function ax_data_manifest()
    {
        if (session('id_user')) {
            $kd_menu_details = 'T02'; //CUSTOM CODE FROM DATABASE
            $access = $this->MenuModel->selectaccess(session()->get('id_level'), $kd_menu_details);
            if (!empty($access)) {
                $draw = $this->request->getVar('draw');
                $start = $this->request->getVar('start');
                $length = $this->request->getVar('length');
                $search = $this->request->getVar('search')['value'];

                $tanggal = $this->request->getVar('tanggal');
                $kd_trayek = $this->request->getVar('kd_trayek');
                $bis = $this->request->getVar('bis');
                $res = apiRequest(
                    getenv('apiBaseUrl') . "loket/manifest",
                    "GET",
                    json_encode(array('tanggal' => $tanggal, "bis" => $bis, "trayek" => $kd_trayek)),
                    session()->get('token')
                );
                if (empty($res['data'])) {
                    return json_encode(array('recordsTotal' => count($res['data']), 'recordsFiltered' => count($res['data']), 'draw' => $draw, 'search' => $search, 'data' => $res['data']));
                } else {
                    return json_encode(array('recordsTotal' => count($res['data']['penumpang']), 'recordsFiltered' => count($res['data']['penumpang']), 'draw' => $draw, 'search' => $search, 'data' => $res['data']['penumpang']));
                }

                // $data = $this->ManifestModel->getAllManifest($length, $start, $search, $tanggal);
                // $count = $this->ManifestModel->getCountAllManifest($length, $start, $search, $tanggal);

                // return json_encode(array('recordsTotal' => $count['recordsTotal'], 'recordsFiltered' => $count['recordsFiltered'], 'draw' => $draw, 'search' => $search, 'data' => $data));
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

    public function ax_data_trayek()
    {

        if (session('id_user')) {
            $kd_menu_details = 'T02'; //CUSTOM CODE FROM DATABASE
            $access = $this->MenuModel->selectaccess(session()->get('id_level'), $kd_menu_details);
            if (!empty($access)) {
                $cabang = $this->request->getvar('cabang');
                $res = apiRequest(
                    getenv('apiBaseUrl') . "loket/trayek",
                    "GET",
                    json_encode(array('cabang' => $cabang)),
                    session()->get('token')
                );

                if (in_array($res, [400, 404, 410, 500])) {
                    if ($res == 500) {
                        return json_encode(array('status' => "error", 'message' => 'Server Internal Error'));
                    } else {
                        return json_encode(array('status' => "error", 'message' => 'Data tidak ditemukan'));
                    }
                } else {
                    return json_encode($res);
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

    public function ax_data_bis()
    {

        if (session('id_user')) {
            $kd_menu_details = 'T02'; //CUSTOM CODE FROM DATABASE
            $access = $this->MenuModel->selectaccess(session()->get('id_level'), $kd_menu_details);
            if (!empty($access)) {
                $tanggal = $this->request->getvar('tanggal');
                $kd_trayek = $this->request->getvar('kd_trayek');

                $res = apiRequest(
                    getenv('apiBaseUrl') . "loket/bis",
                    "GET",
                    json_encode(array('tanggal' => $tanggal, 'kd_trayek' => $kd_trayek)),
                    session()->get('token')
                );

                if (in_array($res, [400, 404, 410, 500])) {
                    if ($res == 500) {
                        return json_encode(array('status' => "error", 'message' => 'Server Internal Error'));
                    } else {
                        return json_encode(array('status' => "error", 'message' => 'Data tidak ditemukan'));
                    }
                } else {
                    return json_encode($res);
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

    public function laporan_manifest()
    {

        if (session('id_user')) {
            $kd_menu_details = 'T02'; //CUSTOM CODE FROM DATABASE
            $access = $this->MenuModel->selectaccess(session()->get('id_level'), $kd_menu_details);
            if (!empty($access)) {
                $tanggal = $this->request->getVar('tanggal');
                $kd_trayek = $this->request->getVar('kd_trayek');
                $bis = $this->request->getVar('bis');
                $res = apiRequest(
                    getenv('apiBaseUrl') . "loket/manifest",
                    "GET",
                    json_encode(array('tanggal' => $tanggal, "bis" => $bis, "trayek" => $kd_trayek)),
                    session()->get('token')
                );

                if (in_array($res, [400, 404, 410, 500])) {
                    if ($res == 500) {
                        return json_encode(array('status' => "error", 'message' => 'Server Internal Error'));
                    } else {
                        return json_encode(array('status' => "error", 'message' => 'Data tidak ditemukan'));
                    }
                } else {
                    $data['tanggal'] = $this->formatTanggalIndonesia($tanggal);
                    $data['data'] = $res['data'];
                    return view('manifest/laporan_manifest', $data);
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
}
