@extends('layouts.app')

@section('title', 'Добавление модератора')

@section('content')

    <form action="{{ route('addModerPost') }}" method="post"> 
        <h3>Добавление модератора</h3>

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

@endSection