<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Список товаров</h1>

    <p>Пользователь: <a href="{{ route('profile', ['id' => $user->id]) }}">{{ $user->name }}</a> </p>

    <a href="{{ route('createProduct') }}">Добавить товар</a>

    <form action="{{ route('logout') }}" method="post">
        <input type="submit" value="Выйти">
    </form>

    @if ($errors->any())
        <div>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    
    @if (count($products) > 0)
        @foreach ($products as $product)
            <hr>
            <div>
                @if ($product->order)
                    [Продан]
                @else
                    [На продажу]
                @endif
                <br>
                <br>

                Название: {{ $product->name }} <br>
                Описание: {{ $product->description }} <br>
                Цена: {{ $product->price }} <br>
                Адрес отправки: {{ $product->sending_address }} <br>

                Продавец: <a href="{{ route('profile', ['id' => $product->user->id]) }}">{{ $product->user->name }}</a> <br>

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