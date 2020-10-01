<?php
require('stripe/config.php');
require('helpers.php');
session_start();

if(isset($_POST['stripeToken']))
{
  $token  = $_POST['stripeToken'];
  $email  = $_POST['stripeEmail'];
  $name   = $_SESSION['data']['notes']['Name'];
  $address = $_SESSION['data']['notes']['Address'];
  $zip_code = $_SESSION['data']['notes']['Zip'];
  $city = $_SESSION['data']['notes']['City'];
  $state = $_SESSION['data']['notes']['State'];
  $country = country_to_code($_SESSION['data']['notes']['Country']);
  $amount = $_SESSION['data']['display_amount'];
  $currency = $_SESSION['data']['notes']['Currency'];
  $description = $_SESSION['data']['description'];

  try {
      $customer = \Stripe\Customer::create([
        'email' => $email,
        'source'  => $token,
        'name' => $name,
      'address' => [
        'line1' => $address,
        'postal_code' => $zip_code,
        'city' => $city,
        'state' => $state,
        'country' => $country,
      ],
    ]);

    $charge = \Stripe\Charge::create([
        'customer' => $customer->id,
        'amount'   => $amount,
        'currency' => $currency,
        'description' => $description,
    ]);
  }catch(Exception $e){
    $_SESSION['error'] = $e->getMessage();
    redirectToHome();
  }

  if($charge && $charge->status == 'succeeded')
  {
    $_SESSION['success'] = true;
    $_SESSION['payment_id'] = $charge->id;
    header("Location: stripeverify.php");
  }
}

?>