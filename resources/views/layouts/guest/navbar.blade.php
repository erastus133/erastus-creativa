<nav class="fh5co-nav" role="navigation">
    <div class="container">
        <div class="row">
            <div class="col-xs-12 text-center logo-wrap">
                <div id="fh5co-logo"><a href="{{ route('guest.home') }}">Creativa Studio<span>.</span></a></div>
            </div>
            <div class="col-xs-12 text-center menu-1 menu-wrap">
                <ul>
                    <li class="{{ request()->routeIs('guest.home') ? 'active' : '' }}"><a href="{{ route('guest.home') }}">Home</a></li>
                    <li class="{{ request()->routeIs('menu') ? 'active' : '' }}"><a href="{{ route('menu') }}">Menu</a></li>
                    <li class="has-dropdown">
                        <a href="#">Portofolio</a>
                        <ul class="dropdown">
                            <li><a href="#">Branding</a></li>
                            <li><a href="#">Illustration</a></li>
                            <li><a href="#">UI/UX Design</a></li>
                        </ul>
                    </li>
                    <li><a href="#">Booking</a></li>
                    <li class="{{ request()->routeIs('guest.about') ? 'active' : '' }}"><a href="{{ route('guest.about') }}">About</a></li>
                    <li class="{{ request()->routeIs('login') ? 'active' : '' }}"><a href="{{ route('login') }}">LOGIN</a></li>
                    <li class="{{ request()->routeIs('register') ? 'active' : '' }}"><a href="{{ route('register') }}">REGISTER</a></li>
                </ul>
            </div>
        </div>
    </div>
</nav>
