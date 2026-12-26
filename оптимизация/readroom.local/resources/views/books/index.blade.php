
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Список книг</title>

    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/readroom.css') }}">
</head>
<body class="bg-light">
<header class="readroom-bar"><div class="container d-flex justify-content-between align-items-center gap-3"><a class="readroom-brand" href="{{ route('books.index') }}">ReadRoom</a><div class="d-flex align-items-center gap-2 flex-wrap">@if (Auth::check())
    <span>Привет, {{ Auth::user()->name }}!</span>

    <form class="m-0" action="{{ route('logout') }}" method="POST">
        @csrf
        <button class="btn btn-outline-danger">Выйти</button>
    </form>
@else
    <a href="{{ route('login') }}" class="btn btn-outline-primary">Войти</a>
    <a href="{{ route('register') }}" class="btn btn-primary">Регистрация</a>
@endif</div></div></header>

<div class="container py-5">

    <div class="readroom-hero"><p class="text-uppercase small fw-semibold text-secondary mb-2">Личный книжный каталог</p><div class="d-flex justify-content-between align-items-center mb-0">
        <h1 class="fw-bold mb-0">Книжная полка</h1>

        <a href="{{ route('books.create') }}" class="btn btn-primary">
            Добавить книгу
        </a>
    </div>

    </div>
    <div class="card shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>Название</th>
                            <th>Цена</th>
                            <th>Описание</th>
                            <th>Автор</th>
                            <th>Обложка</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($books as $book)
                        <tr>
                            <td class="fw-semibold">{{ $book->name }}</td>
                            <td>{{ $book->price }} руб.</td>
                            <td>{{ $book->description }}</td>
                            <td>{{ $book->author->name }}</td>
                            <td>
                                <img
                                    src="{{ asset('uploads/' . $book->avatar) }}"
                                    width="80"
                                    height="80"
                                    class="rounded object-fit-cover"
                                    alt="Обложка книги"
                                >
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">Книг пока нет. Добавьте первую книгу.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-center mt-3">
                {{ $books->links('pagination::bootstrap-5') }}
            </div>

        </div>
    </div>

</div>

</body>
</html>
