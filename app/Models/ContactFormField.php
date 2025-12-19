<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ContactFormField extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'label', 'name', 'type', 'options', 'required', 'status', 'order', 'field_type'
    ];

    protected $casts = [
        'options' => 'array',
        'required' => 'boolean',
        'status' => 'boolean',
        'field_type' => 'string',
    ];

    public function scopeCustom($query)
    {
        return $query->where('field_type', 'custom');
    }

    public function scopeStandard($query)
    {
        return $query->where('field_type', 'standard');
    }

    public function isStandard(): bool
    {
        return $this->field_type === 'standard';
    }
}