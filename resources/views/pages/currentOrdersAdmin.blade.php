@extends('layouts.app')

@section('content')
<section class="withHeader">
    {{ csrf_field() }}
    <div class="wrapperOrderGrid">
        <h3>Current Orders for: {{$desiredUser->name}} </h3>
        <section>
            @foreach ($orders as $order)
            <form method='POST' action="{{route('order.active.update')}}">
                @csrf
                <input type="hidden" name='orderId' value='{{$order->id}}'>
                @include('partials.orderTable',['order'=>$order])
                <div class="disp-flex">
                    <select name='orderStatus'>
                        @foreach (\App\Helpers\EnumHelper::getOrderStatus() as $option)
                            <option value="{{$option}}" {{ $order->status === $option ? 'selected' : '' }}>
                                {{$option}}
                            </option>
                        @endforeach
                    </select>
                    <button type="submit">Confirm</button>
                </div>
            </form>
            @endforeach
        </section>
        
    </div>
</section>
@include ('partials.footer')

@endsection