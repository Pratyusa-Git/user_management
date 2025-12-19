@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Manage Contact Form Fields</h1>
    <button class="btn btn-primary mb-3" data-toggle="modal" data-target="#addModal">Add Field</button>

    <table class="table table-bordered" id="fields-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Label</th>
                <th>Name</th>
                <th>Type</th>
                <th>Required</th>
                <th>Status</th>
                <th>Order</th>
                <th>Action</th>
            </tr>
        </thead>
    </table>
</div>

<!-- Modals for Add/Edit -->

<script>
$(function() {
    $('#fields-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: '{{ route('fields.index') }}',
        columns: [
            { data: 'id' },
            { data: 'label' },
            { data: 'name' },
            { data: 'type' },
            { data: 'required', render: function(data) { return data ? 'Yes' : 'No'; } },
            { data: 'status' },
            { data: 'order' },
            { data: 'action', orderable: false, searchable: false }
        ]
    });
});

// Ajax for store/update/delete with toastr
toastr.options = { "positionClass": "toast-top-right" };

$.ajax({
    // ...
    success: function(res) { toastr.success(res.success); $('#fields-table').DataTable().draw(); }
    error: function(err) { toastr.error('Error!'); }
});
</script>
@endsection