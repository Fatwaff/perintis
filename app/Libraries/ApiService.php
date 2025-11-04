<?php

namespace App\Libraries;

use Dotenv\Dotenv;
use Config\Services;

class ApiService
{
  protected $apiBaseUrl;
  protected $username;
  protected $password;

  public function __construct()
  {
    // Load .env file
    // $dotenv = Dotenv::createImmutable(ROOTPATH);
    // $dotenv->load();

    // Set nilai dari variabel-variabel dari .env
    $this->apiBaseUrl = $_ENV['API_FORCA_BASE_URL'];
    $this->username = $_ENV['API_FORCA_USERNAME'];
    $this->password = $_ENV['API_FORCA_PASSWORD'];
  }

  // Fungsi untuk melakukan login dan mendapatkan token
  public function login()
  {

    // Buat request untuk login
    $client = Services::curlrequest();

    $response = $client->request('POST', $this->apiBaseUrl . '/authentication/v1/login', [
      'form_params' => [
        'username' => $this->username,
        'password' => $this->password
      ]
    ]);

    // Ambil responsenya
    $data = json_decode($response->getBody(), true);

    if ($data['codestatus'] === "E") {
      return null;
    }

    return $data['resultdata']['token'];
  }

  public function infoToken()
  {
    $client = Services::curlrequest();

    $response = $client->request('POST', $this->apiBaseUrl . '/authentication/v1/infoToken', [
      'headers' => [
        'Content-Type' => 'application/x-www-form-urlencoded',
        'Accept' => 'application/json',
        'Forca-Token' => session()->get('token')
      ]
    ]);

    $data = json_decode($response->getBody(), true);

    if ($data['codestatus'] === "E") {
      return null;
    }

    return $data['resultdata'];
  }

  public function checkToken()
  {

    $infoToken = $this->infoToken();

    if ($infoToken == null) {
      return false;
    }

    $expired = strtotime($infoToken['expired']);
    $dateNow = strtotime(date('Y-m-d H:i:s'));

    if ($expired <= $dateNow) {
      $client = Services::curlrequest();

      $response = $client->request('POST', $this->apiBaseUrl . '/authentication/v1/refreshToken', [
        'headers' => [
          'Content-Type' => 'application/x-www-form-urlencoded',
          'Accept' => 'application/json',
          'Forca-Token' => session()->get('token')
        ]
      ]);

      $data = json_decode($response->getBody(), true);

      if ($data['codestatus'] === "E") return false;

      $session = session();
      $session->set('token', $data['resultdata']['token']);
    }

    return true;
  }

  public function getBpartner($data)
  {

    $client = Services::curlrequest();

    $response = $client->request('POST', $this->apiBaseUrl . '/master/v1/getBPartner', [
      'form_params' => $data,
      'headers' => [
        'Content-Type' => 'application/x-www-form-urlencoded',
        'Accept' => 'application/json',
        'Forca-Token' => session()->get('token')
      ]
    ]);

    $data = json_decode($response->getBody(), true);

    return $data;
  }
}
