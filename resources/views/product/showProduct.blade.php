@extends('layouts.app')

@section('title', 'Товар')

@section('content')

    @if ($product->user->isBanned)
        <p>
            <i>Товар недоступен</i>
        </p>
    @else

    <h3>Товар: {{ $product->name }}</h3>

    <img src="{{ Storage::url($product->image_path) }}" alt="Нет изображения." width=200>

    <p>
        Продавец: <a href="{{ route('profile', ['id' => $seller->id]) }}">{{ $seller->name }}</a> 
    </p>
    
    <p>
        Цена: {{ $product->formattedPrice }}
    </p>

    <p>
        Описание: {{ $product->description }}
    </p>

    <p>
        @if ($product->order)
            [Заказан]
        @else
            @can("buy", $product)
                <form action="{{ route('buyPost') }}" method="post">
                    @csrf
                    <input type="hidden" name="productId" value="{{ $product->id }}">
                    <input type="hidden" name="sellerId" value="{{ $seller->id }}">

                    <input type="submit" value="Купить">
                </form>
            @endcan
        @endif
    </p>

    @if (!$product->order)
        @can("update", $product)
            <p>
                <a href="{{ route('editProduct', ['id' => $product->id]) }}">Редактировать</a>
            </p>
        @endcan
        
        @can("delete", $product)
            <p>
                <form action="{{ route('deleteProduct') }}" method="post">
                    @csrf
                    <input type="hidden" name="id" value="{{ $product->id }}">
                    <input type="submit" value="Удалить">
                </form>
            </p>
        @endcan
    @else
        @if ($product->order->status === "preparing")
            @can("send", $product)
                <p>
                    <form action="{{ route('sendProduct') }}" method="post">
                        @csrf
                        <input type="hidden" name="id" value="{{ $product->id }}">

                        <input type="submit" value="Вызвать доставщика">
                    </form>
                </p>
            @endCan
        @endif

        @if ($product->order->status === "rejected")
            @can("return", $product)
                <p>
                    <form action="{{ route('returnProduct') }}" method="post">
                        @csrf
                        <input type="hidden" name="id" value="{{ $product->id }}">

                        <input type="submit" value="Вызвать доставщика">
                    </form>
                </p>
            @endCan
        @endif

        @if ($product->order->status === "delivered to seller")
            @can("relist", $product)
                <p>
                    <form action="{{ route('relistProduct') }}" method="post">
                        @csrf
                        <input type="hidden" name="id" value="{{ $product->id }}">

                        <input type="submit" value="Выставить на продажу">
                    </form>
                </p>
            @endcan
        @endif
    @endif

    @endif

    <p>
        <a href="{{ route('main') }}">На главную</a>
    </p>

@endsection