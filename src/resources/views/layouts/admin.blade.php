<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8" />
    <title>@yield('title') | {{ $companyName }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="Premium Multipurpose Admin & Dashboard Template" name="description" />
    <meta content="Themesbrand" name="author" />
    <!-- App favicon -->
    <link rel="shortcut icon" href="{{ asset('assets/images/favicon.ico') }}">

    <!-- preloader css -->
    <link rel="stylesheet" href="{{ asset('assets/css/preloader.min.css') }}" type="text/css" />

    <!-- Bootstrap Css -->
    <link href="{{ asset('assets/css/bootstrap.min.css') }}" id="bootstrap-style" rel="stylesheet" type="text/css" />
    <!-- Icons Css -->
    <link href="{{ asset('assets/css/icons.min.css') }}" rel="stylesheet" type="text/css" />
    <!-- App Css-->
    <link href="{{ asset('assets/css/app.min.css') }}" id="app-style" rel="stylesheet" type="text/css" />
    
    <style>
        :root {
            --bs-primary: #2f80b7;
            --bs-primary-rgb: 47, 128, 183;
            --bs-link-color: #256b9a;
            --bs-link-hover-color: #1d567d;
            --bs-sidebar-menu-item-active-color: #256b9a;
            --bs-sidebar-menu-item-hover-color: #256b9a;
            --bs-sidebar-menu-item-hover-effact-color: rgba(47, 128, 183, .18);
            --cms-primary: #2f80b7;
            --cms-primary-dark: #1d567d;
            --cms-primary-soft: #e8f4fb;
            --cms-border: #c9e4f4;
        }

        .btn-primary {
            --bs-btn-bg: var(--cms-primary);
            --bs-btn-border-color: var(--cms-primary);
            --bs-btn-hover-bg: var(--cms-primary-dark);
            --bs-btn-hover-border-color: var(--cms-primary-dark);
            --bs-btn-active-bg: var(--cms-primary-dark);
            --bs-btn-active-border-color: var(--cms-primary-dark);
        }

        .bg-primary,
        .avatar-title.bg-primary {
            background-color: var(--cms-primary) !important;
        }

        .text-primary {
            color: var(--cms-primary-dark) !important;
        }

        .bg-soft-primary,
        .bg-primary-subtle {
            background-color: var(--cms-primary-soft) !important;
        }

        .text-primary,
        .text-primary-emphasis {
            color: var(--cms-primary-dark) !important;
        }

        a {
            color: var(--cms-primary-dark);
        }

        a:hover {
            color: #0369a1;
        }

        .vertical-menu,
        #page-topbar,
        .navbar-brand-box {
            border-color: var(--cms-border) !important;
        }

        .mm-active > a,
        .mm-active .active,
        #sidebar-menu ul li a:hover,
        #sidebar-menu ul li a:hover i,
        #sidebar-menu ul li a:hover svg {
            color: var(--cms-primary-dark) !important;
        }

        .mm-active > a svg,
        .mm-active .active svg {
            color: var(--cms-primary-dark) !important;
            fill: rgba(47, 128, 183, .18) !important;
        }

        .btn-soft-primary {
            color: var(--cms-primary-dark) !important;
            background-color: var(--cms-primary-soft) !important;
            border-color: transparent !important;
        }

        .btn-soft-primary:hover {
            color: #fff !important;
            background-color: var(--cms-primary) !important;
        }

        .nav-tabs-custom .nav-item .nav-link::after {
            background: var(--cms-primary) !important;
        }

        .nav-tabs-custom .nav-item .nav-link.active {
            color: var(--cms-primary-dark) !important;
        }

        .pace .pace-progress {
            background: var(--cms-primary) !important;
        }

        .pace .pace-activity {
            background: var(--cms-primary) !important;
        }
        
        body {
            font-size: 0.875rem;
        }

        .table-responsive {
            padding-bottom: 20px;
        }

        @media (max-width: 767.98px) {
            .table-responsive {
                overflow-x: auto !important;
                -webkit-overflow-scrolling: touch;
            }
            .page-content {
                padding: calc(70px + 12px) 12px 60px 12px !important;
            }
            .card-body {
                padding: 1rem;
            }
            .font-size-24 {
                font-size: 1.25rem !important;
            }
            .avatar-sm {
                height: 2.5rem;
                width: 2.5rem;
            }
        }

        /* Adjust card height for smaller devices */
        @media (max-width: 575.98px) {
            .card-h-100 {
                height: auto !important;
                margin-bottom: 1rem;
            }
        }

        /* Impersonate Banner Fixes */
        .impersonate-banner {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: 40px;
            z-index: 1060; /* Higher than topbar */
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .body-impersonating #page-topbar {
            top: 40px !important;
        }
        
        .body-impersonating .vertical-menu {
            top: 110px !important; /* Original 70px + 40px banner */
        }
        
        .body-impersonating .main-content {
            margin-top: 40px !important;
        }

        @media (max-width: 991.98px) {
            .body-impersonating .vertical-menu {
                top: 40px !important;
            }
        }
    </style>
    
    @stack('css')
</head>

<body {{ session()->has('impersonate') ? 'class=body-impersonating' : '' }}>
    @if(session()->has('impersonate'))
        <div class="impersonate-banner bg-danger text-white py-2 px-3 text-center fw-bold shadow-sm">
            <i class="mdi mdi-account-switch me-2"></i> 
            Anda sedang masuk sebagai {{ auth()->user()->name }}. 
            <a href="{{ route('users.stop-impersonate') }}" class="btn btn-xs btn-light ms-3 fw-bold py-0" style="font-size: 11px;">KEMBALI KE ADMIN</a>
        </div>
    @endif
    <div id="layout-wrapper">
        @include('layouts.partials.topbar')
        @include('layouts.partials.sidebar')

        <div class="main-content">
            <div class="page-content">
                <div class="container-fluid">
                    <!-- start page title -->
                    <div class="row">
                        <div class="col-12">
                            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                                <h4 class="mb-sm-0 font-size-18">@yield('page-title')</h4>

                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item"><a href="javascript: void(0);">@yield('breadcrumb-parent', 'Dashboard')</a></li>
                                        <li class="breadcrumb-item active">@yield('breadcrumb-active')</li>
                                    </ol>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- end page title -->

                    @yield('content')
                </div>
            </div>
            @include('layouts.partials.footer')
        </div>
    </div>

    <!-- JAVASCRIPT -->
    <script src="{{ asset('assets/libs/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/libs/metismenu/metisMenu.min.js') }}"></script>
    <script src="{{ asset('assets/libs/simplebar/simplebar.min.js') }}"></script>
    <script src="{{ asset('assets/libs/node-waves/waves.min.js') }}"></script>
    <script src="{{ asset('assets/libs/feather-icons/feather.min.js') }}"></script>
    <!-- pace js -->
    <script src="{{ asset('assets/libs/pace-js/pace.min.js') }}"></script>

    <script src="{{ asset('assets/js/app.js') }}"></script>
    <script>
        // Global fix for dropdowns in responsive tables to prevent clipping
        $(document).on('shown.bs.dropdown', '.table-responsive', function (e) {
            var $menu = $(e.target).find('.dropdown-menu');
            if ($menu.length) {
                var $container = $(this);
                var menuOffset = $menu.offset();
                var containerOffset = $container.offset();
                var containerHeight = $container.outerHeight();
                
                // If menu goes beyond container bottom, add padding
                var spaceNeeded = (menuOffset.top + $menu.outerHeight()) - (containerOffset.top + containerHeight);
                if (spaceNeeded > 0) {
                    $container.css('padding-bottom', spaceNeeded + 20);
                }
            }
        }).on('hide.bs.dropdown', '.table-responsive', function (e) {
            $(this).css('padding-bottom', '');
        });
    </script>
    @stack('js')
</body>
</html>
