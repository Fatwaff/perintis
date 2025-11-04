<?php

namespace App\Controllers;

use App\Models\DashboardModel;
// use \Mpdf\Mpdf;

class Dashboard extends BaseController
{
    protected $DashboardModel;
    protected $uri;
    public function __construct()
    {
        $this->DashboardModel = new DashboardModel();
        $this->uri = current_url(true);
    }
    public function index()
    {
        if (session('id_user')) {

            return view('dashboard');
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
