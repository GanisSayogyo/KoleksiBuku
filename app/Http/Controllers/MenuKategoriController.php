<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; 

class MenuKategoriController extends Controller
{
    public function index(){
        $kategori = DB::table('KATEGORI')->get();
        return view('menu_kategori.index', compact('kategori'));
    }

    public function create()
    {
        return view('menu_kategori.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required'
        ]);

        DB::table('KATEGORI')->insert([
            'NAMA_KATEGORI' => $request->nama_kategori
        ]);

        return redirect('/kategori')->with('success', 'Kategori berhasil ditambahkan');
    }

    public function destroy($id)
    {
        DB::table('KATEGORI')
            ->where('IDKATEGORI', $id)
            ->delete();

        return redirect()->route('kategori')
            ->with('success', 'Kategori berhasil dihapus');
    }
}
