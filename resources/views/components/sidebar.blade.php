<aside class="w-64 bg-gray-50 min-h-screen p-6 shadow-lg">
    <!-- Header Sidebar -->
    <h2 class="font-bold text-xl text-gray-800 mb-8">APLIKASI APOTIK</h2>

    <ul class="space-y-2 text-sm text-gray-700">

        <!-- Menu Utama -->
        <li>
            <a href="{{ route('obat.index') }}"
               class="block px-4 py-2 rounded-lg hover:bg-blue-100 hover:text-blue-800 transition">
                Obat
            </a>
        </li>

        <li>
            <a href="{{ route('transaksi.index') }}"
               class="block px-4 py-2 rounded-lg hover:bg-blue-100 hover:text-blue-800 transition">
                Transaksi
            </a>
        </li>

        <!-- Laporan -->
        <li class="mt-4 font-semibold text-gray-800 uppercase text-xs tracking-wider">Laporan</li>

        <li>
            <a href="{{ route('laporan.stok') }}"
               class="block px-4 py-2 rounded-lg hover:bg-green-100 hover:text-green-800 transition">
                Laporan Stok
            </a>
        </li>

        <li>
            <a href="{{ route('laporan.penjualan') }}"
               class="block px-4 py-2 rounded-lg hover:bg-green-100 hover:text-green-800 transition">
                Laporan Penjualan
            </a>
        </li>

        <!-- Distributor -->
        <li class="mt-4">
            <a href="{{ route('distributor.index') }}"
               class="block px-4 py-2 rounded-lg hover:bg-purple-100 hover:text-purple-800 transition">
                Distributor
            </a>
        </li>

    </ul>
</aside>
