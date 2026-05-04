@extends('layouts.main.app')

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>OTP | Koleksi Buku</title>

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

                        <h4>Verifikasi OTP</h4>
                        <h6 class="font-weight-light">
                            Masukkan kode OTP yang dikirim ke email kamu
                        </h6>

                        @if(session('error'))
                            <div class="alert alert-danger mt-2">
                                {{ session('error') }}
                            </div>
                        @endif

                        <form method="POST" action="/otp">
                            @csrf

                            <div class="form-group mt-3">
                                <input type="text"
                                    name="otp"
                                    maxlength="6"
                                    class="form-control"
                                    placeholder="Masukkan OTP"
                                    required autofocus>
                            </div>

                            <div class="mt-3">
                                <button type="submit"
                                    class="btn btn-block btn-gradient-primary btn-lg font-weight-medium auth-form-btn">
                                    VERIFIKASI
                                </button>
                            </div>

                        </form>

                        <div class="mt-3 text-center">
                            <small class="text-muted">
                                Tidak menerima OTP? cek email spam
                            </small>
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