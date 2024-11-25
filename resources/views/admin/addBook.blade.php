@extends('layouts.app')

@section('content')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> <!-- TODO check if can use-->
<script src="{{ url('js/liveSearch.js') }}" defer></script>

<link href="{{ url('css/book.css') }}" rel="stylesheet">
<form id="addBookForm" method="POST" action="{{ route('AddBook') }}" enctype="multipart/form-data">
    {{ csrf_field() }}
<section id="mainBookInformation" class="top-section">
    <label id="coverUpload" class="top-left">
        <input type="file" id="coverImg" name="cover" accept=".jpg" required>
    </label>
    <section class="top-right">
        <h3>Title:</h3>
        <input type="text" name="title" required>

        <h3>Author:</h3>
        <div>
            <input type="text" id="authorSearchInput">
            <select id="authorSelect" class="formSelect" name="authors[]" multiple>
                <!-- Options will be populated dynamically by AJAX -->
            </select>
        </div>
    </section>
</section>
<section id="extraBookInformation" class="bottom-section">
    <section id="BookDetails" class="bottom-left">
        <h3>Book Details</h3>

    <!-- TODO Include jQuery and Select2 CSS/JS files -->background-color: #ccc;display: flex;align-items: center;justify-content: center;
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
    <label for="genres">Genre(s):</label>
    <select id="genres" name="genres[]" multiple>
        @foreach ($genresOptions as $genre)
                <option value="{{ $genre->id }}">{{ ucfirst($genre->name) }}</option>
        @endforeach
    </select>

    <script>
        $(document).ready(function() {
            $('#genres').select2({
                placeholder: "Select genres",
                allowClear: true
            });
        });
    </script>


        <label for="isbn">ISBN:</label>
        <input type="text" id="isbn" name="isbn" pattern="^\d{13}?$" required>

        <label for="Language">Language:</label>
        <select name="language" id="language" class="formDropdown" required>
            @foreach ($languageOptions as $language)
                <option value="{{ $language }}">{{ ucfirst($language) }}</option>
            @endforeach
        </select>

        <label for="Editor">Editor:</label>
        <select name="editor" id="editor" class="formDropdown" required>
            @foreach ($editorOptions as $editor)
                <option value="{{ $editor->id }}">{{ $editor->name }}</option>
            @endforeach
        </select>

        <label for="pubdate">Publish date:</label>
        <input type="date" id="pubdate" name="pubdate" required>

        <div for="Sizes" id='sizes'>
            <label>Width x Height x Thickness: (In cm)</label>
            <div class="disp-flex">
                <input type="number" id="width" name="width" step="0.01" min="0" required>
                <input type="number" id="height" name="height" step="0.01" min="0" required>
                <input type="number" id="thickness" name="thickness" step="0.01" min="0" required>
            </div>
        </div>

        <label for="binding">Binding:</label>
        <select name="binding" id="binding" class="formDropdown" required>
            @foreach ($bindingOptions as $binding)
                <option value="{{ $binding }}">{{ ucfirst($binding) }}</option>
            @endforeach
        </select>

        <label>Price:</label>
        <input type="number" id="price" name="price" step="0.01" min="0.01" required>

        <label>Stock</label>
        <input type="number" id="stock" name="stock" step="1" min="1" required>

    </section>
    <section class="bottom-right">
        <h3>Overview:</h3>
        <textarea name="synopsis" id="synopsisForm" required></textarea>
    </section>

</section>

<button type="submit">Add Book</button>
</form>
@endsection