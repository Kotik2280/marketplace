@extends('layouts.app')

@section('title', 'Авторизация')

@section('content')

    <form action="{{ route('loginPost') }}" method="post">
        @csrf
        <h3>Авторизация</h3>

        <p>
            Имя: <br>
            <input type="text" name="name">
        </p>

        <p>
            Пароль: <br>
            <input type="password" name="password">
        </p>

        <p>
            <input type="submit" value="Войти">
        </p>
    </form>

    <p>
        <a href="{{ route('guest') }}">Назад</a>
    </p>
    
@endsection