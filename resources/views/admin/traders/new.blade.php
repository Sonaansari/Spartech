@extends('admin.layouts.app')

@section('content')
<div class="page-wrapper">
    <div class="content">
        <div class="card shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0">New Traders</h4>
            </div>

            <div class="card-body">
                {{-- ✅ Success Alert --}}
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                {{-- ❌ Error Alert --}}
                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong>Please fix the following errors:</strong>
                        <ul class="mb-0 mt-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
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
                                    <td>
                                        @if ($trader->status === 'approved')
                                            <span class="badge bg-success">Approved</span>
                                        @elseif ($trader->status === 'pending')
                                            <span class="badge bg-warning text-dark">Pending</span>
                                        @else
                                            <span class="badge bg-secondary">{{ ucfirst($trader->status) }}</span>
                                        @endif
                                    </td>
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

                                        @if ($trader->status === 'pending')
                                            <form method="POST"
                                                action="{{ route('admin.traders.verify', $trader->id) }}"
                                                class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-outline-success">
                                                    Verify
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center">No traders found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div> <!-- table-responsive -->
            </div> <!-- card-body -->
        </div> <!-- card -->
    </div> <!-- content -->
</div> <!-- page-wrapper -->

{{-- Trader Details Modal --}}
<div class="modal fade" id="traderModal" tabindex="-1" aria-labelledby="traderModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Trader Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">X</button>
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
                            <a id="modalAadharFileLink" href="" target="_blank">
                                <img id="modalAadharFile" src="" alt="" class="img-fluid rounded shadow-sm" style="max-height:100px;">
                            </a>
                        </td>
                    </tr>
                    <tr>
                        <th>PAN No</th>
                        <td id="modalPan">—</td>
                    </tr>
                    <tr>
                        <th>PAN File</th>
                        <td>
                            <a id="modalPanFileLink" href="" target="_blank">
                                <img id="modalPanFile" src="" alt="" class="img-fluid rounded shadow-sm" style="max-height:100px;">
                            </a>
                        </td>
                    </tr>
                    <tr>
                        <th>GST No</th>
                        <td id="modalGst">—</td>
                    </tr>
                    <tr>
                        <th>GST File</th>
                        <td>
                            <a id="modalGstFileLink" href="" target="_blank">
                                <img id="modalGstFile" src="" alt="" class="img-fluid rounded shadow-sm" style="max-height:100px;">
                            </a>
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

<script>
    document.querySelectorAll('.view-details-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            document.getElementById('modalName').innerText = this.dataset.name;
            document.getElementById('modalEmail').innerText = this.dataset.email;
            document.getElementById('modalPhone').innerText = this.dataset.phone;
            document.getElementById('modalAadhar').innerText = this.dataset.aadhar;
            document.getElementById('modalPan').innerText = this.dataset.pan;
            document.getElementById('modalGst').innerText = this.dataset.gst;

            // Image handling with clickable links
            const aadharFile = this.dataset.aadharfile || '';
            document.getElementById('modalAadharFile').src = aadharFile;
            document.getElementById('modalAadharFileLink').href = aadharFile;

            const panFile = this.dataset.panfile || '';
            document.getElementById('modalPanFile').src = panFile;
            document.getElementById('modalPanFileLink').href = panFile;

            const gstFile = this.dataset.gstfile || '';
            document.getElementById('modalGstFile').src = gstFile;
            document.getElementById('modalGstFileLink').href = gstFile;
        });
    });
</script>

@endsection
