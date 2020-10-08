<footer id="footer">
    <div class="container">
        <div class="row">

            <!-- <div class="col-md-3">
                <div class="newsletter">
                    <h4>Newsletter</h4>
                    <p>Keep up on our always evolving product features and technology. Enter your e-mail and
                        subscribe to our newsletter.</p>

                    <div class="alert alert-success hidden" id="newsletterSuccess">
                        <strong>Success!</strong> You've been added to our email list.
                    </div>

                    <div class="alert alert-danger hidden" id="newsletterError"></div>

                    <form id="newsletterForm" action="php/newsletter-subscribe.php" method="POST">
                        <div class="input-group">
                            <input class="form-control" placeholder="Email Address" name="newsletterEmail"
                                id="newsletterEmail" type="text">
                            <span class="input-group-btn">
                                <button class="btn btn-default" type="submit">Go!</button>
                            </span>
                        </div>
                    </form>
                </div>
            </div> -->
            <div class="col-md-4">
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
                        <li>
                            <p><i class="fa fa-map-marker"></i> <strong>Address:</strong> No:68, 1st floor,
                                10th Main, 4th Cross, Indiranagar, 2nd Stage,
                                Diagonally Opp to Central bank of India,
                                Bangalore – 560 038
                                Karnataka – India</p>
                        </li>
                        <li>
                            <p><i class="fa fa-phone"></i> <strong>Phone:</strong> +91 9986185986</p>
                        </li>
                        <li>
                            <p><i class="fa fa-envelope"></i> <strong>Email:</strong> <a
                                    href="mailto:support@ladybirdweb.com">support@ladybirdweb.com</a></p>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="col-md-4">
                <h4>Follow Us</h4>
                <ul class="social-icons">
                    <li class="social-icons-facebook"><a href="https://www.facebook.com/faveohelpdesk" target="_blank"
                            title="Facebook"><i class="fa fa-facebook"></i></a></li>
                    <li class="social-icons-twitter"><a href="https://twitter.com/faveohelpdesk" target="_blank"
                            title="Twitter"><i class="fa fa-twitter"></i></a></li>
                    <li class="social-icons-linkedin"><a href="https://www.linkedin.com/groups/8429668" target="_blank"
                            title="Linkedin"><i class="fa fa-linkedin"></i></a></li>
                </ul>
            </div>
            <div class="col-md-2">
                <!-- <a
                    href="https://secure.comodo.com/ttb_searcher/trustlogo?v_querytype=W&v_shortname=CL1&v_search=https://www.faveohelpdesk.com/&x=6&y=5"><img
                        class="img-responsive" alt="SiteLock" title="SiteLock"
                        src="images/comodo_secure_seal_113x59_transp.png" /></a> -->
                    <a href="https://secure.comodo.com/ttb_searcher/trustlogo?v_querytype=W&amp;v_shortname=SECDV&amp;v_search=https://www.faveohelpdesk.com/pricing/&amp;x=6&amp;y=5" target="_blank" rel="noopener noreferrer">
                    <img src="https://sectigo.com/images/seals/sectigo_trust_seal_sm_2x.png" style="width:90px;"></a>
                <br /><br />
                <a href="https://monitor203.sucuri.net/m/verify/?r=ce48118f19b0feaecb9d46ac593fd041b2a8e31e15"><img
                        class="img-responsive" alt="SiteLock" title="SiteLock" src="images/index.gif" /></a>
            </div>
        </div>
    </div>
    <div class="footer-copyright">
        <div class="container">
            <div class="row">

                <div class="col-md-7">
                    <p>Copyright © <?php echo date('Y'); ?>. Ladybird Web Solution Pvt Ltd. All Rights Reserved. Powered by <a
                            href="https://www.ladybirdweb.com" target="_blank"><img src="images/ladybird.png"
                                alt="Ladybird" /></a></p>
                </div>

            </div>
        </div>
    </div>
</footer>