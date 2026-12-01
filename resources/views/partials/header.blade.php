<header class="sso-topbar">
    <div class="sso-topbar__inner">
        <a class="sso-topbar__brand" href="{{ route('dashboard') }}" aria-label="Portal HRIS">
            <img src="{{ asset('img/icon.png') }}" alt="HRIS PT. Tanjung Mulia Informatika"
                style="width: auto; max-height: 46px;">
        </a>
        <div class="sso-topbar__title">
            <strong>{{ $headerTitle ?? 'Human Resource Information System' }}</strong>
            <span>PT. Tanjung Mulia Informatika</span>
        </div>
        <div class="sso-topbar__actions">
            @if ($showSidebarToggle ?? false)
                <button class="sso-topbar__icon-button" id="sidebar-toggle" type="button"
                    aria-label="Tampilkan atau sembunyikan sidebar" aria-controls="master-data-sidebar" aria-expanded="true">
                    <i class="feather icon-menu" aria-hidden="true"></i>
                </button>
                <a class="sso-topbar__icon-button" href="{{ route('dashboard') }}" aria-label="Dashboard" title="Dashboard">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 4h6v6H4zM14 4h6v6h-6zM4 14h6v6H4zM14 14h6v6h-6z"/></svg>
                </a>
            @endif
            <button class="sso-topbar__icon-button sso-topbar__notification" type="button" disabled
                aria-label="Notifikasi belum tersedia" title="Notifikasi belum tersedia">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 22a2 2 0 0 0 2-2h-4a2 2 0 0 0 2 2Zm7-5-1.5-1.5V10a5.5 5.5 0 0 0-4.5-5.4V4a1 1 0 1 0-2 0v.6A5.5 5.5 0 0 0 6.5 10v5.5L5 17v1h14v-1Z"/></svg>
            </button>
            @include('partials.language-menu')
            @auth
                <div class="sso-user-menu">
                    <button class="sso-user-menu__button" id="user-menu-button" type="button"
                        aria-label="Menu pengguna {{ auth()->user()->name }}" aria-expanded="false" aria-controls="user-dropdown">
                        <span class="sso-user-menu__avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m7 10 5 5 5-5z"/></svg>
                    </button>
                    <div class="sso-user-menu__dropdown" id="user-dropdown" hidden>
                        <div class="sso-user-menu__summary">
                            <strong>{{ auth()->user()->name }}</strong>
                            <span>{{ '@' . auth()->user()->username }}</span>
                            <span>Hak akses: {{ auth()->user()->roleLabel() }}</span>
                        </div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="sso-user-menu__logout" type="submit">Keluar dari akun</button>
                        </form>
                    </div>
                </div>
            @endauth
        </div>
    </div>
</header>
<script>
    (() => {
        const menuButton = document.getElementById('user-menu-button');
        const dropdown = document.getElementById('user-dropdown');
        const languageMenu = document.querySelector('.sso-language-menu');

        if (!menuButton || !dropdown) {
            return;
        }

        menuButton.addEventListener('click', () => {
            if (languageMenu) {
                languageMenu.open = false;
            }
            dropdown.hidden = !dropdown.hidden;
            menuButton.setAttribute('aria-expanded', String(!dropdown.hidden));
        });

        if (languageMenu) {
            languageMenu.addEventListener('toggle', () => {
                if (languageMenu.open) {
                    dropdown.hidden = true;
                    menuButton.setAttribute('aria-expanded', 'false');
                }
            });
        }

        document.addEventListener('click', (event) => {
            if (!event.target.closest('.sso-user-menu')) {
                dropdown.hidden = true;
                menuButton.setAttribute('aria-expanded', 'false');
            }
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && !dropdown.hidden) {
                dropdown.hidden = true;
                menuButton.setAttribute('aria-expanded', 'false');
                menuButton.focus();
            }
        });
    })();
</script>
