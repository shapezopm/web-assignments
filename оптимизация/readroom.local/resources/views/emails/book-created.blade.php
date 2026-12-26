<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Книга успешно добавлена!</h2>
    <p>Название: {{ $book->name }}</p>
    <p>Описание: {{ $book->description }}</p>
    <p>Цена: {{ $book->price }}</p>
    <img 
        src="{{ $message->embed(public_path('uploads/' . $book->avatar)) }}"
        alt="фото книги"
        width="200">
</body>
</html>