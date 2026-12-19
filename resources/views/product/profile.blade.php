@extends('layouts.app')

@section('title', 'Профиль пользователя')

@section('content')

    <h3>Пользователь: {{ $user->name }}</h3>

    <p>
        <a href="{{ route('main') }}">Назад</a>
    </p>    

    <h4>Товары пользователя</h4>

    @if (count($user->products) > 0)
        @foreach ($user->products as $product)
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

                <a href="{{ route('showProduct', ['id' => $product->id]) }}">Открыть</a>
            </div>
            <hr>
        @endforeach
    @else
        <p>
            Товары ещё не добавлены
        </p>
    @endif

@endsection