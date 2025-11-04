<?php

/**
 * Inserting log into table.
 */
function apiRequest($url, $method, $body, $token)
{

  $header = [
    "Content-Type: application/json",
    "x-api-key: " . getenv('CLIENT_API_KEY_LOKET')
  ];
  if (!str_contains($url, 'login')) {
    $header[] = "Authorization: Bearer " . $token;
  }

  $curl = curl_init();

  curl_setopt_array($curl, [
    // CURLOPT_PORT => "8080",
    CURLOPT_URL => $url,
    CURLOPT_RETURNTRANSFER => true,
    // CURLOPT_HEADER => true,
    CURLOPT_ENCODING => "",
    CURLOPT_MAXREDIRS => 10,
    CURLOPT_TIMEOUT => 30,
    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    CURLOPT_CUSTOMREQUEST => $method,
    CURLOPT_POSTFIELDS => $body,
    CURLOPT_HTTPHEADER => $header,
  ]);

  $response = curl_exec($curl);
  $err = curl_error($curl);
  $code = curl_getinfo($curl, CURLINFO_HTTP_CODE);

  curl_close($curl);

  if ($err) {
    echo "cURL Error #:" . $err;
  } else if ($code == 401) {
    refreshToken($url, $method, $body, $token);
  } else if (in_array($code, [400, 404, 410, 500])) {
    return $code;
  } else {
    return json_decode($response, true);
  }
}


function refreshToken($url, $method, $body, $token)
{

  $header = [
    "Content-Type: application/json",
    // "Authorization: Bearer " . $token
  ];

  $curl = curl_init();

  curl_setopt_array($curl, [
    // CURLOPT_PORT => "8080",
    CURLOPT_URL => getenv('apiBaseUrl') . "auth/token/refresh",
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_ENCODING => "",
    CURLOPT_MAXREDIRS => 10,
    CURLOPT_TIMEOUT => 30,
    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    CURLOPT_CUSTOMREQUEST => "POST",
    CURLOPT_POSTFIELDS => "{\n \"old_token\":\"" . $token . "\"\n}",
    CURLOPT_HTTPHEADER => $header,
  ]);

  $response = curl_exec($curl);
  $err = curl_error($curl);

  curl_close($curl);

  if ($err) {
    echo "cURL Error #:" . $err;
  } else {
    $res = json_decode($response, true);
    $token_new = $res['data']['token'];
    session()->set('token', $token_new);
    apiRequest($url, $method, $body, $token_new);
  }
}
