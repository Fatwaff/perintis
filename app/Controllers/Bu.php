<?php

namespace App\Controllers;

use App\Models\BuModel;
use App\Models\MenuModel;
// use \Mpdf\Mpdf;

class Bu extends BaseController
{
    protected $cabang;
    protected $menu;
    protected $uri;
    public function __construct()
    {
        $this->cabang = new BuModel();
        $this->menu = new MenuModel();
        $this->uri = current_url(true);
        // helper('access_helper');
    }
    public function index()
    {

        if (session('id_user')) {

            $kd_menu_details = 'S02'; //CUSTOM CODE FROM DATABASE
            $access = $this->menu->selectaccess(session()->get('id_level'), $kd_menu_details);

            if (!empty($access)) {
                $data['id_user'] = session()->get('id_user');
                $data['nm_user'] = session()->get('nm_user');
                $data['id_level'] = session()->get('id_level');
                $data['feature'] = getAccessFeature(session()->get('id_level'), $kd_menu_details);
                return view('bu/index', $data);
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

    public function axDataBu()
    {
        if (session('id_user')) {
            $kd_menu_details = 'S02'; //CUSTOM CODE FROM DATABASE
            $access = $this->menu->selectaccess(session()->get('id_level'), $kd_menu_details);
            if (!empty($access)) {
                $draw = $this->request->getVar('draw');
                $start = $this->request->getVar('start');
                $length = $this->request->getVar('length');
                $search = $this->request->getVar('search')['value'];
                $data = $this->cabang->getAllBu($length, $start, $search);
                $count = $this->cabang->getCountAllBu($length, $start, $search);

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


    public function axDataBuById()
    {

        if (session('id_user')) {
            $kd_menu_details = 'S02'; //CUSTOM CODE FROM DATABASE
            $access = $this->menu->selectaccess(session()->get('id_level'), $kd_menu_details);
            if (!empty($access)) {
                $id_bu = $this->request->getvar('id_bu');

                $data = $this->cabang->getBuById($id_bu);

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


    public function access($id_bu)
    {
        if (session('id_user')) {
            $kd_menu_details = 'S02'; //CUSTOM CODE FROM DATABASE
            $access = $this->menu->selectaccess(session()->get('id_level'), $kd_menu_details);

            if (!empty($access)) {
                $data['cabang'] = $this->cabang->getBuById($id_bu);
                $data['id_user'] = session()->get('id_user');
                $data['nm_user'] = session()->get('nm_user');
                $data['id_level'] = session()->get('id_level');
                $data['feature'] = getAccessFeature(session()->get('id_level'), $kd_menu_details);

                $data['id_bu'] = $id_bu;
                $data['comboboxUser'] = $this->cabang->comboboxUser();
                return view('bu/access', $data);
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

    public function axDataBuAccess()
    {
        if (session('id_user')) {
            $kd_menu_details = 'S02'; //CUSTOM CODE FROM DATABASE
            $access = $this->menu->selectaccess(session()->get('id_level'), $kd_menu_details);
            if (!empty($access)) {

                $draw = $this->request->getVar('draw');
                $start = $this->request->getVar('start');
                $length = $this->request->getVar('length');
                $search = $this->request->getVar('search')['value'];

                $id_bu = $this->request->getPost('id_bu');

                $data = $this->cabang->getAllBuAccess($length, $start, $search, $id_bu);
                $count = $this->cabang->getCountAllBuAccess($length, $start, $search, $id_bu);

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

    public function axDataBuAccessById()
    {
        if (session('id_user')) {
            $kd_menu_details = 'S02'; //CUSTOM CODE FROM DATABASE
            $access = $this->menu->selectaccess(session()->get('id_level'), $kd_menu_details);
            if (!empty($access)) {

                $id_bu_access = $this->request->getvar('id_bu_access');

                $data = $this->cabang->getBuAccessById($id_bu_access);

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
            $kd_menu_details = 'S02'; //CUSTOM CODE FROM DATABASE
            $access = $this->menu->selectaccess(session()->get('id_level'), $kd_menu_details);
            if (!empty($access)) {

                $id_bu_access = $this->request->getvar('id_bu_access');
                $id_bu = $this->request->getvar('id_bu');
                $id_user = $this->request->getvar('id_user');
                $active = $this->request->getvar('active');

                $data = array(
                    'id_bu_access' => $id_bu_access,
                    'id_bu' => $id_bu,
                    'id_user' => $id_user,
                    'active' => $active,
                );
                if ($id_bu_access == 0) {
                    $data['id_bu_access'] = $this->cabang->insertBuAccess($data);
                } else {
                    $data['id_bu_access'] = $this->cabang->updateBuAccess($data);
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

    public function axDeleteDataAccess()
    {
        if (session('id_user')) {
            $kd_menu_details = 'S02'; //CUSTOM CODE FROM DATABASE
            $access = $this->menu->selectaccess(session()->get('id_level'), $kd_menu_details);
            if (!empty($access)) {

                $id_bu_access = $this->request->getvar('id_bu_access');

                $data = array(
                    'id_bu_access' => $id_bu_access,
                    'active' => 2
                );

                $data['id_bu_access'] = $this->cabang->deleteBuAccess($data);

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
}
