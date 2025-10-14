@extends('admin.layouts.app')

@section('content')
<div class="page-wrapper">
    <div class="content">
        <div class="card shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4>Bank Accounts</h4>
                <a href="{{ route('admin.bank-accounts.create') }}" class="btn btn-primary"><i class="fa fa-plus" aria-hidden="true"></i>Add Bank Account</a>
            </div>
            <div class="card-body">
                {{-- Success alert --}}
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
                            <th>Holder Name</th>
                            <th>Account No</th>
                            <th>IFSC</th>
                            <th>Bank</th>
                            <th>Branch</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($accounts as $index => $account)
                        <tr>
                            <td>{{ $index+1 }}</td>
                            <td>{{ $account->account_holder_name }}</td>
                            <td>{{ $account->account_number }}</td>
                            <td>{{ $account->ifsc_code }}</td>
                            <td>{{ $account->bank_name }}</td>
                            <td>{{ $account->branch_name ?? '—' }}</td>
                            <td>
    <form action="{{ route('admin.bank-accounts.toggle', $account->id) }}" method="POST" class="d-inline">
        @csrf
        <button type="submit" class="btn btn-sm {{ $account->is_active ? 'btn-success' : 'btn-danger' }}">
            {{ $account->is_active ? 'Active' : 'Inactive' }}
        </button>
    </form>
</td>

                            <td>
                                <a href="{{ route('admin.bank-accounts.edit', $account->id) }}" class="btn btn-sm btn-info">Edit</a>
                                <form action="{{ route('admin.bank-accounts.toggle', $account->id) }}" method="POST" class="d-inline">@csrf
                                    <button type="submit" class="btn btn-sm btn-warning">{{ $account->is_active ? 'Deactivate' : 'Activate' }}</button>
                                </form>
                                <form action="{{ route('admin.bank-accounts.destroy', $account->id) }}" method="POST" class="d-inline">@csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center">No bank accounts found.</td>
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
