<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Back_Button  Blocked -->

    <script type="text/javascript">
    function preventBack() { window.history.forward(); }
    setTimeout("preventBack()", 0);
    window.onunload = function () { null };
    </script>

</head>
<body>

<?php include "links.php" ?>

</section>
            <section class="no-top jarallax">
                <div class="de-gradient-edge-top"></div>
                <img src="images/background/7.jpg" class="jarallax-img" alt="">
                <div class="container position-relative z1000">
                    <div class="row gx-5">

                        <div class="col-lg-6 offset-lg-3"  style="margin-top: 18%;">

                            <div class="d-sch-table">
                                <h2 class="wow fadeIn text-center">Login</h2>
                                <div class="de-separator"></div>
                                <!-- <p class="lead text-center">
                                If you got any questions, please do not hestitae to send us a message.
                                </p> -->

                                <form name="contactForm" id="contact_form" class="form-border position-relative z1000" method="post" action="php.php">
                                    <div class="row">
                                        <div class="col-lg-12 mb10">
                                            <div class="field-set">
                                                <input type="text" name="user_name" id="user_name" class="form-control" placeholder=" User Name" required>
                                            </div>
                                        </div>
                                        <div class="col-lg-12 mb10">
                                            <div class="field-set">
                                                <input type="password" name="password" id="password" class="form-control" placeholder=" Password" required>
                                            </div>
                                        </div>

                                        <div class="forget" style="letter-spacing: 1px;">
                                        <p  style="margin: 0% 45% 0% 0%;">Don't have account? <a href="Signup.php"> Signup</a></p>
                                        </div>
                                        

                                        <div class="text-center">
                                        <div class="g-recaptcha" data-sitekey="6LdW03QgAAAAAJko8aINFd1eJUdHlpvT4vNKakj6" align="center"></div>
                                        <div id='submit' class="mt20">
                                            <input type='submit' id='send_message' value='Login' class="btn-main" name="login_submit">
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
                       
                    </div>
                </div>
            </section>

    <?php include "footer.php" ?>
    
    </body>
</html>