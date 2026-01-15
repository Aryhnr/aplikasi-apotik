<?php

namespace App\Http\Controllers;

use App\Models\Obat;
use Illuminate\Http\Request;

class ObatController extends Controller
{
    public function index()
    {
        $obats = Obat::latest()->get();
        return view('obat.index', compact('obats'));
    }

    public function create()
    {
        return view('obat.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_obat'   => 'required|unique:obats,kode_obat',
            'nama_obat'   => 'required|string|max:255',
            'satuan_obat' => 'required|string|max:45',
            'harga_obat'  => 'required|numeric',
            'stock_obat'  => 'required|integer',
        ]);

        Obat::create($request->all());

        return redirect()
            ->route('obat.index')
            ->with('success', 'Data obat berhasil ditambahkan');
    }

    public function edit(Obat $obat)
    {
        return view('obat.edit', compact('obat'));
    }

    public function update(Request $request, Obat $obat)
    {
        $request->validate([
            'kode_obat'   => 'required|unique:obats,kode_obat,' . $obat->id,
            'nama_obat'   => 'required|string|max:255',
            'satuan_obat' => 'required|string|max:45',
            'harga_obat'  => 'required|numeric',
            'stock_obat'  => 'required|integer',
        ]);

        $obat->update($request->all());

        return redirect()
            ->route('obat.index')
            ->with('success', 'Data obat berhasil diupdate');
    }

    public function destroy(Obat $obat)
    {
        $obat->delete();

        return redirect()
            ->route('obat.index')
            ->with('success', 'Data obat berhasil dihapus');
    }
}
