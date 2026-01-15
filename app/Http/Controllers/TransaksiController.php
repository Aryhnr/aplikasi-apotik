<?php

namespace App\Http\Controllers;

use App\Models\Obat;
use App\Models\TransaksiPenjualan;
use App\Models\DetailTransaksiPenjualan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransaksiController extends Controller
{
    public function index()
    {
        $transaksis = TransaksiPenjualan::orderBy('tanggal_transaksi', 'desc')->get();
        return view('transaksi.index', compact('transaksis'));
    }

    public function create()
    {
        $obats = Obat::where('stock_obat', '>', 0)->get();
        return view('transaksi.create', compact('obats'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'obat_id' => 'required|array',
            'qty'     => 'required|array',
        ]);

        DB::transaction(function () use ($request) {
            $transaksi = TransaksiPenjualan::create([
                'kode_transaksi'     => 'TRX-' . time(),
                'tanggal_transaksi' => now(),
                'total_harga'        => 0,
            ]);

            $totalHarga = 0;

            foreach ($request->obat_id as $index => $obatId) {
                $obat = Obat::findOrFail($obatId);
                $qty  = $request->qty[$index];

                $subtotal = $obat->harga_obat * $qty;

                DetailTransaksiPenjualan::create([
                    'transaksi_penjualan_id' => $transaksi->id,
                    'obat_id'                => $obatId,
                    'harga'                  => $obat->harga_obat,
                    'qty'                    => $qty,
                    'subtotal'               => $subtotal,
                ]);
                $obat->decrement('stock_obat', $qty);

                $totalHarga += $subtotal;
            }
            $transaksi->update([
                'total_harga' => $totalHarga
            ]);
        });

        return redirect()->route('transaksi.index')
            ->with('success', 'Transaksi berhasil disimpan');
    }

    /**
     * Detail transaksi (soal no 5)
     */
    public function show($id)
    {
        $transaksi = TransaksiPenjualan::with('detailTransaksi.obat')
            ->findOrFail($id);

        return view('transaksi.show', compact('transaksi'));
    }

    /**
     * Cetak struk (soal no 4)
     */
    public function struk($id)
    {
        $transaksi = TransaksiPenjualan::with('detailTransaksi.obat')
            ->findOrFail($id);

        return view('transaksi.struk', compact('transaksi'));
    }
}
