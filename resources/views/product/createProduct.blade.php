@extends('layouts.app')

@section('title', 'Создание товара')

@section('content')

    <form action="{{ route('createProductPost') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <h3>Добавить товар</h3>

        <p>
            Название: <br>
            <input type="text" name="name">
        </p>

        <p>
            Описание: <br>
            <input type="text" name="description">
        </p>

        <p>
            Цена: <br>
            <input type="text" name="price">
        </p>

        <p>
            Адрес отправки: <br>
            <input type="text" name="sending_address">
        </p>

        <p>
            Фото товара: <br>
            <input type="file" name="image">
        </p>

        <input type="submit" value="Добавить">
    </form>

    <p>
        <a href="{{ route('main') }}">На главную</a>
    </p>
    
@endsection