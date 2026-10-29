<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="{{ route('editPickUpPointPost') }}" method="post">
        <h3>Редактирование пункта выдачи заказов</h3>

        <input type="hidden" name="id" value="{{ $pickUpPoint->id }}">

        <p>
            Адрес: 
            <input type="text" name="address" value="{{ $pickUpPoint->address }}">
        </p>

        <p>
            <input type="submit" value="Изменить">
        </p>
        
    </form>

    <a href="{{ route('adminPanel') }}">Назад</a>
</body>
</html>