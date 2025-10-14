@extends('admin.layouts.app')

@section('content')
<div class="page-wrapper">
    <div class="content">
        <div class="card shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4>UPI/QR Accounts</h4>
                <a href="{{ route('admin.upi-accounts.create') }}" class="btn btn-primary"><i class="fa fa-plus" aria-hidden="true"></i>Add UPI/QR Account</a>
                
            </div>
            <div class="card-body">
               @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

                <div class="table-responsive">
                        <table class="table datanew">
                            <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>UPI</th>
                            <th>QR Code</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($accounts as $index => $account)
                        <tr>
                            <td>{{ $index+1 }}</td>
                            
                            <td>{{ $account->upi_id ?? '—' }}</td>
                            <td>
                                @if($account->qr_code)
                                <img src="{{ asset('storage/app/public/'.$account->qr_code) }}" width="50" />
                                @endif
                            </td>
                            <td>
    <form action="{{ route('admin.upi-accounts.toggle', $account->id) }}" method="POST" class="d-inline">
        @csrf
        <button type="submit" class="btn btn-sm {{ $account->is_active ? 'btn-success' : 'btn-danger' }}">
            {{ $account->is_active ? 'Active' : 'Inactive' }}
        </button>
    </form>
</td>

                            <td>
                                <a href="{{ route('admin.upi-accounts.edit', $account->id) }}" class="btn btn-sm btn-info">Edit</a>
                                <form action="{{ route('admin.upi-accounts.toggle', $account->id) }}" method="POST" class="d-inline">@csrf
                                    <button type="submit" class="btn btn-sm btn-warning">{{ $account->is_active ? 'Deactivate' : 'Activate' }}</button>
                                </form>
                                <form action="{{ route('admin.upi-accounts.destroy', $account->id) }}" method="POST" class="d-inline">@csrf @method('DELETE')
                                    <button class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center">No UPI/QR accounts found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
