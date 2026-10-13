<!DOCTYPE HTML>
<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>About Creativa Studio &mdash; Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="About Creativa Studio and its creative process." />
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
                            <li><a href="{{ route('admin.menu') }}">Menu</a></li>
                            <li class="has-dropdown">
                                <a href="{{ route('admin.menu') }}">Portfolio</a>
                                <ul class="dropdown">
                                    <li><a href="{{ route('admin.menu') }}">Branding</a></li>
                                    <li><a href="{{ route('admin.menu') }}">Illustration</a></li>
                                    <li><a href="{{ route('admin.menu') }}">UI/UX Design</a></li>
                                </ul>
                            </li>
                            <li><a href="{{ route('admin.booking') }}">Bookings</a></li>
                            <li class="active"><a href="{{ route('admin.about') }}">About</a></li>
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
            style="background-image: url('{{ asset('assets-admin/images/hero_1.jpg') }}');" data-stellar-background-ratio="0.5">
            <div class="overlay"></div>
            <div class="container">
                <div class="row">
                    <div class="col-md-12 text-center">
                        <div class="display-t js-fullheight">
                            <div class="display-tc js-fullheight animate-box" data-animate-effect="fadeIn">
                                <h1>About Creativa Studio</h1>
                                <h2>A creative partner for meaningful visual communication</h2>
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
                        <img src="{{ asset('assets-admin/images/hero_1.jpg') }}" alt="Creativa Studio design workspace">
                    </div>
                    <div class="col-md-5 col-md-push-1 animate-box">
                        <div class="section-heading">
                            <h2>Our Studio</h2>
                            <p>Creativa Studio helps businesses and individuals turn ideas into clear, distinctive
                                visual identities. Our work spans branding, graphic design, UI/UX, and illustration,
                                shaped around each project's goals and audience.</p>
                            <p>We work collaboratively from discovery and concept development through refinement and
                                delivery, keeping communication open at every stage.</p>
                            <p><a href="#fh5co-timeline" class="btn btn-primary btn-outline">How We Work</a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div id="fh5co-timeline">
            <div class="container">
                <div class="row">
                    <div class="col-md-12 col-md-offset-0">
                        <ul class="timeline animate-box">
                            <li class="timeline-heading text-center animate-box">
                                <div>
                                    <h3>Our Creative Process</h3>
                                </div>
                            </li>
                            <li class="animate-box timeline-unverted">
                                <div class="timeline-badge"><i class="icon-genius"></i></div>
                                <div class="timeline-panel">
                                    <div class="timeline-heading">
                                        <h3 class="timeline-title">Understand the Brief</h3>

                                    </div>
                                    <div class="timeline-body">
                                        <p>We learn about the client's goals, audience, preferences, and project
                                            requirements before exploring visual directions.</p>
                                    </div>
                                </div>
                            </li>
                            <li class="timeline-inverted animate-box">
                                <div class="timeline-badge"><i class="icon-genius"></i></div>
                                <div class="timeline-panel">
                                    <div class="timeline-heading">
                                        <h3 class="timeline-title">Explore Concepts</h3>
                                    </div>
                                    <div class="timeline-body">
                                        <p>Ideas are translated into considered concepts that give the project a
                                            distinct and purposeful visual foundation.</p>
                                    </div>
                                </div>
                            </li>
                            <li class="animate-box timeline-unverted">
                                <div class="timeline-badge"><i class="icon-genius"></i></div>
                                <div class="timeline-panel">
                                    <div class="timeline-heading">
                                        <h3 class="timeline-title">Build the Visual System</h3>
                                    </div>
                                    <div class="timeline-body">
                                        <p>We develop the selected direction into cohesive design elements, artwork,
                                            or digital experiences.</p>
                                    </div>
                                </div>
                            </li>

                            <br>
                            <li class="timeline-heading text-center animate-box">
                                <div>
                                    <h3>From Refinement to Delivery</h3>
                                </div>
                            </li>
                            <li class="timeline-inverted animate-box">
                                <div class="timeline-badge"><i class="icon-genius"></i></div>
                                <div class="timeline-panel">
                                    <div class="timeline-heading">
                                        <h3 class="timeline-title">Review Together</h3>
                                    </div>
                                    <div class="timeline-body">
                                        <p>Client feedback guides focused refinements so the final work stays aligned
                                            with the brief and intended audience.</p>
                                    </div>
                                </div>
                            </li>
                            <li class="animate-box timeline-unverted">
                                <div class="timeline-badge"><i class="icon-genius"></i></div>
                                <div class="timeline-panel">
                                    <div class="timeline-heading">
                                        <h3 class="timeline-title">Prepare Final Assets</h3>
                                    </div>
                                    <div class="timeline-body">
                                        <p>Approved work is organized and prepared in the formats needed for print,
                                            digital use, or handoff.</p>
                                    </div>
                                </div>
                            </li>
                            <li class="timeline-inverted animate-box">
                                <div class="timeline-badge"><i class="icon-genius"></i></div>
                                <div class="timeline-panel">
                                    <div class="timeline-heading">
                                        <h3 class="timeline-title">Deliver the Project</h3>
                                    </div>
                                    <div class="timeline-body">
                                        <p>We share the final files and clarify the practical details needed to put
                                            the creative work into use.</p>
                                    </div>
                                </div>
                            </li>
                            <li class="animate-box timeline-unverted">
                                <div class="timeline-badge"><i class="icon-genius"></i></div>
                                <div class="timeline-panel">
                                    <div class="timeline-heading">
                                        <h3 class="timeline-title">Keep the Conversation Open</h3>
                                    </div>
                                    <div class="timeline-body">
                                        <p>We value lasting creative partnerships and clear communication beyond the
                                            final delivery.</p>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <div id="fh5co-featured-testimony" class="fh5co-section">
            <div class="container">
                <div class="row">
                    <div class="col-md-12 fh5co-heading">
                        <h2>What Guides Our Work</h2>
                        <div class="row">
                            <div class="col-md-6">
                                <p>Thoughtful design begins with listening. We bring care, curiosity, and collaboration
                                    to every project, from the first conversation to the final handoff.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-5 animate-box img-to-responsive">
                        <img src="{{ asset('assets-admin/images/person_1.jpg') }}" alt="Creativa Studio creative team">
                    </div>
                    <div class="col-md-7 animate-box">
                        <blockquote>
                            <p>&ldquo;The best visual work comes from a shared understanding of the idea and the
                                people it is meant to reach.&rdquo;</p>
                            <p class="author"><cite>&mdash; Creativa Studio</cite></p>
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
                        <h2>Have a Creative Project?</h2>
                        <p>Tell us what you are hoping to create. Explore our services and start shaping a visual
                            solution that fits your goals.</p>
                        <p><a href="{{ route('admin.booking') }}" class="btn btn-primary btn-outline">View Bookings</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <footer id="fh5co-footer" role="contentinfo" class="fh5co-section">
            <div class="container">
                <div class="row row-pb-md">
                    <div class="col-md-4 fh5co-widget">
                        <h4>Creativa Studio</h4>
                        <p>Creative services in branding, graphic design, UI/UX, and illustration.</p>
                    </div>
                    <div class="col-md-2 col-md-push-1 fh5co-widget">
                        <h4>Links</h4>
                        <ul class="fh5co-footer-links">
                            <li><a href="{{ route('dashboard') }}">Home</a></li>
                            <li><a href="{{ route('admin.menu') }}">Portfolio</a></li>
                            <li><a href="{{ route('admin.layanan.index') }}">Services</a></li>
                            <li><a href="{{ route('admin.about') }}">About</a></li>
                        </ul>
                    </div>

                    <div class="col-md-2 col-md-push-1 fh5co-widget">
                        <h4>Categories</h4>
                        <ul class="fh5co-footer-links">
                            <li><a href="{{ route('admin.layanan.index') }}">Branding &amp; Identity</a></li>
                            <li><a href="{{ route('admin.layanan.index') }}">Graphic Design</a></li>
                            <li><a href="{{ route('admin.layanan.index') }}">UI/UX Design</a></li>
                            <li><a href="{{ route('admin.layanan.index') }}">Illustration</a></li>
                            <li><a href="{{ route('admin.layanan.index') }}">Packaging</a></li>
                        </ul>
                    </div>

                    <div class="col-md-4 col-md-push-1 fh5co-widget">
                        <h4>Studio Management</h4>
                        <ul class="fh5co-footer-links">
                            <li>Manage the studio's creative services and client projects.</li>
                            <li><a href="{{ route('admin.layanan.index') }}">Manage services</a></li>
                            <li><a href="{{ route('admin.booking') }}">Manage bookings</a></li>
                        </ul>
                    </div>

                </div>

                <div class="row copyright">
                    <div class="col-md-12 text-center">
                        <p>
                                <small class="block">&copy; {{ date('Y') }} Creativa Studio. All rights reserved.</small>
                                <small class="block">Creative design and illustration services by Creativa Studio.</small>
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
