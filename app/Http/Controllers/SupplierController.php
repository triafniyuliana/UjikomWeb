<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use App\Models\Kategori;
use Illuminate\Http\Request;
use App\Imports\SupplierImport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Mail;
use App\Mail\SupplierOrderMail;

class SupplierController extends Controller
{
    public function index()
    {
        $supplier = Supplier::all();
        return view('supplier.index', compact('supplier'));
    }

    public function create()
    {
        $kategori = Kategori::all();
        $supplier = Supplier::all();
        return view('barang.create', compact('kategori', 'supplier'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_supplier' => 'required',
            'alamat' => 'required',
            'telepon' => 'required',
            'email' => 'required|email|unique:supplier,email'
        ]);

        Supplier::create($request->all());
        return redirect()->route('supplier.index')->with('success', 'Supplier berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $supplier = Supplier::findOrFail($id);
        $kategori = Kategori::all();
        return view('supplier.edit', compact('supplier', 'kategori'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_supplier' => 'required',
            'alamat' => 'required',
            'telepon' => 'required',
            'email' => 'required|email|unique:supplier,email,' . $id
        ]);

        $supplier = Supplier::findOrFail($id);
        $supplier->update($request->all());
        return redirect()->route('supplier.index')->with('success', 'Supplier berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $supplier = Supplier::findOrFail($id);
        $supplier->delete();
        return redirect()->route('supplier.index')->with('success', 'Supplier berhasil dihapus.');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv'
        ]);

        Excel::import(new SupplierImport, $request->file('file'));

        return redirect()->route('supplier.index')->with('success', 'Data supplier berhasil diimport.');
    }

    public function showEmailForm($id)
    {
        $supplier = Supplier::findOrFail($id);

        return view('supplier.email', compact('supplier'));
    }

    public function sendEmail(Request $request, $id)
    {
        $request->validate([
            'subject' => 'required',
            'message' => 'required'
        ]);

        $supplier = Supplier::findOrFail($id);

        Mail::to($supplier->email)->send(
            new SupplierOrderMail(
                $request->subject,
                $request->message
            )
        );

        return redirect()
            ->route('supplier.index')
            ->with('success', 'Email berhasil dikirim.');
    }
}
