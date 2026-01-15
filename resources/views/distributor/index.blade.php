@extends('layouts.app')

@section('title', 'Distributor')

@section('content')
<div class="flex justify-between items-center mb-4">
    <h1 class="text-xl font-bold">Data Distributor</h1>
    <a href="{{ route('distributor.create') }}"
       class="bg-green-500 text-white px-4 py-2 rounded">
        Tambah Distributor
    </a>
</div>
@if(session('success'))
    <div class="bg-green-100 text-green-700 px-4 py-2 mt-4 rounded">
        {{ session('success') }}
    </div>
@endif


<table class="w-full border py-3">
    <thead class="bg-gray-100">
        <tr>
            <th class="border px-3 py-2">Nama</th>
            <th class="border px-3 py-2">Alamat</th>
            <th class="border px-3 py-2">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($distributors as $d)
        <tr>
            <td class="border px-3 py-2">{{ $d->nama_distributor }}</td>
            <td class="border px-3 py-2">{{ $d->alamat }}</td>
            <td class="border px-3 py-2 flex space-x-2">
                <a href="{{ route('distributor.show', $d->id) }}"
                class="bg-blue-600 text-white px-3 py-1 rounded hover:bg-blue-700 transition">
                    Detail
                </a>
                <a href="{{ route('distributor.edit', $d->id) }}"
                class="bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600 transition">
                    Edit
                </a>
                <form action="{{ route('distributor.destroy', $d->id) }}"
                    method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button class="bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700 transition"
                            onclick="return confirm('Hapus data?')">
                        Hapus
                    </button>
                </form>
            </td>

        </tr>
        @endforeach
    </tbody>
</table>
@endsection
