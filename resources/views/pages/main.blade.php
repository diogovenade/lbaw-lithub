@extends('layouts.app')
@section('title', 'LitHub')

@section('content')

<section id="mainpage">
    <h1>Books List</h1>
    <ul>
        @foreach($books as $book)
            <li>
                <a href="{{ url('/books', $book->id) }}">{{ $book->id }}</a> - {{ $book->title }}
            </li>
        @endforeach
    </ul>
</section>

@endsection