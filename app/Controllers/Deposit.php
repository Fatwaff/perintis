<?php

namespace App\Controllers;

use Exception;
use App\Models\MenuModel;
use App\Models\DepositModel;
// use \Mpdf\Mpdf;

class Deposit extends BaseController
{
    protected $deposit;
    protected $menu;
    protected $uri;
    public function __construct()
    {
        $this->deposit = new DepositModel();
        $this->menu = new MenuModel();
        $this->uri = current_url(true);

        // helper('access_helper');
    }
    public function index()
    {

        if (session('id_user')) {

            $kd_menu_details = 'D01'; //CUSTOM CODE FROM DATABASE
            $access = $this->menu->selectaccess(session()->get('id_level'), $kd_menu_details);

            if (!empty($access)) {
                $data['id_user'] = session()->get('id_user');
                $data['nm_user'] = session()->get('nm_user');
                $data['id_level'] = session()->get('id_level');
                $data['feature'] = getAccessFeature(session()->get('id_level'), $kd_menu_details);
                return view('deposit/index', $data);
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

    public function axDataDeposit()
    {
        if (session('id_user')) {
            $kd_menu_details = 'D01'; //CUSTOM CODE FROM DATABASE
            $access = $this->menu->selectaccess(session()->get('id_level'), $kd_menu_details);
            if (!empty($access)) {
                $draw = $this->request->getVar('draw');
                $start = $this->request->getVar('start');
                $length = $this->request->getVar('length');
                $search = $this->request->getVar('search')['value'];

                $active = $this->request->getVar('active');
                $id_user = session()->get('id_user');
                $id_level = session()->get('id_level');

                $data = $this->deposit->getAllDeposit($length, $start, $search, $active, $id_user, $id_level);
                $count = $this->deposit->getCountAllDeposit($length, $start, $search, $active, $id_user, $id_level);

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

    public function axDataDepositById()
    {

        if (session('id_user')) {
            $kd_menu_details = 'D01'; //CUSTOM CODE FROM DATABASE
            $access = $this->menu->selectaccess(session()->get('id_level'), $kd_menu_details);
            if (!empty($access)) {
                $id_deposit = $this->request->getvar('id_deposit');

                $data = $this->deposit->getDepositById($id_deposit);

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
            $kd_menu_details = 'D01'; //CUSTOM CODE FROM DATABASE
            $access = $this->menu->selectaccess(session()->get('id_level'), $kd_menu_details);
            if (!empty($access)) {
                try {

                    $id_deposit = $this->request->getvar('id_deposit');
                    $id_user = session('id_user');
                    $tanggal = $this->request->getvar('tanggal');
                    $saldo = $this->request->getvar('saldo');
                    $keterangan = $this->request->getvar('keterangan');

                    $data = array(
                        'id_deposit' => $id_deposit,
                        'id_agen' => $id_user,
                        'tanggal' => $tanggal,
                        'nominal_saldo' => $saldo,
                        'uraian' => $keterangan,
                        'status' => 1,
                    );

                    if ($id_deposit == 0) {
                        $insert = $this->deposit->insertDeposit($data);

                        if ($insert < 0) {
                            throw new Exception("Data deposit gagal disimpan");
                        }
                    } else {
                        $update = $this->deposit->updateDeposit($data);
                        if ($update != $id_deposit) {
                            throw new Exception("Data deposit gagal disimpan");
                        }
                    }

                    return json_encode(array('status' => "success", 'message' => 'Data deposit berhasil disimpan'));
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
            $kd_menu_details = 'D01'; //CUSTOM CODE FROM DATABASE
            $access = $this->menu->selectaccess(session()->get('id_level'), $kd_menu_details);
            if (!empty($access)) {
                try {
                    $id_deposit = $this->request->getvar('id_deposit');

                    $data = array(
                        'id_deposit' => $id_deposit,
                        'active' => 2,
                    );

                    $delete_deposit = $this->deposit->deleteDeposit($data);

                    if ($delete_deposit != $id_deposit) {
                        throw new Exception("Data deposit gagal dihapus");
                    }
                    return json_encode(array('status' => "success", 'message' => 'Data deposit berhasil dihapus'));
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

    public function axSendDepositById()
    {
        if (session('id_user')) {
            $kd_menu_details = 'D01'; //CUSTOM CODE FROM DATABASE
            $access = $this->menu->selectaccess(session()->get('id_level'), $kd_menu_details);
            if (!empty($access)) {
                try {
                    $id_deposit = $this->request->getvar('id_deposit');

                    $data = array(
                        'id_deposit' => $id_deposit,
                        'status' => 2,
                    );

                    $delete_deposit = $this->deposit->UpdateDepositById($data);

                    if ($delete_deposit != $id_deposit) {
                        throw new Exception("Data deposit gagal dihapus");
                    }
                    return json_encode(array('status' => "success", 'message' => 'Data deposit berhasil dihapus'));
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
