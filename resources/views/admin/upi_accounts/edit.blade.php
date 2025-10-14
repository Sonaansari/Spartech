@extends('admin.layouts.app')

@section('content')
<div class="page-wrapper">
    <div class="content">
        <div class="card shadow-sm">
            <!-- Header -->
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0">Edit UPI/QR Account</h4>
                <a href="{{ route('admin.upi-accounts.index') }}" class="btn btn-outline-dark">
                    ← Back
                </a>
            </div>

            <!-- Body -->
            <div class="card-body">
                <form action="{{ route('admin.upi-accounts.update', $upiAccount->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">UPI ID</label>
                        <input 
                            type="text" 
                            name="upi_id" 
                            class="form-control" 
                            value="{{ old('upi_id', $upiAccount->upi_id) }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">QR Code</label>
                        <input type="file" name="qr_code" class="form-control">
                        @if($upiAccount->qr_code)
                            <img src="{{ asset('storage/app/public/'.$upiAccount->qr_code) }}" 
                                 width="80" 
                                 class="mt-2 rounded border">
                        @endif
                    </div>

                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="{{ route('admin.upi-accounts.index') }}" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
