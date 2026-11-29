@extends('layouts.guest.app')

@section('title', 'Services')
@section('meta_description', 'Branding, graphic design, UI/UX, illustration, packaging and promotional design services from Creativa Studio.')
@section('hero_title', 'Explore Our Creative Services')
@section('hero_subtitle', 'Creative Design & Illustration')
@section('body_class', 'services-page')

@section('content')
    <section id="fh5co-featured-menu" class="fh5co-section services-page-section">
        <div class="container">
            <div class="row">
                <div class="col-md-12 fh5co-heading animate-box">
                    <h2>Our Creative Services</h2>
                    <div class="row">
                        <div class="col-md-7">
                            <p>We bring visual ideas to life through branding, graphic design, UI/UX, and
                                illustration. Each service is tailored to your project's goals and character.</p>
                        </div>
                    </div>
                </div>

                @forelse ($layanans as $layanan)
                    <section class="col-md-12 service-showcase">
                        <div class="service-showcase__intro">
                            <div class="service-showcase__title">
                                <span class="service-showcase__category">{{ $layanan->kategori }}</span>
                                <h3>{{ $layanan->nama_layanan }}</h3>
                                @if ($layanan->harga_mulai !== null)
                                    <p class="service-showcase__price">
                                        Starting at
                                        <strong>Rp {{ number_format((float) $layanan->harga_mulai, 0, ',', '.') }}</strong>
                                    </p>
                                @endif
                            </div>
                            @if (mb_strlen($layanan->deskripsi) > 180)
                                <details class="service-description">
                                    <summary>
                                        <span class="service-description__text">{{ $layanan->deskripsi }}</span>
                                        <span class="service-description__toggle">
                                            <span class="service-description__more">Read more</span>
                                            <span class="service-description__less">Read less</span>
                                        </span>
                                    </summary>
                                </details>
                            @else
                                <p class="service-description__full">{{ $layanan->deskripsi }}</p>
                            @endif
                        </div>

                    </section>
                @empty
                    <div class="col-md-12">
                        <p class="services-empty">There are no services available right now. Please check back soon.</p>
                    </div>
                @endforelse

                @if ($portfolioColumns->flatten(1)->isNotEmpty())
                    <div class="col-md-12 service-portfolio">
                        <h3 class="service-portfolio__heading">Selected Work</h3>
                        <div class="row">
                            @foreach ($portfolioColumns as $columnIndex => $portfolioColumn)
                                <div class="col-md-3 col-sm-6 col-xs-6 col-xxs-12 fh5co-item-wrap">
                                    @foreach ($portfolioColumn as $work)
                                        <article class="fh5co-item service-work @if ($loop->first && in_array($columnIndex, [1, 3], true)) margin_top @endif animate-box">
                                            <img src="{{ $work['portofolio']->gambar_url }}"
                                                class="img-responsive" alt="{{ $work['portofolio']->judul }}"
                                                loading="lazy">
                                            <h3>{{ $work['portofolio']->judul }}</h3>
                                            <span class="fh5co-price">{{ $work['portofolio']->kategori }}</span>
                                            <p class="service-work__service">
                                                Service: {{ $work['layanan']->nama_layanan }}
                                            </p>
                                            @if ($work['portofolio']->klien || $work['portofolio']->tahun)
                                                <p class="service-work__meta">
                                                    @if ($work['portofolio']->klien)
                                                        {{ $work['portofolio']->klien }}
                                                    @endif
                                                    @if ($work['portofolio']->klien && $work['portofolio']->tahun)
                                                        &middot;
                                                    @endif
                                                    {{ $work['portofolio']->tahun }}
                                                </p>
                                            @endif
                                        </article>
                                    @endforeach
                                </div>
                                @if ($columnIndex === 1)
                                    <div class="clearfix visible-sm-block visible-xs-block"></div>
                                @endif
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </section>

    <div id="fh5co-featured-testimony" class="fh5co-section services-testimony">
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
                        <img src="{{ asset('assets-admin/images/frank.jpg') }}" alt="">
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


        <div id="fh5co-started" class="fh5co-section animate-box"
            style="background-image: url('{{ asset('assets-admin/images/hero_1.jpg') }}');"
            data-stellar-background-ratio="0.5">
            <div class="overlay"></div>
            <div class="container">
                <div class="row animate-box">
                    <div class="col-md-8 col-md-offset-2 text-center fh5co-heading">
                        <h2>Have an Idea for Your Project?</h2>
                        <p>Tell us about your design or illustration needs. We are ready to help shape your idea into
                            the right visual solution.</p>
                        <p><a href="{{ route('register') }}" class="btn btn-primary btn-outline">Start a Project</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>

@endsection
