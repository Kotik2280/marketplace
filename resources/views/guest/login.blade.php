<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    @if ($errors->any())
        <div>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('loginPost') }}" method="post">
        @csrf
        <h3>Авторизация</h3>

        <p>
            Имя: <br>
            <input type="text" name="name">
        </p>

        <p>
            Пароль: <br>
            <input type="text" name="password">
        </p>

        <p>
            <input type="submit" value="Войти">
        </p>
    </form>

    <p>
        <a href="{{ route('guest') }}">Назад</a>
    </p>
</body>
</html>