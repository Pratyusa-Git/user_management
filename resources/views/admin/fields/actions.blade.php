<div class="flex space-x-2">
    @if(!$row->isStandard())
        <button type="button"
                class="btn btn-sm btn-warning text-white edit-btn"
                data-id="{{ $row->id }}">
            Edit
        </button>
        <button type="button"
                class="btn btn-sm btn-danger delete-btn"
                data-id="{{ $row->id }}">
            Delete
        </button>
    @else
        <span class="text-gray-500 text-xs italic">Protected</span>
    @endif
</div>