<div class="modal fade" id="fieldModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form id="fieldForm" enctype="multipart/form-data">
            @csrf
            <input type="hidden" id="field_id">

            <div class="modal-content">
                <div class="modal-header bg-gray-800 text-white">
                    <h5 class="modal-title" id="modalTitle">Add New Field</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Label <span class="text-red-500">*</span></label>
                        <input type="text" name="label" class="form-control" required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Field Name (slug) <span class="text-red-500">*</span></label>
                        <input type="text" name="name" class="form-control" placeholder="e.g. profile_image" required>
                        <small class="text-gray-500">Only letters, numbers, _, -</small>
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Type <span class="text-red-500">*</span></label>
                        <select name="type" id="type_select" class="form-control" required>
                            <option value="">Select Type</option>
                            <option value="text">Text</option>
                            <option value="email">Email</option>
                            <option value="tel">Phone</option>
                            <option value="date">Date (Birthday)</option>
                            <option value="textarea">Textarea (Address)</option>
                            <option value="radio">Radio Buttons</option>
                            <option value="select">Dropdown</option>
                            <option value="file">File Upload</option>
                        </select>
                    </div>

                    <div class="md:col-span-2" id="options_group" style="display: none;">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Options (JSON Array)</label>
                        <textarea name="options" class="form-control" rows="3"
                                  placeholder='["Male", "Female", "Other"]'></textarea>
                        <small class="text-gray-500">Required for Radio or Select</small>
                    </div>

                    <!-- Fixed Checkbox Section -->
                    <div class="md:col-span-2 flex items-center space-x-8">
                        <label class="flex items-center cursor-pointer">
                            <!-- Hidden input to send 0 when unchecked -->
                            <input type="hidden" name="required" value="0">
                            <input type="checkbox" name="required" value="1" class="mr-2">
                            <span>Required Field</span>
                        </label>

                        <label class="flex items-center cursor-pointer">
                            <!-- Hidden input to send 0 when unchecked -->
                            <input type="hidden" name="status" value="0">
                            <input type="checkbox" name="status" value="1" class="mr-2" checked>
                            <span>Active</span>
                        </label>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Display Order</label>
                        <input type="number" name="order" class="form-control" value="0" min="0">
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary bg-blue-600 hover:bg-blue-700">Save Field</button>
                </div>
            </div>
        </form>
    </div>
</div>