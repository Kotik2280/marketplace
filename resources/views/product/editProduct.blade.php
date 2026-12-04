<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="{{ route('editProductPost') }}" method="post" enctype="multipart/form-data">
        @csrf
        <h3>Редактирование товара</h3>
        
        <input type="hidden" name="id" value="{{ $product->id }}">
        
        <p>
            Название: <br>
            <input type="text" name="name" value="{{ $product->name }}">
        </p>

        <p>
            Описание: <br>
            <input type="text" name="description" value="{{ $product->description }}">
        </p>

        <p>
            Цена: <br>
            <input type="text" name="price" value="{{ $product->formattedPrice }}">
        </p>

        <p>
            Адрес отправки: <br>
            <input type="text" name="sending_address" value="{{ $product->sending_address }}">
        </p>

        <p>
            Фото товара: <br>
            <img src="{{ Storage::url($product->image_path) }}" alt="Изображения нет." width="200"> <br>

            <input type="file" name="image">
        </p>

        <p>
            <input type="submit" value="Изменить">
        </p>
    </form>

    <a href="{{ url()->previous() }}">Назад</a>
</body>
</html>