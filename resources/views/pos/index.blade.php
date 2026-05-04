@extends('layouts.main.app')

@section('title', 'POS Kasir')

@section('content')
<div class="card">
    <div class="card-body">

        <h4>Point Of Sales</h4>

        <!-- INPUT -->
        <input type="text" id="kode" class="form-control mb-2" placeholder="Kode Barang">
        <input type="text" id="nama" class="form-control mb-2" placeholder="Nama Barang" readonly>
        <input type="text" id="harga" class="form-control mb-2" placeholder="Harga" readonly>
        <input type="number" id="jumlah" class="form-control mb-2" value="1" min="1">

        <button id="tambah" class="btn btn-primary mb-3" disabled>Tambahkan</button>

        <!-- TABLE -->
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama</th>
                    <th>Harga</th>
                    <th>Jumlah</th>
                    <th>Subtotal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody id="tableBody"></tbody>
        </table>

        <h5>Total: Rp <span id="total">0</span></h5>

        <button id="bayar" class="btn btn-success">Bayar</button>

    </div>
</div>

{{-- SCRIPT --}}
<script>
document.addEventListener("DOMContentLoaded", function(){

    let items = [];

    const kode = document.getElementById("kode");
    const nama = document.getElementById("nama");
    const harga = document.getElementById("harga");
    const jumlah = document.getElementById("jumlah");
    const tambah = document.getElementById("tambah");
    const tableBody = document.getElementById("tableBody");
    const totalEl = document.getElementById("total");

    // ================== ENTER AMBIL BARANG ==================
    kode.addEventListener("keydown", function(e){
        if(e.key === "Enter"){
            e.preventDefault();

            if(!kode.value) return;

            fetch(`/barang/${kode.value}`)
            .then(res => res.json())
            .then(res => {
                console.log(res); // debug

                if(res.status){
                    nama.value = res.data.nama;
                    harga.value = parseInt(res.data.harga);
                    jumlah.value = 1;
                    tambah.disabled = false;
                    jumlah.focus(); // langsung ke jumlah
                } else {
                    alert("Barang tidak ditemukan");
                    resetInput();
                }
            })
            .catch(() => {
                alert("Error ambil data barang");
                resetInput();
            });
        }
    });

    // ================== TAMBAH ==================
    tambah.addEventListener("click", function(){

        let k = kode.value;
        let n = nama.value;
        let h = parseInt(harga.value);
        let j = parseInt(jumlah.value);

        if(!k || j <= 0) return;

        let existing = items.find(i => i.id_barang === k);

        if(existing){
            existing.jumlah += j;
            existing.subtotal = existing.jumlah * existing.harga;
        } else {
            items.push({
                id_barang: k,
                nama: n,
                harga: h,
                jumlah: j,
                subtotal: h * j
            });
        }

        resetInput();
        render();
    });

    // ================== RENDER ==================
    function render(){
        let html = "";
        let total = 0;

        items.forEach((item, index) => {
            total += item.subtotal;

            html += `
            <tr>
                <td>${item.id_barang}</td>
                <td>${item.nama}</td>
                <td>${item.harga}</td>
                <td>
                    <input type="number" value="${item.jumlah}" min="1"
                    onchange="updateJumlah(${index}, this.value)">
                </td>
                <td>${item.subtotal}</td>
                <td>
                    <button onclick="hapusItem(${index})" class="btn btn-danger btn-sm">Hapus</button>
                </td>
            </tr>`;
        });

        tableBody.innerHTML = html;
        totalEl.innerText = total;
    }

    // ================== UPDATE ==================
    window.updateJumlah = function(index, value){
        value = parseInt(value);
        if(value <= 0) return;

        items[index].jumlah = value;
        items[index].subtotal = value * items[index].harga;

        render();
    }

    // ================== HAPUS ==================
    window.hapusItem = function(index){
        items.splice(index, 1);
        render();
    }

    // ================== RESET ==================
    function resetInput(){
        kode.value = "";
        nama.value = "";
        harga.value = "";
        jumlah.value = 1;
        tambah.disabled = true;
        kode.focus(); // balik ke input kode
    }

    // ================== BAYAR ==================
    document.getElementById("bayar").addEventListener("click", function(){

        if(items.length === 0){
            alert("Belum ada barang");
            return;
        }

        fetch("/pos/simpan", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute("content")
            },
            body: JSON.stringify({
                total: parseInt(totalEl.innerText),
                items: items
            })
        })
        .then(res => res.json())
        .then(res => {
            if(res.status){
                Swal.fire("Berhasil", "Transaksi disimpan", "success");
                items = [];
                render();
                resetInput();
            }
        })
        .catch(() => {
            alert("Gagal simpan transaksi");
        });

    });

});
</script>

@endsection