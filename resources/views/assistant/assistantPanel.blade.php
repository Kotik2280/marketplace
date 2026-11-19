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

    <form action="{{ route('logout') }}" method="post">
        <input type="submit" value="Выйти">
    </form>

    <p>Адрес пункта: {{ $assistant->pickUpPoint->address }}</p>

    <h4>Заказанные товары</h4>

    @foreach($assistant->orders as $order)
        <hr>
        Статус:
        {{ $order->status }} <br>
        Название:
        {{ $order->product->name }} <br>
        Цена:
        {{ $order->product->price}} <br>
        Продавец:
        {{ $order->seller->name }} <br>
        Покупатель:
        {{ $order->buyer->name }}

        @if ($order->status === "ready for pickup")
            <form action="{{ route('issueOrder') }}" method="post">
                <input type="hidden" name="id" value="{{ $order->id }}">

                <input class="bolded" type="submit" value="Выдать">
            </form>
        @endif

        @if ($order->status !== "ready for pickup")
            <form action="{{ route('acceptOrder') }}" method="post">
                <input type="hidden" name="id" value="{{ $order->id }}">

                <input type="submit" value="Принять">
            </form>
        @endif

        @if ($order->status !== "rejected")
            <form action="{{ route('denyOrder') }}" method="post">
                <input type="hidden" name="id" value="{{ $order->id }}">

                <input type="submit" value="Отклонить">
            </form>
        @endif

        @if ($order->status !== "delivered to pickup")
            <form action="{{ route('returnDoing') }}" method="post">
                <input type="hidden" name="id" value="{{ $order->id }}">

                <input type="submit" value="Отменить действие">
            </form>
        @endif

        <hr>
    @endforeach

    <style>
        .bolded {
            font-weight: bold;
        }
    </style>
</body>
</html>