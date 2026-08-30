<!DOCTYPE html>
<html class="no-js" lang="id">

<head>

    <!-- Basic Page Needs -->
    <meta charset="utf-8">

    <title>@yield('title', 'PavingBalap')</title>

    <meta name="description"
          content="@yield('description', 'PavingBalap')">

    <meta name="author" content="PavingBalap">

    <!-- Mobile Specific Metas -->
    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <!-- CSS -->
    <link rel="stylesheet"
          href="{{ asset('frontend/assets/css/base.css') }}">

    <link rel="stylesheet"
          href="{{ asset('frontend/assets/css/vendor.css') }}">

    <link rel="stylesheet"
          href="{{ asset('frontend/assets/css/main.css') }}">

    <!-- JS -->
    <script src="{{ asset('frontend/assets/js/modernizr.js') }}"></script>

    <script src="{{ asset('frontend/assets/js/pace.min.js') }}"></script>

    <!-- Favicon -->
    <link rel="shortcut icon"
          href="{{ asset('frontend/assets/favicon.ico') }}"
          type="image/x-icon">

    <link rel="icon"
          href="{{ asset('frontend/assets/favicon.ico') }}"
          type="image/x-icon">

    @stack('styles')

</head>

<body id="top">

    {{-- NAVBAR --}}
    @include('frontend.layouts.navbar')

    {{-- CONTENT --}}
    @yield('content')

    {{-- FOOTER --}}
    @include('frontend.layouts.footer')


    <!-- JavaScript -->
    <script src="{{ asset('frontend/assets/js/jquery-2.1.3.min.js') }}"></script>

    <script src="{{ asset('frontend/assets/js/plugins.js') }}"></script>

    <script src="{{ asset('frontend/assets/js/main.js') }}"></script>

    <script src="{{ asset('frontend/assets/js/script.js') }}"></script>

    @stack('scripts')

</body>

</html>