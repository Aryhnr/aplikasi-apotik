@extends('layouts.app')

@section('title', 'Laporan Stok Obat')

@section('content')
<h1 class="text-xl font-bold mb-4">Laporan Sisa Stok Obat</h1>

<table class="w-full border border-gray-300">
    <thead class="bg-gray-100">
        <tr>
            <th class="border px-3 py-2 text-left">Kode Obat</th>
            <th class="border px-3 py-2 text-left">Nama Obat</th>
            <th class="border px-3 py-2 text-left">Satuan</th>
            <th class="border px-3 py-2 text-right">Stok</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($obats as $obat)
            <tr>
                <td class="border px-3 py-2">{{ $obat->kode_obat }}</td>
                <td class="border px-3 py-2">{{ $obat->nama_obat }}</td>
                <td class="border px-3 py-2">{{ $obat->satuan_obat }}</td>
                <td class="border px-3 py-2 text-right">{{ $obat->stock_obat }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
@endsection
