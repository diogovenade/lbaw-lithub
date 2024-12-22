@extends('layouts.bookForm')

@push('scripts')
    <script src="{{ url('js/previewImage.js') }}" defer></script>
@endpush
@section('content')

@if(session('error'))
<div class="alert alert-error">
    {{ session('error') }}
</div>
@endif

    @section('top-left')
        @if (isset($book))
            <input type="hidden" name="book_id" value="{{$book->id}}">
        @endif
        <section class="book-form-top-left border-box">
            <h3>Title:</h3>
            <input type="text" name="title" class="border-box" value="{{$book->title ?? ''}}" required>

            <h3>Author:</h3>
                <input type="text" id="authorSearchInput">
                <select id="authorSelect" class="formSelect dynamicSelect" name="authors[]" multiple>
                    @if (isset($book))
                        @foreach ($book->authors as $author)
                            <option value={{$author->id}} selected>{{$author->name}}</option>
                        @endforeach
                    @endif
                    <!-- Options will be populated dynamically by AJAX -->
                </select>
        </section>
    @endsection

    @section('top-right')
        <label id="coverUpload" class="book-form-top-right">
            
            <section id="ImageFormWrapper" class="top-section margin-2">
                <div>
                    @if (isset($book))
                        <p>If you wish to keep the picture please keep this blank</p>
                    <img alt="Book Cover" id="bookImage" src="{{$book->getCoverImage()}}" class="obj-fit-sd" width="200px">
                    @else
                        <img id="bookImage" alt="Default Book Cover" src="{{url('cover/noBookCover.jpg')}}" class="obj-fit-sd" width="200px">

                    @endif
                    <input type="file" id="picture" name="file" accept=".jpg, .png, .jpeg" onchange="updateBookImage(event)">
                </div>
            </section>

        </label>

    @endsection
    
    @section('bottom-left')
        <section id="BookDetails" class="bottom-left">
            
            <label>ISBN:</label>
            <input type="text" id="isbn" name="isbn" pattern="^\d{13}?$" value="{{$book->isbn ?? ''}}" required>

            
            <label>Publish date:</label>
            <input type="date" id="pubdate" name="pubdate" value="{{$book->pub_date ?? null}}" required>

            <div id='sizes'>
                <label>Width x Height x Thickness: (In cm)</label>
                <div class="disp-flex-gap-2 ">
                    <input type="number" id="width" name="width" step="0.01" min="0.01" value="{{$book->width ?? null}}" required>
                    <input type="number" id="height" name="height" step="0.01" min="0.01" value="{{$book->height ?? null}}" required>
                    <input type="number" id="thickness" name="thickness" step="0.01" min="0.01" value="{{$book->thickness ?? null}}" required>
                </div>
            </div>

            <label>Price:</label>
            <input type="number" id="price" name="price" step="0.01" min="0.01" value="{{$book->price ?? null}}" required>

            <label>Discount:</label>
            <div class="disp-flex-gap-2">
                <input type="number" id="discount_percentage" name="discount_percentage" step="5" min="0" max="100" value="{{$book->discount->percentage ?? null}}" placeholder="Percentage">
                <input type="date" id="discount_end_date" name="discount_end_date" value="{{$book->discount->end_date ?? null}}" min="{{date('Y-m-d')}}" placeholder="End Date">
            </div>
            
            <label>Stock:</label>
            <input type="number" id="stock" name="stock" step="1" min="0" value="{{$book->stock ?? null}}" required>

            <div class="disp-flex">
                <label>Listed:</label>
                <input type="checkbox" id="is_sold" name="is_sold" value="1" {{(isset($book) && $book->is_sold) || (!isset($book))  ? 'checked' : ''}}>
            </div>
            <button type="submit">@if (isset($book)) Edit Book @else Add Book @endif</button>
            <button type="button" onclick="window.location.href='{{ route('Admin.Page') }}';" class="btn btn-secondary">Cancel</button>
        </section>
    @endsection

    @section('bottom-right')
        <section class="bottom-right">
            <label>Genre(s):</label>
            <div class="border-box">
                <input type="text" id="genresSearchInput">
                    <select id="genresSelect" class="formSelect dynamicSelect" name="genres[]" multiple>
                        @if (isset($book))
                            @foreach ($book->categories as $category)
                                <option value="{{$category->id}}" selected>{{$category->name}}</option>
                            @endforeach    
                            <!-- Options will be populated dynamically by AJAX -->
                        @endif
                    </select>
            </div>

            <section class="disp-flex-gap-2 width-80 disp-flex-between">
            
                <article>
                    <label>Editor:</label>
                    <select name="editor" id="editor" class="formSelect" required>
                            @foreach ($editorOptions as $editor)
                                <option value= "{{$editor->id}}" 
                                        @if (isset($book) && $editor->id === $book->publisher->id)
                                            selected
                                        @endif>
                                    {{ $editor->name }}
                                </option>
                            @endforeach
                    </select>
                </article>

                <article>
                    <label>Language:</label>
                    <select name="language" id="language" class="formSelect" required>
                        @foreach ($languageOptions as $language)
                                <option value= "{{$language}}" 
                                    @if (isset($book) && $language === $book->language)
                                        selected
                                    @endif>
                                    {{ucfirst($language)}}
                                </option>
                        @endforeach
                    </select>
                </article>

                <article>
                    <label for="binding">Binding:</label>
                    <select name="binding" id="binding" class="formSelect" required>
                        @foreach ($bindingOptions as $binding)
                                <option value= "{{$binding}}" 
                                    @if (isset($book) && $binding === $book->binding)
                                        selected
                                    @endif>
                                    {{$binding}}
                                </option>
                        @endforeach
                    </select>    
                </article>
            </section>

            <h3>Overview:</h3>
            <textarea name="synopsis" id="overviewForm" fixed required>@if(isset($book)){{ $book->synopsis }}@endif</textarea>
        </section>
    @endsection