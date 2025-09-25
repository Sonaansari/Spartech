<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    {{-- New CSS Links For dashboard Cards--}}
    @include('admin.layout.css')
</head>

<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            @include('admin.layout.sidebar')

            <!-- Main Content -->
            <div class="col-md-10">
                <!-- Topbar -->
                @include('admin.layout.topbar')

                <div class="row mt-4">

                    <div class="col-md-8">
                        <div class="card">
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table datanew">
                                        <thead>
                                            <tr>
                                                <th>
                                                    <label class="checkboxs">
                                                        <input type="checkbox" id="select-all">
                                                        <span class="checkmarks"></span>
                                                    </label>
                                                </th>
                                                <th>Category Icon</th>
                                                <th>Category name</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody id="categoryTableBody">
                                            @foreach($categories as $cat)
                                            <tr>
                                                <td>
                                                    <label class="checkboxs">
                                                        <input type="checkbox">
                                                        <span class="checkmarks"></span>
                                                    </label>
                                                </td>
                                                <td>
                                                    @if($cat->icon)
                                                    <img src="{{ asset('storage/categories/' . $cat->icon) }}" alt="icon" width="40" height="40">
                                                    @else
                                                    <img src="admin/assets/img/icons/upload.svg" alt="default" width="40" height="40">
                                                    @endif
                                                </td>
                                                <td>{{$cat->name}}</td>
                                                <td>
                                                    <a href="#"
                                                        class="openEditModal"
                                                        data-id="{{ $cat->id }}"
                                                        data-name="{{ $cat->name }}"
                                                        data-icon="{{ $cat->icon }}">
                                                        <img src="admin/assets/img/icons/edit.svg" alt="Edit">
                                                    </a>

                                                    <a href="#" class="openDeleteModal" data-id="{{ $cat->id }}">
                                                        <img src="admin/assets/img/icons/delete.svg" alt="img">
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

                    <!-- Form Column -->
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-header">Add Category</div>
                            <div class="card-body">
                                <div id="toast-container"></div> <!-- For messages -->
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

                                    <button type="submit" class="btn btn-primary">Add Category</button>
                                </form>
                            </div>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </div>

    <!-- Delete Category Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content p-3">
                <div class="modal-header">
                    <h5 class="modal-title">Delete Category</h5>
                </div>

                <div class="modal-body text-center">
                    <p class="mb-6 fs-6">Are you sure you want to delete this category?</p>
                    <input type="hidden" id="deleteServiceId">

                    <button type="button" id="confirmDelete" class="btn btn-danger">Delete</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Service Modal -->
    <div class="modal fade" id="editCategoryModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content p-3">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Category</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <form id="editCategoryForm" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="id" id="editCategoryId">

                        <div class="mb-3">
                            <label class="form-label">Service Name</label>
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


    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#categoryForm').on('submit', function(e) {
                e.preventDefault();

                var formData = new FormData(this);

                $.ajax({
                    url: "{{ route('admin.categories.store') }}", // Your route to store category
                    method: "POST",
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(response) {
                        if (response.status === 'success') {
                            Swal.fire({
                                toast: true,
                                position: 'top-end',
                                icon: 'success',
                                title: response.message,
                                showConfirmButton: false,
                                timer: 5000,
                                timerProgressBar: true,
                                customClass: {
                                    popup: 'swal-success-custom'
                                }
                            });

                            $('#categoryForm')[0].reset(); // clear form
                            $('#categoryTableBody').load(location.href + " #categoryTableBody > *");
                        } else {
                            Swal.fire({
                                toast: true,
                                position: 'top-end',
                                icon: 'error',
                                title: response.message,
                                showConfirmButton: false,
                                timer: 5000,
                                timerProgressBar: true,
                                customClass: {
                                    popup: 'swal-error-custom'
                                }
                            });
                        }
                    },
                    error: function(xhr) {
                        Swal.fire({
                            toast: true,
                            position: 'top-end',
                            icon: 'error',
                            title: 'Something went wrong!',
                            showConfirmButton: false,
                            timer: 3000,
                            timerProgressBar: true,
                            customClass: {
                                popup: 'swal-error-custom'
                            }
                        });
                        console.log(xhr.responseText);
                    }
                });
            });
        });


        // When clicking delete button
        $(document).on('click', '.openDeleteModal', function() {
            deleteId = $(this).data('id');
            $('#deleteModal').modal('show');
        });


        // Confirm delete
        $('#confirmDelete').on('click', function() {
            if (deleteId) {
                $.ajax({
                    url: "/category/" + deleteId, // Laravel resource route
                    type: "DELETE",
                    data: {
                        _token: "{{ csrf_token() }}"
                    },
                    success: function(response) {
                        $('#deleteModal').modal('hide');

                        if (response.status === 'success') {
                            Swal.fire({
                                toast: true,
                                icon: 'success',
                                title: response.message,
                                position: 'top-end',
                                showConfirmButton: false,
                                timer: 3000
                            });

                            // Reload only table body
                            $('#categoryTableBody').load(location.href + " #categoryTableBody > *");
                        } else {
                            Swal.fire({
                                toast: true,
                                icon: 'error',
                                title: response.message,
                                position: 'top-end',
                                showConfirmButton: false,
                                timer: 3000
                            });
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
            }
        });

        $(document).on("click", ".openEditModal", function(e) {
            e.preventDefault();
            let id = $(this).data("id");
            let name = $(this).data("name");
            let icon = $(this).data("icon");

            $("#editCategoryId").val(id);
            $("#editCategoryName").val(name);

            if (icon) {
                $("#currentIconPreview").attr("src", "/storage/categories/" + icon).show();
            } else {
                $("#currentIconPreview").hide();
            }

            $("#editCategoryModal").modal("show");
        });

         // Preview new icon if selected
        $(document).on("change", "#editCategoryIcon", function() {
            let input = this;
            if (input.files && input.files[0]) {
                let reader = new FileReader();
                reader.onload = function(e) {
                    $("#currentIconPreview").attr("src", e.target.result).show();
                }
                reader.readAsDataURL(input.files[0]);
            }
        });

        // Handle update form submit
        $("#editCategoryForm").on("submit", function(e) {
            e.preventDefault();

            let formData = new FormData(this);
            let id = $("#editCategoryId").val();

            $.ajax({
                url: "/category/" + id,
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,
                headers: {
                    "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content")
                },
                success: function(response) {
                    $('#editCategoryModal').modal('hide');

                    if (response.status === 'success') {
                        Swal.fire({
                            toast: true,
                            icon: 'success',
                            title: response.message,
                            position: 'top-end',
                            showConfirmButton: false,
                            timer: 3000
                        });

                        // Reload only table body
                        $('#categoryTableBody').load(location.href + " #categoryTableBody > *");
                    } else {
                        Swal.fire({
                            toast: true,
                            icon: 'error',
                            title: response.message,
                            position: 'top-end',
                            showConfirmButton: false,
                            timer: 3000
                        });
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
    </script>
    @include('admin.layout.js')

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</body>

</html>