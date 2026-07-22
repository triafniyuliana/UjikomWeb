<?php

namespace App\Imports;

use App\Models\Barang;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithStartRow;

class BarangImport implements ToModel, WithStartRow
{
    public function startRow(): int
    {
        return 2; // Mengabaikan baris pertama (header)
    }

    public function model(array $row)
    {
        return new Barang([
            'kategori_id' => $row[0],
            'supplier_id' => $row[1],
            'kode_barang' => $row[2],
            'nama_barang' => $row[3],
            'merk'        => $row[4],
            'stok'        => $row[5],
            'harga_beli'  => $row[6],
            'harga_jual'  => $row[7],
        ]);
    }
}