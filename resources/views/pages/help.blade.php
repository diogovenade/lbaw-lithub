@extends('layouts.app')

@section('content')

<section class="fullHeight">
    <div id="helpPageWrapper" class="fullHeight">
        <div id="imgContainer">
            <img alt="Help Page Image" id="aboutIMG" class="autoMargin" src="{{url('aboutIMG.jpg')}}">
        </div>
        <section class="staticParagraph">
            <h2 class="txC-orange"><strong><ins>How do i order a book:<ins></strong></h2>
            <ul>
                <li>Create your account.</li>
                <li>Find the book(s) you want and add them to your cart.</li>
                <li>Checkout and complete payment.</li>
                <li>Await for those wonderfull books.</li>
                <li>When you receive you book feel free to leave a review.</li>
            </ul>
        </section>

        <section class="staticParagraph">
            <h2 class="txC-orange"><strong><ins>My orders:<ins></strong></h2>
            <ul>
                <li>After making your order you can check its status in your profile.</li>
                <li>Our admins will make sure it's status is always up to date.</li>
                <li>Changed your mind? You can always cancel an order from your profile.</li>
            </ul>
        </section>

        <section class="staticParagraph">
            <h2 class="txC-orange"><strong><ins>Beware Our Admins:<ins></strong></h2>
            <ul>
                <li>Our admins are always watching if you misbehave they can always block your acount.</li>
                <li>If needed admins can also ban your account and that will cancel all your active orders.</li>
            </ul>
        </section>
        
    </div>
    @include('partials.footer')
</section>

@endsection