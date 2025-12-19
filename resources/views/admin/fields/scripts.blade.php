@push('scripts')
<script>
$(document).ready(function() {

    const table = $('#fields-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: '{{ route("admin.fields.index") }}',
        columns: [
            { data: 'id' },                       
            { data: 'label' },                   
            { data: 'name' },                        
            { 
                data: 'type', 
                render: data => `<span class="px-3 py-1 text-xs rounded-full bg-blue-100 text-blue-800">${data}</span>`
            },                                       
            { 
                data: 'required', 
                render: data => data ? '<span class="text-green-700 font-bold">Yes</span>' : '<span class="text-gray-500">No</span>'
            },                                      
            { 
                data: 'status', 
                render: data => data
                    ? '<span class="px-3 py-1 text-xs rounded-full bg-green-100 text-green-800">Active</span>'
                    : '<span class="px-3 py-1 text-xs rounded-full bg-red-100 text-red-800">Inactive</span>'
            },   
            { 
                data: 'field_type', 
                render: data => `<span class="px-3 py-1 text-xs rounded-full text-blue-800">${data}</span>`
            },                                 
            { data: 'order' },                       
            { 
                data: 'action', 
                orderable: false, 
                searchable: false 
            }                                        
        ]
    });

    // Toggle options field
    $('#type_select').on('change', function() {
        $('#options_group').toggle($(this).val() === 'radio' || $(this).val() === 'select');
    });

    // Form Validation
    $('#fieldForm').validate({
        rules: {
            label: "required",
            name: { required: true, pattern: /^[a-zA-Z0-9_-]+$/ },
            type: "required",
            options: { required: () => $('#type_select').val() === 'radio' || $('#type_select').val() === 'select' }
        },
        messages: {
            name: { pattern: "Only letters, numbers, underscore and dash allowed." }
        },
        errorElement: 'small',
        errorClass: 'text-danger block mt-1'
    });

    // Submit Form (Create/Update)
    $('#fieldForm').on('submit', function(e) {
        e.preventDefault();
        if (!$(this).valid()) return;

        const id = $('#field_id').val();
        const url = id ? '{{ route("admin.fields.update", ":id") }}'.replace(':id', id) : '{{ route("admin.fields.store") }}';
        const method = 'POST';

        $.ajax({
            url, method,
            data: new FormData(this),
            processData: false,
            contentType: false,
            success: function(res) {
                $('#fieldModal').modal('hide');
                $('#fieldForm')[0].reset();
                $('#field_id').val('');
                $('#modalTitle').text('Add New Field');
                $('#options_group').hide();
                toastr.success(res.success || 'Field saved successfully!');
                table.ajax.reload();
            },
            error: function(xhr) {
                if (xhr.responseJSON?.errors) {
                    Object.values(xhr.responseJSON.errors).flat().forEach(msg => toastr.error(msg));
                } else {
                    toastr.error('An error occurred.');
                }
            }
        });
    });

    // Edit
    $('body').on('click', '.edit-btn', function() {
        const id = $(this).data('id');
        $.get(`{{ url('admin/fields') }}/${id}`, function(data) {
            $('#modalTitle').text('Edit Field');
            $('#field_id').val(data.id);
            $('[name="label"]').val(data.label);
            $('[name="name"]').val(data.name);
            $('[name="type"]').val(data.type).trigger('change');
            $('[name="options"]').val(data.options ? JSON.stringify(data.options) : '');
            $('[name="required"]').prop('checked', data.required);
            $('[name="status"]').prop('checked', data.status);
            $('[name="order"]').val(data.order);

            if (data.field_type === 'standard') {
                $('#fieldForm :input').prop('disabled', true);
                $('#fieldForm button[type="submit"]').hide();
                $('#modalTitle').text('View Standard Field (Read-only)');
                toastr.info('Standard fields cannot be edited.');
            } else {
                $('#fieldForm :input').prop('disabled', false);
                $('#fieldForm button[type="submit"]').show();
            }
            $('#fieldModal').modal('show');
        });
    });

    $('#fieldModal').on('hidden.bs.modal', function () {
        $('#fieldForm')[0].reset();
        $('#fieldForm :input').prop('disabled', false);
        $('#fieldForm button[type="submit"]').show();
        $('#field_id').val('');
        $('#modalTitle').text('Add New Field');
        $('#options_group').hide();
    });

    // Delete
    $('body').on('click', '.delete-btn', function() {
        if (!confirm('Are you sure you want to delete this field?')) return;
        const id = $(this).data('id');
        $.ajax({
            url: '{{ route("admin.fields.destroy", ":id") }}'.replace(':id', id),
            method: 'DELETE',
            data: { _token: '{{ csrf_token() }}' },
            success: () => {
                toastr.success('Field deleted successfully!');
                table.ajax.reload();
            },
            error: () => toastr.error('Failed to delete.')
        });
    });

});
</script>
@endpush