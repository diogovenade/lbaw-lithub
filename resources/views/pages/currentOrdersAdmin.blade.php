@extends('layouts.app')

@section('content')
@if(session('error'))
    <div class="alert alert-error">
        {{ session('error') }}
    </div>
@endif
@if (session('success'))
<div class="alert alert-success">
    <p>{{ session('success') }}</p>
</div>
@endif


<div class="wrapperOrderGrid fullHeight">
    <a class="button margin-2" href="{{ route('Admin.Page') }}">Return</a>
    @if ($orders->isEmpty())
        @include('partials.searchNotFound', ['message'=>$desiredUser->name . ' has no Active Orders'])
    @else
        <h3 class="align-text-center">Current Orders for: {{$desiredUser->name}} </h3>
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