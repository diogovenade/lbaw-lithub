@extends('layouts.app')

@section('content')
<script src="{{ url('js/liveSearch.js') }}" defer></script>

@push('styles')
<link href="{{ url('css/book.css') }}" rel="stylesheet">    
@endpush
<section class="addBookFormWrapper">

    @if (isset($book))
        <h2 class="bookFormH2">Edit Book</h2>
        <form id="bookForm" method="POST" action="{{ route('EditBook') }}" enctype="multipart/form-data">
    @else
        <h2 class="bookFormH2">Add Book</h2>
        <form id="bookForm" method="POST" action="{{ route('AddBook') }}" enctype="multipart/form-data">
    @endif
    {{ csrf_field() }}
    <section id="mainBookInformation" class="top-section">
        @yield('top-left')
        @yield('top-right')
    </section>
    <section id="extraBookInformation" class="bottom-section">
        @yield('bottom-left')
        @yield('bottom-right')
    </section>
        </form>
</section>
@endsection