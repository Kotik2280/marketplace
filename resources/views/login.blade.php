<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="{{ route('loginPost') }}" method="post">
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