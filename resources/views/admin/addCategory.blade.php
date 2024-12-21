@extends('layouts.app')

@section('content')
@if(session('error'))
    <div class="alert alert-error">
        {{ session('error') }}
    </div>
@endif
    <section class="centerMenu categoryMenu">
        <h3>Add Category</h3>
        <form method="POST" action="{{route('addCategory')}}">
            @csrf
            <input type="text" name="newCategory" placeholder="New Category name" required="required">
            <button type="submit">Add</button>
            <button  onclick="window.location.href='{{route('Admin.Page')}}';">Cancel</button>
        </form>
    </section>
    <section>
        <h2 class="centerMenu">Existing Categories</h2>
        <div class="category-list">
            @foreach ($existingCategories as $category)
                <label class="category">{{$category}}</label>
            @endforeach
    </section>
@endsection