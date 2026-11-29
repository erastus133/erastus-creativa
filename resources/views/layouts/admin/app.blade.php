<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Creativa Studio - Admin')</title>

    {{-- start css --}}
    @include('layouts.admin.css')
    {{-- end css --}}

    <script src="{{ asset('assets-admin/js/modernizr-2.6.2.min.js') }}"></script>
    <!--[if lt IE 9]>
    <script src="{{ asset('assets-admin/js/respond.min.js') }}"></script>
    <![endif]-->
</head>

<body class="admin-theme">
    <div class="fh5co-loader"></div>

    <div id="page">
        {{-- start navbar --}}
        @include('layouts.admin.navbar')
        {{-- end navbar --}}

        {{-- start main content --}}
        @yield('content')
        {{-- end main content --}}
    </div>

    <div class="gototop js-top">
        <a href="#" class="js-gotop"><i class="icon-arrow-up22"></i></a>
    </div>

    {{-- start js --}}
    @include('layouts.admin.js')
    @yield('page_scripts')
    {{-- end js --}}
</body>

</html>
