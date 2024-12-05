@extends('layouts.app')

@section('content')
<script src="{{ url('js/liveSearch.js') }}" defer></script>

<link href="{{ url('css/book.css') }}" rel="stylesheet">
<form id="editBookForm" method="POST" action="{{ route('EditBook') }}" enctype="multipart/form-data">
    {{ csrf_field() }}
    <input type="hidden" name="book_id" value="{{$book->id}}">
<section id="mainBookInformation" class="top-section">
    <label id="coverUpload" class="book-form-top-right">
        <input type="file" id="coverImg" name="cover" accept=".jpg">
        <p>If you don't want to change the image leave blank</p>
    </label>
    <section class="book-form-top-left">
        <h3>Title:</h3>
        <input type="text" name="title" value="{{$book->title}}" required>

        <h3>Author:</h3>
        <div>
            <input type="text" id="authorSearchInput">
            <select id="authorSelect" class="formSelect" name="authors[]" multiple>
                <!-- Options will be populated dynamically by AJAX -->
                @foreach ($book->authors as $author)
                    <option value={{$author->id}} selected>{{$author->name}}</option>
                @endforeach
            </select>
        </div>
    </section>
</section>
<section id="extraBookInformation" class="bottom-section">
    <section id="BookDetails" class="bottom-left">
        <h3>Book Details</h3>

        <label for="genres">Genre(s):</label>
        <div>
            <input type="text" id="genresSearchInput">
                <select id="genresSelect" class="formSelect" name="genres[]" multiple>
                    <!-- Options will be populated dynamically by AJAX -->
                    @foreach ($book->categories as $category)
                        <option value="{{$category->id}}" selected>{{$category->name}}</option>
                    @endforeach
                </select>
        </div>

        <label for="isbn">ISBN:</label>
        <input type="text" id="isbn" name="isbn" pattern="^\d{13}?$" value="{{$book->isbn}}" required>

        <label for="Language">Language:</label>
        <select name="language" id="language" class="formDropdown" required>
            @foreach ($languageOptions as $language)
                <option value="{{ $language }}" {{$language === $book->language ? 'selected' : ''}}> {{ ucfirst($language) }}</option>
            @endforeach
        </select>

        <label for="Editor">Editor:</label>
        <select name="editor" id="editor" class="formDropdown" required>
            @foreach ($editorOptions as $editor)
                <option value="{{$editor->id }}" {{$editor->id === $book->publisher->id ? 'selected' : ''}}> {{ $editor->name }}</option>
            @endforeach
        </select>

        <label for="pubdate">Publish date:</label>
        <input type="date" id="pubdate" name="pubdate" value="{{$book->pub_date}}" required>

        <div for="Sizes" id='sizes'>
            <label>Width x Height x Thickness: (In cm)</label>
            <div class="disp-flex">
                <input type="number" id="width" name="width" step="0.01" min="0" value="{{$book->width}}" required>
                <input type="number" id="height" name="height" step="0.01" min="0" value="{{$book->height}}" required>
                <input type="number" id="thickness" name="thickness" step="0.01" min="0" value="{{$book->thickness}}" required>
            </div>
        </div>

        <label for="binding">Binding:</label>
        <select name="binding" id="binding" class="formDropdown" required>
            @foreach ($bindingOptions as $binding)
                <option value="{{ $binding }}" {{$binding === $book->binding ? 'selected' : ''}}> {{ ucfirst($binding) }}</option>
            @endforeach
        </select>

        <label>Price:</label>
        <input type="number" id="price" name="price" step="0.01" min="0.01" value="{{$book->price}}" required>

        <label>Stock</label>
        <input type="number" id="stock" name="stock" step="1" min="0" value="{{$book->stock}}" required>

    </section>
    <section class="bottom-right">
        <h3>Overview:</h3>
        <textarea name="synopsis" id="overviewForm" required value = >{{$book->synopsis}}</textarea>
    </section>

</section>

<button type="submit">Edit Book</button>
</form>
@endsection