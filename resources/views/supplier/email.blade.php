@extends('layouts.app')

@section('title', 'Kirim Email Supplier')

@section('content')

<div class="container-fluid">

    <div class="card">

        <div class="card-header">
            <h3 class="card-title">Kirim Email</h3>
        </div>

        <form action="{{ route('supplier.sendEmail', $supplier->id) }}" method="POST">

            @csrf

            <div class="card-body">

                <div class="form-group">
                    <label>Kepada</label>
                    <input type="email"
                           class="form-control"
                           value="{{ $supplier->email }}"
                           readonly>
                </div>

                <div class="form-group">
                    <label>Subjek</label>
                    <input type="text"
                           name="subject"
                           class="form-control"
                           required>
                </div>

                <div class="form-group">
                    <label>Pesan</label>
                    <textarea name="message"
                              rows="6"
                              class="form-control"
                              required></textarea>
                </div>

            </div>

            <div class="card-footer">
                <button class="btn btn-primary">
                    <i class="fas fa-paper-plane"></i>
                    Kirim Email
                </button>

                <a href="{{ route('supplier.index') }}"
                   class="btn btn-secondary">
                    Batal
                </a>
            </div>

        </form>

    </div>

</div>

@endsection