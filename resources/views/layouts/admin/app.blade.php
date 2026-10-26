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

    {{-- -start css- --}}
    @include('layouts.admin.css')
    {{-- end css --}}


</head>


<body>

    {{-- start sidebar --}}
    @include('layouts.admin.navbar')
    {{-- end sidebar - --}}

    <main class="content">

        {{-- start header --}}
        @include('layouts.admin.header')
        {{-- end header --}}

        {{-- start main content --}}
        @yield('content')
        {{-- end main content  --}}

        {{-- start footer --}}
        @include('layouts.admin.footer')
        {{-- end footer --}}
    </main>


    {{-- start js  --}}
    @include('layouts.admin.js')
    {{-- end js  --}}

</body>

</html>
