<nav class="fh5co-nav" role="navigation">
    <div class="container">
        <div class="row">
            <div class="col-xs-12 text-center logo-wrap">
                <div id="fh5co-logo">
                    <a href="{{ route('dashboard') }}">Creativa Studio<span>.</span></a>
                </div>
            </div>
            <div class="col-xs-12 text-center menu-1 menu-wrap">
                <ul>
                    <li @class(['active' => request()->routeIs('dashboard')])>
                        <a href="{{ route('dashboard') }}">Home</a>
                    </li>
                    <li @class(['active' => request()->routeIs('admin.menu')])>
                        <a href="{{ route('admin.menu') }}">Menu</a>
                    </li>
                    <li class="has-dropdown {{ request()->routeIs('admin.portofolio.*') ? 'active' : '' }}">
                        <a href="{{ route('admin.portofolio.index') }}">Portofolio</a>
                        <ul class="dropdown">
                            <li><a href="{{ route('admin.portofolio.index') }}">Branding</a></li>
                            <li><a href="{{ route('admin.portofolio.index') }}">Illustration</a></li>
                            <li><a href="{{ route('admin.portofolio.index') }}">UI/UX Design</a></li>
                        </ul>
                    </li>
                    <li @class(['active' => request()->routeIs('admin.booking*')])>
                        <a href="{{ route('admin.booking') }}">Booking Now</a>
                    </li>
                    <li @class(['active' => request()->routeIs('admin.about')])>
                        <a href="{{ route('admin.about') }}">About</a>
                    </li>
                    <li @class(['active' => request()->routeIs('admin.layanan.*')])>
                        <a href="{{ route('admin.layanan.index') }}">Layanan</a>
                    </li>
                </ul>
            </div>
        </div>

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

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="nav-account__logout">Logout</button>
                </form>
            </div>
        </div>
    </div>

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
</nav>
