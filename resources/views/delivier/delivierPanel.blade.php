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
                @if ($order->status === "wait for delivier")
                    [Поступление] <br> <br>

                    Название: {{ $order->product->name }} <br>
                    Откуда: {{ $order->product->sending_address}} <br>
                    Куда: {{ $order->buyer->pickUpPoint->address }} <br>
                    От кого: {{ $order->seller->name }} <br>
                    Кому: {{ $order->buyer->name }} <br>

                    <form action="{{ route('takeOrder') }}" method="post">
                        <input type="hidden" name="id" value="{{ $order->id }}">
                        
                        <input type="submit" value="Принять">
                    </form>
                @endif

                @if ($order->status === "wait for delivier return")
                    [Возврат] <br> <br>

                    Название: {{ $order->product->name }} <br>
                    Откуда: {{ $order->buyer->pickUpPoint->address }} <br>
                    Куда: {{ $order->product->sending_address }} <br>
                    Кому: {{ $order->seller->name }} <br>

                    <form action="{{ route('takeReturnOrder') }}" method="post">
                        <input type="hidden" name="id" value="{{ $order->id }}">
                        
                        <input type="submit" value="Принять">
                    </form>
                @endif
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
            @if ($order->status == "in transit")
                [Поступление] <br> <br>

                Адрес отправки: {{ $order->product->sending_address }} <br>
                Адрес ПВЗ: {{ $order->buyer->pickUpPoint->address }} <br>
                Название продукта: {{ $order->product->name }}

                <form action="{{ route('deliveredOrder') }}" method="post">
                    <input type="hidden" name="id" value="{{ $order->id }}">

                    <input type="submit" value="Доставлен">
                </form>

                <form action="{{ route('cancellOrder') }}" method="post">
                    <input type="hidden" name="id" value="{{ $order->id }}">

                    <input type="submit" value="Отменить">
                </form>
            @endif

            @if ($order->status == "in transit return")
                [Возврат] <br> <br>

                Адрес ПВЗ: {{ $order->buyer->pickUpPoint->address }} <br>
                Адрес продавца: {{ $order->product->sending_address }} <br>
                Название продукта: {{ $order->product->name }}

                <form action="{{ route('deliveredReturnOrder') }}" method="post">
                    <input type="hidden" name="id" value="{{ $order->id }}">

                    <input type="submit" value="Возвращён">
                </form>

                <form action="{{ route('cancellOrder') }}" method="post">
                    <input type="hidden" name="id" value="{{ $order->id }}">

                    <input type="submit" value="Отменить">
                </form>
            @endif
            <hr>
        @endforeach
    @else
        <p>
            Нет заказов
        </p>
    @endif
</body>
</html>