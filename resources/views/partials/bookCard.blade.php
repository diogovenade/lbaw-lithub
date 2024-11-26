<a href="{{url('books/' . $book->id)}}">
<article data-id="{{ $book->id }}" class="bookCard">
    @if (file_exists(public_path('images/book' . $book->id . '.jpeg')))
        <img class="bookCardInfo" src="{{ asset('images/book' . $book->id . '.jpeg') }}">
    @else
        <img class="bookCardInfo" src="{{ asset('noBookCover.jpg') }}">
    @endif
    <p class="bookCardInfo"><strong>{{ $book->title }}</strong></p>
    <div id="bookPriceWrapper">
        <p class="bookCardInfo">{{ $book->price }}€</p>
    </div>
</article>
</a>