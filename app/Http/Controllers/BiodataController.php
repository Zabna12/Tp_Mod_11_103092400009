<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BiodataController extends Controller
{
    public function index()
    {
        return view('form');
    }

    public function simpan(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'nim' => 'required|string|max:20',
        ]);

        session([
            'nama' => $request->nama,
            'nim' => $request->nim,
        ]);

        return redirect()->route('biodata.tampil');
    }

    public function tampil()
    {
        return view('tampil', [
            'nama' => session('nama'),
            'nim' => session('nim'),
        ]);
    }
}