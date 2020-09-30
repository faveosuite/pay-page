<?php
require_once('includes/tweet-php-master/TweetPHP.php');
if (!isset($_POST['submit']))
{
 $order_id= generateRandomString();
	$amount=$_POST['amount'];
	$currency=$_POST['currency'];
	$billing_name=$_POST['billing_name'];
	$billing_address=$_POST['billing_address'];
	$billing_city=$_POST['billing_city'];
	$billing_state=$_POST['billing_state'];
	$billing_zip=$_POST['billing_zip'];
	$billing_country=$_POST['billing_country'];
	$billing_tel=$_POST['phone'];
	$billing_email=$_POST['billing_email'];
	$delivery_name=$_POST['billing_name'];
	$delivery_address=$_POST['billing_address'];
	$delivery_city=$_POST['billing_city'];
	$delivery_state=$_POST['billing_state'];
	$delivery_zip=$_POST['billing_zip'];
	$delivery_country=$_POST['billing_country'];
	$billing_company=$_POST['billing_company'];
	$delivery_tel=$_POST['phone'];
	$productinfo="Faveo Helpdesk";
	$message=$_POST['description'];
	$gateway="Razorpay";
	$service_provider1 = "payu_paisa";

	// send email

// $email_to = "support@ladybirdweb.com";
$email_to  ="support@ladybirdweb.com";
$email_support ="accounts@ladybirdweb.com";
$email_from = "do_not_reply@faveohelpdesk.com";
$email_subject = " Faveo New order";
$email_message  = "<b>Order ID:</b> ".$order_id."<br/>";
$email_message .= "<b>Amount:</b> ".$amount."<br/>";
$email_message .= "<b>Exchange Rate:</b> ".$exchangeRate."<br/>";
$email_message .= "<b>Currency:</b> ".$currency."<br/>";
$email_message .= "<b>Name:</b> ".$billing_name."<br/>";
$email_message .= "<b>Address:</b> ".$billing_address."<br/>";
$email_message .= "<b>City:</b> ".$billing_city."<br/>";
$email_message .= "<b>State:</b> ".$billing_state."<br/>";
$email_message .= "<b>Zip code:</b> ".$billing_zip."<br/>";
$email_message .= "<b>Country:</b> ".$billing_country."<br/>";
$email_message .= "<b>Email:</b> ".$billing_email."<br/>";
$email_message .= "<b>Telephone:</b> ".$billing_tel."<br/>";
$email_message .= "<b>Message:</b> ".$message."<br/>";
$email_message .= "<b>Gateway:</b> ".$gateway."<br/>";

$_SESSION['email_data'] = array(
        "email_to"              => $email_to,
        "email_support"         => $email_support,
        "email_from"            => $email_from,
        "email_subject"         => $email_subject,
        "message"               => $email_message
    );

    $name=$_POST['billing_name'];
    $address=$_POST['billing_address'];
    $amount=$_POST['amount'];
    $currency=$_POST['currency'];
    $message=$_POST['description'];
    $email=$_POST['billing_email'];
    $phone=$_POST['phone'];

}
?>

<head>

    <!-- Basic -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <title>Faveo | Online Payment</title>

    <meta name="keywords" content="Faveo Helpdesk Online Payment" />
    <meta name="description" content="Make payment to Ladybird Web Solution via this link">
    <meta name="author" content="okler.net">

    <!-- Favicon -->
    <link rel="shortcut icon" href="images/favicon.png" type="image/x-icon" />
    <link rel="apple-touch-icon" href="images/favivon.png">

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
    <?php include_once('layouts/page_header.php'); ?>

    <div class="featured-boxes">
        <div class="col-sm-8 col-md-8 col-lg-8 col-md-offset-2 ">

            <div class="featured-box featured-box-primary align-left mt-xlg">
                <div class="box-content">
                    <h4 class="heading-primary text-uppercase mb-md">Pay for Faveo products & services here</h4>
                    <h4 class="heading-primary mb-md">Razorpay
                        <img class="img-responsive pull-right" src="images/accepted_c22e0.png">
                    </h4>

                    <form>

                        <div class="row">
                            <div class="form-group">
                                <div class="col-md-12">
                                    <label>Cardholder Name</label> <a style="color:red;">*</a>
                                    <input type="text" name="name" value="<?php echo ucwords($name)?>"
                                        class="form-control input-lg" readonly>

                                </div>
                            </div>
                        </div>


                        <div class="row">
                            <div class="form-group">
                                <div class="col-md-6">
                                    <label>Phone</label> <a style="color:red;">*</a>
                                    <input type="text" id="billing_tel" name="billing_tel" value="<?php echo $phone?>"
                                        class="form-control input-lg" disabled>
                                </div>
                                <div class="col-md-6">
                                    <label>Email</label> <a style="color:red;">*</a>
                                    <input type="text" id="billing_email" name="billing_email"
                                        value="<?php echo $billing_email?>" class="form-control input-lg" disabled>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="form-group">
                                <div class="col-md-12">
                                    <label>Address</label>
                                    <textarea id="billing_address" name="billing_address" class="form-control" rows="3"
                                        data-plugin-textarea-autosize readonly><?php echo ucwords($address)?></textarea>

                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="form-group">
                                <div class="col-md-4">
                                    <label>City</label> <a style="color:red;">*</a>

                                    <input type="text" id="billing_city" name="billing_city"
                                        value="<?php echo ucwords($delivery_city)?>" class="form-control input-lg"
                                        disabled>
                                </div>
                                <div class="col-md-4">
                                    <label>State</label> <a style="color:red;">*</a>

                                    <input type="text" id="billing_state" name="billing_state"
                                        value="<?php echo $delivery_state?>" class="form-control input-lg" disabled>
                                </div>
                                <div class="col-md-4">
                                    <label>Zip</label> <a style="color:red;">*</a>

                                    <input type="text" id="billing_zip" name="billing_zip"
                                        value="<?php echo $delivery_zip?>" class="form-control input-lg" disabled>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="form-group">
                                <div class="col-md-6">
                                    <label>Company Name</label> <a style="color:red;">*</a>

                                    <input type="text" id="billing_company" name="billing_company"
                                        value="<?php echo $billing_company?>" class="form-control input-lg" disabled>
                                </div>
                                <div class="col-md-6">
                                    <label>Country</label> <a style="color:red;">*</a>
                                    <input type="text" id="billing_country" name="billing_country"
                                        value="<?php echo $delivery_country?>" class="form-control input-lg" disabled>

                                </div>
                            </div>
                        </div>



                        <div class="row">
                            <div class="form-group">
                                <div class="col-md-12">
                                    <label>Message</label>
                                    <textarea id="description" name="description" class="form-control" rows="3"
                                        data-plugin-textarea-autosize readonly><?php echo ucwords($message)?></textarea>

                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="form-group">
                                <div class="col-md-6">
                                    <label>Amount</label> <a style="color:red;">*</a>

                                    <input type="text" id="amount" name="amount" value="<?php echo $amount?>"
                                        class="form-control input-lg" readonly="">
                                </div>

                                <div class="col-md-6">
                                    <label>Currency</label> <a style="color:red;">*</a>

                                    <input type="text" id="currency" name="amount"
                                        value="<?php echo strtoupper($currency)?>" class="form-control input-lg"
                                        readonly="">
                                </div>
                            </div>
                        </div>

                        <!--  <input type="radio" name="checkout" value="automatic">Pay With RazorPay -->
                        <br><br>
                        <!-- <button id="rzp-button1" class="pull-right btn-pmry" >Pay with Razorpay</button> -->
                        <!-- <input type="submit" id="rzp-button1" class="pull-right btn-pmry" value="Submit"> -->
                        <div class="form-group">

                            <div class="col-md-12" id="not-razor">
                                <input type="submit" name="submit" value="Pay Now" id="rzp-button1"
                                    class="btn btn-primary pull-right mb-xl" data-loading-text="Loading...">

                                <span style="color:red;">*&nbsp Razorpay transactions will be initiated in INR and not
                                    in USD</span>


                            </div>


                    </form>






                </div>
            </div>
        </div>
    </div>
    <?php include_once('layouts/footer.php'); ?>
</div>

<!--<button id="rzp-button1">Pay with Razorpay</button> -->
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<form name='razorpayform' action="verify.php" method="POST">
    <input type="hidden" name="razorpay_payment_id" id="razorpay_payment_id">
    <input type="hidden" name="razorpay_signature" id="razorpay_signature">
</form>
<script>
// Checkout details as a json
var options = <?php echo $json?>;

/**
 * The entire list of Checkout fields is available at
 * https://docs.razorpay.com/docs/checkout-form#checkout-fields
 */
options.handler = function(response) {
    document.getElementById('razorpay_payment_id').value = response.razorpay_payment_id;
    document.getElementById('razorpay_signature').value = response.razorpay_signature;
    document.razorpayform.submit();
};

// Boolean whether to show image inside a white frame. (default: true)
options.theme.image_padding = false;

options.modal = {
    ondismiss: function() {
        console.log("This code runs when the popup is closed");
    },
    // Boolean indicating whether pressing escape key
    // should close the checkout form. (default: true)
    escape: true,
    // Boolean indicating whether clicking translucent blank
    // space outside checkout form should close the form. (default: false)
    backdropclose: false
};

var rzp = new Razorpay(options);

document.getElementById('rzp-button1').onclick = function(e) {
    rzp.open();
    e.preventDefault();
}
</script>