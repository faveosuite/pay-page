<?php
require_once('includes/tweet-php-master/TweetPHP.php');
?>
<!DOCTYPE html>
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
		<link rel="shortcut icon" href="images/favicon.png" type="image/x-icon" />
		<link rel="apple-touch-icon" href="images/favivon.png">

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
	<body>

		<div class="body">
			<header id="header" data-plugin-options='{"stickyEnabled": true, "stickyEnableOnBoxed": true, "stickyEnableOnMobile": true, "stickyStartAt": 57, "stickySetTop": "-57px", "stickyChangeLogo": true}'>
				<div class="header-body">
					<div class="header-container container">
						<div class="header-row">
							<div class="header-column">
								<div class="header-logo">
									<a href="">
										<img alt="Porto" width="111" height="54" data-sticky-width="82" data-sticky-height="40" data-sticky-top="33" src="images/faveo1.png">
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
														<a href="https://www.billing.faveohelpdesk.com/home">
															Pricing
														</a>
														</li>
															
															
															<li>
														<a href="https://www.billing.faveohelpdesk.com/contact-us">
															Contact Us
														</a>
														</li>
													
													<li >
														<a  href="https://www.billing.faveohelpdesk.com/auth/login">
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

				<div class="container">
                       
                            <div class="row">
                            	<div class="featured-boxes">
                                 <div class="col-sm-8 col-md-8 col-lg-8 col-md-offset-2">
                                
                                    <div class="featured-box featured-box-primary align-left mt-xlg">
                                        <div class="box-content">
												<h4 class="heading-primary text-uppercase mb-md">Pay for Faveo products & services here
												 <img class="img-responsive pull-right" src="images/accepted_c22e0.png"></h4>
											   
												<form action="" id="frmSignIn" method="POST">
													<div class="row">
														<div class="form-group">
															<div class="col-md-12">
																<label>Name</label> <a style="color:red;">*</a>

																<input type="text" id="billing_name" name="billing_name" value="" class="form-control input-lg" required>
															</div>
														</div>
													</div>
													<div class="row">
														<div class="form-group">
															<div class="col-md-6">
																<label>Phone</label> <a style="color:red;">*</a>
																<input type="text" id="billing_tel" name="billing_tel" value="" class="form-control input-lg" required>
															</div>
																<div class="col-md-6">
																<label>Email</label> <a style="color:red;">*</a>
																<input type="text" id="billing_email" name="billing_email" value="" class="form-control input-lg" required>
															</div>
														</div>
													</div>
													
                                                    <div class="row">
														<div class="form-group">
															<div class="col-md-12">
																<label>Address</label> <a style="color:red;">*</a>
																<textarea id="billing_address" name="billing_address" class="form-control" rows="3"  data-plugin-textarea-autosize required></textarea>

															</div>
														</div>
													</div>


												

                                                    <div class="row">
														<div class="form-group">
															<div class="col-md-4">
																<label>City</label> <a style="color:red;">*</a>

																<input type="text" id="billing_city" name="billing_city" value="" class="form-control input-lg" required>
															</div>
																<div class="col-md-4">
																<label>State</label> <a style="color:red;">*</a>

																<input type="text" id="billing_state" name="billing_state" value="" class="form-control input-lg" required>
															</div>
															<div class="col-md-4">
																<label>Zip</label> <a style="color:red;">*</a>

																<input type="text" id="billing_zip" name="billing_zip" value="" class="form-control input-lg" required>
															</div>
														</div>
													</div>
                                                   
                                                    <div class="row">
														<div class="form-group">
															<div class="col-md-6">
																<label>Company Name</label> <a style="color:red;">*</a>

																<input type="text" id="billing_company" name="billing_company" value="" class="form-control input-lg" required>
															</div>
															<div class="col-md-6">
																<label>Country</label> <a style="color:red;">*</a>

															 <select class="form-control input-lg mb-md" id="billing_country" name="billing_country" >
	

<option value="Afganistan">Afghanistan</option>
<option value="Albania">Albania</option>
<option value="Algeria">Algeria</option>
<option value="American Samoa">American Samoa</option>
<option value="Andorra">Andorra</option>
<option value="Angola">Angola</option>
<option value="Anguilla">Anguilla</option>
<option value="Antigua &amp; Barbuda">Antigua &amp; Barbuda</option>
<option value="Argentina">Argentina</option>
<option value="Armenia">Armenia</option>
<option value="Aruba">Aruba</option>
<option value="Australia">Australia</option>
<option value="Austria">Austria</option>
<option value="Azerbaijan">Azerbaijan</option>
<option value="Bahamas">Bahamas</option>
<option value="Bahrain">Bahrain</option>
<option value="Bangladesh">Bangladesh</option>
<option value="Barbados">Barbados</option>
<option value="Belarus">Belarus</option>
<option value="Belgium">Belgium</option>
<option value="Belize">Belize</option>
<option value="Benin">Benin</option>
<option value="Bermuda">Bermuda</option>
<option value="Bhutan">Bhutan</option>
<option value="Bolivia">Bolivia</option>
<option value="Bonaire">Bonaire</option>
<option value="Bosnia &amp; Herzegovina">Bosnia &amp; Herzegovina</option>
<option value="Botswana">Botswana</option>
<option value="Brazil">Brazil</option>
<option value="British Indian Ocean Ter">British Indian Ocean Ter</option>
<option value="Brunei">Brunei</option>
<option value="Bulgaria">Bulgaria</option>
<option value="Burkina Faso">Burkina Faso</option>
<option value="Burundi">Burundi</option>
<option value="Cambodia">Cambodia</option>
<option value="Cameroon">Cameroon</option>
<option value="Canada">Canada</option>
<option value="Canary Islands">Canary Islands</option>
<option value="Cape Verde">Cape Verde</option>
<option value="Cayman Islands">Cayman Islands</option>
<option value="Central African Republic">Central African Republic</option>
<option value="Chad">Chad</option>
<option value="Channel Islands">Channel Islands</option>
<option value="Chile">Chile</option>
<option value="China">China</option>
<option value="Christmas Island">Christmas Island</option>
<option value="Cocos Island">Cocos Island</option>
<option value="Colombia">Colombia</option>
<option value="Comoros">Comoros</option>
<option value="Congo">Congo</option>
<option value="Cook Islands">Cook Islands</option>
<option value="Costa Rica">Costa Rica</option>
<option value="Cote DIvoire">Cote D'Ivoire</option>
<option value="Croatia">Croatia</option>
<option value="Cuba">Cuba</option>
<option value="Curaco">Curacao</option>
<option value="Cyprus">Cyprus</option>
<option value="Czech Republic">Czech Republic</option>
<option value="Denmark">Denmark</option>
<option value="Djibouti">Djibouti</option>
<option value="Dominica">Dominica</option>
<option value="Dominican Republic">Dominican Republic</option>
<option value="East Timor">East Timor</option>
<option value="Ecuador">Ecuador</option>
<option value="Egypt">Egypt</option>
<option value="El Salvador">El Salvador</option>
<option value="Equatorial Guinea">Equatorial Guinea</option>
<option value="Eritrea">Eritrea</option>
<option value="Estonia">Estonia</option>
<option value="Ethiopia">Ethiopia</option>
<option value="Falkland Islands">Falkland Islands</option>
<option value="Faroe Islands">Faroe Islands</option>
<option value="Fiji">Fiji</option>
<option value="Finland">Finland</option>
<option value="France">France</option>
<option value="French Guiana">French Guiana</option>
<option value="French Polynesia">French Polynesia</option>
<option value="French Southern Ter">French Southern Ter</option>
<option value="Gabon">Gabon</option>
<option value="Gambia">Gambia</option>
<option value="Georgia">Georgia</option>
<option value="Germany">Germany</option>
<option value="Ghana">Ghana</option>
<option value="Gibraltar">Gibraltar</option>
<option value="Great Britain">Great Britain</option>
<option value="Greece">Greece</option>
<option value="Greenland">Greenland</option>
<option value="Grenada">Grenada</option>
<option value="Guadeloupe">Guadeloupe</option>
<option value="Guam">Guam</option>
<option value="Guatemala">Guatemala</option>
<option value="Guinea">Guinea</option>
<option value="Guyana">Guyana</option>
<option value="Haiti">Haiti</option>
<option value="Hawaii">Hawaii</option>
<option value="Honduras">Honduras</option>
<option value="Hong Kong">Hong Kong</option>
<option value="Hungary">Hungary</option>
<option value="Iceland">Iceland</option>
<option value="India">India</option>
<option value="Indonesia">Indonesia</option>
<option value="Iran">Iran</option>
<option value="Iraq">Iraq</option>
<option value="Ireland">Ireland</option>
<option value="Isle of Man">Isle of Man</option>
<option value="Israel">Israel</option>
<option value="Italy">Italy</option>
<option value="Jamaica">Jamaica</option>
<option value="Japan">Japan</option>
<option value="Jordan">Jordan</option>
<option value="Kazakhstan">Kazakhstan</option>
<option value="Kenya">Kenya</option>
<option value="Kiribati">Kiribati</option>
<option value="Korea North">Korea North</option>
<option value="Korea Sout">Korea South</option>
<option value="Kuwait">Kuwait</option>
<option value="Kyrgyzstan">Kyrgyzstan</option>
<option value="Laos">Laos</option>
<option value="Latvia">Latvia</option>
<option value="Lebanon">Lebanon</option>
<option value="Lesotho">Lesotho</option>
<option value="Liberia">Liberia</option>
<option value="Libya">Libya</option>
<option value="Liechtenstein">Liechtenstein</option>
<option value="Lithuania">Lithuania</option>
<option value="Luxembourg">Luxembourg</option>
<option value="Macau">Macau</option>
<option value="Macedonia">Macedonia</option>
<option value="Madagascar">Madagascar</option>
<option value="Malaysia">Malaysia</option>
<option value="Malawi">Malawi</option>
<option value="Maldives">Maldives</option>
<option value="Mali">Mali</option>
<option value="Malta">Malta</option>
<option value="Marshall Islands">Marshall Islands</option>
<option value="Martinique">Martinique</option>
<option value="Mauritania">Mauritania</option>
<option value="Mauritius">Mauritius</option>
<option value="Mayotte">Mayotte</option>
<option value="Mexico">Mexico</option>
<option value="Midway Islands">Midway Islands</option>
<option value="Moldova">Moldova</option>
<option value="Monaco">Monaco</option>
<option value="Mongolia">Mongolia</option>
<option value="Montserrat">Montserrat</option>
<option value="Morocco">Morocco</option>
<option value="Mozambique">Mozambique</option>
<option value="Myanmar">Myanmar</option>
<option value="Nambia">Nambia</option>
<option value="Nauru">Nauru</option>
<option value="Nepal">Nepal</option>
<option value="Netherland Antilles">Netherland Antilles</option>
<option value="Netherlands">Netherlands (Holland, Europe)</option>
<option value="Nevis">Nevis</option>
<option value="New Caledonia">New Caledonia</option>
<option value="New Zealand">New Zealand</option>
<option value="Nicaragua">Nicaragua</option>
<option value="Niger">Niger</option>
<option value="Nigeria">Nigeria</option>
<option value="Niue">Niue</option>
<option value="Norfolk Island">Norfolk Island</option>
<option value="Norway">Norway</option>
<option value="Oman">Oman</option>
<option value="Pakistan">Pakistan</option>
<option value="Palau Island">Palau Island</option>
<option value="Palestine">Palestine</option>
<option value="Panama">Panama</option>
<option value="Papua New Guinea">Papua New Guinea</option>
<option value="Paraguay">Paraguay</option>
<option value="Peru">Peru</option>
<option value="Phillipines">Philippines</option>
<option value="Pitcairn Island">Pitcairn Island</option>
<option value="Poland">Poland</option>
<option value="Portugal">Portugal</option>
<option value="Puerto Rico">Puerto Rico</option>
<option value="Qatar">Qatar</option>
<option value="Republic of Montenegro">Republic of Montenegro</option>
<option value="Republic of Serbia">Republic of Serbia</option>
<option value="Reunion">Reunion</option>
<option value="Romania">Romania</option>
<option value="Russia">Russia</option>
<option value="Rwanda">Rwanda</option>
<option value="St Barthelemy">St Barthelemy</option>
<option value="St Eustatius">St Eustatius</option>
<option value="St Helena">St Helena</option>
<option value="St Kitts-Nevis">St Kitts-Nevis</option>
<option value="St Lucia">St Lucia</option>
<option value="St Maarten">St Maarten</option>
<option value="St Pierre &amp; Miquelon">St Pierre &amp; Miquelon</option>
<option value="St Vincent &amp; Grenadines">St Vincent &amp; Grenadines</option>
<option value="Saipan">Saipan</option>
<option value="Samoa">Samoa</option>
<option value="Samoa American">Samoa American</option>
<option value="San Marino">San Marino</option>
<option value="Sao Tome &amp; Principe">Sao Tome &amp; Principe</option>
<option value="Saudi Arabia">Saudi Arabia</option>
<option value="Senegal">Senegal</option>
<option value="Serbia">Serbia</option>
<option value="Seychelles">Seychelles</option>
<option value="Sierra Leone">Sierra Leone</option>
<option value="Singapore">Singapore</option>
<option value="Slovakia">Slovakia</option>
<option value="Slovenia">Slovenia</option>
<option value="Solomon Islands">Solomon Islands</option>
<option value="Somalia">Somalia</option>
<option value="South Africa">South Africa</option>
<option value="Spain">Spain</option>
<option value="Sri Lanka">Sri Lanka</option>
<option value="Sudan">Sudan</option>
<option value="Suriname">Suriname</option>
<option value="Swaziland">Swaziland</option>
<option value="Sweden">Sweden</option>
<option value="Switzerland">Switzerland</option>
<option value="Syria">Syria</option>
<option value="Tahiti">Tahiti</option>
<option value="Taiwan">Taiwan</option>
<option value="Tajikistan">Tajikistan</option>
<option value="Tanzania">Tanzania</option>
<option value="Thailand">Thailand</option>
<option value="Togo">Togo</option>
<option value="Tokelau">Tokelau</option>
<option value="Tonga">Tonga</option>
<option value="Trinidad &amp; Tobago">Trinidad &amp; Tobago</option>
<option value="Tunisia">Tunisia</option>
<option value="Turkey">Turkey</option>
<option value="Turkmenistan">Turkmenistan</option>
<option value="Turks &amp; Caicos Is">Turks &amp; Caicos Is</option>
<option value="Tuvalu">Tuvalu</option>
<option value="Uganda">Uganda</option>
<option value="Ukraine">Ukraine</option>
<option value="United Arab Erimates">United Arab Emirates</option>
<option value="United Kingdom">United Kingdom</option>
<option value="United States of America">United States of America</option>
<option value="Uraguay">Uruguay</option>
<option value="Uzbekistan">Uzbekistan</option>
<option value="Vanuatu">Vanuatu</option>
<option value="Vatican City State">Vatican City State</option>
<option value="Venezuela">Venezuela</option>
<option value="Vietnam">Vietnam</option>
<option value="Virgin Islands (Brit)">Virgin Islands (Brit)</option>
<option value="Virgin Islands (USA)">Virgin Islands (USA)</option>
<option value="Wake Island">Wake Island</option>
<option value="Wallis &amp; Futana Is">Wallis &amp; Futana Is</option>
<option value="Yemen">Yemen</option>
<option value="Zaire">Zaire</option>
<option value="Zambia">Zambia</option>
<option value="Zimbabwe">Zimbabwe</option>

</select>
															</div>
														</div>
													</div>
                                                    
                                                   <div class="row">
														<div class="form-group">
															<div class="col-md-12">
																<label>Message</label> <a style="color:red;">*</a>
																<textarea class="form-control" rows="3" id="message-box" name="description" data-plugin-textarea-autosize required></textarea>

															</div>
														</div>
													</div>
													
                                                    <div class="row">
														<div class="form-group">
															<div class="col-md-4">
															<label>Amount</label> <a style="color:red;">*</a>

																<input type="text" id="amount" name="amount" value="" class="form-control input-lg" required>
															</div>
																<div class="col-md-4">
															<label>Currency</label> <a style="color:red;">*</a>

																<select class="form-control input-lg mb-md" id="currency" name="currency">
													<option value="INR">INR</option>
													<option value="USD">USD</option>
													
												</select>
															</div>
																<div class="col-md-4">
															<label>Payment gateway</label> <a style="color:red;">*</a>

																<input class="form-control input-lg mb-md" id="payment-gateway" value="Razorpay" name="gateway" disabled>
															    
													<!--<option value="Razorpay">Razorpay</option>-->
													<!--<option value="CCAvenue">CCAvenue</option>-->
													<!--<option value="PayPal">PayPal</option>-->
													
													<!--<option value="PayuMoney">Payu Money</option>-->
													
												<!--</select>-->
															</div>
														</div>
													</div>
                                                    
                                                    
													<div class="row">
													   
													    <div id="not-razor">
														<div class="robot-verification"></div>
														<div class="g-recaptcha" data-sitekey="6LfaLjQUAAAAAIiiihF5q8DC41FH28m5IMo1VNwa" style="margin-left:14px"></div><br>
														<div class="form-group">
														   
															<div class="col-md-12">
															<input type="submit" id="submit" value="Proceed" class="btn btn-primary pull-right mb-xl paypal" data-loading-text="Loading...">
															<span style="color:red;">*&nbsp Razorpay transactions will be initiated in INR  and not in USD</span>
														</div>
														
													</div>
													 
													
												
													
													</div>
                                                   
                                                    
                                                    
												</form>
                                                 <!-- <form action="view.php" id="checkout-selection" method="POST" >
                                                 	
                                                 </form> -->
                        <script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/3.1.1/jquery.min.js"></script>
   
											</div>
										</div>
									</div>
									</div>
								
                              </div>
							

							</div>
						
					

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
                        <a href="https://secure.comodo.com/ttb_searcher/trustlogo?v_querytype=W&v_shortname=CL1&v_search=https://www.faveohelpdesk.com/&x=6&y=5"><img class="img-responsive" alt="SiteLock" title="SiteLock" src="images/comodo_secure_seal_113x59_transp.png" /></a>
                        <br/>
                        <a href="https://monitor203.sucuri.net/m/verify/?r=ce48118f19b0feaecb9d46ac593fd041b2a8e31e15"><img class="img-responsive" alt="SiteLock" title="SiteLock" src="images/index.gif" /></a>
                        </div>
					</div>
				</div>
				<div class="footer-copyright">
					<div class="container">
						<div class="row">
							
							<div class="col-md-7">
								<p>Copyright © 2019. Ladybird Web Solution Pvt Ltd. All Rights Reserved. Powered by <a href="https://www.ladybirdweb.com" target="_blank"><img src="images/ladybird.png" alt="Ladybird" /></a></p>
							</div>
							
						</div>
					</div>
				</div>
			</footer>
		</div>

		<!-- Vendor -->
		<script src="vendor/jquery/jquery.min.js"></script>
		<script src="vendor/jquery.appear/jquery.appear.min.js"></script>
		<script src="vendor/jquery.easing/jquery.easing.min.js"></script>
		<script src="vendor/jquery-cookie/jquery-cookie.min.js"></script>
		<script src="vendor/bootstrap/js/bootstrap.min.js"></script>
		<script src="vendor/common/common.min.js"></script>
		<script src="vendor/jquery.validation/jquery.validation.min.js"></script>
		<script src="vendor/jquery.stellar/jquery.stellar.min.js"></script>
		<script src="vendor/jquery.easy-pie-chart/jquery.easy-pie-chart.min.js"></script>
		<script src="vendor/jquery.gmap/jquery.gmap.min.js"></script>
		<script src="vendor/jquery.lazyload/jquery.lazyload.min.js"></script>
		<script src="vendor/isotope/jquery.isotope.min.js"></script>
		<script src="vendor/owl.carousel/owl.carousel.min.js"></script>
		<script src="vendor/magnific-popup/jquery.magnific-popup.min.js"></script>
		<script src="vendor/vide/vide.min.js"></script>
		
		<!-- Theme Base, Components and Settings -->
		<script src="js/theme.js"></script>
		
		<!-- Theme Custom -->
		<script src="js/custom.js"></script>
		
		<!-- Theme Initialization Files -->
		<script src="js/theme.init.js"></script>

		<!-- Google Analytics: Change UA-XXXXX-X to be your site's ID. Go to http://www.google.com/analytics/ for more information.
		<script>
			(function(i,s,o,g,r,a,m){i['GoogleAnalyticsObject']=r;i[r]=i[r]||function(){
			(i[r].q=i[r].q||[]).push(arguments)},i[r].l=1*new Date();a=s.createElement(o),
			m=s.getElementsByTagName(o)[0];a.async=1;a.src=g;m.parentNode.insertBefore(a,m)
			})(window,document,'script','//www.google-analytics.com/analytics.js','ga');
		
			ga('create', 'UA-12345678-1', 'auto');
			ga('send', 'pageview');
		</script>
		 -->

        
	        <script>
	        $('#payment-gateway').on('change',function(){
	        	   if($(this).val()=='Razorpay'){
	        	       $('.paypal').val('Proceed');
	        	   }
	        	   else{
	        	       $('.paypal').val('Pay Now');

	        	   }
	        	});
	        	
	            $("#frmSignIn").submit(function(e){
	                var input = $("#frmSignIn :input[name='g-recaptcha-response']"); 
	                if(input.val() == null || input.val()==""){
	                    $('.robot-verification').empty()
	                    $('.robot-verification').append("<p style='color:red'>Robot verification failed, please try again.</p>")
	                    e.preventDefault();
	                }
	                else{
	                    $('.robot-verification').empty()
	                }
                    var choice = $('input[type="submit"]').val();
                      console.log(choice);
                        if (choice=='Proceed') 
                        {
                            $('#frmSignIn').attr('action', 'pay.php?checkout=manual');
                            return true;
                        } 
                        else 
                        {
                            $('#frmSignIn').attr('action', 'submit/index.php');
                            return true;
                        }
	                
	            });
    </script>
    
	</body>
</html>
