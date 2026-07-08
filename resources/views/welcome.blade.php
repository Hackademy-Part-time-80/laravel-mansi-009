<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Homepage</title>
</head>

<body>
    @auth
        <h2>Benvenuto, {{ Auth::user()->name }}.</h2>
        <h4>La tua email: {{ Auth::user()->email }}</h4>

        ---
        <form action="{{ route('logout') }}" method="post">
            @csrf
            <button type="submit">Esci</button>
        </form>
    @endauth

    @guest
        <a href="{{ route('login') }}">Accedi</a>
        <a href="{{ route('register') }}">Registrati</a>
    @endguest
</body>

</html>
