@extends('layouts.app')

@section('title', 'Transaksi Penjualan')

@section('content')
<h1 class="text-xl font-bold mb-4">Transaksi Penjualan</h1>

<a href="{{ route('transaksi.create') }}"
   class="inline-block mb-4 bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded">
    Tambah Transaksi
</a>
@if(session('success'))
    <div class="bg-green-100 text-green-700 px-4 py-2 mt-4 rounded">
        {{ session('success') }}
    </div>
@endif

<div class="overflow-x-auto">
    <table class="w-full border border-gray-300">
        <thead class="bg-gray-100">
            <tr>
                <th class="border px-3 py-2 text-left">Kode Transaksi</th>
                <th class="border px-3 py-2 text-left">Tanggal</th>
                <th class="border px-3 py-2 text-right">Total</th>
                <th class="border px-3 py-2 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($transaksis as $transaksi)
                <tr>
                    <td class="border px-3 py-2">
                        {{ $transaksi->kode_transaksi }}
                    </td>
                    <td class="border px-3 py-2">
                        {{ $transaksi->tanggal_transaksi }}
                    </td>
                    <td class="border px-3 py-2 text-right">
                        Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}
                    </td>
                    <td class="border px-3 py-2 text-center space-x-2">
                        <a href="{{ route('transaksi.show', $transaksi->id) }}"
                           class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded">
                            Detail
                        </a>

                        <a href="{{ route('transaksi.struk', $transaksi->id) }}"
                           class="bg-gray-500 hover:bg-gray-600 text-white px-3 py-1 rounded"
                           target="_blank">
                            Struk
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="border px-3 py-4 text-center text-gray-500">
                        Belum ada transaksi
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
