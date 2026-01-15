@extends('layouts.app')

@section('title', 'Laporan Penjualan')

@section('content')
<h1 class="text-xl font-bold mb-4">Laporan Total Penjualan</h1>

<table class="w-full border border-gray-300 mb-4">
    <thead class="bg-gray-100">
        <tr>
            <th class="border px-3 py-2 text-left">Nama Obat</th>
            <th class="border px-3 py-2 text-center">Total Qty</th>
            <th class="border px-3 py-2 text-right">Total Penjualan</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($penjualans as $row)
            <tr>
                <td class="border px-3 py-2">{{ $row->obat->nama_obat }}</td>
                <td class="border px-3 py-2 text-center">{{ $row->total_qty }}</td>
                <td class="border px-3 py-2 text-right">
                    Rp {{ number_format($row->total_penjualan, 0, ',', '.') }}
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

<div class="font-bold text-right">
    Grand Total : Rp {{ number_format($grandTotal, 0, ',', '.') }}
</div>
@endsection
