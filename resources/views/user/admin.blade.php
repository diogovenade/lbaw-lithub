@extends('layouts.app')

@section('title', 'Admin Page')
@section('content')
@push('styles')
<link href="{{ url('css/admin.css') }}" rel="stylesheet">    
@endpush
@push('scripts')
    <script src="{{ asset('js/adminPage.js') }}"></script>
@endpush

    <section class="adminPageWrapper">
        <div class="disp-flex full-width adminHeader">
            <a id="manageUsersHeader" class="flex-align-center adminHeaderOptions"><div>Manage Users</div></a>
            <a id="manageBooksHeader" class="flex-align-center adminHeaderOptions"selected><div>Manage Books</div></a>
            <a id="manageOrdersHeader" class="flex-align-center adminHeaderOptions"><div>Manage Orders</div></a>
        </div>

        @if (session('success'))
            <div class="alert alert-success">
                <p>{{ session('success') }}</p>
            </div>
        @endif

        {{-- Display error Message --}}
        @if (session('error'))
            <div class="alert alert-error">
                <p>{{ session('error') }}</p>
            </div>
        @endif
    
        {{-- Display Validation Errors --}}
        @if ($errors->any())
            <div class="alert alert-error">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        @include('partials.admin.adminManageBook')
        @include('partials.admin.adminManageUser')
        @include('partials.admin.adminManageOrder')

    </section>
    
@endsection