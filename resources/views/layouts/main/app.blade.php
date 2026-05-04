<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Koleksi Buku')</title>

    @include('layouts.partials.styleglobal')
    @yield('style')

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>

<div class="container-scroller">

    @include('layouts.partials.navbar')

    <div class="container-fluid page-body-wrapper">
        @include('layouts.partials.sidebar')

        <div class="main-panel">
            <div class="content-wrapper">
                @yield('content')
            </div>

            @include('layouts.partials.footer')
        </div>
    </div>

</div>

@include('layouts.partials.javascriptglobal')

@yield('script')

<!-- AJAX CSRF SETUP -->
<script>
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': csrfToken
        }
    });
</script>

@stack('scripts')

</body>
</html>