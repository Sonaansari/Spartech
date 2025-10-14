@extends('admin.layouts.app')

@section('content')
<div class="page-wrapper">
    <div class="content">
        <div class="card shadow-sm">
            {{-- Header with title and Back button --}}
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0">Edit Bank Account</h4>
                <a href="{{ route('admin.bank-accounts.index') }}" class="btn btn-outline-dark">
                    ← Back
                </a>
            </div>

            <div class="card-body">
                {{-- Show validation errors --}}
                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong>There were some problems with your input:</strong>
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                {{-- Edit Bank Account Form --}}
                <form action="{{ route('admin.bank-accounts.update', $bankAccount->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Account Holder Name</label>
                        <input type="text" name="account_holder_name" class="form-control" 
                               value="{{ old('account_holder_name', $bankAccount->account_holder_name) }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Account Number</label>
                        <input type="text" name="account_number" class="form-control" 
                               value="{{ old('account_number', $bankAccount->account_number) }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">IFSC Code</label>
                        <input type="text" name="ifsc_code" class="form-control" 
                               value="{{ old('ifsc_code', $bankAccount->ifsc_code) }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Bank Name</label>
                        <input type="text" name="bank_name" class="form-control" 
                               value="{{ old('bank_name', $bankAccount->bank_name) }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Branch Name</label>
                        <input type="text" name="branch_name" class="form-control" 
                               value="{{ old('branch_name', $bankAccount->branch_name) }}">
                    </div>

                    <div class="d-flex justify-content-between">
                        <div>
                            <button type="submit" class="btn btn-primary">Update</button>
                            <a href="{{ route('admin.bank-accounts.index') }}" class="btn btn-secondary">Cancel</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
