<article data-id="{{ $author->id }}" class="authorCard">
    <a href="{{ url('authors/' . $author->id) }}">
            <img alt="{{ $author->name }} picture" class="authorCardInfo" src="{{ $author->getProfileImage() }}">
    </a>
    <div class ="authorCardDetail">
        <a class="overflow-hidden" href="{{ url('authors/' . $author->id) }}">
            <h4 class="authorCardname"><strong>{{ $author->name }}</strong></h4>
        </a>
        <p id="authorCardBiography" class="overflow-hidden">{{ $author->biography }}</p>
    </div>
</article>