@extends('layouts.app')

@section('title', 'Tambah Distributor')

@section('content')
<h1 class="text-xl font-bold mb-4">Tambah Distributor</h1>

<form method="POST" action="{{ route('distributor.store') }}" class="space-y-4">
    @csrf

    <div>
        <label class="block font-semibold">Nama Distributor</label>
        <input type="text" name="nama_distributor"
               class="w-full border px-3 py-2 rounded" required>
    </div>

    <div>
        <label class="block font-semibold">Alamat</label>
        <textarea name="alamat"
                  class="w-full border px-3 py-2 rounded"
                  rows="3" required></textarea>
    </div>

    <div>
        <label class="block font-semibold">Google Maps Iframe</label>
        <textarea name="map_iframe"
                  class="w-full border px-3 py-2 rounded"
                  rows="4" required></textarea>
    </div>

    <button class="bg-green-500 text-white px-4 py-2 rounded">
        Simpan
    </button>
</form>
@endsection
