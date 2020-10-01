<?php
require('stripe-php-master/init.php');

/*
 This is the configuration file in which will be used for storing environment variables
 */

/**
 * this can be changed if this code is getting executed on some another domain
 * @var string
 */
// $baseUrl = "https://www.faveohelpdesk.com/pay";

//  for local environment
$baseUrl = '/pay-page/';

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

/* Stripe Payment gateway Live API Key */
// $keyId = 'rzp_live_BheQSJXMJNTCfm';
// $keySecret = '5ErddOrKx5x2byOPl7XguVSO';

/* stripe Payment gateway Test API Key */

$publishKey = 'pk_test_51HUn21GBMHcJiOvUYOpZfch5L3FNdI0lsw6qpiGIVqDHnsMx1npQHbJk8jJifRzp1Gic7CCS6B7yBcKRWgTsreqt00CcYyaWSa';

$secretKey = 'sk_test_51HUn21GBMHcJiOvUqEZcQshZH1a8ZMKyV9AEuPAQotJoMMe2KyiVHUXZI4bMbRBJuJfZ7YvHpyQKZDVf6ELwDV3V0014C4oTF7';

\Stripe\Stripe::setApiKey($secretKey);

/**
 * Processing charge settings for stripe
 */
$processingChargeUSD = 5; // processing charge when payment will be done in USD
$processingChargeINR = 1; // processing charge when payment will be done in INR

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
