@extends('layouts.app')

@section('title', 'Редактирование пункта выдачи заказов')

@section('content')

    <form action="{{ route('editPickUpPointPost') }}" method="post">
        <h3>Редактирование пункта выдачи заказов</h3>

        <input type="hidden" name="id" value="{{ $pickUpPoint->id }}">

        <p>
            Адрес: 
            <input type="text" name="address" value="{{ $pickUpPoint->address }}">
        </p>

        <p>
            <input type="submit" value="Изменить">
        </p>
        
    </form>

    <a href="{{ route('adminPanel') }}">Назад</a>

@endsection