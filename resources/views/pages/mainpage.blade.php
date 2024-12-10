@extends('layouts.app')

@section('content')

<section class="sidebarPage withHeader">
    <!-- @include ('partials.sidebar') -->
    <div class="wrapperBookGrid">
        <section class="bookGrid">
            @each('partials.bookCard', $books, 'book')
        </section>
        {{$books->appends(['orderBy' => request('orderBy')])->links('pagination::bootstrap-4')}}
        @include ('partials.footer')
    </div>
</section>
@endsection