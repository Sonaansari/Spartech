@extends('admin.layouts.app')

@section('content')
<div class="page-wrapper">
    <div class="content">
        <div class="card shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4>Quote Requests</h4>
            </div>
            <div class="card-body">
                {{-- Success Alert --}}
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <div class="table-responsive">
                    <table class="table datanew table-striped">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Product</th>
                                <th>User</th>
                                <th>Requirements</th>
                                <th>Quantity</th>
                                <th>Budget</th>
                                <th>Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($quotes as $index => $quote)
                                <tr>
                                    <td>{{ $loop->iteration + ($quotes->currentPage() - 1) * $quotes->perPage() }}</td>
                                    <td>{{ $quote->product->name ?? '—' }}</td>
                                    <td>{{ $quote->user->name ?? '—' }}</td>
                                    <td>{{ Str::limit($quote->requirements, 40) ?? '—' }}</td>
                                    <td>{{ $quote->quantity }}</td>
                                    <td>
                                        @if($quote->budget)
                                            ₹{{ number_format($quote->budget, 2) }}
                                        @else
                                            —
                                        @endif
                                    </td>
                                    <td>{{ $quote->created_at->format('d M Y') }}</td>
                                    <td>
                                        <a href="{{ route('admin.quotes.show', $quote->id) }}" class="btn btn-sm btn-info">
                                            <i class="fa fa-eye"></i> View
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center">No quote requests found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                <div class="mt-3">
                    {{ $quotes->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
