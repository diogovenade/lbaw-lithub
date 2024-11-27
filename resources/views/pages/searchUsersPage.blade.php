
@extends('layouts.app')

@section('content')
<section class="sidebarPage fullHeight withHeader">
    @include('partials.sidebar')
    <div class="searchUser">
        <h3>Search User:</h3>
        <form action="{{ route('searchUsers') }}" method="GET" class="search-form">
            <input name="query" type="text" placeholder="Enter username or email" required>
            <button type="submit">Search</button>
        </form>
        <section class="userGrid">
            @each('partials.userCard', $users, 'user')
        </section>
    </div>
</section>
@endsection