@extends('layouts.app')

@section('title', 'Detail Transaksi')

@section('content')
<h1 class="text-xl font-bold mb-4">Detail Transaksi</h1>

<div class="mb-4 space-y-1">
    <div><strong>Kode Transaksi:</strong> {{ $transaksi->kode_transaksi }}</div>
    <div><strong>Tanggal:</strong> {{ $transaksi->tanggal_transaksi }}</div>
    <div><strong>Total:</strong> Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</div>
</div>

<div class="overflow-x-auto">
    <table class="w-full border border-gray-300">
        <thead class="bg-gray-100">
            <tr>
                <th class="border px-3 py-2 text-left">Nama Obat</th>
                <th class="border px-3 py-2 text-right">Harga</th>
                <th class="border px-3 py-2 text-center">Qty</th>
                <th class="border px-3 py-2 text-right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($transaksi->detailTransaksi as $detail)
                <tr>
                    <td class="border px-3 py-2">
                        {{ $detail->obat->nama_obat }}
                    </td>
                    <td class="border px-3 py-2 text-right">
                        Rp {{ number_format($detail->harga, 0, ',', '.') }}
                    </td>
                    <td class="border px-3 py-2 text-center">
                        {{ $detail->qty }}
                    </td>
                    <td class="border px-3 py-2 text-right">
                        Rp {{ number_format($detail->subtotal, 0, ',', '.') }}
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="mt-4 flex gap-2">
    <a href="{{ route('transaksi.index') }}"
       class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">
        Kembali
    </a>

    <a href="{{ route('transaksi.struk', $transaksi->id) }}"
       class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded"
       target="_blank">
        Cetak Struk
    </a>
</div>
@endsection
