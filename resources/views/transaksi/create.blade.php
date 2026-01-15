@extends('layouts.app')

@section('title', 'Tambah Transaksi')

@section('content')
<h1 class="text-xl font-bold mb-4">Tambah Transaksi</h1>

<form method="POST" action="{{ route('transaksi.store') }}" class="space-y-4">
    @csrf

    <table class="w-full border border-gray-300">
        <thead class="bg-gray-100">
            <tr>
                <th class="border px-3 py-2 text-left">Obat</th>
                <th class="border px-3 py-2 text-right">Harga</th>
                <th class="border px-3 py-2 text-center">Qty</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($obats as $obat)
                <tr>
                    <td class="border px-3 py-2">
                        <label class="flex items-center gap-2">
                            <input type="checkbox" name="obat_id[]" value="{{ $obat->id }}">
                            {{ $obat->nama_obat }}
                        </label>
                    </td>
                    <td class="border px-3 py-2 text-right">
                        Rp {{ number_format($obat->harga_obat, 0, ',', '.') }}
                    </td>
                    <td class="border px-3 py-2 text-center">
                        <input type="number"
                               name="qty[]"
                               min="1"
                               class="w-20 border rounded px-2 py-1">
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <button type="submit"
            class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded">
        Simpan Transaksi
    </button>
</form>
@endsection
