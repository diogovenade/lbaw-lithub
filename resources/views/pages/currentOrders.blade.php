@extends('layouts.app')

@section('content')
<section class="withHeader">
    <div class="wrapperBookGrid">
        <h3>{{$desiredUser->name}} Current Orders</h3>
        <section class="orderGrid">
            @foreach ($orders as $order)
                <ul>
                    @foreach ($order->orderBooks as $orderBook)
                        <li>
                            {{ $orderBook->book->title }}
                        </li>
                    @endforeach
                </ul>
            @endforeach
        </section>
        @include ('partials.footer')
    </div>
</section>
@endsection