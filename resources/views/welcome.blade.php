@extends('layouts.guest.app')

@section('title', 'Home')
@section('hero_title', 'Transforming Ideas Into Visual Masterpiece')
@section('hero_subtitle', 'High-End Graphic Design & Illustration Service')
@section('hero_cta')
    <a href="{{ route('menu') }}" class="btn btn-primary btn-outline">Explore Our Services</a>
@endsection
@section('meta_description', 'Creativa Studio is a creative studio for branding, graphic design, UI/UX and illustration. See our services and featured work.')

@section('content')

    {{-- main content  --}}
    <div id="fh5co-about" class="fh5co-section">
        <div class="container">
            <div class="row">
                <div class="col-md-6 col-md-pull-4 img-wrap animate-box" data-animate-effect="fadeInLeft">
                    <img src="{{ asset('assets-admin/images/hero_1.jpg') }}" alt="Creativa Studio design work">
                </div>
                <div class="col-md-5 col-md-push-1 animate-box">
                    <div class="section-heading">
                        <h2>About Creativa</h2>
                        <p>Creativa Studio is a creative studio helping businesses and individuals bring their ideas
                            to life through graphic design and illustration. Every project starts with understanding
                            each client's needs, character, and communication goals.</p>
                        <p>From brand identity to digital design, we create visual solutions through a collaborative
                            process that takes each project from concept to completion.</p>
                        <p><a href="{{ route('guest.about') }}" class="btn btn-primary btn-outline">Get to Know Our Studio</a></p>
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
                        <img src="{{ asset('assets-admin/images/gallery_9.jpeg') }}" class="img-responsive"
                            alt="Visual identity and branding sample">
                        <h3>Visual Identity</h3>
                        <span class="fh5co-price">Branding</span>
                        <p>Logos, colors, and graphic elements come together to create a consistent, recognizable
                            brand identity.</p>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6 col-xs-6 col-xxs-12 fh5co-item-wrap animate-box">
                    <div class="fh5co-item margin_top">
                        <img src="{{ asset('assets-admin/images/gallery_8.jpeg') }}" class="img-responsive"
                            alt="Digital illustration sample">
                        <h3>Digital Illustration</h3>
                        <span class="fh5co-price">Illustration</span>
                        <p>Original illustrations bring stories to life, communicate ideas, and strengthen a
                            project's visual character.</p>
                    </div>
                </div>
                <div class="clearfix visible-sm-block visible-xs-block"></div>
                <div class="col-md-3 col-sm-6 col-xs-6 col-xxs-12 fh5co-item-wrap animate-box">
                    <div class="fh5co-item">
                        <img src="{{ asset('assets-admin/images/gallery_7.jpeg') }}" class="img-responsive"
                            alt="UI/UX design sample">
                        <h3>UI/UX Design</h3>
                        <span class="fh5co-price">UI/UX</span>
                        <p>Digital interfaces and user flows designed to make information clear and experiences
                            easy to use.</p>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6 col-xs-6 col-xxs-12 fh5co-item-wrap animate-box">
                    <div class="fh5co-item margin_top">
                        <img src="{{ asset('assets-admin/images/gallery_6.jpeg') }}" class="img-responsive"
                            alt="Graphic design sample">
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
                    <img src="{{ asset('assets-admin/images/person_1.jpg') }}" alt="">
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
                                <li style="background-image: url('{{ asset('assets-admin/images/gallery_7.jpeg') }}');">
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
                                                        <p><a href="{{ route('menu') }}" class="btn btn-primary btn-outline">Explore Services</a>
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </li>
                                <li style="background-image: url('{{ asset('assets-admin/images/gallery_6.jpeg') }}');">
                                    <div class="overlay-gradient"></div>
                                    <div class="container-fluid">
                                        <div class="row">
                                            <div
                                                class="col-md-12 col-md-offset-0 col-md-pull-10 slider-text slider-text-bg">
                                                <div class="slider-text-inner">
                                                    <div class="desc">
                                                        <h2><em>UI/UX</em> Design</h2>
                                                        <p>We shape digital experiences with clear information
                                                            structures, intuitive flows, and easy-to-use interfaces.</p>
                                                        <p><a href="{{ route('menu') }}" class="btn btn-primary btn-outline">Explore Services</a>
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </li>
                                <li style="background-image: url('{{ asset('assets-admin/images/gallery_5.jpeg') }}');">
                                    <div class="overlay-gradient"></div>
                                    <div class="container-fluid">
                                        <div class="row">
                                            <div
                                                class="col-md-12 col-md-offset-0 col-md-pull-10 slider-text slider-text-bg">
                                                <div class="slider-text-inner">
                                                    <div class="desc">
                                                        <h2><em>Digital</em> Illustration</h2>
                                                        <p>Original illustrations express a brand's story and
                                                            message in a distinctive way.</p>
                                                        <p><a href="{{ route('menu') }}" class="btn btn-primary btn-outline">Explore Services</a>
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
                        <a href="{{ route('menu') }}" class="blog-bg" aria-hidden="true" tabindex="-1"
                            style="background-image: url('{{ asset('assets-admin/images/gallery_1.jpeg') }}');"></a>
                        <div class="blog-text">
                            <span class="posted_on">Branding</span>
                            <h3><a href="{{ route('menu') }}">Building a Consistent Brand Identity</a></h3>
                            <p>Exploring logos, color palettes, and graphic elements to create a recognizable
                                visual identity.</p>
                            <ul class="stuff">
                                <li>Logo</li>
                                <li>Visual</li>
                                <li><a href="{{ route('menu') }}">View Work<i class="icon-arrow-right22" aria-hidden="true"></i></a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="fh5co-blog animate-box">
                        <a href="{{ route('menu') }}" class="blog-bg" aria-hidden="true" tabindex="-1"
                            style="background-image: url('{{ asset('assets-admin/images/gallery_2.jpeg') }}');"></a>
                        <div class="blog-text">
                            <span class="posted_on">UI/UX Design</span>
                            <h3><a href="{{ route('menu') }}">Designing Digital Experiences</a></h3>
                            <p>Clear flows and intuitive interfaces help people understand and use digital products
                                with ease.</p>
                            <ul class="stuff">
                                <li>UI</li>
                                <li>UX</li>
                                <li><a href="{{ route('menu') }}">View Work<i class="icon-arrow-right22" aria-hidden="true"></i></a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="fh5co-blog animate-box">
                        <a href="{{ route('menu') }}" class="blog-bg" aria-hidden="true" tabindex="-1"
                            style="background-image: url('{{ asset('assets-admin/images/gallery_3.jpeg') }}');"></a>
                        <div class="blog-text">
                            <span class="posted_on">Illustration</span>
                            <h3><a href="{{ route('menu') }}">Stories Through Illustration</a></h3>
                            <p>Custom illustrations add a personal touch and strengthen a project's visual
                                message.</p>
                            <ul class="stuff">
                                <li>Digital</li>
                                <li>Art</li>
                                <li><a href="{{ route('menu') }}">View Work<i class="icon-arrow-right22" aria-hidden="true"></i></a></li>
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
                    <p><a href="{{ route('register') }}" class="btn btn-primary btn-outline">Start a Collaboration</a></p>
                </div>
            </div>
        </div>
    </div>
    {{-- end main content  --}}

@endsection
