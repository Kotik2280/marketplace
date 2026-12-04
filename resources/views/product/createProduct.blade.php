<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    @if ($errors->any())
        <div>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('createProductPost') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <h3>Добавить товар</h3>

        <p>
            Название: <br>
            <input type="text" name="name">
        </p>

        <p>
            Описание: <br>
            <input type="text" name="description">
        </p>

        <p>
            Цена: <br>
            <input type="text" name="price">
        </p>

        <p>
            Адрес отправки: <br>
            <input type="text" name="sending_address">
        </p>

        <p>
            Фото товара: <br>
            <input type="file" name="image">
        </p>

        <input type="submit" value="Добавить">
    </form>

    <p>
        <a href="{{ route('main') }}">На главную</a>
    </p>
</body>
</html>