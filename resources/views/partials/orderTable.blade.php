<table class="orderTable">
    <thead>
        <tr>
            <th scope="col">Book</th>
            <th scope="col">Quantity</th>
            <th scope="col">Price</th>
        </tr>
    </thead>
    <tbody>
        @php $total = 0 @endphp
        @foreach ($order->order_Books as $orderBook)
            <tr>
                <td>{{ $orderBook->book->title }}</td>
                <td>{{ $orderBook->quantity }}</td>
                <td>{{ $orderBook->book_price }}€</td>
                @php $total += $orderBook->quantity * $orderBook->book_price; @endphp
            </tr>
        @endforeach
        <tr class="total-row">
            <td><strong>TOTAL:</strong></td>
            <td></td>
            <td><strong>{{ $total }}€</strong></td>
        </tr>
    </tbody>
</table>