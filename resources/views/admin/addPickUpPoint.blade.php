<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="{{ route('addPickUpPointPost') }}" method="post">
        <h3>Добавление пункта выдачи заказов</h3>

        <p>
            Адрес: 
            <input type="text" name="address">
        </p>

        <p>
            <input type="submit" value="Добавить">
        </p>
        
    </form>

    <a href="{{ route('adminPanel') }}">Назад</a>
</body>
</html>