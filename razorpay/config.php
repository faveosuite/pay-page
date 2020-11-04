<?php

/*
 This is the configuration file in which will be used for storing environment variables
 */

/**
 * this can be changed if this code is getting executed on some another domain
 * @var string
 */
// $baseUrl = "https://www.faveohelpdesk.com/pay";

//  for local environment
// $baseUrl = "http://localhost/phpProjectsLadybird/pay-page/";
$baseUrl = "/pay-page/";

/**
 * Google recaptcha v2 site key for client side integration
 * NOTE: it has to be changed if domain changes
 * @var string
 */
//Local keys
//$captchaSiteKey = "6LfdhpoUAAAAALYrECJ6YqPC6WA7YTr2XvwtB8Gm";
//Live keys
$captchaSiteKey = "6LfTJwoTAAAAADngCph60XRLstypusIZgqp2g_LN";


/**
 * Google recaptcha v2 secret key for server side integration.
 * NOTE: it has to be changed if domain changes
 * @var string
 */
//Local keys
//$captchaSecretKey = "6LfdhpoUAAAAANt5sqAd-Kk1vlDtb0sdVtELXCAo";
//Live keys
$captchaSecretKey = "6LfTJwoTAAAAAHF0gIT6RU9hhGTgTc5N2zcTh95q";

/* Razorpay Payment gateway Live API Key */
// $keyId = 'rzp_live_BheQSJXMJNTCfm';
// $keySecret = '5ErddOrKx5x2byOPl7XguVSO';

/* Razorpay Payment gateway Test API Key */

$keyId = 'rzp_test_smpCLxN6RfoHuo';

$keySecret = 'EsOfGLnR9Nk6FOxyhh3ITzFk';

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
