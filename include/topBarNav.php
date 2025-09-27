<!-- WhatsApp floating  icon -->
<div class="social-icons-container">
    <div class="social-icon" style="background-color: #25d366;"> <!-- WhatsApp green -->
        <a href="https://wa.me/+916387277477" target="_blank" rel="noopener noreferrer">
            <img src="https://upload.wikimedia.org/wikipedia/commons/6/6b/WhatsApp.svg" alt="WhatsApp">
        </a>
    </div>
</div>

<!--=            Navbar Start           =-->
<header class="sticky-on">
    <div id="sticky-placeholder"></div>
    <div id="navbar-wrap" class="navbar-wrap">
        <?php
        if ($page == 'Home') {
            echo '<div class="navbar-layout2">';
        } else {
            echo '<div class="navbar-layout1">';
        }
        ?>
        <div class="box-layout-child">
            <div class="container-fluid">
                <div class="row no-gutters d-flex align-items-center position-relative">
                    <div class="col-lg-2 d-flex justify-content-start">
                        <div class="temp-logo text-center">
                            <a href="/" class="default-logo">
                                <img src="<?php echo base_url ?>assets/images/logo-dark.png" alt="logo"
                                    class="img-fluid lw">
                            </a>
                            <a href="/" class="sticky-logo">
                                <img src="<?php echo base_url ?>assets/images/logo-dark.png" alt="logo"
                                    class="img-fluid lw">
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-7 d-flex justify-content-end possition-static">
                        <nav id="dropdown" class="template-main-menu">
                            <ul>
                                <li><a href="/">Home</a></li>
                                <li><a href="<?= base_url ?>./?p=About-Us">About</a></li>

                                <li>
                                    <a href="#">Our Services</a>

                                    <ul class="dropdown-menu-col-1">
                                        <li class="has-child-second-level"><a
                                                href="<?= base_url ?>./?p=Digital-Marketing"><span>Digital
                                                    Marketing</span></a>
                                            <ul class="second-level">

                                                <li><a href="<?= base_url ?>./?p=Social-Media-Optimization"><span>Social
                                                            Media Optimization</span></a></li>
                                                <li><a href="<?= base_url ?>./?p=Google-Ads"><span>Google Ads</span></a>
                                                </li>
                                                <li><a href="<?= base_url ?>./?p=Facebook-Ads"><span>Facebook
                                                            Ads</span></a></li>
                                                <li><a href="<?= base_url ?>./?p=Instagram-Ads"><span>Instagram
                                                            Ads</span></a></li>


                                                <!-- Drop Down Menus -->
                                                <!-- <li class="has-child-third-level"><a href="#"><span>Facebook
                                                            Ads</span></a>
                                                    <ul class="third-level">
                                                        <li><a href="#"><span>Facebook E-commerce</span></a></li>
                                                        <li><a href="#"><span>Facebook Marketing</span></a></li>
                                                    </ul>
                                                </li>

                                                <li class="has-child-third-level"><a href="#"><span>Instagram
                                                            Ads</span></a>
                                                    <ul class="third-level">
                                                        <li><a href="#"><span>Instagram E-commerce</span></a></li>
                                                        <li><a href="#"><span>Instagram Marketing</span></a></li>
                                                    </ul>
                                                </li> -->
                                                <li><a href="<?= base_url ?>./?p=Influencer-Marketing"><span>Influencer
                                                            Marketing</span></a></li>
                                                <li><a href="<?= base_url ?>./?p=Content-Marketing"><span>Content
                                                            Marketing</span></a></li>
                                            </ul>
                                        </li>
                                        <li class="has-child-second-level"><a
                                                href="<?= base_url ?>./?p=Web-Development"><span>Web
                                                    Development</span></a>
                                            <ul class="second-level">
                                                <li><a
                                                        href="<?= base_url ?>./?p=Development"><span>Development</span></a>
                                                </li>

                                                <!-- Development  dropdown Menus Start -->

                                                <!-- <li class="has-child-third-level"><a href="<?= base_url ?>./?p=Development"><span>Development</span></a>
                                                    <ul class="third-level">
                                                        <li><a href="#"><span>Custom Web Development</span></a></li>
                                                        <li><a href="#"><span>E-Commerce Solutions</span></a></li>
                                                        <li><a href="#"><span>Content Management System(CMS)</span></a>
                                                        </li>
                                                        <li><a href="#"><span>Hotel Management</span></a></li>
                                                        <li><a href="#"><span>Cross Platform App Developmet</span></a>
                                                        </li>
                                                    </ul>
                                                </li> -->

                                                <li><a href="<?= base_url ?>./?p=Design"><span>Design</span></a>
                                                </li>

                                                <!-- Design Dropdown Menu Start -->
                                                <!-- <li class="has-child-third-level"><a href="<?= base_url ?>.?p=Design"><span>Design</span></a>
                                                    <ul class="third-level">
                                                        <li><a href="#"><span>Responsive Web Design</span></a></li>
                                                        <li><a href="#"><span>Graphic Design</span></a></li>
                                                        <li><a href="#"><span>Branding & Logo Design</span></a> </li>
                                                        <li><a href="#"><span>Prototype Design</span></a></li>
                                                    </ul>
                                                </li> -->



                                                <li><a
                                                        href="<?= base_url ?>./?p=Integration"><span>Integration</span></a>
                                                </li>

                                                <!-- Integration Dropdown Menu Start -->

                                                <!-- <li class="has-child-third-level"><a href="#"><span>Integration</span></a>
                                            <ul class="third-level">
                                                <li><a href="#"><span>Payment Gateway</span></a></li>
                                                <li><a href="#"><span>SMS Solutions</span></a></li>
                                                <li><a href="#"><span>Forms & Survey</span></a></li>
                                            </ul>
                                        </li> -->


                                                <li><a
                                                        href="<?= base_url ?>./?p=Maintenance"><span>Maintenance</span></a>
                                                </li>

                                                <!-- Maintenance Dropdown Menu Start -->

                                                <!-- <li class="has-child-third-level"><a href="#"><span>Maintenance</span></a>
                                            <ul class="third-level">
                                                <li><a href="#"><span>Regular Updates And Patching</span></a>
                                                </li>
                                                <li><a href="#"><span>Content Updates</span></a></li>
                                                <li><a href="#"><span>Security Audits And Enhancement</span></a>
                                                </li>
                                                <li><a href="#"><span>Backup & Disaster Recovery</span></a></li>
                                                <li><a href="#"><span>Performance Optimization</span></a></li>
                                            </ul>
                                        </li> -->

                                            </ul>
                                        </li>
                                        <li class="has-child-second-level"><a href="#"><span>SEO</span></a>
                                            <ul class="second-level">
                                                <li><a href="<?= base_url ?>./?p=On-Page-SEO"><span>On Page
                                                            SEO</span></a></li>
                                                <li><a href="<?= base_url ?>./?p=Off-Page-SEO"><span>Off Page
                                                            SEO</span></a></li>
                                                <li><a href="<?= base_url ?>./?p=SEO-Audit"><span>SEO Audits</span></a>
                                                </li>
                                                <li><a href="<?= base_url ?>./?p=Local-SEO"><span>Local SEO</span></a>
                                                </li>
                                                <li><a href="<?= base_url ?>./?p=Keywords"><span>Keywords</span></a>
                                                </li>

                                            </ul>
                                        </li>

                                        <li class="has-child-second-level"><a href="#"><span>Production</span></a>
                                            <ul class="second-level">

                                                <li><a href="<?= base_url ?>./?p=Audio"><span>Audio</span></a></li>


                                                <!-- Audio Dropdown Menu Start -->
                                                <!-- <li class="has-child-third-level"><a href="#"><span>Audio</span></a>
                                                    <ul class="third-level">
                                                        <li><a href="#"><span>Podcasts</span></a></li>
                                                        <li><a href="#"><span>Voice Overs</span></a></li>
                                                        <li><a href="#"><span>Audio Branding</span></a></li>
                                                        <li><a href="#"><span>Audio Books</span></a></li>
                                                        <li><a href="#"><span>Radio Advertising</span></a></li>
                                                        <li><a href="#"><span>Music Production</span></a></li>
                                                    </ul>
                                                </li> -->

                                                <li><a href="<?= base_url ?>./?p=Video"><span>Video</span></a></li>

                                                <!-- Video Dropdown Menu Start -->

                                                <!-- <li class="has-child-third-level"><a href="#"><span>Video</span></a>
                                                    <ul class="third-level">
                                                        <li><a href="#"><span>Promotional Video</span></a></li>
                                                        <li><a href="#"><span>Corporate Films</span></a></li>
                                                        <li><a href="#"><span>Social Media Content</span></a></li>
                                                        <li><a href="#"><span>Explainer Videos</span></a></li>
                                                        <li><a href="#"><span>Testimonials & Case Studies</span></a>
                                                        </li>
                                                        <li><a href="#"><span>Event Coverage</span></a></li>
                                                        <li><a href="#"><span>Tutorials & How To Videos</span></a></li>
                                                    </ul>
                                                </li> -->



                                                <li><a
                                                        href="<?= base_url ?>./?p=Services-For-Client"><span>Services-For-Client</span></a>
                                                </li>


                                                <!-- Services For Client's Dropdown -->


                                                <!-- <li class="has-child-third-level"><a href="#"><span>Services For
                                                            Clients</span></a>
                                                    <ul class="third-level">
                                                        <li><a href="#"><span>Strategy Development</span></a></li>
                                                        <li><a href="#"><span>Production</span></a></li>
                                                        <li><a href="#"><span>Pre-Production</span></a></li>
                                                        <li><a href="#"><span>Post-Production</span></a></li>
                                                        <li><a href="#"><span>Content Distribution</span></a></li>
                                                        <li><a href="#"><span>Analytics And Optimization</span></a></li>
                                                        <li><a href="#"><span>Creative Enhancements</span></a></li>
                                                        <li><a href="#"><span>Marketing Campaign Integration</span></a>
                                                        </li>
                                                    </ul>
                                                </li> -->


                                            </ul>
                                        </li>
                                    </ul>
                                </li>
                                <li><a href="<?= base_url ?>./?p=Career">Career</a></li>
                                <li><a href="<?= base_url ?>./?p=Contact"><span>Contact</span></a></li>
                            </ul>
                        </nav>
                    </div>
                    <div class="col-lg-3 d-flex justify-content-end">
                        <ul class="header-action-items">

                            <!--<li class="single-item mr-2">-->
                            <!--    <a href="#" class="item-btn btn-fill btn-light get-quote-btn">Get a Quote</a>-->
                            <!--</li>-->

                            <li class="single-item">
                                <button type="button" class="offcanvas-menu-btn menu-status-open">
                                    <span class="menu-btn-icon">
                                        <span></span>
                                        <span></span>
                                        <span></span>
                                    </span>
                                </button>
                            </li>

                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
</header>