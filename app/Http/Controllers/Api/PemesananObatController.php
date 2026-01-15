<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Obat;
use App\Models\TransaksiPenjualan;
use App\Models\DetailTransaksiPenjualan;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class PemesananObatController extends Controller
{
    public function index()
    {
        $transaksis = TransaksiPenjualan::with('detailTransaksi.obat')
            ->orderBy('tanggal_transaksi', 'desc')
            ->get();

        return response()->json($transaksis);
    }

    public function store(Request $request)
    {
        $request->validate([
            'items' => 'required|array',
            'items.*.obat_id' => 'required|exists:obats,id',
            'items.*.qty' => 'required|integer|min:1'
        ]);

        DB::beginTransaction();

        try {
            $transaksi = TransaksiPenjualan::create([
                'kode_transaksi' => 'TRX-' . strtoupper(Str::random(8)),
                'tanggal_transaksi' => now(),
                'total_harga' => 0
            ]);

            $total = 0;

            foreach ($request->items as $item) {
                $obat = Obat::lockForUpdate()->find($item['obat_id']);

                if ($obat->stock_obat < $item['qty']) {
                    DB::rollBack();
                    return response()->json([
                        'status' => false,
                        'message' => "Stok {$obat->nama_obat} tidak cukup"
                    ], 400);
                }

                $subtotal = $obat->harga_obat * $item['qty'];

                DetailTransaksiPenjualan::create([
                    'transaksi_penjualan_id' => $transaksi->id,
                    'obat_id' => $obat->id,
                    'harga' => $obat->harga_obat,
                    'qty' => $item['qty'],
                    'subtotal' => $subtotal
                ]);

                $obat->decrement('stock_obat', $item['qty']);
                $total += $subtotal;
            }

            $transaksi->update(['total_harga' => $total]);
            $transaksi->load('detailTransaksi.obat');

            DB::commit();

            return response()->json([
                'status' => true,
                'data' => $transaksi
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    public function show($id)
    {
        $transaksi = TransaksiPenjualan::with('detailTransaksi.obat')->find($id);

        if (!$transaksi) {
            return response()->json([
                'status' => false,
                'message' => 'Transaksi tidak ditemukan'
            ], 404);
        }

        return response()->json($transaksi);
    }
}
