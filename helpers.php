<?php

/**
 * Contains helper methods which can be reused
 */

/**
 * Checks if recaptcha response is valid or not
 * @param  string  $recaptchaResponse
 * @return boolean
 */
function isReCaptchaValid(string $recaptchaResponse) : bool
{
  include 'razorpay/config.php';

  if(isset($recaptchaResponse) && !empty($recaptchaResponse)){
    $verifyResponse = file_get_contents('https://www.google.com/recaptcha/api/siteverify?secret='.$captchaSecretKey.'&response='.$recaptchaResponse,
       false,
       stream_context_create(['ssl'=>['verify_peer' => false, 'verify_peer_name' => false]])
    );

    $responseData = json_decode($verifyResponse);

    if($responseData->success){
      return true;
    }
    return false;
  }
}

/**
 * Redirects to home page
 * @return null
 */
function redirectToHome()
{
  include 'razorpay/config.php';

  header("Location: ". $baseUrl);
  die();
}

?>
