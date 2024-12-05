@extends('layouts.app')

@section('title', 'Admin Page')

@section('content')
    <div class="centerMenu">
        <div><h2>Hello {{Auth::user()->name}}</h2></div>
        <a href="{{route('searchUsers')}}"><div class="bigbutton">Search Users</div></a>
        <a href="{{url(route('AddBookForm'))}}"><div class="bigbutton">Add Book</div></a>
        <a><div class="bigbutton">Add Author</div></a>
    </div>
    
@endsection