<?php
session_start();
require('stripe/config.php');
require('helpers.php');

// check if recaptcha is valid or not. If not redirect to home
// if(!isset($_POST['g-recaptcha-response']) || !isReCaptchaValid($_POST['g-recaptcha-response'])){
//   redirectToHome();
// }

$displayCurrency= $_POST['currency'];
$merchant_orderid= generateRandomString();

$checkout = 'stripemanual';

if (isset($_GET['checkout']) and in_array($_GET['checkout'], [ 'stripemanual'], true))
{
    $checkout = $_GET['checkout'];
}

$data = [
    "key"               => $publishKey,
    "name"              => 'Faveo & Ladybird Pay',
    "currency"          => $_POST['currency'],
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
        // "Exchange Rate"   =>  $exchangeRate,
        "merchant_order_id" => $merchant_orderid,
        ],
    "theme"             => [
        "color"             => "#F37254"
        ],
    // "order_id"          => $razorpayOrderId,
];

// Display extra percentage charged to the amount

if ($displayCurrency !== 'INR')
{
   $data['display_currency']  = 'USD';
   $data['display_amount']    = (originalTOCentAmount($_POST['amount']) + calculateProcessingCharge($_POST['amount'], $processingChargeUSD));

}
else
{
//  echo ($_POST['amount']/100)*3;die;   
   $data['display_currency']  = 'INR';
   $data['display_amount']    = (originalTOCentAmount($_POST['amount']) +  calculateProcessingCharge($_POST['amount'], $processingChargeINR));
}

$_SESSION['data'] = $data;

$json = json_encode($data);
// die($json);

// $_SESSION['billing_data'] = $data;
require("checkout/{$checkout}.php");
