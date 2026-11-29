    <!-- Modernizr JS -->
    <script src="{{ asset('assets-admin/js/modernizr-2.6.2.min.js') }}"></script>
    <!-- FOR IE9 below -->
    <!--[if lt IE 9]>
    <script src="{{ asset('assets-admin/js/respond.min.js') }}"></script>
    <![endif]-->

    <!-- jQuery -->
    <script src="{{ asset('assets-admin/js/jquery.min.js') }}"></script>
    <!-- jQuery Easing -->
    <script src="{{ asset('assets-admin/js/jquery.easing.1.3.js') }}"></script>
    <!-- Bootstrap -->
    <script src="{{ asset('assets-admin/js/bootstrap.min.js') }}"></script>
    <!-- Waypoints -->
    <script src="{{ asset('assets-admin/js/jquery.waypoints.min.js') }}"></script>
    <!-- Stellar -->
    <script src="{{ asset('assets-admin/js/jquery.stellar.min.js') }}"></script>
    <!-- Flexslider -->
    <script src="{{ asset('assets-admin/js/jquery.flexslider-min.js') }}"></script>
    <!-- Main -->
    <script src="{{ asset('assets-admin/js/main.js') }}"></script>
    <script>
        (function () {
            function init() {
                var toggle = document.querySelector('.js-fh5co-nav-toggle');

                if (!toggle) {
                    return;
                }

                toggle.setAttribute('aria-label', 'Buka menu navigasi');
                toggle.setAttribute('aria-controls', 'fh5co-offcanvas');

                function syncExpanded() {
                    toggle.setAttribute('aria-expanded', document.body.classList.contains('offcanvas') ? 'true' : 'false');
                }

                syncExpanded();

                if (window.MutationObserver) {
                    new MutationObserver(syncExpanded).observe(document.body, {
                        attributes: true,
                        attributeFilter: ['class']
                    });
                }
            }

            if (document.readyState === 'complete') {
                init();
            } else {
                window.addEventListener('load', init);
            }
        })();
    </script>
