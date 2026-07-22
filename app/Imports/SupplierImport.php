<?php

namespace App\Imports;

use App\Models\Supplier;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithStartRow;

class SupplierImport implements ToModel, WithStartRow
{
    public function startRow(): int
    {
        return 2; // Mengabaikan baris pertama (header)
    }

public function model(array $row)
    {
        return new Supplier([
            'nama_supplier' => $row[1], // Mengambil dari Kolom B
            'alamat'        => $row[2], // Mengambil dari Kolom C
            'telepon'       => $row[3], // Mengambil dari Kolom D
            'email'         => $row[4], // Mengambil dari Kolom E
        ]);
    }
}