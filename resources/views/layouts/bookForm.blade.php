@extends('layouts.app')

@push('scripts')
    <script src="{{ url('js/liveSearch.js') }}" defer></script>
@endpush

@push('styles')
<link href="{{ url('css/book.css') }}" rel="stylesheet">    
@endpush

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

@if (session('error'))
<div class="alert alert-error">
{{ session('error') }}
</div>
@endif
<section>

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