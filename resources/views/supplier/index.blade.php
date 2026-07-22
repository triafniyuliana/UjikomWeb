@extends('layouts.app')
@section('title', 'Data Supplier')
@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title mt-1">
                <a href="{{ route('supplier.create') }}" class="btn btn-primary btn-sm">Tambah Supplier</a>
            </h3>
            <div class="card-tools">
                <form action="{{ route('supplier.import') }}" method="POST" enctype="multipart/form-data" class="m-0">
                    @csrf
                    <div class="input-group input-group-sm" style="width: 350px;">
                        <input type="file" name="file" class="form-control" accept=".xlsx,.xls,.csv" required style="padding: 3px;">
                        <div class="input-group-append">
                            <button type="submit" class="btn btn-success">Import Excel</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <div class="card-body">
            @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Alamat</th>
                        <th>Telepon</th>
                        <th>Email</th>
                        <th style="width: 170px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($supplier as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $item->nama_supplier }}</td>
                        <td>{{ $item->alamat }}</td>
                        <td>{{ $item->telepon }}</td>
                        <td>{{ $item->email }}</td>
                        <td>
                            <div style="display: flex; gap: 4px; align-items: center;">
                                <a href="{{ route('supplier.edit', $item->id) }}" class="btn btn-warning btn-sm" style="padding: 3px 8px;">
                                    <i class="fas fa-edit"></i> Edit
                                </a>

                                <a href="{{ route('supplier.email', $item->id) }}" class="btn btn-info btn-sm" style="padding: 3px 8px;">
                                    <i class="fas fa-envelope"></i> Email
                                </a>

                                <form action="{{ route('supplier.destroy', $item->id) }}" method="POST" class="d-inline" style="margin: 0;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" style="padding: 3px 8px;"
                                        onclick="return confirm('Hapus data ini?')">
                                        <i class="fas fa-trash"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection