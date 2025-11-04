<?php

namespace App\Controllers;


class Home extends BaseController
{
    private $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
        helper(['curl']);
    }
    public function error()
    {
        return view('404_page');
    }

    public function index()
    {

        if (session('id_user')) {
            return redirect()->back();
        }
        return view('login');
    }

    public function relogin()
    {
        if (!empty($this->request->getVar('url'))) {
            $url = $this->request->getVar('url');

            $data['url'] = $url;
            $data['alert'] = "Silahkan login kembali";
            // var_dump($data);die();
            return view('login', $data);

            //jika seasson login belum sudah ada maka tampilkan home
            if (session('id_user')) {
                //jika seasson ada direct ke home
                return redirect()->to('dashboard');
            }
        } else {
            $data['alert'] = "Silahkan login kembali";
            return view('login', $data);
            //jika seasson login belum sudah ada maka tampilkan home
            if (session('id_user')) {
                //jika seasson ada direct ke home
                return redirect()->to('dashboard');
            }
        }
    }

    public function proses()
    {
        // $api = new ApiService;

        // $token = $api->login();

        // if ($token == null) {
        //     return redirect()->back()->with('error', 'Token tidak ditemukan');
        // }

        $username = $this->request->getPost('username');
        $password = $this->request->getVar('password');

        $query = $this->db->table('sso.ref_user a')
            ->select('a.id_user, a.nm_user, a.username,a.id_bu,d.nm_bu, a.active, a.cdate, a.cuser, a.developer,a.password, c.id_level, c.nm_level')
            ->join('sso.ref_bu d', ' a.id_bu = d.id_bu', 'left')
            ->join('sso.ref_user_aplikasi c', ' a.id_user = c.id_user', 'left')
            ->where('a.username', $username)
            ->where('c.kd_aplikasi', 'loket_damri')
            ->where('a.active', 1)
            ->get()->getRowArray();

        if ($query) {
            if (md5($password) == $query['password']) {
                $sess = [
                    'nm_user' => $query['nm_user'],
                    'id_user' => $query['id_user'],
                    'username' => $query['username'],
                    'id_level' => $query['id_level'],
                    'nm_level' => $query['nm_level'],
                    'id_bu' => $query['id_bu'],
                    'active' => $query['active'],
                    // 'token' => $token
                ];

                // GET TOKEN API
                $url = getenv('apiBaseUrl') . "auth/login";
                $respone = apiRequest($url, "POST", json_encode(array('username' => $username, 'password' => $password)), null);
                $sess += ['token' => $respone['data']['token']];
                // GET TOKEN API

                session()->set($sess);
                if ($this->request->getPost('url_access') != '') {
                    return redirect()->to(base_url() . $this->request->getPost('url_access'));
                } else {
                    return redirect()->to(base_url() . 'dashboard');
                }
            } else {
                return redirect()->back()->with('error', 'Password Salah');
            }
        } else {
            return redirect()->back()->with('error', 'User Tidak Ditemukan');
        }
    }


    public function logout()
    {
        session()->destroy();
        return redirect()->to(base_url());
    }
}
