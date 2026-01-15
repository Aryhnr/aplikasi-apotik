@extends('layouts.app')

@section('title', 'Edit Distributor')

@section('content')
<h1 class="text-xl font-bold mb-4">Edit Distributor</h1>

<form method="POST"
      action="{{ route('distributor.update', $distributor->id) }}"
      class="space-y-4">
    @csrf
    @method('PUT')

    <div>
        <label class="block font-semibold">Nama Distributor</label>
        <input type="text" name="nama_distributor"
               class="w-full border px-3 py-2 rounded"
               value="{{ $distributor->nama_distributor }}" required>
    </div>

    <div>
        <label class="block font-semibold">Alamat</label>
        <textarea name="alamat"
                  class="w-full border px-3 py-2 rounded"
                  rows="3" required>{{ $distributor->alamat }}</textarea>
    </div>

    <div>
        <label class="block font-semibold">Google Maps Iframe</label>
        <textarea name="map_iframe"
                  class="w-full border px-3 py-2 rounded"
                  rows="4" required>{{ $distributor->map_iframe }}</textarea>
    </div>

    <button class="bg-blue-500 text-white px-4 py-2 rounded">
        Update
    </button>
</form>
@endsection
