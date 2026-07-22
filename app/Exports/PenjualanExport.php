<?php

namespace App\Exports;

use App\Models\Penjualan;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class PenjualanExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return Penjualan::orderBy('tanggal', 'desc')->get();
    }

    public function headings(): array
    {
        return [
            'No Transaksi',
            'Tanggal',
            'Total Harga'
        ];
    }

    public function map($penjualan): array
    {
        return [
            $penjualan->no_transaksi,
            \Carbon\Carbon::parse($penjualan->tanggal)->format('d-m-Y'),
            $penjualan->total_harga,
        ];
    }
}