<?php

namespace App\Controllers;

use App\Models\RiwayatModel;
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

class Riwayat extends BaseController
{
    protected $RiwayatModel;
    protected $MenuModel;
    protected $uri;
    public function __construct()
    {
        $this->RiwayatModel = new RiwayatModel();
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
                // $data['qr'] = $this->qrCode("Tesing");
                return view('riwayat/index', $data);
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

    public function ax_data_riwayat()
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

                $data = $this->RiwayatModel->getAllRiwayat($length, $start, $search, $tanggal);
                $count = $this->RiwayatModel->getCountAllRiwayat($length, $start, $search, $tanggal);

                return json_encode(array('recordsTotal' => $count['recordsTotal'], 'recordsFiltered' => $count['recordsFiltered'], 'draw' => $draw, 'search' => $search, 'data' => $data));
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


    public function ax_data_riwayat_by_id()
    {

        if (session('id_user')) {
            $kd_menu_details = 'T02'; //CUSTOM CODE FROM DATABASE
            $access = $this->MenuModel->selectaccess(session()->get('id_level'), $kd_menu_details);
            if (!empty($access)) {
                $kd_booking = $this->request->getvar('kd_booking');
                $status = $this->request->getvar('status');

                $data = $this->RiwayatModel->getRiwayatById($kd_booking);
                $tiket = $this->RiwayatModel->getTiket($kd_booking);


                if ($status == 0 && $data['qr_string'] == null) {
                    return json_encode(array('reservasi' => $data));
                } else {
                    return json_encode(array('reservasi' => $data, 'tiket' => $tiket));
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

    public function axBayar()
    {
        if (session('id_user')) {
            $kd_menu_details = 'T02'; //CUSTOM CODE FROM DATABASE
            $access = $this->MenuModel->selectaccess(session()->get('id_level'), $kd_menu_details);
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

    public function ax_get_payment()
    {
        if (session('id_user')) {
            $kd_menu_details = 'T02'; //CUSTOM CODE FROM DATABASE
            $access = $this->MenuModel->selectaccess(session()->get('id_level'), $kd_menu_details);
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

    public function axGenerateQr()
    {

        if (session('id_user')) {
            $kd_menu_details = 'T02'; //CUSTOM CODE FROM DATABASE
            $access = $this->MenuModel->selectaccess(session()->get('id_level'), $kd_menu_details);
            if (!empty($access)) {
                $kd_booking = $this->request->getvar('kd_booking');
                $jenis = $this->request->getvar('jenis');

                $res = apiRequest(
                    getenv('apiBaseUrl') . "loket/reservasi_payment",
                    "POST",
                    json_encode(array('kd_booking' => $kd_booking, 'payment_method' => $jenis)),
                    session()->get('token')
                );

                return json_encode(array('data' => $res['data'], 'qr' => $res['data']['qr_string']));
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
            $kd_menu_details = 'T02'; //CUSTOM CODE FROM DATABASE
            $access = $this->MenuModel->selectaccess(session()->get('id_level'), $kd_menu_details);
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


    public function QrImage($kd_tiket)
    {

        if (session('id_user')) {
            $kd_menu_details = 'T02'; //CUSTOM CODE FROM DATABASE
            $access = $this->MenuModel->selectaccess(session()->get('id_level'), $kd_menu_details);
            if (!empty($access)) {

                return $this->qrCode($kd_tiket);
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


    public function tiket()
    {
        if (session('id_user')) {
            $kd_menu_details = 'T02'; //CUSTOM CODE FROM DATABASE
            $access = $this->MenuModel->selectaccess(session()->get('id_level'), $kd_menu_details);
            if (!empty($access)) {
                $data['id_user'] = session()->get('id_user');
                $data['nm_user'] = session()->get('nm_user');
                $data['id_level'] = session()->get('id_level');
                $data['feature'] = getAccessFeature(session()->get('id_level'), $kd_menu_details);
                $data['qr'] = $this->qrCode("Tesing");
                return view('riwayat/tiket', $data);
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


    public function cetak()
    {

        if (session('id_user')) {
            $kd_menu_details = 'T02'; //CUSTOM CODE FROM DATABASE
            $access = $this->MenuModel->selectaccess(session()->get('id_level'), $kd_menu_details);
            if (!empty($access)) {

                $kd_booking = $this->request->getvar('kd_booking');


                $res = apiRequest(
                    getenv('apiBaseUrl') . "loket/reservasi/cetak",
                    "POST",
                    json_encode(array('kd_booking' => $kd_booking, 'jenis_cetak' => '1')),
                    session()->get('token')
                );
                if (in_array($res, [400, 404, 410, 500])) {
                    if ($res == 500) {
                        return json_encode(array('status' => "error", 'message' => 'Server Internal Error'));
                    } else {
                        return json_encode(array('status' => "error", 'message' => 'Data tidak ditemukan'));
                    }
                } else if ($res['success'] == false) {
                    return json_encode(array('status' => "error", 'message' => $res['message']));
                }

                // $book = $this->RiwayatModel->getRiwayatById($kd_booking);
                $tiket = $this->RiwayatModel->getTiket($kd_booking);
                $data['book'] = $this->RiwayatModel->getRiwayatById($kd_booking);

                try {

                    $connector = new WindowsPrintConnector("POS80");
                    $printer = new Printer($connector);
                    foreach ($tiket as $key => $value) {
                        $qr = $this->qrCode($value['kd_tiket']);

                        $printer->setJustification(Printer::JUSTIFY_CENTER);
                        // QR Code jika ada
                        // Jika kamu punya file QR code (PNG), load seperti ini:
                        $imgPath = FCPATH . 'assets/images/mini_logos.png'; // FCPATH = path ke folder /public

                        // Load image
                        $image = EscposImage::load($imgPath, false);
                        $printer->bitImage($image);
                        // atau bisa pakai $printer->qrCode()
                        $printer->feed();
                        $printer->setTextSize(2, 1);
                        $printer->setEmphasis(true);
                        $printer->text($value['bis'] . " | " . $value['jenis'] . "\n");
                        $printer->setEmphasis(false);
                        $printer->feed();
                        $printer->qrCode($value['kd_tiket'], Printer::QR_ECLEVEL_L, 9);
                        $printer->feed();
                        $printer->setTextSize(1, 1);
                        $printer->text($value['kd_tiket'] . "\n");
                        $printer->feed();
                        $printer->setEmphasis(true);
                        $printer->text($value['nm_asal'] . " > " . $value['nm_tujuan'] . "\n");
                        $printer->setEmphasis(false);
                        $printer->text($this->formatTanggalIndonesia($data['book']['tanggal']) . " " . $data['book']['estimasi'] . "\n");
                        $printer->text("Kursi (" . $value['kursi'] . ")\n");
                        $printer->setEmphasis(true);
                        $printer->setTextSize(2, 2);
                        $printer->text(strtoupper($value['penumpang_nama']) . "\n");
                        $printer->setEmphasis(false);
                        $printer->setTextSize(1, 1);

                        $printer->feed(1);
                        // $printer->setJustification(Printer::JUSTIFY_RIGHT);
                        $printer->setFont(Printer::FONT_B);
                        $printer->setTextSize(1, 1);
                        // $printer->text("Lembar 1 : Captain\n");
                        $printer->text($this->justifySides("Lembar 1 : Captain", $data['book']['kd_booking']) . "\n");

                        $printer->setJustification(Printer::JUSTIFY_CENTER);
                        $printer->text("------------------------ potong di sini ------------------------\n");
                        $printer->feed();

                        $printer->setJustification(Printer::JUSTIFY_CENTER);
                        $printer->bitImage($image);
                        // atau bisa pakai $printer->qrCode()
                        $printer->feed();
                        $printer->setTextSize(2, 1);
                        $printer->setEmphasis(true);
                        $printer->text($value['bis'] . " | " . $value['jenis'] . "\n");
                        $printer->setEmphasis(false);
                        $printer->feed();
                        $printer->setTextSize(1, 1);
                        $printer->setEmphasis(true);
                        $printer->text($value['nm_asal'] . " > " . $value['nm_tujuan'] . "\n");
                        $printer->setEmphasis(false);
                        $printer->text($this->formatTanggalIndonesia($data['book']['tanggal']) . " " . $data['book']['estimasi'] . "\n");
                        $printer->text("Kursi (" . $value['kursi'] . ")\n");
                        $printer->feed();
                        $printer->setEmphasis(true);
                        $printer->setTextSize(2, 2);
                        $printer->text(strtoupper($value['penumpang_nama']) . "\n");
                        $printer->setEmphasis(false);
                        $printer->setTextSize(1, 1);
                        $printer->text($value['kd_tiket'] . "\n");

                        $printer->feed();

                        // // Ketentuan
                        $printer->setJustification(Printer::JUSTIFY_LEFT);
                        $printer->setFont(Printer::FONT_B);
                        $printer->setTextSize(1, 1);
                        // $printer->text("Ketentuan:\n");
                        $printer->text("- Barang Bawaan diatas 20 kg akan dikenakan biaya Rp. 3.500/Kg.\n");
                        $printer->text("- Pelanggan wajib bertanggung jawab atas barang bawaan sendiri, hindari menyimpan barang berharga di bagasi.\n");
                        $printer->text("- Dilarang membawa hewan, benda tajam, dan bahan mudah meledak.\n");
                        $printer->text("- Tiba di lokasi 1 (satu) jam sebelum keberangkatan.\n");
                        $printer->text("- Tiket termasuk Asuransi Jasa Raharja. Pemilik tiket mengetahui dan menyetujui persyaratan perjalanan\n");
                        $printer->text("- Layanan Informasi Pejalanan, Refund & Reschedule melalui WhatsApp 0811-2110-0825\n");
                        // $printer->text("- Pemilik tiket mengetahui dan menyetujui persyaratan perjalanan\n");
                        // $printer->setEmphasis(true);
                        // $printer->text("Siap di tempat satu jam sebelum keberangkatan\n");
                        // $printer->setEmphasis(false);
                        $printer->cut();
                    }

                    return $this->response->setJSON(['status' => 'success']);
                } catch (\Exception $e) {
                    return $this->response->setJSON(['status' => 'error', 'message' => $e->getMessage()]);
                } finally {
                    if (isset($printer)) {
                        $printer->close(); // pastikan konektor ditutup
                    }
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

    function justifySides($left, $right, $lineWidth = 64)
    {
        $leftLen = strlen($left);
        $rightLen = strlen($right);
        $space = $lineWidth - $leftLen - $rightLen;

        if ($space < 0) {
            $maxLeft = $lineWidth - $rightLen - 1;
            $left = substr($left, 0, max(0, $maxLeft));
            $space = 1;
        }

        return $left . str_repeat(' ', $space) . $right;
    }

    public function cetak_old()
    {

        if (session('id_user')) {
            $kd_menu_details = 'T02'; //CUSTOM CODE FROM DATABASE
            $access = $this->MenuModel->selectaccess(session()->get('id_level'), $kd_menu_details);
            if (!empty($access)) {

                $kd_booking = $this->request->getvar('kd_booking');

                // $book = $this->RiwayatModel->getRiwayatById($kd_booking);
                $tiket = $this->RiwayatModel->getTiket($kd_booking);
                $data['book'] = $this->RiwayatModel->getRiwayatById($kd_booking);

                try {

                    $connector = new WindowsPrintConnector("POS80");
                    $printer = new Printer($connector);
                    foreach ($tiket as $key => $value) {
                        $qr = $this->qrCode($value['kd_tiket']);

                        $printer->setJustification(Printer::JUSTIFY_CENTER);
                        $printer->setEmphasis(true);
                        $printer->setTextSize(2, 2);
                        $printer->text("D A M R I\n");
                        $printer->setTextSize(1, 1);
                        $printer->setEmphasis(false);

                        // QR Code jika ada
                        // Jika kamu punya file QR code (PNG), load seperti ini:
                        // $img = EscposImage::load(imagecreatefromstring($qr), false);
                        // $printer->bitImage($img);
                        // atau bisa pakai $printer->qrCode()
                        $printer->qrCode($value['kd_tiket'], Printer::QR_ECLEVEL_L, 9);
                        $printer->feed();
                        $printer->setTextSize(1, 1);
                        $printer->text($value['kd_tiket'] . "\n");
                        $printer->setEmphasis(true);
                        $printer->setTextSize(1, 1);
                        $printer->text($data['book']['trayek'] . "\n");
                        $printer->setTextSize(2, 1);
                        $printer->text($value['bis'] . " | " . $value['jenis'] . "\n");
                        $printer->setTextSize(1, 1);
                        $printer->setEmphasis(false);
                        $printer->text($this->formatTanggalIndonesia($data['book']['tanggal']) . "\n");

                        $printer->feed();

                        // Data penumpang
                        $printer->setJustification(Printer::JUSTIFY_LEFT);
                        $printer->text("   Nama     : " . $value['penumpang_nama'] . "\n");
                        $printer->text("   Asal     : " . $value['nm_asal'] . "\n");
                        $printer->text("   Tujuan   : " . $value['nm_tujuan'] . "\n");
                        $printer->text("   Kursi    : " . $value['kursi'] . "\n");
                        $printer->text("   Jam      : " . $value['jam'] . "\n");
                        $printer->text("   Harga    : IDR " . $value['harga'] . "\n");
                        $printer->text("   Petugas  : NEW LOKET\n");

                        $printer->feed(2);
                        $printer->setJustification(Printer::JUSTIFY_RIGHT);
                        $printer->setFont(Printer::FONT_B);
                        $printer->setTextSize(1, 1);
                        $printer->text("Untuk petugas\n");

                        $printer->setJustification(Printer::JUSTIFY_CENTER);
                        $printer->text("-------- potong di sini --------\n");

                        $printer->setJustification(Printer::JUSTIFY_RIGHT);
                        $printer->setFont(Printer::FONT_B);
                        $printer->setTextSize(1, 1);
                        $printer->text("Untuk penumpang\n");

                        $printer->feed(2);

                        // Bawah - copy penumpang
                        $printer->setFont(Printer::FONT_A);
                        $printer->setJustification(Printer::JUSTIFY_CENTER);
                        $printer->setTextSize(2, 2);
                        $printer->setEmphasis(true);
                        $printer->text("D A M R I\n");
                        $printer->setEmphasis(false);

                        $printer->setTextSize(1, 1);
                        $printer->text($value['kd_tiket'] . "\n");
                        $printer->feed();

                        $printer->setJustification(Printer::JUSTIFY_LEFT);
                        $printer->text("   Nama     : " . $value['penumpang_nama'] . "\n");
                        $printer->text("   Asal     : " . $value['nm_asal'] . "\n");
                        $printer->text("   Tujuan   : " . $value['nm_tujuan'] . "\n");
                        $printer->text("   Kursi    : " . $value['kursi'] . "\n");
                        $printer->text("   Jam      : " . $value['jam'] . "\n");
                        $printer->text("   Harga    : IDR " . $value['harga'] . "\n");

                        $printer->feed();

                        // Ketentuan
                        $printer->setJustification(Printer::JUSTIFY_LEFT);
                        $printer->setFont(Printer::FONT_B);
                        $printer->setTextSize(1, 1);
                        $printer->text("Ketentuan:\n");
                        $printer->text("- Harga tiket termasuk asuransi Jasa Raharja.\n");
                        $printer->text("- Tiket ini berlaku untuk satu orang dan satu kali perjalanan.\n");
                        $printer->text("- Reschedule dapat dilakukan 6 jam sebelum keberangkatan dengan\n");
                        $printer->text("  denda 10% dari harga tiket.\n");
                        $printer->text("- Pembatalan dapat dilakukan 6 jam sebelum keberangkatan dengan\n");
                        $printer->text("  denda 25% dari harga tiket, dan dicairkan maksimal tiga minggu\n");
                        $printer->text("- Barang di atas 20 kg akan dikenakan biaya.\n");
                        $printer->text("- Dilarang membawa hewan peliharaan.\n");
                        $printer->text("- Penumpang bertanggung jawab atas barang bawaan sendiri.\n");
                        $printer->text("- Pemilik tiket menyetujui semua syarat ini.\n");
                        $printer->setEmphasis(true);
                        $printer->text("Siap di tempat satu jam sebelum keberangkatan\n");
                        $printer->setEmphasis(false);
                        $printer->cut();
                    }

                    return $this->response->setJSON(['status' => 'success']);
                } catch (\Exception $e) {
                    return $this->response->setJSON(['status' => 'error', 'message' => $e->getMessage()]);
                } finally {
                    if (isset($printer)) {
                        $printer->close(); // pastikan konektor ditutup
                    }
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


    public function ax_save_data()
    {

        if (session('id_user')) {
            $kd_menu_details = 'T02'; //CUSTOM CODE FROM DATABASE
            $access = $this->MenuModel->selectaccess(session()->get('id_level'), $kd_menu_details);
            if (!empty($access)) {

                $id_riwayat = $this->request->getvar('id_riwayat');
                $nm_riwayat = $this->request->getvar('nm_riwayat');
                $active = $this->request->getvar('active');

                $data = array(
                    'id_riwayat' => $id_riwayat,
                    'nm_riwayat' => $nm_riwayat,
                    'active' => $active,
                    'id_perusahaan' => 77
                );
                if ($id_riwayat == 0) {
                    $data['id_riwayat'] = $this->RiwayatModel->insert_riwayat($data);
                } else {
                    $data['id_riwayat'] = $this->RiwayatModel->update_riwayat($data);
                }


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

    public function ax_delete_data()
    {
        if (session('id_user')) {
            $kd_menu_details = 'T02'; //CUSTOM CODE FROM DATABASE
            $access = $this->MenuModel->selectaccess(session()->get('id_level'), $kd_menu_details);
            if (!empty($access)) {

                $id_riwayat = $this->request->getvar('id_riwayat');

                $data = array(
                    'id_riwayat' => $id_riwayat,
                    'active' => 2
                );

                $data['id_riwayat'] = $this->RiwayatModel->delete_riwayat($data);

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

    public function cetak_qr($qr_string)
    { {
            if (session('id_user')) {
                $kd_menu_details = 'T02'; //CUSTOM CODE FROM DATABASE
                $access = $this->MenuModel->selectaccess(session()->get('id_level'), $kd_menu_details);
                if (!empty($access)) {

                    return $this->qrCode($qr_string);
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
        // return $result->getDataUri();
        header('Content-Type: ' . $result->getMimeType());
        return $result->getString();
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



    // TESTING PRINTER
    public function print_external()
    {
        $kd_booking = $this->request->getvar('kd');
        $data = $this->RiwayatModel->getRiwayatById($kd_booking);
        $tiket = $this->RiwayatModel->getTiket($kd_booking);

        echo json_encode(array('reservasi' => $data, 'tiket' => $tiket));
    }
}
