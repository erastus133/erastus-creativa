<!DOCTYPE HTML>
<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Services &mdash; Creativa Studio</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Creative services from Creativa Studio" />
    <meta name="keywords"
        content="free website templates, free html5, free template, free bootstrap, free website template, html5, css3, mobile first, responsive" />
    <meta name="author" content="Creativa Studio" />

    <!--
 //////////////////////////////////////////////////////

 FREE HTML5 TEMPLATE
 DESIGNED & DEVELOPED by FreeHTML5.co

 Website: 		http://freehtml5.co/
 Email: 			info@freehtml5.co
 Twitter: 		http://twitter.com/fh5co
 Facebook: 		https://www.facebook.com/fh5co

 //////////////////////////////////////////////////////
 -->

    <!-- Facebook and Twitter integration -->
    <meta property="og:title" content="" />
    <meta property="og:image" content="" />
    <meta property="og:url" content="" />
    <meta property="og:site_name" content="" />
    <meta property="og:description" content="" />
    <meta name="twitter:title" content="" />
    <meta name="twitter:image" content="" />
    <meta name="twitter:url" content="" />
    <meta name="twitter:card" content="" />

    <link href="https://fonts.googleapis.com/css?family=Cormorant+Garamond:300,300i,400,400i,500,600i,700"
        rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Satisfy" rel="stylesheet">

    <!-- Animate.css -->
    <link rel="stylesheet" href="{{ asset('assets-admin/css/animate.css') }}">
    <!-- Icomoon Icon Fonts-->
    <link rel="stylesheet" href="{{ asset('assets-admin/css/icomoon.css') }}">
    <!-- Bootstrap  -->
    <link rel="stylesheet" href="{{ asset('assets-admin/css/bootstrap.css') }}">
    <!-- Flexslider  -->
    <link rel="stylesheet" href="{{ asset('assets-admin/css/flexslider.css') }}">

    <!-- Theme style  -->
    <link rel="stylesheet" href="{{ asset('assets-admin/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets-admin/css/admin-monochrome.css') }}">

    <!-- Modernizr JS -->
    <script src="{{ asset('assets-admin/js/modernizr-2.6.2.min.js') }}"></script>
    <!-- FOR IE9 below -->
    <!--[if lt IE 9]>
 <script src="{{ asset('assets-admin/js/respond.min.js') }}"></script>
 <![endif]-->

</head>

<body class="admin-theme">

    <div class="fh5co-loader"></div>

    <div id="page">
        <nav class="fh5co-nav" role="navigation">
            <!-- <div class="top-menu"> -->
            <div class="container">
                <div class="row">
                    <div class="col-xs-12 text-center logo-wrap">
                        <div id="fh5co-logo"><a href="{{ route('dashboard') }}">Creativa Studio<span>.</span></a></div>
                    </div>
                    <div class="col-xs-12 text-center menu-1 menu-wrap">
                        <ul>
                            <li><a href="{{ route('dashboard') }}">Home</a></li>
                            <li class="active"><a href="{{ route('admin.menu') }}">Menu</a></li>
                            <li class="has-dropdown">
                                <a href="#">Portfolio</a>
                                <ul class="dropdown">
                                    <li><a href="#">Branding</a></li>
                                    <li><a href="#">Illustration</a></li>
                                    <li><a href="#">UI/UX Design</a></li>
                                </ul>
                            </li>
                            <li><a href="{{ route('admin.booking') }}">Booking Now</a></li>
                            <li><a href="{{ route('admin.about') }}">About</a></li>
                            <li><a href="{{ route('admin.portofolio.index') }}">Portofolio</a></li>
                            <li><a href="{{ route('admin.layanan.index') }}">Layanan</a></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                                    @csrf
                                    <button type="submit" class="fh5co-nav-logout">Logout</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>

            </div>
            <!-- </div> -->
        </nav>

        <header id="fh5co-header" class="fh5co-cover js-fullheight" role="banner"
            style="background-image: url('{{ asset('assets-admin/images/admin.jpg') }}');" data-stellar-background-ratio="0.5">
            <div class="overlay"></div>
            <div class="container">
                <div class="row">
                    <div class="col-md-12 text-center">
                        <div class="display-t js-fullheight">
                            <div class="display-tc js-fullheight animate-box" data-animate-effect="fadeIn">
                                <h1>Explore Our Creative Services</h1>
                                <h2>Creative Design &amp; Illustration</h2>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <div id="fh5co-featured-menu" class="fh5co-section">
            <div class="container">
                <div class="row">
                    <div class="col-md-12 fh5co-heading animate-box">
                        <h2>Our Creative Services</h2>
                        <div class="row">
                            <div class="col-md-6">
                                <p>We bring visual ideas to life through branding, graphic design, UI/UX, and
                                    illustration. Each service is tailored to your project's goals and character.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3 col-sm-6 col-xs-6 col-xxs-12 fh5co-item-wrap">
                        <div class="fh5co-item animate-box">
                            <img src="{{ asset('assets-admin/images/gallery_1.jpeg') }}" class="img-responsive"
                                alt="Creativa Studio portfolio example">
                            <h3>Branding &amp; Identity</h3>
                            <span class="fh5co-price">Branding</span>
                            <p>A cohesive logo and visual identity system that makes your brand recognizable and
                                memorable.</p>
                        </div>
                        <div class="fh5co-item animate-box">
                            <img src="{{ asset('assets-admin/images/gallery_2.jpeg') }}" class="img-responsive"
                                alt="Creativa Studio portfolio example">
                            <h3>Social Media Design</h3>
                            <span class="fh5co-price">Digital</span>
                            <p>Engaging visual content that reflects your brand character across digital channels.</p>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6 col-xs-6 col-xxs-12 fh5co-item-wrap">
                        <div class="fh5co-item margin_top animate-box">
                            <img src="{{ asset('assets-admin/images/gallery_3.jpeg') }}" class="img-responsive"
                                alt="Creativa Studio portfolio example">
                            <h3>Digital Illustration</h3>
                            <span class="fh5co-price">Illustration</span>
                            <p>Original illustrations that strengthen the story, character, and visual message of your
                                project.</p>
                        </div>
                        <div class="fh5co-item animate-box">
                            <img src="{{ asset('assets-admin/images/gallery_4.jpeg') }}" class="img-responsive"
                                alt="Creativa Studio portfolio example">
                            <h3>UI/UX Design</h3>
                            <span class="fh5co-price">UI/UX</span>
                            <p>Digital interfaces and user flows designed to be clear, accessible, and easy to use.</p>
                        </div>
                    </div>
                    <div class="clearfix visible-sm-block visible-xs-block"></div>
                    <div class="col-md-3 col-sm-6 col-xs-6 col-xxs-12 fh5co-item-wrap">
                        <div class="fh5co-item animate-box">
                            <img src="{{ asset('assets-admin/images/gallery_5.jpeg') }}" class="img-responsive"
                                alt="Creativa Studio portfolio example">
                            <h3>Graphic Design</h3>
                            <span class="fh5co-price">Graphic Design</span>
                            <p>Visual assets that consistently support your brand's communication and promotion.</p>
                        </div>
                        <div class="fh5co-item animate-box">
                            <img src="{{ asset('assets-admin/images/gallery_6.jpeg') }}" class="img-responsive"
                                alt="Creativa Studio portfolio example">
                            <h3>Packaging Design</h3>
                            <span class="fh5co-price">Packaging</span>
                            <p>Attractive, informative packaging that brings out your product's value and character.</p>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6 col-xs-6 col-xxs-12 fh5co-item-wrap">
                        <div class="fh5co-item margin_top animate-box">
                            <img src="{{ asset('assets-admin/images/gallery_7.jpeg') }}" class="img-responsive"
                                alt="Creativa Studio portfolio example">
                            <h3>Editorial Illustration</h3>
                            <span class="fh5co-price">Illustration</span>
                            <p>Illustrations for articles, publications, and a wide range of creative communication
                                materials.</p>
                        </div>
                        <div class="fh5co-item animate-box">
                            <img src="{{ asset('assets-admin/images/gallery_8.jpeg') }}" class="img-responsive"
                                alt="Creativa Studio portfolio example">
                            <h3>Promotional Design</h3>
                            <span class="fh5co-price">Promotion</span>
                            <p>Clear, engaging promotional materials that help communicate your brand's message.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div id="fh5co-featured-testimony" class="fh5co-section">
            <div class="container">
                <div class="row">
                    <div class="col-md-12 fh5co-heading animate-box">
                        <h2>Client Stories</h2>
                        <div class="row">
                            <div class="col-md-6">
                                <p>We believe the best work comes from collaboration and a deep understanding of each
                                    client's needs.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-5 animate-box img-to-responsive">
                        <img src="{{ asset('assets-admin/images/person_1.jpg') }}" alt="">
                    </div>
                    <div class="col-md-7 animate-box">
                        <blockquote>
                            <p>&ldquo;Open collaboration helps every idea grow into a visual solution that reflects the
                                needs and character of the brand.&rdquo;</p>
                            <p class="author"><cite>&mdash; The Creativa Studio Approach</cite></p>
                        </blockquote>
                    </div>
                </div>
            </div>
        </div>


        <div id="fh5co-started" class="fh5co-section animate-box" style="background-image: url('{{ asset('assets-admin/images/hero_1.jpg') }}');"
            data-stellar-background-ratio="0.5">
            <div class="overlay"></div>
            <div class="container">
                <div class="row animate-box">
                    <div class="col-md-8 col-md-offset-2 text-center fh5co-heading">
                        <h2>Have an Idea for Your Project?</h2>
                        <p>Tell us about your design or illustration needs. We are ready to help shape your idea into
                            the right visual solution.</p>
                        <p><a href="{{ route('admin.layanan.index') }}" class="btn btn-primary btn-outline">Manage Services</a></p>
                    </div>
                </div>
            </div>
        </div>

        <footer id="fh5co-footer" role="contentinfo" class="fh5co-section">
            <div class="container">
                <div class="row row-pb-md">
                    <div class="col-md-4 fh5co-widget">
                        <h4>Creativa Studio</h4>
                        <p>A creative studio for graphic design, branding, UI/UX, and illustration, bringing your ideas
                            to life with purpose.</p>
                    </div>
                    <div class="col-md-2 col-md-push-1 fh5co-widget">
                        <h4>Links</h4>
                        <ul class="fh5co-footer-links">
                            <li><a href="{{ route('dashboard') }}">Home</a></li>
                            <li><a href="#">Portfolio</a></li>
                            <li><a href="#">Services</a></li>
                            <li><a href="#">About Us</a></li>
                        </ul>
                    </div>

                    <div class="col-md-2 col-md-push-1 fh5co-widget">
                        <h4>Categories</h4>
                        <ul class="fh5co-footer-links">
                            <li><a href="#">Branding</a></li>
                            <li><a href="#">UI/UX Design</a></li>
                            <li><a href="#">Illustration</a></li>
                            <li><a href="#">Graphic Design</a></li>
                            <li><a href="#">Digital Assets</a></li>
                        </ul>
                    </div>

                    <div class="col-md-4 col-md-push-1 fh5co-widget">
                        <h4>Contact Information</h4>
                        <ul class="fh5co-footer-links">
                            <li>Creativa Studio</li>
                            <li>Creative Portfolio &amp; Services</li>
                            <li>Graphic Design, Branding, UI/UX &amp; Illustration</li>
                        </ul>
                    </div>

                </div>

                <div class="row copyright">
                    <div class="col-md-12 text-center">
                        <p>
                            <small class="block">&copy; {{ date('Y') }} Creativa Studio. All Rights Reserved.</small>
                        </p>
                        <p>
                        <ul class="fh5co-social-icons">
                            <li><a href="#"><i class="icon-twitter2"></i></a></li>
                            <li><a href="#"><i class="icon-facebook2"></i></a></li>
                            <li><a href="#"><i class="icon-linkedin2"></i></a></li>
                            <li><a href="#"><i class="icon-dribbble2"></i></a></li>
                        </ul>
                        </p>
                    </div>
                </div>

            </div>
        </footer>
    </div>

    <div class="gototop js-top">
        <a href="#" class="js-gotop"><i class="icon-arrow-up22"></i></a>
    </div>

    <!-- jQuery -->
    <script src="{{ asset('assets-admin/js/jquery.min.js') }}"></script>
    <!-- jQuery Easing -->
    <script src="{{ asset('assets-admin/js/jquery.easing.1.3.js') }}"></script>
    <!-- Bootstrap -->
    <script src="{{ asset('assets-admin/js/bootstrap.min.js') }}"></script>
    <!-- Waypoints -->
    <script src="{{ asset('assets-admin/js/jquery.waypoints.min.js') }}"></script>
    <!-- Waypoints -->
    <script src="{{ asset('assets-admin/js/jquery.stellar.min.js') }}"></script>
    <!-- Flexslider -->
    <script src="{{ asset('assets-admin/js/jquery.flexslider-min.js') }}"></script>
    <!-- Main -->
    <script src="{{ asset('assets-admin/js/main.js') }}"></script>

</body>

</html>
