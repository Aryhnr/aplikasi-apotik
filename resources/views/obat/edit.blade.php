@extends('layouts.app')

@section('title', 'Edit Obat')

@section('content')
<h1 class="text-xl font-bold mb-4">Edit Obat</h1>

<form method="POST" action="{{ route('obat.update', $obat->id) }}">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="block">Kode Obat</label>
        <input type="text" name="kode_obat"
            value="{{ old('kode_obat', $obat->kode_obat) }}"
            class="border p-2 w-full">
    </div>

    <div class="mb-3">
        <label class="block">Nama Obat</label>
        <input type="text" name="nama_obat"
            value="{{ old('nama_obat', $obat->nama_obat) }}"
            class="border p-2 w-full">
    </div>

    <div class="mb-3">
        <label class="block">Satuan Obat</label>
        <input type="text" name="satuan_obat"
            value="{{ old('satuan_obat', $obat->satuan_obat) }}"
            class="border p-2 w-full">
    </div>

    <div class="mb-3">
        <label class="block">Harga Obat</label>
        <input type="number" name="harga_obat"
            value="{{ old('harga_obat', $obat->harga_obat) }}"
            class="border p-2 w-full">
    </div>

    <div class="mb-4">
        <label class="block">Stok Obat</label>
        <input type="number" name="stock_obat"
            value="{{ old('stock_obat', $obat->stock_obat) }}"
            class="border p-2 w-full">
    </div>

    <div class="flex gap-2">
        <button type="submit"
            class="bg-yellow-500 text-white px-4 py-2 rounded">
            Update
        </button>

        <a href="{{ route('obat.index') }}"
            class="bg-gray-500 text-white px-4 py-2 rounded">
            Batal
        </a>
    </div>
</form>
@endsection
