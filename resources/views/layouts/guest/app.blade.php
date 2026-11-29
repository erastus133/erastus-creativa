<!DOCTYPE HTML>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>@yield('title', 'Creativa Studio') &mdash; Creative Portfolio &amp; Services</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description"
        content="@yield('meta_description', 'Creativa Studio portfolio and services in graphic design, branding, UI/UX, and illustration.')" />
    <meta name="author" content="Creativa Studio" />
    <link rel="icon" href="{{ asset('favicon.ico') }}">

    <meta property="og:type" content="website" />
    <meta property="og:site_name" content="Creativa Studio" />
    <meta property="og:title" content="@yield('title', 'Creativa Studio') &mdash; Creative Portfolio &amp; Services" />
    <meta property="og:description"
        content="@yield('meta_description', 'Creativa Studio portfolio and services in graphic design, branding, UI/UX, and illustration.')" />
    <meta property="og:image" content="{{ asset('assets-admin/images/hero_1.jpg') }}" />
    <meta property="og:url" content="{{ url()->current() }}" />

    {{-- start css --}}
    @include('layouts.guest.css')
    @if (request()->routeIs('login', 'register', 'password.*'))
        @include('layouts.guest.auth-style')
    @endif
    @stack('styles')
    {{-- end css --}}
</head>

<body class="@yield('body_class')">

    <div class="fh5co-loader"></div>

    <div id="page">

        {{-- start navbar --}}
        @include('layouts.guest.navbar')
        {{-- end navbar --}}

        {{-- start header --}}
        @include('layouts.guest.header')
        {{-- end header --}}

        @if (session('success'))
            <div class="guest-flash">
                <div class="alert alert-success" role="alert">{{ session('success') }}</div>
            </div>
        @endif

        {{-- start main content --}}
        @yield('content')
        {{-- end main content --}}

        {{-- start footer --}}
        @include('layouts.guest.footer')
        {{-- end footer --}}
    </div>

    <div class="gototop js-top">
        <a href="#" class="js-gotop" aria-label="Back to top"><i class="icon-arrow-up22" aria-hidden="true"></i></a>
    </div>

    {{-- start js --}}
    @include('layouts.guest.js')
    {{-- end js --}}

</body>

</html>
