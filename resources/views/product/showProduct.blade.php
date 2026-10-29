<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h3>Товар: {{ $product->name }}</h3>
    
    <p>
        Цена: {{ $product->price }}
    </p>

    <p>
        Описание: {{ $product->description }}
    </p>

    @can("update", $product)
        <p>
            <a href="{{ route('editProduct', ['id' => $product->id]) }}">Редактировать</a>
        </p>
    @endcan
    
    @can("delete", $product)
        <p>
            <form action="{{ route('deleteProduct') }}" method="post">
                <input type="hidden" name="id" value="{{ $product->id }}">
                <input type="submit" value="Удалить">
            </form>
        </p>
    @endcan

    <p>
        <a href="{{ route('main') }}">На главную</a>
    </p>
</body>
</html>