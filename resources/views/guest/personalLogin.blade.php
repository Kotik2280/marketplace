@extends('layouts.app')

@section('title', 'Авторизация персонала')

@section('content')

    <form action="{{ route('loginPersonalPost') }}" method="post">
        <h3>Авторизация персонала</h3>

        <p>
            Имя: <br>
            <input type="text" name="name">
        </p>

        <p>
            Пароль: <br>
            <input type="password" name="password">
        </p>

        <p>
            <select name="role">
                <option value="none">Не указано</option>
                <option value="admin">Администратор</option>
                <option value="assistant">Сотрудник ПВЗ</option>
                <option value="delivier">Доставщик</option>
                <option value="moder">Модератор</option>
            </select>
        </p>

        <p>
            <input type="submit" value="Войти">
        </p>
    </form>

    <p>
        <a href="{{ route('guest') }}">Назад</a>
    </p>
    
@endsection