<?php

namespace App\Controllers;

use Exception;
use App\Models\MenuModel;
use App\Models\LokasiModel;
// use \Mpdf\Mpdf;

class Lokasi extends BaseController
{
    protected $lokasi;
    protected $menu;
    protected $uri;
    public function __construct()
    {
        $this->lokasi = new LokasiModel();
        $this->menu = new MenuModel();
        $this->uri = current_url(true);

        // helper('access_helper');
    }
    public function index()
    {

        if (session('id_user')) {

            $kd_menu_details = 'M01'; //CUSTOM CODE FROM DATABASE
            $access = $this->menu->selectaccess(session()->get('id_level'), $kd_menu_details);

            if (!empty($access)) {
                $data['id_user'] = session()->get('id_user');
                $data['nm_user'] = session()->get('nm_user');
                $data['id_level'] = session()->get('id_level');
                $data['comboboxCabang'] = $this->lokasi->comboboxCabang();
                $data['comboboxKota'] = $this->lokasi->comboboxKota();
                $data['feature'] = getAccessFeature(session()->get('id_level'), $kd_menu_details);
                return view('lokasi/index', $data);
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

    public function axDataLokasi()
    {
        if (session('id_user')) {
            $kd_menu_details = 'M01'; //CUSTOM CODE FROM DATABASE
            $access = $this->menu->selectaccess(session()->get('id_level'), $kd_menu_details);
            if (!empty($access)) {
                $draw = $this->request->getVar('draw');
                $start = $this->request->getVar('start');
                $length = $this->request->getVar('length');
                $search = $this->request->getVar('search')['value'];

                $id_bu = $this->request->getVar('id_bu');
                $id_kota = $this->request->getVar('id_kota');
                $active = $this->request->getVar('active');

                $data = $this->lokasi->getAllLokasi($length, $start, $search, $id_bu, $active, $id_kota);
                $count = $this->lokasi->getCountAllLokasi($length, $start, $search, $id_bu, $active, $id_kota);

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


    public function axDataLokasiById()
    {

        if (session('id_user')) {
            $kd_menu_details = 'M01'; //CUSTOM CODE FROM DATABASE
            $access = $this->menu->selectaccess(session()->get('id_level'), $kd_menu_details);
            if (!empty($access)) {
                $id_lokasi = $this->request->getvar('id_lokasi');

                $data = $this->lokasi->getLokasiById($id_lokasi);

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

    public function axSaveData()
    {
        if (session('id_user')) {
            $kd_menu_details = 'M01'; //CUSTOM CODE FROM DATABASE
            $access = $this->menu->selectaccess(session()->get('id_level'), $kd_menu_details);
            if (!empty($access)) {
                try {

                    $id_lokasi = $this->request->getvar('id_lokasi');
                    $id_kota_add = $this->request->getvar('id_kota_add');
                    $id_user = session('id_user');
                    $kd_lokasi = $this->request->getvar('kd_lokasi');
                    $nm_lokasi = $this->request->getvar('nm_lokasi');
                    $alamat = $this->request->getvar('alamat');
                    $longitude = $this->request->getvar('longitude');
                    $latitude = $this->request->getvar('latitude');
                    $id_bu = $this->request->getvar('id_bu');
                    $active = $this->request->getvar('active');

                    if ($id_lokasi == 0) {
                        $data = array(
                            'id_lokasi' => $id_lokasi,
                            'id_kota' => $id_kota_add,
                            'cuser' => $id_user,
                            'nm_lokasi' => $nm_lokasi,
                            'kd_lokasi' => $kd_lokasi,
                            'alamat' => $alamat,
                            'longitude' => $longitude,
                            'latitude' => $latitude,
                            'id_cabang' => $id_bu,
                            'active' => $active,
                        );
                    } else {
                        $data = array(
                            'id_lokasi' => $id_lokasi,
                            'id_kota' => $id_kota_add,
                            'udate' => $id_user,
                            'nm_lokasi' => $nm_lokasi,
                            'kd_lokasi' => $kd_lokasi,
                            'alamat' => $alamat,
                            'longitude' => $longitude,
                            'latitude' => $latitude,
                            'id_cabang' => $id_bu,
                            'active' => $active,
                        );
                    }

                    if ($id_lokasi == 0) {
                        $insert = $this->lokasi->insertLokasi($data);

                        if ($insert < 0) {
                            throw new Exception("Data lokasi gagal disimpan");
                        }
                    } else {
                        $update = $this->lokasi->updateLokasi($data);
                        if ($update != $id_lokasi) {
                            throw new Exception("Data lokasi gagal disimpan");
                        }
                    }

                    return json_encode(array('status' => "success", 'message' => 'Data lokasi berhasil disimpan'));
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

    public function axDeleteData()
    {
        if (session('id_user')) {
            $kd_menu_details = 'M01'; //CUSTOM CODE FROM DATABASE
            $access = $this->menu->selectaccess(session()->get('id_level'), $kd_menu_details);
            if (!empty($access)) {
                try {
                    $id_lokasi = $this->request->getvar('id_lokasi');

                    $data = array(
                        'id_lokasi' => $id_lokasi,
                        'active' => 2,
                    );

                    $delete_lokasi = $this->lokasi->deleteLokasi($data);

                    if ($delete_lokasi != $id_lokasi) {
                        throw new Exception("Data lokasi gagal dihapus");
                    }
                    return json_encode(array('status' => "success", 'message' => 'Data lokasi berhasil dihapus'));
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

    // ======================= ACCESS ======================
    public function access($id_lokasi)
    {

        if (session('id_user')) {

            $kd_menu_details = 'M01'; //CUSTOM CODE FROM DATABASE
            $access = $this->menu->selectaccess(session()->get('id_level'), $kd_menu_details);

            if (!empty($access)) {
                $data['id_user'] = session()->get('id_user');
                $data['nm_user'] = session()->get('nm_user');
                $data['id_level'] = session()->get('id_level');
                $data['id_lokasi'] = $id_lokasi;
                $data['comboboxCabang'] = $this->lokasi->comboboxCabang();
                $data['feature'] = getAccessFeature(session()->get('id_level'), $kd_menu_details);
                return view('lokasi/access', $data);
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

    public function axDataLokasiAccess()
    {
        if (session('id_user')) {
            $kd_menu_details = 'M01'; //CUSTOM CODE FROM DATABASE
            $access = $this->menu->selectaccess(session()->get('id_level'), $kd_menu_details);
            if (!empty($access)) {
                $draw = $this->request->getVar('draw');
                $start = $this->request->getVar('start');
                $length = $this->request->getVar('length');
                $search = $this->request->getVar('search')['value'];

                $id_lokasi = $this->request->getVar('id_lokasi');

                $data = $this->lokasi->getAllLokasiAccess($length, $start, $search, $id_lokasi);
                $count = $this->lokasi->getCountAllLokasiAccess($length, $start, $search, $id_lokasi);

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


    public function axDataLokasiAccessById()
    {

        if (session('id_user')) {
            $kd_menu_details = 'M01'; //CUSTOM CODE FROM DATABASE
            $access = $this->menu->selectaccess(session()->get('id_level'), $kd_menu_details);
            if (!empty($access)) {
                $id_akses_lokasi = $this->request->getvar('id_akses_lokasi');

                $data = $this->lokasi->getLokasiAccessById($id_akses_lokasi);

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

    public function axSaveDataAccess()
    {
        if (session('id_user')) {
            $kd_menu_details = 'M01'; //CUSTOM CODE FROM DATABASE
            $access = $this->menu->selectaccess(session()->get('id_level'), $kd_menu_details);
            if (!empty($access)) {
                try {

                    $id_akses_lokasi = $this->request->getvar('id_akses_lokasi');
                    $id_lokasi = $this->request->getvar('id_lokasi');
                    $id_bu = $this->request->getvar('id_bu');
                    $type_lokasi = $this->request->getvar('type_lokasi');
                    $active = $this->request->getvar('active');


                    $data = array(
                        'id_akses_lokasi' => $id_akses_lokasi,
                        'id_lokasi' => $id_lokasi,
                        'id_bu' => $id_bu,
                        'type_lokasi' => $type_lokasi,
                        'cuser' => session()->get('id_user'),
                        'active' => $active,
                    );

                    if ($id_akses_lokasi == 0) {
                        $insert = $this->lokasi->insertLokasiAccess($data);

                        if ($insert < 0) {
                            throw new Exception("Data lokasi gagal disimpan");
                        }
                    } else {
                        $update = $this->lokasi->updateLokasiAccess($data);
                        if ($update != $id_akses_lokasi) {
                            throw new Exception("Data lokasi gagal disimpan");
                        }
                    }

                    return json_encode(array('status' => "success", 'message' => 'Data lokasi berhasil disimpan'));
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

    public function axDeleteDataAccess()
    {
        if (session('id_user')) {
            $kd_menu_details = 'M01'; //CUSTOM CODE FROM DATABASE
            $access = $this->menu->selectaccess(session()->get('id_level'), $kd_menu_details);
            if (!empty($access)) {
                try {
                    $id_akses_lokasi = $this->request->getvar('id_akses_lokasi');

                    $data = array(
                        'id_akses_lokasi' => $id_akses_lokasi,
                        'active' => 0,
                    );

                    $delete_lokasi = $this->lokasi->deleteLokasiAccess($data);

                    if ($delete_lokasi != $id_akses_lokasi) {
                        throw new Exception("Data lokasi gagal dihapus");
                    }
                    return json_encode(array('status' => "success", 'message' => 'Data lokasi berhasil dihapus'));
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
    // ======================= ACCESS ======================
    public function comboboxCabang()
    {

        $data['cabang'] = $this->lokasi->comboboxCabang();

        return json_encode($data);
    }

    public function comboboxKota()
    {

        $data['kota'] = $this->lokasi->comboboxKota();

        return json_encode($data);
    }
}
