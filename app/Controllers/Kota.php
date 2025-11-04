<?php

namespace App\Controllers;

use Exception;
use App\Models\MenuModel;
use App\Models\KotaModel;
// use \Mpdf\Mpdf;

class Kota extends BaseController
{
    protected $kota;
    protected $menu;
    protected $uri;
    public function __construct()
    {
        $this->kota = new KotaModel();
        $this->menu = new MenuModel();
        $this->uri = current_url(true);

        // helper('access_helper');
    }
    public function index()
    {

        if (session('id_user')) {

            $kd_menu_details = 'M02'; //CUSTOM CODE FROM DATABASE
            $access = $this->menu->selectaccess(session()->get('id_level'), $kd_menu_details);

            if (!empty($access)) {
                $data['id_user'] = session()->get('id_user');
                $data['nm_user'] = session()->get('nm_user');
                $data['id_level'] = session()->get('id_level');
                $data['feature'] = getAccessFeature(session()->get('id_level'), $kd_menu_details);
                return view('kota/index', $data);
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

    public function axDataKota()
    {
        if (session('id_user')) {
            $kd_menu_details = 'M02'; //CUSTOM CODE FROM DATABASE
            $access = $this->menu->selectaccess(session()->get('id_level'), $kd_menu_details);
            if (!empty($access)) {
                $draw = $this->request->getVar('draw');
                $start = $this->request->getVar('start');
                $length = $this->request->getVar('length');
                $search = $this->request->getVar('search')['value'];

                $active = $this->request->getVar('active');

                $data = $this->kota->getAllKota($length, $start, $search, $active);
                $count = $this->kota->getCountAllKota($length, $start, $search, $active);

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


    public function axDataKotaById()
    {

        if (session('id_user')) {
            $kd_menu_details = 'M02'; //CUSTOM CODE FROM DATABASE
            $access = $this->menu->selectaccess(session()->get('id_level'), $kd_menu_details);
            if (!empty($access)) {
                $id_kota = $this->request->getvar('id_kota');

                $data = $this->kota->getKotaById($id_kota);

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
            $kd_menu_details = 'M02'; //CUSTOM CODE FROM DATABASE
            $access = $this->menu->selectaccess(session()->get('id_level'), $kd_menu_details);
            if (!empty($access)) {
                try {

                    $id_kota = $this->request->getvar('id_kota');
                    $id_user = session('id_user');
                    $nm_kota = $this->request->getvar('nm_kota');
                    $active = $this->request->getvar('active');

                    if ($id_kota == 0) {
                        $data = array(
                            'id_kota' => $id_kota,
                            'nm_kota' => $nm_kota,
                            'cuser' => $id_user,
                            'active' => $active,
                        );
                    } else {
                        $data = array(
                            'id_kota' => $id_kota,
                            'nm_kota' => $nm_kota,
                            'udate' => $id_user,
                            'active' => $active,
                        );
                    }

                    if ($id_kota == 0) {
                        $insert = $this->kota->insertKota($data);

                        if ($insert < 0) {
                            throw new Exception("Data Kota gagal disimpan");
                        }
                    } else {
                        $update = $this->kota->updateKota($data);
                        if ($update != $id_kota) {
                            throw new Exception("Data Kota gagal disimpan");
                        }
                    }

                    return json_encode(array('status' => "success", 'message' => 'Data Kota berhasil disimpan'));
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
            $kd_menu_details = 'M02'; //CUSTOM CODE FROM DATABASE
            $access = $this->menu->selectaccess(session()->get('id_level'), $kd_menu_details);
            if (!empty($access)) {
                try {
                    $id_kota = $this->request->getvar('id_kota');

                    $data = array(
                        'id_kota' => $id_kota,
                        'active' => 2,
                    );

                    $delete_Kota = $this->kota->deleteKota($data);

                    if ($delete_Kota != $id_kota) {
                        throw new Exception("Data Kota gagal dihapus");
                    }
                    return json_encode(array('status' => "success", 'message' => 'Data Kota berhasil dihapus'));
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
}
