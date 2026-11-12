<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h3>Панель сотрудника ПВЗ</h3>

    <form action="{{ route('logout') }}">
        <input type="submit" value="Выйти">
    </form>

    @foreach(orders as order)
        <hr>
        Название: <br>
        {{ order->product->name }} <br>
        Цена: <br>
        {{ order->product->price}} <br>
        Продавец: <br>
        {{ order->seller->name }} <br>
        Покупатель: <br>
        {{ order->buyer->name }}
        <hr>
    @endforeach
</body>
</html>