<?php

namespace App\Http\Controllers;

use App\Models\Obat;
use App\Models\DetailTransaksiPenjualan;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    public function stok()
    {
        $obats = Obat::orderBy('nama_obat')->get();
        return view('laporan.stok', compact('obats'));
    }

    public function penjualan()
    {
        $penjualans = DetailTransaksiPenjualan::select(
                'obat_id',
                DB::raw('SUM(qty) as total_qty'),
                DB::raw('SUM(subtotal) as total_penjualan')
            )
            ->groupBy('obat_id')
            ->with('obat')
            ->get();

        $grandTotal = $penjualans->sum('total_penjualan');

        return view('laporan.penjualan', compact('penjualans', 'grandTotal'));
    }
}
