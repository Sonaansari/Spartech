@extends('admin.layouts.app')

@section('content')
<div class="page-wrapper">
    <div class="content">
        <div class="card shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0">✏️ Edit Product</h4>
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

                <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data" id="product-form">
                    @csrf
                    @method('PUT')
                    <div class="row">

                        <!-- Product Name -->
                        <div class="col-md-6 mb-3">
                            <label>Product Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" value="{{ old('name', $product->name) }}" required>
                        </div>

                        <!-- Category -->
                        <div class="col-md-6 mb-3">
                            <label>Category <span class="text-danger">*</span></label>
                            <select name="category_id" class="form-select" required>
                                <option value="">Select Category</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected':'' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Description -->
                        <div class="col-12 mb-3">
                            <label>Description</label>
                            <textarea name="description" id="editor" class="form-control" rows="4">{{ old('description', $product->description) }}</textarea>
                        </div>

                        <!-- Attributes -->
                        <div class="col-12 mb-3">
                            <label>Select Attributes (Optional)</label>
                            <select id="attribute-select" class="form-select" multiple>
                                @foreach($attributes as $attribute)
                                    <option value="{{ $attribute['id'] }}">{{ $attribute['name'] }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-12 mb-3" id="attribute-sections"></div>

                        <!-- Existing Images -->
                        <div class="col-12 mb-3">
                            <label>Existing Images</label>
                            <div style="display:flex;flex-wrap:wrap;gap:10px;">
                                @foreach($product->images as $image)
                                    <div class="position-relative" style="width:100px;height:100px;">
                                        <img src="{{ asset('storage/app/public/'.$image->image_path) }}" class="img-thumbnail" style="width:100%;height:100%;object-fit:cover;">
                                        <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 delete-image" data-id="{{ $image->id }}" style="border-radius:50%;">×</button>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- Upload New Images -->
                        <div class="col-12 mb-3">
                            <label>Add More Images</label>
                            <input type="file" id="product-images" name="images[]" class="form-control" multiple>
                            <div id="images-preview" style="display:flex;flex-wrap:wrap;gap:10px;margin-top:10px;"></div>
                        </div>

                        <!-- Prices -->
                        <div class="col-md-6 mb-3">
                            <label>Customer Price (₹)</label>
                            <input type="number" name="customer_price" step="0.01" class="form-control" value="{{ old('customer_price', $product->customer_price) }}" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Trader Price (₹)</label>
                            <input type="number" name="trader_price" step="0.01" class="form-control" value="{{ old('trader_price', $product->trader_price) }}" required>
                        </div>

                        <!-- MOQ -->
                        <div class="col-md-6 mb-3">
                            <label>Minimum Order Quantity <span class="text-danger">*</span></label>
                            <input type="number" name="min_order_qty" min="1" class="form-control" value="{{ old('min_order_qty', $product->min_order_qty ?? 1) }}" required>
                        </div>

                        <!-- RFQ -->
                        <div class="col-md-6 mb-3">
                            <label>Request for Quotation</label>
                            <div class="form-check">
                                <input type="checkbox" name="allow_quote_request" value="1" class="form-check-input" {{ $product->allow_quote_request ? 'checked':'' }}>
                                <label class="form-check-label">Allow customers to request a quote</label>
                            </div>
                        </div>

                        <!-- Highlight -->
                        <div class="col-12 mb-3">
                            <label>Highlight Product</label><br>
                            <label class="form-check form-check-inline"><input type="checkbox" name="is_featured" value="1" {{ $product->is_featured ? 'checked':'' }}> Featured</label>
                            <label class="form-check form-check-inline"><input type="checkbox" name="is_most_buy" value="1" {{ $product->is_most_buy ? 'checked':'' }}> Most Buy</label>
                            <label class="form-check form-check-inline"><input type="checkbox" name="is_best_deal" value="1" {{ $product->is_best_deal ? 'checked':'' }}> Best Deal</label>
                        </div>

                        <div class="col-12 text-end">
                            <button type="submit" class="btn btn-primary">💾 Update Product</button>
                        </div>

                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.ckeditor.com/4.21.0/standard/ckeditor.js"></script>
<link href="https://cdn.jsdelivr.net/npm/choices.js/public/assets/styles/choices.min.css" rel="stylesheet"/>
<script src="https://cdn.jsdelivr.net/npm/choices.js/public/assets/scripts/choices.min.js"></script>

<script>
CKEDITOR.replace('editor');

document.addEventListener('DOMContentLoaded', function() {
    const attributesData = @json($attributes);
    const productAttributesRaw = @json($productAttributes); 
    const attrSelect = document.getElementById('attribute-select');
    const attrSections = document.getElementById('attribute-sections');
    const choices = new Choices(attrSelect, { removeItemButton:true, searchEnabled:true, shouldSort:false });

    // Normalize product attributes for easy use
    const productAttributes = {};
    for (const attrId in productAttributesRaw) {
        const raw = productAttributesRaw[attrId] || {};
        productAttributes[attrId] = (raw.values || []).map((val, i) => ({
            value: val,
            price: raw.prices?.[i] ?? '',
            qty: raw.quantities?.[i] ?? 1
        }));
    }

    // Preselect attribute IDs that exist in productAttributes
    Object.keys(productAttributes).forEach(id => choices.setChoiceByValue(id));

    function renderSections() {
        attrSections.innerHTML = '';
        const selectedAttrIds = Array.from(attrSelect.selectedOptions).map(opt => opt.value);

        selectedAttrIds.forEach(attrId => {
            const attr = attributesData.find(a => a.id == attrId);
            if (!attr) return;

            // Ensure values are plain strings (in case they are objects)
            const attrValues = (attr.values || []).map(v => typeof v === 'object' ? v.value || v.name || '' : v).filter(Boolean);

            const section = document.createElement('div');
            section.classList.add('border', 'rounded', 'p-3', 'mb-3');
            section.innerHTML = `
                <h6 class="fw-bold mb-2">${attr.name}</h6>
                <select class="form-select mb-2 value-select" data-attr="${attr.id}" multiple>
                    ${attrValues.map(v => `<option value="${v}">${v}</option>`).join('')}
                </select>
                <div class="value-details" id="details-${attr.id}"></div>
            `;
            attrSections.appendChild(section);

            const valSelect = section.querySelector('.value-select');
            const valChoices = new Choices(valSelect, { removeItemButton:true, searchEnabled:true });
            const existingVals = productAttributes[attrId] || [];

            // Preselect existing values
            existingVals.forEach(v => {
                if (v.value) valChoices.setChoiceByValue(v.value);
            });

            // Function to re-render the detail blocks
            function updateDetails() {
                const detailsDiv = section.querySelector(`#details-${attr.id}`);
                detailsDiv.innerHTML = '';
                const selectedValues = Array.from(valSelect.selectedOptions).map(o => o.value);

                selectedValues.forEach(valName => {
                    const existing = existingVals.find(x => x.value === valName) || {};

                    const block = document.createElement('div');
                    block.classList.add('border', 'rounded', 'p-2', 'mb-2', 'value-block');
                    block.innerHTML = `
                        <div class="d-flex justify-content-between align-items-center">
                            <strong>${valName}</strong>
                            <button type="button" class="btn btn-sm btn-outline-danger remove-value">❌ Remove</button>
                        </div>
                        <div class="d-flex gap-2 mt-2">
                            <input type="hidden" name="attributes[${attr.id}][values][]" value="${valName}">
                            <input type="number" step="0.01" name="attributes[${attr.id}][prices][]" class="form-control" placeholder="Price" value="${existing.price}">
                            <input type="number" name="attributes[${attr.id}][quantities][]" class="form-control" placeholder="Qty" value="${existing.qty}">
                        </div>
                    `;
                    detailsDiv.appendChild(block);
                });

                // Remove button logic
                detailsDiv.querySelectorAll('.remove-value').forEach(btn => {
                    btn.addEventListener('click', function() {
                        const block = this.closest('.value-block');
                        const valToRemove = block.querySelector('input[type="hidden"]').value;
                        block.remove();
                        valChoices.removeActiveItemsByValue(valToRemove);
                    });
                });
            }

            // Initial prefill
            updateDetails();

            // On change
            valSelect.addEventListener('change', updateDetails);
        });
    }

    attrSelect.addEventListener('change', renderSections);
    renderSections();

    // Image preview before upload
    const imgInput = document.getElementById('product-images');
    const imgPreview = document.getElementById('images-preview');
    imgInput.addEventListener('change', function() {
        imgPreview.innerHTML = '';
        Array.from(imgInput.files).forEach(file => {
            const reader = new FileReader();
            reader.onload = e => {
                const div = document.createElement('div');
                div.style.width = '100px';
                div.style.height = '100px';
                div.style.border = '1px solid #ccc';
                div.style.borderRadius = '8px';
                div.innerHTML = `<img src="${e.target.result}" style="width:100%;height:100%;object-fit:cover;">`;
                imgPreview.appendChild(div);
            };
            reader.readAsDataURL(file);
        });
    });
    
    
    // Image Delete Logic
document.addEventListener('click', function (e) {
    if (e.target.classList.contains('delete-image')) {
        const btn = e.target;
        const imageId = btn.getAttribute('data-id');

        if (!confirm('Are you sure you want to delete this image?')) return;

        fetch(`{{ route('admin.products.image.delete', '') }}/${imageId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            }
        })
        .then(res => res.json())
        .then(data => {
            if (data.status) {
                btn.closest('.position-relative').remove();
            } else {
                alert(data.message || 'Failed to delete image');
            }
        })
        .catch(() => alert('Something went wrong. Please try again.'));
    }
});

});
</script>

<style>
.value-block:hover { background-color:#f7f9ff; }
.delete-image { opacity:0.8; font-weight:bold; }
</style>

@endsection
