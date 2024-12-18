
@extends('layouts.app')

@push('scripts')
<script src="{{ asset('js/admin.js')}}"></script>
@endpush

@section('content')
<section class="sidebarPage fullHeight withHeader">
    @include('partials.sidebar')
    <div class="searchUser border-box">
        <h3>Search User:</h3>
        <form action="{{ route('searchUsers') }}" method="GET" class="search-form">
            <input name="query" type="text" placeholder="Enter username or email" required>
            <button type="submit">Search</button>
        </form>
        @if(isset($users) && !$users->isEmpty())
            <section class="userGrid">
                @each('partials.userCard', $users, 'user')
            </section>
        @elseif ($query !== "" )
            @include('partials.searchNotFound', ['message'=>'No Users found for "'. $query . '"'])
        @endif
    </div>
</section>
@endsection