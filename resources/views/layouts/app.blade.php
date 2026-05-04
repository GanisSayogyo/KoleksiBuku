<!doctype html>
<html>
<head>
    <meta charset="utf-8">

    <!-- ✅ CSRF TOKEN -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Laravel')</title>

    <!-- CSS -->
    @vite(['resources/sass/app.scss'])

    <!-- ✅ jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- ✅ SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>

<div class="container mt-4">
    @yield('content')
</div>

<!-- JS Laravel -->
@vite(['resources/js/app.js'])

<!-- ✅ SET CSRF GLOBAL -->
<script>
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': csrfToken
        }
    });
</script>

<!-- 🔥 PENTING: stack script -->
@stack('scripts')

</body>
</html>