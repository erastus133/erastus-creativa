<!DOCTYPE HTML>
<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Creativa Studio &mdash; Creative Portfolio &amp; Services</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description"
        content="Creativa Studio portfolio and services in graphic design, branding, UI/UX, and illustration." />
    <meta name="keywords" content="Creativa Studio, graphic design, branding, UI/UX, illustration" />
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
            <div class="container">
                <div class="row">
                    <div class="col-xs-12 text-center logo-wrap">
                        <div id="fh5co-logo"><a href="{{ route('dashboard') }}">Creativa Studio<span>.</span></a></div>
                    </div>
                    <div class="col-xs-12 text-center menu-1 menu-wrap">
                        <ul>
                            <li class="active"><a href="{{ route('dashboard') }}">Home</a></li>
                            <li><a href="{{ route('admin.menu') }}">Menu</a></li>
                            <li class="has-dropdown">
                                <a href="{{ route('admin.portofolio.index') }}">Portofolio</a>
                                <ul class="dropdown">
                                    <li><a href="#">Branding</a></li>
                                    <li><a href="#">Illustration</a></li>
                                    <li><a href="#">UI/UX Design</a></li>
                                </ul>
                            </li>
                            <li><a href="{{ route('admin.booking') }}">Booking Now</a></li>
                            <li><a href="{{ route('admin.about') }}">About</a></li>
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
        </nav>

        <header id="fh5co-header" class="fh5co-cover js-fullheight" role="banner"
            style="background-image: url('{{ asset('assets-admin/images/admin.jpg') }}');"
            data-stellar-background-ratio="0.5">
            <div class="overlay"></div>
            <div class="container">
                <div class="row">
                    <div class="col-md-12 text-center">
                        <div class="display-t js-fullheight">
                            <div class="display-tc js-fullheight animate-box" data-animate-effect="fadeIn">
                                <h1>Transforming Ideas Into Visual Masterpiece</h1>
                                <h2>High-End Graphic Design & Illustration Service</h2>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <div id="fh5co-about" class="fh5co-section">
            <div class="container">
                <div class="row">
                    <div class="col-md-6 col-md-pull-4 img-wrap animate-box" data-animate-effect="fadeInLeft">
                        <img src="{{ asset('assets-admin/images/logo.png') }}"
                            alt="Creativa Studio graphic design and illustration studio"
                            style="max-width: 736px; height: 414px;">
                    </div>
                    <div class="col-md-5 col-md-push-1 animate-box">
                        <div class="section-heading">
                            <h2>About Creativa</h2>
                            <p>Creativa Studio is a creative studio helping businesses and individuals express their
                                ideas through graphic design and illustration. Every piece begins with understanding
                                each client's needs, character, and communication goals.</p>
                            <p>We create visual solutions from brand identity to digital design through a collaborative
                                process, from concept to completion.</p>
                            <p><a href="#" class="btn btn-primary btn-outline">Get to Know Our Studio</a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div id="fh5co-featured-menu" class="fh5co-section">
            <div class="container">
                <div class="row">
                    <div class="col-md-12 fh5co-heading animate-box">
                        <h2>Featured Portfolio</h2>
                        <div class="row">
                            <div class="col-md-6">
                                <p>Explore selected work in branding, UI/UX design, and illustration. Each project is
                                    built around a visual concept tailored to the client's needs.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3 col-sm-6 col-xs-6 col-xxs-12 fh5co-item-wrap animate-box">
                        <div class="fh5co-item">
                            <img src="{{ asset('assets-admin/images/brand.jpg') }}" class="img-responsive"
                                alt="Creativa Studio portfolio example">
                            <h3>Visual Identity</h3>
                            <span class="fh5co-price">Branding</span>
                            <p>Logos, colors, and graphic elements come together to create a consistent, recognizable
                                brand identity.</p>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6 col-xs-6 col-xxs-12 fh5co-item-wrap animate-box">
                        <div class="fh5co-item margin_top">
                            <img src="{{ asset('assets-admin/images/digital.jpg') }}" class="img-responsive"
                                alt="Creativa Studio portfolio example">
                            <h3>Digital Illustration</h3>
                            <span class="fh5co-price">Illustration</span>
                            <p>Original illustrations bring stories to life, communicate ideas, and strengthen a
                                project's visual character.</p>
                        </div>
                    </div>
                    <div class="clearfix visible-sm-block visible-xs-block"></div>
                    <div class="col-md-3 col-sm-6 col-xs-6 col-xxs-12 fh5co-item-wrap animate-box">
                        <div class="fh5co-item">
                            <img src="{{ asset('assets-admin/images/uiux.jpg') }}" class="img-responsive"
                                alt="Creativa Studio portfolio example">
                            <h3>UI/UX Design</h3>
                            <span class="fh5co-price">UI/UX</span>
                            <p>Digital interfaces and user flows designed to make information clear and experiences
                                easy to use.</p>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6 col-xs-6 col-xxs-12 fh5co-item-wrap animate-box">
                        <div class="fh5co-item margin_top">
                            <img src="{{ asset('assets-admin/images/graphic.jpg') }}" class="img-responsive"
                                alt="Creativa Studio portfolio example">
                            <h3>Graphic Design</h3>
                            <span class="fh5co-price">Graphic Design</span>
                            <p>Visual assets for brand communication and promotion, designed to complement your
                                business identity.</p>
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
                                <p>Collaboration, communication, and understanding each client's needs are essential to
                                    every creative process at Creativa Studio.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-5 animate-box img-to-responsive animate-box" data-animate-effect="fadeInLeft">
                        <img src="{{ asset('assets-admin/images/frank.jpg') }}" alt="">
                    </div>
                    <div class="col-md-7 animate-box" data-animate-effect="fadeInRight">
                        <blockquote>
                            <p>&ldquo;Open collaboration helps every idea grow into a visual solution that reflects the
                                needs and character of the brand.&rdquo;</p>
                            <p class="author"><cite>&mdash; The Creativa Studio Approach</cite></p>
                        </blockquote>
                    </div>
                </div>
            </div>
        </div>

        <div id="fh5co-slider" class="fh5co-section animate-box">
            <div class="container">
                <div class="row">
                    <div class="col-md-6 animate-box">
                        <div class="fh5co-heading">
                            <h2>Ideas <em>&amp;</em> Creative Process</h2>
                            <p>Every project starts by understanding the idea and its goals, then shaping them into a
                                purposeful visual solution with its own character.</p>
                        </div>
                    </div>
                    <div class="col-md-6 col-md-push-1 animate-box">
                        <aside id="fh5co-slider-wrwap">
                            <div class="flexslider">
                                <ul class="slides">
                                    <li style="background-image: url(images/gallery_7.jpeg);">
                                        <div class="overlay-gradient"></div>
                                        <div class="container-fluid">
                                            <div class="row">
                                                <div
                                                    class="col-md-12 col-md-offset-0 col-md-pull-10 slider-text slider-text-bg">
                                                    <div class="slider-text-inner">
                                                        <div class="desc">
                                                            <h2>Branding <em>&amp;</em> Visual Identity</h2>
                                                            <p>Consistent logos, colors, and visual elements help a
                                                                brand stand out and stay memorable.
                                                            </p>
                                                            <p><a href="#"
                                                                    class="btn btn-primary btn-outline">Explore
                                                                    Services</a>
                                                            </p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </li>
                                    <li style="background-image: url(images/gallery_6.jpeg);">
                                        <div class="overlay-gradient"></div>
                                        <div class="container-fluid">
                                            <div class="row">
                                                <div
                                                    class="col-md-12 col-md-offset-0 col-md-pull-10 slider-text slider-text-bg">
                                                    <div class="slider-text-inner">
                                                        <div class="desc">
                                                            <h2><em>UI/UX</em> Design</h2>
                                                            <p>We shape digital experiences with clear information
                                                                structures, intuitive flows, and easy-to-use interfaces.
                                                            </p>
                                                            <p><a href="#"
                                                                    class="btn btn-primary btn-outline">Explore
                                                                    Services</a>
                                                            </p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </li>
                                    <li style="background-image: url(images/gallery_5.jpeg);">
                                        <div class="overlay-gradient"></div>
                                        <div class="container-fluid">
                                            <div class="row">
                                                <div
                                                    class="col-md-12 col-md-offset-0 col-md-pull-10 slider-text slider-text-bg">
                                                    <div class="slider-text-inner">
                                                        <div class="desc">
                                                            <h2><em>Digital</em> Illustration</h2>
                                                            <p>Original illustrations help tell a brand's story and
                                                                communicate its message more expressively.</p>
                                                            <p><a href="#"
                                                                    class="btn btn-primary btn-outline">Explore
                                                                    Services</a>
                                                            </p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </aside>
                    </div>
                </div>
            </div>
        </div>

        <div id="fh5co-blog" class="fh5co-section">
            <div class="container">
                <div class="row animate-box">
                    <div class="col-md-8 col-md-offset-2 text-center fh5co-heading animate-box">
                        <h2>Inspiration &amp; Work</h2>
                        <p>Take a closer look at our creative approach to building visual identities, designing digital
                            experiences, and creating illustrations.</p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4">
                        <div class="fh5co-blog animate-box">
                            <a href="#" class="blog-bg"
                                style="background-image: url(images/gallery_1.jpeg);"></a>
                            <div class="blog-text">
                                <span class="posted_on">Branding</span>
                                <h3><a href="#">Building a Consistent Brand Identity</a></h3>
                                <p>Exploring logos, color palettes, and graphic elements to create a recognizable
                                    visual identity.</p>
                                <ul class="stuff">
                                    <li>Logo</li>
                                    <li>Visual</li>
                                    <li><a href="#">View Work<i class="icon-arrow-right22"></i></a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="fh5co-blog animate-box">
                            <a href="#" class="blog-bg"
                                style="background-image: url(images/gallery_2.jpeg);"></a>
                            <div class="blog-text">
                                <span class="posted_on">UI/UX Design</span>
                                <h3><a href="#">Designing Digital Experiences</a></h3>
                                <p>Clear flows and intuitive interfaces help people understand and use digital products
                                    with ease.</p>
                                <ul class="stuff">
                                    <li>UI</li>
                                    <li>UX</li>
                                    <li><a href="#">View Work<i class="icon-arrow-right22"></i></a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="fh5co-blog animate-box">
                            <a href="#" class="blog-bg"
                                style="background-image: url(images/gallery_3.jpeg);"></a>
                            <div class="blog-text">
                                <span class="posted_on">Illustration</span>
                                <h3><a href="#">Stories Through Illustration</a></h3>
                                <p>Custom illustrations add a personal touch and strengthen a project's visual
                                    message.</p>
                                <ul class="stuff">
                                    <li>Digital</li>
                                    <li>Art</li>
                                    <li><a href="#">View Work<i class="icon-arrow-right22"></i></a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div id="fh5co-started" class="fh5co-section animate-box"
            style="background-image: url('{{ asset('assets-admin/images/hero_1.jpg') }}');"
            data-stellar-background-ratio="0.5">
            <div class="overlay"></div>
            <div class="container">
                <div class="row animate-box">
                    <div class="col-md-8 col-md-offset-2 text-center fh5co-heading">
                        <h2>Have a Creative Project?</h2>
                        <p>Tell us about your design needs. Let's turn your idea into visual work that reflects your
                            goals and brand character.</p>
                        <p><a href="#" class="btn btn-primary btn-outline">Start a Collaboration</a></p>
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
                            <li><a href="#">Home</a></li>
                            <li><a href="{{ route('admin.about') }}">About</a></li>
                            <li><a href="#">Services</a></li>
                            <li><a href="#">Portfolio</a></li>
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
                            <small class="block">&copy; {{ date('Y') }} Creativa Studio. All Rights
                                Reserved.</small>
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

    {{-- js  --}}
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
