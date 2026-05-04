@extends('layouts.main.app')

@section('title', 'Tambah Barang')

@section('content')
<div class="row">
    <div class="col-md-6 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">

                <h4 class="card-title">Tambah Barang</h4>

                <form method="POST" action="{{ route('barang.store') }}">
                    @csrf

                    <div class="form-group">
                        <label>Nama Barang</label>
                        <input type="text"
                               class="form-control"
                               name="nama"
                               placeholder="Contoh: Pensil"
                               required>
                    </div>

                    <div class="form-group">
                        <label>Harga</label>
                        <input type="number"
                               class="form-control"
                               name="harga"
                               placeholder="Contoh: 2000"
                               required>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        Simpan
                    </button>

                    <a href="{{ route('barang.index') }}" class="btn btn-light">
                        Batal
                    </a>
                </form>

            </div>
        </div>
    </div>
</div>
@endsection