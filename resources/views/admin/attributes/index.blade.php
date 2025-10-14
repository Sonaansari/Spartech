@extends('admin.layouts.app')

@section('content')
    <div class="page-wrapper">
        <div class="content">

            <h3>All Attributes</h3>

            <!-- Add Attribute -->
            <div class="card mb-3">
                <div class="card-body">
                    <form id="addAttributeForm" class="row g-2">
                        @csrf
                        <div class="col-auto" style="flex:1">
                            <input type="text" id="attribute_name" name="name" class="form-control"
                                placeholder="Attribute name (e.g. Size, Color)" required>
                        </div>
                        <div class="col-auto">
                            <button type="submit" class="btn btn-primary"><i class="fa fa-plus" aria-hidden="true"></i>Add Attribute</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Table -->
            <div class="card">
                <div class="card-body table-responsive">
                    <table class="table datanew">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Values</th>
                                <th>Options</th>
                            </tr>
                        </thead>
                        <tbody id="attributesTableBody">
                            @foreach ($attributes as $attribute)
                                <tr data-id="{{ $attribute->id }}">
                                    <td>{{ $loop->iteration }}</td>
                                    <td class="attr-name">{{ $attribute->name }}</td>
                                    <td class="attr-values">
                                        @if ($attribute->values)
                                            @foreach ($attribute->values as $val)
                                                <span class="badge rounded-pill bg-light text-dark me-1"
                                                    data-value-id="{{ $val['id'] ?? '' }}">
                                                    <span class="value-text">{{ $val['value'] ?? '' }}</span>
                                                    <a href="#" class="ms-2 edit-value-link"
                                                        data-attribute-id="{{ $attribute->id }}"
                                                        data-value-id="{{ $val['id'] ?? '' }}" title="Edit value">✎</a>
                                                    <a href="#" class="ms-1 delete-value-link text-danger"
                                                        data-attribute-id="{{ $attribute->id }}"
                                                        data-value-id="{{ $val['id'] ?? '' }}" title="Delete value">🗑</a>
                                                </span>
                                            @endforeach
                                        @endif

                                        <!-- Add small inline add form -->
                                        <div class="d-inline-block ms-2">
                                            <form class="d-inline add-value-form" data-attribute-id="{{ $attribute->id }}">
                                                @csrf
                                                <input type="text" name="value"
                                                    class="form-control form-control-sm d-inline-block"
                                                    placeholder="Add value" style="width:150px" required>
                                                <button class="btn btn-sm btn-success" type="submit">+</button>
                                            </form>
                                        </div>
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-info edit-attribute-btn"
                                            data-id="{{ $attribute->id }}"
                                            data-name="{{ $attribute->name }}">Edit</button>
                                        <button class="btn btn-sm btn-danger delete-attribute-btn"
                                            data-id="{{ $attribute->id }}">Delete</button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    @if ($attributes->isEmpty())
                        <p class="text-muted">No attributes yet. Add one above.</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Modals -->
        <!-- Edit Attribute Modal -->
        <div class="modal fade" id="editAttributeModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <form id="editAttributeForm">
                        @csrf
                        <div class="modal-header">
                            <h5 class="modal-title">Edit Attribute</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <input type="hidden" id="editAttributeId">
                            <div class="mb-3">
                                <label class="form-label">Name</label>
                                <input type="text" id="editAttributeName" name="name" class="form-control" required>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary">Save</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Edit Value Modal -->
        <div class="modal fade" id="editValueModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <form id="editValueForm">
                        @csrf
                        <div class="modal-header">
                            <h5 class="modal-title">Edit Value</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <input type="hidden" id="editValueAttributeId">
                            <input type="hidden" id="editValueId">
                            <div class="mb-3">
                                <label class="form-label">Value</label>
                                <input type="text" id="editValueText" name="value" class="form-control" required>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary">Save</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Confirm Delete Attribute Modal -->
        <div class="modal fade" id="confirmDeleteAttributeModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content p-3">
                    <div class="modal-header">
                        <h5 class="modal-title">Delete Attribute</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body text-center">
                        <p>Are you sure you want to delete this attribute? This will remove all its values.</p>
                        <input type="hidden" id="deleteAttributeId">
                        <div class="d-flex justify-content-center gap-2">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="button" id="confirmDeleteAttributeBtn" class="btn btn-danger">Delete</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Confirm Delete Value Modal -->
        <div class="modal fade" id="confirmDeleteValueModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content p-3">
                    <div class="modal-header">
                        <h5 class="modal-title">Delete Value</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body text-center">
                        <p>Are you sure you want to delete this value?</p>
                        <input type="hidden" id="deleteValueAttributeId">
                        <input type="hidden" id="deleteValueId">
                        <div class="d-flex justify-content-center gap-2">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="button" id="confirmDeleteValueBtn" class="btn btn-danger">Delete</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- include jquery & bootstrap (adjust if your project already includes them) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- bootstrap 5 js + css assumed already in admin layout; if not include them -->

    <script>
        $(function() {
            // CSRF for all ajax
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            // Helper to reload table portion
            function reloadTable() {
                $('#attributesTableBody').load(location.href + " #attributesTableBody > *");
            }

            // ADD ATTRIBUTE via AJAX
            $('#addAttributeForm').on('submit', function(e) {
                e.preventDefault();
                const name = $('#attribute_name').val().trim();
                if (!name) return;

                $.post("{{ route('admin.attributes.store') }}", {
                        name: name
                    })
                    .done(function(res) {
                        if (res.status === 'success') {
                            $('#attribute_name').val('');
                            reloadTable();
                        } else {
                            alert(res.message || 'Error');
                        }
                    })
                    .fail(function(xhr) {
                        console.error(xhr.responseText);
                        alert('Something went wrong');
                    });
            });

            // OPEN EDIT ATTRIBUTE
            $(document).on('click', '.edit-attribute-btn', function() {
                const id = $(this).data('id');
                const name = $(this).data('name');
                $('#editAttributeId').val(id);
                $('#editAttributeName').val(name);
                var modal = new bootstrap.Modal($('#editAttributeModal'));
                modal.show();
            });

            // SUBMIT EDIT ATTRIBUTE
            $('#editAttributeForm').on('submit', function(e) {
                e.preventDefault();
                const id = $('#editAttributeId').val();
                const name = $('#editAttributeName').val().trim();
                if (!name) return;

                $.ajax({
                    url: '/admin/attributes/' + id,
                    type: 'PUT',
                    data: {
                        name: name
                    },
                }).done(function(res) {
                    if (res.status === 'success') {
                        $('#editAttributeModal').modal('hide');
                        reloadTable();
                    } else {
                        alert(res.message || 'Error');
                    }
                }).fail(function(xhr) {
                    console.error(xhr.responseText);
                    alert('Something went wrong');
                });
            });

            // DELETE ATTRIBUTE (confirm)
            $(document).on('click', '.delete-attribute-btn', function() {
                const id = $(this).data('id');
                $('#deleteAttributeId').val(id);
                var modal = new bootstrap.Modal($('#confirmDeleteAttributeModal'));
                modal.show();
            });

            $('#confirmDeleteAttributeBtn').on('click', function() {
                const id = $('#deleteAttributeId').val();
                $.ajax({
                    url: '/admin/attributes/' + id,
                    type: 'DELETE'
                }).done(function(res) {
                    if (res.status === 'success') {
                        $('#confirmDeleteAttributeModal').modal('hide');
                        reloadTable();
                    } else {
                        alert(res.message || 'Error');
                    }
                }).fail(function(xhr) {
                    console.error(xhr.responseText);
                    alert('Something went wrong');
                });
            });

            // ADD VALUE (inline form)
            $(document).on('submit', '.add-value-form', function(e) {
                e.preventDefault();
                const form = $(this);
                const attributeId = form.data('attribute-id');
                const value = form.find('input[name="value"]').val().trim();
                if (!value) return;

                $.post('/admin/attributes/' + attributeId + '/values', {
                        value: value
                    })
                    .done(function(res) {
                        if (res.status === 'success') {
                            reloadTable();
                        } else {
                            alert(res.message || 'Error');
                        }
                    })
                    .fail(function(xhr) {
                        console.error(xhr.responseText);
                        alert('Something went wrong');
                    });
            });

            // OPEN EDIT VALUE modal
            $(document).on('click', '.edit-value-link', function(e) {
                e.preventDefault();
                const attrId = $(this).data('attribute-id');
                const valId = $(this).data('value-id');

                // read current text from DOM
                const valueText = $(this).closest('span[data-value-id]').find('.value-text').text().trim();

                $('#editValueAttributeId').val(attrId);
                $('#editValueId').val(valId);
                $('#editValueText').val(valueText);

                var modal = new bootstrap.Modal($('#editValueModal'));
                modal.show();
            });

            // SUBMIT EDIT VALUE
            $('#editValueForm').on('submit', function(e) {
                e.preventDefault();
                const attributeId = $('#editValueAttributeId').val();
                const valueId = $('#editValueId').val();
                const value = $('#editValueText').val().trim();
                if (!value) return;

                $.ajax({
                    url: '/admin/attributes/' + attributeId + '/values/' + valueId,
                    type: 'PUT',
                    data: {
                        value: value
                    }
                }).done(function(res) {
                    if (res.status === 'success') {
                        $('#editValueModal').modal('hide');
                        reloadTable();
                    } else {
                        alert(res.message || 'Error');
                    }
                }).fail(function(xhr) {
                    console.error(xhr.responseText);
                    alert('Something went wrong');
                });
            });

            // DELETE VALUE (open confirm)
            $(document).on('click', '.delete-value-link', function(e) {
                e.preventDefault();
                const attributeId = $(this).data('attribute-id');
                const valueId = $(this).data('value-id');
                $('#deleteValueAttributeId').val(attributeId);
                $('#deleteValueId').val(valueId);
                var modal = new bootstrap.Modal($('#confirmDeleteValueModal'));
                modal.show();
            });

            // CONFIRM DELETE VALUE
            $('#confirmDeleteValueBtn').on('click', function() {
                const attributeId = $('#deleteValueAttributeId').val();
                const valueId = $('#deleteValueId').val();

                $.ajax({
                    url: '/admin/attributes/' + attributeId + '/values/' + valueId,
                    type: 'DELETE'
                }).done(function(res) {
                    if (res.status === 'success') {
                        $('#confirmDeleteValueModal').modal('hide');
                        reloadTable();
                    } else {
                        alert(res.message || 'Error');
                    }
                }).fail(function(xhr) {
                    console.error(xhr.responseText);
                    alert('Something went wrong');
                });
            });

        });
    </script>
@endsection
