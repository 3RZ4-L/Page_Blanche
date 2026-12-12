<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title> Journal - @yield('title')</title>
        <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    </head>
    <body>
        <div class="content-outer">
            <div class="main-outer">
                <div class="main-inner">
                    <main class="column-center-inner">
                        @include('shared.message')
                        <div class="widget post container">
                            @yield('content')
                        </div>
                    </main>
                </div>
            </div>
        </div>
    </body>
</html>
