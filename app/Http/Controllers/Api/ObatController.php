<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Obat;

class ObatController extends Controller
{
    public function index()
    {
        $obats = Obat::select('id', 'kode_obat', 'nama_obat', 'satuan_obat', 'harga_obat', 'stock_obat')->get();

        return response()->json([
            'status' => true,
            'data' => $obats
        ]);
    }

    public function show($id)
    {
        $obat = Obat::select('id', 'kode_obat', 'nama_obat', 'satuan_obat', 'harga_obat', 'stock_obat')
                     ->findOrFail($id);

        return response()->json([
            'status' => true,
            'data' => $obat
        ]);
    }
}
