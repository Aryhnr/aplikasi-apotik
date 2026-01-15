<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk Transaksi</title>
    <style>
        body {
            font-family: monospace;
            font-size: 14px;
        }
        .center {
            text-align: center;
        }
        hr {
            border: none;
            border-top: 1px dashed #000;
            margin: 10px 0;
        }
    </style>
</head>
<body onload="window.print()">

<div class="center">
    <strong>APLIKASI APOTEK</strong><br>
    ------------------------
</div>

<p>
    Kode : {{ $transaksi->kode_transaksi }}<br>
    Tanggal : {{ $transaksi->tanggal_transaksi }}
</p>

<hr>

@foreach ($transaksi->detailTransaksi as $detail)
    {{ $detail->obat->nama_obat }}<br>
    {{ $detail->qty }} x Rp {{ number_format($detail->harga, 0, ',', '.') }}
    = Rp {{ number_format($detail->subtotal, 0, ',', '.') }}<br>
@endforeach

<hr>

<strong>
    TOTAL : Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}
</strong>

</body>
</html>
