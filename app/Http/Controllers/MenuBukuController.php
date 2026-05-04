<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MenuBukuController extends Controller
{
    public function index()
    {
        $buku = DB::table('buku')
            ->join('kategori', 'buku.idkategori', '=', 'kategori.idkategori')
            ->select(
                'buku.*',
                'kategori.nama_kategori'
            )
            ->get();

        return view('menu_buku.index', compact('buku'));
    }

    public function create()
    {
        $kategori = DB::table('kategori')->get();
        return view('menu_buku.create', compact('kategori'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'idkategori' => 'required',
            'kode' => 'required',
            'judul' => 'required',
            'pengarang' => 'required'
        ]);

        DB::table('buku')->insert([
            'idkategori' => $request->idkategori,
            'kode' => $request->kode,
            'judul' => $request->judul,
            'pengarang' => $request->pengarang
        ]);

        return redirect('/buku')->with('success', 'Buku berhasil ditambahkan');
    }

    public function destroy($id)
    {
        DB::table('buku')
            ->where('idbuku', $id)
            ->delete();

        return redirect()->route('buku.index')
            ->with('success', 'Buku berhasil dihapus');
    }
}