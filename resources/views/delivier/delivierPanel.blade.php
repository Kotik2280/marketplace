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

    <h4>Запросы доставки</h4>
    @if (count($offers) > 0)
        @foreach($offers as $order)
            <hr>
                Название: {{ $order->product->name }} <br>
                Откуда: {{ $order->product->sending_address}} <br>
                Куда: {{ $order->buyer->pickUpPoint->address }} <br>
                От кого: {{ $order->seller->name }} <br>
                Кому: {{ $order->buyer->name }} <br>

                <form action="{{ route('takeOrder') }}" method="post">
                    <input type="hidden" name="id" value="{{ $order->id }}">
                    
                    <input type="submit" value="Принять">
                </form>
            <hr>
        @endforeach
    @else
        <p>
            Нет запросов
        </p>
    @endif

    <h4>Текущее заказы</h4>

    @if (count($delivier->orders) > 0)
        @foreach($delivier->orders as $order)
            <hr>
            Адрес отправки: {{ $order->product->sending_address }} <br>
            Адрес ПВЗ: {{ $order->buyer->pickUpPoint->address }} <br>
            Название продукта: {{ $order->product->name }}

            <form action="{{ route('deliveredOrder') }}" method="post">
                <input type="hidden" name="id" value="{{ $order->id }}">

                <input type="submit" value="Доставлен">
            </form>

            <form action="{{ route('returnOrder') }}" method="post">
                <input type="hidden" name="id" value="{{ $order->id }}">

                <input type="submit" value="Отменить">
            </form>
            <hr>
        @endforeach
    @else
        <p>
            Нет заказов
        </p>
    @endif
</body>
</html>