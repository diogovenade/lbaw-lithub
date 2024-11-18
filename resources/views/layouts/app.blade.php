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
        <script type="text/javascript">
            // Fix for Firefox autofocus CSS bug
            // See: http://stackoverflow.com/questions/18943276/html-5-autofocus-messes-up-css-loading/18945951#18945951
        </script>
        <script type="text/javascript" src={{ url('js/app.js') }} defer>
        </script>
    </head>
    <body>
        <main class="fullHeight">
            <header>
                <h1><a href="{{ url('/mainpage') }}">LitHub</a></h1>
                <div id="searchContainer" class="disp-flex">
                    <input type="text" id="searchbar" placeholder="Search...">
                    <i class="fa-solid fa-magnifying-glass fa-lg"></i>
                </div>
                @if (Auth::check())
                    <div id="guestHeader">
                        <a class="button" href="{{ url('/logout') }}"> Logout </a> <span>{{ Auth::user()->name }}</span>
                    </div>
                @else
                    <div id="userHeader" class="disp-flex">
                        <a class="button" href="{{ url('/login') }}"> Login </a>
                        <a class="button" href="{{ url('/register') }}"> Register </a>
                    </div>
                @endif
            </header>
                @yield('content')
        </main>
        <footer>
            <nav>ABOUT</nav>
            <nav>HELP</nav>
            <nav>OTHER</nav>
        </footer>
    </body>
</html>