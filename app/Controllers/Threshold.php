<?php

namespace App\Controllers;

use App\Models\ThresholdModel;
use App\Models\MenuModel;
// use \Mpdf\Mpdf;

class Threshold extends BaseController
{
    protected $ThresholdModel;
    protected $MenuModel;
    protected $uri;
    public function __construct()
    {
        $this->ThresholdModel = new ThresholdModel();
        $this->MenuModel = new MenuModel();
        $this->uri = current_url(true);

        // helper('access_helper');
    }
    public function index()
    {
        if (session('id_user')) {
            $kd_menu_details = 'S10'; //CUSTOM CODE FROM DATABASE
            $access = $this->MenuModel->selectaccess(session()->get('id_level'), $kd_menu_details);
            if (!empty($access)) {
                $data['id_user'] = session()->get('id_user');
                $data['nm_user'] = session()->get('nm_user');
                $data['id_level'] = session()->get('id_level');
                return view('threshold/index', $data);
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

    public function ax_data_threshold()
    {
        if (session('id_user')) {
            $kd_menu_details = 'S10'; //CUSTOM CODE FROM DATABASE
            $access = $this->MenuModel->selectaccess(session()->get('id_level'), $kd_menu_details);
            if (!empty($access)) {
                $draw = $this->request->getVar('draw');
                $start = $this->request->getVar('start');
                $length = $this->request->getVar('length');
                $search = $this->request->getVar('search')['value'];
                $data = $this->ThresholdModel->getAllSettingThreshold($length, $start, $search);
                $count = $this->ThresholdModel->getCountAllSettingThreshold($length, $start, $search);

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


    public function ax_data_threshold_by_id()
    {

        if (session('id_user')) {
            $kd_menu_details = 'S10'; //CUSTOM CODE FROM DATABASE
            $access = $this->MenuModel->selectaccess(session()->get('id_level'), $kd_menu_details);
            if (!empty($access)) {
                $id_threshold_setting = $this->request->getvar('id_threshold_setting');

                $data = $this->ThresholdModel->getThresholdById($id_threshold_setting);
                // var_dump($data); exit;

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
            $kd_menu_details = 'S10'; //CUSTOM CODE FROM DATABASE
            $access = $this->MenuModel->selectaccess(session()->get('id_level'), $kd_menu_details);
            if (!empty($access)) {

                $id_setting = $this->request->getvar('id_threshold_setting');
                $nm_setting = $this->request->getvar('nm_setting');
                $kd_setting = $this->request->getvar('kd_setting');
                $nilai = $this->request->getvar('nilai');
                $active = $this->request->getvar('active');

                // var_dump($id_threshold_setting); exit;

                $data = array(
                    'id_setting' => $id_setting,
                    'nm_setting' => $nm_setting,
                    'kd_setting' => $kd_setting,
                    'nilai' => $nilai,
                    'active' => $active,
                );

                // var_dump($data); exit;
                if ($id_setting == 0) {
                    $data['id_setting'] = $this->ThresholdModel->insert_threshold($data);
                } else {
                    $data['id_setting'] = $this->ThresholdModel->update_threshold($data);
                }


                return json_encode(array('status' => "success", 'message' => 'Data Threshold berhasil disimpan'));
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
            $kd_menu_details = 'S10'; //CUSTOM CODE FROM DATABASE
            $access = $this->MenuModel->selectaccess(session()->get('id_level'), $kd_menu_details);
            if (!empty($access)) {

                $id_threshold_setting = $this->request->getvar('id_threshold_setting');

                $data = array(
                    'id_threshold_setting' => $id_threshold_setting,
                    'active' => 0
                );

                $data['id_threshold'] = $this->ThresholdModel->delete_threshold($data);

                return json_encode(array('status' => "success", 'message' => 'Data Threshold berhasil diubah'));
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
