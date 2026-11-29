{{-- Hero banner: hanya tampil kalau halaman mengisi @section('hero_title') --}}
@hasSection('hero_title')
    <header id="fh5co-header" class="fh5co-cover js-fullheight" role="banner"
        style="background-image: url('{{ asset('assets-admin/images/hero_1.jpg') }}');" data-stellar-background-ratio="0.5">
        <div class="overlay"></div>
        <div class="container">
            <div class="row">
                <div class="col-md-12 text-center">
                    <div class="display-t js-fullheight">
                        <div class="display-tc js-fullheight animate-box" data-animate-effect="fadeIn">
                            <h1>@yield('hero_title')</h1>
                            <h2>@yield('hero_subtitle')</h2>
                            @hasSection('hero_cta')
                                <p>@yield('hero_cta')</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>
@endif
