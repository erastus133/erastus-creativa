<!DOCTYPE HTML>
<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Manage Services &mdash; Creativa Studio</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Manage Creativa Studio design and illustration services." />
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

    <!-- Modernizr JS -->
    <script src="{{ asset('assets-admin/js/modernizr-2.6.2.min.js') }}"></script>
    <!-- FOR IE9 below -->
    <!--[if lt IE 9]>
 <script src="{{ asset('assets-admin/js/respond.min.js') }}"></script>
 <![endif]-->

</head>

<body>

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
                            <li><a href="{{ route('admin.about') }}">About</a></li>
                            <li class="active"><a href="{{ route('admin.layanan.index') }}">Layanan</a></li>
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
                                <h1>@yield('layanan_header_title', 'Manage Creative Services')</h1>
                                <h2>@yield('layanan_header_subtitle', 'Design and illustration offerings by Creativa Studio')</h2>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>


        <div id="fh5co-services" class="fh5co-section animate-box">
            <div class="container">
                <div class="row animate-box">
                    <div class="col-md-8 col-md-offset-2 text-center fh5co-heading">
                        <h2>@yield('layanan_section_title', 'Creativa Studio Services')</h2>
                        <p>@yield('layanan_section_description', 'Manage the services offered by Creativa Studio, including their category, starting price, and availability.')</p>
                    </div>
                </div>

                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                @section('layanan_content')
                    <div class="row">
                        <div class="col-md-12">
                            <p><a href="{{ route('admin.layanan.create') }}" class="btn btn-primary btn-outline">Add Service</a></p>
                            <div class="table-responsive" style="background: #1a1a1a; padding: 25px; border-radius: 8px; border: 1px solid #333;">
                                <table class="table" style="color: #ddd; margin-bottom: 0;">
                                    <thead>
                                        <tr style="border-bottom: 2px solid #ff6b6b; color: #fff;">
                                            <th style="padding: 12px;">No.</th>
                                            <th style="padding: 12px;">Service</th>
                                            <th style="padding: 12px;">Category</th>
                                            <th style="padding: 12px;">Description</th>
                                            <th style="padding: 12px;">Starting Price</th>
                                            <th style="padding: 12px;">Status</th>
                                            <th style="padding: 12px;">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($layanans as $key => $layanan)
                                            <tr style="border-bottom: 1px solid #2a2a2a;">
                                                <td style="padding: 12px;">{{ $key + 1 }}</td>
                                                <td style="padding: 12px; color: #ff6b6b;"><strong>{{ $layanan->nama_layanan }}</strong></td>
                                                <td style="padding: 12px;">{{ $layanan->kategori }}</td>
                                                <td style="padding: 12px; max-width: 300px; word-wrap: break-word;">{{ $layanan->deskripsi }}</td>
                                                <td style="padding: 12px;">{{ $layanan->harga_mulai === null ? 'Contact for pricing' : 'Rp '.number_format((float) $layanan->harga_mulai, 0, ',', '.') }}</td>
                                                <td style="padding: 12px;">{{ $layanan->status }}</td>
                                                <td style="padding: 12px; white-space: nowrap;">
                                                    <a href="{{ route('admin.layanan.edit', $layanan) }}" class="btn btn-primary btn-sm">Edit</a>
                                                    <form action="{{ route('admin.layanan.destroy', $layanan) }}" method="POST" style="display: inline;" onsubmit="return confirm('Delete this service?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="7" class="text-center" style="color: #777; padding: 40px 0; font-style: italic;">No services have been added yet.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    @show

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
                            <li>Manage the services offered by Creativa Studio.</li>
                            <li><a href="{{ route('admin.booking') }}">View client bookings</a></li>
                            <li><a href="{{ route('admin.layanan.index') }}">Service catalogue</a></li>
                        </ul>
                    </div>

                </div>

                <div class="row copyright">
                    <div class="col-md-12 text-center">
                        <p>
                                <small class="block">&copy; {{ date('Y') }} Creativa Studio. All rights reserved.</small>
                                <small class="block">Creative services managed by Creativa Studio.</small>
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
