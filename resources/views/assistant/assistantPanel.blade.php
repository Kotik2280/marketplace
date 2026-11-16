<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h3>Панель сотрудника ПВЗ</h3>

    <p>
        Пользователь: {{ $assistant->name }}
    </p>

    <p>Пункт: {{ $assistant->pickUpPoint->name }}</p>

    <form action="{{ route('logout') }}" method="post">
        <input type="submit" value="Выйти">
    </form>

    @foreach($assistant->orders as $order)
        <hr>
        Название: <br>
        {{ $order->product->name }} <br>
        Цена: <br>
        {{ $order->product->price}} <br>
        Продавец: <br>
        {{ $order->seller->name }} <br>
        Покупатель: <br>
        {{ $order->buyer->name }}
        <hr>
    @endforeach
</body>
</html>