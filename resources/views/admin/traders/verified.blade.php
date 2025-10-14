@extends('admin.layouts.app')

@section('content')
<div class="page-wrapper">
    <div class="content">
        <div class="card shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0">Verified Traders</h4>
                <a href="{{ route('admin.traders.new') }}" class="btn btn-primary btn-sm">
                   </i> New Trader
                </a>
            </div>

            <div class="card-body">
                {{-- ✅ Success Alert --}}
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show d-flex justify-content-between align-items-center"
                        role="alert">
                        <div>{{ session('success') }}</div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                {{-- ❌ Error Alert --}}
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

                {{-- ✅ Traders Table --}}
                <div class="table-responsive">
                    <table class="table datanew align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Status</th>
                                <th>Created On</th>
                                <th>Verified On</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($traders as $index => $trader)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $trader->user->name ?? '—' }}</td>
                                    <td>{{ $trader->user->email ?? '—' }}</td>
                                    <td>{{ $trader->user->phone ?? '—' }}</td>
                                    <td><span class="badge bg-success">{{ ucfirst($trader->status) }}</span></td>
                                    <td>{{ $trader->created_at?->format('d M, Y') ?? '—' }}</td>
                                    <td>{{ $trader->updated_at?->format('d M, Y') ?? '—' }}</td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-primary view-details-btn"
                                            data-bs-toggle="modal" data-bs-target="#traderModal"
                                            data-name="{{ $trader->user->name ?? '—' }}"
                                            data-email="{{ $trader->user->email ?? '—' }}"
                                            data-phone="{{ $trader->user->phone ?? '—' }}"
                                            data-aadhar="{{ $trader->aadhar_no ?? '—' }}"
                                            data-aadharfile="{{ $trader->aadhar_file ? asset('storage/app/public/traders/aadhar/' . $trader->aadhar_file) : '' }}"
                                            data-pan="{{ $trader->pan_no ?? '—' }}"
                                            data-panfile="{{ $trader->pan_file ? asset('storage/app/public/traders/pan/' . $trader->pan_file) : '' }}"
                                            data-gst="{{ $trader->gst_no ?? '—' }}"
                                            data-gstfile="{{ $trader->gst_file ? asset('storage/app/public/traders/gst/' . $trader->gst_file) : '' }}">
                                            View
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted">No verified traders found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div> <!-- table-responsive -->
            </div> <!-- card-body -->
        </div> <!-- card -->
    </div> <!-- content -->
</div> <!-- page-wrapper -->

{{--  Trader Details Modal --}}
<div class="modal fade" id="traderModal" tabindex="-1" aria-labelledby="traderModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Trader Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <table class="table table-bordered">
                    <tr>
                        <th>Name</th>
                        <td id="modalName">—</td>
                    </tr>
                    <tr>
                        <th>Email</th>
                        <td id="modalEmail">—</td>
                    </tr>
                    <tr>
                        <th>Phone</th>
                        <td id="modalPhone">—</td>
                    </tr>
                    <tr>
                        <th>Aadhar No</th>
                        <td id="modalAadhar">—</td>
                    </tr>
                    <tr>
                        <th>Aadhar File</th>
                        <td>
                            <img id="modalAadharFile" src="" alt="" class="img-fluid rounded shadow-sm preview-img"
                                style="max-height:100px; cursor:pointer;">
                        </td>
                    </tr>
                    <tr>
                        <th>PAN No</th>
                        <td id="modalPan">—</td>
                    </tr>
                    <tr>
                        <th>PAN File</th>
                        <td>
                            <img id="modalPanFile" src="" alt="" class="img-fluid rounded shadow-sm preview-img"
                                style="max-height:100px; cursor:pointer;">
                        </td>
                    </tr>
                    <tr>
                        <th>GST No</th>
                        <td id="modalGst">—</td>
                    </tr>
                    <tr>
                        <th>GST File</th>
                        <td>
                            <img id="modalGstFile" src="" alt="" class="img-fluid rounded shadow-sm preview-img"
                                style="max-height:100px; cursor:pointer;">
                        </td>
                    </tr>
                </table>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    Close
                </button>
            </div>
        </div>
    </div>
</div>

{{-- 🔍 Image Preview Modal --}}
<div class="modal fade" id="imagePreviewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content bg-transparent border-0 position-relative" style="cursor: pointer;">
            {{-- Close button --}}
            <button type="button" class="btn btn-light btn-sm position-absolute top-0 end-0 m-3 close-preview"
                aria-label="Close">
                <i class="fa fa-times"></i>
            </button>
            <div class="modal-body text-center p-0">
                <img id="previewImage" src="" class="img-fluid rounded shadow-lg" alt="Preview Image"
                    style="max-height: 90vh;">
            </div>
        </div>
    </div>
</div>

{{-- 🧠 JavaScript --}}
<script>
    // Fill trader modal data
    document.querySelectorAll('.view-details-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            document.getElementById('modalName').innerText = this.dataset.name;
            document.getElementById('modalEmail').innerText = this.dataset.email;
            document.getElementById('modalPhone').innerText = this.dataset.phone;
            document.getElementById('modalAadhar').innerText = this.dataset.aadhar;
            document.getElementById('modalPan').innerText = this.dataset.pan;
            document.getElementById('modalGst').innerText = this.dataset.gst;

            document.getElementById('modalAadharFile').src = this.dataset.aadharfile || '';
            document.getElementById('modalPanFile').src = this.dataset.panfile || '';
            document.getElementById('modalGstFile').src = this.dataset.gstfile || '';
        });
    });

    // Image preview on click
    document.querySelectorAll('.preview-img').forEach(img => {
        img.addEventListener('click', function() {
            if (this.src) {
                document.getElementById('previewImage').src = this.src;
                const modal = new bootstrap.Modal(document.getElementById('imagePreviewModal'));
                modal.show();
            }
        });
    });

    // Close preview modal on outside click
    document.getElementById('imagePreviewModal').addEventListener('click', function(e) {
        const modal = bootstrap.Modal.getInstance(this);
        if (e.target.id === 'previewImage') return; // don’t close if clicking on image
        if (modal) modal.hide();
    });

    // Close via button
    document.querySelector('.close-preview').addEventListener('click', function(e) {
        e.stopPropagation();
        const modalEl = document.getElementById('imagePreviewModal');
        const modal = bootstrap.Modal.getInstance(modalEl);
        if (modal) modal.hide();
    });
</script>
@endsection
