@extends('layouts.main.app')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login | Koleksi Buku</title>

    <link rel="stylesheet" href="{{ asset('assets/vendors/css/vendor.bundle.base.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>
<body>

<div class="container-scroller">
    <div class="container-fluid page-body-wrapper full-page-wrapper">
        <div class="content-wrapper d-flex align-items-center auth">
            <div class="row w-100">
                <div class="col-lg-4 mx-auto">
                    <div class="auth-form-light text-left p-5">
                        <h4>Login</h4>
                        <h6 class="font-weight-light">Masuk ke Koleksi Buku</h6>

                        <form method="POST" action="{{ route('authenticate') }}">
                            @csrf

                            <div class="form-group">
                                <input type="email" name="email" class="form-control"
                                    placeholder="Email" required autofocus>
                            </div>

                            <div class="form-group">
                                <input type="password" name="password" class="form-control"
                                    placeholder="Password" required>
                            </div>

                            <div class="mt-3">
                                <button type="submit"
                                    class="btn btn-block btn-gradient-primary btn-lg font-weight-medium auth-form-btn">
                                    LOGIN
                                </button>
                            </div>

                        </form>

                        <div class="mt-3 text-center">
                            <a href="{{ url('/auth/google') }}"
                            class="btn btn-block btn-danger btn-lg font-weight-medium auth-form-btn">
                                <i class="mdi mdi-google mr-2"></i>
                                Login with Google
                            </a>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="{{ asset('assets/vendors/js/vendor.bundle.base.js') }}"></script>
</body>
</html>