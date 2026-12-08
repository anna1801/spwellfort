<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>

    <header class="header header-layout3" id="site-header">
        <div class="header-topbar">
            <div class="container-fluid">
                <div class="row align-items-center">
                    <div class="col-12">
                        <div class="d-flex align-items-center justify-content-between">
                            <ul class="contact__list d-flex flex-wrap align-items-center list-unstyled mb-0">
                                <li>
                                    <button class="miniPopup-emergency-trigger" type="button">24/7 Emergency</button>
                                    <div id="miniPopup-emergency" class="miniPopup miniPopup-emergency text-center">
                                        <div class="emergency__icon">
                                            <i class="icon-call3"></i>
                                        </div>
                                        <a href="tel:+918138002011" class="phone__number">
                                            <i class="icon-phone"></i> <span>+91 81380 02011</span>
                                        </a>
                                        <p>Please feel free to contact our friendly reception staff with any general or medical enquiry.
                                        </p>
                                        <a href="appointment.html" class="btn btn__secondary btn__link btn__block">
                                            <span>Make Appointment</span> <i class="icon-arrow-right"></i>
                                        </a>
                                    </div>
                                    <!-- /.miniPopup-emergency -->
                                </li>
                                <li>
                                    <i class="icon-phone"></i><a href="tel:+5565454117">Emergency Line: 0471-4567890 / 0471-3102102</a>
                                </li>
                                <li>
                                    <i class="icon-location"></i><a href="#">SP Well Fort, Ashramam Lane, Sasthamangalam</a>
                                </li>
                                <!--<li>-->
                                <!--    <i class="icon-clock"></i><a href="contact-us.html">Mon - Fri: 8:00 am - 7:00 pm</a>-->
                                <!--</li>-->
                            </ul>
                            <!-- /.contact__list -->
                            <div class="d-flex">
                                <ul class="social-icons list-unstyled mb-0 mr-30">
                                    <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                                    <li><a href="#"><i class="fab fa-instagram"></i></a></li>
                                    <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                                </ul>
                                <!-- /.social-icons -->

                            </div>
                        </div>
                    </div>
                    <!-- /.col-12 -->
                </div>
                <!-- /.row -->
            </div>
            <!-- /.container -->
        </div>
        <!-- /.header-top -->
        <!-- /.header-top -->
        <nav class="navbar navbar-expand-lg sticky-navbar">
            <div class="container-fluid">
                <a class="navbar-brand" href="index.html">
                    <img src="assets/images/logo/logo-light.png" class="logo-light" alt="logo">
                    <img src="assets/images/logo/logo-dark.png" class="logo-dark" alt="logo">
                </a>
                <button class="navbar-toggler" type="button">
        <span class="menu-lines"><span></span></span>
        </button>
                <div class="collapse navbar-collapse" id="mainNavigation">
                    <ul class="navbar-nav mr-auto">
                        <li class="nav__item">
                            <a href="#" class="nav__item-link active">Home</a>
                        </li>
                        <!-- /.nav-item -->
                        <li class="nav__item">
                            <a href="#" class="nav__item-link">About</a>
                        </li>

                        <!-- /.nav-item -->
                        <li class="nav__item has-dropdown">
                            <a href="#" data-toggle="dropdown" class="dropdown-toggle nav__item-link">Center of Excellence</a>
                            <ul class="dropdown-menu">
                                <li class="nav__item">
                                    <a href="departments.html" class="nav__item-link">Orthopedic And Sports Medicine </a>
                                </li>
                                <!-- /.nav-item -->
                                <li class="nav__item">
                                    <a href="departments-single.html" class="nav__item-link">Robotic, Laparoscopic & General Surgery</a>
                                </li>

                                <li class="nav__item">
                                    <a href="departments.html" class="nav__item-link">Ent & Laryngology </a>
                                </li>
                                <!-- /.nav-item -->
                                <li class="nav__item">
                                    <a href="departments-single.html" class="nav__item-link">Urology</a>
                                </li>
                                <!-- /.nav-item -->
                            </ul>
                            <!-- /.dropdown-menu -->
                        </li>
                        <!-- /.nav-item -->
                        <li class="nav__item has-dropdown">
                            <a href="#" class="nav__item-link">Doctor</a>
                        </li>
                        <!--<li class="nav__item has-dropdown">-->
                        <!--    <a href="#" class="nav__item-link">Health Packages</a>-->
                        <!--</li>-->
                        <li class="nav__item has-dropdown">
                            <a href="#" class="nav__item-link">Home Care</a>
                        </li>
                        <!-- /.nav-item -->
                        <li class="nav__item">
                            <a href="contact-us.html" class="nav__item-link">Contact</a>
                        </li>
                        <!-- /.nav-item -->
                    </ul>
                    <!-- /.navbar-nav -->
                    <button class="close-mobile-menu d-block d-lg-none"><i class="fas fa-times"></i></button>
                </div>
                <!-- /.navbar-collapse -->
                <!-- <button class="action__btn-search"><i class="fa fa-search"></i></button> -->
                <div class="d-none d-xl-flex align-items-center position-relative ml-30">
                    <a href="appointment.html" class="btn btn__primary btn__rounded ml-30">
                        <i class="icon-calendar"></i>
                        <span>Appointment</span>
                    </a>
                </div>
            </div>
            <!-- /.container -->
        </nav>
        
        
        
        <!-- /.navabr -->
    </header>

    <main class="wrapper">
