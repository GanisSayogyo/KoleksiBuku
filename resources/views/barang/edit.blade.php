@extends('layouts.main.app')

@section('title', 'Edit Barang')

@section('content')
<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">

                <h4>Edit Barang</h4>

                <form method="POST" action="{{ route('barang.update', $barang->id_barang) }}">
                    @csrf

                    <div class="form-group">
                        <label>Nama Barang</label>
                        <input type="text"
                               name="nama"
                               class="form-control"
                               value="{{ $barang->nama }}"
                               required>
                    </div>

                    <div class="form-group">
                        <label>Harga</label>
                        <input type="number"
                               name="harga"
                               class="form-control"
                               value="{{ $barang->harga }}"
                               required>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        Update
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