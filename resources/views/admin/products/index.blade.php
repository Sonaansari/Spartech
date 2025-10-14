@extends('admin.layouts.app')

@section('content')
    <div class="page-wrapper">
        <div class="content">
            <div class="card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">All Products</h4>

                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.products.bulk-export') }}" class="btn btn-success btn-sm">
                            📤 Export Products
                        </a>
                        <a href="{{ route('admin.products.create') }}" class="btn btn-primary btn-sm">
                            <i class="fa fa-plus" aria-hidden="true"></i> Add Product
                        </a>
                    </div>
                </div>


                <div class="card-body">
                    <!-- Success Alert -->
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show d-flex justify-content-between align-items-center"
                            role="alert">
                            <div>
                                {{ session('success') }}
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <!-- Error Alert -->
                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show d-flex justify-content-between align-items-center"
                            role="alert">
                            <div>
                                <strong>⚠️ Please fix the following errors:</strong>
                                <ul class="mb-0 mt-1">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table class="table datanew">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Image</th>
                                    <th>Name</th>
                                    {{-- <th>Model</th> --}}
                                    <th>Customer Price</th>
                                    <th>Trader Price</th>
                                    <th>Flags</th>
                                    <th>Created At</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($products as $index => $product)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>
                                            @if ($product->images->count())
                                                <img src="{{ asset('storage/app/public/' . $product->images->first()->image_path) }}" width="60" alt="Product Image">

                                            @endif

                                        </td>
                                        <td>{{ $product->name }}</td>
                                        {{-- <td>{{ $product->model ?? '-' }}</td> --}}
                                        <td>₹{{ number_format($product->customer_price, 2) }}</td>
                                        <td>₹{{ number_format($product->trader_price, 2) }}</td>
                                        <td>
                                            @if ($product->is_featured)
                                                <span class="badge bg-warning text-dark">Featured</span>
                                            @endif
                                            @if ($product->is_most_buy)
                                                <span class="badge bg-success">Most Buy</span>
                                            @endif
                                            @if ($product->is_best_deal)
                                                <span class="badge bg-danger">Best Deal</span>
                                            @endif
                                            @if (!$product->is_featured && !$product->is_most_buy && !$product->is_best_deal)
                                                <span class="text-muted">—</span>
                                            @endif
                                        </td>
                                        <td>{{ $product->created_at->format('d M, Y') }}</td>
                                        <td>
                                            <a href="{{ route('admin.products.edit', $product->id) }}"
                                                class="btn btn-sm btn-outline-primary">Edit</a>

                                            <!-- Delete Button triggers Modal -->
                                            <button type="button" class="btn btn-sm btn-outline-danger"
                                                data-bs-toggle="modal" data-bs-target="#deleteModal{{ $product->id }}">
                                                Delete
                                            </button>

                                            <!-- Delete Modal -->
                                            <div class="modal fade" id="deleteModal{{ $product->id }}" tabindex="-1"
                                                aria-labelledby="deleteModalLabel{{ $product->id }}" aria-hidden="true">
                                                <div class="modal-dialog modal-dialog-centered">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title"
                                                                id="deleteModalLabel{{ $product->id }}">Delete Product
                                                            </h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                                aria-label="Close"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            Are you sure you want to delete
                                                            <strong>{{ $product->name }}</strong>?
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary"
                                                                data-bs-dismiss="modal">Cancel</button>
                                                            <form
                                                                action="{{ route('admin.products.destroy', $product->id) }}"
                                                                method="POST">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="btn btn-danger">Yes,
                                                                    Delete</button>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- End Delete Modal -->

                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="text-center text-muted">No products found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div> <!-- table-responsive -->
                </div> <!-- card-body -->
            </div> <!-- card -->
        </div> <!-- content -->
    </div> <!-- page-wrapper -->
@endsection
