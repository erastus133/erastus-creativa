<!DOCTYPE HTML>
<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Manage Portfolio &mdash; Creativa Studio</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Manage Creativa Studio portfolio works." />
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
    <style>
        .portfolio-admin .fh5co-heading h2 {
            color: #fff;
        }

        .portfolio-admin .fh5co-heading p {
            color: rgba(255, 255, 255, 0.76);
        }

        .portfolio-admin .fh5co-gallery_item {
            margin-bottom: 30px;
        }

        .portfolio-admin .fh5co-bg-img {
            height: 260px;
            border-radius: 4px;
            overflow: hidden;
        }

        .portfolio-admin .portfolio-caption {
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            padding: 14px 16px;
            background: linear-gradient(to top, rgba(0, 0, 0, 0.82), rgba(0, 0, 0, 0));
            color: #fff;
        }

        .portfolio-admin .portfolio-caption h3 {
            margin: 0 0 4px;
            font-size: 18px;
            color: #fff;
        }

        .portfolio-admin .portfolio-caption span {
            font-size: 13px;
            color: rgba(255, 255, 255, 0.72);
        }

        .portfolio-admin .portfolio-form .form-control {
            height: 46px;
            padding: 10px 12px;
            font-family: inherit;
            font-size: 15px;
            font-weight: 400;
        }

        .portfolio-admin .portfolio-form textarea.form-control {
            height: auto;
            min-height: 130px;
        }

        .portfolio-admin .portfolio-form input[type="file"].form-control {
            height: auto;
            padding: 8px 12px;
        }

        .portfolio-admin .portfolio-form select option {
            color: #222;
        }

        .portfolio-admin .portfolio-help {
            display: block;
            margin-top: 7px;
            color: rgba(255, 255, 255, 0.62);
            font-size: 13px;
        }

        .portfolio-admin .portfolio-preview {
            display: block;
            max-width: 100%;
            max-height: 260px;
            margin-top: 12px;
            border-radius: 4px;
            border: 1px solid #333;
        }

        .portfolio-admin .portfolio-thumb {
            width: 72px;
            height: 54px;
            object-fit: cover;
            border-radius: 3px;
        }

        .portfolio-admin .portfolio-actions {
            display: flex;
            gap: 6px;
            align-items: center;
        }

        .portfolio-admin .portfolio-actions .btn {
            min-width: 62px;
            padding: 5px 9px;
        }
    </style>
    <link rel="stylesheet" href="{{ asset('assets-admin/css/admin-monochrome.css') }}">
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
                            <li class="active"><a href="{{ route('admin.portofolio.index') }}">Portofolio</a></li>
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
            <!-- </div> -->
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
                                <h1>@yield('portofolio_header_title', 'Manage Our Portofolio')</h1>
                                <h2>@yield('portofolio_header_subtitle', 'Showcase of branding, UI/UX, and illustration works by Creativa Studio')</h2>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>


        <div id="fh5co-gallery" class="fh5co-section portfolio-admin">
            <div class="container">
                <div class="row">
                    <div class="col-md-12 fh5co-heading animate-box">
                        <h2>@yield('portofolio_section_title', 'Portofolio Works')</h2>
                        <div class="row">
                            <div class="col-md-6">
                                <p>@yield('portofolio_section_description', 'Manage the works displayed in the Creativa Studio gallery, including their category, client, and project image.')</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-12">
                        @if (session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif

                        {{-- ===== TAMBAHAN ===== --}}
                        @if (session('error'))
                            <div class="alert alert-danger">{{ session('error') }}</div>
                        @endif
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul style="margin:0; padding-left:18px;">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        @section('portofolio_content')
                            <p><a href="{{ route('admin.portofolio.create') }}" class="btn btn-primary btn-outline">Add
                                    Portofolio Work</a></p>

                            <div class="row">
                                @forelse ($portofolios as $item)
                                    <div class="col-md-4 col-sm-6 fh5co-gallery_item">
                                        <div class="fh5co-bg-img"
                                            style="background-image: url('{{ $item->gambar_url }}');"
                                            data-trigger="zoomerang">
                                            <div class="portfolio-caption">
                                                <h3>{{ $item->judul }}</h3>
                                                <span>
                                                    {{ $item->kategori }}
                                                    @if ($item->tahun)
                                                        &middot; {{ $item->tahun }}
                                                    @endif
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="col-md-12">
                                        <p>No portfolio works have been added yet.</p>
                                    </div>
                                @endforelse
                            </div>

                            <div class="table-responsive"
                                style="background: #1a1a1a; padding: 25px; border-radius: 8px; border: 1px solid #333;">
                                <table class="table" style="color: #ddd; margin-bottom: 0;">
                                    <thead>
                                        <tr style="border-bottom: 2px solid #ff6b6b; color: #fff;">
                                            <th style="padding: 12px;">No.</th>
                                            <th style="padding: 12px;">Image</th>
                                            <th style="padding: 12px;">Title</th>
                                            <th style="padding: 12px;">Category</th>
                                            <th style="padding: 12px;">Client</th>
                                            <th style="padding: 12px;">Year</th>
                                            <th style="padding: 12px;">Description</th>
                                            <th style="padding: 12px;">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($portofolios as $key => $item)
                                            <tr style="border-bottom: 1px solid #2a2a2a;">
                                                <td style="padding: 12px;">{{ $key + 1 }}</td>
                                                <td style="padding: 12px;"><img src="{{ $item->gambar_url }}"
                                                        alt="{{ $item->judul }}" class="portfolio-thumb"></td>
                                                <td style="padding: 12px; color: #ff6b6b;">
                                                    <strong>{{ $item->judul }}</strong>
                                                </td>
                                                <td style="padding: 12px;">{{ $item->kategori }}</td>
                                                <td style="padding: 12px;">{{ $item->klien ?? '-' }}</td>
                                                <td style="padding: 12px;">{{ $item->tahun ?? '-' }}</td>
                                                <td style="padding: 12px; max-width: 300px; word-wrap: break-word;">
                                                    {{ $item->deskripsi }}</td>
                                                <td style="padding: 12px; white-space: nowrap;">
                                                    <div class="portfolio-actions">
                                                        <a href="{{ route('admin.portofolio.edit', $item) }}"
                                                            class="btn btn-primary btn-sm"
                                                            aria-label="Edit {{ $item->judul }}">Edit</a>
                                                        <form action="{{ route('admin.portofolio.destroy', $item) }}"
                                                            method="POST" style="display: inline;"
                                                            onsubmit="return confirm('Delete this portfolio work?')">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-danger btn-sm"
                                                                aria-label="Delete {{ $item->judul }}">Delete</button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="8" class="text-center"
                                                    style="color: #777; padding: 40px 0; font-style: italic;">No portfolio
                                                    works have been added yet.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        @show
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
                        <h2>Keep the Gallery Fresh</h2>
                        <p>Add finished branding, UI/UX, and illustration projects so clients can see the latest work
                            from Creativa Studio.</p>
                        <p><a href="{{ route('admin.portofolio.create') }}" class="btn btn-primary btn-outline">Add
                                Portfolio Work</a></p>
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
                            <li><a href="{{ route('admin.menu') }}">Menu</a></li>
                            <li class><a href="{{ route('admin.portofolio.index') }}">Portfolio</a></li>
                            <li><a href="{{ route('admin.layanan.index') }}">Services</a></li>
                            <li><a href="{{ route('admin.about') }}">About</a></li>
                        </ul>
                    </div>
                    <div class="col-md-4 col-md-push-1 fh5co-widget">
                        <h4>Studio Management</h4>
                        <ul class="fh5co-footer-links">
                            <li>Manage the works shown in the Creativa Studio gallery.</li>
                            <li><a href="{{ route('admin.booking') }}">Booking Now</a></li>
                            <li><a href="{{ route('admin.layanan.index') }}">Layanan</a></li>
                        </ul>
                    </div>

                </div>

                <div class="row copyright">
                    <div class="col-md-12 text-center">
                        <p>
                            <small class="block">&copy; {{ date('Y') }} Creativa Studio. All rights
                                reserved.</small>
                            <small class="block">Portfolio managed by Creativa Studio.</small>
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
    <script src="{{ asset('assets-admin/js/zoomerang.js') }}"></script>
    <!-- Main -->
    <script src="{{ asset('assets-admin/js/main.js') }}"></script>

    <script>
        Zoomerang
            .config({
                maxHeight: 600,
                maxWidth: 900,
                bgColor: '#000',
                bgOpacity: .85
            })
            .listen('[data-trigger="zoomerang"]')
    </script>

</body>

</html>
