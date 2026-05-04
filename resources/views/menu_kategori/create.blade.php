@extends('layouts.main.app')

@section('title', 'Tambah Kategori')

@section('content')
<div class="row">
    <div class="col-md-6 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">

                <h4 class="card-title">Tambah Kategori</h4>
                <p class="card-description">
                    Masukkan nama kategori buku
                </p>

                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('kategori.store') }}">
                    @csrf

                    <div class="form-group">
                        <label for="nama_kategori">Nama Kategori</label>
                        <input type="text"
                               class="form-control"
                               id="nama_kategori"
                               name="nama_kategori"
                               placeholder="Contoh: Novel"
                               required>
                    </div>

                    <button type="submit" class="btn btn-primary mr-2">
                        Simpan
                    </button>

                    <a href="/kategori" class="btn btn-light">
                        Batal
                    </a>
                </form>

            </div>
        </div>
    </div>
</div>
@endsection