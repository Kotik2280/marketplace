@extends('layouts.app')

@section('title', 'Панель администратора')

@section('content')

    <h3>Панель администратора</h3>
    <p>
        Пользователь: {{ $userName }} <br>
        <form action="{{ route('logout') }}" method="post">
            <input type="submit" value="Выйти">
        </form>
    </p>

    <a href="{{ route('addPickUpPoint') }}">Добавить пункт выдачи заказов</a> <br>

    <h4>Доставщики</h4>

    <a href="{{ route('addDelivier') }}">Добавить Доставщика</a> <br>

    @foreach($deliviers as $delivier)
        <hr>
            {{ $delivier->name }}

            <form action="{{ route('deleteDelivierPost') }}" method="post">
                <input type="hidden" name="id" value="{{ $delivier->id }}">

                <input type="submit" value="Удалить">
            </form>
        <hr>
    @endforeach

    <h4>Модераторы</h4>

    <a href="{{ route('addModer') }}">Добавить Модератора</a>

    @foreach($moders as $moder)
        <hr>
            {{ $moder->name }}

            <form action="{{ route('deleteModerPost') }}" method="post">
                <input type="hidden" name="id" value="{{ $moder->id }}">

                <input type="submit" value="Удалить">
            </form>
        <hr>
    @endforeach

    <h4>Пункты выдачи заказов</h4>

    @foreach($pickUpPoints as $pickUpPoint)
        <hr>
            Адрес: {{ $pickUpPoint->address }}
            <a href="{{ route('editPickUpPoint', ['id' => $pickUpPoint->id]) }}">Изменить</a>
            <form action="{{ route('deletePickUpPointPost') }}" method="post">
                <input type="hidden" name="id" value="{{ $pickUpPoint->id }}">
                <input type="submit" value="Удалить">
            </form>

            Сотрудник: 
            @if ($pickUpPoint->assistant)
                {{ $pickUpPoint->assistant->name }} 
                <span>
                    <form action="{{ route('deleteAssistantPost') }}" method="post">
                        <input type="hidden" name="assistantId" value="{{ $pickUpPoint->assistant->id }}">
                        <input type="submit" value="Удалить">
                    </form>
                </span>               
            @else
                Не назначен

                <a href="{{ route('addAssistant', ['pickUpPointId' => $pickUpPoint->id]) }}">Добавить</a>
            @endif
        <hr>
    @endforeach
    
@endsection