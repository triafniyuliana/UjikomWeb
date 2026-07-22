<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Pembayaran</title>
    <style>
        body { font-family: monospace; width: 300px; margin: 0 auto; }
        .text-center { text-align: center; }
        .divider { border-bottom: 1px dashed #000; margin: 10px 0; }
        table { width: 100%; font-size: 14px; }
        td { padding: 2px 0; }
        .right { text-align: right; }
    </style>
</head>
<body onload="window.print()">
    <div class="text-center">
        <h4>Sistem Inventori</h4>
        <p>Struk Pembayaran</p>
    </div>
    <div class="divider"></div>
    <p>No: {{ $penjualan->no_transaksi }}<br>Tanggal: {{ \Carbon\Carbon::parse($penjualan->tanggal)->format('d-m-Y') }}</p>
    <div class="divider"></div>
    <table>
        @foreach($penjualan->details as $detail)
        <tr>
            <td colspan="2">{{ $detail->barang->nama_barang }}</td>
        </tr>
        <tr>
            <td>{{ $detail->jumlah }} x {{ number_format($detail->harga_satuan, 0, ',', '.') }}</td>
            <td class="right">{{ number_format($detail->subtotal, 0, ',', '.') }}</td>
        </tr>
        @endforeach
    </table>
    <div class="divider"></div>
    <table>
        <tr>
            <td><strong>Total</strong></td>
            <td class="right"><strong>{{ number_format($penjualan->total_harga, 0, ',', '.') }}</strong></td>
        </tr>
    </table>
    <div class="divider"></div>
    <div class="text-center">
        <p>Terima Kasih</p>
    </div>
</body>
</html>