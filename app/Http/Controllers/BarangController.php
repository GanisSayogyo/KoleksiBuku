<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Picqer\Barcode\BarcodeGeneratorPNG;

class BarangController extends Controller
{
    public function index()
    {
        $barang = Barang::all();
        return view('barang.index', compact('barang'));
    }

    public function create()
    {
        return view('barang.create');
    }

    // ================= CREATE =================
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'harga' => 'required|numeric'
        ]);

        Barang::create([
            'id_barang' => 'BRG' . rand(1000, 9999),
            'nama' => $request->nama,
            'harga' => $request->harga,
            'timestamp' => now()
        ]);

        return redirect()->route('barang.index');
    }

    // ================= EDIT =================
    public function edit($id)
    {
        $barang = Barang::findOrFail($id);
        return view('barang.edit', compact('barang'));
    }

    // ================= UPDATE =================
    public function update(Request $request, $id)
    {
        $barang = Barang::findOrFail($id);

        $barang->update([
            'nama' => $request->nama,
            'harga' => $request->harga
        ]);

        return redirect()->route('barang.index');
    }

    // ================= DELETE =================
    public function destroy($id)
    {
        Barang::destroy($id);
        return redirect()->route('barang.index');
    }

    // ================= CETAK PDF =================
    public function cetak(Request $request)
    {
        // ambil ids, kalau tidak ada jadikan array kosong
        $ids = $request->input('ids', []);

        // kalau tidak ada yang dipilih → ambil semua barang
        if (empty($ids)) {
            $barang = Barang::all();
        } else {
            $barang = Barang::whereIn('id', $ids)->get();
        }

        $generator = new BarcodeGeneratorPNG();

        foreach ($barang as $item) {
            $item->barcode = base64_encode(
                $generator->getBarcode($item->id_barang, $generator::TYPE_CODE_128)
            );
        }

        $labels = $barang->values(); // reset index biar aman di blade

        $pdf = Pdf::loadView('barang.pdf', compact('labels'));

        return $pdf->download('label-barcode.pdf');
    }
}