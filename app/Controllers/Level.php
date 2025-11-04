<?php

namespace App\Controllers;

use App\Models\LevelModel;
use App\Models\MenuModel;
// use \Mpdf\Mpdf;

class Level extends BaseController
{
    protected $LevelModel;
    protected $MenuModel;
    protected $uri;
    public function __construct()
    {
        $this->LevelModel = new LevelModel();
        $this->MenuModel = new MenuModel();
        $this->uri = current_url(true);

        // helper('access_helper');
    }
    public function index()
    {
        if (session('id_user')) {
            $kd_menu_details = 'S01'; //CUSTOM CODE FROM DATABASE
            $access = $this->MenuModel->selectaccess(session()->get('id_level'), $kd_menu_details);
            if (!empty($access)) {
                $data['id_user'] = session()->get('id_user');
                $data['nm_user'] = session()->get('nm_user');
                $data['id_level'] = session()->get('id_level');
                return view('level/index', $data);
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

    public function ax_data_level()
    {
        if (session('id_user')) {
            $kd_menu_details = 'S01'; //CUSTOM CODE FROM DATABASE
            $access = $this->MenuModel->selectaccess(session()->get('id_level'), $kd_menu_details);
            if (!empty($access)) {
                $draw = $this->request->getVar('draw');
                $start = $this->request->getVar('start');
                $length = $this->request->getVar('length');
                $search = $this->request->getVar('search')['value'];
                $data = $this->LevelModel->getAllLevel($length, $start, $search);
                $count = $this->LevelModel->getCountAllLevel($length, $start, $search);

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


    public function ax_data_level_by_id()
    {

        if (session('id_user')) {
            $kd_menu_details = 'S01'; //CUSTOM CODE FROM DATABASE
            $access = $this->MenuModel->selectaccess(session()->get('id_level'), $kd_menu_details);
            if (!empty($access)) {
                $id_level = $this->request->getvar('id_level');

                $data = $this->LevelModel->getLevelById($id_level);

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
            $kd_menu_details = 'S01'; //CUSTOM CODE FROM DATABASE
            $access = $this->MenuModel->selectaccess(session()->get('id_level'), $kd_menu_details);
            if (!empty($access)) {

                $id_level = $this->request->getvar('id_level');
                $nm_level = $this->request->getvar('nm_level');
                $active = $this->request->getvar('active');

                $data = array(
                    'id_level' => $id_level,
                    'nm_level' => $nm_level,
                    'active' => $active,
                    'id_perusahaan' => 77
                );
                if ($id_level == 0) {
                    $data['id_level'] = $this->LevelModel->insert_level($data);
                } else {
                    $data['id_level'] = $this->LevelModel->update_level($data);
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
            $kd_menu_details = 'S01'; //CUSTOM CODE FROM DATABASE
            $access = $this->MenuModel->selectaccess(session()->get('id_level'), $kd_menu_details);
            if (!empty($access)) {

                $id_level = $this->request->getvar('id_level');

                $data = array(
                    'id_level' => $id_level,
                    'active' => 2
                );

                $data['id_level'] = $this->LevelModel->delete_level($data);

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


    //GROUPS ACCESS PAGE
    public function groups_access($id_level)
    {
        if (session('id_user')) {
            $kd_menu_details = 'S01'; //CUSTOM CODE FROM DATABASE
            $access = $this->MenuModel->selectaccess(session()->get('id_level'), $kd_menu_details);
            if (!empty($access)) {

                $data['id_level'] = $id_level;
                return view('level/group_access', $data);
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

    public function ax_data_menu_groups_access()
    {
        if (session('id_user')) {
            $kd_menu_details = 'S01'; //CUSTOM CODE FROM DATABASE
            $access = $this->MenuModel->selectaccess(session()->get('id_level'), $kd_menu_details);
            if (!empty($access)) {

                $id_level = $this->request->getVar('id_level');
                $draw = $this->request->getVar('draw');
                $start = $this->request->getVar('start');
                $length = $this->request->getVar('length');
                $search = $this->request->getVar('search')['value'];
                $data = $this->LevelModel->getAlllevel_groups_access($length, $start, $search, $id_level);
                $count = $this->LevelModel->getCountAlllevel_groups_access($length, $start, $search);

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


    public function ax_set_group_access()
    {

        if (session('id_user')) {
            $kd_menu_details = 'S01'; //CUSTOM CODE FROM DATABASE
            $access = $this->MenuModel->selectaccess(session()->get('id_level'), $kd_menu_details);
            if (!empty($access)) {

                $id_level = $this->request->getvar('id_level');
                $id_menu_groups = $this->request->getvar('id_menu_groups');
                $id_menu_groups_access = $this->request->getvar('id_menu_groups_access');
                $active = $this->request->getvar('active');

                $data = array(
                    'id_level' => $id_level,
                    'id_menu_groups' => $id_menu_groups,
                    'active' => 1
                );
                if ($id_menu_groups_access == 0 && $active == 0) {
                    $data['id_menu_groups_acccess'] = $this->LevelModel->save_groups_access_data($data);
                } elseif ($id_menu_groups_access != 0 && $active == 0) {
                    $data += array('id_menu_groups_access' => $id_menu_groups_access);
                    $data['id_menu_groups_acccess'] = $this->LevelModel->update_groups_access_data($data);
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


    public function ax_unset_group_access()
    {

        if (session('id_user')) {
            $kd_menu_details = 'S01'; //CUSTOM CODE FROM DATABASE
            $access = $this->MenuModel->selectaccess(session()->get('id_level'), $kd_menu_details);
            if (!empty($access)) {

                $id_level = $this->request->getvar('id_level');
                $id_menu_groups = $this->request->getvar('id_menu_groups');
                $id_menu_groups_access = $this->request->getvar('id_menu_groups_access');
                $active = $this->request->getvar('active');

                $data = array(
                    'id_level' => $id_level,
                    'id_menu_groups' => $id_menu_groups,
                    'id_menu_groups_access' => $id_menu_groups_access,
                    'active' => 0
                );

                $data['id_menu_groups_acccess'] = $this->LevelModel->update_groups_access_data($data);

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


    //DETAILS ACCESS PAGE
    public function details_access($id_level)
    {
        if (session('id_user')) {
            $kd_menu_details = 'S01'; //CUSTOM CODE FROM DATABASE
            $access = $this->MenuModel->selectaccess(session()->get('id_level'), $kd_menu_details);
            if (!empty($access)) {

                $data['id_level'] = $id_level;
                return view('level/details_access', $data);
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

    public function ax_data_menu_details_access()
    {
        if (session('id_user')) {
            $kd_menu_details = 'S01'; //CUSTOM CODE FROM DATABASE
            $access = $this->MenuModel->selectaccess(session()->get('id_level'), $kd_menu_details);
            if (!empty($access)) {

                $id_level = $this->request->getVar('id_level');
                $draw = $this->request->getVar('draw');
                $start = $this->request->getVar('start');
                $length = $this->request->getVar('length');
                $search = $this->request->getVar('search')['value'];
                $data = $this->LevelModel->getAlllevel_details_access($length, $start, $search, $id_level);
                $count = $this->LevelModel->getCountAlllevel_details_access($length, $start, $search);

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


    public function ax_set_details_access()
    {
        if (session('id_user')) {
            $kd_menu_details = 'S01'; //CUSTOM CODE FROM DATABASE
            $access = $this->MenuModel->selectaccess(session()->get('id_level'), $kd_menu_details);
            if (!empty($access)) {

                $id_level = $this->request->getvar('id_level');
                $id_menu_details = $this->request->getvar('id_menu_details');
                $id_menu_details_access = $this->request->getvar('id_menu_details_access');
                $active = $this->request->getvar('active');

                $data = array(
                    'id_level' => $id_level,
                    'id_menu_details' => $id_menu_details,
                    'active' => 1
                );
                if ($id_menu_details_access == 0 && $active == 0) {
                    $data['id_menu_details_acccess'] = $this->LevelModel->save_details_access_data($data);
                } elseif ($id_menu_details_access != 0 && $active == 0) {
                    $data += array('id_menu_details_access' => $id_menu_details_access);
                    $data['id_menu_details_acccess'] = $this->LevelModel->update_details_access_data($data);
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


    public function ax_unset_details_access()
    {
        if (session('id_user')) {
            $kd_menu_details = 'S01'; //CUSTOM CODE FROM DATABASE
            $access = $this->MenuModel->selectaccess(session()->get('id_level'), $kd_menu_details);
            if (!empty($access)) {

                $id_level = $this->request->getvar('id_level');
                $id_menu_details = $this->request->getvar('id_menu_details');
                $id_menu_details_access = $this->request->getvar('id_menu_details_access');
                $active = $this->request->getvar('active');

                $data = array(
                    'id_level' => $id_level,
                    'id_menu_details' => $id_menu_details,
                    'id_menu_details_access' => $id_menu_details_access,
                    'active' => 0
                );

                $data['id_menu_details_acccess'] = $this->LevelModel->update_details_access_data($data);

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

    public function access($id_level)
    {
        if (session('id_user')) {
            $kd_menu_details = 'S01'; //CUSTOM CODE FROM DATABASE
            $access = $this->MenuModel->selectaccess(session()->get('id_level'), $kd_menu_details);

            if (!empty($access)) {
                $data['id_level'] = $id_level;
                $data['level'] = $this->LevelModel->getLevelById($id_level);

                $data['groups'] = $this->LevelModel->getAccessMenuGroup($id_level);
                $data['details'] = $this->LevelModel->getAccessMenuDetail($id_level);

                return view('level/access', $data);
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

    public function saveGroupAccess()
    {
        if (session('id_user')) {
            $kd_menu_details = 'S01'; //CUSTOM CODE FROM DATABASE
            $access = $this->MenuModel->selectaccess(session()->get('id_level'), $kd_menu_details);

            if (!empty($access)) {
                $id_menu_groups_access = htmlspecialchars($this->request->getvar('id_menu_groups_access'));
                $isChecked = htmlspecialchars($this->request->getvar('isChecked')) == 'true' ? 1 : 0;
                $id_level = htmlspecialchars($this->request->getvar('id_level'));

                $data = [
                    'id_menu_groups_access' => $id_menu_groups_access,
                    'active' => $isChecked
                ];

                $update = $this->LevelModel->updateAccessMenuGroup($data, $id_level);

                if ($update === FALSE) {
                    echo json_encode(array('status' => "error", 'message' => "Failed to update data"));
                    return;
                }

                echo json_encode(array('status' => "success", 'message' => "Data has been updated"));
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

    public function saveDetailAccess()
    {
        if (session('id_user')) {
            $kd_menu_details = 'S01'; //CUSTOM CODE FROM DATABASE
            $access = $this->MenuModel->selectaccess(session()->get('id_level'), $kd_menu_details);

            if (!empty($access)) {
                $id_menu_details_access = htmlspecialchars($this->request->getvar('id_menu_details_access'));
                $isCheckedAccess = htmlspecialchars($this->request->getvar('isCheckedAccess')) == 'true' ? 1 : 0;
                $isCheckedCreate = htmlspecialchars($this->request->getvar('isCheckedCreate')) == 'true' ? 1 : 0;
                $isCheckedUpdate = htmlspecialchars($this->request->getvar('isCheckedUpdate')) == 'true' ? 1 : 0;
                $isCheckedDelete = htmlspecialchars($this->request->getvar('isCheckedDelete')) == 'true' ? 1 : 0;

                $data = [
                    'id_menu_details_access' => $id_menu_details_access,
                    'active' => $isCheckedAccess,
                    'create_action' => $isCheckedCreate,
                    'update_action' => $isCheckedUpdate,
                    'delete_action' => $isCheckedDelete
                ];

                $update = $this->LevelModel->updateAccessMenuDetail($data);

                if ($update === FALSE) {
                    echo json_encode(array('status' => "error", 'message' => "Failed to update data"));
                    return;
                }

                echo json_encode(array('status' => "success", 'message' => "Data has been updated"));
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
