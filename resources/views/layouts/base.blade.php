<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Mon site')</title>

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/fomantic-ui@2.9.4/dist/semantic.min.css">
    <script src="https://cdn.jsdelivr.net/npm/fomantic-ui@2.9.4/dist/semantic.min.js"></script>
    @vite("resources/css/app.css")
</head>

<body>
    <div class="ui secondary menu">
        <a href="{{ route('home') }}" class="active item">
            Accueil
        </a>
        <a class="item">
            A propos
        </a>

        <div class="right menu"></div>
            @auth
                <!--<a href="#" class="ui item">
                    Mon compte
                </a>-->

                <a href="{{ route('logout') }}" class="ui item">
                    Déconnexion
                </a>
            @else
                <a href="{{ route('register') }}" class="ui item">
                    Créer un compte
                </a>
                <a href="{{ route('login') }}" class="ui item">
                    Se connecter
                </a>
            @endauth
        </div>
    </div>

    <main class="content">
        @yield('content')
    </main>
</body>
</html>