<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Список товаров</h1>

    <a href="{{ route('createProduct') }}">Добавить товар</a>

    
    @foreach ($products as $product)
        <hr>
        <div>
            Название: {{ $product->name }} <br>
            Описание: {{ $product->description }} <br>
            Цена: {{ $product->price }} <br>

            <a href="{{ route('showProduct', ['id' => $product->id]) }}">Открыть</a>

            <form action="{{ route('deleteProduct') }}" method="post">
                <input type="hidden" name="id" value="{{ $product->id }}">
                <input type="submit" value="Удалить">
            </form>
        </div>
        <hr>
    @endforeach
    
    

</body>
</html>