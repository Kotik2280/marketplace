@extends('layouts.app')

@section('title', 'Жалоба')

@section('content')

    <form action="{{ route('createReportPost') }}" method="post">
        <h3>Отправка жалобы</h3>

        <input type="hidden" name="to_id" value="{{ $to_id }}">

        <p>
            Заголовок: <br>
            <input type="text" name="title">
        </p>

        <p>
            Описание (не обязательно): <br>
            <input type="text" name="description">
        </p>

        <p>
            <select name="type">
                <option value="scan">Мошенничество</option>  
                <option value="unacceptable">Неприемлемый контент</option>
                <option value="exploitation">Эксплуатация уязвимостей</option>
                <option value="other" selected>Другое</option>
            </select>
        </p>

        <p>
            <input type="submit" value="Отправить">
        </p>
    </form>

    <a href="{{ route('main') }}">Назад</a>

@endSection