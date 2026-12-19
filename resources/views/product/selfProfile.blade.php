@extends('layouts.app')

@section('title', 'Мой профиль')

@section('content')

    <h3>Пользователь: {{ $user->name }} (Это вы)</h3>

    <p>
        Баланс: {{ $user->balanceFloat }} <br>
        <a href="{{ route('payment.createForm') }}">Пополнить</a>
    </p>

    <p>
        <a href="{{ route('main') }}">Назад</a>
    </p>

    <form action="{{ route('selectPickUpPoint') }}" method="post">
        @csrf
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

    <h4>Мои заказы</h4>

    @if (count($user->buyOrders) > 0)
        @foreach($user->buyOrders as $order)
            <hr>
            <img src="{{ Storage::url($order->product->image_path) }}" alt="Нет изображения" width=100> <br>

            Статус: {{ $order->status }} <br>
            Название: {{ $order->product->name }} <br>
            Продавец: <a href="{{ route('profile', ['id' => $order->seller->id]) }}">{{ $order->seller->name }}</a> <br>
            <a href="{{ route('showProduct', ['id' => $order->product->id]) }}">Открыть</a>

            @if ($order->status === "issued")
                @if ($order->rate)
                    <p>
                        Ваша оценка: ({{ $order->rate->rate }} / 5)
                    </p>
                    <p>
                        {{ $order->rate->title }}
                    </p>
                    <p>
                        {{ $order->rate->description }}
                    </p>
                @else
                    <p>
                        <a href="{{ route('rate', ['order_id' => $order->id, 'receiver_id' => $order->seller->id]) }}">Оставить отзыв</a>
                    </p>
                @endif
            @endif
            <hr>
        @endforeach
    @else
        <p>
            Заказы ещё не добавлены
        </p>
    @endif
    

    <h4>Мои товары</h4>

    @if (count($user->products) > 0)
        @foreach ($user->products as $product)
            <hr>
            <div>
                @if ($product->order)
                    Статус: {{ $product->order->status }} <br>
                    Покупатель: <a href="{{ route('profile', ['id' => $product->order->buyer->id]) }}">{{ $product->order->buyer->name }}</a>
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
        @endforeach
    @else
        <p>
            Товары ещё не добавлены
        </p>
    @endif

@endsection