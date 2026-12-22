@extends('layouts.app')

@section('title', 'Главная')

@section('content')

    <h2>Список товаров</h2>

    <p>Пользователь: <a href="{{ route('profile', ['id' => $user->id]) }}">{{ $user->name }}</a> </p>

    <p>
        <form action="{{ route('logout') }}" method="post">
            @csrf
            <input type="submit" value="Выйти">
        </form>
    </p>
    

    <a href="{{ route('createProduct') }}">Добавить товар</a>

    
    @if (count($products) > 0)
        @foreach ($products as $product)
            @if (!$product->user->isBanned)
                @unless($product?->order?->status === "issued")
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

                    <p>
                        <a href="{{ route('createReport', ['to_id' => $product->user->id]) }}">Пожаловаться</a>
                    </p>
                    <hr>
                @endunless
            @else
                <hr>
                    <p>
                        <i>Объявление снято с публикации</i>
                    </p>
                <hr>
            @endif
        @endforeach
    @else
        <p>
            Товары ещё не добавлены
        </p>
    @endif

@endsection