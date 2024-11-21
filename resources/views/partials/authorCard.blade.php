<article data-id="{{ $author->id }}" class="authorCard">
    <img class="authorCardInfo" src="{{ url('noBookCover.jpg') }}">
    <h4 class="authorCardname overflow-hidden"><strong>{{ $author->name }}</strong></h4>
    <p id="authorCardBiography" class="overflow-hidden">{{ $author->biography }}</p>
</article>