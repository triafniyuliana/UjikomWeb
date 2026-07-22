<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\PenjualanExport;
use Barryvdh\DomPDF\Facade\Pdf;

class PenjualanController extends Controller
{
    public function index()
    {
        $penjualan = Penjualan::orderBy('created_at', 'desc')->get();
        return view('penjualan.index', compact('penjualan'));
    }

    public function show($id)
    {
        $penjualan = Penjualan::with('details.barang')->findOrFail($id);
        return view('penjualan.show', compact('penjualan'));
    }

    public function cetak($id)
    {
        $penjualan = Penjualan::with('details.barang')->findOrFail($id);
        return view('penjualan.struk', compact('penjualan'));
    }

    public function exportExcel()
    {
        return Excel::download(new PenjualanExport, 'laporan_penjualan.xlsx');
    }

    public function exportPdf()
    {
        $penjualan = Penjualan::orderBy('tanggal', 'desc')->get();
        $pdf = Pdf::loadView('penjualan.pdf', compact('penjualan'));
        return $pdf->download('laporan_penjualan.pdf');
    }
    
}