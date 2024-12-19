@extends('layouts.app')

@section('content')

<section class="fullHeight">
    <div id="helpPageWrapper" class="fullHeight">
        <div id="imgContainer">
            <img id="aboutIMG" class="autoMargin" src="{{url('aboutIMG.jpg')}}">
        </div>
        <section class="staticParagraph">
            <h2 class="txC-orange"><strong><ins>How do i order a book:<ins></strong></h2>
            <ul>
                <li>Create your account.</li>
                <li>Find the book(s) you want and add them to your cart.</li>
                <li>Checkout and complete payment.</li>
                <li>Await for those wonderfull books.</li>
            </ul>
        </section>

        <section class="staticParagraph">
            <h2 class="txC-orange"><strong><ins>My orders:<ins></strong></h2>
            <ul>
                <li>After making your order you can check its status </li>
                <li>Our magnificent admins will make sure your orders status always stays up to date.</li>
                <li>Checkout and complete payment</li>
                <li>Await for those wonderfull books</li>
            </ul>
        </section>
        
    </div>
    @include('partials.footer')
</section>

@endsection