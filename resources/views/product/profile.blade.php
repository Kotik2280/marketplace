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

    <p>Товары пользователя:</p>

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
</body>
</html>