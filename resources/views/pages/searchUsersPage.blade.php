@extends('layouts.app')

@section('content')
<section class="sidebarPage fullHeight withHeader">
    @include ('partials.sidebar')
        <div>
            <h3>Search User:</h3>
            <form action="{{ route('searchUsers') }}" method="GET">
                <input name="query" type="text" required>
            </form>
            <section class="userGrid">
                @each('partials.userCard', $users, 'user')
            </section>
        </div>

</section>
@endsection