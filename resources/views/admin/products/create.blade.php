@extends('admin.layouts.app')

@section('content')
<div class="page-wrapper">
    <div class="content">
        <div class="card shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0">Add New Product</h4>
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

                <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" id="product-form">
                    @csrf
                    <div class="row">
                        <!-- Product Name -->
                        <div class="col-md-6 mb-3">
                            <label>Product Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                        </div>

                        <!-- Category -->
                        <div class="col-md-6 mb-3">
                            <label>Category <span class="text-danger">*</span></label>
                            <select name="category_id" class="form-select" required>
                                <option value="">Select Category</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected':'' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Description -->
                        <div class="col-12 mb-3">
                            <label>Description</label>
                            <textarea name="description" id="editor" class="form-control" rows="4">{{ old('description') }}</textarea>
                        </div>

                        <!-- Attributes -->
                        <div class="col-12 mb-3">
                            <label>Select Attributes (Optional)</label>
                            <select id="attribute-select" class="form-select" multiple>
                                @foreach($attributes as $attribute)
                                    <option value="{{ $attribute->id }}">{{ $attribute->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-12 mb-3" id="attribute-sections"></div>

                        <!-- Product Images -->
                        <div class="col-12 mb-3">
                            <label>Product Images</label>
                            <!-- Fixed: Added name="images[]" so Laravel can receive multiple files -->
                            <input type="file" id="product-images" name="images[]" accept="image/*" class="form-control" multiple>
                            <small class="text-muted">You can remove any selected image before submission.</small>
                        </div>
                        <div class="col-12 mb-3" id="images-preview" style="display:flex; flex-wrap:wrap; gap:10px;"></div>

                        <!-- Prices -->
                        <div class="col-md-6 mb-3">
                            <label>Customer Price (₹)</label>
                            <input type="number" name="customer_price" step="0.01" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Trader Price (₹)</label>
                            <input type="number" name="trader_price" step="0.01" class="form-control" required>
                        </div>

                        <!-- MOQ -->
                        <div class="col-md-6 mb-3">
                            <label>Minimum Order Quantity <span class="text-danger">*</span></label>
                            <input type="number" name="min_order_qty" min="1" class="form-control" value="1" required>
                        </div>

                        <!-- RFQ -->
                        <div class="col-md-6 mb-3">
                            <label>Request for Quotation</label>
                            <div class="form-check">
                                <input type="checkbox" name="allow_quote_request" value="1" class="form-check-input">
                                <label class="form-check-label">Allow customers to request a quote</label>
                            </div>
                        </div>

                        <!-- Highlight -->
                        <div class="col-12 mb-3">
                            <label>Highlight Product</label><br>
                            <label class="form-check form-check-inline"><input type="checkbox" name="is_featured" value="1"> Featured</label>
                            <label class="form-check form-check-inline"><input type="checkbox" name="is_most_buy" value="1"> Most Buy</label>
                            <label class="form-check form-check-inline"><input type="checkbox" name="is_best_deal" value="1"> Best Deal</label>
                        </div>

                        <div class="col-12 text-end">
                            <button type="submit" class="btn btn-primary">💾 Save Product</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Scripts -->
<script src="https://cdn.ckeditor.com/4.21.0/standard/ckeditor.js"></script>
<script src="https://cdn.jsdelivr.net/npm/choices.js/public/assets/scripts/choices.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/choices.js/public/assets/styles/choices.min.css" rel="stylesheet"/>

<script>
CKEDITOR.replace('editor');

const attributesData = @json($attributes);

document.addEventListener('DOMContentLoaded', function() {
    // Attributes Select
    const attrSelect = document.getElementById('attribute-select');
    const attrSections = document.getElementById('attribute-sections');
    new Choices(attrSelect, { removeItemButton:true, searchEnabled:true, shouldSort:false });

    attrSelect.addEventListener('change', function() {
        attrSections.innerHTML = '';
        const selectedAttrIds = Array.from(attrSelect.selectedOptions).map(opt => opt.value);

        selectedAttrIds.forEach(attrId => {
            const attr = attributesData.find(a => a.id == attrId);
            if(!attr) return;

            const section = document.createElement('div');
            section.classList.add('border','rounded','p-3','mb-3');
            section.innerHTML = `
                <h6 class="fw-bold mb-2">${attr.name}</h6>
                <select class="form-select mb-2 value-select" data-attr="${attr.id}" multiple>
                    ${attr.values.map(v => `<option value="${v.value}">${v.value}</option>`).join('')}
                </select>
                <div class="value-details" id="details-${attr.id}"></div>
            `;
            attrSections.appendChild(section);

            const valSelect = section.querySelector('.value-select');
            const valChoices = new Choices(valSelect, { removeItemButton:true, searchEnabled:true });

            valSelect.addEventListener('change', function() {
                const detailsDiv = section.querySelector(`#details-${attr.id}`);
                detailsDiv.innerHTML = '';

                const selectedValues = Array.from(valSelect.selectedOptions).map(o => o.value);
                selectedValues.forEach(v => {
                    const block = document.createElement('div');
                    block.classList.add('border', 'rounded', 'p-2', 'mb-2', 'value-block');
                    block.innerHTML = `
                        <div class="d-flex justify-content-between align-items-center">
                            <strong>${v}</strong>
                            <button type="button" class="btn btn-sm btn-outline-danger remove-value">❌ Remove</button>
                        </div>
                        <div class="d-flex gap-2 mt-2">
                            <input type="hidden" name="attributes[${attr.id}][values][]" value="${v}">
                            <input type="number" step="0.01" name="attributes[${attr.id}][prices][]" class="form-control" placeholder="Price">
                            <input type="number" name="attributes[${attr.id}][quantities][]" class="form-control" value="1" placeholder="Qty">
                        </div>
                    `;
                    detailsDiv.appendChild(block);
                });

                detailsDiv.querySelectorAll('.remove-value').forEach(btn => {
                    btn.addEventListener('click', function() {
                        const block = this.closest('.value-block');
                        const valToRemove = block.querySelector('input[type="hidden"]').value;
                        block.remove();
                        const selectEl = section.querySelector('.value-select').choices;
                        if(selectEl) selectEl.removeActiveItemsByValue(valToRemove);
                    });
                });
            });
        });
    });

    // Image Preview (No Crop)
    const imgInput = document.getElementById('product-images');
    const imgPreview = document.getElementById('images-preview');
    imgInput.addEventListener('change', function() {
        imgPreview.innerHTML = '';
        Array.from(imgInput.files).forEach((file, index) => {
            const reader = new FileReader();
            reader.onload = e => {
                const div = document.createElement('div');
                div.style.position = 'relative';
                div.style.width = '100px';
                div.style.height = '100px';
                div.style.border = '1px solid #ccc';
                div.style.borderRadius = '8px';
                div.innerHTML = `
                    <img src="${e.target.result}" style="width:100%; height:100%; object-fit:cover; border-radius:8px;">
                    <button type="button" class="btn btn-sm btn-danger" style="position:absolute; top:3px; right:3px;">×</button>
                `;
                div.querySelector('button').onclick = () => {
                    div.remove();
                    // Remove file from input
                    const dt = new DataTransfer();
                    Array.from(imgInput.files).forEach((f, i) => { if(i!==index) dt.items.add(f) });
                    imgInput.files = dt.files;
                };
                imgPreview.appendChild(div);
            };
            reader.readAsDataURL(file);
        });
    });
});
</script>

<style>
.value-block:hover { background-color:#f7f9ff; }
</style>
@endsection
