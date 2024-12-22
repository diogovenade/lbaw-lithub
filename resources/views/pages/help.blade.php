@extends('layouts.app')

@section('content')

<section class="fullHeight">
    <div id="helpPageWrapper" class="fullHeight">
        <div id="imgContainer">
            <img alt="Help Page Image" id="aboutIMG" class="autoMargin" src="{{url('aboutIMG.jpg')}}">
        </div>
        <section class="staticParagraph">
            <h2 class="txC-orange"><strong><ins>How do I order a book:<ins></strong></h2>
            <ul>
                <li>Create your account</li>
                <li>Find the book(s) you want and add them to your cart</li>
                <li>Complete the payment in PayPal</li>
                <li>Await for those wonderful books</li>
                <li>When you receive your book, feel free to leave a review!</li>
            </ul>
        </section>

        <section class="staticParagraph">
            <h2 class="txC-orange"><strong><ins>My orders:<ins></strong></h2>
            <ul>
                <li>After making an order, you can check its status in your profile</li>
                <li>Our admins will make sure its status is always up to date</li>
                <li>Changed your mind? You can always cancel an order from your profile</li>
            </ul>
        </section>

        <section class="staticParagraph">
            <h2 class="txC-orange"><strong><ins>Beware Our Admins:<ins></strong></h2>
            <ul>
                <li>Our admins are always watching: if you misbehave, they can block your acount</li>
                <li>If needed, admins can also ban your account and that will cancel all your active orders</li>
            </ul>
        </section>
        
    </div>
    @include('partials.footer')
</section>

@endsection