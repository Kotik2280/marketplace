<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="{{ route('addAssistantPost') }}" method="post">
        <h3>Добавление сотрудника ПВЗ</h3>

        <input type="hidden" name="pickUpPointId" value="{{ $pickUpPointId }}">

        <p>
            Имя: <br>
            <input name="name" type="text">
        </p>

        <p>
            Пароль: <br>
            <input name="password" type="text">
        </p>

        <p>
            <input type="submit" value="Добавить">
        </p>
    </form>
</body>
</html>