<article data-id="{{ $author->id }}" class="authorCard">
    <a href="{{ url('authors/' . $author->id) }}">
        @if (file_exists(public_path('author/' . $author->picture)))
            <img class="authorCardInfo" src="{{ url('author/' . $author->picture) }}">
        @else
            <img class="authorCardInfo" src="{{ url('author/default-author.png') }}">
        @endif
    </a>
    <div class ="authorCardDetail">
        <a class="overflow-hidden" href="{{ url('authors/' . $author->id) }}">
            <h4 class="authorCardname"><strong>{{ $author->name }}</strong></h4>
        </a>
        <p id="authorCardBiography" class="overflow-hidden">{{ $author->biography }}</p>
    </div>
</article>