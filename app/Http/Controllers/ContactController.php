<?php

namespace App\Http\Controllers;

use App\Models\ContactFormField;
use App\Models\ContactDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class ContactController extends Controller
{
    public function show()
    {
        $fields = ContactFormField::where('status', true)
            ->orderBy('order')
            ->get();

        return view('contact.form', compact('fields'));
    }

    public function store(Request $request)
    {
        // Get all active fields keyed by name
        $activeFields = ContactFormField::where('status', true)
            ->get()
            ->keyBy('name');

        // Build validation rules
        $rules = [];
        $customMessages = [];

        foreach ($activeFields as $field) {
            $fieldName = $field->name;

            // Required or nullable
            $rules[$fieldName] = $field->required ? 'required' : 'nullable';

            // File validation
            if ($field->type === 'file') {
                $rules[$fieldName] = 'nullable|file|mimes:jpg,jpeg,png,gif,pdf,doc,docx|max:10240'; // 10MB
            }

            // Email format
            if ($field->type === 'email' || $fieldName === 'email') {
                if ($rules[$fieldName] !== 'required') {
                    $rules[$fieldName] = 'nullable';
                }
                $rules[$fieldName] .= '|email';
                $customMessages["$fieldName.email"] = 'Please enter a valid email address.';
            }
        }

        // Unique email validation
        if (isset($rules['email'])) {
            $rules['email'] .= '|unique_email';
            $customMessages['email.unique_email'] = 'This email has already been used for a previous submission.';
        }

        $validator = Validator::make($request->all(), $rules, $customMessages);

        // Custom unique_email rule
        $validator->addExtension('unique_email', function ($attribute, $value, $parameters, $validator) {
            $emailField = ContactFormField::where('name', 'email')->first();
            if (!$emailField) return true;

            return !ContactDetail::where('field_id', $emailField->id)
                ->where('value', $value)
                ->exists();
        });

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // === Determine identifier (Email > Phone > Name) ===
        $identifierValue = null;
        $identifierFieldName = null;
        $contactGroupId = 0;

        if ($request->filled('email') && filter_var($request->email, FILTER_VALIDATE_EMAIL)) {
            $identifierValue = trim($request->email);
            $identifierFieldName = 'email';
        } elseif ($request->filled('phone')) {
            $identifierValue = trim($request->phone);
            $identifierFieldName = 'phone';
        } elseif ($request->filled('name')) {
            $identifierValue = trim($request->name);
            $identifierFieldName = 'name';
        }
        // Track saved field_ids to prevent duplicates (e.g., duplicate email row)
        $savedFieldIds = [];

        // Create identifier row (contact_id = 0)
        if ($identifierFieldName && $identifierValue) {
            $identifierField = $activeFields->get($identifierFieldName);
            if ($identifierField) {
                $identifierDetail = ContactDetail::create([
                    'field_id' => $identifierField->id,
                    'value' => $identifierValue,
                    'contact_id' => 0,
                    'merged_contact_ids' => [],
                ]);
                $contactGroupId = $identifierDetail->id;
                $savedFieldIds[] = $identifierField->id;
            }
        }

        // Save all submitted fields (one row per field)
        foreach ($request->all() as $key => $value) {
            if ($key === '_token' || $value === null || $value === '' || !is_string($value) && !($request->hasFile($key))) {
                continue;
            }

            $field = $activeFields->get($key);
            if (!$field) {
                continue;
            }

            // Prevent duplicate field in same contact
            if (in_array($field->id, $savedFieldIds)) {
                continue;
            }

            $savedValue = is_string($value) ? trim($value) : $value;

            // Handle file upload
            if ($request->hasFile($key)) {
                $file = $request->file($key);
                $filename = time() . '_' . $file->getClientOriginalName();
                $path = $file->storeAs('contact_uploads', $filename, 'public');
                $savedValue = $path;
            }

            ContactDetail::create([
                'field_id' => $field->id,
                'value' => $savedValue,
                'contact_id' => $contactGroupId,
                'merged_contact_ids' => [],
            ]);

            $savedFieldIds[] = $field->id;
        }

        return redirect()->back()->with('success', 'Thank you! Your message has been submitted successfully.');
    }
}