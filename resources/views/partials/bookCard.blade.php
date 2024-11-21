<article data-id="{{ $book->id }}" class="bookCard">
    <img class="bookCardInfo" src="{{ url('noBookCover.jpg') }}">
    <p class="bookCardInfo"><strong>{{ $book->title }}</strong></p>
    <div id="bookPriceWrapper" >
        <p class="bookCardInfo">{{$book->price}}€</p>
    </div>
</article>