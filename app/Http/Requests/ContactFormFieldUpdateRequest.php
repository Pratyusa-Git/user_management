<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ContactFormFieldUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $fieldId = $this->route('id');

        return [
            'label'    => 'required|string|max:255',
            'name'     => [
                'required',
                'alpha_dash',
                Rule::unique('contact_form_fields', 'name')->ignore($fieldId),
            ],
            'type'     => 'required|in:text,email,tel,radio,file,textarea,date,select',
            'options'  => 'nullable|json',
            'required' => 'boolean',
            'status'   => 'boolean',
            'order'    => 'integer|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            'label.required'    => 'Please enter a label for the field.',
            'label.max'         => 'Label cannot exceed 255 characters.',
            'name.required'     => 'Field name (technical) is required.',
            'name.alpha_dash'   => 'Field name can only contain letters, numbers, dashes and underscores.',
            'name.unique'       => 'This field name is already in use.',
            'type.required'     => 'Please select a field type.',
            'type.in'           => 'The selected field type is invalid.',
            'options.json'      => 'Options must be valid JSON format (e.g., ["Male","Female"]).',
            'order.integer'     => 'Order must be a number.',
        ];
    }
}