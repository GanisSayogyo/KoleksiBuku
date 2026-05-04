@extends('layouts.main.app')

@section('title', 'Wilayah Indonesia')

@section('content')
<div class="card">
    <div class="card-body">

        <h4>Pilih Wilayah Indonesia</h4>

        <select id="provinsi" class="form-control mb-2">
            <option value="">Pilih Provinsi</option>
        </select>

        <select id="kota" class="form-control mb-2" disabled>
            <option value="">Pilih Kota</option>
        </select>

        <select id="kecamatan" class="form-control mb-2" disabled>
            <option value="">Pilih Kecamatan</option>
        </select>

        <select id="kelurahan" class="form-control" disabled>
            <option value="">Pilih Kelurahan</option>
        </select>

    </div>
</div>

{{-- SCRIPT JQUERY --}}
<script>
$(document).ready(function () {

    console.log("🔥 JQUERY START");

    let prov = $("#provinsi");
    let kota = $("#kota");
    let kec = $("#kecamatan");
    let kel = $("#kelurahan");

    // =====================
    // LOAD PROVINSI
    // =====================
    $.ajax({
        url: "/get-provinsi",
        method: "GET",
        success: function (data) {
            console.log("provinsi:", data);

            data.forEach(function (item) {
                prov.append(`<option value="${item.id}">${item.name}</option>`);
            });
        },
        error: function () {
            alert("Gagal load provinsi");
        }
    });

    // =====================
    // PROVINSI → KOTA
    // =====================
    prov.on("change", function () {

        let id = $(this).val();

        kota.html('<option value="">Pilih Kota</option>');
        kec.html('<option value="">Pilih Kecamatan</option>');
        kel.html('<option value="">Pilih Kelurahan</option>');

        kota.prop("disabled", false);
        kec.prop("disabled", true);
        kel.prop("disabled", true);

        if (!id) return;

        $.ajax({
            url: "/get-kota/" + id,
            method: "GET",
            success: function (data) {
                console.log("kota:", data);

                data.forEach(function (item) {
                    kota.append(`<option value="${item.id}">${item.name}</option>`);
                });
            },
            error: function () {
                alert("Gagal load kota");
            }
        });
    });

    // =====================
    // KOTA → KECAMATAN
    // =====================
    kota.on("change", function () {

        let id = $(this).val();

        kec.html('<option value="">Pilih Kecamatan</option>');
        kel.html('<option value="">Pilih Kelurahan</option>');

        kec.prop("disabled", false);
        kel.prop("disabled", true);

        if (!id) return;

        $.ajax({
            url: "/get-kecamatan/" + id,
            method: "GET",
            success: function (data) {
                console.log("kecamatan:", data);

                data.forEach(function (item) {
                    kec.append(`<option value="${item.id}">${item.name}</option>`);
                });
            },
            error: function () {
                alert("Gagal load kecamatan");
            }
        });
    });

    // =====================
    // KECAMATAN → KELURAHAN
    // =====================
    kec.on("change", function () {

        let id = $(this).val();

        kel.html('<option value="">Pilih Kelurahan</option>');
        kel.prop("disabled", false);

        if (!id) return;

        $.ajax({
            url: "/get-kelurahan/" + id,
            method: "GET",
            success: function (data) {
                console.log("kelurahan:", data);

                data.forEach(function (item) {
                    kel.append(`<option value="${item.id}">${item.name}</option>`);
                });
            },
            error: function () {
                alert("Gagal load kelurahan");
            }
        });
    });

});
</script>

@endsection