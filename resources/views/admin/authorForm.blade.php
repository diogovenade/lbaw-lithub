@extends('layouts.app')

@section('content')

@push('scripts')
    <script src="{{ url('js/previewImage.js') }}" defer></script>
@endpush

@push('styles')
<link href="{{ url('css/admin.css') }}" rel="stylesheet">    
@endpush

@section('content')

<section>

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
    @if (isset($author))
        <h2 class="authorFormH2">Edit Author</h2>
        <form id="authorForm" method="POST" action="{{ route('EditAuthor') }}" enctype="multipart/form-data">
            <input type="hidden" name="author_id" value="{{$author->id}}">
    @else
        <h2 class="authorFormH2">Add Author</h2>
        <form id="authorForm" method="POST" action="{{ route('AddAuthor') }}" enctype="multipart/form-data">
    @endif
    @csrf
    <section id="ImageFormWrapper" class="top-section margin-2">
        <h3>Author Image:</h3>
        @if (isset($author))
            <p>If you wish to keep the picture please keep this blank</p>
            <img alt="Author Cover" id="authorImage" src="{{$author->getProfileImage()}}" class="obj-fit-sd" height="200px" width="700px">
        @else
        <img id="authorImage" alt="Default Author Cover" src="{{url('author/default-author.png')}}" class="obj-fit-sd" height="200px" width="700px">
        @endif
    <input type="file" id="picture" name="file" accept=".jpg, .png, .jpeg" onchange="updateAuthorImage(event)">
    </section>

<section id="authorFormName">
    <h3>Name:</h3>
    <input type="text" name="name" class="border-box" value="{{ old('name', $author->name ?? '') }}" required placeholder="Author name">
</section>

<section id="authorFormBiography">
    <h3>Biography:</h3>
    <textarea name="biography" class="resize-none" required placeholder="Authors Biography">@if(isset($author)){{ old('biography', $author->biography) }}@endif</textarea>
</section>
    <div class="mrgLeft2 grid-col-span-2">
        <button type="submit">@if (isset($author)) Edit Author @else Add Author @endif</button>
        <button type="button" onclick="window.location.href='{{ url()->previous() }}';" class="btn btn-secondary">Cancel</button>
    </div>
    </form>
</section>
@endsection