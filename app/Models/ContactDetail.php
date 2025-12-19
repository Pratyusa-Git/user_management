<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactDetail extends Model
{
    protected $table = 'contact_details';

    protected $fillable = [
        'field_id', 'value', 'contact_id', 'merged_contact_ids'
    ];

    protected $casts = [
        'merged_contact_ids' => 'array',
    ];

    public function field()
    {
        return $this->belongsTo(ContactFormField::class, 'field_id');
    }

    // Get unique value for a field (used in table)
    public static function getUniqueFieldValue($rootId, $fieldName)
    {
        $field = ContactFormField::where('name', $fieldName)->first();
        if (!$field) return null;

        $details = ContactDetail::where('field_id', $field->id)
            ->where(function ($q) use ($rootId) {
                $q->where('contact_id', $rootId)->orWhere('id', $rootId);
            })
            ->get();

        $values = $details->pluck('value')->filter()->unique()->values();

        if ($fieldName === 'profile_image') {
            return $values->implode(',');
        }

        return $values->implode(', ');
    }

    // Get full merged details for modal (unique values + multiple images)
    public static function getMergedContactDetails($rootId)
    {
        $primary = ContactDetail::findOrFail($rootId);

        $mergedIds = $primary->merged_contact_ids ?? [];
        $allContactIds = array_merge([$rootId], $mergedIds);

        $details = ContactDetail::with('field')
            ->whereIn('contact_id', $allContactIds)
            ->orWhereIn('id', $allContactIds)
            ->get()
            ->groupBy('field_id');

        $formatted = [];

        foreach ($details as $fieldId => $items) {
            $field = $items->first()->field;

            $uniqueValues = $items->pluck('value')
                ->filter()
                ->unique()
                ->values();

            if ($uniqueValues->isEmpty()) {
                continue;
            }

            if ($field->name === 'profile_image') {
                $imageUrls = $uniqueValues->map(function ($path) {
                    return asset('storage/' . $path);
                })->toArray();

                $formatted[] = [
                    'label' => $field->label,
                    'type' => $field->type,
                    'value' => null,
                    'images' => $imageUrls,
                    'field_id' => $fieldId,
                ];
            } else {
                $formatted[] = [
                    'label' => $field->label,
                    'value' => $uniqueValues->implode(', '),
                    'images' => [],
                    'field_id' => $fieldId,
                ];
            }
        }

        return $formatted;
    }
}