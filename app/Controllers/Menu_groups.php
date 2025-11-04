<?php

namespace App\Controllers;

use App\Models\MenuGroupsModel;
use App\Models\MenuModel;

class Menu_groups extends BaseController
{
    protected $MenuGroupsModel;
    protected $MenuModel;
    protected $uri;
    public function __construct()
    {
        $this->MenuGroupsModel = new MenuGroupsModel();
        $this->MenuModel = new MenuModel();
        $this->uri = current_url(true);

        // helper('access_helper');
    }
    public function index()
    {
        if (session('id_user')) {
            $kd_menu_details = 'S06'; //CUSTOM CODE FROM DATABASE
            $access = $this->MenuModel->selectaccess(session()->get('id_level'), $kd_menu_details);
            if (!empty($access)) {
                $data['id_user'] = session()->get('id_user');
                $data['nm_user'] = session()->get('nm_user');
                $data['id_level'] = session()->get('id_level');
                return view('menu_groups/index', $data);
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

    public function ax_data_menu_groups()
    {
        if (session('id_user')) {
            $kd_menu_details = 'S06'; //CUSTOM CODE FROM DATABASE
            $access = $this->MenuModel->selectaccess(session()->get('id_level'), $kd_menu_details);
            if (!empty($access)) {

                $draw = $this->request->getVar('draw');
                $start = $this->request->getVar('start');
                $length = $this->request->getVar('length');
                $search = $this->request->getVar('search')['value'];
                $data = $this->MenuGroupsModel->getAllmenu_groups($length, $start, $search);
                $count = $this->MenuGroupsModel->getCountAllmenu_groups($length, $start, $search);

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


    public function ax_data_menu_groups_by_id()
    {
        if (session('id_user')) {
            $kd_menu_details = 'S06'; //CUSTOM CODE FROM DATABASE
            $access = $this->MenuModel->selectaccess(session()->get('id_level'), $kd_menu_details);
            if (!empty($access)) {

                $id_menu_groups = $this->request->getvar('id_menu_groups');

                $data = $this->MenuGroupsModel->getmenu_groupsById($id_menu_groups);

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


    public function ax_save_data()
    {
        if (session('id_user')) {
            $kd_menu_details = 'S06'; //CUSTOM CODE FROM DATABASE
            $access = $this->MenuModel->selectaccess(session()->get('id_level'), $kd_menu_details);
            if (!empty($access)) {

                $id_menu_groups = $this->request->getvar('id_menu_groups');
                $nm_menu_groups = $this->request->getvar('nm_menu_groups');
                $active = $this->request->getvar('active');

                $data = array(
                    'id_menu_groups' => $id_menu_groups,
                    'nm_menu_groups' => $nm_menu_groups,
                    'active' => $active,
                );
                if ($id_menu_groups == 0) {
                    $data['id_menu_groups'] = $this->MenuGroupsModel->insert_menu_groups($data);
                } else {
                    $data['id_menu_groups'] = $this->MenuGroupsModel->update_menu_groups($data);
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
            $kd_menu_details = 'S06'; //CUSTOM CODE FROM DATABASE
            $access = $this->MenuModel->selectaccess(session()->get('id_level'), $kd_menu_details);
            if (!empty($access)) {

                $id_menu_groups = $this->request->getvar('id_menu_groups');

                $data = array(
                    'id_menu_groups' => $id_menu_groups,
                    'active' => 2
                );

                $data['id_menu_groups'] = $this->MenuGroupsModel->delete_menu_groups($data);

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
