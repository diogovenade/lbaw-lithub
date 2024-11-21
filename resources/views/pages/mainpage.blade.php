@extends('layouts.app')

@section('content')

<section class="sidebarPage fullHeight">
    @include ('partials.sidebar')
    <div class="wrapperBookGrid">
        <section class="bookGrid">
            @each('partials.bookCard', $books, 'book')
        </section>
    </div>
</section>

@endsection