<?php

namespace App\Controllers;

use Exception;
use App\Models\MenuModel;
use App\Models\ApprovalModel;
// use \Mpdf\Mpdf;

class Approval extends BaseController
{
    protected $approval;
    protected $menu;
    protected $uri;
    public function __construct()
    {
        $this->approval = new ApprovalModel();
        $this->menu = new MenuModel();
        $this->uri = current_url(true);

        helper('log_helper');
        // helper('access_helper');
    }
    public function index()
    {

        if (session('id_user')) {

            $kd_menu_details = 'D02'; //CUSTOM CODE FROM DATABASE
            $access = $this->menu->selectaccess(session()->get('id_level'), $kd_menu_details);

            if (!empty($access)) {
                $data['id_user'] = session()->get('id_user');
                $data['nm_user'] = session()->get('nm_user');
                $data['id_level'] = session()->get('id_level');
                $data['comboboxAkun'] = $this->approval->comboboxAkun();
                $data['feature'] = getAccessFeature(session()->get('id_level'), $kd_menu_details);

                return view('approval/index', $data);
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

    public function axDataApproval()
    {
        if (session('id_user')) {
            $kd_menu_details = 'D02'; //CUSTOM CODE FROM DATABASE
            $access = $this->menu->selectaccess(session()->get('id_level'), $kd_menu_details);
            if (!empty($access)) {
                $draw = $this->request->getVar('draw');
                $start = $this->request->getVar('start');
                $length = $this->request->getVar('length');
                $search = $this->request->getVar('search')['value'];

                $id_akun = $this->request->getVar('id_akun');

                $data = $this->approval->getAllApproval($length, $start, $search, $id_akun);
                $count = $this->approval->getCountAllApproval($length, $start, $search, $id_akun);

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

    public function axSendDepositById()
    {
        if (session('id_user')) {
            $kd_menu_details = 'D02'; //CUSTOM CODE FROM DATABASE
            $access = $this->menu->selectaccess(session()->get('id_level'), $kd_menu_details);
            if (!empty($access)) {
                try {
                    $id_deposit = $this->request->getvar('id_deposit');

                    $data = array(
                        'id_deposit' => $id_deposit,
                        'id_approval' => session('id_user'),
                        'status' => 3,
                    );

                    $delete_deposit = $this->approval->setApprove($data);

                    if ($delete_deposit != $id_deposit) {
                        throw new Exception("Data deposit gagal diapprove");
                    }
                    return json_encode(array('status' => "success", 'message' => 'Data deposit berhasil diapprove'));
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

    public function axRejectDepositById()
    {
        if (session('id_user')) {
            $kd_menu_details = 'D02'; //CUSTOM CODE FROM DATABASE
            $access = $this->menu->selectaccess(session()->get('id_level'), $kd_menu_details);
            if (!empty($access)) {
                try {
                    $id_deposit = $this->request->getvar('id_deposit');

                    $data_reject = array(
                        'id_deposit' => $id_deposit,
                        'id_approval' => session('id_user'),
                        'status' => 4,
                    );

                    $delete_deposit = $this->approval->setReject($data_reject);

                    if ($delete_deposit != $id_deposit) {
                        throw new Exception("Data deposit gagal direject");
                    }
                    return json_encode(array('status' => "success", 'message' => 'Data deposit berhasil direject'));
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
