
<?php include "links.php" ?>

</section>
            <section class="no-top jarallax">
                <div class="de-gradient-edge-top"></div>
                <img src="images/background/7.jpg" class="jarallax-img" alt="">
                <div class="container position-relative z1000">
                    <div class="row gx-5">

                        <div class="col-lg-6 offset-lg-3"  style="margin-top: 18%;">

                            <div class="d-sch-table">
                                <h2 class="wow fadeIn text-center">Signup</h2>
                                <div class="de-separator"></div>
                                <!-- <p class="lead text-center">
                                If you got any questions, please do not hestitae to send us a message.
                                </p> -->

                                <form name="contactForm" id="contact_form" class="form-border position-relative z1000" method="post" action="php.php">
                                    <div class="row">
                                        <div class="col-lg-12 mb10">
                                            <div class="field-set">
                                                <input type="text" name="user_name" id="name" class="form-control" placeholder=" User Name" required>
                                            </div>
                                        </div>
                                        
                                        <div class="col-lg-12 mb10">
                                            <div class="field-set">
                                                <input type="text" name="phone_number" id="phone_number" class="form-control" placeholder=" Phone Number" required>
                                            </div>
                                        </div>

                                        <div class="col-lg-12 mb10">
                                            <div class="field-set">
                                                <input type="text" name="address" id="address" class="form-control" placeholder=" Address" required>
                                            </div>
                                        </div>

                                        <div class="col-lg-12 mb10">
                                            <div class="field-set">
                                                <input type="email" name="email" id="email" class="form-control" placeholder=" Email Address" required>
                                            </div>
                                        </div>
                                        <div class="col-lg-12 mb10">
                                            <div class="field-set">
                                                <input type="password" name="password" id="password" class="form-control" placeholder="  Password" required>
                                            </div>
                                        </div>
                                        <div class="forget">
                                        <p  style="margin: 0% 45% 0% 0%;">I already have an account <a href="index.php">Login</a></p>
                                        </div>

                                        <div class="text-center">
                                        <div class="g-recaptcha" data-sitekey="6LdW03QgAAAAAJko8aINFd1eJUdHlpvT4vNKakj6" align="center"></div>
                                        <div id='submit' class="mt20">
                                            <input type='submit' id='send_message' value='Signup' class="btn-main" name="signup_submit">
                                        </div>
                                    </div>
                                       
                                    </div>
                                        
                                 

                                    <div id="success_message" class='success'>
                                        Your message has been sent successfully. Refresh this page if you want to send more messages.
                                    </div>
                                    <div id="error_message" class='error'>
                                        Sorry there was an error sending your form.
                                    </div>
                                </form>

                                <div class="d-deco"></div>
                            </div>
                            </div>
                    </div>
                </div>
                <div class="de-gradient-edge-bottom"></div>
            </section>
            <section aria-label="section" class="no-top sm-hide">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12 text-center">
                            <h4>Follow Us</h4>
                            <div class="spacer-20"></div>
                            <div class="social-icons big">
                                <a href="#"><i class="fa fa-facebook fa-lg"></i></a>
                                <a href="#"><i class="fa fa-twitter fa-lg"></i></a>
                                <a href="#"><i class="fa fa-linkedin fa-lg"></i></a>
                                <a href="#"><i class="fa fa-pinterest fa-lg"></i></a>
                                <a href="#"><i class="fa fa-rss fa-lg"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

    <?php include "footer.php" ?>
