@extends('layouts.app')

@section('content')
<section class="sidebarPage fullHeight withHeader">
    @include('partials.sidebar')
    <section class="searchGridWrapper full-width">
        @if (($type === 'Authors' && $authors->isEmpty()) || ($type === 'Books' && $books->isEmpty()) )
            @include('partials.searchNotFound', ['message' => 'No Results found for "' . $query . '"'])
        @else
            <h2 class="searchQuery">Results for: {{$query}}</h2>
            @if ($type === 'Authors')
                <section class="authorGrid">
                    @each('partials.authorCard', $authors, 'author')
                    {{$authors->links('pagination::bootstrap-4')}}
                </section>
            @elseif ($type === 'Books')
                <section class="bookGrid">
                    @each('partials.bookCard', $books, 'book')
                    {{$books->appends(['genres' => $selectedGenres ?? []])->links('pagination::bootstrap-4')}}
                </section>
            @endif
        @endif
    </section>
</section>
@endsection
