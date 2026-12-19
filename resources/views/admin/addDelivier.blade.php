@extends('layouts.app')

@section('title', 'Добавление доставщика')

@section('content')

    <form action="{{ route('addDelivierPost') }}" method="post">
        <h3>Добавление доставщика</h3>

        <p>
            Имя: <br>
            <input name="name" type="text">
        </p>

        <p>
            Пароль: <br>
            <input name="password" type="password">
        </p>

        <p>
            <input type="submit" value="Добавить">
        </p>
    </form>

    <a href="{{ route('adminPanel') }}">Назад</a>

@endsection