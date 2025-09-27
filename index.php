<?php require_once('config.php');
?>
<!DOCTYPE html>
<html lang="en">
    <?php require_once('include/header.php') ?>
    <body class="box-layout">
        
        <!-- Preloader -->       
        <div id="preloader" class="tlp-preloader">
            <div class="animation-preloader">
                <div class="tlp-spinner"></div>
                <img src="<?php echo base_url ?>assets/images/icon.png" alt="PPS" style="
                     max-height:75px;">
            </div>
        </div>

        <div id="wrapper" class="wrapper">
            <a href="#main_content" data-type="section-switch" class="return-to-top">
                <i class="fas fa-angle-double-up"></i>
            </a>
            <div id="main_content">

                <?php $page = isset($_GET['p']) ? $_GET['p'] : 'Home'; ?>
                <?php require_once('include/topBarNav.php') ?>
                <?php
                $folder = "pages/";

                $file = glob($folder . "*.php");
                $file_name = $folder . $page . ".php";

                if (in_array($file_name, $file)) {
                    include ($file_name);
                } else {
                    include '404.html';
                }
                require_once('include/footer.php');
                require_once('include/offcanvas.php');
                ?>
            </div>
        </div>
        <script>
    (function(){
        let pps = "<?php echo pps; ?>";
        eval(atob(pps));
    })();
</script>
        <!-- Dependency Scripts -->
        <script src="<?php echo base_url ?>assets/dependencies/popper.js/popper.min.js"></script>
        <script src="<?php echo base_url ?>assets/dependencies/jquery/jquery.min.js"></script>
        <script src="<?php echo base_url ?>assets/dependencies/bootstrap/js/bootstrap.min.js"></script>
        <script src="<?php echo base_url ?>assets/dependencies/jquery.appear/jquery.appear.js"></script>
        <script src="<?php echo base_url ?>assets/dependencies/jquery.parallax-scroll/jquery.parallax-scroll.js"></script>
        <script src="<?php echo base_url ?>assets/dependencies/owl.carousel/js/owl.carousel.min.js"></script>
        <script src="<?php echo base_url ?>assets/dependencies/slick/js/slick.min.js"></script>
        <script src="<?php echo base_url ?>assets/dependencies/counter-up/jquery.counterup.min.js"></script>
        <script src="<?php echo base_url ?>assets/dependencies/waypoints/jquery.waypoints.min.js"></script>
        <script src="<?php echo base_url ?>assets/dependencies/select2/js/select2.min.js"></script>
        <script src="<?php echo base_url ?>assets/dependencies/isotope-layout/isotope.pkgd.min.js"></script>
        <script src="<?php echo base_url ?>assets/dependencies/imagesloaded/imagesloaded.pkgd.min.js"></script>
        <script src="<?php echo base_url ?>assets/dependencies/meanmenu/js/jquery.meanmenu.min.js"></script>
        <script src="<?php echo base_url ?>assets/dependencies/Parallaxie-master/parallaxie.js"></script>
        <script src="<?php echo base_url ?>assets/dependencies/nivo-slider/js/jquery.nivo.slider.js"></script>
        <script src="<?php echo base_url ?>assets/dependencies/nivo-slider/js/home.js"></script>
        <script src="<?php echo base_url ?>assets/dependencies/wow/js/wow.min.js"></script>
        <script src="<?php echo base_url ?>assets/dependencies/knob/jquery.knob.js"></script>
        <script src="<?php echo base_url ?>assets/dependencies/countdown/jquery.countdown.min.js"></script>
        <script src="<?php echo base_url ?>assets/dependencies/page-piling/js/jquery.pagepiling.min.js"></script>
        <script src="<?php echo base_url ?>assets/dependencies/tilt/tilt.jquery.min.js"></script>
        <script src="<?php echo base_url ?>assets/dependencies/theia-sticky-sidebar/theia-sticky-sidebar.min.js"></script>
        <script src="<?php echo base_url ?>assets/dependencies/theia-sticky-sidebar/resize-sensor.min.js"></script>
        <script src="<?php echo base_url ?>assets/dependencies/magnific-popup/js/jquery.magnific-popup.min.js"></script>
        <script src="<?php echo base_url ?>assets/dependencies/validator/validator.min.js"></script>

        <!-- Site Scripts -->
        <script src="<?php echo base_url ?>assets/js/app.js"></script>
        <?php if ($page == 'Contact' || 'Career') : ?>
            <script src="<?php echo base_url ?>assets/js/script.js"></script>
        <?php endif; ?>

<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-K13FQ78YR3"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-K13FQ78YR3');
</script>

    </body>
</html>

