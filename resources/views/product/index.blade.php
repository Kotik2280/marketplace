<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Список товаров</h2>

    <p>Пользователь: <a href="{{ route('profile', ['id' => $user->id]) }}">{{ $user->name }}</a> </p>

    <p>
        <form action="{{ route('logout') }}" method="post">
            @csrf
            <input type="submit" value="Выйти">
        </form>
    </p>
    

    <a href="{{ route('createProduct') }}">Добавить товар</a>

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
                <img src="{{ Storage::url($product->image_path) }}" alt="Изображение отсутствует." width = 100> <br>

                @if ($product->order)
                    [Забронирован]
                @else
                    [На продажу]
                @endif
                <br>
                <br>

                Название: {{ $product->name }} <br>
                Описание: {{ $product->description }} <br>
                Цена: {{ $product->formattedPrice }} <br>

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