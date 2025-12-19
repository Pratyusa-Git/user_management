<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactDetail;
use App\Models\ContactFormField;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Yajra\DataTables\Facades\DataTables;

class ContactManagementController extends Controller
{
    public function index()
    {
        if (request()->ajax()) {
            $contacts = ContactDetail::with('field')
                ->where('contact_id', 0)
                ->select('id', 'field_id', 'value', 'created_at')
                ->latest()
                ->get()
                ->map(function ($row) {
                    $rootId = $row->id;

                    return [
                        'id' => $rootId,
                        'name' => ContactDetail::getUniqueFieldValue($rootId, 'name'),
                        'email' => ContactDetail::getUniqueFieldValue($rootId, 'email'),
                        'phone' => ContactDetail::getUniqueFieldValue($rootId, 'phone'),
                        'gender' => ContactDetail::getUniqueFieldValue($rootId, 'gender'),
                        'birth_day' => ContactDetail::getUniqueFieldValue($rootId, 'birth_day'),
                        'profile_image' => ContactDetail::getUniqueFieldValue($rootId, 'profile_image'),
                        'created_at' => $row->created_at->format('d M Y, h:i A'),
                    ];
                });

            return DataTables::of($contacts)
                ->addColumn('profile_image', function ($row) {
                    if ($row['profile_image']) {
                        $paths = array_filter(explode(',', $row['profile_image']));
                        if (!empty($paths)) {
                            $first = trim($paths[0]);
                            $url = asset('storage/' . $first);
                            return '<img src="' . $url . '" class="h-12 w-12 rounded-full object-cover shadow" alt="Profile">';
                        }
                    }
                    return '<span class="text-gray-500 text-sm">No Image</span>';
                })
                ->addColumn('action', function ($row) {
                    $rootContact = ContactDetail::find($row['id']);

                    $isMerged = !empty($rootContact->merged_contact_ids);

                    if ($isMerged) {
                        return '<button class="btn btn-sm btn-info view-details" data-id="' . $row['id'] . '">View</button><p><span class="text-gray-500 italic text-sm">Already merged – Edit/Delete/Merge actions disabled</span>';
                    }

                    return '
                        <button class="btn btn-sm btn-info view-details" data-id="' . $row['id'] . '">View</button>
                        <button class="btn btn-sm btn-primary edit-contact" data-id="' . $row['id'] . '">Edit</button>
                        <button class="btn btn-sm btn-danger delete-contact" data-id="' . $row['id'] . '">Delete</button>
                        <button class="btn btn-sm btn-warning merge-btn" data-id="' . $row['id'] . '">Merge</button>
                    ';
                })
                ->rawColumns(['profile_image', 'action'])
                ->make(true);
        }

        return view('admin.contacts.index');
    }

    public function show($rootId)
    {
        $details = ContactDetail::getMergedContactDetails($rootId);
        return response()->json(['details' => $details]);
    }

    public function edit($id)
    {
        $rootContact = ContactDetail::findOrFail($id);

        if ($rootContact->contact_id !== 0 || !empty($rootContact->merged_contact_ids)) {
            return response()->json(['error' => 'Merged or non-root contacts cannot be edited.'], 400);
        }

        $details = ContactDetail::getMergedContactDetails($id);

        return response()->json([
            'contact_id' => $id,
            'details' => $details
        ]);
    }

    public function update(Request $request, $id)
    {
        $rootContact = ContactDetail::findOrFail($id);

        if ($rootContact->contact_id !== 0 || !empty($rootContact->merged_contact_ids)) {
            return response()->json(['error' => 'This contact cannot be edited.'], 400);
        }

        $request->validate([
            'details.*.value' => 'required|string|max:255',
            'profile_image' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:5120',
        ]);

        // Update text fields
        foreach ($request->input('details', []) as $fieldId => $data) {
            $value = $data['value'] ?? null;

            $detail = ContactDetail::where('field_id', $fieldId)
                ->where(function ($q) use ($id) {
                    $q->where('contact_id', $id)->orWhere('id', $id);
                })
                ->first();

            if ($detail) {
                $detail->value = $value;
                $detail->save();
            }
        }

        // Update profile image
        if ($request->hasFile('profile_image')) {
            $file = $request->file('profile_image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('contact_uploads', $filename, 'public');

            $profileField = ContactFormField::where('name', 'profile_image')->first();
            if ($profileField) {
                $profileDetail = ContactDetail::where('field_id', $profileField->id)
                    ->where(function ($q) use ($id) {
                        $q->where('contact_id', $id)->orWhere('id', $id);
                    })
                    ->firstOrCreate([
                        'field_id' => $profileField->id,
                        'contact_id' => $id,
                    ]);

                $profileDetail->value = $path;
                $profileDetail->save();
            }
        }

        return response()->json(['success' => 'Contact updated successfully!']);
    }

    public function destroy($id)
    {
        $rootContact = ContactDetail::findOrFail($id);

        if ($rootContact->contact_id !== 0 || !empty($rootContact->merged_contact_ids)) {
            return response()->json(['error' => 'This contact cannot be deleted.'], 400);
        }

        ContactDetail::where('contact_id', $id)
            ->orWhere('id', $id)
            ->delete();

        return response()->json(['success' => 'Contact deleted successfully!']);
    }

    public function merge(Request $request)
    {
        $request->validate([
            'primary_id' => 'required|exists:contact_details,id',
            'merge_ids' => 'required|array|min:1',
            'merge_ids.*' => 'exists:contact_details,id|different:primary_id',
        ]);

        $primary = ContactDetail::findOrFail($request->primary_id);
        $mergeIds = $request->merge_ids;

        if ($primary->contact_id !== 0) {
            return response()->json(['error' => 'Primary contact must be a root contact.'], 400);
        }

        foreach ($mergeIds as $mergeId) {
            $toMerge = ContactDetail::findOrFail($mergeId);
            if ($toMerge->contact_id !== 0) {
                continue;
            }

            $mergedIds = $primary->merged_contact_ids;
            if (!in_array($toMerge->id, $mergedIds)) {
                $mergedIds[] = $toMerge->id;
            }
            $primary->merged_contact_ids = $mergedIds;
            $primary->save();

            ContactDetail::where('contact_id', $toMerge->id)
                ->orWhere('id', $toMerge->id)
                ->update(['contact_id' => $primary->id]);
        }

        return response()->json(['success' => 'Selected contacts merged successfully!']);
    }
}