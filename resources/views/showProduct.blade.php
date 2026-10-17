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

    <a href="{{ route('main') }}">На главную</a>
</body>
</html>