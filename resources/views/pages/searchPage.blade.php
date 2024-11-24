@extends('layouts.app')

@section('content')
<section class="sidebarPage fullHeight withHeader">
    @include ('partials.sidebar')
    @if ($type === 'Authors')
        <section class="authorGrid">
            @each('partials.authorCard', $authors, 'author')
            
        </section>
    @elseif($type === 'Books')
        <section class="bookGrid">
            @each('partials.bookCard', $books, 'book')
        </section>
    @endif

</section>
@endsection