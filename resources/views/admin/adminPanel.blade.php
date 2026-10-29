<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h3>Панель администратора</h3>
    <p>
        Пользователь: {{ $userName }} <br>
        <form action="{{ route('logout') }}" method="post">
            <input type="submit" value="Выйти">
        </form>
    </p>

    <a href="{{ route('addPickUpPoint') }}">Добавить пункт выдачи заказов</a>

    @foreach($pickUpPoints as $pickUpPoint)
        <hr>
            Адрес: {{ $pickUpPoint->address }} <br>
            <a href="{{ route('editPickUpPoint', ['id' => $pickUpPoint->id]) }}">Изменить</a>
            <form action="{{ route('deletePickUpPointPost') }}" method="post">
                <input type="hidden" name="id" value="{{ $pickUpPoint->id }}">
                <input type="submit" value="Удалить">
            </form>
        <hr>
    @endforeach
</body>
</html>