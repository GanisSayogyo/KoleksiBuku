@extends('layouts.main.app')

@section('title', 'Tambah Kategori')

@section('content')
<div class="row">
    <div class="col-md-6 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">

                <h4 class="card-title">Tambah Buku</h4>
                <p class="card-description">
                    Masukkan data buku
                </p>

                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('buku.store') }}">
                    @csrf

                    <div class="form-group">
                        <label for="id_kategori">Kategori Buku</label>
                        <select name="id_kategori"
                                id="id_kategori"
                                class="form-control"
                                required>
                            <option value="">-- Pilih Kategori --</option>
                            @foreach ($kategori as $k)
                                <option value="{{ $k->IDKATEGORI }}">
                                    {{ $k->NAMA_KATEGORI }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="kode_buku"> Kode Buku</label>
                        <input type="text"
                               class="form-control"
                               id="kode_buku"
                               name="kode_buku"
                               placeholder="Contoh: B001"
                               required>
                    </div>

                    <div class="form-group
">
                        <label for="judul_buku"> Judul Buku</label>
                        <input type="text"
                               class="form-control"
                               id="judul_buku"
                               name="judul_buku"
                               placeholder="Contoh: Laskar Pelangi"
                               required>
                    </div>

                    <div class="form-group">
                        <label for="pengarang_buku"> Pengarang Buku</label>
                        <input type="text"
                               class="form-control"
                               id="pengarang_buku"
                               name="pengarang_buku"
                               placeholder="Contoh: Andrea Hirata"
                               required>
                    </div>

                    <button type="submit" class="btn btn-primary mr-2">
                        Simpan
                    </button>

                    <a href="/buku" class="btn btn-light">
                        Batal
                    </a>
                </form>

            </div>
        </div>
    </div>
</div>
@endsection