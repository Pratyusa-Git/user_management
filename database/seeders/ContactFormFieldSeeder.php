<?php

namespace Database\Seeders;

use App\Models\ContactFormField;
use Illuminate\Database\Seeder;

class ContactFormFieldSeeder extends Seeder
{
    private $standardFields = [
        'name' => ['label' => 'Name', 'type' => 'text', 'required' => true, 'order' => 1],
        'email' => ['label' => 'Email', 'type' => 'email', 'required' => true, 'order' => 2],
        'phone' => ['label' => 'Phone', 'type' => 'tel', 'required' => true, 'order' => 3],
        'gender' => [
            'label' => 'Gender',
            'type' => 'radio',
            'options' => ['Male', 'Female', 'Other'],
            'required' => true,
            'order' => 5
        ],
        'profile_image' => ['label' => 'Profile Image', 'type' => 'file', 'required' => false, 'order' => 6],
    ];

    public function run(): void
    {
        foreach ($this->standardFields as $name => $data) {
            ContactFormField::updateOrCreate(
                ['name' => $name],
                array_merge($data, [
                    'field_type' => 'standard',
                    'status' => true,
                ])
            );
        }
    }
}