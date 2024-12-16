@extends('layouts.app')

@section('title', 'Admin Page')
@section('content')
<link href="{{ url('css/admin.css') }}" rel="stylesheet">
    <section class="adminPageWrapper">
        <div class="disp-flex full-width adminHeader">
            <a id="manageUsersHeader" class="flex-align-center" href="{{route('searchUsers')}}"><div>Manage Users</div></a>
            <a id="manageBooksHeader" class="flex-align-center" selected><div>Manage Books</div></a>
            <a id="manageOrdersHeader" class="flex-align-center"><div>Manage Orders</div></a>
        </div>
        @include('partials.admin.adminManageBook')
    </section>
    
@endsection