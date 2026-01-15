<?php

namespace App\Http\Controllers;

use App\Models\Distributor;
use Illuminate\Http\Request;

class DistributorController extends Controller
{
    public function index()
    {
        $distributors = Distributor::all();
        return view('distributor.index', compact('distributors'));
    }

    public function create()
    {
        return view('distributor.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_distributor' => 'required',
            'alamat' => 'required',
            'map_iframe' => 'required'
        ]);

        Distributor::create([
            'nama_distributor' => $request->nama_distributor,
            'alamat' => $request->alamat,
            'map_iframe' => $request->map_iframe
        ]);
        return redirect()->route('distributor.index')
                         ->with('success', 'Distributor berhasil ditambahkan!');
    }

    public function show($id)
    {
        $distributor = Distributor::findOrFail($id);
        return view('distributor.show', compact('distributor'));
    }

    public function edit($id)
    {
        $distributor = Distributor::findOrFail($id);
        return view('distributor.edit', compact('distributor'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_distributor' => 'required',
            'alamat' => 'required',
            'map_iframe' => 'required'
        ]);

        $distributor = Distributor::findOrFail($id);
        $distributor->update([
            'nama_distributor' => $request->nama_distributor,
            'alamat' => $request->alamat,
            'map_iframe' => $request->map_iframe
        ]);
        return redirect()->route('distributor.index')
                         ->with('success', 'Distributor berhasil diupdate!');
    }

    public function destroy($id)
    {
        Distributor::findOrFail($id)->delete();
        return redirect()->route('distributor.index')
                         ->with('success', 'Distributor berhasil dihapus!');
    }
}
