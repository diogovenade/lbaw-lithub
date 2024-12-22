@extends('layouts.app')

@push('scripts')
    <script src="{{ asset('js/sidebar.js') }}"></script>
@endpush

@section('content')
<section class="sidebarPage withHeader">
    @include('partials.sidebar')
    <section class="searchGridWrapper full-width">
        @if (($type === 'Authors' && $authors->isEmpty()))
            @include('partials.searchNotFound', ['message' => 'No Author found for "' . $query . '"'])
        @elseif (($type === 'Books' && $books->isEmpty()))
            @include('partials.searchNotFound', ['message' => 'No Book found for "' . $query . '"'])
        @else
            <div class="row mb-3">
                <div class="col-md-6">
                    <h2 class="searchQuery mb-0">Results for: {{$query}}</h2>
                </div>
                <div class="col-md-6 d-flex justify-content-md-end">
                </div>
            </div>
            <div class="col-md-6 d-flex justify-content-md-end">
            </div>
        </div>

        @if ($type === 'Authors')
            <section class="authorGrid">
                @each('partials.authorCard', $authors, 'author')
                {{$authors->appends(request()->query())->links('pagination::bootstrap-4')}}
            </section>
        @elseif ($type === 'Books')
            <section class="bookGrid">
                @each('partials.bookCard', $books, 'book')
                {{$books->appends(request()->query())->links('pagination::bootstrap-4')}}
            </section>
        @endif
        @endif
    </section>
</section>
@endsection
