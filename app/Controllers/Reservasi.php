<?php

namespace App\Controllers;

use Exception;
use App\Models\MenuModel;
use App\Models\ReservasiModel;
// use \Mpdf\Mpdf;

use Endroid\QrCode\Color\Color;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Label\Label;
use Endroid\QrCode\Logo\Logo;
use Endroid\QrCode\RoundBlockSizeMode;
use Endroid\QrCode\Writer\PngWriter;
use Endroid\QrCode\Writer\ValidationException;

class Reservasi extends BaseController
{
    protected $reservasi;
    protected $menu;
    protected $uri;
    public function __construct()
    {
        $this->reservasi = new ReservasiModel();
        $this->menu = new MenuModel();
        $this->uri = current_url(true);

        helper('curl');
    }
    public function index()
    {

        if (session('id_user')) {

            $kd_menu_details = 'T01'; //CUSTOM CODE FROM DATABASE
            $access = $this->menu->selectaccess(session()->get('id_level'), $kd_menu_details);

            if (!empty($access)) {
                $data['id_user'] = session()->get('id_user');
                $data['nm_user'] = session()->get('nm_user');
                $data['id_level'] = session()->get('id_level');
                $data['combobox_lokasi'] = $this->reservasi->combobox_lokasi(session()->get('id_bu'));
                $data['feature'] = getAccessFeature(session()->get('id_level'), $kd_menu_details);
                return view('reservasi/index', $data);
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

    public function axDataReservasi()
    {
        if (session('id_user')) {
            $kd_menu_details = 'T01'; //CUSTOM CODE FROM DATABASE
            $access = $this->menu->selectaccess(session()->get('id_level'), $kd_menu_details);
            if (!empty($access)) {
                $draw = $this->request->getVar('draw');
                $start = $this->request->getVar('start');
                $length = $this->request->getVar('length');
                $search = $this->request->getVar('search')['value'];

                $tanggal = $this->request->getVar('tanggal');
                $kd_asal = $this->request->getVar('kd_asal');
                $kd_tujuan = $this->request->getVar('kd_tujuan');

                $res = apiRequest(
                    getenv('apiBaseUrl') . "loket/jadwal",
                    "GET",
                    json_encode(array('tanggal' => $tanggal, "asal" => $kd_asal, "tujuan" => $kd_tujuan)),
                    session()->get('token')
                );
                // $data = $this->reservasi->getAllReservasi($length, $start, $search, $id_bu, $active, $id_kota);
                // $count = $this->reservasi->getCountAllReservasi($length, $start, $search, $id_bu, $active, $id_kota);

                // return json_encode(array('recordsTotal' => $count['recordsTotal'], 'recordsFiltered' => $count['recordsFiltered'], 'draw' => $draw, 'search' => $search, 'data' => $data));
                return json_encode(array('recordsTotal' => count($res['data']), 'recordsFiltered' => count($res['data']), 'draw' => $draw, 'search' => $search, 'data' => $res['data']));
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


    public function axGetKursi()
    {

        if (session('id_user')) {
            $kd_menu_details = 'T01'; //CUSTOM CODE FROM DATABASE
            $access = $this->menu->selectaccess(session()->get('id_level'), $kd_menu_details);
            if (!empty($access)) {

                $trayek = $this->request->getVar('trayek');
                $bis = $this->request->getVar('bis');
                $jam = $this->request->getVar('jam');
                $tanggal = $this->request->getVar('tanggal');
                $tipe_jadwal = $this->request->getVar('tipe_jadwal');
                $id_vessel = $this->request->getVar('id_vessel');

                $res = apiRequest(
                    getenv('apiBaseUrl') . "loket/seat",
                    "GET",
                    json_encode(
                        array(
                            'trayek' => $trayek,
                            'bis' => $bis,
                            'jam' => $jam,
                            'tanggal' => $tanggal,
                            'tipe_jadwal' => $tipe_jadwal,
                            'id_vessel' => $id_vessel,
                        )
                    ),
                    session()->get('token')
                );
                return json_encode($res['data']);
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

    public function axSaveData()
    {
        if (session('id_user')) {
            $kd_menu_details = 'T01'; //CUSTOM CODE FROM DATABASE
            $access = $this->menu->selectaccess(session()->get('id_level'), $kd_menu_details);
            if (!empty($access)) {
                try {

                    $reservasi = $this->request->getJSON();
                    $res = apiRequest(
                        getenv('apiBaseUrl') . "loket/reservasi",
                        "POST",
                        json_encode($reservasi),
                        session()->get('token')
                    );

                    if (in_array($res, [400, 404, 410, 500])) {
                        if ($res == 500) {
                            return json_encode(array('status' => "error", 'message' => 'Server Internal Error'));
                        } else {
                            return json_encode(array('status' => "error", 'message' => 'Data tidak ditemukan'));
                        }
                    } else {
                        return json_encode(array('status' => "success", 'message' => 'Booking berhasil dilakukan', 'data' => $res['data']));
                    }
                } catch (\Exception $e) {
                    return json_encode(array('status' => "error", 'message' => $e->getMessage()));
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

    public function ax_data_reservasi_by_id()
    {

        if (session('id_user')) {
            $kd_menu_details = 'T01'; //CUSTOM CODE FROM DATABASE
            $access = $this->menu->selectaccess(session()->get('id_level'), $kd_menu_details);
            if (!empty($access)) {
                $kd_booking = $this->request->getvar('kd_booking');

                $data = $this->reservasi->getRiwayatById($kd_booking);
                $tiket = $this->reservasi->getTiket($kd_booking);
                return json_encode(array('reservasi' => $data, 'tiket' => $tiket));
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

    public function axDeleteData()
    {
        if (session('id_user')) {
            $kd_menu_details = 'T01'; //CUSTOM CODE FROM DATABASE
            $access = $this->menu->selectaccess(session()->get('id_level'), $kd_menu_details);
            if (!empty($access)) {
                try {
                    $id_reservasi = $this->request->getvar('id_reservasi');

                    $data = array(
                        'id_reservasi' => $id_reservasi,
                        'active' => 2,
                    );

                    $delete_reservasi = $this->reservasi->deleteReservasi($data);

                    if ($delete_reservasi != $id_reservasi) {
                        throw new Exception("Data reservasi gagal dihapus");
                    }
                    return json_encode(array('status' => "success", 'message' => 'Data reservasi berhasil dihapus'));
                } catch (\Exception $e) {
                    return json_encode(array('status' => "error", 'message' => $e->getMessage()));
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

    // ======================= BAYAR =====================

    public function axBayar()
    {

        if (session('id_user')) {
            $kd_menu_details = 'T01'; //CUSTOM CODE FROM DATABASE
            $access = $this->menu->selectaccess(session()->get('id_level'), $kd_menu_details);
            if (!empty($access)) {
                $kd_booking = $this->request->getvar('kd_booking');
                $jenis = $this->request->getvar('jenis');

                $res = apiRequest(
                    getenv('apiBaseUrl') . "loket/reservasi_payment",
                    "POST",
                    json_encode(array('kd_booking' => $kd_booking, 'payment_method' => $jenis)),
                    session()->get('token')
                );

                if (in_array($res, [400, 404, 410, 500])) {
                    if ($res == 500) {
                        return json_encode(array('status' => "error", 'message' => 'Server Internal Error'));
                    } else {
                        return json_encode(array('status' => "error", 'message' => 'Data tidak ditemukan'));
                    }
                } else {
                    return json_encode(array('status' => "success", 'message' => 'Pembayaran berhasil dilakukan'));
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

    public function axGenerateQr()
    {

        if (session('id_user')) {
            $kd_menu_details = 'T01'; //CUSTOM CODE FROM DATABASE
            $access = $this->menu->selectaccess(session()->get('id_level'), $kd_menu_details);
            if (!empty($access)) {
                $kd_booking = $this->request->getvar('kd_booking');
                $jenis = $this->request->getvar('jenis');

                $res = apiRequest(
                    getenv('apiBaseUrl') . "loket/reservasi_payment",
                    "POST",
                    json_encode(array('kd_booking' => $kd_booking, 'payment_method' => $jenis)),
                    session()->get('token')
                );
                return json_encode(array('data' => $res['data'], 'qr' => $this->qrCode($res['data']['qr_string'])));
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

    public function ax_cek_bayar()
    {

        if (session('id_user')) {
            $kd_menu_details = 'T01'; //CUSTOM CODE FROM DATABASE
            $access = $this->menu->selectaccess(session()->get('id_level'), $kd_menu_details);
            if (!empty($access)) {

                $kd_booking = $this->request->getvar('kd_booking');

                $res = apiRequest(
                    getenv('apiBaseUrl') . "loket/reservasi_payment/qris_pay",
                    "POST",
                    json_encode(array('kd_booking' => $kd_booking)),
                    session()->get('token')
                );

                if (in_array($res, [400, 404, 410, 500])) {
                    if ($res == 500) {
                        return json_encode(array('status' => "error", 'message' => 'Server Internal Error'));
                    } else {
                        return json_encode(array('status' => "error", 'message' => 'Data tidak ditemukan'));
                    }
                } else {
                    return json_encode(array('status' => $res['success'] ? "success" : "error", 'message' => $res['message']));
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

    public function ax_get_payment()
    {

        if (session('id_user')) {
            $kd_menu_details = 'T01'; //CUSTOM CODE FROM DATABASE
            $access = $this->menu->selectaccess(session()->get('id_level'), $kd_menu_details);
            if (!empty($access)) {

                $res = apiRequest(
                    getenv('apiBaseUrl') . "loket/reservasi_payment",
                    "GET",
                    json_encode(array()),
                    session()->get('token')
                );

                if (in_array($res, [400, 404, 410, 500])) {
                    if ($res == 500) {
                        return json_encode(array('status' => "error", 'message' => 'Server Internal Error'));
                    } else {
                        return json_encode(array('status' => "error", 'message' => 'Data tidak ditemukan'));
                    }
                } else {
                    return json_encode(array('status' => "success", 'message' => 'Method berhasil ditemukan', 'data' => $res['data']));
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

    // ======================= ACCESS ======================
    public function comboboxCabang()
    {

        $data['cabang'] = $this->reservasi->comboboxCabang();

        return json_encode($data);
    }

    public function comboboxKota()
    {

        $data['kota'] = $this->reservasi->comboboxKota();

        return json_encode($data);
    }


    function qrCode($isian)
    {
        $writer = new PngWriter();

        $qrCode = new QrCode(
            $isian,
            new Encoding('UTF-8'),
            ErrorCorrectionLevel::Low,
            300,
            10,
            RoundBlockSizeMode::Margin,
            new Color(0, 0, 0),
            new Color(255, 255, 255)
        );

        $result = $writer->write($qrCode);
        return $result->getDataUri();
    }
}
