<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title')</title>



    <!-- Scripts -->
     {{--
    <script src="{{ asset('js/app.js') }}" defer></script>
    <script src="{{ asset('js/script.js') }}" defer></script>
    --}}

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet">
 


    <!-- Styles -->
     {{-- 
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
    --}}
    <style>
        .button {
            cursor: pointer;
            text-decoration: none;
            padding: 15px;
            background-color: #4169E1;
            color: white;
        }
        .form-control {
            width: 500px;
            padding: 5px;
            margin-left: 20px;
        }
        .mb-3 {
            display: flex;
            margin-top: 20px;
        }
        .button-backup {
            margin-left: 30px;
            cursor: pointer;
            text-decoration: none;
            padding: 15px;
            background-color: #537855;
            color: white;
        }
        select {
            display: block;
            margin: 0px 20px 0px 43px;
            padding: 5px;
        }
        .red {
            background-color: #e55555;
        }
    </style>
</head>
<body>
    <div id="app" style="margin-left: 100px;">
        <header>
            <div class="container">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 100px;">

            </div>
        </header>
        
        <main class="py-4">
            <div class="container">
                <div class="row justify-content-center">
                            @yield('content')
                </div>
            </div>
        </main>

        <footer>

        </footer>



    </div>




</body>
</html>
