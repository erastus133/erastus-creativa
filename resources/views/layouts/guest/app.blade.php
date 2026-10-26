<!DOCTYPE HTML>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>@yield('title', 'Creativa Studio') &mdash; Creative Portfolio &amp; Services</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description"
        content="Creativa Studio portfolio and services in graphic design, branding, UI/UX, and illustration." />
    <meta name="keywords" content="Creativa Studio, graphic design, branding, UI/UX, illustration" />
    <meta name="author" content="Creativa Studio" />

    {{-- start css --}}
    @include('layouts.guest.css')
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

        {{-- start main content --}}
        @yield('content')
        {{-- end main content --}}

        {{-- start footer --}}
        @include('layouts.guest.footer')
        {{-- end footer --}}
    </div>

    <div class="gototop js-top">
        <a href="#" class="js-gotop"><i class="icon-arrow-up22"></i></a>
    </div>

    {{-- start js --}}
    @include('layouts.guest.js')
    {{-- end js --}}

</body>

</html>
