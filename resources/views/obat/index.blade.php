@extends('layouts.app')

@section('title', 'Data Obat')

@section('content')
<h1 class="text-xl font-bold mb-4">Data Obat</h1>

<a href="{{ route('obat.create') }}"
   class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-2 rounded">
    Tambah Obat
</a>

@if(session('success'))
    <div class="bg-green-100 text-green-700 px-4 py-2 mt-4 rounded">
        {{ session('success') }}
    </div>
@endif

<table class="mt-4 w-full border border-collapse">
    <thead>
        <tr class="bg-gray-200 text-left">
            <th class="border px-3 py-2">Kode</th>
            <th class="border px-3 py-2">Nama</th>
            <th class="border px-3 py-2">Satuan</th>
            <th class="border px-3 py-2">Harga</th>
            <th class="border px-3 py-2">Stok</th>
            <th class="border px-3 py-2">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($obats as $obat)
            <tr>
                <td class="border px-3 py-2">{{ $obat->kode_obat }}</td>
                <td class="border px-3 py-2">{{ $obat->nama_obat }}</td>
                <td class="border px-3 py-2">{{ $obat->satuan_obat }}</td>
                <td class="border px-3 py-2">
                    Rp {{ number_format($obat->harga_obat, 0, ',', '.') }}
                </td>
                <td class="border px-3 py-2">{{ $obat->stock_obat }}</td>
                <td class="border px-3 py-2 space-x-2">
                    <a href="{{ route('obat.edit', $obat->id) }}"
                       class="bg-yellow-400 text-white px-2 py-1 rounded">
                        Edit
                    </a>

                    <form action="{{ route('obat.destroy', $obat->id) }}"
                          method="POST"
                          class="inline"
                          onsubmit="return confirm('Yakin ingin menghapus?')">
                        @csrf
                        @method('DELETE')
                        <button class="bg-red-500 text-white px-2 py-1 rounded">
                            Hapus
                        </button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="border px-3 py-4 text-center text-gray-500">
                    Data obat belum tersedia
                </td>
            </tr>
        @endforelse
    </tbody>
</table>
@endsection
