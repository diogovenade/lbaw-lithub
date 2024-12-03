@extends('layouts.app')

@section('content')
<script src="{{ url('js/liveSearch.js') }}" defer></script>

<link href="{{ url('css/book.css') }}" rel="stylesheet">
<section class="addBookFormWrapper">

<h2 class="bookFormH2">Add Book</h2>
<form id="addBookForm" method="POST" action="{{ route('AddBook') }}" enctype="multipart/form-data">
    {{ csrf_field() }}
<section id="mainBookInformation" class="top-section">
    <section class="top-right border-box">
        <h3>Title:</h3>
        <input type="text" name="title" class="border-box" required>

        <h3>Author:</h3>
            <input type="text" id="authorSearchInput">
            <select id="authorSelect" class="formSelect dynamicSelect" name="authors[]" multiple>
                <!-- Options will be populated dynamically by AJAX -->
            </select>
    </section>
    <label id="coverUpload" class="top-left">
        <input type="file" id="coverImg" name="cover" accept=".jpg" required>
    </label>
</section>
<section id="extraBookInformation" class="bottom-section">
    <section id="BookDetails" class="bottom-left">
        
        <label for="isbn">ISBN:</label>
        <input type="text" id="isbn" name="isbn" pattern="^\d{13}?$" required>

        
        <label for="pubdate">Publish date:</label>
        <input type="date" id="pubdate" name="pubdate" required>

        <div for="Sizes" id='sizes'>
            <label>Width x Height x Thickness: (In cm)</label>
            <div class="disp-flex-gap-2 ">
                <input type="number" id="width" name="width" step="0.01" min="0" required>
                <input type="number" id="height" name="height" step="0.01" min="0" required>
                <input type="number" id="thickness" name="thickness" step="0.01" min="0" required>
            </div>
        </div>

        <label>Price:</label>
        <input type="number" id="price" name="price" step="0.01" min="0.01" required>

        <label>Stock</label>
        <input type="number" id="stock" name="stock" step="1" min="1" required>

        <button type="submit">Add Book</button>
        <button onclick="window.history.back();">Cancel</button>


    </section>
    <section class="bottom-right">
        <label for="genres">Genre(s):</label>
        <div class="border-box">
            <input type="text" id="genresSearchInput">
                <select id="genresSelect" class="formSelect dynamicSelect" name="genres[]" multiple>
                    <!-- Options will be populated dynamically by AJAX -->
                </select>
        </div>

        <section class="disp-flex-gap-2 width-80 disp-flex-between">
        
            <article>
                <label for="Editor">Editor:</label>
                <select name="editor" id="editor" class="formSelect" required>
                    @foreach ($editorOptions as $editor)
                        <option value="{{ $editor->id }}">{{ $editor->name }}</option>
                    @endforeach
                </select>
            </article>

            <article>
                <label for="Language">Language:</label>
                <select name="language" id="language" class="formSelect" required>
                    @foreach ($languageOptions as $language)
                        <option value="{{ $language }}">{{ ucfirst($language) }}</option>
                    @endforeach
                </select>
            </article>

            <article>
                <label for="binding">Binding:</label>
                <select name="binding" id="binding" class="formSelect" required>
                    @foreach ($bindingOptions as $binding)
                        <option value="{{ $binding }}">{{ ucfirst($binding) }}</option>
                    @endforeach
                </select>    
            </article>
        </section>

        <h3>Overview:</h3>
        <textarea name="synopsis" id="overviewForm" fixed required></textarea>
    </section>

</section>
</form>
</section>
@endsection