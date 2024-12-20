<table class="orderTable">
    <thead>
        <tr>
            <th scope="col">Book</th>
            <th scope="col">Quantity</th>
            <th scope="col">Price</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($order->order_Books as $orderBook)
            <tr>
                <td>{{ $orderBook->book->title }}</td>
                <td>{{ $orderBook->quantity }}</td>
                <td>{{ $orderBook->book_price }}€</td>
            </tr>
        @endforeach
        <tr class="total-row">
            <td><strong>TOTAL:</strong></td>
            <td></td>
            <td><strong>{{ $order->total }}€</strong></td>
        </tr>
    </tbody>
</table>