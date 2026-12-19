@extends('layouts.app')

@section('title', 'Начальная страница')

@section('content')

    <h3>Маркетплейс</h3>

    <p>
        <a href="{{ route('login') }}">Войти</a>
    </p>

    <p>
        <a href="{{ route('register') }}">Зарегистрироваться</a>
    </p>

    <p>
        <a href="{{ route('personalLogin') }}">Войти как персонал</a>
    </p>

@endsection