@extends('layouts.main.app')

@section('title', 'Scan Barcode')

@section('content')
<div class="card">
    <div class="card-body">

        <h4>Scan Barcode Barang</h4>

        <div id="reader" style="width:300px;"></div>

        <hr>

        <h5>Hasil Scan:</h5>
        <p><b>ID:</b> <span id="id_barang">-</span></p>
        <p><b>Nama:</b> <span id="nama">-</span></p>
        <p><b>Harga:</b> <span id="harga">-</span></p>

    </div>
</div>

{{-- 🔊 SOUND BEEP --}}
<audio id="beep" src="/beep.mp3"></audio>

{{-- LIBRARY --}}
<script src="https://unpkg.com/html5-qrcode"></script>

<script>
$(document).ready(function(){

    let scanner;

    function onScanSuccess(decodedText) {

        console.log("Barcode:", decodedText);

        // 🔊 BEEP
        document.getElementById("beep").play();

        // ⛔ STOP SCANNER
        scanner.stop();

        // 🔥 AMBIL DATA BARANG DARI SERVER
        $.ajax({
            url: "/barang/" + decodedText,
            method: "GET",
            success: function(res){

                if(res.status){

                    $("#id_barang").text(res.data.id_barang);
                    $("#nama").text(res.data.nama);
                    $("#harga").text("Rp " + res.data.harga);

                } else {
                    alert("Barang tidak ditemukan");
                }

            },
            error: function(){
                alert("Gagal ambil data");
            }
        });
    }

    scanner = new Html5Qrcode("reader");

    Html5Qrcode.getCameras().then(devices => {

        if (devices && devices.length) {

            let cameraId = devices[0].id;

            scanner.start(
                cameraId,
                {
                    fps: 10,
                    qrbox: 250
                },
                onScanSuccess
            );

        }

    }).catch(err => {
        console.error(err);
    });

});
</script>

@endsection