@extends('layouts.app')

@section('title', 'Добавление сотрудника ПВЗ')

@section('content')

    <form action="{{ route('addAssistantPost') }}" method="post">
        <h3>Добавление сотрудника ПВЗ</h3>

        <input type="hidden" name="pickUpPointId" value="{{ $pickUpPointId }}">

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