@extends('admin.layouts.app')

@section('content')
<div class="page-wrapper">
    <div class="content">
        <div class="card shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0">Bulk Import Products</h4>
                <a href="{{ route('admin.products.index') }}" class="btn btn-sm btn-secondary">⬅ Back to Products</a>
            </div>

            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.products.bulk-import') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label>Upload CSV / Excel File</label>
                        <input type="file" name="file" class="form-control" required>
                    </div>
                    <div class="text-end">
                        <button type="submit" class="btn btn-primary">📥 Import Products</button>
                    </div>
                </form>

                <div class="mt-3">
                    <p>⚠️ Column headers in CSV/Excel should match:</p>
                    <code>name, model, description, category_id, customer_price, trader_price, engine_model, engine_power, fuel_tank, bucket_capacity, lifting_capacity, digging_depth, operating_weight, dimensions, is_featured, is_most_buy, is_best_deal, attributes, images</code>
                    <br>
                    <small>Attributes column should contain JSON string like: {"1":[1,2],"2":[3]}</small>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
