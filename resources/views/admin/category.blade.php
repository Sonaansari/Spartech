@extends('admin.layouts.app')

@section('content')
<div class="page-wrapper">
    <div class="content">
        <div class="col-md-10">

            <div class="row mt-4">

                <div class="col-md-8">
                    <div class="card">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table datanew">
                                    <thead>
                                        <tr>
                                            <th>Sr No</th>
                                            <th>Category Icon</th>
                                            <th>Category Name</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody id="categoryTableBody">
                                        @foreach ($categories as $cat)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>
                                                    @if ($cat->icon)
                                                        <img src="{{ asset('storage/app/public/categories/' . $cat->icon) }}" alt="icon" width="40" height="40">
                                                    @else
                                                        <img src="{{ asset('public/admin/assets/img/icons/upload.svg') }}" alt="default" width="40" height="40">
                                                    @endif
                                                </td>
                                                <td>{{ $cat->name }}</td>
                                                <td>
                                                    <a href="#" class="openEditModal"
                                                       data-id="{{ $cat->id }}"
                                                       data-name="{{ $cat->name }}"
                                                       data-icon="{{ $cat->icon }}">
                                                        <img src="{{ asset('public/admin/assets/img/icons/edit.svg') }}" alt="Edit">
                                                    </a>

                                                    <a href="#" class="openDeleteModal"
                                                       data-id="{{ $cat->id }}">
                                                        <img src="{{ asset('public/admin/assets/img/icons/delete.svg') }}" alt="Delete">
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Add Category Form -->
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header">Add Category</div>
                        <div class="card-body">
                            <form id="categoryForm" enctype="multipart/form-data">
                                @csrf
                                <div class="mb-3">
                                    <label for="category_name" class="form-label">Category Name</label>
                                    <input type="text" class="form-control" id="category_name" name="name" required>
                                </div>

                                <div class="mb-3">
                                    <label for="category_icon" class="form-label">Category Icon</label>
                                    <input type="file" class="form-control" id="category_icon" name="icon" accept="image/*">
                                </div>

                                <button type="submit" class="btn btn-primary w-100">Add Category</button>
                            </form>
                        </div>
                    </div>
                </div>

            </div> <!-- row -->
        </div>
    </div>
</div>

<!-- Delete Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content p-3">
            <div class="modal-header">
                <h5 class="modal-title">Delete Category</h5>
                 <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">x</button>
            </div>
            <div class="modal-body text-center">
                <p class="mb-6 fs-6">Are you sure you want to delete this category?</p>
                <input type="hidden" id="deleteCategoryId">
                <button type="button" id="confirmDelete" class="btn btn-danger">Delete</button>
            </div>
        </div>
    </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editCategoryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content p-3">
            <div class="modal-header">
                <h5 class="modal-title">Edit Category</h5>
                 <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">X</button>
            </div>
            <div class="modal-body">
                <form id="editCategoryForm" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="id" id="editCategoryId">

                    <div class="mb-3">
                        <label class="form-label">Category Name</label>
                        <input type="text" class="form-control" name="name" id="editCategoryName" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Current Icon</label><br>
                        <img id="currentIconPreview" src="" alt="Icon" width="50">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Change Icon</label>
                        <input type="file" class="form-control" name="icon" id="editCategoryIcon" accept="image/*">
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Update</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(function() {
    // ADD CATEGORY
    $('#categoryForm').on('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);

        $.ajax({
            url: "{{ route('admin.categories.store') }}",
            method: "POST",
            data: formData,
            contentType: false,
            processData: false,
            success: function(response) {
                Swal.fire({
                    toast: true,
                    icon: response.status,
                    title: response.message,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 3000
                });

                if (response.status === 'success') {
                    $('#categoryForm')[0].reset();
                    $('#categoryTableBody').load(location.href + " #categoryTableBody>*");
                }
            },
            error: function(xhr) {
                console.log(xhr.responseText);
                Swal.fire({
                    toast: true,
                    icon: 'error',
                    title: 'Something went wrong!',
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 3000
                });
            }
        });
    });

    // OPEN DELETE MODAL
    $(document).on('click', '.openDeleteModal', function() {
        $('#deleteCategoryId').val($(this).data('id'));
        $('#deleteModal').modal('show');
    });

    // CONFIRM DELETE
    $('#confirmDelete').on('click', function() {
        const deleteId = $('#deleteCategoryId').val();

        $.ajax({
            url: "/admin/category/" + deleteId,
            type: "DELETE",
            data: { _token: "{{ csrf_token() }}" },
            success: function(response) {
                $('#deleteModal').modal('hide');
                Swal.fire({
                    toast: true,
                    icon: response.status,
                    title: response.message,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 3000
                });

                if (response.status === 'success') {
                    $('#categoryTableBody').load(location.href + " #categoryTableBody>*");
                }
            },
            error: function() {
                Swal.fire({
                    toast: true,
                    icon: 'error',
                    title: 'Something went wrong!',
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 3000
                });
            }
        });
    });

    // OPEN EDIT MODAL
    $(document).on('click', '.openEditModal', function(e) {
        e.preventDefault();
        const id = $(this).data('id');
        const name = $(this).data('name');
        const icon = $(this).data('icon');

        $('#editCategoryId').val(id);
        $('#editCategoryName').val(name);

        if (icon) {
            $('#currentIconPreview').attr('src', '/storage/app/public/categories/' + icon).show();
        } else {
            $('#currentIconPreview').hide();
        }

        $('#editCategoryModal').modal('show');
    });

    // CHANGE ICON PREVIEW
    $(document).on('change', '#editCategoryIcon', function() {
        if (this.files && this.files[0]) {
            const reader = new FileReader();
            reader.onload = e => $('#currentIconPreview').attr('src', e.target.result).show();
            reader.readAsDataURL(this.files[0]);
        }
    });

    // UPDATE CATEGORY
    $('#editCategoryForm').on('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        const id = $('#editCategoryId').val();

        $.ajax({
            url: "/admin/category/" + id,
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
            headers: { "X-CSRF-TOKEN": "{{ csrf_token() }}" },
            success: function(response) {
                $('#editCategoryModal').modal('hide');
                Swal.fire({
                    toast: true,
                    icon: response.status,
                    title: response.message,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 3000
                });

                if (response.status === 'success') {
                    $('#categoryTableBody').load(location.href + " #categoryTableBody>*");
                }
            },
            error: function(xhr) {
                console.log(xhr.responseText);
                Swal.fire({
                    toast: true,
                    icon: 'error',
                    title: 'Something went wrong!',
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 3000
                });
            }
        });
    });
});
</script>
@endsection
