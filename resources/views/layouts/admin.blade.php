@extends('layouts.app')

@section('content')
    @include('admin.partials.header')
    @include('admin.partials.sidebar')

    <div class="main-content flex-1 p-6 lg:ml-64">
        <div class="container-fluid">
            <h1 class="text-3xl font-bold text-gray-800 mb-6">@yield('page-title')</h1>

            @yield('admin-content')
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .sidebar { transition: all 0.3s; }
        .main-content { transition: margin-left 0.3s; }
        @media (min-width: 1024px) {
            .sidebar-closed .sidebar { transform: translateX(-100%); }
            .sidebar-closed .main-content { margin-left: 0; }
        }
    </style>
@endpush