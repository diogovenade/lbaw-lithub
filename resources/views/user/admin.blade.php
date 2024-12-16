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
        @include('partials.admin.adminManageBook')
        @include('partials.admin.adminManageUser')
        @include('partials.admin.adminManageOrder')

    </section>
    
@endsection