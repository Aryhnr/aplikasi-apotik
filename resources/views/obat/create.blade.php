@extends('layouts.app')

@section('title', 'Tambah Obat')

@section('content')
<h1 class="text-xl font-bold mb-4">Tambah Obat</h1>

<form method="POST" action="{{ route('obat.store') }}" class="space-y-4">
    @csrf

    <div>
        <label class="block font-semibold">Kode Obat</label>
        <input type="text" name="kode_obat"
               class="w-full border rounded px-3 py-2"
               value="{{ old('kode_obat') }}" required>
    </div>

    <div>
        <label class="block font-semibold">Nama Obat</label>
        <input type="text" name="nama_obat"
               class="w-full border rounded px-3 py-2"
               value="{{ old('nama_obat') }}" required>
    </div>

    <div>
        <label class="block font-semibold">Satuan Obat</label>
        <input type="text" name="satuan_obat"
               class="w-full border rounded px-3 py-2"
               value="{{ old('satuan_obat') }}" required>
    </div>

    <div>
        <label class="block font-semibold">Harga Obat</label>
        <input type="number" name="harga_obat" step="0.01"
               class="w-full border rounded px-3 py-2"
               value="{{ old('harga_obat') }}" required>
    </div>

    <div>
        <label class="block font-semibold">Stok Obat</label>
        <input type="number" name="stock_obat"
               class="w-full border rounded px-3 py-2"
               value="{{ old('stock_obat') }}" required>
    </div>

    <button type="submit"
            class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded">
        Simpan
    </button>
</form>
@endsection
