@extends('layouts.app')

@section('content')

<section class="sidebarPage fullHeight">
    @include ('partials.sidebar')
    <section class="bookGrid">
        @each('partials.bookCard', $books, 'book')
    </section>
</section>

@endsection