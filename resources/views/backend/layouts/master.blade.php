<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'PavingBalap')</title>

    <!-- Vendor CSS -->
    <link rel="stylesheet" href="{{ asset('backend/assets/vendors/mdi/css/materialdesignicons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('backend/assets/vendors/ti-icons/css/themify-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('backend/assets/vendors/css/vendor.bundle.base.css') }}">
    <link rel="stylesheet" href="{{ asset('backend/assets/vendors/font-awesome/css/font-awesome.min.css') }}">
    
    <!-- Template Main CSS -->
    <link rel="stylesheet" href="{{ asset('backend/assets/css/style.css') }}">

    <!-- Layout Fixes & Overrides -->
    <style>
        * {
            box-sizing: border-box;
        }

        html, body {
            width: 100%;
            min-height: 100vh;
            margin: 0;
            padding: 0;
            overflow-x: hidden;
            background: #191c24 !important;
        }

        .container-scroller {
            width: 100%;
            min-height: 100vh;
            background: #191c24 !important;
        }

        /* 1. NAVBAR FIXED */
        .navbar {
            position: fixed !important;
            top: 0 !important;
            left: 0 !important;
            width: 100% !important;
            height: 70px !important;
            z-index: 1100 !important;
        }

        /* 2. BODY WRAPPER TANPA GAP */
        .page-body-wrapper {
            width: 100% !important;
            min-height: calc(100vh - 70px) !important;
            padding-top: 70px !important;
            margin-top: 0 !important;
            display: flex !important;
            background: #191c24 !important;
        }

        /* 3. SIDEBAR FIXED */
        .sidebar {
            position: fixed !important;
            top: 70px !important;
            left: 0 !important;
            width: 244px !important;
            height: calc(100vh - 70px) !important;
            margin: 0 !important;
            padding: 0 !important;
            z-index: 1000 !important;
            overflow-y: auto;
        }

        /* 4. MAIN PANEL */
        .main-panel {
            width: calc(100% - 244px) !important;
            min-height: calc(100vh - 70px) !important;
            margin-left: 244px !important;
            margin-top: 0 !important;
            display: flex !important;
            flex-direction: column !important;
            background: #191c24 !important;
        }

        /* 5. CONTENT WRAPPER */
        .content-wrapper {
            width: 100% !important;
            flex-grow: 1 !important;
            margin: 0 !important;
            padding: 20px !important;
            background: #191c24 !important;
            display: flow-root !important;
        }

        .content-wrapper > * {
            margin-top: 0 !important;
        }

        .content-wrapper .card {
            width: 100%;
        }

        .table-responsive {
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .footer {
            width: 100% !important;
            margin: 0 !important;
            background: #191c24 !important;
        }

        /* RESPONSIVE TABLET & MOBILE */
        @media (max-width: 991px) {
            .sidebar {
                left: 0 !important;
                transform: translateX(-100%) !important;
                transition: transform 0.3s ease;
            }

            body.sidebar-open .sidebar,
            .sidebar.active {
                transform: translateX(0) !important;
            }

            .main-panel {
                width: 100% !important;
                margin-left: 0 !important;
            }

            .content-wrapper {
                padding: 15px !important;
            }
        }

        @media (max-width: 575px) {
            .content-wrapper {
                padding: 10px !important;
            }

            .row {
                margin-left: -5px;
                margin-right: -5px;
            }

            .row > [class*="col-"] {
                padding-left: 5px;
                padding-right: 5px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    <div class="container-scroller">

        @include('backend.layouts.navbar')

        <div class="page-body-wrapper">

            @include('backend.layouts.sidebar')

            <div class="main-panel">

                <div class="content-wrapper">
                    @yield('content')
                </div>

                @include('backend.layouts.footer')

            </div>

        </div>

    </div>

    <!-- Vendor & Custom JS -->
    <script src="{{ asset('backend/assets/vendors/js/vendor.bundle.base.js') }}"></script>
    <script src="{{ asset('backend/assets/js/off-canvas.js') }}"></script>
    <script src="{{ asset('backend/assets/js/misc.js') }}"></script>
    <script src="{{ asset('backend/assets/js/settings.js') }}"></script>
    <script src="{{ asset('backend/assets/js/todolist.js') }}"></script>

    @stack('scripts')

</body>
</html>