<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h3>Пользователь: {{ $user->name }}
        @if ($isCurrentUser)
            (Это вы)
        @endif
    </h3>

    <p>
        <a href="{{ route('main') }}">Назад</a>
    </p>

    @if ($isCurrentUser)
        <form action="{{ route('selectPickUpPoint') }}" method="post">
            <h4>Выбор ПВЗ</h4>
            <select name="pickUpPoint">
                <option value="none" 
                    @if ($selectedPickUpPointId === null)
                        selected
                    @endif
                >Не указано</option>
                @foreach($pickUpPoints as $pickUpPoint)
                    <option value="{{ $pickUpPoint->id }}"
                        @if ($selectedPickUpPointId === $pickUpPoint->id)
                            selected
                        @endif
                    >{{ $pickUpPoint->address }}</option>
                @endforeach
            </select>

            <input type="submit" value="Выбрать">
        </form>

        <h4>Заказы</h4>

        @foreach($user->buyOrders as $order)
            <hr>
            Статус: {{ $order->status }} <br>
            Название: {{ $order->product->name }} <br>
            Продавец: {{ $order->seller->name }}
            <hr>
        @endforeach
    @endif
    

    <h4>Товары пользователя</h4>

    @if (count($user->products) > 0)
        @foreach ($user->products as $product)
            <hr>
            <div>
                Название: {{ $product->name }} <br>
                Описание: {{ $product->description }} <br>
                Цена: {{ $product->price }} <br>

                Продавец: {{ $product->user->name }} <br>

                <a href="{{ route('showProduct', ['id' => $product->id]) }}">Открыть</a>
            </div>
            <hr>
        @endforeach
    @else
        <p>
            Товары ещё не добавлены
        </p>
    @endif
</body>
</html>