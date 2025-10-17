@extends('admin.layouts.app')

@section('content')
<div class="page-wrapper">
    <div class="content">
        <div class="card shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4>Quote Details</h4>
                <a href="{{ route('admin.quotes.index') }}" class="btn btn-secondary">
                    <i class="fa fa-arrow-left" aria-hidden="true"></i> Back
                </a>
            </div>

            <div class="card-body">
                {{-- Success Alert --}}
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <div class="row mb-3">
                    <div class="col-md-6">
                        <h6><strong>Product:</strong></h6>
                        <p>{{ $quote->product->name ?? '—' }}</p>
                    </div>
                    <div class="col-md-6">
                        <h6><strong>User:</strong></h6>
                        <p>{{ $quote->user->name ?? '—' }}</p>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <h6><strong>Quantity:</strong></h6>
                        <p>{{ $quote->quantity }}</p>
                    </div>
                    <div class="col-md-6">
                        <h6><strong>Budget:</strong></h6>
                        <p>
                            @if($quote->budget)
                                ₹{{ number_format($quote->budget, 2) }}
                            @else
                                —
                            @endif
                        </p>
                    </div>
                </div>

                <div class="mb-3">
                    <h6><strong>Requirements / Notes:</strong></h6>
                    <div class="border rounded p-3 bg-light">
                        {{ $quote->requirements ?? 'No additional requirements provided.' }}
                    </div>
                </div>

                <div class="mb-3">
                    <h6><strong>Shipping Address:</strong></h6>
                    <p>{{ $quote->shipping_address ?? '—' }}</p>
                </div>

                <div class="mb-3">
                    <h6><strong>Requested On:</strong></h6>
                    <p>{{ $quote->created_at->format('d M Y, h:i A') }}</p>
                </div>

                <div class="mt-4 text-end">
                    <a href="{{ route('admin.quotes.index') }}" class="btn btn-secondary">
                        <i class="fa fa-arrow-left"></i> Back to List
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
