@extends('admin.layouts.app')

@section('content')
<div class="page-wrapper">
    <div class="content">
        <div class="card shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0">Add UPI/QR Account</h4>
                <a href="{{ route('admin.upi-accounts.index') }}" class="btn btn-outline-dark">
                    ← Back
                </a>
            </div>

            <div class="card-body">
                <form action="{{ route('admin.upi-accounts.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">UPI ID</label>
                        <input type="text" name="upi_id" class="form-control" value="{{ old('upi_id') }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">QR Code</label>
                        <input type="file" name="qr_code" class="form-control">
                    </div>

                    <button type="submit" class="btn btn-primary">Save</button>
                    <a href="{{ route('admin.upi-accounts.index') }}" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
