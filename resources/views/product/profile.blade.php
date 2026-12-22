@extends('layouts.app')

@section('title', 'Профиль пользователя')

@section('content')

    <p>
        <a href="{{ route('main') }}">Назад</a>
    </p>

    @if ($user->isBanned)
        <p>
            <i>Страница пользователя недоступна</i>
        </p>
    @else

    <h3>Пользователь: {{ $user->name }}</h3>

    <p>
        <a href="{{ route('createReport', ['to_id' => $user->id]) }}">Пожаловаться</a>
    </p>
    
    <h4>Отзывы</h4>

    @if ($user->rates)
        @foreach ($user->receivedRates as $rate)
            <hr>
            <p>
                {{ $rate->title }} <br>
                {{ $rate->description }} <br>
                Оценка: {{ $rate->rate }} / 5 <br>
                Отзыв оставлен пользователем: <a href="{{ route('profile', ['id' => $rate->user->id]) }}">{{ $rate->user->name }}</a>
            </p>
            <hr>
        @endforeach
    @else
        <p>
            Отзывы ещё не оставлены
        </p>
    @endif

    <h4>Товары пользователя</h4>

    @if (count($user->products) > 0)
        @foreach ($user->products as $product)
            @if ($product?->order?->status !== "issued")
                <hr>
                <div>

                    @if ($product->order)
                        [Заказан]
                    @else
                        [Не заказан] 
                    @endif

                    <br>

                    <img src="{{ Storage::url($product->image_path) }}" alt="Нет изображения." width=100>

                    <br>

                    Название: {{ $product->name }} <br>
                    Описание: {{ $product->description }} <br>
                    Цена: {{ $product->formattedPrice }} <br>

                    <a href="{{ route('showProduct', ['id' => $product->id]) }}">Открыть</a>
                </div>
                <hr>
            @endif
        @endforeach
    @else
        <p>
            Товары ещё не добавлены
        </p>
    @endif
    @endif

@endsection