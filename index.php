<?php
require_once('includes/tweet-php-master/TweetPHP.php');
require_once('razorpay/config.php');
require_once('helpers.php');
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

        <link rel="stylesheet" href="css/selectpicker.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.12.1/css/bootstrap-select.css" />
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
    <!-- <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script> -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.12.1/js/bootstrap-select.js"></script>

     <link rel="stylesheet" href="css/bootstrap-formhelpers.css" />
     <script src="js/bootstrap-formhelpers.js"></script>


        <!-- Vendor CSS -->
        <link rel="stylesheet" href="vendor/bootstrap/css/bootstrap.min.css">
       <!--  <link rel="stylesheet" href="vendor/font-awesome/css/font-awesome.min.css">
        <link rel="stylesheet" href="vendor/simple-line-icons/css/simple-line-icons.min.css">
        <link rel="stylesheet" href="vendor/owl.carousel/assets/owl.carousel.min.css">
        <link rel="stylesheet" href="vendor/owl.carousel/assets/owl.theme.default.min.css"> -->
        <!-- <link rel="stylesheet" href="vendor/magnific-popup/magnific-popup.min.css"> -->

        <!-- Theme CSS -->
        <link rel="stylesheet" href="css/theme.css">
        <link rel="stylesheet" href="css/theme-elements.css">
        <link rel="stylesheet" href="css/theme-blog.css">
       
        <link rel="stylesheet" href="css/theme-animate.css">
        <link rel="stylesheet" href="css/demo-construction.css">

        <!-- Skin CSS -->
         <link rel="stylesheet" href="css/skin-construction.css">
        <link rel="stylesheet" href="css/skins/default.css">
        <link rel="stylesheet" href='css/intlTelInput.min.css'>
        <link rel="stylesheet" href='css/styles.css'>
         <link rel="stylesheet" href='css/currency-flags.min.css'>


        <!-- Theme Custom CSS -->
        <link rel="stylesheet" href="css/custom.css">

        <!-- Head Libs -->
        <script src="vendor/modernizr/modernizr.min.js"></script>
        <script src="https:////ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.min.js"></script>
       <!--  <script src="https://cdn.jsdelivr.net/jquery.validation/1.16.0/jquery.validate.min.js"></script>
        <script src="https://cdn.jsdelivr.net/jquery.validation/1.16.0/additional-methods.min.js"></script> -->
      
        <script src="https://www.google.com/recaptcha/api.js" async defer></script>

    <style>
         .btn-pmry {
    color: #ffffff;
    text-shadow: 0 -1px 0 rgba(0, 0, 0, 0.25);
    background-color: #0088cc;
    border-color: #0088cc #0088cc #006699;
    margin-bottom: 25px !important

}
.open>.dropdown-menu {
  display: block;
  color:black;
}

.bootstrap-select > .dropdown-toggle.bs-placeholder, .bootstrap-select > .dropdown-toggle.bs-placeholder:hover, .bootstrap-select >.bootstrap-select > .dropdown-toggle.bs-placeholder:active {
    height:inherit;
}
.bootstrap-select > .dropdown-toggle {
    height:inherit;
}

.bootstrap-select.btn-group .dropdown-menu.inner {
    font-size: initial;
}

#billing_country-error {
    font-size:0.7em;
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
                                    <div class="header-nav">

                                        <button class="btn header-btn-collapse-nav" data-toggle="collapse" data-target=".header-nav-main">
                                            <i class="fa fa-bars"></i>
                                        </button>

                                        <div class="header-nav-main header-nav-main-effect-1 header-nav-main-sub-effect-1 collapse">
                                            <nav>
                                                <ul class="nav nav-pills" id="mainNav">

                                                    <li><a href="https://www.faveohelpdesk.com/pricing/">Pricing</a></li>

                                                    <li><a href="https://www.billing.faveohelpdesk.com/contact-us">Contact Us</a></li>

                                                    <li><a  href="https://www.billing.faveohelpdesk.com/auth/login">Login</a></li>
                                                </ul>
                                            </nav>
                                         </div>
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
                                                                <input type="hidden" id="phone2" name="phone" value="">
                                                                <input type="tel" id="phone" name="billing_tel" value="" class="form-control input-lg selected-dial-code" required>
                                                                <span id="valid-msg" class="hide"></span>
                                                                <span id="error-msg" class="hide"></span>
                                                            </div>
                                                                <div class="col-md-6">
                                                                <label>Email</label> <a style="color:red;">*</a>
                                                                <input type="email" id="billing_email" name="billing_email" value="" class="form-control input-lg" required>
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

                                                                <input type="text" id="billing_zip" name="billing_zip" value="" class="form-control input-lg required">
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

                                                             <select class="form-control input-lg selectpicker" data-live-search-placeholder="Search" data-live-search="true" data-live-search-placeholder="Search" data-live-search-style="startsWith" data-size="10" id="billing_country" name="billing_country" required>
                                                                    <?php
                                                                    $listOfCountries = getCountries();
                                                                    echo "<option value=''>Choose</option>";
                                                                    foreach ($listOfCountries as $country) {
                                                                        echo "<option value='$country'>$country</option>";
                                                                    }
                                                                    ?>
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

                                                                <input type="digits" id="amount" name="amount" value="" class="form-control input-lg" required>
                                                            </div>

                                                            <div class="col-md-4">
                                                            <label>Currency</label> <a style="color:red;">*</a>
                                                            <div class="bfh-selectbox bfh-currencies" data-currency="INR" data-flags="true" required>
                                                                </div>
                                                                <span id="currency"></span>
 <!-- <div class="currency-flag currency-flag-usd"></div> -->
                                             <!--   <select class="form-control input-lg mb-md" id="currency" name="currency">
                                                    <option class="currency-flag currency-flag-inr" value="INR">INR</option>
                                                    <option class="currency-flag currency-flag-usd" value="USD">USD</option>

                                                </select> -->
                                                            </div>
                                                                <div class="col-md-4">
                                                            <label>Payment gateway</label> <a style="color:red;">*</a>
                                                                <input class="form-control input-lg mb-md" id="payment-gateway" value="Razorpay" name="gateway" disabled>
                                                            </div>
                                                        </div>
                                                    </div>


                                                    <div class="row">

                                                    <div id="not-razor">
                                                            <div class="robot-verification"></div>
                                                            <div class="g-recaptcha" data-sitekey=<?php echo $captchaSiteKey;?> style="margin-left:14px"></div>
                                                            <br/>

                                                        <div class="form-group">

                                                            <div class="col-md-12">
                                                            <input type="submit" id="submit" value="Proceed" class="btn btn-primary pull-right mb-xl paypal" data-loading-text="Loading...">
                                                            <span style="color:red;">*&nbsp Razorpay transactions will be initiated in INR  and not in USD</span>
                                                        </div>

                                                    </div>
                                                    </div>
                                                </form>

                        <!-- <script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/3.1.1/jquery.min.js"></script> -->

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
        <script src="js/intlTelInput.min.js"></script>
        <script type="text/javascript">
            $(document).ready(function(){
             var input = document.querySelector("#phone"),
            errorMsg = document.querySelector("#error-msg"),
            validMsg = document.querySelector("#valid-msg");
             var errorMap = [ "Invalid number", "Invalid country code", "Number Too short", "Number Too long", "Invalid number"];
        
            var iti = window.intlTelInput(input, {
                initialCountry: "auto",
                separateDialCode: true,
              utilsScript: "js/utils.js",
                  geoIpLookup: function (callback) {

                    $.get("https://ipinfo.io", function () {}, "jsonp").always(function (resp) {
                        var countryCode = (resp && resp.country) ? resp.country : "";
                        callback(countryCode);
                    });
                },
            });

            input.addEventListener('blur', function() {
              // reset();
              if (input.value.trim()) {
                if (iti.isValidNumber()) {
                  errorMsg.classList.add("hide");
                  $("#submit").attr('disabled',false);
                } else {
                  input.classList.add("error");
                  var errorCode = iti.getValidationError();
                  errorMsg.innerHTML = errorMap[errorCode];
                  errorMsg.classList.remove("hide");
                  $("#submit").attr('disabled',true);
                }
              }
            });
            $('.intl-tel-input').css('width', '100%');

          
            $('input').on('focus', function () {
                $(this).parent().removeClass('has-error');
            });

            $('#frmSignIn').on('submit', function (e) {
                $("#phone2").val(iti.getNumber()); 
            });
            });

        </script>

      <script>
          $('#payment-gateway').on('change',function(){
               if($(this).val()=='Razorpay'){
                   $('.paypal').val('Proceed');
               }
               else{
                   $('.paypal').val('Pay Now');

               }
            });
            
            $("#frmSignIn").validate({
                rules: {
                    amount : {
                         required: true,
                         digits: true,
                    }
                }
            })

      $("#frmSignIn").submit(function(e){
    
          var input = $("#frmSignIn :input[name='g-recaptcha-response']");

                    // append this value in the request
                    var captchaValue = input.val();

                    if(input.val() == null || input.val()==""){
                            $('.robot-verification').empty();
              $('.robot-verification').append("<p style='color:red'>Robot verification failed, please try again.</p>")
              e.preventDefault();
          }
          else {
              $('.robot-verification').empty();
          }

          var choice = $('input[type="submit"]').val();
          if (choice=='Proceed'){
              $('#frmSignIn').attr('action', 'pay.php?checkout=manual');
              return true;
          }

    });
    </script>
 

    </body>
</html>
