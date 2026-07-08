<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>

<body>
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <form action="{{ route('register') }}" method="POST">
        @csrf
        <input placeholder="Inserisci Nome" type="text" name="name">
        <input placeholder="Inserisci Email" type="email" name="email">
        <input placeholder="Inserisci Password" type="password" name="password">
        <input placeholder="Inserisci Password" type="password" name="password_confirmation">
        <button type="submit">Registrami</button>
    </form>
</body>

</html>
