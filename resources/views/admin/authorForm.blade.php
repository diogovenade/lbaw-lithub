@extends('layouts.app')

@section('content')

@push('scripts')
    <script src="{{ url('js/previewImage.js') }}" defer></script>
@endpush

@push('styles')
<link href="{{ url('css/admin.css') }}" rel="stylesheet">    
@endpush

<section>
    @if (isset($author))
        <h2 class="authorFormH2">Edit Author</h2>
        <form id="authorForm" method="POST" action="{{ route('EditAuthor') }}" enctype="multipart/form-data">
    @else
        <h2 class="authorFormH2">Add Author</h2>
        <form id="authorForm" method="POST" action="{{ route('AddAuthor') }}" enctype="multipart/form-data">
    @endif
    @csrf
    <section id="ImageFormWrapper" class="top-section">

        @if (!isset($author))
            <img id="authorImage" src="/author/default-author.png" class="obj-fit-sd" height="200px" width="900px">
        @else

        @endif
        <input type="file" id="picture" name="file" accept=".jpg, .png, .jpeg" onchange="updateImage(event)">
    </section>
    <section id="authorFormName">
        <h3>Name:</h3>
        <input type="text" name="name" class="border-box" value="{{$author->name ?? ''}}" required placeholder="Author name">
    </section>
    <section id="authorFormBiography">
        <h3>Biography:</h3>
        <textarea name="biography" class="resize-none" required placeholder="Authors Biography" >@if(isset($author)){{ $author->biography }}@endif</textarea>
    </section>
    <div class="mrgLeft2">
        <button type="submit">@if (isset($author)) Edit Author @else Add Author @endif</button>
        <button type="button" onclick="window.location.href='{{ url()->previous() }}';" class="btn btn-secondary">Cancel</button>
    </div>
    </form>
</section>
@endsection