<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="{{ route('payment.create') }}" method="post">
        @csrf
        <h3>Пополнение баланса</h3>

        Сумма пополнения:
        <input type="text" name="amount"> <br>

        <input type="submit" value="Пополнить">
    </form>

    

    <a href="{{ route('profile', ['id' => $id]) }}">Назад</a>
</body>
</html>