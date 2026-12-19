@extends('layouts.app')

@section('title', 'Пополнение баланса')

@section('content')

    <form action="{{ route('payment.create') }}" method="post">
        @csrf
        <h3>Пополнение баланса</h3>

        Сумма пополнения:
        <input type="text" name="amount"> <br>

        <input type="submit" value="Пополнить">
    </form>

    <a href="{{ route('profile', ['id' => $id]) }}">Назад</a>
    
@endsection