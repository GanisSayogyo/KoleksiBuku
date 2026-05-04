<?php

namespace App\Http\Controllers;
use App\Models\Barang;
use App\Models\Penjualan;
use App\Models\PenjualanDetail;

use Illuminate\Http\Request;

class PosController extends Controller
{

    public function index()
    {
        return view('pos.index');
    }
    public function getBarang($kode)
    {
        $barang = Barang::where('id_barang', $kode)->first();

        if (!$barang) {
            return response()->json(['status' => false]);
        }

        return response()->json([
            'status' => true,
            'data' => $barang
        ]);
    }

    public function simpan(Request $request)
    {
        if (!$request->has('items') || !$request->items) {
            return response()->json([
                'status' => false,
                'message' => 'Item kosong'
            ], 400);
        }

        $penjualan = Penjualan::create([
            'timestamp' => now(),
            'total' => $request->total
        ]);

        foreach ($request->items as $item) {
            PenjualanDetail::create([
                'id_penjualan' => $penjualan->id_penjualan,
                'id_barang' => $item['id_barang'],
                'jumlah' => $item['jumlah'],
                'subtotal' => $item['subtotal']
            ]);
        }

        return response()->json([
            'status' => true
        ]);
    }
}
