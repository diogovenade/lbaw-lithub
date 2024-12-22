@extends('layouts.app')

@section('content')

<section class="fullHeight">
    <div id="aboutPageWrapper" class="fullHeight">
        <div id="imgContainer">
            <img alt="About Page Image" id="aboutIMG" class="autoMargin" src="{{url('aboutIMG.jpg')}}">
        </div>
        <section id="services" class="staticParagraph">
            <h2 class="txC-orange"><strong><ins>Services<ins></strong></h2>
            <p>At LitHub, we are passionate about connecting readers with their next great story. Our carefully curated online bookstore offers a diverse selection of books across all genres, from contemporary bestsellers to timeless classics. Whether you're a lover of gripping thrillers, heartfelt romances, insightful nonfiction, or inspiring self-help, LitHub has something to ignite your imagination. We pride ourselves on exceptional customer service, ensuring a seamless browsing and shopping experience, making LitHub a vibrant hub for book enthusiasts everywhere.</p>
        </section>
        <section id="objectives" class="staticParagraph">
            <h2 class="txC-orange"><strong><ins>Objectives<ins></strong></h2>
            <p>At LitHub, our primary objective is to foster a love for reading and create a welcoming space where book enthusiasts can discover, explore, and connect. We aim to make literature accessible to everyone, bridging the gap between authors and readers through a thoughtfully curated selection of books and engaging literary content. Our goal is to inspire lifelong learning, encourage diverse perspectives, and build a community that celebrates the power of stories to educate, entertain, and transform. By leveraging innovative technology and exceptional service, we strive to be the go-to destination for all things books.</p>
        </section>
        <section id="team" class="staticParagraph">
            <h2 class="txC-orange"><strong><ins>Team<ins></strong></h2>
            <p>The team at LitHub is a passionate group of book lovers, literary enthusiasts, and customer-focused professionals dedicated to bringing the joy of reading to everyone. Our curators tirelessly select a diverse range of titles to suit every taste, while our customer service experts ensure your experience is smooth, personalized, and enjoyable. Behind the scenes, our tech-savvy team works to maintain a seamless platform, making it easy for you to explore and shop for your next great read. United by a shared love for storytelling, we are committed to fostering a community where readers and authors alike feel valued and inspired.</p>
        </section>
    </div>
</section>

@include('partials.footer')
@endsection