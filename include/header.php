<head>
    <!-- Primary Meta Tags -->
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1.0, shrink-to-fit=no">
    <title>PPS | <?php echo $page = isset($_GET['p']) ? $_GET['p'] : 'Home'; ?></title>
    <link rel="shortcut icon" href="<?php echo base_url ?>assets/images/favicon/favicon.ico" />

    <?php if ($page == 'Home') : ?>
        <meta name="title" content="<?php echo APP_TITLE; ?>">
        <meta name="description" content="<?php echo APP_DESCRIPTION; ?>">
        <meta name="keywords" content="Web Development Services, SEO Services, Digital Marketing Agency, Graphic Design Services, Website Design and Development, PPC Advertising, Social Media Marketing, Content Marketing, Custom Website Design, Search Engine Optimization (SEO), Branding and Graphic Design, Web Design Experts, Online Marketing Solutions, Email Marketing Campaigns, E-commerce Website Development, Responsive Web Design, SEO Web Development, Social Media Advertising, Conversion Rate Optimization, Website Traffic Growth">

        <!-- Open Graph / Facebook -->
        <meta property="og:type" content="website">
        <meta property="og:url" content="<?php echo APP_NAME; ?>">
        <meta name="author" content="<?php echo APP_OWNER; ?>">
        <meta property="og:title" content="<?php echo APP_TITLE; ?>">
        <meta property="og:description" content="<?php echo APP_DESCRIPTION; ?>">
        <meta property="og:image" content="<?php echo base_url ?>assets/images/icon.png">

        <!-- Twitter -->
        <meta property="twitter:card" content="summary_large_image">
        <meta property="twitter:url" content="<?php echo base_url ?>">
        <meta property="twitter:title" content="<?php echo APP_TITLE; ?>">
        <meta property="twitter:description" content="<?php echo APP_DESCRIPTION; ?>">
        <meta property="twitter:image" content="<?php echo base_url ?>assets/images/icon.png">

        <!-- For All -->
        <meta name="robots" content="index, follow">
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
        <meta name="language" content="English">
        <meta name="author" content="<?php echo APP_OWNER; ?>">
        <meta name="copyright" content="Copyright &copy; <?php echo date('Y'); ?> <?php echo APP_NAME ?>."/>
        <meta name="city" content="Lucknow, Gonda, Delhi"/>
        <meta name="country" content="India (IN)"/>
        <meta name="state" content="Uttar Pradesh (UP)"/>
        <meta name="owner" content="<?php echo APP_OWNER; ?>"/> 

        <!-- For Google -->
        <meta name="googlebot" content="index, follow"/>
        <meta name="googlebot" content="notranslate" />
        <meta name="google" content="nopagereadaloud" />
        <meta name="geo.region" content="IN-UP"><meta name="geo.placename" content="Lucknow, Gonda, Delhi">

        <!-- For Cache -->
        <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate" />
        <meta http-equiv="Pragma" content="no-cache" />
        <meta http-equiv="Expires" content="0" />

        <!-- For favicon -->
        <link rel="icon" type="image/png" href="<?php echo base_url ?>assets/images/favicon/favicon-96x96.png" sizes="96x96" />
        <link rel="icon" type="image/svg+xml" href="<?php echo base_url ?>assets/images/favicon/favicon.svg" />
        <link rel="apple-touch-icon" sizes="180x180" href="<?php echo base_url ?>assets/images/favicon/apple-touch-icon.png" />
        <meta name="apple-mobile-web-app-title" content="PPS" />
        <link rel="manifest" href="<?php echo base_url ?>assets/images/favicon/site.webmanifest" />
    <?php endif; ?>
        
    <!-- Dependency Styles -->
    <link rel="stylesheet" href="<?php echo base_url ?>assets/dependencies/bootstrap/css/bootstrap.min.css" type="text/css">
    <link rel="stylesheet" href="<?php echo base_url ?>assets/dependencies/fontawesome/css/all.min.css" type="text/css">
    <link rel="stylesheet" href="<?php echo base_url ?>assets/dependencies/select2/css/select2.min.css" type="text/css">
    <link rel="stylesheet" href="<?php echo base_url ?>assets/dependencies/flaticon/flaticon.css" type="text/css">
    <link rel="stylesheet" href="<?php echo base_url ?>assets/dependencies/wow/css/animate.css" type="text/css">
    <link rel="stylesheet" href="<?php echo base_url ?>assets/dependencies/page-piling/css/jquery.pagepiling.min.css" type="text/css">
    <link rel="stylesheet" href="<?php echo base_url ?>assets/dependencies/nivo-slider/css/nivo-slider.css" type="text/css">
    <link rel="stylesheet" href="<?php echo base_url ?>assets/dependencies/meanmenu/css/meanmenu.min.css" type="text/css">
    <link rel="stylesheet" href="<?php echo base_url ?>assets/dependencies/magnific-popup/css/magnific-popup.css" type="text/css">
    <link rel="stylesheet" href="<?php echo base_url ?>assets/dependencies/owl.carousel/css/owl.carousel.min.css" type="text/css">
    <link rel="stylesheet" href="<?php echo base_url ?>assets/dependencies/owl.carousel/css/owl.theme.default.min.css" type="text/css">
    <link rel="stylesheet" href="<?php echo base_url ?>assets/dependencies/slick/css/slick.css" type="text/css">
    <link rel="stylesheet" href="<?php echo base_url ?>assets/dependencies/slick/css/slick-theme.css" type="text/css">

    <!-- Site Stylesheet -->
    <link rel="stylesheet" href="<?php echo base_url ?>assets/css/app.css" type="text/css">
    <link rel="stylesheet" href="<?php echo base_url ?>assets/css/style.css" type="text/css">
    <!-- Animation Stylesheet -->
    <link rel="stylesheet" href="<?php echo base_url ?>assets/dependencies/animation-css/animation-css.css" type="text/css">

    <!-- Google Web Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700&display=swap" rel="stylesheet">

    <?php if ($page == 'Contact' || 'Career') : ?>
        <!-- Include SweetAlert2 CSS -->
        <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.0/dist/sweetalert2.min.css" rel="stylesheet">
        <!-- Include SweetAlert2 JS -->
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.0/dist/sweetalert2.min.js"></script>
    <?php endif; ?>
</head>
