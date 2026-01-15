@extends('layouts.app')

@section('title', 'Detail Distributor')

@section('content')
<h1 class="text-xl font-bold mb-4">Detail Distributor</h1>

<div class="space-y-3">
    <div>
        <strong>Nama:</strong><br>
        {{ $distributor->nama_distributor }}
    </div>

    <div>
        <strong>Alamat:</strong><br>
        {{ $distributor->alamat }}
    </div>

    <div>
        <strong>Lokasi:</strong><br>
        <div class="mt-2 border rounded overflow-hidden" style="display: inline-block;">
            {!! $distributor->map_iframe !!}
        </div>
    </div>

</div>

<a href="{{ route('distributor.index') }}"
   class="inline-block mt-4 text-blue-600">
    Kembali
</a>
@endsection
