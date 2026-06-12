<?php include "links.php" ?>
<?php include "header.php" ?>
<style>
    .form-border input[type=time]:focus{
        background: rgba(var(--secondary-color-rgb), .1);
    }
.form-border input[type=time],
.form-border select {
  padding: 8px;
  margin-bottom: 10px;
  border: none;
  border: solid 2px #eeeeee;
  background: rgba(0, 0, 0, .025);
  border-radius: 2px;
  -moz-border-radius: 2px;
  -webkit-border-radius: 2px;
  height: auto;
  box-shadow: none;
  -moz-box-shadow: none;
  -webkit-box-shadow: none;
  color: #333;
}

.form-border input[type=time]:focus,
.form-border select:focus {
  background: rgba(var(--secondary-color-rgb), .1);
}

</style>
  <!-- content begin -->
  <div class="no-bottom no-top" id="content">
            <div id="top"></div>
            <!-- section begin -->
            <section id="subheader" class="jarallax">
                <img src="images/background/6.jpg" class="jarallax-img" alt="">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-6 offset-lg-3 text-center">
                            <h1>Booking</h1>
                            <div class="de-separator"></div>
                        </div>
                    </div>
                </div>
                <div class="de-gradient-edge-bottom"></div>
            </section>
            <!-- section close -->

            <section id="section-form" class="no-top">
                    <div class="container">
                    <div class="row">

                        <div class="col-md-10 offset-md-1">
                            <form name="contactForm" id='contact_form' class="form-border" method="POST" action="php.php">
                                <div id="step-1" class="row">
                                    <h3 class="s2">Choose Services</h3>

                                    <div class="row">
                                        <div class="col-xl-3 col-lg-6">
                                            <div class="sc-group">
                                                <h5>Haircuts</h5>
                                                <div class="form-group">
                                                  <input type="checkbox" name="haircuts" id="s_a1" value="Regular Haircut">
                                                  <label for="s_a1">Regular Haircut</label>
                                                </div>
                                                <div class="form-group">
                                                  <input type="checkbox" name="haircuts" id="s_a2" value="Scissors Haircut">
                                                  <label for="s_a2">Scissors Haircut</label>
                                                </div>
                                                <div class="form-group">
                                                  <input type="checkbox" name="haircuts" id="s_a3" value="Kids Haircut">
                                                  <label for="s_a3">Kids Haircut</label>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-xl-3 col-lg-6">
                                            <div class="sc-group">
                                                <h5>Shave</h5>
                                                <div class="form-group">
                                                  <input type="checkbox" name="shave" id="s_b1" value="Head_Shave">
                                                  <label for="s_b1">Head Shave</label>
                                                </div>
                                                <div class="form-group">
                                                  <input type="checkbox" name="shave" id="s_b2" value="Royal Shave">
                                                  <label for="s_b2">Royal Shave</label>
                                                </div>
                                                <div class="form-group">
                                                  <input type="checkbox" name="shave" id="s_b3" value="Royal Head Shave">
                                                  <label for="s_b3">Royal Head Shave</label>
                                                </div>
                                                <div class="form-group">
                                                  <input type="checkbox" name="shave" id="s_b4" value="Beard Trim No Shave">
                                                  <label for="s_b4">Beard Trim No Shave</label>
                                                </div>
                                                <div class="form-group">
                                                  <input type="checkbox" name="shave" id="s_b5" value="Beard Trim Shave">
                                                  <label for="s_b5">Beard Trim Shave</label>
                                                </div>
                                                <div class="form-group">
                                                  <input type="checkbox" name="shave" id="s_b6" value="Beard Shave Up">
                                                  <label for="s_b6">Beard Shave Up</label>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-xl-3 col-lg-6">
                                            <div class="sc-group">
                                                <h5>Facial</h5>
                                                <div class="form-group">
                                                  <input type="checkbox" name="facial" id="s_c1" value="Deep Pore Cleansing">
                                                  <label for="s_c1">Deep Pore Cleansing</label>
                                                </div>
                                                <div class="form-group">
                                                  <input type="checkbox" name="facial" id="s_c2" value="Aromatherapy Facial">
                                                  <label for="s_c2">Aromatherapy Facial</label>
                                                </div>
                                                <div class="form-group">
                                                  <input type="checkbox" name="facial" id="s_c3" value="Acne Problem Facial">
                                                  <label for="s_c3">Acne Problem Facial</label>
                                                </div>
                                                <div class="form-group">
                                                  <input type="checkbox" name="facial" id="s_c4" value="European Facial">
                                                  <label for="s_c4">European Facial</label>
                                                </div>
                                                <div class="form-group">
                                                  <input type="checkbox" name="facial" id="s_c5" value="Glycolic Peel Facial">
                                                  <label for="s_c5">Glycolic Peel Facial</label>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-xl-3 col-lg-6">
                                            <div class="sc-group">
                                                <h5>Package</h5>
                                                <div class="form-group">
                                                  <input type="checkbox" name="package" id="s_d1" value="Haircut + Shave">
                                                  <label for="s_d1">Haircut + Shave</label>
                                                </div>
                                                <div class="form-group">
                                                  <input type="checkbox" name="package" id="s_d2" value="Haircut + Beard Trim">
                                                  <label for="s_d2">Haircut + Beard Trim</label>
                                                </div>
                                                <div class="form-group">
                                                  <input type="checkbox" name="package" id="s_d3" value="Haircut + Beard Trim Shave">
                                                  <label for="s_d3">Haircut + Shave</label>
                                                </div>
                                                <div class="form-group">
                                                  <input type="checkbox" name="package" id="s_d4" value="Haircut + Beard Shape Up">
                                                  <label for="s_d4">Haircut + Shape Up</label>
                                                </div>
                                            </div>
                                        </div>

                                    </div>

                                    <div class="spacer-single"></div>

                                    <!-- step 2 -->

                                    <div class="row">
                                        <div class="col-lg-6 mb-sm-30">
                                            <h3 class="s2">Choose Staff</h3>

                                            <div class="de_form de_radio">
                                                <div class="radio-img">
                                                    <input id="radio-1a" name="staff" type="radio" value="Steven" checked="checked">
                                                    <label for="radio-1a"><img src="images/team/1.jpg" alt="">Steven</label>
                                                </div>

                                                <div class="radio-img">
                                                    <input id="radio-1b" name="staff" type="radio" value="Huey">
                                                    <label for="radio-1b"><img src="images/team/2.jpg" alt="">Huey</label>
                                                </div>

                                                <div class="radio-img">
                                                    <input id="radio-1c" name="staff" type="radio" value="Harry">
                                                    <label for="radio-1c"><img src="images/team/3.jpg" alt="">Harry</label>
                                                </div>

                                                <div class="radio-img">
                                                    <input id="radio-1d" name="staff" type="radio" value="Axe">
                                                    <label for="radio-1d"><img src="images/team/4.jpg" alt="">Axe</label>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-lg-6">
                                            <h3 class="s2">Select Date</h3>
                                            <input type="date" name="date" id="date" class="form-control"  required />
                                            <div class="spacer-single"></div>

                                            <h3 class="s2">Select Time</h3>
                                            <input name="time" type="time" id="time" class="form-control"  required  style="   border: solid 1px rgba(var(--primary-color-rgb), .5); "/>
                                            <div class="spacer-single"></div>
                                           
                                     </div>
                                     <div class="col-lg-12 text-center">
                                            <div class="g-recaptcha" data-sitekey="6LdW03QgAAAAAJko8aINFd1eJUdHlpvT4vNKakj6" align="center"></div>
                                            <p id='submit' class="mt20">
                                                <input type='submit' id='send_message' value='Submit Form' class="btn-main" name="book_submit">
                                            </p>
                                        </div>
                                    </div>
                                    
                                    

                                </div>
                                
                            </form>

                            <div id="success_message" class='success'>
                                Your message has been sent successfully. Refresh this page if you want to send more messages.
                            </div>
                            <div id="error_message" class='error'>
                                Sorry there was an error sending your form.
                            </div>

                        </div>

                    </div>
                </div>
            </section>
            
            
            
        </div>
        <!-- content close -->


        <?php  include "footer.php" ?>