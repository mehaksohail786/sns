<?php include "links.php" ?>
<?php include "header.php" ; session_start(); ?>

<section class="jarallax no-top">
                <div class="de-gradient-edge-top"></div>
                <img src="images/background/1.jpg" class="jarallax-img" alt="">
                <div class="container relative z1000">
                    <div class="row gx-8"  >
                        <div class="col-lg-12" data-jarallax-element="-50">
                            <div class="d-sch-table" style="margin-top: 25%; margin-bottom: 10%;">
                                <h2 class=" fadeIn text-center">Thank you for applying </h2>
                                <h2 class="text-center">Your Booking no is </h2>
                                <h2 class="text-center"><?php  echo $_SESSION['aptnumber'];?> </h2>
                                <div class="de-separator"></div>
                                <div class="d-deco"></div>
                            </div>
                        </div>

                       
                    </div>
                </div>
                <div class="de-gradient-edge-bottom"></div>
            </section>


<?php include "footer.php" ?>