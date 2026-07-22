@extends('layouts.app')
@section('title', 'Data Penjualan')
@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
                <a href="{{ route('penjualan.excel') }}" class="btn btn-success btn-sm">Export Excel</a>
                <a href="{{ route('penjualan.pdf') }}" class="btn btn-danger btn-sm">Export PDF</a>
        </div>
        <div class="card-body">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>No Transaksi</th>
                        <th>Tanggal</th>
                        <th>Total Harga</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($penjualan as $item)
                    <tr>
                        <td>{{ $item->no_transaksi }}</td>
                        <td>{{ \Carbon\Carbon::parse($item->tanggal)->format('d-m-Y') }}</td>
                        <td>Rp {{ number_format($item->total_harga, 0, ',', '.') }}</td>
                        <td>
                            <a href="{{ route('penjualan.show', $item->id) }}" class="btn btn-info btn-sm">Detail</a>
                            <a href="{{ route('penjualan.cetak', $item->id) }}" target="_blank" class="btn btn-secondary btn-sm">Cetak Struk</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection