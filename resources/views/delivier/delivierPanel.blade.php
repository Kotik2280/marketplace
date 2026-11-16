<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h3>Панель доставщика</h3>

    <p>
        Пользователь: {{ $delivier->name }}
    </p>

    <form action="{{ route('logout') }}" method="post">
        <input type="submit" value="Выйти">
    </form>
    @if (count($delivier->orders) > 0)
        @foreach($delivier->orders as $order)
            <hr>
            Адрес отправки: $order->product->sending_address <br>
            Адрес ПВЗ: $order->buyer->pickUpPoint <br>
            Название продукта: $order->product->name
            <hr>
        @endforeach
    @else
        <p>
            Нет заказов
        </p>
    @endif
</body>
</html>