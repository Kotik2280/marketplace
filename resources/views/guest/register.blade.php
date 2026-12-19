@extends('layouts.app')

@section('title', 'Регистрация')

@section('content')

    <form action="{{ route('registerPost') }}" method="post">
        @csrf
        <h3>Регистрация</h3>

        <p>
            Имя: <br>
            <input type="text" name="name">
        </p>

        <p>
            Пароль: <br>
            <input type="password" name="password">
        </p>

        <p>
            <input type="submit" value="Зарегистрироваться">
        </p>
    </form>

    <p>
        <a href="{{ route('guest') }}">Назад</a>
    </p>

@endsection