<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="{{ route('editProductPost') }}" method="post">
        <h3>Редактирование товара</h3>
        
        <input type="hidden" name="id" value="{{ $product->id }}">
        
        <p>
            Название:
            <input type="text" name="name" value="{{ $product->name }}">
        </p>

        <p>
            Описание:
            <input type="text" name="description" value="{{ $product->description }}">
        </p>

        <p>
            Цена:
            <input type="text" name="price" value="{{ $product->price }}">
        </p>

        <p>
            <input type="submit" value="Изменить">
        </p>
    </form>

    <a href="{{ url()->previous() }}">Назад</a>
</body>
</html>