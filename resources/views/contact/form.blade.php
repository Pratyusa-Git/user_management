@extends('layouts.app')

@section('title', 'Contact Us')

@section('content')
<div class="container py-12 max-w-4xl mx-auto">
    <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
        <div class="px-10 py-12">
            <h1 class="text-4xl font-bold text-center text-gray-800 mb-10">Contact Us</h1>

            @if(session('success'))
                <div class="mb-8 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg text-center">
                    {{ session('success') }}
                </div>
            @endif

            <form method="POST" action="{{ url('/submit-contact') }}" enctype="multipart/form-data" class="space-y-8">
                @csrf

                @foreach($fields->sortBy('order') as $field)
                    <div class="space-y-2">
                        <label class="block text-lg font-medium text-gray-700">
                            {{ $field->label }}
                            @if($field->required)
                                <span class="text-red-500 ml-1">*</span>
                            @endif
                        </label>

                        @switch($field->type)
                            @case('text')
                            @case('email')
                            @case('tel')
                                <input type="{{ $field->type }}"
                                       name="{{ $field->name }}"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error($field->name) border-red-500 @enderror"
                                       value="{{ old($field->name) }}"
                                       {{ $field->required ? 'required' : '' }}>
                                @break

                            @case('date')
                                <input type="text"
                                       name="{{ $field->name }}"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent flatpickr @error($field->name) border-red-500 @enderror"
                                       placeholder="dd-mm-yyyy"
                                       value="{{ old($field->name) }}"
                                       {{ $field->required ? 'required' : '' }}>
                                @break

                            @case('textarea')
                                <textarea name="{{ $field->name }}"
                                          rows="5"
                                          class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error($field->name) border-red-500 @enderror"
                                          {{ $field->required ? 'required' : '' }}>{{ old($field->name) }}</textarea>
                                @break

                            @case('radio')
                                <div class="space-y-3">
                                    @foreach($field->options as $option)
                                        <label class="flex items-center cursor-pointer">
                                            <input type="radio"
                                                   name="{{ $field->name }}"
                                                   value="{{ $option }}"
                                                   class="mr-3 text-blue-600 focus:ring-blue-500"
                                                   {{ old($field->name) == $option ? 'checked' : '' }}
                                                   {{ $field->required ? 'required' : '' }}>
                                            <span class="text-gray-700">{{ $option }}</span>
                                        </label>
                                    @endforeach
                                </div>
                                @break

                            @case('select')
                                <select name="{{ $field->name }}"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error($field->name) border-red-500 @enderror"
                                        {{ $field->required ? 'required' : '' }}>
                                    <option value="">Choose an option...</option>
                                    @foreach($field->options as $option)
                                        <option value="{{ $option }}" {{ old($field->name) == $option ? 'selected' : '' }}>
                                            {{ $option }}
                                        </option>
                                    @endforeach
                                </select>
                                @break

                            @case('file')
                                <input type="file"
                                       name="{{ $field->name }}"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 @error($field->name) border-red-500 @enderror"
                                       accept="{{ $field->name === 'profile_image' ? 'image/*' : '*/*' }}"
                                       {{ $field->required ? 'required' : '' }}>
                                @break
                        @endswitch

                        <!-- Validation Error Message -->
                        @error($field->name)
                            <small class="text-red-600 block mt-1">{{ $message }}</small>
                        @enderror
                    </div>
                @endforeach

                <div class="text-center pt-6">
                    <button type="submit"
                            class="px-10 py-4 bg-blue-600 hover:bg-blue-700 text-white font-semibold text-lg rounded-lg shadow-lg transition duration-300">
                        Submit Form
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

<!-- Add Flatpickr for Date Fields -->
@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/themes/material_blue.css">
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        flatpickr(".flatpickr", {
            dateFormat: "d-m-Y",
            allowInput: true,
            theme: "material_blue"
        });
    });
</script>
@endpush