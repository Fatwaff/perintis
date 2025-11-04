<?php

namespace App\Controllers;

use Exception;
use App\Models\MenuModel;
use App\Models\PaymentGatewayModel;
// use \Mpdf\Mpdf;

class Payment_gateway extends BaseController
{
    protected $payment_gateway;
    protected $menu;
    protected $uri;
    public function __construct()
    {
        $this->payment_gateway = new PaymentGatewayModel();
        $this->menu = new MenuModel();
        $this->uri = current_url(true);

        // helper('access_helper');
    }
    public function index()
    {

        if (session('id_user')) {

            $kd_menu_details = 'M03'; //CUSTOM CODE FROM DATABASE
            $access = $this->menu->selectaccess(session()->get('id_level'), $kd_menu_details);

            if (!empty($access)) {
                $data['id_user'] = session()->get('id_user');
                $data['nm_user'] = session()->get('nm_user');
                $data['id_level'] = session()->get('id_level');
                $data['feature'] = getAccessFeature(session()->get('id_level'), $kd_menu_details);
                return view('payment_gateway/index', $data);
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

    public function axDataPaymentGateway()
    {
        if (session('id_user')) {
            $kd_menu_details = 'M03'; //CUSTOM CODE FROM DATABASE
            $access = $this->menu->selectaccess(session()->get('id_level'), $kd_menu_details);
            if (!empty($access)) {
                $draw = $this->request->getVar('draw');
                $start = $this->request->getVar('start');
                $length = $this->request->getVar('length');
                $search = $this->request->getVar('search')['value'];

                // $active = $this->request->getVar('active');

                $data = $this->payment_gateway->getAllPaymentGateway($length, $start, $search);
                $count = $this->payment_gateway->getCountAllPaymentGateway($length, $start, $search);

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


    public function axDataPaymentGatewayById()
    {

        if (session('id_user')) {
            $kd_menu_details = 'M03'; //CUSTOM CODE FROM DATABASE
            $access = $this->menu->selectaccess(session()->get('id_level'), $kd_menu_details);
            if (!empty($access)) {
                $id_payment_gateway = $this->request->getvar('id_payment_gateway');

                $data = $this->payment_gateway->getPaymentGatewayById($id_payment_gateway);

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
            $kd_menu_details = 'M03'; //CUSTOM CODE FROM DATABASE
            $access = $this->menu->selectaccess(session()->get('id_level'), $kd_menu_details);
            if (!empty($access)) {
                try {

                    $id_payment_gateway = $this->request->getvar('id_payment_gateway');
                    $id_user = session('id_user');
                    $nm_payment_gateway = $this->request->getvar('nm_payment_gateway');
                    $active = $this->request->getvar('active');

                    if ($id_payment_gateway == 0) {
                        $data = array(
                            'id_payment_gateway' => $id_payment_gateway,
                            'nm_payment_gateway' => $nm_payment_gateway,
                            'cuser' => $id_user,
                            'active' => $active,
                        );
                    } else {
                        $data = array(
                            'id_payment_gateway' => $id_payment_gateway,
                            'nm_payment_gateway' => $nm_payment_gateway,
                            'udate' => $id_user,
                            'active' => $active,
                        );
                    }

                    if ($id_payment_gateway == 0) {
                        $insert = $this->payment_gateway->insertPaymentGateway($data);

                        if ($insert < 0) {
                            throw new Exception("Data Payment Gateway gagal disimpan");
                        }
                    } else {
                        $update = $this->payment_gateway->updatePaymentGateway($data);
                        if ($update != $id_payment_gateway) {
                            throw new Exception("Data Payment Gateway gagal disimpan");
                        }
                    }

                    return json_encode(array('status' => "success", 'message' => 'Data Payment Gateway berhasil disimpan'));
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
            $kd_menu_details = 'M03'; //CUSTOM CODE FROM DATABASE
            $access = $this->menu->selectaccess(session()->get('id_level'), $kd_menu_details);
            if (!empty($access)) {
                try {
                    $id_payment_gateway = $this->request->getvar('id_payment_gateway');

                    $data = array(
                        'id_payment_gateway' => $id_payment_gateway,
                        'active' => 2,
                    );

                    $delete_PaymentGateway = $this->payment_gateway->deletePaymentGateway($data);

                    if ($delete_PaymentGateway != $id_payment_gateway) {
                        throw new Exception("Data Payment Gateway gagal dihapus");
                    }
                    return json_encode(array('status' => "success", 'message' => 'Data Payment Gateway berhasil dihapus'));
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
