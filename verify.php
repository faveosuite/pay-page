<?php
require_once('tweet-php-master/TweetPHP.php');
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
		<link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700,800%7CShadows+Into+Light" rel="stylesheet" type="text/css">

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
    
        <header id="header" data-plugin-options='{"stickyEnabled": true, "stickyEnableOnBoxed": true, "stickyEnableOnMobile": true, "stickyStartAt": 57, "stickySetTop": "-57px", "stickyChangeLogo": true}'>
				<div class="header-body">
					<div class="header-container container">
						<div class="header-row">
							<div class="header-column">
								<div class="header-logo">
									<a href="index.html">
										<img alt="Porto" width="111" height="54" data-sticky-width="82" data-sticky-height="40" data-sticky-top="33" src="img/faveo1.png">
									</a>
								</div>
							</div>
							<div class="header-column">
								<div class="header-row">
									<div class="header-search hidden-xs">
										
									</div>
									
								</div>
								<div class="header-row">
									<div class="header-nav">
										<button class="btn header-btn-collapse-nav" data-toggle="collapse" data-target=".header-nav-main">
											<i class="fa fa-bars"></i>
										</button>
										<div class="header-nav-main header-nav-main-effect-1 header-nav-main-sub-effect-1 collapse">
											<nav>
												<ul class="nav nav-pills" id="mainNav">
                                                
													<li>
														<a href="https://billing.faveohelpdesk.com/home">
															Pricing
														</a>
														</li>
															
															
															<li>
														<a href="https://billing.faveohelpdesk.com/contact-us">
															Contact Us
														</a>
														</li>
													
													<li >
													<a  href="https://billing.faveohelpdesk.com/auth/login">
															Login
														</a>
													
													
													</li>
												</ul>			</div>
															</li>
														</ul>
													</li>
												</ul>
											</nav>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</header>
			  <div role="main" class="main shop" style="margin-top: -11px;">
			  <section class="page-header">
                <div class="container">
                    <div class="row">
                        <div class="col-md-12">
                            <ul class="breadcrumb">
                                <li><a href="#">Home</a>
                                </li>
                                <li class="active">Payment</li>
                            </ul>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <h1 style="color:black;">Online Payment</h1>
                        </div>
                    </div>
                </div>
            </section>
    

<?php
require('config.php');

session_start();

require('razorpay-php/Razorpay.php');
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
                            	    mail($_SESSION['email_data']['email_to'], $_SESSION['email_data']['email_subject'], $_SESSION['email_data']['message'], $headers);  
                            	    mail($_SESSION['email_data']['email_support'], $_SESSION['email_data']['email_subject'], $_SESSION['email_data']['message'], $headers);  ?>}
                            	    <div class="container">
                            	<?php
                            	echo "<h3> Thank you for your order. Your card has been charged and your transaction is successful. We will be processing your order soon.</h3>
                            		 <h4>Payment ID: {$_POST['razorpay_payment_id']}</h4>";
                            		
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
                                
									
                            <p> <a href="http://www.faveohelpdesk.com/pay"> Go Back</a></p>
                             </div>
                            
                          			<footer id="footer">
				<div class="container">
					<div class="row">
						
						<div class="col-md-3">
							<div class="newsletter">
								<h4>Newsletter</h4>
								<p>Keep up on our always evolving product features and technology. Enter your e-mail and subscribe to our newsletter.</p>
			
								<div class="alert alert-success hidden" id="newsletterSuccess">
									<strong>Success!</strong> You've been added to our email list.
								</div>
			
								<div class="alert alert-danger hidden" id="newsletterError"></div>
			
								<form id="newsletterForm" action="php/newsletter-subscribe.php" method="POST">
									<div class="input-group">
										<input class="form-control" placeholder="Email Address" name="newsletterEmail" id="newsletterEmail" type="text">
										<span class="input-group-btn">
											<button class="btn btn-default" type="submit">Go!</button>
										</span>
									</div>
								</form>
							</div>
						</div>
						<div class="col-md-3">
							<h4>Latest Tweets</h4>
							
							<div id="tweet" class="twitter">
							    <i class="fa fa-twitter"></i>
							    <?php
							  	    $TweetPHP = new TweetPHP(array(
                        'consumer_key'        => '1BcWlYMQsiQqgBB4ZEw6eLvcy',
                         'consumer_secret'     => 's9vG72rqVn01Z4243aJTFNfcyuRX0MczOBbuc6l39krrAuLWRr',
                        'access_token'        => '997384398-WteL6dkEXZsmAcaNXJjzfC7pHT3KBffWzqQjInJl',
                        'access_token_secret' => 'rCIlZmWKt4R4pbVuiUpYNAKP9hqgmT9Rj0Lw07cPzDpn3',
                         'api_params'          => array('screen_name' => 'faveohelpdesk')
                            ));
                            echo $TweetPHP->get_tweet_list();
                           ?>
                            
                           
								
							</div>
								
						</div>
						<div class="col-md-4">
							<div class="contact-details">
								<h4>Contact Us</h4>
								<ul class="contact">
									<li><p><i class="fa fa-map-marker"></i> <strong>Address:</strong> No:68, 1st floor,
                                        10th Main, 4th Cross, Indiranagar, 2nd Stage,
                                        Diagonally Opp to Central bank of India,
                                        Bangalore – 560 038
                                        Karnataka – India</p></li>
									<li><p><i class="fa fa-phone"></i> <strong>Phone:</strong> +91 80 3075 2618</p></li>
									<li><p><i class="fa fa-envelope"></i> <strong>Email:</strong> <a href="mailto:support@ladybirdweb.com">support@ladybirdweb.com</a></p></li>
								</ul>
							</div>
						</div>
						<div class="col-md-2">
							<h4>Follow Us</h4>
							<ul class="social-icons">
									<li class="social-icons-facebook"><a href="https://www.facebook.com/faveohelpdesk" target="_blank" title="Facebook"><i class="fa fa-facebook"></i></a></li>
								<li class="social-icons-twitter"><a href="https://twitter.com/faveohelpdesk" target="_blank" title="Twitter"><i class="fa fa-twitter"></i></a></li>
								<li class="social-icons-linkedin"><a href="https://www.linkedin.com/groups/8429668" target="_blank" title="Linkedin"><i class="fa fa-linkedin"></i></a></li>
							</ul>
						</div>
						 <div class="col-md-2">
                        <a href="https://secure.comodo.com/ttb_searcher/trustlogo?v_querytype=W&v_shortname=CL1&v_search=https://www.faveohelpdesk.com/&x=6&y=5"><img class="img-responsive" alt="SiteLock" title="SiteLock" src="https://www.faveohelpdesk.com/wp-content/uploads/2017/07/comodo_secure_seal_113x59_transp.png" /></a>
                        <br/>
                        <a href="https://monitor203.sucuri.net/m/verify/?r=ce48118f19b0feaecb9d46ac593fd041b2a8e31e15"><img class="img-responsive" alt="SiteLock" title="SiteLock" src="https://www.faveohelpdesk.com/wp-content/uploads/2017/07/index.gif" /></a>
                        </div>
					</div>
				</div>
				<div class="footer-copyright">
					<div class="container">
						<div class="row">
							
							<div class="col-md-7">
								<p>Copyright © 2018. Ladybird Web Solution Pvt Ltd. All Rights Reserved. Powered by <a href="https://www.ladybirdweb.com" target="_blank"><img src="img/Ladybird1.png" alt="Ladybird" /></a></p>
							</div>
							
						</div>
					</div>
				</div>
			</footer>
			</div>
							