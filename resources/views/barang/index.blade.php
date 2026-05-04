@extends('layouts.main.app')

@section('title', 'Data Barang')

@section('content')
<div class="row">
    <div class="col-md-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">

                <div class="d-flex justify-content-between mb-3">
                    <h4>Data Barang</h4>
                    <a href="{{ route('barang.create') }}" class="btn btn-primary">
                        + Tambah Barang
                    </a>
                </div>

                <form id="formCetak" method="POST" action="{{ route('barang.cetak') }}">
                    @csrf

                    <table class="table table-bordered" id="tableBarang">
                        <thead>
                            <tr>
                                <th>Pilih</th>
                                <th>No</th>
                                <th>ID</th>
                                <th>Nama</th>
                                <th>Harga</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($barang as $b)
                            <tr>
                                <td>
                                    <input type="checkbox" name="selected[]" value="{{ $b->id_barang }}">
                                </td>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $b->id_barang }}</td>
                                <td>{{ $b->nama }}</td>
                                <td>Rp {{ number_format($b->harga) }}</td>
                                <td>
                                    <a href="{{ route('barang.edit', $b->id_barang) }}" class="btn btn-warning btn-sm">
                                        Edit
                                    </a>

                                    <button type="button"
                                            onclick="hapusBarang('{{ $b->id_barang }}')"
                                            class="btn btn-danger btn-sm">
                                        Hapus
                                    </button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <div class="row mt-3">
                        <div class="col-md-2">
                            <label>X</label>
                            <input type="number" name="x" class="form-control" min="1" max="5" required>
                        </div>
                        <div class="col-md-2">
                            <label>Y</label>
                            <input type="number" name="y" class="form-control" min="1" max="8" required>
                        </div>
                    </div>

                    <!-- 🔥 BUTTON SPINNER -->
                    <button type="button" id="btnSubmit" class="btn btn-success mt-3">
                        <span id="btnText">Cetak Label</span>
                        <span id="btnLoading" style="display:none;">
                            <i class="fa fa-spinner fa-spin"></i> Loading...
                        </span>
                    </button>

                </form>

            </div>
        </div>
    </div>
</div>

<!-- 🔥 SCRIPT UTAMA -->
<script>
document.getElementById("btnSubmit").addEventListener("click", function () {

    let form = document.getElementById("formCetak");

    // VALIDASI
    if (!form.checkValidity()) {
        form.reportValidity();
        return;
    }

    let checked = document.querySelectorAll('input[name="selected[]"]:checked');
    if (checked.length === 0) {
        alert('Pilih minimal 1 barang!');
        return;
    }

    // SPINNER ON
    document.getElementById("btnText").style.display = "none";
    document.getElementById("btnLoading").style.display = "inline";

    this.disabled = true;

    // 🔥 DELAY BIAR KELIATAN
    setTimeout(() => {
        form.submit();
    }, 800); // 0.8 detik
});


// 🔥 HAPUS BARANG
function hapusBarang(id) {
    if(confirm('Yakin hapus?')) {
        let form = document.createElement('form');
        form.method = 'POST';
        form.action = '/barang/' + id;

        let csrf = document.createElement('input');
        csrf.type = 'hidden';
        csrf.name = '_token';
        csrf.value = '{{ csrf_token() }}';

        let method = document.createElement('input');
        method.type = 'hidden';
        method.name = '_method';
        method.value = 'DELETE';

        form.appendChild(csrf);
        form.appendChild(method);

        document.body.appendChild(form);
        form.submit();
    }
}
</script>

<!-- 🔥 DATATABLE -->
<script>
$(document).ready(function() {
    $('#tableBarang').DataTable();
});
</script>

@endsection