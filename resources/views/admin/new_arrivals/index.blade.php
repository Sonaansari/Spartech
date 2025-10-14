@extends('admin.layouts.app')

@section('content')
<div class="page-wrapper">
    <div class="content">
        <div class="card shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4>New Arrivals</h4>
                <a href="{{ route('admin.new-arrivals.create') }}" class="btn btn-primary">
                    <i class="fa fa-plus" aria-hidden="true"></i> Add New Arrival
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

                <div class="table-responsive">
                    <table class="table datanew">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Product</th>
                                <th>Title</th>
                                <th>Image</th>
                                <th>Link</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($newArrivals as $index => $arrival)
                            <tr>
                                 <td>{{ $loop->iteration + ($newArrivals->currentPage() - 1) * $newArrivals->perPage() }}</td>

                                    {{-- Product --}}
                                    <td>
                                        {{ $arrival->product ? $arrival->product->name : '—' }}
                                    </td>
                                <td>{{ $arrival->title }}</td>
                                <td>
                                    @if($arrival->image)
                                        <img src="{{ asset('storage/app/public/'.$arrival->image) }}" alt="Image" width="80" class="rounded">
                                    @else
                                        —
                                    @endif
                                </td>
                                <td>
                                    @if($arrival->link)
                                        <a href="{{ $arrival->link }}" target="_blank">{{ $arrival->link }}</a>
                                    @else
                                        —
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('admin.new-arrivals.edit', $arrival->id) }}" class="btn btn-sm btn-info">
                                        <i class="fa fa-edit"></i> Edit
                                    </a>
                                    <form action="{{ route('admin.new-arrivals.destroy', $arrival->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
                                            <i class="fa fa-trash"></i> Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center">No new arrivals found.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                <div class="mt-3">
                    {{ $newArrivals->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
