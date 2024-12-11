@extends('layouts.app')

@section('content')

<section class="mainPage withHeader">
    <div class="wrapperBookGrid">
        
        <section class="bookGrid">
            @each('partials.bookCard', $books, 'book')
        </section>

        
        {{$books->appends([
            'orderBy' => request('orderBy'),
            'genres' => request('genres'),
            'languages' => request('languages'),
            'min_price' => request('min_price'),
            'max_price' => request('max_price')
        ])->links('pagination::bootstrap-4')}}

        
        @include ('partials.footer')
    </div>
</section>

@endsection