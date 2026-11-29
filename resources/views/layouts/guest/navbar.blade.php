<nav class="fh5co-nav" role="navigation" aria-label="Main navigation">
    <div class="container">
        <div class="row">
            <div class="col-xs-12 text-center logo-wrap">
                <div id="fh5co-logo"><a href="{{ route('guest.home') }}">Creativa Studio<span>.</span></a></div>
            </div>
            <div class="col-xs-12 text-center menu-1 menu-wrap">
                <ul>
                    <li class="{{ request()->routeIs('guest.home') ? 'active' : '' }}"><a href="{{ route('guest.home') }}">Home</a></li>
                    <li class="{{ request()->routeIs('menu') ? 'active' : '' }}"><a href="{{ route('menu') }}">Services</a></li>
                    <li><a href="{{ route('guest.home') }}#fh5co-featured-menu">Portfolio</a></li>
                    <li class="{{ request()->routeIs('guest.about') ? 'active' : '' }}"><a href="{{ route('guest.about') }}">About</a></li>

                    @guest
                        <li class="{{ request()->routeIs('login') ? 'active' : '' }}"><a href="{{ route('login') }}">Login</a></li>
                        <li class="{{ request()->routeIs('register') ? 'active' : '' }}"><a href="{{ route('register') }}">Register</a></li>
                    @endguest
                </ul>
            </div>
        </div>

        @auth
            <div class="nav-account">
                <button type="button" class="nav-account__toggle" aria-expanded="false" aria-haspopup="true"
                    aria-controls="nav-account-menu">
                    <span class="nav-account__avatar">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
                    <span class="nav-account__name">{{ auth()->user()->name }}</span>
                    <span class="role-badge role-badge--{{ strtolower(auth()->user()->role) }}">{{ auth()->user()->role }}</span>
                    <span class="nav-account__chevron" aria-hidden="true">&#9662;</span>
                </button>

                <div class="nav-account__menu" id="nav-account-menu" hidden>
                    <div class="nav-account__meta">
                        <span class="nav-account__avatar">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
                        <span>
                            <strong>{{ auth()->user()->name }}</strong>
                            <small>{{ auth()->user()->email }}</small>
                        </span>
                    </div>

                    <span class="role-badge role-badge--{{ strtolower(auth()->user()->role) }}">{{ auth()->user()->role }}</span>

                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('dashboard') }}" class="nav-account__link">Buka Dashboard</a>
                    @endif

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="nav-account__logout">Logout</button>
                    </form>
                </div>
            </div>
        @endauth
    </div>

    @auth
        <script>
            (function () {
                var toggle = document.querySelector('.nav-account__toggle');
                var menu = document.querySelector('.nav-account__menu');

                if (!toggle || !menu) {
                    return;
                }

                toggle.addEventListener('click', function () {
                    var isOpen = toggle.getAttribute('aria-expanded') === 'true';

                    toggle.setAttribute('aria-expanded', String(!isOpen));
                    menu.hidden = isOpen;
                });

                document.addEventListener('click', function (event) {
                    if (!event.target.closest('.nav-account')) {
                        toggle.setAttribute('aria-expanded', 'false');
                        menu.hidden = true;
                    }
                });

                document.addEventListener('keydown', function (event) {
                    if (event.key === 'Escape') {
                        toggle.setAttribute('aria-expanded', 'false');
                        menu.hidden = true;
                    }
                });
            })();
        </script>
    @endauth
</nav>
