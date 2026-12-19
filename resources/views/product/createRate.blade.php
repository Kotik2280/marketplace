@extends('layouts.app')

@section('title', 'Пополнение баланса')

@section('content')

    <form action="{{ route('ratePost') }}" method="post">
        @csrf
        <h3>Оставить отзыв</h3>

        <input type="hidden" name="order_id" value="{{ $order_id }}">
        <input type="hidden" name="receiver_id" value="{{ $receiver_id }}">

        <p>
            Заголовок: <br>
            <input type="text" name="title">
        </p>

        <p>
            Описание: <br>
            <textarea name="description"></textarea>
        </p>

        <p>
            Оценка (1-5): <br>
            <input type="number" name="rate" min="1" max="5">
        </p>

        <p>
            <input type="submit" value="Отправить">
        </p>
    </form>

    <a href="{{ route('profile', ['id' => $user_id]) }}">Назад</a>

@endsection