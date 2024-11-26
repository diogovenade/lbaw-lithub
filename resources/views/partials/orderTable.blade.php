<table class='orderTable'>
    <tr>
        <th scope='col'>Book</th><th scope="col">Quantity</th><th scope="col">Price</th> @php $total = 0 @endphp
    </tr>
    @foreach ($order->order_Books as $orderBook)
        <tr>
            <td>{{ $orderBook->book->title }}</td><td>{{$orderBook->quantity}}</td><td>{{$orderBook->book_price}}</td>
            @php $total += $orderBook->quantity*$orderBook->book_price;@endphp
        </tr>
    @endforeach
        <tr>
            <td>TOTAL:</td><td></td><td>{{$total}}€</td>
        </tr>
</table>