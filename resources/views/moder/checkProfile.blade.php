@extends('layouts.app')

@section('title', 'Проверка профиля')

@section('content')

    <h3>Проверка профиля</h3>

    <a href="{{ route('moderPanel') }}">Закончить проверку</a>

    <p>
        Имя: {{ $user->name }}
    </p>

    <h4>Отзывы</h4>

    @if (count($user->rates) > 0)
        @foreach ($user->receivedRates as $rate)
            <hr>
            <p>
                {{ $rate->title }} <br>
                {{ $rate->description }} <br>
                Оценка: {{ $rate->rate }} / 5 <br>
                Отзыв оставлен пользователем: {{ $rate->user->name }}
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
                    Цена: {{ $product->price }} <br>
                </div>
            @endif
        @endforeach
    @else
        <p>
            Товары ещё не добавлены
        </p>
    @endif

@endSection