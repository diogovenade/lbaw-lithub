<article data-id="{{ $book->id }}" class="bookCard">
    <a href="{{url('books/' . $book->id)}}">
        <img class="bookCardInfo" src="{{ file_exists(public_path('images/covers/' . $book->isbn . '.jpg')) 
                                             ? url('images/covers/' . $book->isbn . '.jpg') 
                                             : url('images/covers/noBookCover.jpg') }}">
    </a>
    <a class="overflow-hidden" href="{{url('books/' . $book->id)}}">
        <p class="bookCardInfo"><strong>{{ $book->title }}</strong></p>
    </a>
    <a class="overflow-hidden" href="{{url('books/' . $book->id)}}">
        <div id="bookPriceWrapper" >
            <p class="bookCardInfo align-text-right">{{$book->price}}€</p>
        </div>
    </a>
</article>
