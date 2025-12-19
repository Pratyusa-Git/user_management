@extends('layouts.admin')

@section('page-title', 'Manage Contacts')

@section('admin-content')
<div class="bg-white rounded-lg shadow overflow-hidden">
    <div class="p-6 border-b border-gray-200">
        <h3 class="text-2xl font-bold text-gray-800">Manage Contacts</h3>
    </div>

    <div class="p-6">
        <table class="table table-hover w-full" id="contacts-table">
            <thead class="bg-gray-50">
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Gender</th>
                    <th>Birth Day</th>
                    <th>Profile Image</th>
                    <th>Submitted On</th>
                    <th style="padding-inline: 90px;">Actions</th>
                </tr>
            </thead>
        </table>
    </div>
</div>

@include('admin.contacts.modals')

@endsection

@push('scripts')
<script>
$(document).ready(function() {
    const table = $('#contacts-table').DataTable({
        processing: true,
        serverSide: false,
        ajax: '{{ route("admin.contacts.index") }}',
        columns: [
            { data: 'name', defaultContent: '—' },
            { data: 'email', defaultContent: '—' },
            { data: 'phone', defaultContent: '—' },
            { data: 'gender', defaultContent: '—' },
            { data: 'birth_day', defaultContent: '—' },
            { data: 'profile_image', orderable: false, searchable: false },
            { data: 'created_at' },
            { data: 'action', orderable: false, searchable: false }
        ],
        order: [[6, 'desc']],
        pageLength: 25,
        responsive: true
    });

    // View Details
    $('body').on('click', '.view-details', function() {
        const id = $(this).data('id');

        $.get(`{{ url('admin/contacts') }}/${id}`, function(data) {
            let html = '<dl class="grid grid-cols-1 md:grid-cols-2 gap-6">';
            data.details.forEach(item => {
                if (item.value || (item.images && item.images.length > 0)) {
                    html += `<dt class="font-semibold text-gray-700">${item.label}:</dt>`;
                    html += `<dd class="text-gray-900">`;

                    if (item.images && item.images.length > 0) {
                        html += '<div class="flex flex-wrap gap-4 mt-2">';
                        item.images.forEach(url => {
                            html += `<img src="${url}" class="h-32 w-32 rounded-lg object-cover shadow border" alt="${item.label}">`;
                        });
                        html += '</div>';
                    } else {
                        html += item.value || '—';
                    }

                    html += `</dd>`;
                }
            });
            html += '</dl>';
            $('#detailsBody').html(html || '<p class="text-gray-500 text-center">No details found.</p>');
            $('#detailsModal').modal('show');
        });
    });

    // Edit Contact with Image Preview
    $('body').on('click', '.edit-contact', function() {
        const id = $(this).data('id');
        const storageUrl = '{{ asset("storage") }}';

        $.get(`{{ url('admin/contacts') }}/${id}/edit`, function(data) {
            let html = '<form id="editContactForm" enctype="multipart/form-data">';
            let profileImages = [];

            data.details.forEach(item => {
                if (item.images && item.images.length > 0) {
                    profileImages = item.images;
                }

                if(item.type !== 'file'){
                    html += `<div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">${item.label}</label>
                        <input type="hidden" name="details[${item.field_id}][field_id]" value="${item.field_id}">
                        <input type="text" name="details[${item.field_id}][value]" value="${item.value || ''}" class="form-control mt-1" required>
                    </div>`;
                }
            });

            // Profile Image Upload with Preview
            html += `<div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">Profile Image</label>
                <input type="file" name="profile_image" id="profile_image_input" class="form-control mt-1" accept="image/*">
                <div id="imagePreview" class="mt-4 flex flex-wrap gap-4"></div>
            </div>`;

            html += '</form>';

            $('#editBody').html(html);
            $('#editContactId').val(id);

            // Show current images
            $('#imagePreview').empty();
            profileImages.forEach(url => {
                $('#imagePreview').append(`<img src="${url}" class="h-32 w-32 rounded-lg object-cover shadow border">`);
            });

            $('#editModal').modal('show');
        });
    });

    // Instant Image Preview
    $(document).on('change', '#profile_image_input', function(e) {
        const files = e.target.files;
        $('#imagePreview').empty();

        if (files.length > 0) {
            Array.from(files).forEach(file => {
                if (file.type.match('image.*')) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        $('#imagePreview').append(`<img src="${e.target.result}" class="h-32 w-32 rounded-lg object-cover shadow border">`);
                    };
                    reader.readAsDataURL(file);
                }
            });
        }
    });

    // Save Edit
    $('#saveEditBtn').on('click', function() {
        const id = $('#editContactId').val();
        const formData = new FormData($('#editContactForm')[0]);

        $.ajax({
            url: `{{ url('admin/contacts') }}/${id}`,
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(res) {
                toastr.success(res.success);
                $('#editModal').modal('hide');
                table.ajax.reload();
            },
            error: function(xhr) {
                toastr.error(xhr.responseJSON?.error || 'Update failed');
            }
        });
    });

    // Delete
    $('body').on('click', '.delete-contact', function() {
        if (!confirm('Are you sure you want to delete this contact?')) return;

        const id = $(this).data('id');
        $.ajax({
            url: `{{ url('admin/contacts') }}/${id}`,
            method: 'DELETE',
            data: { _token: '{{ csrf_token() }}' },
            success: function(res) {
                toastr.success(res.success);
                table.ajax.reload();
            },
            error: function() {
                toastr.error('Delete failed');
            }
        });
    });

    // Merge with Checkboxes
    $('body').on('click', '.merge-btn', function() {
        $.get('{{ route("admin.contacts.index") }}', function(response) {
            const contacts = response.data;
            let checkboxes = '';
            contacts.forEach(contact => {
                checkboxes += `
                    <div class="form-check">
                        <input class="form-check-input merge-checkbox" type="checkbox" value="${contact.id}" id="merge_${contact.id}">
                        <label class="form-check-label" for="merge_${contact.id}">
                            ${contact.name || 'No Name'} (${contact.email || 'No Email'})
                        </label>
                    </div>`;
            });
            $('#mergeCheckboxes').html(checkboxes);
            $('#mergeModal').modal('show');
        });
    });

    // Merge Submit (Multiple)
    $('#mergeForm').on('submit', function(e) {
        e.preventDefault();
        const checked = $('.merge-checkbox:checked');
        if (checked.length < 2) {
            toastr.error('Select at least 2 contacts to merge');
            return;
        }

        const primaryId = checked.first().val();
        const mergeIds = checked.slice(1).map(function() { return $(this).val(); }).get();

        $.post('{{ route("admin.contacts.merge") }}', {
            _token: '{{ csrf_token() }}',
            primary_id: primaryId,
            merge_ids: mergeIds
        })
        .done(function(res) {
            toastr.success(res.success);
            $('#mergeModal').modal('hide');
            table.ajax.reload();
        })
        .fail(function(xhr) {
            toastr.error(xhr.responseJSON?.error || 'Merge failed');
        });
    });
});
</script>
@endpush