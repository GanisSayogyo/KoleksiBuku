<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // 🔹 tampilkan semua user
    public function index()
    {
        $users = User::all();
        return view('users.index', compact('users'));
    }

    // 🔹 tampilkan form tambah user
    public function create()
    {
        return view('users.create');
    }

    // 🔹 simpan user ke database
    public function store(Request $request)
    {
        $request->validate([
            'nama'     => 'required',
            'email'    => 'required|email',
            'password' => 'required|min:6',
        ]);

        User::create([
            'NAMA_USER' => $request->nama,
            'EMAIL'     => $request->email,
            'PASSWORD'  => Hash::make($request->password),
        ]);

        return redirect('/users')->with('success', 'User berhasil ditambahkan');
    }
}