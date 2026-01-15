@extends('layouts.app')

@section('title', 'Detail Obat')

@section('content')
<h1 class="text-xl font-bold mb-2">{{ $obat->nama_obat }}</h1>
<p>Stok: {{ $obat->stock_obat }}</p>

<h2 class="font-semibold mt-4">Histori Penjualan</h2>
<table class="w-full border mt-2">
    <tr class="bg-gray-200">
        <th>Tanggal</th>
        <th>Qty</th>
        <th>Subtotal</th>
    </tr>
</table>
@endsection
