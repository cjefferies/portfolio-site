<header class="site-header">
    <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="nav-tray">
        <span class="nav-toggle__bar"></span>
        <span class="nav-toggle__bar"></span>
        <span class="nav-toggle__bar"></span>
        <span class="nav-toggle__label">Menu</span>
    </button>

    <div class="nav-scrim"></div>

    <nav id="nav-tray" class="nav-tray" aria-label="Primary" inert>
        <a href="{{ route('home') }}" @class(['is-current' => request()->routeIs('home')])>Home</a>
        <a href="{{ route('gallery') }}" @class(['is-current' => request()->routeIs('gallery')])>Gallery</a>
        <a href="{{ route('contact') }}" @class(['is-current' => request()->routeIs('contact')])>Contact</a>
    </nav>

    <script>
        const header = document.querySelector('.site-header');
        const toggle = header.querySelector('.nav-toggle');
        const tray = header.querySelector('.nav-tray');
        const scrim = header.querySelector('.nav-scrim');

        function setOpen(open) {
            header.classList.toggle('is-open', open);
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            tray.toggleAttribute('inert', ! open);
        }

        toggle.addEventListener('click', () => {
            setOpen(toggle.getAttribute('aria-expanded') !== 'true');
        });

        scrim.addEventListener('click', () => setOpen(false));

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                setOpen(false);
            }
        });
    </script>
</header>
