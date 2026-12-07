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
            'nama' => 'required',
            'nim' => 'required',
        ]);

        session([
            'nama' => $request->nama,
            'nim' => $request->nim,
        ]);

        return redirect()->route('biodata.hasil');
    }

    public function hasil()
    {
        if (!session()->has('nama') || !session()->has('nim')) {
            return redirect()->route('biodata.index');
        }

        return view('hasil');
    }
}
