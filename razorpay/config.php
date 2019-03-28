<?php

/**
 * Plugin Name: Razorpay payment plugin
 * Plugin URI: 
 * Description:  
 * File Description: 
 * Author: Ladybird Web Solution Pvt Ltd
 * Author URI: https://www.ladybirdweb.com
 * Version: 1.0
 * Copyright 2016 Ladybird Web Solution
 * @package  CCAvenue & Paypal payment plugin
 * License: Regular License
 * License URI: 
 */

/** Redirection URL */
$redirect_url = "https://www.faveohelpdesk.com/pay/response/";

/** Cancel URL */
$cancel_url = "https://www.faveohelpdesk.com/pay/response/";

/** Action URL from Chekout page */
$action_url = "https://www.faveohelpdesk.com/pay/submit";


/** Language */
$language = "en";

/* Razorpay Payment gateway Live API Key */

$keyId = 'rzp_live_BheQSJXMJNTCfm';

$keySecret = '5ErddOrKx5x2byOPl7XguVSO';

/* Razorpay Payment gateway Test API Key */

//$keyId = 'rzp_test_smpCLxN6RfoHuo';

//$keySecret = 'EsOfGLnR9Nk6FOxyhh3ITzFk';

//Display Currency
$displayCurrency = 'INR';
if ($displayCurrency !== 'INR')
{
    $data['display_currency']  = 'USD';
    $data['display_amount']    = $_POST['amount'];
    
}


//These should be commented out in production
// This is for error reporting
// Add it to config.php to report any errors
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>




