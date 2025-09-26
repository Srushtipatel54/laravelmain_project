<?php

use Illuminate\Support\Facades\Auth;

function currencyy() {
	
	$curl = curl_init();

curl_setopt_array($curl, array(
  CURLOPT_URL => "https://api.apilayer.com/currency_data/live?source=INR&currencies=USD",
  CURLOPT_HTTPHEADER => array(
    "Content-Type: text/plain",
    "apikey: AnZJWcA9ZxOUu8w2vTRvCLoxX1hea7ru"
  ),
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => "",
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 0,
  CURLOPT_FOLLOWLOCATION => true,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => "GET"
));

$response = curl_exec($curl);

curl_close($curl);
echo $response;

	 }

?>