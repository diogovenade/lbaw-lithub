@extends('layouts.app')

@section('content')
<div class="wrapperOrderGrid fullHeight">
    @if ($orders->isEmpty())
        @include('partials.searchNotFound', ['message'=>$desiredUser->name . ' has no Active Orders'])
    @else
        <h3 class="align-text-center">Current Orders for: {{$desiredUser->name}} </h3>
        <a class="button mrgLeft2" href="{{ route('Admin.Page') }}">Return</a>
        <section>
            @foreach ($orders as $order)
            <form method='POST' action="{{route('order.active.update')}}" class="margin-btm-7">
                {{ csrf_field() }}
                <input type="hidden" name='orderId' value='{{$order->id}}'>
                @include('partials.orderTable',['order'=>$order])
                <div class="order-actions">
                    <select name='orderStatus'>
                        @foreach (\App\Helpers\EnumHelper::getOrderStatus() as $option)
                            <option value="{{$option}}" {{ $order->status === $option ? 'selected' : '' }}>
                                {{$option}}
                            </option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn">Confirm</button>
                </div>
            </form>
            @endforeach
        </section>
        
    @endif
</div>
@endsection