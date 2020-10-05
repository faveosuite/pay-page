<?php

require('razorpay/config.php');
require('razorpay/razorpay-php/Razorpay.php');
require('helpers.php');

session_start();

// check if recaptcha is valid or not. If not redirect to home
// if(!isset($_POST['g-recaptcha-response']) || !isReCaptchaValid($_POST['g-recaptcha-response'])){
//   redirectToHome();
// }

use Razorpay\Api\Api;

$api = new Api($keyId, $keySecret);

//
// We create an razorpay order using orders api
// Docs: https://docs.razorpay.com/docs/orders
//
 $displayCurrency= $_POST['currency'];
  $merchant_orderid= generateMerchantRandomString();
  function generateMerchantRandomString($length = 10) {

    $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $charactersLength = strlen($characters);
    $randomString = '';
    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[rand(0, $charactersLength - 1)];
    }
    return $randomString;
}
if ($displayCurrency == 'INR'){
   $exchangeRate= '';
$orderData = [
    'receipt'         => 3456,
    'amount'          => $_POST['amount']*100, // 2000 rupees in paise

    'currency'        => 'INR',
    'payment_capture' => 0 // auto capture

];
}
else
{
    $url = "http://apilayer.net/api/live?access_key=1af85deb04dd0c538c06c5c005ef73cf";
     $exchange = json_decode(file_get_contents($url));
       $exchangeRate = $exchange->quotes->USDINR;
     $displayAmount =$exchangeRate * $_POST['amount'] ;
     $orderData = [
    'receipt'         => 3456,
    'amount'          =>  round($displayAmount)*100, // 2000 rupees in paise

    'currency'        => 'INR',
    'payment_capture' => 0 // auto capture

];
}

$razorpayOrder = $api->order->create($orderData);
$razorpayOrderId = $razorpayOrder['id'];
$_SESSION['razorpay_order_id'] = $razorpayOrderId;
$displayAmount = $amount = $orderData['amount'];
$checkout = 'manual';

if (isset($_GET['checkout']) and in_array($_GET['checkout'], [ 'manual'], true))
{
    $checkout = $_GET['checkout'];
}
$data = [
    "key"               => $keyId,
    "name"              => 'Faveo & Ladybird Pay',
    "currency"          => 'INR',
    "gateway"           => $_POST['gateway'],
    "prefill"=> [
        "contact"=> $_POST['phone'],
        "email"=> $_POST['billing_email'],
    ],
    "description"       => $_POST['description'],
     "notes"             => [
    "Name"              => $_POST['billing_name'],
    "Company Name"      =>$_POST['billing_company'],
    "Address"           => $_POST['billing_address'],
    "Email"             => $_POST['billing_email'],
    "Country"           =>  $_POST['billing_country'],
    "State"             => $_POST['billing_state'],
    "City"              => $_POST['billing_city'],
    "Zip"               => $_POST['billing_zip'],
    "Currency"          => $displayCurrency,
    "Amount Paid"       => $_POST['amount'],
    "Exchange Rate"   =>  $exchangeRate,
    "merchant_order_id" => $merchant_orderid,
    ],
    "theme"             => [
    "color"             => "#F37254"
    ],
    "order_id"          => $razorpayOrderId,
];

// Display Currency For other countries

if ($displayCurrency !== 'INR')
{
    $data['display_currency']  = 'USD';
    $data['display_amount']    = $_POST['amount'];

}
$_SESSION['data'] = $data;

$json = json_encode($data);
// die($json);

require("checkout/{$checkout}.php");
