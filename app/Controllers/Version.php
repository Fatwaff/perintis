<?php

namespace App\Controllers;

use App\Models\VersionModel;
use App\Models\MenuModel;
// use \Mpdf\Mpdf;

class Version extends BaseController
{
    protected $VersionModel;
    protected $MenuModel;
    protected $uri;
    public function __construct()
    {
        $this->VersionModel = new VersionModel();
        $this->MenuModel = new MenuModel();
        $this->uri = current_url(true);

        // helper('access_helper');
    }
    public function index()
    {
        if (session('id_user')) {
            $kd_menu_details = 'S09'; //CUSTOM CODE FROM DATABASE
            $access = $this->MenuModel->selectaccess(session()->get('id_level'), $kd_menu_details);
            if (!empty($access)) {
                $data['id_user'] = session()->get('id_user');
                $data['nm_user'] = session()->get('nm_user');
                $data['id_level'] = session()->get('id_level');
                return view('version/index', $data);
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

    public function ax_data_version()
    {
        if (session('id_user')) {
            $kd_menu_details = 'S09'; //CUSTOM CODE FROM DATABASE
            $access = $this->MenuModel->selectaccess(session()->get('id_level'), $kd_menu_details);
            if (!empty($access)) {
                $draw = $this->request->getVar('draw');
                $start = $this->request->getVar('start');
                $length = $this->request->getVar('length');
                $search = $this->request->getVar('search')['value'];
                $data = $this->VersionModel->getAllVersion($length, $start, $search);
                $count = $this->VersionModel->getCountAllVersion($length, $start, $search);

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


    public function ax_data_version_by_id()
    {

        if (session('id_user')) {
            $kd_menu_details = 'S09'; //CUSTOM CODE FROM DATABASE
            $access = $this->MenuModel->selectaccess(session()->get('id_level'), $kd_menu_details);
            if (!empty($access)) {
                $id_version_apps = $this->request->getvar('id_version_apps');

                $data = $this->VersionModel->getVersionById($id_version_apps);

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
            $kd_menu_details = 'S09'; //CUSTOM CODE FROM DATABASE
            $access = $this->MenuModel->selectaccess(session()->get('id_level'), $kd_menu_details);
            if (!empty($access)) {

                $id_version_apps = $this->request->getvar('id_version_apps');
                $code_version = $this->request->getvar('code_version');
                $name_version = $this->request->getvar('name_version');
                $type_apps = $this->request->getvar('type_apps');
                $keterangan = $this->request->getvar('keterangan');
                $active = $this->request->getvar('active');

                $data = array(
                    'id_version_apps' => $id_version_apps,
                    'version_code' => $code_version,
                    'version_name' => $name_version,
                    'type_apps' => $type_apps,
                    'keterangan' => $keterangan,
                    'active' => $active,
                );
                if ($id_version_apps == 0) {
                    $data['id_version_apps'] = $this->VersionModel->insert_version($data);
                } else {
                    $data['id_version_apps'] = $this->VersionModel->update_version($data);
                }


                return json_encode(array('status' => "success", 'message' => 'Data Version berhasil disimpan'));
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
            $kd_menu_details = 'S09'; //CUSTOM CODE FROM DATABASE
            $access = $this->MenuModel->selectaccess(session()->get('id_level'), $kd_menu_details);
            if (!empty($access)) {

                $id_version_apps = $this->request->getvar('id_version_apps');

                $data = array(
                    'id_version_apps' => $id_version_apps,
                    'active' => 0
                );

                $data['id_version'] = $this->VersionModel->delete_version($data);

                return json_encode(array('status' => "success", 'message' => 'Data Version berhasil diubah'));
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
