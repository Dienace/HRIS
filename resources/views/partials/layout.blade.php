@php($template = 'template')
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard HR') | {{ strtoupper(config('app.name', 'HRIS')) }}</title>
    <link rel="icon" href="{{ asset('img/icon.png') }}" type="image/png">
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700|Quicksand:500,700" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset($template . '/bower_components/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset($template . '/assets/icon/feather/css/feather.css') }}">
    <link rel="stylesheet" href="{{ asset($template . '/assets/icon/font-awesome/css/font-awesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset($template . '/assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset($template . '/assets/css/pages.css') }}">
    <link rel="stylesheet"
        href="{{ asset($template . '/bower_components/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet"
        href="{{ asset($template . '/bower_components/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/adminlte-layout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/datatables.css') }}">
    <style>
        html,
        body {
            height: 100%;
            overflow: hidden;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #efefef;
            display: flex;
            flex-direction: column
        }

        .md-shell {
            display: grid;
            grid-template-columns: 265px minmax(0, 1fr);
            gap: 20px;
            flex: 1 1 auto;
            margin: 6px 20px 0;
            min-height: 0;
            overflow: hidden;
            position: relative;
            transition: grid-template-columns .2s ease
        }

        .md-side {
            background: #fff;
            color: #55595e;
            font-family: Arial, Helvetica, sans-serif;
            min-height: 0;
            overflow-x: hidden;
            overflow-y: auto;
            overscroll-behavior: contain;
            transition: opacity .15s ease, transform .2s ease, padding .2s ease
        }

        .md-shell.sidebar-collapsed {
            grid-template-columns: 0 minmax(0, 1fr);
            gap: 0
        }

        .md-shell.sidebar-collapsed .md-side {
            padding-right: 0;
            padding-left: 0;
            opacity: 0;
            overflow: hidden;
            pointer-events: none;
            transform: translateX(-100%)
        }

        .md-side-title {
            border-bottom: 1px solid #e5e7eb;
            display: grid;
            gap: 7px;
            padding: 22px 21px
        }

        .md-side-title strong {
            color: #073780;
            font-size: 22px;
            line-height: 1.25
        }

        .md-side-title strong span {
            color: #dba800
        }

        .md-side-title small {
            color: #78818b;
            font-size: 12px;
            line-height: 1.5
        }

        .md-nav {
            padding: 8px 0 16px
        }

        .md-side .md-nav-link,
        .md-parent {
            align-items: center;
            background: #fff;
            border: 0;
            border-bottom: 1px solid #eee;
            border-left: 3px solid transparent;
            border-radius: 0;
            color: #55595e;
            display: flex;
            font: 14px/1.4 Arial, Helvetica, sans-serif;
            min-height: 58px;
            padding: 16px 21px;
            text-decoration: none;
            width: 100%
        }

        .md-side .md-nav-link:hover,
        .md-parent:hover {
            background: #f5f6f8;
            color: #073780;
            text-decoration: none
        }

        .md-parent {
            text-align: left;
            cursor: pointer
        }

        .md-side .md-nav-link.active,
        .md-parent.active {
            background: #103d98;
            border-left-color: #103d98;
            color: #fff
        }

        .md-nav-icon {
            flex: 0 0 20px;
            margin-right: 9px;
            text-align: center
        }

        .md-parent .fa-chevron-down {
            margin-left: auto;
            transition: transform .2s ease
        }

        .md-parent[aria-expanded="true"] .fa-chevron-down {
            transform: rotate(180deg)
        }

        .md-sub {
            display: none;
            background: #fafbfd;
            padding-left: 10px
        }

        .md-parent[aria-expanded="true"] + .md-sub {
            display: block
        }

        .md-side .md-sub .md-nav-link {
            background: #fafbfd;
            font-size: 13px;
            min-height: 40px;
            padding: 9px 21px
        }

        .md-side .md-sub .md-nav-link:hover {
            background: #f1f3f6;
            color: #073780
        }

        .md-side .md-sub .md-nav-link.active {
            background: #103d98;
            color: #fff
        }

        .md-side-bottom {
            border-top: 1px solid #e5e7eb;
            color: #8c939b;
            display: grid;
            font-size: 11px;
            gap: 5px;
            line-height: 1.6;
            margin: 14px 21px 20px;
            padding-top: 20px
        }

        .md-side-bottom strong {
            color: #6b7786;
            font-weight: 600
        }

        .md-side-bottom small {
            font-size: inherit
        }

        .md-mobile-toggle,
        .md-content-identity {
            display: none
        }

        .md-content.loa-main {
            align-self: stretch;
            background: #fff;
            height: 100%;
            min-width: 0;
            min-height: 0;
            overflow-x: hidden;
            overflow-y: auto;
            overscroll-behavior: contain;
            padding: 24px
        }

        .md-content .page-header {
            align-items: center;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            margin: -24px -24px 24px;
            min-height: 51px;
            padding: 0 25px
        }

        .md-content .page-header .breadcrumb {
            background: transparent;
            color: #78818b;
            font-size: 13px;
            margin: 0;
            padding: 0
        }

        .md-content .page-header .breadcrumb a {
            color: #073780
        }

        .md-content .page-title {
            color: #12356a
        }

        .page-card {
            background: #fff;
            border: 1px solid #e1e6ed;
            border-radius: 5px;
            box-shadow: none;
            padding: 1.25rem
        }

        .md-content .table.table-sm td,
        .md-content .table.table-sm th {
            padding: .4rem 1rem !important
        }

        .md-actions {
            display: flex;
            gap: 8px;
            align-items: center;
            flex-wrap: wrap
        }

        .md-alert {
            padding: 12px 16px;
            margin-bottom: 18px;
            border-radius: 4px
        }

        .md-alert.ok {
            background: #e8f7ed;
            color: #176b36
        }

        .md-alert.bad {
            background: #fdebec;
            color: #9d2028
        }

        .md-content .table td,
        .md-content .table th {
            vertical-align: middle !important;
            overflow-wrap: break-word
        }

        .table-wrap {
            overflow: auto
        }

        .search-box {
            display: flex;
            gap: 8px;
            margin-bottom: 18px
        }

        .search-box input {
            max-width: 360px
        }

        @media(max-width:800px) {
            .md-shell {
                display: flex;
                flex-direction: column;
                gap: 10px;
                margin: 6px 10px 0;
                overflow-x: hidden;
                overflow-y: auto
            }

            #sidebar-toggle {
                display: none
            }

            .md-mobile-toggle {
                align-items: center;
                background: #fff;
                border: 0;
                color: #073780;
                display: flex;
                flex: 0 0 auto;
                font: 700 14px/1.4 Arial, Helvetica, sans-serif;
                gap: 12px;
                min-height: 48px;
                padding: 12px 16px;
                text-align: left;
                width: 100%
            }

            .md-mobile-toggle:focus-visible {
                outline: 2px solid #073780;
                outline-offset: -2px
            }

            .md-side {
                flex: 0 0 auto;
                overflow: visible;
                transform: none
            }

            .md-shell.sidebar-collapsed .md-side {
                display: none
            }

            .md-shell.sidebar-collapsed {
                gap: 10px
            }

            .md-side-title,
            .md-side > .md-side-bottom {
                display: none
            }

            .md-content.loa-main {
                flex: 0 0 auto;
                height: auto;
                min-height: 0;
                overflow: visible;
                padding: 16px
            }

            .md-content-identity {
                display: grid;
                margin: 36px 0 10px
            }

            .md-content .page-header {
                margin: -16px -16px 16px;
                padding: 0 15px
            }
        }
    </style>
    @stack('styles')
    <link rel="stylesheet" href="{{ asset('css/master-data-tables.css') }}">
    <link rel="stylesheet" href="{{ asset('css/header.css') }}">
</head>

<body class="loa-portal @hasSection('mobile_bottom_nav') prs-has-bottom-nav @endif">
    @include('partials.header', [
        'headerTitle' => trim($__env->yieldContent('header_title', 'Human Resource Information System')),
        'showSidebarToggle' => true,
    ])
    <div class="md-shell">
        <button class="md-mobile-toggle" id="mobile-sidebar-toggle" type="button"
            aria-controls="master-data-sidebar" aria-expanded="false">
            <i class="fa fa-th-large" aria-hidden="true"></i> Menu navigasi
        </button>
        <aside class="md-side" id="master-data-sidebar">
            <div class="md-side-title">
                <strong><span>HRIS</span> Panel</strong>
                <small>Pengelolaan Sumber Daya Manusia</small>
            </div>
            <nav class="md-nav" aria-label="Menu HRIS">
                @hasSection('sidebar')
                    @yield('sidebar')
                @else
                    <a class="md-nav-link {{ request()->routeIs('*.dashboard') ? 'active' : '' }}"
                        href="{{ route('dashboard') }}"
                        @if (request()->routeIs('*.dashboard')) aria-current="page" @endif>
                        <i class="fa fa-tachometer md-nav-icon" aria-hidden="true"></i>Dashboard
                    </a>
                    <a class="md-nav-link" href="#">
                        <i class="fa fa-users md-nav-icon" aria-hidden="true"></i>Data Karyawan
                    </a>
                    <a class="md-nav-link" href="#">
                        <i class="fa fa-id-badge md-nav-icon" aria-hidden="true"></i>Data Jabatan
                    </a>
                    <a class="md-nav-link" href="">
                        <i class="fa fa-sitemap md-nav-icon" aria-hidden="true"></i>Data Divisi
                    </a>
                    <button class="md-parent" id="absensi-menu-toggle" type="button" aria-expanded="false"
                        aria-controls="absensi-submenu">
                        <i class="fa fa-calendar-check-o md-nav-icon" aria-hidden="true"></i>Absensi &amp; QR
                        <i class="fa fa-chevron-down" aria-hidden="true"></i>
                    </button>
                    <div class="md-sub" id="absensi-submenu">
                        <a class="md-nav-link" href="#">
                            <i class="fa fa-circle-o md-nav-icon" aria-hidden="true"></i>Rekap Absensi
                        </a>
                        <a class="md-nav-link" href="#">
                            <i class="fa fa-circle-o md-nav-icon" aria-hidden="true"></i>QR Absensi
                        </a>
                        <a class="md-nav-link" href="#">
                            <i class="fa fa-circle-o md-nav-icon" aria-hidden="true"></i>Registrasi Wajah
                        </a>
                    </div>
                    <a class="md-nav-link" href="#">
                        <i class="fa fa-clock-o md-nav-icon" aria-hidden="true"></i>Pengajuan Lembur
                    </a>
                    <a class="md-nav-link" href="#">
                        <i class="fa fa-credit-card md-nav-icon" aria-hidden="true"></i>Pinjaman Karyawan
                    </a>
                    <a class="md-nav-link" href="#">
                        <i class="fa fa-cog md-nav-icon" aria-hidden="true"></i>Pengaturan
                    </a>
                @endif
            </nav>
            <div class="md-side-bottom">
                @include('partials.identity')
            </div>
        </aside>
        <main class="md-content loa-main">
            @yield('content')
            <div class="md-side-bottom md-content-identity">
                @include('partials.identity')
            </div>
        </main>
    </div>
    @yield('mobile_bottom_nav')
    @stack('modals')
    <script src="{{ asset($template . '/bower_components/jquery/js/jquery.min.js') }}"></script>
    <script src="{{ asset($template . '/bower_components/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset($template . '/bower_components/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset($template . '/bower_components/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset($template . '/bower_components/datatables.net-responsive/js/dataTables.responsive.min.js') }}">
    </script>
    <script
        src="{{ asset($template . '/bower_components/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}">
    </script>
    <script>
        (function() {
            const shell = document.querySelector('.md-shell');
            const toggle = document.getElementById('sidebar-toggle');
            const mobileToggle = document.getElementById('mobile-sidebar-toggle');
            const sidebar = document.getElementById('master-data-sidebar');
            const mobile = window.matchMedia('(max-width: 800px)');
            const desktopStorageKey = 'hris-sidebar-collapsed';
            let mobileCollapsed = true;
            let wasMobile = mobile.matches;

            function setCollapsed(collapsed) {
                if (!shell || !sidebar) {
                    return;
                }
                shell.classList.toggle('sidebar-collapsed', collapsed);
                if (toggle) {
                    toggle.setAttribute('aria-expanded', String(!collapsed));
                }
                if (mobileToggle) {
                    mobileToggle.setAttribute('aria-expanded', String(!collapsed));
                }
                sidebar.inert = collapsed;
                sidebar.setAttribute('aria-hidden', String(collapsed));
            }

            function restoreState() {
                const saved = localStorage.getItem(desktopStorageKey);
                setCollapsed(mobile.matches ? mobileCollapsed : saved === 'true');
            }

            function toggleSidebar() {
                if (!shell) {
                    return;
                }
                const collapsed = !shell.classList.contains('sidebar-collapsed');
                setCollapsed(collapsed);
                if (mobile.matches) {
                    mobileCollapsed = collapsed;
                } else {
                    localStorage.setItem(desktopStorageKey, String(collapsed));
                }
            }

            restoreState();
            window.addEventListener('pageshow', function(event) {
                if (event.persisted) {
                    mobileCollapsed = true;
                    if (mobile.matches) setCollapsed(true);
                }
            });
            window.addEventListener('resize', function() {
                if (mobile.matches !== wasMobile) {
                    wasMobile = mobile.matches;
                    restoreState();
                }
            });
            if (toggle) {
                toggle.addEventListener('click', toggleSidebar);
            }
            if (mobileToggle) {
                mobileToggle.addEventListener('click', toggleSidebar);
            }

            window.closeMobileSidebar = function() {
                if (mobile.matches) {
                    mobileCollapsed = true;
                    setCollapsed(true);
                }
            };

            document.querySelectorAll('.md-parent').forEach(function(parentButton) {
                parentButton.addEventListener('click', function() {
                    const expanded = parentButton.getAttribute('aria-expanded') === 'true';
                    parentButton.setAttribute('aria-expanded', String(!expanded));
                });
            });
        })();
    </script>
    @stack('scripts')
</body>

</html>
