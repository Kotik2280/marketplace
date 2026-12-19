@extends('layouts.app')

@section('title', 'Добавить пункт выдачи заказов')

@section('content')

    <form action="{{ route('addPickUpPointPost') }}" method="post">
        <h3>Добавление пункта выдачи заказов</h3>

        <p>
            Адрес: 
            <input type="text" name="address">
        </p>

        <p>
            <input type="submit" value="Добавить">
        </p>
        
    </form>

    <a href="{{ route('adminPanel') }}">Назад</a>

@endsection