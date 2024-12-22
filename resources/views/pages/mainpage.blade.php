@extends('layouts.app')

@section('content')

{{-- Display Success Message --}}
    @if (session('success'))
        <div class="alert alert-success">
            <p>{{ session('success') }}</p>
        </div>
    @endif
    
{{-- Display Validation Errors --}}
    @if ($errors->any())
        <div class="alert alert-error">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-error">
            {{ session('error') }}
        </div>
    @endif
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