@extends('layouts.app')

@section('title', 'Панель модератора')

@section('content')

    <h3>Панель модератора</h3>

        <p>
            Пользователь: {{ $moder->name }}
        </p>

        <form action="{{ route('logout') }}" method="post">
            <input type="submit" value="Выйти">
        </form>

        <h4>Мои решения</h4>

        @foreach($reports as $report)
            @if ($report->moder?->id === $moder->id)
                <hr>
                    Заголовок: {{ $report->title }} <br>
                    Описание: {{ $report->description }} <br>
                    Тип: {{ $report->type }} <br>
                    Статус: {{ $report->status }} <br>
                    От кого: <a href="{{ route('profile', ['id' => $report->from_id]) }}">{{ $report->fromUser->name }}</a> <br>
                    Кому: <a href="{{ route('profile', ['id' => $report->to_id]) }}">{{ $report->toUser->name }}</a> <br>
                    Решение: {{ $report->status }} <br>

                    <form action="{{ route('rejectDecision') }}" method="post">
                        @csrf
                        <input type="hidden" name="id" value="{{ $report->id }}">
                        <input type="submit" value="Отменить решение">
                    </form>
                <hr>
            @endif
        @endforeach

        <h4>Жалобы</h4>

        @foreach($reports as $report)
            @if ($report->moder?->id !== $moder->id)
                <hr>
                    Заголовок: {{ $report->title }} <br>
                    Описание: {{ $report->description }} <br>
                    Тип: {{ $report->type }} <br>
                    Статус: {{ $report->status }} <br>
                    От кого: <a href="{{ route('profile', ['id' => $report->from_id]) }}">{{ $report->fromUser->name }}</a> <br>
                    Кому: <a href="{{ route('profile', ['id' => $report->to_id]) }}">{{ $report->toUser->name }}</a> <br>
                    
                    <a href="{{ route('checkProfile', ['id' => $report->from_id]) }}">Просмотреть профиль</a>

                    @if ($report->status === "waiting")
                        <form action="{{ route('reportAccept') }}" method="post">
                            @csrf
                            <input type="hidden" name="id" value="{{ $report->id }}">
                            <input type="submit" value="Принять">
                        </form>

                        <form action="{{ route('reportDeny') }}" method="post">
                            @csrf
                            <input type="hidden" name="id" value="{{ $report->id }}">
                            <input type="submit" value="Отклонить">
                        </form>
                    @else
                        Решение: {{ $report->status }}

                        <form action="{{ route('rejectDecision') }}" method="post">
                            @csrf
                            <input type="hidden" name="id" value="{{ $report->id }}">
                            <input type="submit" value="Отменить решение">
                        </form>
                    @endif
                <hr>
            @endif
        @endforeach
@endSection