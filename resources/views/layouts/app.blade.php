<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <!-- CSRF Token -->
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <!-- Icons -->
        <script src="https://kit.fontawesome.com/46b58e602f.js" crossorigin="anonymous"></script>
        
        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Styles -->
        <link href="{{ url('css/milligram.min.css') }}" rel="stylesheet">
        <link href="{{ url('css/app.css') }}" rel="stylesheet">
        <link href="{{ url('css/struct.css') }}" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
        @stack('styles')

        <script type="text/javascript">
            // Fix for Firefox autofocus CSS bug
            // See: http://stackoverflow.com/questions/18943276/html-5-autofocus-messes-up-css-loading/18945951#18945951
        </script>
        <script type="text/javascript" src={{ url('js/app.js') }} defer>
        </script>

        <script src="{{url('js/wishlist.js')}}"></script>
        @stack('scripts')
    </head>
    <body>
        <main class="fullHeight appPage">
            <header>
                <h1><a href="{{ url('/') }}">LitHub</a></h1>
                <form method="GET" action="{{url('search')}}">
                    <div id="searchContainer" class="disp-flex">
                        <select id="searchType" name="searchType">
                            <option value="Books">Books</option>
                            <option value="Authors">Authors</option>
                        </select>
                        <input type="text" id="searchbar" placeholder="Search..." name="q">
                        <button id='searchIcon' type="submit"><i class="fa-solid fa-magnifying-glass fa-lg"></i></button>
                        <select id="orderBy" name="orderBy">
                            <option value="">Order By</option>
                            <option value="price_asc">Price (Low to High)</option>
                            <option value="price_desc">Price (High to Low)</option>
                            <option value="title_asc">Title (A-Z)</option>
                            <option value="title_desc">Title (Z-A)</option>
                            <option value="pub_date_asc">Publish Date (Oldest)</option>
                            <option value="pub_date_desc">Publish Date (Newest)</option>
                        </select>
                    </div>
                </form>
                @if (Auth::check())
                    <div id="userHeader" class="disp-flex">
                        <a class="button iconButton" href="{{url('user/'.  Auth::user()->id)}}">
                            <i class="fa-solid fa-user fa-lg"></i>
                            <span>Profile</span>
                        </a>                        
                        @if (Auth::user()->is_admin)
                            <a class="button iconButton" href="{{route('Admin.Page')}}" style="position: relative;">
                                <i class="fa-solid fa-globe fa-lg"></i>
                                <span>Admin</span>
                            </a>
                        @else
                            <a class="button iconButton" href="{{ route('cart.view') }}" style="position: relative;">
                                <i class="fa-solid fa-cart-shopping fa-lg"></i>
                                <span>Cart</span>
                                <span id="cart-count" class="circle-badge">0</span>
                            </a>
                            <a class="button iconButton" href="{{route('wishlist.view')}}">
                                <i class="fa-solid fa-heart fa-lg"></i>
                                <span>Wish</span>
                            </a>
                            <a class="button iconButton" href="{{ route('notifications.index') }}">
                                <i class="fa-solid fa-bell fa-lg"></i>
                                @php
                                    $number = Auth::user()->notifications()->where('is_read', false)->count();
                                @endphp

                                @if ($number != 0)
                                    <span class="circle-badge">{{ $number }}</span>
                                @endif
                            </a>
                        @endif
                            <a class="button iconButton" href="{{url('logout')}}">
                                <i class="fa-solid fa-circle-xmark fa-lg"></i>
                                <span>Logout</span>
                            </a>

                    </div>
                @else
                    <div id="guestHeader" class="disp-flex">
                        <a class="button" href="{{ url('/login') }}"> Login </a>
                        <a class="button" href="{{ url('/register') }}"> Register </a>
                    </div>
                @endif
            </header>
            @yield('content')
        </main>
    </body>
</html>