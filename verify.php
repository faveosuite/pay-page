<?php
require_once('includes/tweet-php-master/TweetPHP.php');
require_once('helpers.php');
require_once('razorpay/config.php');
session_start();
// if this page is opened directly, it should redirect to home page
if(!$_POST['razorpay_payment_id']){
	 header("Location: ". $baseUrl);
 	 die();
}

?>
<html>

<head>

    <!-- Basic -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <title>Faveo | Online Payment</title>

    <meta name="keywords" content="Faveo Helpdesk Online Payment" />
    <meta name="description" content="Make payment to Ladybird Web Solution via this link">
    <meta name="author" content="Ladybird Web Solution Pvt Ltd">

    <!-- Favicon -->
    <link rel="shortcut icon" href="img/favicon.png" type="image/x-icon" />
    <link rel="apple-touch-icon" href="img/favivon.png">

    <!-- Mobile Metas -->
    <meta name="viewport" content="width=device-width, minimum-scale=1.0, maximum-scale=1.0, user-scalable=no">

    <!-- Web Fonts  -->
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700,800%7CShadows+Into+Light"
        rel="stylesheet" type="text/css">

    <!-- Vendor CSS -->
    <link rel="stylesheet" href="vendor/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="vendor/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="vendor/simple-line-icons/css/simple-line-icons.min.css">
    <link rel="stylesheet" href="vendor/owl.carousel/assets/owl.carousel.min.css">
    <link rel="stylesheet" href="vendor/owl.carousel/assets/owl.theme.default.min.css">
    <link rel="stylesheet" href="vendor/magnific-popup/magnific-popup.min.css">

    <!-- Theme CSS -->
    <link rel="stylesheet" href="css/theme.css">
    <link rel="stylesheet" href="css/theme-elements.css">
    <link rel="stylesheet" href="css/theme-blog.css">
    <link rel="stylesheet" href="css/theme-shop.css">
    <link rel="stylesheet" href="css/theme-animate.css">
    <link rel="stylesheet" href="css/demo-construction.css">

    <!-- Skin CSS -->
    <link rel="stylesheet" href="css/skin-construction.css">
    <link rel="stylesheet" href="css/skins/default.css">


    <!-- Theme Custom CSS -->
    <link rel="stylesheet" href="css/custom.css">

    <!-- Head Libs -->
    <script src="vendor/modernizr/modernizr.min.js"></script>

    <script src="https://www.google.com/recaptcha/api.js" async defer></script>

    <style>
    .btn-pmry {
        color: #ffffff;
        text-shadow: 0 -1px 0 rgba(0, 0, 0, 0.25);
        background-color: #0088cc;
        border-color: #0088cc #0088cc #006699;
        margin-bottom: 25px !important
    }
    </style>
</head>

<?php include_once('layouts/header.php'); ?>
<div role="main" class="main shop" style="margin-top: -11px;">
<?php 
include_once('layouts/page_header.php'); 
require('razorpay/config.php');
require('razorpay/razorpay-php/Razorpay.php');
use Razorpay\Api\Api;
use Razorpay\Api\Errors\SignatureVerificationError;

$success = true;

$error = "Payment Failed";

if (empty($_POST['razorpay_payment_id']) === false)
{
    $api = new Api($keyId, $keySecret);

    try
    {
        // Please note that the razorpay order ID must
        // come from a trusted source (session here, but
        // could be database or something else)
        $attributes = array(
            'razorpay_order_id' => $_SESSION['razorpay_order_id'],
            'razorpay_payment_id' => $_POST['razorpay_payment_id'],
            'razorpay_signature' => $_POST['razorpay_signature']
        );

        $api->utility->verifyPaymentSignature($attributes);
    }
    catch(SignatureVerificationError $e)
    {
        $success = false;
        $error = 'Razorpay Error : ' . $e->getMessage();
    }
}

		$headers = "MIME-Version: 1.0" . "\r\n";
		$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
		// More headers
		$headers .= "From: Faveo Helpdesk <".$_SESSION['email_data']['email_from'] . ">\r\n";
		if($success === true)
		{
            $_SESSION['email_data']['message'] .= "<b>Transaction Status:</b> Success<br/>";
            
            try {
                mail($_SESSION['email_data']['email_to'], $_SESSION['email_data']['email_subject'], $_SESSION['email_data']['message'], $headers);
                mail($_SESSION['email_data']['email_support'], $_SESSION['email_data']['email_subject'], $_SESSION['email_data']['message'], $headers);  
            }catch(Exception $e){
                // echo $e->getMessage();
            }

            ?>
	<div class="container">
	<?php
		echo ucwords("<h4> Thank you for your order. Your card has been charged and your transaction is successful. We will be processing your order soon.</h4>");
		echo "<h4><strong>Payment ID:</strong> {$_POST['razorpay_payment_id']}</h4>";

		}

		else if($success === false)
		{
			$_SESSION['email_data']['message'] .= "<b>Transaction Status:</b> Aborted<br/>";
			mail($_SESSION['email_data']['email_to'], $_SESSION['email_data']['email_subject'], $_SESSION['email_data']['message'], $headers);
			echo "<h3> Your transaction has been Aborted</h3>";

		}

		else
		{
			echo "<h3>Security Error. Illegal access detected";

		}
	?>
        <p> <a href=<?php echo $baseUrl; ?>> Go Back</a></p>
    </div>

    <?php include_once('layouts/footer.php'); ?>
</div>

<?php if(isset($_SESSION['data'])){ unsetSessionData(); } ?>