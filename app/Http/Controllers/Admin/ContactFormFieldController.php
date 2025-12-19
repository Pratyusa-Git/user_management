<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ContactFormFieldStoreRequest;
use App\Http\Requests\ContactFormFieldUpdateRequest;
use App\Models\ContactFormField;
use Yajra\DataTables\Facades\DataTables;

class ContactFormFieldController extends Controller
{
    public function index()
    {
        if (request()->ajax()) {
            $fields = ContactFormField::select([
                'id', 'label', 'name', 'type', 'status', 'required', 'order', 'field_type'
            ]);

            return DataTables::of($fields)
                ->addColumn('action', function ($row) {
                    return view('admin.fields.actions', compact('row'))->render();
                })
                ->editColumn('field_type', function ($row) {
                    return $row->isStandard()
                        ? '<span class="px-3 py-1 text-xs rounded-full bg-purple-100 text-purple-800">Standard</span>'
                        : '<span class="px-3 py-1 text-xs rounded-full bg-gray-100 text-gray-800">Custom</span>';
                })
                ->rawColumns(['action', 'status', 'field_type'])
                ->make(true);
        }

        return view('admin.fields.index');
    }

    public function store(ContactFormFieldStoreRequest $request)
    {
        $validated = $request->validated();

        $standardNames = ['name', 'email', 'phone', 'gender', 'profile_image'];
        if (in_array($validated['name'], $standardNames)) {
            return response()->json(['error' => 'This field name is reserved for standard fields.'], 422);
        }

        $existingField = ContactFormField::withTrashed()
            ->where('name', $validated['name'])
            ->first();

        if ($existingField) {
            if ($existingField->isStandard()) {
                return response()->json(['error' => 'Cannot reuse standard field name.'], 422);
            }

            $existingField->restore();
            $existingField->update($validated);

            return response()->json(['success' => 'Custom field restored and updated successfully!']);
        }

        ContactFormField::create(array_merge($validated, ['field_type' => 'custom']));

        return response()->json(['success' => 'Field added successfully!']);
    }

    public function show($id)
    {
        $field = ContactFormField::findOrFail($id);
        return response()->json($field);
    }

    public function update(ContactFormFieldUpdateRequest $request, $id)
    {
        $field = ContactFormField::findOrFail($id);

        if ($field->isStandard()) {
            return response()->json([
                'error' => 'You cannot edit standard fields.'
            ], 403);
        }

        $field->update($request->validated());

        return response()->json(['success' => 'Field updated successfully!']);
    }

    public function destroy($id)
    {
        $field = ContactFormField::findOrFail($id);

        if ($field->isStandard()) {
            return response()->json([
                'error' => 'You cannot delete standard fields.'
            ], 403);
        }

        $field->delete();

        return response()->json(['success' => 'Field deleted successfully!']);
    }
}