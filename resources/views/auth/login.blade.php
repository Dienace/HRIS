<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>HRIS - Human Resource Information System</title>
    <link rel="icon" href="{{ asset('img/icon.png') }}" type="image/png">
    <link rel="stylesheet" href="{{ asset('css/portal-login.css') }}">
    <link rel="stylesheet" href="{{ asset('css/header.css') }}">
</head>

<body class="portal-login">
    <header class="portal-login-header">
        <img class="portal-login-logo" src="{{ asset('img/icon.png') }}"
            alt="Human Resource Information System">
        @include('partials.language-menu')
    </header>
    <main class="portal-login-main">
        <section class="portal-login-card" aria-labelledby="login-title">
            <span class="portal-login-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                    <circle cx="9" cy="7" r="4" />
                    <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
                    <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                </svg>
            </span>
            <p class="portal-login-eyebrow">PT. Tanjung Mulia Informatika</p>
            <h1 class="portal-login-title" id="login-title">Human Resource Information System</h1>
            <p class="portal-login-description">Sistem informasi sumber daya manusia</p>

            @if (session('status'))
                <div class="portal-login-alert portal-login-alert-success" role="status">{{ session('status') }}</div>
            @endif

            @if (request()->boolean('expired'))
                <div class="portal-login-alert portal-login-alert-warning" role="alert">
                    Sesi halaman login telah berakhir. Silakan masukkan kembali password Anda.
                </div>
            @endif
            @error('google')
                <div class="portal-login-alert portal-login-alert-warning" role="alert">{{ $message }}</div>
            @enderror

            <form class="portal-login-form" method="POST" action="{{ route('login.attempt') }}" id="login-form">
                @csrf

                <div class="portal-login-field">
                    <label for="username">USERNAME</label>
                    <input id="username" name="username" type="text" value="{{ old('username') }}"
                        placeholder="Username" autocomplete="username" autofocus required
                        class="portal-login-input @error('username') is-invalid @enderror"
                        @error('username') aria-invalid="true" @enderror>
                    @error('username')
                        <p class="portal-login-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="portal-login-field">
                    <label for="password">PASSWORD</label>
                    <div class="portal-login-password-field">
                        <input id="password" name="password" type="password" placeholder="Password"
                            autocomplete="current-password" required
                            class="portal-login-input @error('password') is-invalid @enderror"
                            @error('password') aria-invalid="true" @enderror>
                        <button type="button" class="portal-login-password-toggle" id="password-toggle"
                            aria-label="Tampilkan password" aria-pressed="false">
                            <svg class="eye-open" viewBox="0 0 24 24" aria-hidden="true">
                                <path
                                    d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12Zm10 3.25A3.25 3.25 0 1 0 12 8.75a3.25 3.25 0 0 0 0 6.5Z" />
                            </svg>
                            <svg class="eye-closed" viewBox="0 0 24 24" aria-hidden="true">
                                <path
                                    d="m3.3 2 18.7 18.7-1.3 1.3-3.1-3.1c-1.6.7-3.4 1.1-5.6 1.1C5.5 20 2 14 2 14a17.4 17.4 0 0 1 4.1-4.8L2 5.3 3.3 2Zm5.5 9.9a3.3 3.3 0 0 0 4.3 4.3l-4.3-4.3ZM12 8c6.5 0 10 6 10 6a18 18 0 0 1-2.1 2.9l-2.3-2.3c.1-.4.2-.8.2-1.2A5.8 5.8 0 0 0 12 7.6h-.4l-1.8-1.8c.7-.1 1.4-.2 2.2-.2V8Z" />
                            </svg>
                        </button>
                    </div>
                    @error('password')
                        <p class="portal-login-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="portal-login-forgot-row">
                    <a class="portal-login-help" href="">Lupa Password?</a>
                </div>

                <button type="submit" class="portal-login-button" id="login-button">MASUK</button>
            </form>

            <button class="portal-login-card-footer portal-login-help-trigger" id="help-dialog-open" type="button"
                aria-haspopup="dialog">
                Butuh bantuan masuk?
            </button>
        </section>
    </main>
    <footer class="portal-login-footer">
        <span>HRIS - Human Resource Information System</span>
        <span>PT. Tanjung Mulia Informatika</span>
    </footer>

    <dialog class="portal-login-dialog" id="help-dialog" aria-labelledby="help-dialog-title">
        <header class="portal-login-dialog-header">
            <h2 id="help-dialog-title">Bantuan masuk</h2>
            <form method="dialog">
                <button class="portal-login-close" type="submit" aria-label="Tutup">×</button>
            </form>
        </header>
        <div class="portal-login-dialog-body">
            <p class="portal-login-dialog-copy">Masuk menggunakan username dan password akun yang terdaftar di SSO
                Prodi Manajemen.</p>
            <p class="portal-login-dialog-copy">Jika lupa password, gunakan fitur lupa password untuk meminta password
                baru ke email yang terdaftar.</p>
            <a class="portal-login-button portal-login-dialog-action" href="">Buka
                Lupa Password</a>
            <p class="portal-login-dialog-copy portal-login-dialog-contact">Jika masih mengalami kendala, silakan
                hubungi administrator SSO Prodi Manajemen.</p>
        </div>
    </dialog>

    <script>
        const password = document.getElementById('password');
        const toggle = document.getElementById('password-toggle');
        const form = document.getElementById('login-form');
        const submitButton = document.getElementById('login-button');
        const helpDialog = document.getElementById('help-dialog');
        const helpDialogOpen = document.getElementById('help-dialog-open');

        toggle.addEventListener('click', () => {
            const isVisible = password.type === 'text';
            password.type = isVisible ? 'password' : 'text';
            toggle.classList.toggle('is-visible', !isVisible);
            toggle.setAttribute('aria-pressed', String(!isVisible));
            toggle.setAttribute('aria-label', isVisible ? 'Tampilkan password' : 'Sembunyikan password');
        });

        form.addEventListener('submit', () => {
            submitButton.disabled = true;
            submitButton.textContent = 'MEMPROSES...';
        });

        helpDialogOpen.addEventListener('click', () => helpDialog.showModal());
        helpDialog.addEventListener('click', (event) => {
            if (event.target === helpDialog) {
                helpDialog.close();
            }
        });
    </script>
</body>

</html>
